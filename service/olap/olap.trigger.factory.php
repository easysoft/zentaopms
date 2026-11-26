<?php
/**
 * OLAP 触发器方言工厂。
 */
class olapTriggerFactory
{
    private const DRIVER_MAP = array(
        'mysql'     => 'olapTriggerMysql',
        'oceanbase' => 'olapTriggerMysql',
        'postgres'  => 'olapTriggerPgsql',
        'pgsql'     => 'olapTriggerPgsql',
        'highgo'    => 'olapTriggerPgsql',
        'kingbase'  => 'olapTriggerPgsql',
        'gauss'     => 'olapTriggerPgsql',
        'dm'        => 'olapTriggerDm',
    );
    private static array $overrides = array();

    /**
     * 创建当前数据库的触发器方言。
     *
     * @param  string $driver
     * @param  string $tablePrefix
     * @param  string $database
     * @param  string $schema
     * @access public
     * @return olapTrigger
     */
    public static function create(string $driver, string $tablePrefix = 'zt_', string $database = '', string $schema = 'public'): olapTrigger
    {
        $driver = strtolower(trim($driver));
        if(!isset(self::DRIVER_MAP[$driver])) throw new InvalidArgumentException('unsupported OLAP trigger driver: ' . $driver);

        self::loadDialect($driver);
        $class = self::$overrides[$driver] ?? self::DRIVER_MAP[$driver];
        if(!class_exists($class)) throw new InvalidArgumentException('OLAP trigger dialect is unavailable: ' . $driver);
        return new $class($driver, $tablePrefix, $database, $schema);
    }

    /**
     * 从应用配置创建方言。
     *
     * @param  object $app
     * @access public
     * @return olapTrigger
     */
    public static function fromApp(object $app): olapTrigger
    {
        return self::create(
            (string)($app->config->db->driver ?? 'mysql'),
            (string)($app->config->db->prefix ?? 'zt_'),
            (string)($app->config->db->name ?? ''),
            (string)($app->config->db->schema ?? 'public')
        );
    }

    /**
     * 按驱动加载核心方言文件。
     *
     * @param  string $driver
     * @access private
     * @return void
     */
    private static function loadDialect(string $driver): void
    {
        $file = match($driver)
        {
            'mysql', 'oceanbase' => 'olap.trigger.mysql.php',
            'dm'                 => 'olap.trigger.dm.php',
            default              => 'olap.trigger.pgsql.php',
        };
        require_once __DIR__ . DIRECTORY_SEPARATOR . $file;

        /* 信创产品确有方言差异时，可在核心层增加同名子类覆盖。 */
        foreach(array('highgo', 'kingbase', 'gauss') as $vendor)
        {
            if($driver !== $vendor) continue;
            $class = 'olapTrigger' . ucfirst($vendor);
            $file  = __DIR__ . DIRECTORY_SEPARATOR . 'olap.trigger.' . $vendor . '.php';
            if(is_file($file))
            {
                require_once $file;
                if(class_exists($class)) self::$overrides[$vendor] = $class;
            }
        }
    }
}
