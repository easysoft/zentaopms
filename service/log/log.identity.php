<?php
/**
 * 日志节点指纹：本地服务端 IP 集合 + 规范化安装路径。
 *
 * 默认直接计算，不读取本地状态文件。结果在当前进程内缓存。
 */
class logIdentity
{
    private static array $cache = array();

    /**
     * 获取当前应用节点的日志标识。
     */
    public static function forApp(object $app): string
    {
        $path = isset($app->basePath) && is_string($app->basePath) ? $app->basePath : '';
        if($path === '' && isset($app->appRoot) && is_string($app->appRoot)) $path = $app->appRoot;
        $path = self::canonicalPath($path);
        if(isset(self::$cache[$path])) return self::$cache[$path];

        $ips = self::localIPs();
        sort($ips, SORT_STRING);
        $autoKey = substr(hash('sha256', implode(',', $ips) . "\0" . $path), 0, 32);

        $label = trim((string)getenv('ZENTAO_NODE_ID'));
        $label = self::safeSegment($label);
        $key   = $label === '' ? $autoKey : $label . '-' . $autoKey;

        self::$cache[$path] = $key;
        return $key;
    }

    /**
     * 为独立 CLI 日志器生成节点标识。
     */
    public static function forRoot(string $basePath): string
    {
        $app = new stdClass();
        $app->basePath = $basePath;
        return self::forApp($app);
    }

    /**
     * 本地非回环 IP 集合。
     */
    public static function localIPs(): array
    {
        $ips = array();
        if(function_exists('net_get_interfaces'))
        {
            $interfaces = @net_get_interfaces();
            if(is_array($interfaces))
            {
                foreach($interfaces as $interface)
                {
                    foreach((array)($interface['unicast'] ?? array()) as $address)
                    {
                        $ip = (string)($address['address'] ?? '');
                        if(self::isUsableIP($ip)) $ips[$ip] = $ip;
                    }
                }
            }
        }

        if(empty($ips))
        {
            $serverAddress = (string)($_SERVER['SERVER_ADDR'] ?? '');
            if(self::isUsableIP($serverAddress)) $ips[$serverAddress] = $serverAddress;

            $host = php_uname('n');
            if($host !== '')
            {
                foreach((array)@gethostbynamel($host) as $ip)
                {
                    if(self::isUsableIP((string)$ip)) $ips[(string)$ip] = (string)$ip;
                }
            }
        }

        if(empty($ips)) $ips['hostname:' . php_uname('n')] = 'hostname:' . php_uname('n');
        $ips = array_values($ips);
        sort($ips, SORT_STRING);
        return $ips;
    }

    private static function isUsableIP(string $ip): bool
    {
        $ip = trim(explode('%', $ip, 2)[0]);
        if($ip === '' || !filter_var($ip, FILTER_VALIDATE_IP)) return false;
        if($ip === '::1' || str_starts_with($ip, '127.')) return false;
        if(str_starts_with(strtolower($ip), 'fe80:')) return false;
        if(str_starts_with($ip, '169.254.')) return false;
        return true;
    }

    private static function canonicalPath(string $path): string
    {
        if($path === '') return '';
        $real = realpath($path);
        $path = $real !== false ? $real : $path;
        return rtrim(str_replace('\\', '/', $path), '/');
    }

    private static function safeSegment(string $value): string
    {
        if($value === '') return '';
        return substr((string)preg_replace('/[^A-Za-z0-9_.-]/', '_', $value), 0, 32);
    }
}
