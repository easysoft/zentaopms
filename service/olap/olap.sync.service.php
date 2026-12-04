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
     * 删除一张表的旧 Manifest，结构变化或重建前先下线旧数据。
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
     * 发布一个变化 bucket。
     *
     * @param  string      $table
     * @param  int         $bucket
     * @param  int         $expectedGeneration
     * @param  int         $watermarkID
     * @param  string|null $syncID
     * @param  int         $progressBase
     * @access public
     * @return array|false
     */
    public function publishBucket(string $table, int $bucket, int $expectedGeneration, int $watermarkID = 0, ?string $syncID = null, int $progressBase = 0): array|false
    {
        $this->lastError          = '';
        $this->generationMismatch = false;
        $spec = olapSyncConfig::resolved($table);
        if($spec === null) return $this->fail('olap_config_unavailable');

        $start = $bucket * (int)$spec['bucketSize'];
        $end   = ($bucket + 1) * (int)$spec['bucketSize'];
        $where = '`' . $spec['idWatermark'] . '` >= ' . $start . ' AND `' . $spec['idWatermark'] . '` < ' . $end;
        if(!empty($spec['where'])) $where = '(' . $spec['where'] . ') AND ' . $where;
        return $this->publishRows($table, $spec, $bucket, $expectedGeneration, $watermarkID, $where, $syncID, $progressBase);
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
     * 导出 staging 并发布。
     */
    private function publishRows(string $table, array $spec, int $bucket, int $expectedGeneration, int $watermarkID, ?string $where, ?string $syncID, int $progressBase): array|false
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
                $fields[] = '`' . $field . '`';
            }
            $orderColumns = !empty($spec['keyColumns']) ? $spec['keyColumns'] : array($spec['primaryKey']);

            $rows          = 0;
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
                    $row = $this->normalizeRowValues($row, $columns);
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
                if(is_callable($this->progress)) call_user_func($this->progress, $table, 'export', $progressBase + $rows);
                if($pageRows < self::CHUNK_ROWS) break;

                if($cursorColumns && $lastCursor !== null) $cursorValues = $lastCursor;
                else $offset += $pageRows;
            }

            $schema = array('version' => 1, 'table' => $table, 'primaryKey' => $spec['primaryKey'], 'columns' => array_values($columns));
            $result = $this->publishStaging($table, $bucket, $expectedGeneration, $watermarkID, $syncID, $schema);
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

        if(!is_dir($this->stagingRoot) && !mkdir($this->stagingRoot, 0750, true) && !is_dir($this->stagingRoot)) return $this->fail('olap_staging_create_failed');
        $path = $this->stagingRoot . $syncID;
        if(is_file($path)) return $this->fail('olap_staging_create_failed');
        if(is_dir($path) && !$this->removeStaging($path)) return $this->fail('olap_staging_cleanup_failed');
        if(!mkdir($path, 0750) && !is_dir($path)) return $this->fail('olap_staging_create_failed');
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
    private function publishStaging(string $table, int $bucket, int $expectedGeneration, int $watermarkID, string $syncID, array $schema): array|false
    {
        $this->generationMismatch = false;
        if(!is_callable($this->publisher)) return $this->fail('olap_publisher_unavailable');

        /* Runtime 协议沿用 rewrite 表示替换一个 bucket，业务层不再区分同步模式。 */
        $payload = array(
            'schemaVersion'      => 1,
            'table'              => $table,
            'mode'               => 'rewrite',
            'syncID'             => $syncID,
            'bucket'             => $bucket,
            'expectedGeneration' => $expectedGeneration,
            'watermarkID'        => $watermarkID,
            'schema'             => $schema,
        );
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
        $this->dao->clearTablesDescCache();
        $description = $this->dao->descTable($this->physicalTable($table));
        if(empty($description)) return array();

        $excluded = array_fill_keys($spec['excludedColumns'] ?? array(), true);
        $included = array_fill_keys($spec['includedColumns'] ?? array(), true);
        $columns  = array();
        foreach($description as $field => $definition)
        {
            if(preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', (string)$field) !== 1) continue;
            if(isset($excluded[$field])) continue;
            if(!empty($included) && !isset($included[$field])) continue;
            $type = $this->columnType((string)$definition->type);
            if($type === '') continue;
            $columns[$field] = array('name' => $field, 'type' => $type, 'nullable' => strtolower((string)($definition->null ?? 'yes')) === 'yes');
        }
        return $columns;
    }

    /**
     * 规范化来源行，避免 DuckDB 读取 staging JSON 时发生类型转换失败。
     *
     * @param  array $row
     * @param  array $columns
     * @access private
     * @return array
     */
    private function normalizeRowValues(array $row, array $columns): array
    {
        foreach($columns as $name => $column)
        {
            $type     = (string)($column['type'] ?? '');
            $nullable = !empty($column['nullable']);
            $value    = $row[$name] ?? null;

            if($this->isNumericColumnType($type))
            {
                $row[$name] = $this->normalizeNumericValue($value, $type, $nullable);
                continue;
            }
            if($value === null) continue;
            if(is_bool($value)) $row[$name] = $value ? 1 : 0;
            if(($type === 'DATE' || $type === 'TIMESTAMP') && ($value === '' || $this->isZeroDate((string)$value))) $row[$name] = null;
        }
        return $row;
    }

    /**
     * 判断 DuckDB 字段类型是否为数值类型。
     *
     * @param  string $type
     * @access private
     * @return bool
     */
    private function isNumericColumnType(string $type): bool
    {
        return $type === 'BIGINT' || $type === 'DOUBLE' || str_starts_with($type, 'DECIMAL(');
    }

    /**
     * 将空值或非法数值规范为目标列可接受的值。
     *
     * @param  mixed  $value
     * @param  string $type
     * @param  bool   $nullable
     * @access private
     * @return int|float|string|null
     */
    private function normalizeNumericValue(mixed $value, string $type, bool $nullable): int|float|string|null
    {
        if($value === null) return $nullable ? null : 0;
        if(is_bool($value)) return $value ? 1 : 0;

        $text  = trim((string)$value);
        $valid = $type === 'BIGINT' ? preg_match('/^-?\d+$/D', $text) === 1 : is_numeric($text);
        if($valid) return $text;
        return $nullable ? null : 0;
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
        if(preg_match('/^(bigint|int8|bigserial|serial8)\b/', $type)) return 'BIGINT';
        if(preg_match('/^(tinyint|smallint|mediumint|integer|int|int2|int4|serial|smallserial|serial2|serial4|oid)\b/', $type)) return 'BIGINT';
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

    private function removeStaging(string $directory): bool
    {
        $root = realpath($this->stagingRoot);
        $dir  = realpath($directory);
        if($root === false || $dir === false || dirname($dir) !== $root) return false;
        foreach(scandir($dir) as $item)
        {
            if($item === '.' || $item === '..') continue;
            $path = $dir . DIRECTORY_SEPARATOR . $item;
            if(!is_file($path)) return false;
            if(!unlink($path)) return false;
        }
        return rmdir($dir);
    }

    private function fail(string $code): false
    {
        $this->lastError = $code;
        return false;
    }
}
