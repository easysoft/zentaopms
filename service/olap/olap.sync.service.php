<?php
/**
 * PHP DAO 业务数据导出与 staging 发布。
 */
require_once __DIR__ . DIRECTORY_SEPARATOR . 'olap.database.guard.php';

class olapSyncService
{
    private const CHUNK_ROWS = 2000;

    private ?object $dao;
    private $publisher;
    private $unpublisher;
    private string $stagingRoot;
    private string $lastError = '';
    private string $tablePrefix;
    private $progress;
    private bool $generationMismatch = false;

    public function __construct(?object $dao = null, ?callable $publisher = null, ?string $stagingRoot = null, ?string $tablePrefix = null, ?callable $progress = null, ?callable $unpublisher = null)
    {
        $this->dao         = $dao;
        if(is_object($this->dao) && property_exists($this->dao, 'slaveDBH')) $this->dao->slaveDBH = false;
        $this->publisher   = $publisher;
        $this->unpublisher = $unpublisher;
        $stagingRoot       = rtrim((string)($stagingRoot ?? olapConfig::stagingDir()), DIRECTORY_SEPARATOR);
        $this->stagingRoot = $stagingRoot === '' ? '' : $stagingRoot . DIRECTORY_SEPARATOR;
        $this->tablePrefix = $tablePrefix ?: 'zt_';
        $this->progress    = $progress;
    }

    /**
     * 删除一张表的旧 Manifest，模式切换时先下线旧快照。
     *
     * @param  string $table
     * @access public
     * @return bool
     */
    public function unpublish(string $table): bool
    {
        $this->lastError = '';
        if(!is_callable($this->unpublisher))
        {
            $this->lastError = 'olap_unpublisher_unavailable';
            return false;
        }

        $result = call_user_func($this->unpublisher, $table);
        if(!is_array($result))
        {
            $this->lastError = 'olap_unpublish_failed';
            return false;
        }
        return true;
    }

    /**
     * 发布完整快照。
     *
     * @param  string      $table
     * @param  int         $expectedGeneration
     * @param  string|null $syncID
     * @access public
     * @return array|false
     */
    public function publishSnapshot(string $table, int $expectedGeneration = 0, ?string $syncID = null): array|false
    {
        $this->lastError         = '';
        $this->generationMismatch = false;
        $spec = olapSyncConfig::resolved($table);
        if($spec === null || $spec['mode'] !== 'snapshot') return $this->fail('snapshot_mode_required');
        return $this->publishFullSnapshot($table, $expectedGeneration, $syncID);
    }

    /**
     * 发布任意模式表的完整快照。
     *
     * @param  string      $table
     * @param  int         $expectedGeneration
     * @param  string|null $syncID
     * @param  int         $watermarkID
     * @param  string|null $watermarkTime
     * @access public
     * @return array|false
     */
    public function publishFullSnapshot(string $table, int $expectedGeneration = 0, ?string $syncID = null, int $watermarkID = 0, ?string $watermarkTime = null): array|false
    {
        $this->lastError          = '';
        $this->generationMismatch = false;
        $spec = olapSyncConfig::resolved($table);
        if($spec === null) return $this->fail('olap_config_unavailable');

        $where = $spec['where'] ?? null;
        if($watermarkID > 0)
        {
            if(empty($spec['idWatermark'])) return $this->fail('olap_watermark_unavailable');
            $bound = '`' . $spec['idWatermark'] . '` <= ' . $watermarkID;
            $where = empty($where) ? $bound : '(' . $where . ') AND ' . $bound;
        }
        return $this->publishRows($table, $spec, 'snapshot', 0, $expectedGeneration, $watermarkID, $watermarkTime, $where, false, $syncID);
    }

    /**
     * 发布一个变化 bucket。
     *
     * @param  string      $table
     * @param  int         $bucket
     * @param  int         $expectedGeneration
     * @param  int         $watermarkID
     * @param  string|null $watermarkTime
     * @param  string|null $syncID
     * @access public
     * @return array|false
     */
    public function publishRewrite(string $table, int $bucket, int $expectedGeneration, int $watermarkID = 0, ?string $watermarkTime = null, ?string $syncID = null): array|false
    {
        $this->lastError          = '';
        $this->generationMismatch = false;
        $spec = olapSyncConfig::resolved($table);
        if($spec === null || $spec['mode'] !== 'rewrite') return $this->fail('rewrite_mode_required');

        $start = $bucket * (int)$spec['bucketSize'];
        $end   = ($bucket + 1) * (int)$spec['bucketSize'];
        $where = '`' . $spec['idWatermark'] . '` >= ' . $start . ' AND `' . $spec['idWatermark'] . '` < ' . $end;
        if(!empty($spec['where'])) $where = '(' . $spec['where'] . ') AND ' . $where;
        return $this->publishRows($table, $spec, 'rewrite', $bucket, $expectedGeneration, $watermarkID, $watermarkTime, $where, false, $syncID);
    }

    /**
     * 发布 ID 水位后的新增记录。
     *
     * @param  string      $table
     * @param  int         $expectedGeneration
     * @param  int         $watermarkID
     * @param  string|null $watermarkTime
     * @param  string|null $syncID
     * @param  int|null    $upperID
     * @access public
     * @return array|false
     */
    public function publishAppend(string $table, int $expectedGeneration, int $watermarkID, ?string $watermarkTime = null, ?string $syncID = null, ?int $upperID = null): array|false
    {
        $this->lastError          = '';
        $this->generationMismatch = false;
        $spec = olapSyncConfig::resolved($table);
        if($spec === null || $spec['mode'] !== 'append') return $this->fail('append_mode_required');

        $where = '`' . $spec['idWatermark'] . '` > ' . $watermarkID;
        if($upperID !== null) $where .= ' AND `' . $spec['idWatermark'] . '` <= ' . $upperID;
        if(!empty($spec['where'])) $where = '(' . $spec['where'] . ') AND ' . $where;
        return $this->publishRows($table, $spec, 'append', 0, $expectedGeneration, $watermarkID, $watermarkTime, $where, true, $syncID);
    }

    /**
     * 最近一次错误。
     *
     * @access public
     * @return string
     */
    public function lastError(): string
    {
        return $this->lastError;
    }

    public function generationMismatch(): bool
    {
        return $this->generationMismatch;
    }

    public function setProgressCallback(?callable $progress): void
    {
        $this->progress = $progress;
    }

    /**
     * 判断来源表是否存在。
     *
     * @param  string $table
     * @access public
     * @return bool
     */
    public function tableExists(string $table): bool
    {
        if($this->dao === null) return false;
        try
        {
            $physical = $this->physicalTable($table);
            foreach($this->dao->showTables() as $row)
            {
                $values = (array)$row;
                if(strcasecmp((string)reset($values), $physical) === 0) return true;
            }
            return false;
        }
        catch(Throwable $e)
        {
            return false;
        }
    }

    /**
     * 为缺失的可选表发布空快照。
     *
     * @param  string $table
     * @param  int    $expectedGeneration
     * @param  string $syncID
     * @access public
     * @return array|false
     */
    public function publishEmptySnapshot(string $table, int $expectedGeneration, string $syncID): array|false
    {
        $this->lastError          = '';
        $this->generationMismatch = false;
        $spec = olapSyncConfig::resolved($table);
        if($spec === null || $spec['mode'] !== 'snapshot' || empty($spec['emptyColumns'])) return $this->fail('empty_snapshot_not_supported');
        if(!$this->prepareStaging($syncID)) return false;

        $stagingDir = $this->stagingRoot . $syncID;
        if(file_put_contents($stagingDir . DIRECTORY_SEPARATOR . 'data.json', '[]') === false) return $this->fail('olap_staging_write_failed');

        $columns = array();
        foreach($spec['emptyColumns'] as $name => $type) $columns[] = array('name' => $name, 'type' => $type, 'nullable' => true);
        $schema = array('version' => 1, 'table' => $table, 'primaryKey' => $spec['primaryKey'], 'columns' => $columns);
        return $this->publishStaging($table, 'snapshot', 0, $expectedGeneration, 0, null, $syncID, $schema);
    }

    /**
     * 导出 staging 并发布。
     */
    private function publishRows(string $table, array $spec, string $mode, int $bucket, int $expectedGeneration, int $watermarkID, ?string $watermarkTime, ?string $where, bool $isAppend, ?string $syncID): array|false
    {
        if($this->dao === null) return $this->fail('olap_source_dao_unavailable');
        if($this->stagingRoot === '') return $this->fail('olap_staging_unavailable');

        $connection = property_exists($this->dao, 'dbh') ? $this->dao->dbh : null;
        $buffered   = null;
        $statement  = null;
        $timeout    = null;
        try
        {
            $timeout = olapDatabaseGuard::apply($this->dao);
            if($connection instanceof PDO && $connection->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql')
            {
                try
                {
                    $buffered = $connection->getAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY);
                    $connection->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, true);
                }
                catch(Throwable $e)
                {
                    $buffered = null;
                }
            }

            $columns = $this->columns($table, $spec);
            if(empty($columns)) return $this->fail('olap_columns_unavailable');

            $syncID = $syncID ?? $this->syncID($table);
            if(!$this->prepareStaging($syncID)) return false;
            $stagingDir = $this->stagingRoot . $syncID;

            $fields = array();
            foreach(array_keys($columns) as $field)
            {
                if($field === '_olap_key') continue;
                $fields[] = '`' . $field . '`';
            }
            $orderColumns = !empty($spec['keyColumns']) ? $spec['keyColumns'] : array($spec['primaryKey']);

            $rows          = 0;
            $maxID         = $watermarkID;
            $chunkNo       = 1;
            $offset        = 0;
            $cursorValues  = null;
            $cursorColumns = array_values($orderColumns);
            foreach($cursorColumns as $cursorColumn)
            {
                if(!array_key_exists($cursorColumn, $columns))
                {
                    $cursorColumns = array();
                    break;
                }
            }
            while(true)
            {
                $pageWhere = $where;
                if($cursorColumns && $cursorValues !== null)
                {
                    $cursorParts = array();
                    foreach($cursorColumns as $index => $cursorColumn)
                    {
                        $part = array();
                        for($before = 0; $before < $index; $before++)
                        {
                            $field  = $cursorColumns[$before];
                            $value  = $connection instanceof PDO ? $connection->quote((string)$cursorValues[$field]) : "'" . str_replace("'", "''", (string)$cursorValues[$field]) . "'";
                            $part[] = '`' . $field . '` = ' . $value;
                        }
                        $value  = $connection instanceof PDO ? $connection->quote((string)$cursorValues[$cursorColumn]) : "'" . str_replace("'", "''", (string)$cursorValues[$cursorColumn]) . "'";
                        $part[] = '`' . $cursorColumn . '` > ' . $value;
                        $cursorParts[] = '(' . implode(' AND ', $part) . ')';
                    }
                    $cursorWhere = '(' . implode(' OR ', $cursorParts) . ')';
                    $pageWhere = $pageWhere === null || $pageWhere === '' ? $cursorWhere : '(' . $pageWhere . ') AND ' . $cursorWhere;
                }

                $sql = 'SELECT ' . implode(',', $fields) . ' FROM `' . $this->physicalTable($table) . '`';
                if($pageWhere !== null && $pageWhere !== '') $sql .= ' WHERE ' . $pageWhere;
                $orderBy = array();
                foreach($orderColumns as $field) $orderBy[] = '`' . $field . '`';
                $sql .= ' ORDER BY ' . implode(',', $orderBy);
                $sql .= ' LIMIT ' . self::CHUNK_ROWS;
                if(!$cursorColumns) $sql .= ' OFFSET ' . $offset;

                $statement = $this->dao->query($sql);
                if($statement === false) return $this->fail('olap_query_failed');

                $chunk = array();
                $lastCursor = null;
                while($row = $statement->fetch(PDO::FETCH_ASSOC))
                {
                    foreach($columns as $name => $column)
                    {
                        if($name === '_olap_key') continue;
                        if($row[$name] === null) continue;
                        if(is_bool($row[$name])) $row[$name] = $row[$name] ? 1 : 0;
                        if(($column['type'] === 'DATE' || $column['type'] === 'TIMESTAMP') && ($row[$name] === '' || $this->isZeroDate((string)$row[$name]))) $row[$name] = null;
                    }
                    if(!empty($spec['syntheticKey'])) $row['_olap_key'] = $this->syntheticKey($row, $spec['keyColumns'] ?? array());
                    if($cursorColumns)
                    {
                        $lastCursor = array();
                        foreach($cursorColumns as $cursorColumn) $lastCursor[$cursorColumn] = $row[$cursorColumn] ?? null;
                    }
                    $chunk[] = $row;
                }
                if(method_exists($statement, 'closeCursor')) $statement->closeCursor();
                $statement = null;

                $pageRows = count($chunk);
                if($pageRows === 0)
                {
                    if($rows === 0 && !$this->writeChunk($stagingDir, $chunkNo, $chunk)) return false;
                    break;
                }
                if(!$this->writeChunk($stagingDir, $chunkNo++, $chunk)) return false;

                $rows += $pageRows;
                if($isAppend)
                {
                    foreach($chunk as $row) $maxID = max($maxID, (int)$row[$spec['primaryKey']]);
                }
                if(is_callable($this->progress)) call_user_func($this->progress, $table, 'export', $rows);
                if($pageRows < self::CHUNK_ROWS) break;

                if($cursorColumns && $lastCursor !== null) $cursorValues = $lastCursor;
                else $offset += $pageRows;
            }

            $schema = array('version' => 1, 'table' => $table, 'primaryKey' => $spec['primaryKey'], 'columns' => array_values($columns));
            $result = $this->publishStaging($table, $mode, $bucket, $expectedGeneration, $isAppend ? $maxID : $watermarkID, $watermarkTime, $syncID, $schema);
            if($result === false) return false;
            $result['rowsExported'] = $rows;
            return $result;
        }
        catch(Throwable $e)
        {
            $this->lastError = 'olap_sync_failed: ' . $e->getMessage();
            return false;
        }
        finally
        {
            try
            {
                if($statement !== null && method_exists($statement, 'closeCursor')) $statement->closeCursor();
                if($buffered !== null) $connection->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, $buffered);
            }
            catch(Throwable $e)
            {
            }
            olapDatabaseGuard::restore($this->dao, $timeout);
        }
    }

    /**
     * 创建 staging 目录。
     */
    private function prepareStaging(string $syncID): bool
    {
        if($this->stagingRoot === '') return $this->fail('olap_staging_unavailable');
        if(!preg_match('/^[A-Za-z0-9][A-Za-z0-9._-]{0,127}$/', $syncID)) return $this->fail('olap_sync_id_invalid');
        $path = $this->stagingRoot . $syncID;
        if(!is_dir($path) && !mkdir($path, 0750, true) && !is_dir($path)) return $this->fail('olap_staging_create_failed');
        return true;
    }

    /**
     * 写入一个 JSON 数组 chunk。
     *
     * @param  string $stagingDir
     * @param  int    $chunkNo
     * @param  array  $rows
     * @access private
     * @return bool
     */
    private function writeChunk(string $stagingDir, int $chunkNo, array $rows): bool
    {
        $json = json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
        if($json === false) return $this->fail('olap_json_encode_failed');
        $file = $stagingDir . DIRECTORY_SEPARATOR . sprintf('chunk-%06d.json', $chunkNo);
        if(file_put_contents($file, $json) === false) return $this->fail('olap_staging_write_failed');
        return true;
    }

    /**
     * 调用 sidecar 发布接口。
     */
    private function publishStaging(string $table, string $mode, int $bucket, int $expectedGeneration, int $watermarkID, ?string $watermarkTime, string $syncID, array $schema): array|false
    {
        $this->generationMismatch = false;
        if(!is_callable($this->publisher)) return $this->fail('olap_publisher_unavailable');
        $payload = array(
            'schemaVersion'      => 1,
            'table'              => $table,
            'mode'               => $mode,
            'syncID'             => $syncID,
            'bucket'             => $bucket,
            'expectedGeneration' => $expectedGeneration,
            'watermarkID'        => $watermarkID,
            'schema'             => $schema,
        );
        if($watermarkTime !== null && $watermarkTime !== '')
        {
            /* 时间水位与业务字段同为应用时区，发给 Runtime 时换算为 UTC。 */
            $local = new DateTimeImmutable($watermarkTime, new DateTimeZone(date_default_timezone_get()));
            $payload['watermarkTime'] = $local->setTimezone(new DateTimeZone('UTC'))->format(DATE_ATOM);
        }

        try
        {
            $result = call_user_func($this->publisher, $payload);
        }
        catch(Throwable $e)
        {
            $message = $e->getMessage();
            if(str_contains($message, 'OLAP generation conflict') || preg_match('/OLAP manifest for .* does not exist/', $message)) $this->generationMismatch = true;
            return $this->fail('olap_publish_failed: ' . $message);
        }
        if(!is_array($result)) return $this->fail('olap_publish_failed');
        $this->removeStaging($this->stagingRoot . $syncID);
        return $result;
    }

    /**
     * 读取并规范化字段。
     */
    private function columns(string $table, array $spec): array
    {
        /* Long-running cron runners may still hold the schema cached before an upgrade. */
        if(method_exists($this->dao, 'clearTablesDescCache')) $this->dao->clearTablesDescCache();
        $description = $this->dao->descTable($this->physicalTable($table));
        if(empty($description)) return array();

        $excluded = array_fill_keys($spec['excludedColumns'] ?? array(), true);
        $included = array_fill_keys($spec['includedColumns'] ?? array(), true);
        $columns  = array();
        foreach($description as $field => $definition)
        {
            if(isset($excluded[$field])) continue;
            if(!empty($included) && !isset($included[$field])) continue;
            $type = $this->columnType((string)$definition->type);
            if($type === '') continue;
            $columns[$field] = array('name' => $field, 'type' => $type, 'nullable' => strtolower((string)($definition->null ?? 'yes')) === 'yes');
        }
        if(!empty($spec['syntheticKey'])) $columns['_olap_key'] = array('name' => '_olap_key', 'type' => 'VARCHAR', 'nullable' => false);
        return $columns;
    }

    private function syntheticKey(array $row, array $columns): string
    {
        $parts = array();
        foreach($columns as $column) $parts[] = array((string)$column, $row[$column] ?? null);
        return hash('sha256', json_encode($parts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE));
    }

    /**
     * 来源字段类型转换为 DuckDB 类型。
     */
    private function columnType(string $type): string
    {
        $type = strtolower(trim($type));
        if(preg_match('/^(decimal|numeric|number)\s*\(\s*(\d+)\s*,\s*(\d+)\s*\)/', $type, $matches))
        {
            $precision = min(38, max(1, (int)$matches[2]));
            $scale     = min($precision, max(0, (int)$matches[3]));
            return "DECIMAL($precision,$scale)";
        }
        if(preg_match('/^(decimal|numeric|number)\b/', $type)) return 'DECIMAL(38,10)';
        if(preg_match('/^(bool|boolean)\b/', $type)) return 'BIGINT';
        if(str_contains($type, 'bigint')) return 'BIGINT';
        if(preg_match('/\b(tinyint|smallint|mediumint|int|integer)\b/', $type)) return 'BIGINT';
        if(str_contains($type, 'double') || str_contains($type, 'float') || str_contains($type, 'real')) return 'DOUBLE';
        if($type === 'date') return 'DATE';
        if(str_starts_with($type, 'timestamp') || str_contains($type, 'datetime')) return 'TIMESTAMP';
        if(preg_match('/\b(blob|binary|varbinary|image|bytea)\b/', $type)) return '';
        return 'VARCHAR';
    }

    private function isZeroDate(string $value): bool
    {
        return str_starts_with($value, '0000-00-00') || str_starts_with($value, '0001-01-01 00:00:00');
    }

    private function physicalTable(string $table): string
    {
        return str_starts_with($table, 'zt_') ? $this->tablePrefix . substr($table, 3) : $table;
    }

    private function syncID(string $table): string
    {
        return $table . '-' . gmdate('YmdHis') . '-' . bin2hex(random_bytes(6));
    }

    private function removeStaging(string $directory): void
    {
        $root = realpath($this->stagingRoot);
        $dir  = realpath($directory);
        if($root === false || $dir === false || dirname($dir) !== $root) return;
        foreach(scandir($dir) as $item)
        {
            if($item === '.' || $item === '..') continue;
            $path = $dir . DIRECTORY_SEPARATOR . $item;
            if(is_file($path)) unlink($path);
        }
        rmdir($dir);
    }

    private function fail(string $code): false
    {
        $this->lastError = $code;
        return false;
    }
}
