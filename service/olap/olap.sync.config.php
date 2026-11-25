<?php
/**
 * OLAP 数据同步表规格。
 *
 * mode:
 * - snapshot: 每轮生成完整快照。
 * - append:   只读取新增记录。
 * - rewrite:  按稳定 bucket 重写受影响数据。
 *
 * rewrite 表的 changeWatermarks 由 ID 上界和重叠时间窗口共同生成候选 bucket。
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
        if(self::$catalog !== null) self::$config['tables'] = self::$catalog->discover();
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
        $changeWatermarks = array('createdDate', 'editedDate', 'deletedDate');

        return array(
            'defaults' => array(
                'overlapSeconds'        => 600,
                'bucketSize'            => 100000,
                'syncInterval'          => 900,
                'fullReconcileInterval' => 86400,
            ),
            'tables' => array(
                'zt_bug'            => array('mode' => 'rewrite', 'primaryKey' => 'id', 'idWatermark' => 'id', 'timeWatermark' => 'editedDate', 'changeWatermarks' => $changeWatermarks, 'excludedColumns' => array('mailto', 'notifyEmail'), 'bucketSize' => 100000),
                'zt_task'           => array('mode' => 'rewrite', 'primaryKey' => 'id', 'idWatermark' => 'id', 'timeWatermark' => 'editedDate', 'changeWatermarks' => $changeWatermarks, 'excludedColumns' => array('mailto'), 'bucketSize' => 100000),
                'zt_story'          => array('mode' => 'rewrite', 'primaryKey' => 'id', 'idWatermark' => 'id', 'timeWatermark' => 'editedDate', 'changeWatermarks' => $changeWatermarks, 'bucketSize' => 100000),
                'zt_project'        => array('mode' => 'rewrite', 'primaryKey' => 'id', 'idWatermark' => 'id', 'timeWatermark' => 'editedDate', 'changeWatermarks' => $changeWatermarks, 'excludedColumns' => array('whitelist'), 'bucketSize' => 100000),
                'zt_case'           => array('mode' => 'rewrite', 'primaryKey' => 'id', 'idWatermark' => 'id', 'timeWatermark' => 'editedDate', 'changeWatermarks' => $changeWatermarks, 'bucketSize' => 100000),
                'zt_product'        => array('mode' => 'snapshot', 'primaryKey' => 'id'),
                'zt_user'           => array('mode' => 'snapshot', 'primaryKey' => 'id', 'excludedColumns' => array('password', 'resetToken', 'resetExpired', 'token', 'secret')),
                'zt_dept'           => array('mode' => 'snapshot', 'primaryKey' => 'id'),
                'zt_effort'         => array('mode' => 'snapshot', 'primaryKey' => 'id'),
                'zt_todo'           => array('mode' => 'snapshot', 'primaryKey' => 'id'),
                'zt_testtask'       => array('mode' => 'snapshot', 'primaryKey' => 'id', 'excludedColumns' => array('mailto', 'report')),
                'zt_testresult'     => array('mode' => 'snapshot', 'primaryKey' => 'id'),
                'zt_build'          => array('mode' => 'snapshot', 'primaryKey' => 'id', 'excludedColumns' => array('scmPath', 'filePath')),
                'zt_casestep'       => array('mode' => 'snapshot', 'primaryKey' => 'id'),
                'zt_compile'        => array(
                    'mode'            => 'snapshot',
                    'primaryKey'      => 'id',
                    'optional'        => true,
                    'excludedColumns' => array('logs'),
                    'emptyColumns'    => array(
                        'id'          => 'BIGINT',
                        'name'        => 'VARCHAR',
                        'job'         => 'BIGINT',
                        'queue'       => 'BIGINT',
                        'status'      => 'VARCHAR',
                        'branch'      => 'VARCHAR',
                        'atTime'      => 'VARCHAR',
                        'testtask'    => 'BIGINT',
                        'tag'         => 'VARCHAR',
                        'times'       => 'BIGINT',
                        'createdBy'   => 'VARCHAR',
                        'createdDate' => 'TIMESTAMP',
                        'updateDate'  => 'TIMESTAMP',
                        'deleted'     => 'BIGINT',
                    ),
                ),
                'zt_config'         => array('mode' => 'snapshot', 'primaryKey' => 'id', 'includedColumns' => array('id', 'owner', 'module', 'section', 'key', 'value'), 'where' => "`owner` = 'system' AND `key` IN ('installedDate', 'version')"),
                'zt_doc'            => array('mode' => 'rewrite', 'primaryKey' => 'id', 'idWatermark' => 'id', 'timeWatermark' => 'editedDate', 'changeWatermarks' => $changeWatermarks, 'excludedColumns' => array('draft', 'editingDate', 'editedList', 'groups', 'users', 'readGroups', 'readUsers', 'mailto'), 'bucketSize' => 100000),
                'zt_module'         => array('mode' => 'snapshot', 'primaryKey' => 'id'),
                'zt_productplan'    => array('mode' => 'snapshot', 'primaryKey' => 'id'),
                'zt_projectproduct' => array('mode' => 'snapshot', 'primaryKey' => 'id'),
                'zt_projectstory'   => array('mode' => 'snapshot', 'primaryKey' => 'id'),
                'zt_release'        => array('mode' => 'snapshot', 'primaryKey' => 'id', 'excludedColumns' => array('mailto')),
                'zt_team'           => array('mode' => 'snapshot', 'primaryKey' => 'id'),
                'zt_testrun'        => array('mode' => 'rewrite', 'primaryKey' => 'id', 'idWatermark' => 'id', 'timeWatermark' => 'editedDate', 'changeWatermarks' => $changeWatermarks, 'bucketSize' => 100000),
                'zt_testsuite'      => array('mode' => 'snapshot', 'primaryKey' => 'id'),
            ),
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
