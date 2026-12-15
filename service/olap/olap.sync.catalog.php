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
    private ?array $cachedFields = null;
    private ?array $cachedWorkflowTables = null;
    private static array $excludedTables = array(
        'zt_actionproduct',
        'zt_actionrecent',
        'zt_docaction',
        'zt_history',
        'zt_log',
        'zt_errorlog',
        'zt_errorlogreq',
        'zt_ai_timerlog',
        'zt_metriclib',
        'zt_ai_timerqueue',
        'zt_ai_vectorqueue',
        'zt_queue',
        'zt_queueexec',
        'zt_measqueue',
        'zt_rulequeue',
        'zt_duckdbqueue',
        'zt_servernode',
        'zt_olapsync',
        'zt_olapsyncrun',
        'zt_olapchange',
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
        $workflowTables = $this->loadWorkflowTables();
        $tables         = array();

        foreach($fieldsByTable as $physicalTable => $fields)
        {
            $table = $this->logicalTable($physicalTable);
            if($this->isExcluded($table) || empty($fields)) continue;

            $workflow = $workflowTables[$table] ?? null;
            $spec = $this->buildSpec($table, $fields, $workflow);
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
            continue;
        }

        ksort($tables);
        return $tables;
    }

    /**
     * 发现当前实际启用的来源表。
     *
     * 核心表由代码白名单提供，其他表只有在 zt_olapsync 中配置为
     * core/on_demand 后才进入同步目录。
     *
     * @access public
     * @return array
     */
    public function discoverConfigured(): array
    {
        $fieldsByTable  = $this->loadFields();
        $workflowTables = $this->loadWorkflowTables();
        $configured     = $this->loadConfiguredPolicies();
        $tables         = array();

        foreach($this->baseTables as $table => $baseSpec)
        {
            if($this->isExcluded($table)) continue;

            $physical = $this->physicalTable($table);
            $fields   = $fieldsByTable[$physical] ?? array();
            if(empty($fields))
            {
                if(!empty($baseSpec['optional'])) continue;
                $spec = $baseSpec;
                $spec['schemaHash'] = $this->schemaHash($table, array(), $spec);
            }
            else
            {
                $spec = $this->buildSpec($table, $fields, $workflowTables[$table] ?? null);
                $spec = array_merge($spec, $baseSpec);
                $spec['schemaHash'] = $this->schemaHash($table, $fields, $spec);
            }
            $policy = $configured[$table]['enabledPolicy'] ?? ($baseSpec['enabledPolicy'] ?? 'core');
            if(in_array($policy, array('disabled', 'forbidden'), true)) continue;
            $spec['enabledPolicy'] = $policy;
            $spec['sourceType']    = $configured[$table]['sourceType'] ?? ($spec['sourceType'] ?? 'builtin');
            if(!empty($fields)) $spec['schemaHash'] = $this->schemaHash($table, $fields, $spec);
            $tables[$table] = $spec;
        }

        foreach($configured as $table => $config)
        {
            if(isset($tables[$table]) || $this->isExcluded($table)) continue;
            if(!in_array($config['enabledPolicy'], array('core', 'on_demand'), true)) continue;

            $physical = $this->physicalTable($table);
            $fields   = $fieldsByTable[$physical] ?? array();
            if(empty($fields)) continue;

            $spec = $this->buildSpec($table, $fields, $workflowTables[$table] ?? null);
            if(!$spec) continue;
            $spec['enabledPolicy'] = $config['enabledPolicy'];
            $spec['sourceType']    = $config['sourceType'] ?: ($spec['sourceType'] ?? 'builtin');
            $spec['schemaHash']    = $this->schemaHash($table, $fields, $spec);
            $tables[$table] = $spec;
        }

        ksort($tables);
        return $tables;
    }

    public static function excludedTables(): array
    {
        return self::$excludedTables;
    }

    /**
     * 获取来源表行数和大小估算。
     *
     * @access public
     * @return array
     */
    public function tableStatistics(): array
    {
        try
        {
            if(in_array($this->driver, array('mysql', 'oceanbase'), true))
            {
                if($this->database === '') return array();
                $rows = $this->dao->query(
                    'SELECT TABLE_NAME AS table_name, TABLE_ROWS AS row_count, DATA_LENGTH + INDEX_LENGTH AS size_bytes ' .
                    "FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = " . $this->quote($this->database) . " AND TABLE_TYPE = 'BASE TABLE'"
                )->fetchAll(PDO::FETCH_ASSOC);
            }
            elseif(in_array($this->driver, array('postgres', 'pgsql', 'highgo', 'kingbase', 'gauss'), true))
            {
                $rows = $this->dao->query(
                    'SELECT c.relname AS table_name, GREATEST(c.reltuples, 0)::bigint AS row_count, ' .
                    'pg_total_relation_size(c.oid) AS size_bytes FROM pg_class c ' .
                    'JOIN pg_namespace n ON n.oid = c.relnamespace ' .
                    'WHERE n.nspname = ' . $this->quote($this->schema) . " AND c.relkind = 'r'"
                )->fetchAll(PDO::FETCH_ASSOC);
            }
            elseif($this->driver === 'dm')
            {
                $rows = $this->dao->query(
                    'SELECT TABLE_NAME AS table_name, NUM_ROWS AS row_count, BYTES AS size_bytes FROM USER_TABLES'
                )->fetchAll(PDO::FETCH_ASSOC);
            }
            else
            {
                return array();
            }
        }
        catch(Throwable $e)
        {
            return array();
        }

        $statistics = array();
        foreach($rows as $row)
        {
            $table = $this->logicalTable((string)($row['table_name'] ?? ''));
            if(!str_starts_with($table, 'zt_') || $this->isExcluded($table)) continue;
            $statistics[$table] = array(
                'rows'  => max(0, (int)($row['row_count'] ?? 0)),
                'bytes' => max(0, (int)($row['size_bytes'] ?? 0)),
            );
        }
        ksort($statistics);
        return $statistics;
    }

    private function buildSpec(string $table, array $fields, ?object $workflow): array
    {
        $fieldNames = array_map('strtolower', array_keys($fields));
        $fieldMap   = array_fill_keys($fieldNames, true);
        $idType     = isset($fields['id']) ? strtolower((string)($fields['id']->type ?? '')) : '';
        $idNumeric  = preg_match('/^(?:(?:tiny|small|medium|big)?int(?:eger)?|(?:big)?serial[248]?|int[248])(?:\b|\()/', $idType) === 1;
        if(!isset($fieldMap['id']) || !$idNumeric) return array();

        $excluded = array();
        foreach(array_keys($fields) as $field)
        {
            if($this->isSensitiveField($field)) $excluded[] = $field;
        }

        $spec = array(
            'primaryKey' => 'id',
            'idWatermark' => 'id',
            'keyColumns' => array('id'),
            'dynamic'    => true,
            'sourceType' => $workflow === null ? 'builtin' : 'workflow',
            'syncInterval' => $workflow === null ? 3600 : 900,
        );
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
        if($this->cachedFields !== null) return $this->cachedFields;

        if(in_array($this->driver, array('mysql', 'oceanbase'), true))
        {
            $fields = $this->loadMySQLFields();
            if($fields !== array()) return $this->cachedFields = $fields;
        }

        $tables = array();
        foreach($this->dao->showTables() as $row)
        {
            $values = (array)$row;
            $table  = (string)reset($values);
            if(!str_starts_with($table, $this->tablePrefix)) continue;
            $fields = array();
            foreach($this->dao->descTable($table) as $field => $definition)
            {
                if($this->isSafeFieldName((string)$field)) $fields[$field] = $definition;
            }
            $tables[$table] = $fields;
        }
        return $this->cachedFields = $tables;
    }

    /**
     * 读取表级启用策略。
     *
     * @access private
     * @return array
     */
    private function loadConfiguredPolicies(): array
    {
        try
        {
            $table       = $this->sqlIdentifier($this->tablePrefix . 'olapsync');
            $sourceTable = $this->sqlIdentifier('sourceTable');
            $sourceType  = $this->sqlIdentifier('sourceType');
            $policy      = $this->sqlIdentifier('enabledPolicy');
            $rows        = $this->dao->query(
                "SELECT {$sourceTable},{$sourceType},{$policy} FROM {$table}"
            )->fetchAll(PDO::FETCH_ASSOC);
        }
        catch(Throwable $e)
        {
            return array();
        }

        $config = array();
        foreach($rows as $row)
        {
            $table = strtolower((string)($row['sourceTable'] ?? ''));
            if($table === '') continue;
            $config[$table] = array(
                'sourceType'    => (string)($row['sourceType'] ?? 'builtin'),
                'enabledPolicy' => (string)($row['enabledPolicy'] ?? 'disabled'),
            );
        }
        return $config;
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
            if(!$this->isSafeFieldName($name)) continue;
            $fields[$table][$name] = (object)array(
                'field' => $name,
                'type'  => (string)($row['column_type'] ?? $row['data_type'] ?? 'varchar'),
                'null'  => strtolower((string)($row['is_nullable'] ?? 'yes')) === 'yes' ? 'yes' : 'no',
                'key'   => (string)($row['column_key'] ?? ''),
            );
        }
        return $fields;
    }

    private function loadWorkflowTables(): array
    {
        if($this->cachedWorkflowTables !== null) return $this->cachedWorkflowTables;
        if(!defined('TABLE_WORKFLOW')) return $this->cachedWorkflowTables = array();

        try
        {
            $table       = $this->sqlIdentifier($this->tablePrefix . 'workflow');
            $tableColumn = $this->sqlIdentifier('table');
            $rows = $this->dao->query(
                "SELECT id,module,{$tableColumn},name,type,status FROM {$table}" .
                " WHERE buildin = 0 AND {$tableColumn} <> '' AND type IN ('flow','table')"
            )->fetchAll(PDO::FETCH_OBJ);
        }
        catch(Throwable $e)
        {
            return $this->cachedWorkflowTables = array();
        }

        $tables = array();
        foreach($rows as $row)
        {
            $table = $this->logicalTable((string)$row->table);
            if($this->isExcluded($table)) continue;
            $tables[$table] = $row;
        }
        return $this->cachedWorkflowTables = $tables;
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
            'primaryKey'  => $spec['primaryKey'] ?? '',
            'keyColumns'  => array_values($spec['keyColumns'] ?? array()),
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

    private function isSafeFieldName(string $field): bool
    {
        return preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/D', $field) === 1;
    }

    private function quote(string $value): string
    {
        if(method_exists($this->dao, 'quote')) return $this->dao->quote($value);
        return "'" . str_replace("'", "''", $value) . "'";
    }

    private function sqlIdentifier(string $identifier): string
    {
        if(in_array($this->driver, array('mysql', 'oceanbase'), true)) return '`' . str_replace('`', '``', $identifier) . '`';
        return '"' . str_replace('"', '""', $identifier) . '"';
    }
}
