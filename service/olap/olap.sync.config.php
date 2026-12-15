<?php
/**
 * OLAP 数据同步表规格。
 *
 * 所有同步表统一使用触发器捕获 UPDATE/DELETE，新增数据按自增 ID 增量读取。
 */
class olapSyncConfig
{
    private static ?array $config = null;
    private static ?olapSyncCatalog $catalog = null;
    private static ?int $syncIntervalSeconds = null;
    /**
     * 配置动态表目录。
     *
     * @param  object|null $dao
     * @param  string      $tablePrefix
     * @param  string      $driver
     * @param  string      $database
     * @param  string      $schema
     * @param  int|null    $syncIntervalSeconds
     * @access public
     * @return void
     */
    public static function configure(?object $dao = null, string $tablePrefix = 'zt_', string $driver = 'mysql', string $database = '', string $schema = 'public', ?int $syncIntervalSeconds = null): void
    {
        self::$syncIntervalSeconds = $syncIntervalSeconds !== null && $syncIntervalSeconds > 0 ? $syncIntervalSeconds : null;
        if($dao === null)
        {
            self::$catalog = null;
            self::$config  = null;
            return;
        }

        self::$catalog = new olapSyncCatalog($dao, $tablePrefix, $driver, $database, $schema, self::baseConfig()['tables']);
        self::$config  = null;
    }

    public static function clearCache(): void
    {
        self::$config = null;
    }

    /**
     * 获取全部配置。
     *
     * @access public
     * @return array
     */
    public static function all(): array
    {
        if(self::$config !== null) return self::$config;

        self::$config = self::baseConfig();
        if(self::$catalog === null && isset($GLOBALS['app']->dao))
        {
            $app = $GLOBALS['app'];
            self::configure(
                $app->dao,
                (string)$app->config->db->prefix,
                (string)$app->config->db->driver,
                (string)$app->config->db->name,
                (string)($app->config->db->schema ?? 'public'),
                isset($app->config->bi->olap->syncInterval) && (int)$app->config->bi->olap->syncInterval > 0 ? (int)$app->config->bi->olap->syncInterval * 60 : null
            );
            self::$config = self::baseConfig();
        }
        if(self::$catalog !== null) self::$config['tables'] = self::$catalog->discoverConfigured();
        if(self::$syncIntervalSeconds !== null)
        {
            self::$config['defaults']['syncInterval'] = self::$syncIntervalSeconds;
            foreach(self::$config['tables'] as $table => $spec) self::$config['tables'][$table]['syncInterval'] = self::$syncIntervalSeconds;
        }
        return self::$config;
    }

    /**
     * 内置表的人工同步规则。
     *
     * @access private
     * @return array
     */
    private static function baseConfig(): array
    {
        $tables = array(
            'zt_action'         => array('primaryKey' => 'id', 'idWatermark' => 'id'),
            'zt_bug'            => array('primaryKey' => 'id', 'idWatermark' => 'id', 'excludedColumns' => array('mailto', 'notifyEmail')),
            'zt_task'           => array('primaryKey' => 'id', 'idWatermark' => 'id', 'excludedColumns' => array('mailto')),
            'zt_story'          => array('primaryKey' => 'id', 'idWatermark' => 'id'),
            'zt_project'        => array('primaryKey' => 'id', 'idWatermark' => 'id', 'excludedColumns' => array('whitelist')),
            'zt_case'           => array('primaryKey' => 'id', 'idWatermark' => 'id'),
            'zt_product'        => array('primaryKey' => 'id', 'idWatermark' => 'id'),
            'zt_user'           => array('primaryKey' => 'id', 'idWatermark' => 'id', 'excludedColumns' => array('password', 'resetToken', 'resetExpired', 'token', 'secret')),
            'zt_dept'           => array('primaryKey' => 'id', 'idWatermark' => 'id'),
            'zt_effort'         => array('primaryKey' => 'id', 'idWatermark' => 'id'),
            'zt_todo'           => array('primaryKey' => 'id', 'idWatermark' => 'id'),
            'zt_testtask'       => array('primaryKey' => 'id', 'idWatermark' => 'id', 'excludedColumns' => array('mailto', 'report')),
            'zt_testresult'     => array('primaryKey' => 'id', 'idWatermark' => 'id'),
            'zt_build'          => array('primaryKey' => 'id', 'idWatermark' => 'id', 'excludedColumns' => array('scmPath', 'filePath')),
            'zt_casestep'       => array('primaryKey' => 'id', 'idWatermark' => 'id'),
            'zt_compile'        => array(
                'primaryKey'      => 'id',
                'idWatermark'     => 'id',
                'optional'        => true,
                'excludedColumns' => array('logs'),
            ),
            'zt_config'         => array('primaryKey' => 'id', 'idWatermark' => 'id', 'includedColumns' => array('id', 'owner', 'module', 'section', 'key', 'value'), 'where' => "`owner` = 'system' AND `key` IN ('installedDate', 'version')"),
            'zt_doc'            => array('primaryKey' => 'id', 'idWatermark' => 'id', 'excludedColumns' => array('draft', 'editingDate', 'editedList', 'groups', 'users', 'readGroups', 'readUsers', 'mailto')),
            'zt_module'         => array('primaryKey' => 'id', 'idWatermark' => 'id'),
            'zt_productplan'    => array('primaryKey' => 'id', 'idWatermark' => 'id'),
            'zt_projectproduct' => array('primaryKey' => 'id', 'idWatermark' => 'id'),
            'zt_projectstory'   => array('primaryKey' => 'id', 'idWatermark' => 'id'),
            'zt_release'        => array('primaryKey' => 'id', 'idWatermark' => 'id', 'excludedColumns' => array('mailto')),
            'zt_team'           => array('primaryKey' => 'id', 'idWatermark' => 'id'),
            'zt_testrun'        => array('primaryKey' => 'id', 'idWatermark' => 'id'),
            'zt_testsuite'      => array('primaryKey' => 'id', 'idWatermark' => 'id'),
        );
        foreach($tables as $table => $spec)
        {
            $tables[$table]['enabledPolicy'] = 'core';
        }

        return array(
            'defaults' => array(
                'bucketSize'            => 100000,
                'syncInterval'          => 900,
                'fullReconcileInterval' => 86400,
            ),
            'tables' => $tables,
        );
    }

    /**
     * 获取单表配置。
     *
     * @param  string $table
     * @access public
     * @return array|null
     */
    public static function get(string $table): ?array
    {
        return self::all()['tables'][$table] ?? null;
    }

    /**
     * 获取合并默认值后的单表配置。
     *
     * @param  string $table
     * @access public
     * @return array|null
     */
    public static function resolved(string $table): ?array
    {
        $config = self::all();
        if(!isset($config['tables'][$table])) return null;
        return array_merge($config['defaults'], $config['tables'][$table], array('sourceTable' => $table));
    }

    /**
     * 规范化人工同步选择。
     *
     * Multipart requests can deliver repeated array fields as a scalar, while
     * the browser sends the full selection as a JSON string.
     *
     * @param  mixed $tables
     * @access public
     * @return array
     */
    public static function normalizeTables(mixed $tables): array
    {
        if(is_string($tables))
        {
            $decoded = json_decode($tables, true);
            $tables  = is_array($decoded) ? $decoded : array($tables);
        }
        if(!is_array($tables)) return array();

        $normalized = array();
        foreach($tables as $table)
        {
            if(!is_string($table)) continue;
            $table = trim($table);
            if($table !== '') $normalized[] = $table;
        }
        return array_values(array_unique($normalized));
    }

    /**
     * 获取后台可配置的候选表。
     *
     * @access public
     * @return array
     */
    public static function candidates(): array
    {
        $tables   = self::$catalog === null ? self::baseConfig()['tables'] : self::$catalog->discover();
        $excluded = array_fill_keys(self::excludedTables(), true);
        foreach($tables as $table => $spec)
        {
            if(isset($excluded[strtolower($table)])) unset($tables[$table]);
        }
        return $tables;
    }

    /**
     * 获取来源表行数和大小估算。
     *
     * @access public
     * @return array
     */
    public static function tableStatistics(): array
    {
        if(self::$catalog === null) return array();
        return self::$catalog->tableStatistics();
    }

    /**
     * 获取当前启用同步的表。
     *
     * @access public
     * @return array
     */
    public static function activeTables(): array
    {
        $tables = array();
        foreach(self::all()['tables'] as $table => $spec)
        {
            if(in_array((string)($spec['enabledPolicy'] ?? 'core'), array('core', 'on_demand'), true)) $tables[] = $table;
        }
        return $tables;
    }

    /**
     * 获取内置核心表。
     *
     * @access public
     * @return array
     */
    public static function coreTables(): array
    {
        $tables = array();
        foreach(self::all()['tables'] as $table => $spec)
        {
            if(($spec['enabledPolicy'] ?? 'core') === 'core') $tables[] = $table;
        }
        return $tables;
    }

    /**
     * 已退役或禁止同步的表。
     *
     * @access public
     * @return array
     */
    public static function excludedTables(): array
    {
        return olapSyncCatalog::excludedTables();
    }
}
