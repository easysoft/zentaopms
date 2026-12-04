<?php
/**
 * log 域类加载器。
 */
class logServiceLoader
{
    private static bool $registered = false;
    private static array $classes = array(
        'logIdentity'     => 'log.identity.php',
        'logRedact'       => 'log.redact.php',
        'logContext'      => 'log.context.php',
        'logFileBackend'  => 'file.backend.php',
        'logRows'         => 'log.rows.php',
        'logService'      => 'log.service.php',
        'logReader'       => 'log.reader.php',
        'apiAccessLog'    => 'api.access.class.php',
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
