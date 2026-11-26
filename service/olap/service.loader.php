<?php
/**
 * OLAP 域类加载器。
 */
class olapServiceLoader
{
    private static bool $registered = false;
    private static array $classes = array(
        'olapConfig'        => 'olap.config.php',
        'olapClient'        => 'olap.client.php',
        'olapDatabaseGuard' => 'olap.database.guard.php',
        'olapCompiler'      => 'olap.compiler.php',
        'olapSqlResolver'   => 'olap.sql.resolver.php',
        'olapSyncCatalog'   => 'olap.sync.catalog.php',
        'olapSyncConfig'    => 'olap.sync.config.php',
        'olapSyncPlan'      => 'olap.sync.plan.php',
        'olapSyncState'     => 'olap.sync.state.php',
        'olapSyncLease'     => 'olap.sync.lease.php',
        'olapSyncService'   => 'olap.sync.service.php',
        'olapSyncRunner'    => 'olap.sync.runner.php',
        'olapService'       => 'olap.service.php',
    );

    public static function register(): void
    {
        if(self::$registered) return;
        self::$registered = true;
        spl_autoload_register(static function(string $class): void
        {
            if(!isset(self::$classes[$class])) return;
            $file = __DIR__ . DIRECTORY_SEPARATOR . self::$classes[$class];
            if(is_file($file)) require_once $file;
        });
    }
}
