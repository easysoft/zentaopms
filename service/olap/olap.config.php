<?php
/**
 * 独立 OLAP sidecar 的 PHP 端配置。
 */
class olapConfig
{
    private const LOGICAL_VIEWS = array(
        'ztv_bug',
        'ztv_bugbuild',
        'ztv_build',
        'ztv_casestep',
        'ztv_dayactions',
        'ztv_daybugopen',
        'ztv_daybugresolve',
        'ztv_dayeffort',
        'ztv_daystoryclose',
        'ztv_daystoryopen',
        'ztv_daytaskfinish',
        'ztv_daytaskopen',
        'ztv_dayuserlogin',
        'ztv_execution',
        'ztv_executionsummary',
        'ztv_normalproduct',
        'ztv_product',
        'ztv_productbugs',
        'ztv_productplan',
        'ztv_productstories',
        'ztv_project',
        'ztv_projectbugs',
        'ztv_projectnotpl',
        'ztv_projectstories',
        'ztv_projectsummary',
        'ztv_projectteams',
        'ztv_release',
        'ztv_story',
        'ztv_task',
        'ztv_tasknotpl',
        'ztv_testcase',
        'ztv_testresult',
        'ztv_testrun',
        'ztv_testtask',
    );

    private static ?object $config = null;

    public static function configure(?object $config = null): void
    {
        self::$config = $config;
    }

    public static function enabled(): bool
    {
        return self::engine() === 'duckdb';
    }

    /**
     * 当前分析引擎。
     *
     * @access public
     * @return string
     */
    public static function engine(): string
    {
        $engine = self::$config === null ? '' : strtolower(trim((string)(self::$config->engine ?? '')));
        if(in_array($engine, array('business', 'duckdb'), true)) return $engine;
        return self::$config !== null && !empty(self::$config->enabled) ? 'duckdb' : 'business';
    }

    public static function port(): int
    {
        if(self::$config !== null && !empty(self::$config->port))
        {
            $port = (int)self::$config->port;
            if($port > 0 && $port <= 65535) return $port;
        }
        $port = (int)getenv('ZENTAO_OLAP_PORT');
        return $port > 0 && $port <= 65535 ? $port : 8083;
    }

    public static function dataRoot(): string
    {
        $configured = self::$config === null ? '' : trim((string)(self::$config->dataRoot ?? ''));
        if($configured !== '') return self::normalizeDirectory($configured);
        $root = trim((string)getenv('ZENTAO_OLAP_DATA_ROOT'));
        if($root === '') $root = '/var/lib/zentao-olap';
        return self::normalizeDirectory($root);
    }

    /**
     * 校验 OLAP 数据目录不能位于 Web 根目录中。
     *
     * @param  string $dataRoot
     * @param  string $basePath
     * @param  string $webRoot
     * @access public
     * @return string
     */
    public static function validateDataRoot(string $dataRoot, string $basePath, string $webRoot): string
    {
        $dataRoot = trim($dataRoot);
        if($dataRoot === '') return 'olap_data_root_empty';
        if(!self::isAbsolutePath($dataRoot)) return 'olap_data_root_relative';
        if(self::isFilesystemRoot($dataRoot)) return 'olap_data_root_invalid';

        $lexicalRoot = self::collapsePath($dataRoot, $basePath);
        $resolvedRoot = self::resolvePath($dataRoot, $basePath);
        $resolvedWeb  = self::resolvePath($webRoot, $basePath);
        if($lexicalRoot === '' || $resolvedRoot === '' || $resolvedWeb === '' ||
            self::isFilesystemRoot($lexicalRoot) || self::isFilesystemRoot($resolvedRoot))
        {
            return 'olap_data_root_invalid';
        }
        if(self::pathIsInside($lexicalRoot, $resolvedWeb) || self::pathIsInside($resolvedRoot, $resolvedWeb))
        {
            return 'olap_data_root_in_web_root';
        }
        return '';
    }

    /**
     * 仅按路径字符串判断两个位置是否相同，不访问目录。
     *
     * @param  string $left
     * @param  string $right
     * @param  string $basePath
     * @access public
     * @return bool
     */
    public static function sameLexicalPath(string $left, string $right, string $basePath): bool
    {
        $leftPath  = self::collapsePath($left, $basePath);
        $rightPath = self::collapsePath($right, $basePath);
        if(PHP_OS_FAMILY === 'Windows')
        {
            $leftPath  = strtolower($leftPath);
            $rightPath = strtolower($rightPath);
        }
        return $leftPath !== '' && $leftPath === $rightPath;
    }

    /**
     * 查询桥地址。
     *
     * @access public
     * @return string
     */
    public static function queryURL(): string
    {
        $url = trim((string)getenv('ZENTAO_OLAP_QUERY_URL'));
        return $url !== '' ? $url : 'http://127.0.0.1:' . self::port() . '/internal/runtime/olap/v1/query';
    }

    /**
     * 同步桥地址。
     *
     * @access public
     * @return string
     */
    public static function publishURL(): string
    {
        $url = trim((string)getenv('ZENTAO_OLAP_PUBLISH_URL'));
        if($url !== '') return $url;
        return 'http://127.0.0.1:' . self::port() . '/internal/runtime/olap/v1/publish';
    }

    /**
     * 取消发布地址。
     *
     * @access public
     * @return string
     */
    public static function unpublishURL(): string
    {
        return 'http://127.0.0.1:' . self::port() . '/internal/runtime/olap/v1/unpublish';
    }

    /**
     * 数据集标识绑定地址。
     *
     * @access public
     * @return string
     */
    public static function datasetClaimURL(): string
    {
        return 'http://127.0.0.1:' . self::port() . '/internal/runtime/olap/v1/dataset/claim';
    }

    /**
     * 是否由 zentao-runtime 宿主桥接发布与查询。
     *
     * 宿主模式下数据集目录由 Runtime 按应用分配，不在 sidecar 数据目录中，
     * 不参与多节点数据集标识校验。
     *
     * @access public
     * @return bool
     */
    public static function hostedBridge(): bool
    {
        return trim((string)getenv('ZENTAO_OLAP_PUBLISH_URL')) !== '';
    }

    /**
     * 当前请求配置中的数据集标识。
     *
     * 多节点共享同一 dataRoot（NFS）时，所有节点的查询、发布都携带该标识，
     * Runtime 校验 dataRoot 下的 dataset.id，挂载错误的节点直接报错。
     *
     * @access public
     * @return string
     */
    public static function datasetID(): string
    {
        if(self::hostedBridge() || self::$config === null) return '';
        $id = strtolower(trim((string)(self::$config->datasetID ?? '')));
        return self::validDatasetID($id) ? $id : '';
    }

    /**
     * 数据集标识格式校验。
     *
     * @param  string $id
     * @access public
     * @return bool
     */
    public static function validDatasetID(string $id): bool
    {
        return preg_match('/^[a-f0-9]{32}$/', $id) === 1;
    }

    public static function statusURL(): string
    {
        return 'http://127.0.0.1:' . self::port() . '/internal/runtime/olap/v1/status';
    }

    /**
     * PHP 与 sidecar 共享的 staging 目录。
     *
     * @access public
     * @return string
     */
    public static function stagingDir(): string
    {
        $path = trim((string)getenv('ZENTAO_OLAP_STAGING_DIR'));
        if($path === '') $path = self::joinPath(self::dataRoot(), 'staging');
        $path = self::normalizeDirectory($path);
        return str_ends_with($path, DIRECTORY_SEPARATOR) ? $path : $path . DIRECTORY_SEPARATOR;
    }

    /**
     * 查询/同步共享 Token。
     *
     * @access public
     * @return string
     */
    public static function token(): string
    {
        $token = trim((string)getenv('ZENTAO_OLAP_TOKEN'));
        if($token !== '') return $token;

        $file = trim((string)getenv('ZENTAO_OLAP_TOKEN_FILE'));
        if($file === '') $file = self::joinPath(self::dataRoot(), 'token');
        if(!is_file($file)) return '';
        return trim((string)@file_get_contents($file));
    }

    /**
     * 查询协议版本。
     *
     * @access public
     * @return string
     */
    public static function schema(): string
    {
        return '1';
    }

    /**
     * 单次查询最大返回行数。
     *
     * @access public
     * @return int
     */
    public static function maxRows(): int
    {
        $maxRows = (int)getenv('ZENTAO_OLAP_MAX_ROWS');
        return $maxRows > 0 ? $maxRows : 10000;
    }

    /**
     * 单条业务库同步查询的最长执行时间，单位秒。
     *
     * @access public
     * @return int
     */
    public static function syncQueryTimeout(): int
    {
        $timeout = (int)getenv('ZENTAO_OLAP_QUERY_TIMEOUT');
        if($timeout <= 0) $timeout = 120;
        return max(5, min(1800, $timeout));
    }

    /**
     * 单次 sidecar 发布请求的最长执行时间，单位秒。
     *
     * @access public
     * @return int
     */
    public static function syncPublishTimeout(): int
    {
        $timeout = (int)getenv('ZENTAO_OLAP_PUBLISH_TIMEOUT');
        if($timeout <= 0) $timeout = 180;
        return max(5, min(1800, $timeout));
    }

    /**
     * OLAP 全局及单表租约时长，单位秒。
     *
     * @access public
     * @return int
     */
    public static function syncLeaseSeconds(): int
    {
        $seconds = (int)getenv('ZENTAO_OLAP_LEASE_SECONDS');
        if($seconds <= 0) $seconds = 300;
        return max(60, min(1800, $seconds));
    }

    /**
     * 运行心跳失效阈值，单位秒。
     *
     * @access public
     * @return int
     */
    public static function syncRunStaleSeconds(): int
    {
        $seconds = (int)getenv('ZENTAO_OLAP_RUN_STALE_SECONDS');
        if($seconds <= 0) $seconds = 180;
        return max(30, min(1800, $seconds));
    }

    /**
     * Runtime 数据集使用的逻辑表白名单。
     *
     * @access public
     * @return array
     */
    public static function tables(): array
    {
        return array_keys(olapSyncConfig::all()['tables']);
    }

    /**
     * Runtime 内置逻辑视图名称。
     *
     * @access public
     * @return array
     */
    public static function logicalViews(): array
    {
        return self::LOGICAL_VIEWS;
    }

    /**
     * 判断路径是否为绝对路径。
     *
     * @param  string $path
     * @access public
     * @return bool
     */
    public static function isAbsolutePath(string $path): bool
    {
        if(PHP_OS_FAMILY === 'Windows') return preg_match('/^(?:[A-Za-z]:[\\\\\/]|\\\\\\\\)/', $path) === 1;
        return str_starts_with($path, DIRECTORY_SEPARATOR);
    }

    private static function normalizeDirectory(string $path): string
    {
        $path = trim($path);
        if($path === '') return '';
        if(preg_match('/^[\\\\\/]+$/', $path) === 1) return DIRECTORY_SEPARATOR;
        if(PHP_OS_FAMILY === 'Windows' && preg_match('/^[A-Za-z]:[\\\\\/]$/', $path))
        {
            return strtoupper(substr($path, 0, 2)) . DIRECTORY_SEPARATOR;
        }
        return rtrim($path, '/\\');
    }

    private static function joinPath(string $directory, string $child): string
    {
        $directory = self::normalizeDirectory($directory);
        if($directory === '') return $child;
        return (str_ends_with($directory, DIRECTORY_SEPARATOR) ? $directory : $directory . DIRECTORY_SEPARATOR) . ltrim($child, '/\\');
    }

    private static function isFilesystemRoot(string $path): bool
    {
        $path = str_replace('\\', '/', trim($path));
        if($path === '/') return true;
        if(PHP_OS_FAMILY !== 'Windows') return false;

        if(preg_match('/^[A-Za-z]:\/?$/', $path) === 1) return true;
        return preg_match('/^\/\/[^\/]+\/[^\/]+\/?$/', $path) === 1;
    }

    /**
     * 解析路径，包括不存在的末尾目录和符号链接。
     *
     * @param  string $path
     * @param  string $basePath
     * @access private
     * @return string
     */
    private static function resolvePath(string $path, string $basePath): string
    {
        if($path === '') return '';
        $path     = self::collapsePath($path, $basePath);
        $realPath = realpath($path);
        if($realPath !== false) return self::collapsePath($realPath, $basePath);

        $missing = array();
        $probe   = $path;
        while(!file_exists($probe))
        {
            $parent = dirname($probe);
            if($parent === $probe) break;
            array_unshift($missing, basename($probe));
            $probe = $parent;
        }

        $realPath = realpath($probe);
        if($realPath !== false) $probe = $realPath;
        foreach($missing as $part) $probe = rtrim($probe, '/\\') . DIRECTORY_SEPARATOR . $part;
        return self::collapsePath($probe, $basePath);
    }

    /**
     * 按词法折叠路径。
     *
     * @param  string $path
     * @param  string $basePath
     * @access private
     * @return string
     */
    private static function collapsePath(string $path, string $basePath): string
    {
        $path = str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, trim($path));
        if(!self::isAbsolutePath($path)) $path = rtrim($basePath, '/\\') . DIRECTORY_SEPARATOR . $path;

        $prefix = '';
        if(PHP_OS_FAMILY === 'Windows' && preg_match('/^[A-Za-z]:/', $path, $matches))
        {
            $prefix = strtoupper($matches[0]) . DIRECTORY_SEPARATOR;
            $path   = substr($path, 2);
        }
        elseif(str_starts_with($path, DIRECTORY_SEPARATOR))
        {
            $prefix = DIRECTORY_SEPARATOR;
        }

        $parts = array();
        foreach(explode(DIRECTORY_SEPARATOR, $path) as $part)
        {
            if($part === '' || $part === '.') continue;
            if($part === '..')
            {
                if($parts) array_pop($parts);
                continue;
            }
            $parts[] = $part;
        }

        return $prefix . implode(DIRECTORY_SEPARATOR, $parts);
    }

    /**
     * 判断路径是否位于指定目录中。
     *
     * @param  string $path
     * @param  string $root
     * @access private
     * @return bool
     */
    private static function pathIsInside(string $path, string $root): bool
    {
        $path = rtrim($path, '/\\');
        $root = rtrim($root, '/\\');
        if(PHP_OS_FAMILY === 'Windows')
        {
            $path = strtolower($path);
            $root = strtolower($root);
        }
        return $path === $root || str_starts_with($path, $root . DIRECTORY_SEPARATOR);
    }
}
