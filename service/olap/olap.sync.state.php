<?php
/**
 * OLAP 同步状态与租约。
 */
class olapSyncState
{
    /**
     * 同步状态版本。4 表示所有同步表统一使用触发器增量同步。
     */
    public const STATE_VERSION = 4;

    private const STATE_COLUMNS = 'id,sourceTable,sourceType,enabledPolicy,triggerState,triggerNames,schemaVersion,schemaHash,watermarkID,activeGeneration,status,leaseOwner,leaseEnd,lastErrorCode,lastError,lastSuccessAt,lastFullAt,editedDate,version';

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
                'enabledPolicy'   => $spec['enabledPolicy'] ?? 'core',
                'triggerState'    => 'absent',
                'triggerNames'    => null,
                'schemaVersion'   => self::STATE_VERSION,
                'schemaHash'      => $spec['schemaHash'] ?? '',
                'watermarkID'     => 0,
                'activeGeneration' => 0,
                'status'          => 'idle',
                'leaseOwner'      => null,
                'leaseEnd'        => null,
                'lastErrorCode'   => null,
                'lastError'       => null,
                'lastSuccessAt'   => null,
                'lastFullAt'      => null,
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
        $sql       = $this->dao->select(self::STATE_COLUMNS)->from(TABLE_OLAPSYNC)->where('sourceTable')->eq($table)->get();
        $statement = $this->dao->query($sql);
        $row       = $statement ? $statement->fetch() : false;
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
        $sql       = $this->dao->select(self::STATE_COLUMNS)->from(TABLE_OLAPSYNC)->get();
        $statement = $this->dao->query($sql);
        $rows      = $statement ? $statement->fetchAll() : array();
        $states    = array();
        foreach($rows as $row) $states[(string)$row->sourceTable] = $row;
        return $states;
    }

    /**
     * 获取当前启用的表。
     *
     * @access public
     * @return array
     */
    public function enabled(): array
    {
        return array_filter($this->all(), static function(object $row): bool
        {
            return in_array((string)($row->enabledPolicy ?? 'disabled'), array('core', 'on_demand'), true);
        });
    }

    /**
     * 更新表级同步策略。
     *
     * @param  string $table
     * @param  string $enabledPolicy
     * @param  array|null $spec
     * @param  bool $clearCache
     * @access public
     * @return bool
     */
    public function setPolicy(string $table, string $enabledPolicy, ?array $spec = null, bool $clearCache = true): bool
    {
        if($this->dao === null || !defined('TABLE_OLAPSYNC')) return false;
        $spec = $spec ?? olapSyncConfig::get($table) ?? olapSyncConfig::candidates()[$table] ?? null;
        if($spec === null) return false;
        if(($spec['primaryKey'] ?? '') !== 'id' || ($spec['idWatermark'] ?? '') !== 'id') return false;

        if(!$this->ensure($table, array_merge($spec, array('enabledPolicy' => $enabledPolicy)))) return false;

        $current         = $this->get($table);
        $triggerState    = self::nextPolicyTriggerState((string)($current->triggerState ?? 'absent'), $enabledPolicy);
        $policyChanged   = (string)($current->enabledPolicy ?? 'disabled') !== $enabledPolicy;
        $activePolicy    = in_array($enabledPolicy, array('core', 'on_demand'), true);
        $status          = self::nextPolicyStatus($current, $activePolicy, $policyChanged);
        $now             = $this->now();

        $this->dao->update(TABLE_OLAPSYNC)
            ->set('enabledPolicy')->eq($enabledPolicy)
            ->set('triggerState')->eq($triggerState)
            ->set('status')->eq($status)
            ->set('editedDate')->eq($now)
            ->set('version = version + 1')
            ->where('sourceTable')->eq($table)
            ->exec();
        if($clearCache) olapSyncConfig::clearCache();
        return !dao::isError();
    }

    /**
     * 计算策略变化后的触发器状态。
     *
     * @param  string $currentState
     * @param  string $enabledPolicy
     * @access public
     * @return string
     */
    public static function nextPolicyTriggerState(string $currentState, string $enabledPolicy): string
    {
        $active = in_array($enabledPolicy, array('core', 'on_demand'), true);
        if(!$active) return in_array($currentState, array('installed', 'removing', 'error'), true) ? 'removing' : 'absent';
        return in_array($currentState, array('installed', 'requested'), true) ? $currentState : 'requested';
    }

    /**
     * 计算策略变化后的同步状态。
     *
     * @param  object|null $current
     * @param  bool        $activePolicy
     * @param  bool        $policyChanged
     * @access public
     * @return string
     */
    public static function nextPolicyStatus(?object $current, bool $activePolicy, bool $policyChanged): string
    {
        if(!$activePolicy) return 'disabled';
        $wasActive = $current !== null && in_array((string)($current->enabledPolicy ?? 'disabled'), array('core', 'on_demand'), true);
        $currentStatus = (string)($current->status ?? 'idle');
        if(!$wasActive || $policyChanged || $currentStatus === 'disabled') return 'idle';
        return $currentStatus;
    }

    /**
     * 请求 Provisioner 安装触发器。
     *
     * @param  string $table
     * @access public
     * @return bool
     */
    public function requestTrigger(string $table): bool
    {
        if($this->dao === null || !defined('TABLE_OLAPSYNC')) return false;
        $current = $this->get($table);
        if($current === null) return false;
        if(!in_array((string)($current->enabledPolicy ?? 'disabled'), array('core', 'on_demand'), true)) return false;
        $now = $this->now();
        $this->dao->update(TABLE_OLAPSYNC)
            ->set('triggerState')->eq('requested')
            ->set('status')->eq('queued')
            ->set('lastErrorCode')->eq(null)
            ->set('lastError')->eq(null)
            ->set('editedDate')->eq($now)
            ->set('version = version + 1')
            ->where('sourceTable')->eq($table)
            ->exec();
        return !dao::isError();
    }

    /**
     * 更新触发器状态。
     *
     * @param  string      $table
     * @param  string      $state
     * @param  string|null $triggerNames
     * @param  string|null $errorCode
     * @param  string|null $error
     * @access public
     * @return bool
     */
    public function triggerState(string $table, string $state, ?string $triggerNames = null, ?string $errorCode = null, ?string $error = null): bool
    {
        if($this->dao === null || !defined('TABLE_OLAPSYNC')) return false;
        $now = $this->now();
        $update = $this->dao->update(TABLE_OLAPSYNC)
            ->set('triggerState')->eq($state)
            ->set('triggerNames')->eq($triggerNames)
            ->set('lastErrorCode')->eq($errorCode)
            ->set('lastError')->eq($error)
            ->set('editedDate')->eq($now)
            ->set('version = version + 1')
            ->where('sourceTable')->eq($table)
            ->exec();
        return !dao::isError();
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
            ->set('status')->eq('queued')
            ->set('leaseOwner')->eq(null)
            ->set('leaseEnd')->eq(null)
            ->set('lastErrorCode')->eq(null)
            ->set('lastError')->eq(null)
            ->set('lastSuccessAt')->eq(null)
            ->set('lastFullAt')->eq(null)
            ->set('editedDate')->eq($now)
            ->set('version = version + 1')
            ->where('enabledPolicy')->in(array('core', 'on_demand'))
            ->exec();
        if(dao::isError()) return false;

        foreach(olapSyncConfig::all()['tables'] as $table => $spec)
        {
            $this->dao->update(TABLE_OLAPSYNC)
                ->set('sourceType')->eq($spec['sourceType'] ?? 'builtin')
                ->set('schemaVersion')->eq(self::STATE_VERSION)
                ->set('schemaHash')->eq($spec['schemaHash'] ?? '')
                ->where('sourceTable')->eq($table)
                ->exec();
            if(dao::isError()) return false;
        }
        return true;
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
     * @param  bool        $markFull
     * @access public
     * @return bool
     */
    public function success(object $row, int $generation, int $watermarkID, bool $markFull = false, ?array $spec = null): bool
    {
        if($this->dao === null) return false;
        $now      = $this->now();
        $affected = $this->dao->update(TABLE_OLAPSYNC)
            ->set('activeGeneration')->eq($generation)
            ->set('watermarkID')->eq($watermarkID)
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
            if(($spec['enabledPolicy'] ?? 'core') !== 'core') continue;
            if($row === null || $spec === null || empty($row->lastSuccessAt) || (int)$row->activeGeneration < 1) return false;
            if((string)($row->status ?? '') !== 'ready' || (string)($row->triggerState ?? 'absent') !== 'installed') return false;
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
