<?php
/**
 * OLAP 动态来源表目录。
 */
class olapSyncCatalog
{
    private object $dao;
    private string $tablePrefix;
    private string $driver;
    private string $database;
    private string $schema;
    private array $baseTables;
    private static array $excludedTables = array(
        'zt_actionproduct',
        'zt_actionrecent',
        'zt_docaction',
        'zt_history',
        'zt_log',
        'zt_metriclib',
        'zt_errorlog',
        'zt_errorlogreq',
        'zt_ai_timerlog',
        'zt_queue',
        'zt_queueexec',
        'zt_servernode',
        'zt_olapsync',
        'zt_olapsyncrun',
        'zt_bisync',
        'zt_bisyncitem',
    );

    public function __construct(object $dao, string $tablePrefix, string $driver, string $database, string $schema, array $baseTables)
    {
        $this->dao         = $dao;
        $this->tablePrefix = $tablePrefix === '' ? 'zt_' : $tablePrefix;
        $this->driver      = strtolower($driver);
        $this->database    = $database;
        $this->schema      = $schema === '' ? 'public' : $schema;
        $this->baseTables  = $baseTables;
    }

    /**
     * 发现并生成全部来源表规格。
     *
     * @access public
     * @return array
     */
    public function discover(): array
    {
        $fieldsByTable  = $this->loadFields();
        $uniqueKeys     = $this->loadUniqueKeys();
        $indexedColumns = $this->loadIndexedColumns();
        $workflowTables = $this->loadWorkflowTables();
        $tables         = array();

        foreach($fieldsByTable as $physicalTable => $fields)
        {
            $table = $this->logicalTable($physicalTable);
            if($this->isExcluded($table) || empty($fields)) continue;

            $workflow = $workflowTables[$table] ?? null;
            $indexed  = $indexedColumns === null ? null : ($indexedColumns[$physicalTable] ?? array());
            $spec = $this->buildSpec($table, $fields, $workflow, $uniqueKeys[$physicalTable] ?? array(), $indexed);
            if(!$spec) continue;
            $tables[$table] = $spec;
        }

        foreach($this->baseTables as $table => $baseSpec)
        {
            if($this->isExcluded($table)) continue;
            if(isset($tables[$table]))
            {
                $tables[$table] = array_merge($tables[$table], $baseSpec);
                $tables[$table]['sourceType'] = $tables[$table]['sourceType'] ?? 'builtin';
                $tables[$table]['schemaHash'] = $this->schemaHash($table, $fieldsByTable[$this->physicalTable($table)] ?? array(), $tables[$table]);
                continue;
            }
            if(empty($baseSpec['optional'])) continue;

            $tables[$table] = $baseSpec;
            $tables[$table]['sourceType'] = 'builtin';
            $tables[$table]['schemaHash'] = $this->schemaHash($table, array(), $tables[$table]);
        }

        ksort($tables);
        return $tables;
    }

    public static function excludedTables(): array
    {
        return self::$excludedTables;
    }

    private function buildSpec(string $table, array $fields, ?object $workflow, array $uniqueKeys, ?array $indexedColumns): array
    {
        $fieldNames = array_map('strtolower', array_keys($fields));
        $fieldMap   = array_fill_keys($fieldNames, true);
        $primaryKey = null;
        $keyColumns = array();
        $idField      = null;
        $idDefinition = null;
        foreach($fields as $field => $definition)
        {
            if(strtolower($field) !== 'id') continue;
            $idField      = $field;
            $idDefinition = $definition;
            break;
        }
        $idUnique = $idDefinition !== null && strtoupper((string)($idDefinition->key ?? '')) === 'PRI';
        if(!$idUnique)
        {
            foreach($uniqueKeys as $columns)
            {
                if(count($columns) === 1 && strtolower((string)reset($columns)) === 'id')
                {
                    $idUnique = true;
                    break;
                }
            }
        }
        $idIncremental = $idField !== null &&
            $idUnique &&
            strtolower((string)($idDefinition->null ?? 'yes')) === 'no' &&
            preg_match('/^(?:tinyint|smallint|mediumint|int|integer|bigint|int2|int4|int8|serial|smallserial|bigserial)\b/i', (string)($idDefinition->type ?? '')) === 1;

        if($idIncremental)
        {
            $primaryKey = $idField;
            $keyColumns = array($idField);
        }
        else
        {
            $primary = array();
            foreach($fields as $field => $definition)
            {
                if(strtoupper((string)($definition->key ?? '')) === 'PRI') $primary[] = $field;
            }
            if(!$primary) $primary = reset($uniqueKeys) ?: array();
            $primary = array_values(array_filter($primary, static fn(string $field): bool => isset($fields[$field])));
            if(count($primary) === 1)
            {
                $primaryKey = $primary[0];
                $keyColumns = $primary;
            }
            elseif(count($primary) > 1)
            {
                $primaryKey = '_olap_key';
                $keyColumns = $primary;
            }
        }

        if($primaryKey === null) return array();

        $timeWatermark    = isset($fieldMap['editeddate']) ? 'editedDate' : (isset($fieldMap['lastediteddate']) ? 'lastEditedDate' : '');
        $createdWatermark = isset($fieldMap['createddate']) ? 'createdDate' : '';
        $deletedWatermark = isset($fieldMap['deleteddate']) ? 'deletedDate' : '';
        $primaryIsIncrementalId = strtolower((string)$primaryKey) === 'id' && $idIncremental;
        if($primaryIsIncrementalId && $timeWatermark !== '')
        {
            $mode = 'rewrite';
        }
        elseif($primaryIsIncrementalId)
        {
            $mode = 'append';
        }
        else
        {
            $mode = 'snapshot';
        }

        $excluded = array();
        foreach(array_keys($fields) as $field)
        {
            if($this->isSensitiveField($field)) $excluded[] = $field;
        }

        $spec = array(
            'mode'       => $mode,
            'primaryKey' => $primaryKey,
            'dynamic'    => true,
            'sourceType' => $workflow === null ? 'builtin' : 'workflow',
            'syncInterval' => $workflow === null ? 3600 : 900,
        );
        if($mode === 'append' || $mode === 'rewrite') $spec['idWatermark'] = 'id';
        if($mode === 'rewrite')
        {
            $spec['timeWatermark']    = $timeWatermark;
            $changeWatermarks = array();
            if($createdWatermark !== '' && ($indexedColumns === null || isset($indexedColumns[strtolower($createdWatermark)]))) $changeWatermarks[] = $createdWatermark;
            $changeWatermarks[] = $timeWatermark;
            if($deletedWatermark !== '' && ($indexedColumns === null || isset($indexedColumns[strtolower($deletedWatermark)]))) $changeWatermarks[] = $deletedWatermark;
            $spec['changeWatermarks'] = array_values(array_unique($changeWatermarks));
        }
        if(!empty($keyColumns)) $spec['keyColumns'] = array_values($keyColumns);
        if($primaryKey === '_olap_key') $spec['syntheticKey'] = true;
        if($excluded) $spec['excludedColumns'] = array_values(array_unique($excluded));
        if($workflow !== null)
        {
            $spec['workflowModule'] = $workflow->module ?? '';
            $spec['workflowName']   = $workflow->name ?? '';
            $spec['workflowType']   = $workflow->type ?? '';
        }
        $spec['schemaHash'] = $this->schemaHash($table, $fields, $spec);
        return $spec;
    }

    private function loadFields(): array
    {
        if(in_array($this->driver, array('mysql', 'oceanbase'), true))
        {
            $fields = $this->loadMySQLFields();
            if($fields !== array()) return $fields;
        }

        $tables = array();
        foreach($this->dao->showTables() as $row)
        {
            $values = (array)$row;
            $table  = (string)reset($values);
            if(!str_starts_with($table, $this->tablePrefix)) continue;
            $tables[$table] = $this->dao->descTable($table);
        }
        return $tables;
    }

    private function loadMySQLFields(): array
    {
        if($this->database === '') return array();

        $database = $this->quote($this->database);
        try
        {
            $tableRows = $this->dao->query(
                "SELECT TABLE_NAME AS table_name FROM INFORMATION_SCHEMA.TABLES " .
                "WHERE TABLE_SCHEMA = {$database} AND TABLE_TYPE = 'BASE TABLE'"
            )->fetchAll(PDO::FETCH_ASSOC);
            $tables = array();
            foreach($tableRows as $row)
            {
                $table = (string)($row['table_name'] ?? reset($row));
                if(str_starts_with($table, $this->tablePrefix)) $tables[$table] = true;
            }
            if(!$tables) return array();

            $columnRows = $this->dao->query(
                "SELECT TABLE_NAME AS table_name, COLUMN_NAME AS column_name, COLUMN_TYPE AS column_type, " .
                "DATA_TYPE AS data_type, IS_NULLABLE AS is_nullable, COLUMN_KEY AS column_key " .
                "FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = {$database} ORDER BY TABLE_NAME, ORDINAL_POSITION"
            )->fetchAll(PDO::FETCH_ASSOC);
        }
        catch(Throwable $e)
        {
            return array();
        }

        $fields = array();
        foreach($columnRows as $row)
        {
            $table = (string)($row['table_name'] ?? '');
            if(!isset($tables[$table])) continue;
            $name = (string)($row['column_name'] ?? '');
            if($name === '') continue;
            $fields[$table][$name] = (object)array(
                'field' => $name,
                'type'  => (string)($row['column_type'] ?? $row['data_type'] ?? 'varchar'),
                'null'  => strtolower((string)($row['is_nullable'] ?? 'yes')) === 'yes' ? 'yes' : 'no',
                'key'   => (string)($row['column_key'] ?? ''),
            );
        }
        return $fields;
    }

    private function loadUniqueKeys(): array
    {
        try
        {
            if(in_array($this->driver, array('mysql', 'oceanbase'), true))
            {
                if($this->database === '') return array();
                $rows = $this->dao->query(
                    'SELECT TABLE_NAME AS table_name, INDEX_NAME AS index_name, COLUMN_NAME AS column_name ' .
                    'FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA = ' . $this->quote($this->database) .
                    ' AND NON_UNIQUE = 0 ORDER BY TABLE_NAME, INDEX_NAME, SEQ_IN_INDEX'
                )->fetchAll(PDO::FETCH_ASSOC);
            }
            else
            {
                $rows = $this->dao->query(
                    'SELECT tc.table_name AS table_name, tc.constraint_name AS index_name, kcu.column_name AS column_name ' .
                    'FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS tc ' .
                    'JOIN INFORMATION_SCHEMA.KEY_COLUMN_USAGE kcu ' .
                    'ON tc.constraint_name = kcu.constraint_name AND tc.constraint_schema = kcu.constraint_schema AND tc.table_schema = kcu.table_schema ' .
                    "WHERE tc.table_schema = " . $this->quote($this->schema) .
                    " AND tc.constraint_type IN ('PRIMARY KEY','UNIQUE') " .
                    'ORDER BY tc.table_name, tc.constraint_name, kcu.ordinal_position'
                )->fetchAll(PDO::FETCH_ASSOC);
            }
        }
        catch(Throwable $e)
        {
            return array();
        }

        $indexes = array();
        foreach($rows as $row)
        {
            $table = (string)($row['table_name'] ?? '');
            $index = (string)($row['index_name'] ?? '');
            $field = (string)($row['column_name'] ?? '');
            if($table === '' || $index === '' || $field === '') continue;
            $indexes[$table][$index][] = $field;
        }

        $keys = array();
        foreach($indexes as $table => $tableIndexes)
        {
            if(isset($tableIndexes['PRIMARY']))
            {
                $keys[$table]['PRIMARY'] = $tableIndexes['PRIMARY'];
                continue;
            }
            foreach($tableIndexes as $fields) $keys[$table][] = $fields;
        }
        return $keys;
    }

    /**
     * 发现各表可作为增量水位首列的索引。
     *
     * @access private
     * @return array|null null 表示驱动无法判断，调用方应按字段存在性保守处理。
     */
    private function loadIndexedColumns(): ?array
    {
        try
        {
            if(in_array($this->driver, array('mysql', 'oceanbase'), true))
            {
                if($this->database === '') return null;
                $rows = $this->dao->query(
                    'SELECT TABLE_NAME AS table_name, COLUMN_NAME AS column_name, SEQ_IN_INDEX AS seq_in_index ' .
                    'FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA = ' . $this->quote($this->database)
                )->fetchAll(PDO::FETCH_ASSOC);
            }
            else
            {
                $rows = $this->dao->query(
                    'SELECT c.relname AS table_name, a.attname AS column_name ' .
                    'FROM pg_index i ' .
                    'JOIN pg_class c ON c.oid = i.indrelid ' .
                    'JOIN pg_namespace n ON n.oid = c.relnamespace ' .
                    'JOIN pg_attribute a ON a.attrelid = c.oid AND a.attnum = i.indkey[0] ' .
                    "WHERE n.nspname = " . $this->quote($this->schema) . " AND c.relkind = 'r'"
                )->fetchAll(PDO::FETCH_ASSOC);
            }
        }
        catch(Throwable $e)
        {
            return null;
        }

        $indexed = array();
        foreach($rows as $row)
        {
            if(isset($row['seq_in_index']) && (int)$row['seq_in_index'] !== 1) continue;
            $table  = (string)($row['table_name'] ?? '');
            $column = strtolower((string)($row['column_name'] ?? ''));
            if($table === '' || $column === '') continue;
            $indexed[$table][$column] = true;
        }
        return $indexed;
    }

    private function loadWorkflowTables(): array
    {
        if(!defined('TABLE_WORKFLOW')) return array();

        try
        {
            $rows = $this->dao->query(
                'SELECT id,module,`table`,name,type,status FROM ' . TABLE_WORKFLOW .
                " WHERE buildin = 0 AND `table` <> '' AND type IN ('flow','table')"
            )->fetchAll(PDO::FETCH_OBJ);
        }
        catch(Throwable $e)
        {
            return array();
        }

        $tables = array();
        foreach($rows as $row)
        {
            $table = $this->logicalTable((string)$row->table);
            if($this->isExcluded($table)) continue;
            $tables[$table] = $row;
        }
        return $tables;
    }

    private function schemaHash(string $table, array $fields, array $spec): string
    {
        $schema = array();
        foreach($fields as $name => $definition)
        {
            $schema[$name] = array((string)($definition->type ?? ''), (string)($definition->null ?? ''));
        }
        ksort($schema);
        return hash('sha256', json_encode(array(
            'table'       => $table,
            'fields'      => $schema,
            'mode'        => $spec['mode'] ?? '',
            'primaryKey'  => $spec['primaryKey'] ?? '',
            'keyColumns'  => array_values($spec['keyColumns'] ?? array()),
            'timeWatermark' => $spec['timeWatermark'] ?? '',
            'changeWatermarks' => array_values($spec['changeWatermarks'] ?? array()),
            'synthetic'   => !empty($spec['syntheticKey']),
            'excluded'    => array_values($spec['excludedColumns'] ?? array()),
            'included'    => array_values($spec['includedColumns'] ?? array()),
            'where'       => $spec['where'] ?? '',
        ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    private function logicalTable(string $physical): string
    {
        $physical = strtolower(trim($physical, "`\" \t\n\r\0\x0B"));
        if(str_starts_with($physical, $this->tablePrefix)) return 'zt_' . substr($physical, strlen($this->tablePrefix));
        return $physical;
    }

    private function physicalTable(string $table): string
    {
        return str_starts_with($table, 'zt_') ? $this->tablePrefix . substr($table, 3) : $table;
    }

    private function isExcluded(string $table): bool
    {
        return in_array(strtolower($table), self::$excludedTables, true);
    }

    private function isSensitiveField(string $field): bool
    {
        return preg_match('/(password|passwd|token|secret|license|privatekey|sessionid|session|cookie|apikey)/i', $field) === 1;
    }

    private function quote(string $value): string
    {
        if(method_exists($this->dao, 'quote')) return $this->dao->quote($value);
        return "'" . str_replace("'", "''", $value) . "'";
    }
}
