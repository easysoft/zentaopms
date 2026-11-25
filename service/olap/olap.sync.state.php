<?php
/**
 * OLAP 同步状态与租约。
 */
class olapSyncState
{
    /**
     * 同步状态版本。2 表示 watermarkTime 使用应用时区（与业务字段同源）；
     * 低于该版本的状态行在下一轮执行一次全量以修正旧水位。
     */
    public const STATE_VERSION = 2;

    private const STATE_COLUMNS = 'id,sourceTable,sourceType,syncMode,schemaVersion,schemaHash,watermarkID,watermarkTime,activeGeneration,status,leaseOwner,leaseEnd,lastErrorCode,lastError,lastSuccessAt,lastFullAt,createdDate,editedDate,version';

    private ?object $dao;
    private int $leaseSeconds;
    private $clock;

    public function __construct(?object $dao = null, int $leaseSeconds = 300, ?callable $clock = null)
    {
        $this->dao          = $dao;
        $this->leaseSeconds = max(30, $leaseSeconds);
        $this->clock        = $clock;
    }

    /**
     * 初始化全部状态行。
     *
     * @access public
     * @return bool
     */
    public function ensureAll(): bool
    {
        $states = $this->all();
        foreach(array_keys(olapSyncConfig::all()['tables']) as $table)
        {
            if(isset($states[$table])) continue;
            if(!$this->ensure($table, olapSyncConfig::resolved($table))) return false;
        }
        return true;
    }

    /**
     * 初始化单表状态。
     *
     * @param  string $table
     * @param  array  $spec
     * @access public
     * @return bool
     */
    public function ensure(string $table, array $spec): bool
    {
        if($this->dao === null || !defined('TABLE_OLAPSYNC')) return false;
        if($this->get($table) !== null) return true;

        $now = $this->now();
        try
        {
            $this->dao->insert(TABLE_OLAPSYNC)->data((object)array(
                'sourceTable'     => $table,
                'sourceType'      => $spec['sourceType'] ?? 'builtin',
                'syncMode'        => $spec['mode'],
                'schemaVersion'   => self::STATE_VERSION,
                'schemaHash'      => $spec['schemaHash'] ?? '',
                'watermarkID'     => 0,
                'watermarkTime'   => null,
                'activeGeneration'=> 0,
                'status'          => 'idle',
                'leaseOwner'      => null,
                'leaseEnd'        => null,
                'lastErrorCode'   => null,
                'lastError'       => null,
                'lastSuccessAt'   => null,
                'lastFullAt'      => null,
                'createdDate'     => $now,
                'editedDate'      => $now,
                'version'         => 1,
            ))->exec();
        }
        catch(Throwable $e)
        {
            /* 并发初始化以 sourceTable 唯一索引为准。 */
        }
        return $this->get($table) !== null;
    }

    /**
     * 获取状态行。
     *
     * @param  string $table
     * @access public
     * @return object|null
     */
    public function get(string $table): ?object
    {
        if($this->dao === null || !defined('TABLE_OLAPSYNC')) return null;
        $row = $this->dao->select(self::STATE_COLUMNS)->from(TABLE_OLAPSYNC)->where('sourceTable')->eq($table)->fetch();
        return is_object($row) ? $row : null;
    }

    /**
     * 获取全部状态行。
     *
     * @access public
     * @return array
     */
    public function all(): array
    {
        if($this->dao === null || !defined('TABLE_OLAPSYNC')) return array();
        return $this->dao->select(self::STATE_COLUMNS)->from(TABLE_OLAPSYNC)->fetchAll('sourceTable');
    }

    /**
     * 获取单表租约。
     *
     * @param  string $table
     * @param  string $owner
     * @access public
     * @return object|null
     */
    public function acquire(string $table, string $owner): ?object
    {
        $spec = olapSyncConfig::resolved($table);
        if($spec === null || !$this->ensure($table, $spec)) return null;

        $row = $this->get($table);
        if($row === null) return null;

        $now      = $this->now();
        $leaseEnd = $this->addSeconds($now, $this->leaseSeconds);
        if(!empty($row->leaseEnd) && (string)$row->leaseEnd >= $now && (string)$row->leaseOwner !== $owner) return null;

        $condition = '(`leaseEnd` IS NULL OR `leaseEnd` < ' . $this->quote($now) . ' OR `leaseOwner` = ' . $this->quote($owner) . ')';
        $affected  = $this->dao->update(TABLE_OLAPSYNC)
            ->set('status')->eq('running')
            ->set('leaseOwner')->eq($owner)
            ->set('leaseEnd')->eq($leaseEnd)
            ->set('editedDate')->eq($now)
            ->set('version')->eq((int)$row->version + 1)
            ->where('id')->eq((int)$row->id)
            ->andWhere('version')->eq((int)$row->version)
            ->andWhere($condition)
            ->exec();
        return (int)$affected === 1 ? $this->get($table) : null;
    }

    /**
     * 续租，不推进状态版本。
     *
     * @param  object $row
     * @access public
     * @return object|null
     */
    public function renew(object $row): ?object
    {
        if($this->dao === null) return null;
        $now      = $this->now();
        $leaseEnd = $this->addSeconds($now, $this->leaseSeconds);
        $affected = $this->dao->update(TABLE_OLAPSYNC)
            ->set('leaseEnd')->eq($leaseEnd)
            ->set('editedDate')->eq($now)
            ->where('id')->eq((int)$row->id)
            ->andWhere('leaseOwner')->eq((string)($row->leaseOwner ?? ''))
            ->exec();
        $current = $this->get((string)$row->sourceTable);
        if((int)$affected === 1) return $current;
        if($current === null || (string)($current->leaseOwner ?? '') !== (string)($row->leaseOwner ?? '') || empty($current->leaseEnd) || (string)$current->leaseEnd < $now) return null;
        return $current;
    }

    /**
     * 持久化已发布 bucket 的 generation。
     *
     * @param  object $row
     * @param  int    $generation
     * @access public
     * @return object|null
     */
    public function progress(object $row, int $generation): ?object
    {
        if($this->dao === null) return null;
        $now      = $this->now();
        $leaseEnd = $this->addSeconds($now, $this->leaseSeconds);
        $affected = $this->dao->update(TABLE_OLAPSYNC)
            ->set('activeGeneration')->eq($generation)
            ->set('leaseEnd')->eq($leaseEnd)
            ->set('lastErrorCode')->eq(null)
            ->set('lastError')->eq(null)
            ->set('editedDate')->eq($now)
            ->set('version')->eq((int)$row->version + 1)
            ->where('id')->eq((int)$row->id)
            ->andWhere('version')->eq((int)$row->version)
            ->andWhere('leaseOwner')->eq((string)($row->leaseOwner ?? ''))
            ->exec();
        return (int)$affected === 1 ? $this->get((string)$row->sourceTable) : null;
    }

    /**
     * 数据目录切换后，将所有表标记为待全量同步。
     *
     * @access public
     * @return bool
     */
    public function resetAllForDataRootChange(): bool
    {
        if($this->dao === null || !defined('TABLE_OLAPSYNC')) return false;
        if(!$this->ensureAll()) return false;

        $now = $this->now();
        $this->dao->update(TABLE_OLAPSYNC)
            ->set('activeGeneration')->eq(0)
            ->set('watermarkID')->eq(0)
            ->set('watermarkTime')->eq(null)
            ->set('status')->eq('queued')
            ->set('leaseOwner')->eq(null)
            ->set('leaseEnd')->eq(null)
            ->set('lastErrorCode')->eq(null)
            ->set('lastError')->eq(null)
            ->set('lastSuccessAt')->eq(null)
            ->set('lastFullAt')->eq(null)
            ->set('editedDate')->eq($now)
            ->set('version = version + 1')
            ->where('id')->gt(0)
            ->exec();
        if(dao::isError()) return false;

        foreach(olapSyncConfig::all()['tables'] as $table => $spec)
        {
            $this->dao->update(TABLE_OLAPSYNC)
                ->set('sourceType')->eq($spec['sourceType'] ?? 'builtin')
                ->set('syncMode')->eq($spec['mode'])
                ->set('schemaVersion')->eq(self::STATE_VERSION)
                ->set('schemaHash')->eq($spec['schemaHash'] ?? '')
                ->where('sourceTable')->eq($table)
                ->exec();
            if(dao::isError()) return false;
        }
        return true;
    }

    /**
     * 模式切换并删除旧 Manifest 后，重置生产版本与水位。
     *
     * @param  object $row
     * @access public
     * @return object|null
     */
    public function resetForModeChange(object $row): ?object
    {
        if($this->dao === null) return null;
        $now      = $this->now();
        $leaseEnd = $this->addSeconds($now, $this->leaseSeconds);
        $affected = $this->dao->update(TABLE_OLAPSYNC)
            ->set('activeGeneration')->eq(0)
            ->set('watermarkID')->eq(0)
            ->set('watermarkTime')->eq(null)
            ->set('leaseEnd')->eq($leaseEnd)
            ->set('editedDate')->eq($now)
            ->set('version')->eq((int)$row->version + 1)
            ->where('id')->eq((int)$row->id)
            ->andWhere('version')->eq((int)$row->version)
            ->andWhere('leaseOwner')->eq((string)($row->leaseOwner ?? ''))
            ->exec();
        return (int)$affected === 1 ? $this->get((string)$row->sourceTable) : null;
    }

    /**
     * Generation 不一致时，在当前租约内重置为全量重建状态。
     *
     * @param  object $row
     * @access public
     * @return object|null
     */
    public function resetForRebuild(object $row): ?object
    {
        if($this->dao === null) return null;
        $now      = $this->now();
        $leaseEnd = $this->addSeconds($now, $this->leaseSeconds);
        $affected = $this->dao->update(TABLE_OLAPSYNC)
            ->set('activeGeneration')->eq(0)
            ->set('watermarkID')->eq(0)
            ->set('watermarkTime')->eq(null)
            ->set('status')->eq('running')
            ->set('leaseEnd')->eq($leaseEnd)
            ->set('lastErrorCode')->eq(null)
            ->set('lastError')->eq(null)
            ->set('editedDate')->eq($now)
            ->set('version')->eq((int)$row->version + 1)
            ->where('id')->eq((int)$row->id)
            ->andWhere('version')->eq((int)$row->version)
            ->andWhere('leaseOwner')->eq((string)($row->leaseOwner ?? ''))
            ->exec();
        return (int)$affected === 1 ? $this->get((string)$row->sourceTable) : null;
    }

    /**
     * 标记同步成功并释放租约。
     *
     * @param  object      $row
     * @param  int         $generation
     * @param  int         $watermarkID
     * @param  string|null $watermarkTime
     * @param  bool        $markFull
     * @access public
     * @return bool
     */
    public function success(object $row, int $generation, int $watermarkID, ?string $watermarkTime, bool $markFull = false, ?array $spec = null): bool
    {
        if($this->dao === null) return false;
        $now      = $this->now();
        $affected = $this->dao->update(TABLE_OLAPSYNC)
            ->set('activeGeneration')->eq($generation)
            ->set('watermarkID')->eq($watermarkID)
            ->set('watermarkTime')->eq($watermarkTime)
            ->set('syncMode')->eq($spec['mode'] ?? ($row->syncMode ?? 'snapshot'))
            ->set('sourceType')->eq($spec['sourceType'] ?? ($row->sourceType ?? 'builtin'))
            ->set('schemaHash')->eq($spec['schemaHash'] ?? ($row->schemaHash ?? ''))
            ->set('schemaVersion')->eq(self::STATE_VERSION)
            ->set('status')->eq('ready')
            ->set('leaseOwner')->eq(null)
            ->set('leaseEnd')->eq(null)
            ->set('lastErrorCode')->eq(null)
            ->set('lastError')->eq(null)
            ->set('lastSuccessAt')->eq($now)
            ->set('lastFullAt')->eq($markFull ? $now : ($row->lastFullAt ?? null))
            ->set('editedDate')->eq($now)
            ->set('version')->eq((int)$row->version + 1)
            ->where('id')->eq((int)$row->id)
            ->andWhere('version')->eq((int)$row->version)
            ->andWhere('leaseOwner')->eq((string)($row->leaseOwner ?? ''))
            ->exec();
        return (int)$affected === 1;
    }

    /**
     * 标记同步失败并释放租约。
     *
     * @param  object $row
     * @param  string $code
     * @param  string $message
     * @access public
     * @return bool
     */
    public function fail(object $row, string $code, string $message = ''): bool
    {
        if($this->dao === null) return false;
        if(strlen($message) > 1000) $message = substr($message, 0, 1000);
        $now      = $this->now();
        $affected = $this->dao->update(TABLE_OLAPSYNC)
            ->set('status')->eq('failed')
            ->set('leaseOwner')->eq(null)
            ->set('leaseEnd')->eq(null)
            ->set('lastErrorCode')->eq($code)
            ->set('lastError')->eq($message)
            ->set('editedDate')->eq($now)
            ->set('version')->eq((int)$row->version + 1)
            ->where('id')->eq((int)$row->id)
            ->andWhere('version')->eq((int)$row->version)
            ->andWhere('leaseOwner')->eq((string)($row->leaseOwner ?? ''))
            ->exec();
        return (int)$affected === 1;
    }

    /**
     * 全部白名单表是否完成首次同步。
     *
     * @access public
     * @return bool
     */
    public function allReady(): bool
    {
        $tables = array_keys(olapSyncConfig::all()['tables']);
        $states = $this->all();
        foreach($tables as $table)
        {
            $row  = $states[$table] ?? null;
            $spec = olapSyncConfig::resolved($table);
            if($row === null || $spec === null || empty($row->lastSuccessAt) || (int)$row->activeGeneration < 1) return false;
            if((string)($row->status ?? '') !== 'ready' || (string)($row->syncMode ?? '') !== (string)$spec['mode']) return false;
        }
        return true;
    }

    private function quote(string $value): string
    {
        if(is_object($this->dao) && method_exists($this->dao, 'quote')) return $this->dao->quote($value);
        return "'" . str_replace("'", "''", $value) . "'";
    }

    private function addSeconds(string $timestamp, int $seconds): string
    {
        $date = new DateTimeImmutable($timestamp, new DateTimeZone('UTC'));
        return $date->modify('+' . max(0, $seconds) . ' seconds')->format('Y-m-d H:i:s');
    }

    private function now(): string
    {
        if(is_callable($this->clock))
        {
            $value = call_user_func($this->clock);
            return is_int($value) ? gmdate('Y-m-d H:i:s', $value) : (string)$value;
        }
        if($this->dao !== null && method_exists($this->dao, 'query'))
        {
            $statement = $this->dao->query('SELECT CURRENT_TIMESTAMP AS server_time');
            $row = $statement === false ? false : $statement->fetch(PDO::FETCH_ASSOC);
            if(is_array($row) && !empty($row['server_time'])) return (string)$row['server_time'];
        }
        throw new RuntimeException('olap_database_time_failed');
    }
}
