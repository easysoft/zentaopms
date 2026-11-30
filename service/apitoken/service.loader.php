<?php
/**
 * apitoken 域类加载器。
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @package     apitoken
 * @link        https://www.zentao.net
 */
class apiTokenServiceLoader
{
    private static bool $registered = false;
    private static array $classes = array(
        'apiTokenService' => 'api.token.service.php',
    );

    /**
     * 注册按需自动加载。
     *
     * @access public
     * @return void
     */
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
