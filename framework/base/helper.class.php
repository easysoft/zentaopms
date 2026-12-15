<?php
declare(strict_types=1);
/**
 * ZenTaoPHP的baseHelper类。
 * The baseHelper class file of ZenTaoPHP framework.
 *
 * @package framework
 *
 * The author disclaims copyright to this source code. In place of
 * a legal notice, here is a blessing:
 *
 *  May you do good and not evil.
 *  May you find forgiveness for yourself and forgive others.
 *  May you share freely, never taking more than you give.
 */
class baseHelper
{
    /**
     * 已加载的目录.
     * The loaded directories.
     *
     * @static
     * @var array
     * @access public
     */
    static $loadedDirs = array();

    /**
     * 已经包含的文件.
     * The included files.
     *
     * @static
     * @var array
     * @access public
     */
    static $includedFiles = array();

    /**
     * 设置一个对象的成员变量。
     * Set the member's value of one object.
     * <code>
     * <?php
     * $lang->db->user = 'wwccss';
     * helper::setMember('lang', 'db.user', 'chunsheng.wang');
     * ?>
     * </code>
     * @param string    $objName    the var name of the object.
     * @param string    $key        the key of the member, can be parent.child.
     * @param mixed     $value      the value to be set.
     * @static
     * @access public
     * @return bool
     */
    static public function setMember($objName, $key, $value)
    {
        global ${$objName};
        if(!is_object(${$objName}) or empty($key)) return false;
        $key   = str_replace('.', '->', $key);
        $value = serialize($value);
        $code  = ("\${$objName}->{$key}=unserialize(<<<EOT\n$value\nEOT\n);");
        eval($code);
        return true;
    }

    /**
     * 生成一个模块方法的链接。control类的createLink实际上调用的是这个方法。
     * Create a link to a module's method, mapped in control class to call conveniently.
     *
     * <code>
     * <?php
     * helper::createLink('hello', 'index', 'var1=value1&var2=value2');
     * helper::createLink('hello', 'index', array('var1' => 'value1', 'var2' => 'value2');
     * ?>
     * </code>
     * @param string       $moduleName     module name, can pass appName like app.module.
     * @param string       $methodName     method name
     * @param string|array $vars           the params passed to the method, can be array('key' => 'value') or key1=value1&key2=value2) or key1=value1&key2=value2
     * @param string       $viewType       the view type
     * @param bool         $onlyBody       pass onlyBody=yes to the link thus the app can control the header and footer hide or show..
     * @static
     * @access public
     * @return string the link string.
     */
    static public function createLink(string $moduleName, string $methodName = 'index', string|array $vars = '', string $viewType = '', bool $onlyBody = false)
    {
        $link = null;
        /* 设置$appName和$moduleName。Set appName and moduleName. */
        global $app, $config;

        if(str_contains($moduleName, '.'))
        {
            [$appName, $moduleName] = explode('.', $moduleName);
        }
        else
        {
            $appName = $app->getAppName();
        }
        if(!empty($appName)) $appName .= '/';

        /* 处理$viewType和$vars。Set $viewType and $vars. */
        if(empty($viewType)) $viewType = $app->getViewType();
        if(!is_array($vars))
        {
            /* Prevent + from converting to spaces. */
            $vars = str_replace('+', '%2B', $vars);
            parse_str($vars, $vars);
        }

        /* 生成url链接的开始部分。Set the begin parts of the link. */
        /* API requests use GET internally, but links should keep the original site URL format. */
        $requestType = isset($config->originRequestType) ? $config->originRequestType : $config->requestType;

        if($requestType == 'PATH_INFO2')
        {
            $link = '/';
        }
        elseif($requestType == 'PATH_INFO')
        {
            $link = $config->webRoot . $appName;
        }
        elseif($app->apiVersion)
        {
            $link = $config->webRoot . 'index.php';
        }
        else
        {
            $link = $config->webRoot . $appName . basename((string) $_SERVER['SCRIPT_NAME']);
        }

        /**
         * #1: RequestType为GET。When the requestType is GET.
         * Input: moduleName=article&methodName=index&var1=value1. Output: ?m=article&f=index&var1=value1.
         *
         */
        if($requestType == 'GET')
        {
            $link .= "?{$config->moduleVar}=$moduleName&{$config->methodVar}=$methodName";
            if($viewType != 'html') $link .= "&{$config->viewVar}=" . $viewType;
            foreach($vars as $key => $value) $link .= "&$key=$value";

            return static::processOnlyBodyParam($link, $onlyBody);
        }

        /**
         * #2: 方法名不是默认值或者是默认值，但有传参。MethodName equals the default method or vars not empty.
         * Input: moduleName=article&methodName=view. Output: article-view.html
         * Input: moduleName=article&methodName=view. Output: article-index-abc.html
         *
         */
        if($methodName != $config->default->method or !empty($vars))
        {
            $link .= "$moduleName{$config->requestFix}$methodName";
            foreach($vars as $value) $link .= "{$config->requestFix}$value";
            $link .= '.' . $viewType;

            return static::processOnlyBodyParam($link, $onlyBody);
        }

        /**
         * #3: 方法名为默认值且没有传参且模块名为默认值。MethodName is the default and moduleName is default and vars empty.
         * Input: moduleName=index&methodName=index. Output: index.html
         *
         */
        if($moduleName == $config->default->module)
        {
            $link .= $config->default->method . '.' . $viewType;
            return static::processOnlyBodyParam($link, $onlyBody);
        }

        /**
         * #4: 方法名为默认值且没有传参且模块名不为默认值，viewType和app指定的相等。MethodName is default but moduleName not and viewType equal app's viewType..
         * Input: moduleName=article&methodName=index&viewType=html. Output: /article/
         *
         */
        if($viewType == $app->getViewType())
        {
            $link .= $moduleName . '.' . $viewType;
            return static::processOnlyBodyParam($link, $onlyBody);
        }

        /**
         * #5: 方法名为默认值且没有传参且模块名不为默认值，viewType有另外指定。MethodName is default but moduleName not and viewType no equls app's viewType.
         * Input: moduleName=article&methodName=index&viewType=json. Output: /article.json
         *
         */
        $link .= $moduleName . '.' . $viewType;
        return static::processOnlyBodyParam($link, $onlyBody);
    }

    /**
     * 处理onlyBody 参数。
     * Process the onlyBody param in url.
     *
     * 如果传参的时候设定了$onlyBody为真，或者当前页面请求中包含了onlybody=yes，在生成链接的时候继续追加。
     * If $onlyBody set to true or onlybody=yes in the url, append onlyBody param to the link.
     *
     * @param  string  $link
     * @param  bool    $onlyBody
     * @static
     * @access public
     * @return string
     */
    public static function processOnlyBodyParam($link, $onlyBody = false)
    {
        global $config;

        $sign = !str_contains($link, '?') ? "?" : "&";
        $appendString = '';
        if($onlyBody or (static::inOnlyBodyMode() && !static::isAjaxRequest('modal'))) $appendString = $sign . "onlybody=yes";
        if(static::isWithTID() and !str_contains($link, 'tid=')) $appendString .= empty($appendString) ? "{$sign}tid={$_GET['tid']}" : "&tid={$_GET['tid']}";
        return $link . $appendString;
    }

    /**
     * 检查是否是onlybody模式。
     * Check in only body mode or not.
     *
     * @access public
     * @return bool
     */
    public static function inOnlyBodyMode()
    {
        return (isset($_GET['onlybody']) and $_GET['onlybody'] == 'yes');
    }

    /**
     * Is with tid.
     *
     * @static
     * @access public
     * @return bool
     */
    public static function isWithTID()
    {
        global $config;
        return (!empty($config->tabSession) and isset($_GET['tid']));
    }

    /**
     * 检查是否启用APCu。
     * Check if APCu is enabled.
     *
     * @access public
     * @return bool
     */
    public static function isAPCuEnabled(): bool
    {
        return extension_loaded('apcu') && function_exists('apcu_enabled') && apcu_enabled();
    }

    /**
     * 使用helper::import()来引入文件，不要直接使用include或者require.
     * Using helper::import() to import a file, instead of include or require.
     *
     * @param string    $file   the file to be imported.
     * @static
     * @access public
     * @return bool
     */
    static public function import($file)
    {
        $file = realpath($file);
        if($file === false) return false;

        if(isset(static::$includedFiles[$file])) return true;
        if(!is_file($file)) return false;

        include $file;
        static::$includedFiles[$file] = true;
        return true;
    }

    /**
     * 使用helper::importControl()来引入Control文件，不要直接使用include或者require.
     * Using helper::importControl() to import a file, instead of include or require.
     *
     * @param string    $moduleName.
     * @static
     * @access public
     * @return bool
     */
    static public function importControl($moduleName)
    {
        global $app;
        return helper::import($app->getModulePath('', $moduleName) . 'control.php');
    }

    /**
     * 转义 'order by' 之后下一个关键字之前的SQL语句。Wrap partial sql after 'order by' keyword and before the next keyword such as 'limit'.
     * 将部分MySQL保留字用反引号包裹起来。Wrap some reserved word of MySQL in backticks.
     * 例如/example: 'order_desc' -> '`order` desc', 'order_asc' -> '`order` asc'
     * @see https://dev.mysql.com/doc/refman/en/identifiers.html
     * @see https://dev.mysql.com/doc/refman/en/keywords.html
     * @param  string $sql
     * @return string
     */
    static public function wrapSqlAfterOrderBy(string $sql): string
    {
        $sql = trim($sql);
        $sql = preg_replace('/_(asc|desc)$/i', ' $1', $sql);

        if(empty($sql)) return '';

        if(strpos($sql, ' ') === false and strpos($sql, ',') === false) return '`' . $sql . '`';

        $reservedWords = ['asc', 'desc', 'order', 'limit'];

        $sqlParts = explode(',', $sql);
        $wrappedParts = [];

        foreach ($sqlParts as $part)
        {
            if(in_array($part, $reservedWords))
            {
                $wrappedParts[] = '`' . $part . '`';
            }
            else
            {
                if(strpos($part, ' ') !== false)
                {
                    $part = preg_replace('/([0-9,a-z,A-Z$_]+) (asc|desc)/i', '`$1` $2', $part);
                    $wrappedParts[] = $part;
                }
                else
                {
                    $wrappedParts[] = '`' . $part . '`';
                }
            }
        }

        return implode(',', $wrappedParts);
    }

    /**
     * 将数组或者列表转化成 IN( 'a', 'b') 的形式。
     * Convert a list to  IN('a', 'b') string.
     *
     * @param   string|array $idList   列表，可以是数组或者用逗号隔开的列表。The id lists, can be a array or a string joined with comma.
     * @static
     * @access  public
     * @return  string  the string like IN('a', 'b').
     */
    static public function dbIN(string|array $idList)
    {
        if(is_array($idList))
        {
            foreach($idList as $key=>$value) $idList[$key] = self::escapeDBString((string) $value);
            $idCount = count($idList);
            if($idCount == 0) return "= NULL";
            if($idCount == 1) return "= '" . current($idList) . "'";
            return "IN ('" . join("','", $idList) . "')";
        }

        if(is_null($idList)) return '=NULL';

        if(!is_string($idList)) $idList = json_encode($idList);

        $idList = str_replace(',', "','", str_replace(' ', '', self::escapeDBString($idList)));
        if(substr_count($idList, ',') != 0) return "IN ('" . $idList . "')";

        return $idList == '' ? '= NULL' : "= '$idList'";
    }

    /**
     * 按当前数据库驱动转义字符串，结果需放在单引号中使用。
     * Escape a string by the current database driver, the result should be wrapped with single quotes.
     *
     * @param   string $value
     * @static
     * @access  private
     * @return  string
     */
    static private function escapeDBString(string $value): string
    {
        global $config;
        $driver = $config->db->driver ?? '';
        if(!$driver || in_array($driver, $config->mysqlDriverList ?? array('mysql'))) return addslashes($value);

        /* Backslashes may be literal in non-MySQL databases and dbh rewrites \' and \\ in INSERT/UPDATE, so the result must not contain any backslash. */
        return str_replace(array("'", '\\'), array("''", "'||CHR(92)||'"), $value);
    }

    /**
     * 安全的Base64编码，框架对'/'字符比较敏感，转换为'.'。
     * Create safe base64 encoded string for the framework.
     *
     * @param   string  $string   the string to encode.
     * @static
     * @access  public
     * @return  string  encoded string.
     */
    static public function safe64Encode($string)
    {
        return str_replace(array('/', '+'), array('.', '_'), base64_encode((string)$string));
    }

    /**
     * 解码base64，先将之前的'.' 转换回'/'
     * Decode the string encoded by safe64Encode.
     *
     * @param   string  $string   the string to decode
     * @static
     * @access  public
     * @return  string  decoded string.
     */
    static public function safe64Decode($string)
    {
        return base64_decode(str_replace(array('.', '_'), array('/', '+'), $string));
    }

    /**
     * JSON编码，自动处理转义的问题。
     * JSON encode, process the slashes.
     *
     * @param   mixed  $data   the object to encode
     * @static
     * @access  public
     * @return  string  decoded string.
     */
    static public function jsonEncode($data)
    {
        return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION);
    }

    /**
     * Encrypt password.
     *
     * @param  string    $password
     * @static
     * @access public
     * @return string
     */
    public static function encryptPassword($password)
    {
        global $config;

        $encrypted = '';
        if(!empty($config->encryptSecret) and $password)
        {
            $secret = $config->encryptSecret;
            $iv     = str_repeat("\0", 8);
            if(function_exists('mcrypt_encrypt'))
            {
                $encrypted = base64_encode((string) mcrypt_encrypt(MCRYPT_DES, substr((string) $secret, 0, 8), $password, MCRYPT_MODE_CBC, $iv));
            }
            elseif(function_exists('openssl_encrypt'))
            {
                /* Set password length to multiple of 8. For compatible mcrypt_encrypt function. */
                $oversize = strlen($password) % 8;
                if($oversize != 0) $password .= str_repeat("\0", 8 - $oversize);

                $encrypted = openssl_encrypt($password, 'DES-CBC', substr((string) $secret, 0, 8), OPENSSL_ZERO_PADDING, $iv);
            }
        }
        if(empty($encrypted)) $encrypted = $password;

        return $encrypted;
    }

    /**
     * Decrypt password.
     *
     * @param  string $password
     * @static
     * @access public
     * @return string
     */
    public static function decryptPassword($password)
    {
        global $config;

        $decryptedPassword = '';
        if(!empty($config->encryptSecret) and $password)
        {
            $secret = $config->encryptSecret;
            $iv     = str_repeat("\0", 8);
            if(function_exists('mcrypt_decrypt'))
            {
                $decryptedPassword = trim((string) mcrypt_decrypt(MCRYPT_DES, substr((string) $secret, 0, 8), base64_decode($password), MCRYPT_MODE_CBC, $iv));
            }
            elseif(function_exists('openssl_decrypt'))
            {
                $decryptedPassword = trim(openssl_decrypt($password, 'DES-CBC', substr((string) $secret, 0, 8), OPENSSL_ZERO_PADDING, $iv));
            }

            /* Check decrypted password. Judge whether there is garbled code. */
            $jsoned = json_encode($decryptedPassword);
            if($jsoned === 'null' or empty($jsoned)) $decryptedPassword = '';
        }
        if(empty($decryptedPassword)) $decryptedPassword = $password;

        $decryptedPassword = trim($decryptedPassword);
        return $decryptedPassword;
    }

    /**
     * 判断是否是utf8编码
     * Judge a string is utf-8 or not.
     *
     * @author hmdker@gmail.com
     * @param  string    $string
     * @see    http://php.net/manual/en/function.mb-detect-encoding.php
     * @static
     * @access public
     * @return bool
     */
    static public function isUTF8($string)
    {
        $c    = 0;
        $b    = 0;
        $bits = 0;
        $len  = strlen($string);
        for($i=0; $i<$len; $i++)
        {
            $c = ord($string[$i]);
            if($c > 128)
            {
                if(($c >= 254)) return false;
                elseif($c >= 252) $bits=6;
                elseif($c >= 248) $bits=5;
                elseif($c >= 240) $bits=4;
                elseif($c >= 224) $bits=3;
                elseif($c >= 192) $bits=2;
                else return false;
                if(($i+$bits) > $len) return false;
                while($bits > 1)
                {
                    $i++;
                    $b=ord($string[$i]);
                    if($b < 128 || $b > 191) return false;
                    $bits--;
                }
            }
        }
        return true;
    }

    /**
     * 去掉UTF-8 Bom头。
     * Remove UTF-8 Bom.
     *
     * @param  string|false    $string
     * @access public
     * @return string
     */
    public static function removeUTF8Bom(string|false $string): string
    {
        /* The ob_get_clean() will return false if output buffering isn't active. */
        if(!is_string($string)) return '';

        if(substr($string, 0, 3) == pack('CCC', 239, 187, 191)) return substr($string, 3);
        return $string;
    }

    /**
     * 增强substr方法：支持多字节语言，比如中文。
     * Enhanced substr version: support multibyte languages like Chinese.
     *
     * @param string    $string
     * @param int       $length
     * @param string    $append
     * @return string
     */
    public static function substr($string, $length, $append = '')
    {
        $rawString = $string;

        if(function_exists('mb_substr')) $string = mb_substr($string, 0, $length, 'utf-8');

        preg_match_all("/./su", $string, $data);
        $string = implode("", array_slice($data[0],  0, $length));

        return ($string != $rawString) ? $string . $append : $string;
    }

    /**
     * Get browser name and version.
     *
     * @access public
     * @return array
     */
    public static function getBrowser()
    {
        $browser = array('name'=>'unknown', 'version'=>'unknown');

        if(empty($_SERVER['HTTP_USER_AGENT'])) return $browser;

        $agent = $_SERVER["HTTP_USER_AGENT"];

        /* Chrome should check before safari.*/
        if(str_contains((string) $agent, 'Firefox')) $browser['name'] = "firefox";
        if(str_contains((string) $agent, 'Opera'))   $browser['name'] = 'opera';
        if(str_contains((string) $agent, 'Safari'))  $browser['name'] = 'safari';
        if(str_contains((string) $agent, 'Chrome'))  $browser['name'] = "chrome";

        // Check the name of browser
        if(str_contains((string) $agent, 'MSIE') || strpos((string) $agent, 'rv:11.0')) $browser['name'] = 'ie';
        if(str_contains((string) $agent, 'Edge')) $browser['name'] = 'edge';

        // Check the version of browser
        if(preg_match('/MSIE\s(\d+)\..*/i', (string) $agent, $regs))       $browser['version'] = $regs[1];
        if(preg_match('/FireFox\/(\d+)\..*/i', (string) $agent, $regs))    $browser['version'] = $regs[1];
        if(preg_match('/Opera[\s|\/](\d+)\..*/i', (string) $agent, $regs)) $browser['version'] = $regs[1];
        if(preg_match('/Chrome\/(\d+)\..*/i', (string) $agent, $regs))     $browser['version'] = $regs[1];

        if((!str_contains((string) $agent, 'Chrome')) && preg_match('/Safari\/(\d+)\..*$/i', (string) $agent, $regs)) $browser['version'] = $regs[1];
        if(preg_match('/rv:(\d+)\..*/i', (string) $agent, $regs)) $browser['version'] = $regs[1];
        if(preg_match('/Edge\/(\d+)\..*/i', (string) $agent, $regs)) $browser['version'] = $regs[1];

        return $browser;
    }

    /**
     * Get client os from agent info.
     *
     * @static
     * @access public
     * @return string
     */
    public static function getOS()
    {
        if(empty($_SERVER['HTTP_USER_AGENT'])) return 'unknow';

        $osList = array();
        $osList['/windows nt 10/i']      = 'Windows 10';
        $osList['/windows nt 6.3/i']     = 'Windows 8.1';
        $osList['/windows nt 6.2/i']     = 'Windows 8';
        $osList['/windows nt 6.1/i']     = 'Windows 7';
        $osList['/windows nt 6.0/i']     = 'Windows Vista';
        $osList['/windows nt 5.2/i']     = 'Windows Server 2003/XP x64';
        $osList['/windows nt 5.1/i']     = 'Windows XP';
        $osList['/windows xp/i']         = 'Windows XP';
        $osList['/windows nt 5.0/i']     = 'Windows 2000';
        $osList['/windows me/i']         = 'Windows ME';
        $osList['/win98/i']              = 'Windows 98';
        $osList['/win95/i']              = 'Windows 95';
        $osList['/win16/i']              = 'Windows 3.11';
        $osList['/macintosh|mac os x/i'] = 'Mac OS X';
        $osList['/mac_powerpc/i']        = 'Mac OS 9';
        $osList['/linux/i']              = 'Linux';
        $osList['/ubuntu/i']             = 'Ubuntu';
        $osList['/iphone/i']             = 'iPhone';
        $osList['/ipod/i']               = 'iPod';
        $osList['/ipad/i']               = 'iPad';
        $osList['/android/i']            = 'Android';
        $osList['/blackberry/i']         = 'BlackBerry';
        $osList['/webos/i']              = 'Mobile';

        foreach ($osList as $regex => $value)
        {
            if(preg_match($regex, (string) $_SERVER['HTTP_USER_AGENT'])) return $value;
        }

        return 'unknown';
    }

    /**
     * 检查当前服务器是否为 Windows。
     * Check whether current server OS is Windows.
     *
     * @static
     * @access public
     * @return bool
     */
    public static function isWindows(): bool
    {
        return strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
    }

    /**
     * 将 Windows 路径包装为命令行参数。
     * Quote Windows path for cli command.
     *
     * @param  string $path
     * @static
     * @access public
     * @return string
     */
    public static function quoteWindowsPath(string $path): string
    {
        return '"' . str_replace('/', '\\', $path) . '"';
    }

    /**
     * 构建目录授权命令。
     * Build grant permission command.
     *
     * @param  string $path
     * @param  bool   $recursive
     * @param  string $mode
     * @param  string $linuxPrefix
     * @param  bool   $isDir
     * @static
     * @access public
     * @return string
     */
    public static function buildGrantPermissionCommand(string $path, bool $recursive = false, string $mode = '777', string $linuxPrefix = '', bool $isDir = true): string
    {
        if(static::isWindows())
        {
            $path      = static::quoteWindowsPath($path);
            /* 将 o=rwx 映射到内置 Users，其余 mode 统一映射到 Everyone，以便在 Windows 上保留粗粒度权限差异。 Map o=rwx to builtin Users and all other modes to Everyone to keep a coarse permission distinction on Windows. */
            $principal = $mode == 'o=rwx' ? '*S-1-5-32-545' : '*S-1-1-0';
            $grant     = $isDir ? ':(OI)(CI)F' : ':F';
            $command   = "icacls {$path} /grant {$principal}{$grant}";

            if($isDir && $recursive) $command .= ' /T';

            return $command;
        }

        return $linuxPrefix . 'chmod ' . ($recursive ? '-R ' : '') . $mode . ' ' . escapeshellarg($path);
    }

    /**
     * 构建创建目录命令。
     * Build make directory command.
     *
     * @param  string $path
     * @param  string $linuxPrefix
     * @static
     * @access public
     * @return string
     */
    public static function buildMkdirCommand(string $path, string $linuxPrefix = ''): string
    {
        if(static::isWindows()) return 'mkdir ' . static::quoteWindowsPath($path);

        return $linuxPrefix . 'mkdir -p ' . escapeshellarg($path);
    }

    /**
     * 构建删除文件或目录的命令。
     * Build delete file or directory command.
     *
     * @param  string $path
     * @param  bool   $isDir
     * @param  string $linuxPrefix
     * @static
     * @access public
     * @return string
     */
    public static function buildDeleteCommand(string $path, bool $isDir, string $linuxPrefix = ''): string
    {
        if(static::isWindows())
        {
            $path = static::quoteWindowsPath($path);
            return $isDir ? "rmdir /s /q {$path}" : "del /f /q {$path}";
        }

        return $linuxPrefix . 'rm -fr ' . escapeshellarg($path);
    }

    /**
     * 写入命令脚本并返回执行命令。
     * Write command script and return execute command.
     *
     * @param  string $script
     * @param  array  $commands
     * @static
     * @access public
     * @return string
     */
    public static function writeCommandScript(string $script, array $commands): string
    {
        $commands = array_unique($commands);

        asort($commands);

        if(static::isWindows())
        {
            $content = "@echo off\r\n" . implode("\r\n", $commands);
            file_put_contents($script, $content);

            return 'cmd /c ' . static::quoteWindowsPath($script);
        }

        $content = "#!/bin/bash\n" . implode("\n", $commands);
        file_put_contents($script, $content);

        return '/bin/bash ' . escapeshellarg($script);
    }

    /**
     *  计算两个日期相差的天数，取整。
     *  Compute the diff days of two date.
     *
     * @param   string $date1   the first date.
     * @param   string $date2   the second date.
     * @access  public
     * @return  int             the diff of the two days.
     */
    static public function diffDate(?string $date1, ?string $date2): int
    {
        if(empty($date1) or empty($date2)) return 0;

        /* Get the timestamp in the current operating system. */
        $date1 = new DateTime($date1);
        $date2 = new DateTime($date2);
        $date1 = date_format($date1, "U"); /* Seconds since the Unix Epoch (January 1 1970 00:00:00 GMT). */
        $date2 = date_format($date2, "U");
        return (int)round(($date1 - $date2) / 86400, 0);
    }

    /**
     *  获取当前时间，使用common语言文件定义的DT_DATETIME1常量。
     *  Get now time use the DT_DATETIME1 constant defined in the lang file.
     *
     * @access  public
     * @return  string  now
     */
    static public function now()
    {
        return date(DT_DATETIME1);
    }

    /**
     *  获取当前日期，使用common语言文件定义的DT_DATE1常量。
     *  Get today according to the  DT_DATE1 constant defined in the lang file.
     *
     * @access  public
     * @return  string  today
     */
    static public function today()
    {
        return date(DT_DATE1);
    }

    /**
     *  获取当前日期，使用common语言文件定义的DT_TIME1常量。
     *  Get now time use the DT_TIME1 constant defined in the lang file.
     *
     * @access  public
     * @return  string  today
     */
    static public function time()
    {
        return date(DT_TIME1);
    }

    /**
     *  判断日期是不是零。
     *  Judge a date is zero or not.
     *
     * @access  public
     * @return  bool
     */
    static public function isZeroDate($date)
    {
        return (empty($date) or substr($date, 0, 4) <= '1970');
    }

    /**
     *  列出目录中符合该正则表达式的文件。
     *  Get files match the pattern under a directory.
     *
     * @access  public
     * @return  array   the files match the pattern
     */
    static public function ls($dir, $pattern = '')
    {
        if(empty($dir)) return array();
        if(isset(static::$loadedDirs[$dir][$pattern])) return static::$loadedDirs[$dir][$pattern];

        $files = array();
        $dir   = realpath($dir);

        if($dir === false) return array();

        if(is_dir($dir)) $files = glob($dir . DIRECTORY_SEPARATOR . '*' . $pattern);

        static::$loadedDirs[$dir][$pattern] = $files ?: array();

        return static::$loadedDirs[$dir][$pattern];
    }

    /**
     * 切换目录。第一次调用的时候记录当前的路径，再次调用的时候切换回之前的路径。
     * Change directory: first call, save the $cwd, second call, change to $cwd.
     *
     * @param  string $path
     * @static
     * @access public
     * @return void
     */
    static public function cd($path = '')
    {
        static $cwd = '';
        if($path) $cwd = getcwd();
        !empty($path) ? chdir($path) : chdir($cwd);
    }

    /**
     * 通过域名获取站点代号。
     * Get siteCode for a domain.
     *
     * www.xirang.com => xirang
     * xirang.com     => xirang
     * xirang.com.cn  => xirang
     * xirang.cn      => xirang
     * xirang         => xirang
     *
     * @param  string $domain
     * @return string $siteCode
     **/
    public static function parseSiteCode($domain)
    {
        global $config;

        /* 去除域名中的端口部分。Remove the port part of the domain. */
        if(str_contains($domain, ':')) $domain = substr($domain, 0, strpos($domain, ':'));
        $domain = strtolower($domain);

        /* $config里面有定义或者是localhost，直接返回。 Return directly if defined in $config or is localhost. */
        if(isset($config->siteCodeList[$domain])) return $config->siteCodeList[$domain];
        if($domain == 'localhost') return $domain;

        /* 将域名中的-改为_。Replace '-' with '_' in the domain. */
        $domain = str_replace('-', '_', $domain);
        $items  = explode('.', $domain);

        /* 类似a.com的形式。 Domain like a.com. */
        $postfix = str_replace($items[0] . '.', '', $domain);
        if(isset($config->domainPostfix) and str_contains((string) $config->domainPostfix, "|$postfix|")) return $items[0];

        /* 类似www.a.com的形式。 Domain like www.a.com. */
        $postfix = str_replace($items[0] . '.' . $items[1] . '.', '', $domain);
        if(isset($config->domainPostfix) and str_contains((string) $config->domainPostfix, "|$postfix|")) return $items[1];

        /* 类似xxx.sub.a.com的形式。 Domain like xxx.sub.a.com. */
        $postfix = str_replace($items[0] . '.' . $items[1] . '.' . $items[2] . '.', '', $domain);
        if(isset($config->domainPostfix) and str_contains((string) $config->domainPostfix, "|$postfix|")) return $items[0];

        return '';
    }

    /**
     * 检查是否是AJAX请求。
     * Check is ajax request.
     *
     * @param  ?string $type   zin|modal|fetch
     * @static
     * @access public
     * @return bool
     */
    public static function isAjaxRequest(?string $type = null): bool
    {
        $isAjax = (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') || (isset($_GET['HTTP_X_REQUESTED_WITH']) && $_GET['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest');
        if($isAjax === false) return false;

        if($type === 'zin')   return array_key_exists('HTTP_X_ZIN_OPTIONS', $_SERVER);
        if($type === 'modal') return isset($_SERVER['HTTP_X_ZUI_MODAL']) && $_SERVER['HTTP_X_ZUI_MODAL'] == true;
        if($type === 'fetch') return !array_key_exists('HTTP_X_ZIN_OPTIONS', $_SERVER) && !(isset($_SERVER['HTTP_X_ZUI_MODAL']) && $_SERVER['HTTP_X_ZUI_MODAL'] == true);

        return $isAjax;
    }

    /**
     * 判断当前是否处于 API 请求。
     * Check whether current request is an API request.
     *
     * API 入口包括旧版 APIv1、显式 /v1、显式 /v2，以及 RUN_MODE=api 的兼容场景。
     *
     * @access public
     * @static
     * @return bool
     */
    public static function isApiRequest(): bool
    {
        global $app;
        if($app and is_object($app) and is_a($app, 'api')) return true;
        return defined('RUN_MODE') and RUN_MODE == 'api';
    }

    /**
     * 判断当前 RUN_MODE。
     * Check current run mode.
     *
     * @param  string $mode
     * @access public
     * @static
     * @return bool
     */
    public static function isRunMode(string $mode): bool
    {
        return defined('RUN_MODE') and RUN_MODE == $mode;
    }

    /**
     * 生成 API 响应。
     * Build API response.
     *
     * @param  mixed $data
     * @param  int   $code
     * @access public
     * @static
     * @return string
     */
    public static function response(mixed $data = '', int $code = 200): string
    {
        $statusCodes = array(
            100 => '100 Continue',
            200 => '200 OK',
            201 => '201 Created',
            204 => '204 No Content',
            400 => '400 Bad Request',
            401 => '401 Authorization Required',
            403 => '403 Forbidden',
            404 => '404 Not Found',
            405 => '405 Method Not Allowed',
            422 => '422 Unprocessable Entity',
            500 => '500 Internal Server Error',
        );

        $statusText = $statusCodes[$code] ?? "{$code} Unknown";
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Allow-Headers: Origin,X-Requested-With,Content-Type,Accept,Authorization,Token,Referer,User-Agent');
        header('Access-Control-Allow-Methods: GET,POST,PUT,DELETE,OPTIONS,PATCH');
        header('Content-Type: application/json');
        header("HTTP/1.1 {$statusText}");

        return !empty($data) ? json_encode($data, JSON_HEX_TAG) : '';
    }

    /**
     * 301跳转。
     * Header 301 Moved Permanently.
     *
     * @param  string    $locate
     * @access public
     * @return void
     */
    public static function header301($locate): never
    {
        helper::setStatus(301);
        helper::header('location', $locate);
    }

    /**
     * 获取远程IP。
     * Get remote ip.
     *
     * @param  bool   $proxy
     * @param  bool   $single
     * @access public
     * @return string
     */
    public static function getRemoteIp($proxy = true, $single = true)
    {
        $ip = '';
        if(!empty($_SERVER["REMOTE_ADDR"])) $ip = $_SERVER["REMOTE_ADDR"];

        if($proxy)
        {
            if(!empty($_SERVER["HTTP_X_FORWARDED_FOR"])) $ip = $_SERVER["HTTP_X_FORWARDED_FOR"];
            if(!empty($_SERVER['HTTP_CLIENT_IP']))       $ip = $_SERVER['HTTP_CLIENT_IP'];

            /* The Proxy Server like CDN will change the HTTP_X_FORWARDED_FOR header with value 'realIP, proxyIP'. */
            if($single && strpos($ip, ',') !== false) $ip = trim(explode(',', $ip)[0]);
        }

        return $ip;
    }

    /**
     * Restart session.
     *
     * @param  string $sessionID
     * @static
     * @access public
     * @return void
     */
    public static function restartSession($sessionID = '')
    {
        if(!preg_match('/^\w+$/', $sessionID)) $sessionID = '';
        if(empty($sessionID)) $sessionID = sha1((string)mt_rand(0, mt_getrandmax()));

        session_write_close();

        if(ini_get('session.save_handler') == 'user') // Once enable the custom session handler in baseRouter, session.save_handler becomes user.
        {
            $ztSessionHandler = new ztSessionHandler();
            session_set_save_handler($ztSessionHandler, true);
        }

        session_id($sessionID);
        session_start();

        global $app;
        if($app &&  isset($_SESSION['user']))  $app->user = $_SESSION['user'];
        if($app && !isset($_SESSION['user'])) unset($app->user);
    }

    /**
     * Check DB to repair table.
     *
     * @param  object  $exception
     * @static
     * @access public
     * @return string
     */
    public static function checkDB2Repair($exception)
    {
        global $config, $lang;

        $repairCode = '|1034|1035|1194|1195|1459|';
        $errorInfo  = $exception->errorInfo;
        $errorCode  = zget($errorInfo, 1, 0);
        $errorMsg   = zget($errorInfo, 2, '');
        $message    = $exception->getMessage();

        if(str_contains($repairCode, "|$errorCode|") or ($errorCode == '1016' and str_contains((string) $errorMsg, 'errno: 145')) or str_contains((string) $message, 'repair'))
        {
            if(isset($config->framework->autoRepairTable) and $config->framework->autoRepairTable)
            {
                helper::header('location', $config->webRoot . 'checktable.php');
            }
            return $lang->repairTable;
        }

        return null;
    }

    /**
     * Send a cookie.
     *
     * @param string          $name
     * @param string|int|bool $value
     * @param int|null        $expire
     * @param string|null     $path
     * @param string          $domain
     * @param bool|null       $secure
     * @param bool            $httponly
     * @static
     * @access public
     * @return bool
     */
    public static function setcookie(string $name, string|int|bool $value = '', ?int $expire = null, ?string $path = null, string $domain = '', ?bool $secure = null, bool $httponly = true)
    {
        if(self::isRunMode('test'))
        {
            $_COOKIE[$name] = (string)$value;
            return;
        }

        global $config, $app;
        if($expire === null) $expire = $config->cookieLife;
        if($path   === null) $path   = $config->webRoot;
        if($secure === null) $secure = $config->cookieSecure;

        $value          = (string)$value;
        $_COOKIE[$name] = $value;

        if(isset($app->worker))
        {
            $app->worker->response->setCookie($name, $value, $expire, $path, $domain, $secure, $httponly);
        }
        else
        {
            return setcookie($name, $value, $expire, $path, $domain, $secure, $httponly);
        }
    }

    /**
     * 设置状态码。
     * Set status code.
     *
     * @param int $code
     * @static
     * @access public
     * @return void
     */
    static public function setStatus(int $code)
    {
        global $app;

        if(isset($app->worker))
        {
            $app->worker->response->setStatus($code);
        }
        else
        {
            $PHRASES = array(
                100 => 'Continue', 101 => 'Switching Protocols', 102 => 'Processing',
                200 => 'OK', 201 => 'Created', 202 => 'Accepted', 203 => 'Non-Authoritative Information', 204 => 'No Content', 205 => 'Reset Content', 206 => 'Partial Content', 207 => 'Multi-status', 208 => 'Already Reported',
                300 => 'Multiple Choices', 301 => 'Moved Permanently', 302 => 'Found', 303 => 'See Other', 304 => 'Not Modified', 305 => 'Use Proxy', 306 => 'Switch Proxy', 307 => 'Temporary Redirect',
                400 => 'Bad Request', 401 => 'Unauthorized', 402 => 'Payment Required', 403 => 'Forbidden', 404 => 'Not Found', 405 => 'Method Not Allowed', 406 => 'Not Acceptable', 407 => 'Proxy Authentication Required', 408 => 'Request Time-out', 409 => 'Conflict', 410 => 'Gone', 411 => 'Length Required', 412 => 'Precondition Failed', 413 => 'Request Entity Too Large', 414 => 'Request-URI Too Large', 415 => 'Unsupported Media Type', 416 => 'Requested range not satisfiable', 417 => 'Expectation Failed', 418 => 'I\'m a teapot', 422 => 'Unprocessable Entity', 423 => 'Locked', 424 => 'Failed Dependency', 425 => 'Unordered Collection', 426 => 'Upgrade Required', 428 => 'Precondition Required', 429 => 'Too Many Requests', 431 => 'Request Header Fields Too Large', 451 => 'Unavailable For Legal Reasons',
                500 => 'Internal Server Error', 501 => 'Not Implemented', 502 => 'Bad Gateway', 503 => 'Service Unavailable', 504 => 'Gateway Time-out', 505 => 'HTTP Version not supported', 506 => 'Variant Also Negotiates', 507 => 'Insufficient Storage', 508 => 'Loop Detected', 511 => 'Network Authentication Required',
            );
            header('HTTP/1.1 ' . (string)$code . ' ' . $PHRASES[$code], true, $code);
        }
    }

    /**
     * 发送HTTP头信息。
     * Send http header.
     *
     * @param string $key
     * @param string $value
     * @param bool   $replace
     * @param int    $response_code
     * @static
     * @access public
     * @return void
     */
    static public function header(string $key, string $value, bool $replace = true, int $response_code = 0)
    {
        global $app;

        $key = trim(strtolower($key));

        /* 定时任务一个进程会多次执行请求，不能输出header，以免出现 headers already sent by ... */
        if(!empty($app->inCronTask))
        {
            if($key == 'location') helper::end();
            return;
        }

        if(isset($app->worker))
        {
            $app->worker->response->setHeader($key, $value);

            if($key == 'location')
            {
                $app->worker->response->setStatus(302);
                helper::end();
            }
        }
        else
        {
            header($key . ': ' . $value, $replace, $response_code);
            if($key == 'location') helper::end();
        }
    }

    /**
     * Generate rand string.
     *
     * @param  int    $length
     * @access public
     * @return string
     */
    static public function randStr($length = 4)
    {
        $seeds = str_shuffle('abcdefghijklmnpqrstuvwxyzABCDEFGHIJKLMNPQRSTUVWXYZ123456789');
        return substr($seeds, 0, $length);
    }

    /**
     * 获取二维数组中的某一列。
     * Get array column to array.
     *
     * @param  array           $input
     * @param  int|string|null $columnKey
     * @param  int|string|null $indexKey
     * @static
     * @access public
     * @return array
     */
    public static function arrayColumn(array $input, $columnKey, $indexKey = null): array
    {
        /* If php version greater than 7, calling system functions returns. */
        if(defined('PHP_VERSION_ID') && PHP_VERSION_ID >= 70000) return \array_column($input, $columnKey, $indexKey);

        $output = array();
        foreach($input as $row)
        {
            $key    = $value = null;
            $keySet = $valueSet = false;

            if($indexKey !== null && array_key_exists($indexKey, (array) $row))
            {
                $keySet = true;
                $key    = \is_object($row) ? (string) $row->$indexKey : (string) $row[$indexKey];
            }

            if(null === $columnKey)
            {
                $valueSet = true;
                $value    = $row;
            }
            elseif(\is_array($row) && \array_key_exists($columnKey, $row))
            {
                $valueSet = true;
                $value    = $row[$columnKey];
            }
            elseif(\is_object($row) && \property_exists($row, $columnKey))
            {
                $valueSet = true;
                $value    = $row->$columnKey;
            }

            if($valueSet)
            {
                if($keySet)
                {
                    $output[$key] = $value;
                }
                else
                {
                    $output[] = $value;
                }
            }
        }

        return $output;
    }

    /**
     * 在本地语言没有中文的环境下解析pathinfo.
     * pathinfo of utf-8.
     *
     * @param  string $filepath
     * @access public
     * @return array
     */
    public static function mbPathinfo($filepath)
    {
        $ret = array('dirname' => '', 'basename' => '', 'extension' => '', 'filename' => '');
        preg_match('%^(.*?)[\\\\/]*(([^/\\\\]*?)(\.([^\.\\\\/]+?)|))[\\\\/\.]*$%im',$filepath,$m);

        $ret['dirname']   = !empty($m[1]) ? $m[1] : '';
        $ret['basename']  = !empty($m[2]) ? $m[2] : '';
        $ret['extension'] = !empty($m[5]) ? $m[5] : '';
        $ret['filename']  = !empty($m[3]) ? $m[3] : '';

        return $ret;
    }

    /**
     * 代替 die、exit 函数终止并输出。
     * Instead of die, exit function to terminate and output.
     *
     * @param string $content
     * @return never
     * @throws EndResponseException
     */
    public static function end(string $content = ''): never
    {
        throw EndResponseException::create($content);
    }

    /**
     * 连接 Redis 服务器。
     * Connect to Redis server.
     *
     * @param  object $setting
     * @static
     * @access public
     * @return object
     */
    public static function connectRedis(object $setting)
    {
        if(!class_exists('Redis')) throw new Exception('The Redis extension is not installed.');

        try
        {
            $redis = new Redis();

            $version  = phpversion('redis');
            $password = !empty($setting->password) ? htmlspecialchars_decode($setting->password) : null;
            if(version_compare($version, '5.3.0', 'ge'))
            {
                $redis->connect($setting->host, (int)$setting->port, 1, null, 0, 0, ['auth' => [$setting->username ?: null, $password]]);
            }
            else
            {
                $redis->connect($setting->host, (int)$setting->port, 1, null, 0, 0);
                $redis->auth($password);
            }

            if(!$redis->ping()) throw new Exception('Can not connect to Redis server.');

            $databases = $redis->config('GET', 'databases');
            if($setting->database >= $databases['databases']) throw new Exception("The database number is out of range. Your Redis server's max database number is " . ($databases['databases'] - 1) . '.');

            return $redis;
        }
        catch(RedisException $e)
        {
            throw new Exception('Can not connect to Redis server. The error message is: ' . $e->getMessage());
        }
    }

    /**
     * 转换类型。
     * Convert the type.
     *
     * @param mixed  $value
     * @param string $type
     * @static
     * @access public
     * @return array|bool|float|int|object|string
     */
    public static function convertType($value, $type)
    {
        switch($type)
        {
            case 'int':
                return (int)$value;
            case 'float':
                return (float)$value;
            case 'bool':
                return (bool)filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            case 'array':
                return array_filter((array)$value, function($var){return ($var === '0' || !empty($var));});
            case 'object':
                return (object)$value;
            case 'datetime':
            case 'date':
                return $value ? trim((string)$value) : null;
            case 'string':
            default:
                return trim((string)$value);
        }
    }

    /**
     * 将科学计数法展示的工时转换为字符串。
     * Convert scientific notation of hours to string.
     *
     * @param  string|float $hours
     * @access public
     * @return string
     */
    public static function formatHours($hours = '', $decimals = 2, $characters = '.')
    {
        return rtrim(rtrim(number_format((float)$hours, $decimals, $characters, ''), '0'), $characters);
    }

    /**
     * 将小时拆成人天和剩余小时。
     * 按执行默认每日工时（config->execution->defaultWorkhours，未配置时按 8 小时）把传入的总小时数拆成「整天数 + 剩余小时」。
     * 小时数小于 0 时按 0 处理。整天数用向下取整：floor(小时 / 每日工时)。
     * 剩余小时用 fmod(总小时, 每日工时) 计算，四舍五入保留两位小数，避免 PHP 的 % 先转整数丢掉小数小时。
     * 剩余小时会再经过 formatHours 格式化。展示文案 display：有整天时先拼「{天数}d」；剩余小时大于 0，或整天数为 0 时，再拼「{剩余小时}h」。
     * 因此 0 小时显示为「0h」；刚好整除（如 8 小时、每日 8 小时）只显示「1d」，不带小时。
     * 返回对象：days 为整天数，hours 为格式化后的剩余小时（浮点数），display 为拼接后的展示文案（如 1d2h、2h）。
     *
     * @param  float $hours
     * @access public
     * @return object
     */
    public static function hoursToDays(float $hours): object
    {
        global $config;

        $workhours = !empty($config->execution->defaultWorkhours) ? (float)$config->execution->defaultWorkhours : 8.0;
        $hours     = max(0, $hours);
        $days      = (int)floor($hours / $workhours);
        $rest      = round(fmod($hours, $workhours), 2);

        $restText = static::formatHours($rest);
        $display  = '';
        if($days > 0) $display .= $days . 'd';
        if($rest > 0 || $days == 0) $display .= $restText . 'h';

        $result = new stdclass();
        $result->days    = $days;
        $result->hours   = (float)$restText;
        $result->display = $display;
        return $result;
    }

    /**
     * 判断当前工时单位是否为人天。
     * 读取执行配置 config->execution->effortUnit，判断当前系统工时展示单位是否为人天。
     * 配置值为 day 时返回 true，表示前台应按人天展示和录入；未配置或为其他值（默认 hour）时返回 false，表示按小时处理。
     *
     * @access public
     * @return bool
     */
    public static function isEffortDay(): bool
    {
        global $config;
        return zget($config->execution, 'effortUnit', 'hour') == 'day';
    }

    /**
     * 按当前工时单位和文案风格返回单位后缀，供 formatEffort 等展示方法拼接。
     * style 为 short 时返回短单位：人天返回「d」，小时返回 lang->execution->workHourUnit（中文一般为「h」）。
     * style 为 long 时返回长单位：人天返回 lang->execution->day（如「天」），小时返回 lang->execution->workHour（如「小时」）。
     *
     * @param  string $style  short|long
     * @access public
     * @return string
     */
    public static function getEffortUnit(string $style = 'short'): string
    {
        global $lang;
        if(static::isEffortDay()) return $style == 'long' ? $lang->execution->day : 'd';
        if($style == 'long') return $lang->execution->workHour;
        return $lang->execution->workHourUnit;
    }

    /**
     * 按工时单位格式化已存小时，用于列表、统计和导出。
     * 库内工时统一按小时存储。本方法按当前系统工时单位把已存小时格式化成带单位的展示文案，供列表、统计、导出使用。
     * 小时数小于 0 时按 0 处理。若当前单位为人天，则用已存小时除以每日工时（config->execution->defaultWorkhours，未配置按 8；每日工时不大于 0 时结果按 0）得到人天数。
     * 数值经 formatHours 格式化后，默认再拼接 getEffortUnit 返回的单位。style 为 short 时形如「1.25d」「8h」，为 long 时形如「1.25天」「8小时」。
     * onlyNumber 为 true 时只返回格式化后的数值（如「1.25」），不拼接单位，供统计卡片、图表等数字与单位分开展示的场景使用。
     * 人天模式下这里是小数人天，不会拆成「XdXh」；拆分展示请用 formatEffortSplit。
     *
     * @param  float  $hours
     * @param  string $style       short: 1.25d / 8h; long: 1.25天 / 8工时
     * @param  bool   $onlyNumber  true 时只返回数值，不拼接单位
     * @access public
     * @return string
     */
    public static function formatEffort(float $hours, string $style = 'short', bool $onlyNumber = false): string
    {
        global $config;

        $hours = max(0, $hours);
        if(static::isEffortDay())
        {
            $workhours = !empty($config->execution->defaultWorkhours) ? (float)$config->execution->defaultWorkhours : 8.0;
            $hours     = $workhours > 0 ? $hours / $workhours : 0;
        }

        $formatted = static::formatHours($hours);
        if($onlyNumber) return $formatted;
        return $formatted . static::getEffortUnit($style);
    }

    /**
     * 用于详情页等需要把已存小时按「整天 + 剩余小时」展示的场景（如消耗、剩余）。
     * 当前单位为人天时，调用 hoursToDays 拆成整天和剩余小时：style 为 short 时得到「1d2h」「1d」「2h」；为 long 时得到「1天2小时」「1天」「2小时」。
     * 0 天只展示小时，刚好整除时不带 0 小时。当前单位为小时时，退回 formatEffort，按普通小时格式展示（如「8h」「8小时」）。
     *
     * @param  float  $hours
     * @param  string $style  short: 1d2h / 8h; long: 1天2小时 / 8小时
     * @access public
     * @return string
     */
    public static function formatEffortSplit(float $hours, string $style = 'short'): string
    {
        global $lang;
        if(!static::isEffortDay()) return static::formatEffort($hours, $style);
        if($style != 'long') return static::hoursToDays($hours)->display;

        $parts    = static::hoursToDays($hours);
        $dayUnit  = $lang->execution->day;
        $hourUnit = $lang->execution->workHour;
        $display  = '';
        if($parts->days > 0) $display .= $parts->days . ' ' . $dayUnit;
        if($parts->hours > 0 || $parts->days == 0)
        {
            if($display !== '') $display .= ' ';
            $display .= static::formatHours((float)$parts->hours) . ' ' . $hourUnit;
        }
        return $display;
    }

    /**
     * 判断当前页面是否需要进行htmlspecialchars_decode解码。
     * Check if current page need to decode with htmlspecialchars_decode.
     *
     * @access public
     * @return bool
     */
    public static function needDecodeHtmlSpecialChars()
    {
        /* API模式下，所有页面都需要解码。In API mode, all pages need to be decoded. */
        if(self::isApiRequest()) return true;

        global $app, $config;

        /* baseRouter 构造函数中会调用此方法，此时 $app 还未初始化完成。The baseRouter constructor will call this method, at this time $app is not initialized yet. */
        if(is_null($app)) return false;

        /* 当前请求已经判断过，直接返回结果。 The current request has been judged, return the result directly. */
        if(!is_null($app->needDecodeHtmlSpecialChars)) return $app->needDecodeHtmlSpecialChars;

        /* 如果是旧页面，则不需要解码。 If it is an old page, no need to decode. */
        $moduleName = $app->getModuleName();
        $methodName = $app->getMethodName();
        if(!isset($config->index->oldPages)) $app->loadConfig('index');
        $app->needDecodeHtmlSpecialChars = !in_array("{$moduleName}-{$methodName}", $config->index->oldPages);

        return $app->needDecodeHtmlSpecialChars;
    }

    /**
     * 对数据对象或数组中的标题字段进行htmlspecialchars_decode解码。
     * Decode the title field in data object or array with htmlspecialchars_decode.
     *
     * @param  string       $table
     * @param  object|array $data
     * @access public
     * @return bool|object|array
     */
    public static function decodeHtmlSpecialChars(string $table, bool|object|array $data): bool|object|array
    {
        if(empty($data)) return $data;
        if(!is_object($data) && !is_array($data)) return $data;
        if(!self::needDecodeHtmlSpecialChars()) return $data;

        global $app, $config;

        $objectType = str_replace(['`', $config->db->prefix], '', $table);
        if(in_array($objectType, array('config', 'user'))) return $data;

        if(!isset($config->action->objectNameFields)) $app->loadConfig('action');
        $titleField = $config->action->objectNameFields[$objectType] ?? '';
        if(!$titleField) return $data;

        if(is_object($data))
        {
            if(isset($data->$titleField)) $data->$titleField = htmlspecialchars_decode((string)$data->$titleField, ENT_QUOTES);
            return $data;
        }

        foreach($data as $key => $row)
        {
            if(is_object($row) && isset($row->$titleField)) $row->$titleField = htmlspecialchars_decode((string)$row->$titleField, ENT_QUOTES);
            if(is_array($row)  && isset($row[$titleField])) $row[$titleField] = htmlspecialchars_decode((string)$row[$titleField], ENT_QUOTES);
            $data[$key] = $row;
        }
        return $data;
    }

    #region
    #
    # 入参：&$curl（curl 句柄，PHP 5.x/7.x 为 resource，PHP 8.0+ 为 CurlHandle；必须按引用传入，才能置空调用方的变量引用）
    # 权限：无（框架内部工具方法）
    # 参照：module/common/model.php、module/webhook/model.php 中原有的 PHP_VERSION_ID < 80000 兼容分支
    #
    # 处理流程（伪代码）：
    #   if(PHP_VERSION_ID < 80000)
    #   {
    #       curl_close($curl);   // PHP 5.x/7.x：保持原有行为，显式释放 curl 资源
    #   }
    #   else
    #   {
    #       $curl = null;        // PHP 8.0 及以上（含 8.5）：curl_close 已无效果且自 8.5 起废弃，置空引用以释放句柄
    #   }
    #
    # 边界：
    #   - $curl 为空（null/false）时：低版本 curl_close 不执行，高版本置空无副作用，均不报错。
    #   - 必须按引用传参（&$curl），且用赋值置空而非 unset：unset 引用参数只作用于局部别名，无法释放调用方持有的句柄。
    # 前端：无（纯后端）。
    #endregion
    /**
     * 关闭 curl 句柄（兼容 PHP 8.0+ 已无效、8.5 起废弃的 curl_close）。
     * Close a curl handle (compatible with curl_close, deprecated since PHP 8.5).
     *
     * @param  resource|\CurlHandle $curl
     * @access public
     * @return void
     */
    public static function closeCurl(&$curl): void
    {
        if(PHP_VERSION_ID < 80000)
        {
            curl_close($curl);
        }
        else
        {
            $curl = null;
        }
    }
}

//------------------------------- 常用函数。Some tool functions.-------------------------------//

/**
 *  helper::createLink()的别名，方便创建本模块方法的链接。
 *  The short alias of helper::createLink() method to create link to control method of current module.
 *
 * @param  string        $methodName  the method name
 * @param  string|array  $vars        the params passed to the method, can be array('key' => 'value') or key1=value1&key2=value2)
 * @param  string        $viewType
 * @return string the link string.
 */
function inLink($methodName = 'index', string|array $vars = '', $viewType = '', $onlybody = false)
{
    global $app;
    return helper::createLink($app->getModuleName(), $methodName, $vars, $viewType, $onlybody);
}

/**
 *  通过一个静态游标，可以遍历数组。
 *  Static cycle a array.
 *
 * @param array  $items     the array to be cycled.
 * @return mixed
 */
function cycle($items)
{
    static $i = 0;
    if(!is_array($items)) $items = explode(',', $items);
    if(!isset($items[$i])) $i = 0;

    $result = $items[$i];
    $i++;
    return $result;
}

/**
 * 获取当前时间的Unix时间戳，精确到微妙。
 * Get current microtime.
 *
 * @access public
 * @return float current time.
 */
function getTime()
{
    [$usec, $sec] = explode(" ", microtime());
    return ((float)$usec + (float)$sec);
}

/**
 * 打印变量的信息，支持传入多个变量信息。
 * dump a var, support multi vars.
 *
 * @access public
 * @param mixed  ...$vars   the vars to be dumped.
 * @return int return the count of vars.
 */
function a(): int
{
    $vars = func_get_args();
    foreach($vars as $var)
    {
        echo "<pre style='background:#eee;border:1px solid #aaa;padding:0.4em 0.8em;font-size:12px;overflow:auto;color:#000;margin:12px 0'><code>";
        print_r($var);
        echo "</code></pre>";
    }
    return count($vars);
}

/**
 * 判断是否内外IP。
 * Judge the server ip is local or not.
 *
 * @access public
 * @return bool
 */
function isLocalIP()
{
    if(PHP_SAPI == 'cli' || php_sapi_name() == 'cli') return true;

    global $config;
    if(isset($config->isLocalIP)) return $config->isLocalIP;
    $serverIP = $_SERVER['SERVER_ADDR'];
    if($serverIP == '127.0.0.1' or $serverIP == '::1') return true;
    if(str_contains((string) $serverIP, '10.70')) return false;
    return !filter_var($serverIP, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE);
}

/**
 * 获取webRoot。
 * Get web root.
 *
 * @access public
 * @return string
 */
function getWebRoot($full = false)
{
    $envWebRoot = (string)getenv('ZT_WEB_ROOT');
    if($envWebRoot) $envWebRoot = '/' . trim($envWebRoot, '/') . '/';
    if(!$full && $envWebRoot) return $envWebRoot;

    $path = $_SERVER['SCRIPT_NAME'];
    if(!empty($_SERVER['REQUEST_URI']))
    {
        $requestPath = parse_url((string)$_SERVER['REQUEST_URI'], PHP_URL_PATH);
        if(is_string($requestPath) && $requestPath !== '')
        {
            $requestPath = rawurldecode($requestPath);
            $entryPath   = '';
            foreach(explode('/', trim($requestPath, '/')) as $segment)
            {
                $entryPath .= '/' . $segment;
                if(substr($segment, -4) !== '.php') continue;

                $path = $entryPath;
                break;
            }

            if(empty($path)) $path = $requestPath;
        }
    }

    if(PHP_SAPI == 'cli')
    {
        if(isset($_SERVER['argv'][1]))
        {
            $url  = parse_url((string) $_SERVER['argv'][1]);
            $path = empty($url['path']) ? '/' : rtrim($url['path'], '/');
        }
        $path = empty($path) ? '/' : preg_replace('/\/www$/', '/www/', (string) $path);
    }

    if($full)
    {
        $http = isHttps() ? 'https://' : 'http://';
        return $http . $_SERVER['HTTP_HOST'] . substr((string) $path, 0, (strrpos((string) $path, '/') + 1)) . trim($envWebRoot, '/');
    }

    $pos = strrpos((string) $path, '/');
    if($pos === false) return '';

    $path = substr((string) $path, 0, ($pos + 1));
    $path = str_replace('\\', '/', $path);

    return $path;
}

/**
 * 当数组/对象变量$var存在$key项时，返回存在的对应值或设定值，否则返回$key或不存在的设定值。
 * When the $var has the $key, return it, else result one default value.
 *
 * @param  array|object    $var
 * @param  mixed           $valueWhenNone     value when the key not exits.
 * @param  mixed           $valueWhenExists   value when the key exits.
 * @access public
 * @return mixed
 */
function zget($var, $key, $valueWhenNone = false, $valueWhenExists = false)
{
    if(!is_array($var) and !is_object($var)) return false;

    $type = is_array($var) ? 'array' : 'object';
    $checkExists = $type == 'array' ? isset($var[$key]) : isset($var->$key);

    if($checkExists)
    {
        if($valueWhenExists !== false) return $valueWhenExists;
        return $type == 'array' ? $var[$key] : $var->$key;
    }

    if($valueWhenNone !== false) return $valueWhenNone;
    return $key;
}

/**
 * Is https.
 *
 * @access public
 * @return bool
 */
function isHttps()
{
    if(!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') return true;
    if(isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') return true;
    if(!empty($_SERVER['HTTP_FRONT_END_HTTPS']) && strtolower((string) $_SERVER['HTTP_FRONT_END_HTTPS']) !== 'off') return true;
    return false;
}

/**
 * Compatibility for htmlspecialchars.
 *
 * @param  string $string
 * @param  int    $flags
 * @param  string $encoding
 * @access public
 * @return string
 */
function htmlSpecialString($string, $flags = '', $encoding = 'UTF-8')
{
    if(!$flags) $flags = defined('ENT_SUBSTITUTE') ? ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML401 : ENT_QUOTES;
    return htmlspecialchars((string)$string, $flags, $encoding);
}

/**
 * 获取环境变量。
 * Get environment variable.
 *
 * @param  string $name
 * @param  string $default
 * @param  string $format
 * @access public
 * @return mixed
 */
function getEnvData($name, $default = '', $format = 'string')
{
    $value = getenv($name);
    if($value === false) $value = $default;

    return helper::convertType($value, $format);
}

if(!function_exists('array_column'))
{
    function array_column(array $input, $columnKey, $indexKey = null)
    {
        $output = array();

        foreach($input as $row)
        {
            $key    = $value = null;
            $keySet = $valueSet = false;

            if(null !== $indexKey && array_key_exists($indexKey, $row))
            {
                $keySet = true;
                $key    = (string) $row[$indexKey];
            }

            if(null === $columnKey)
            {
                $valueSet = true;
                $value    = $row;
            }
            elseif(\is_array($row) && \array_key_exists($columnKey, $row))
            {
                $valueSet = true;
                $value    = $row[$columnKey];
            }
            elseif(\is_object($row) && \property_exists($row, $columnKey))
            {
                $valueSet = true;
                $value    = $row->$columnKey;
            }

            if($valueSet)
            {
                if($keySet)
                {
                    $output[$key] = $value;
                }
                else
                {
                    $output[] = $value;
                }
            }
        }

        return $output;
    }
}

if(!function_exists('getallheaders'))
{
    function getallheaders()
    {
        $headers = array();
        foreach($_SERVER as $name => $value)
        {
            if(str_starts_with($name, 'HTTP_'))
            {
                $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))))] = $value;
            }
        }
        return $headers;
    }
}

/*
 * 兼容json扩展不存在的情况。
 * Initialization without JSON extension.
 */
if(!interface_exists('JsonSerializable'))
{
    interface JsonSerializable
    {
        /**
         * @return mixed
         */
        public function jsonSerialize();
    }

    function json_encode($data, $flags = 0, $depth = 512)
    {
        return $data;
    }

    function json_decode($data, $associative = null, $depth = 512, $flags = 0)
    {
        return $data;
    }
}

/**
 * 把一个或多个数组附加到第一个数组，用于替换数组 + 运算符。
 * Append one or more arrays to the first array, used to replace the array + operator.
 *
 * reference: https://www.php.net/manual/en/language.operators.array.php.
 *
 * @param  array ...$args
 * @return array
 */
function arrayUnion(...$args): array
{
    $args = array_filter($args, function($arg){return is_array($arg);});

    $count = count($args);
    if($count == 0) return [];
    if($count == 1) return reset($args);

    $result = array_shift($args);
    foreach($args as $arg)
    {
        foreach($arg as $key => $value)
        {
            if(!isset($result[$key])) $result[$key] = $value;
        }
    }
    return $result;
}

/**
 * 压缩 ID 列表。
 * Compress ID list.
 *
 * @param  string|array $idList
 * @access public
 * @return string
 */
function compress(string|array $idList): string
{
    if(is_string($idList)) $idList = array_filter(explode(',', $idList));
    if(!is_array($idList)) return $idList;

    $firstID = reset($idList);
    if(!is_numeric($firstID) || (float)$firstID != $firstID) return $idList; // If the first ID is not numeric, return the original array.

    $idList = array_values($idList);
    asort($idList);

    $count   = count($idList);
    $encoded = [$idList[0]];
    for($i = 1; $i < $count; $i++) $encoded[] = $idList[$i] - $idList[$i-1];

    return gzcompress(implode(',', $encoded));
}

/**
 * 解压缩 ID 列表。
 * Uncompress ID list.
 *
 * @param  string $encoded
 * @access public
 * @return array
 */
function uncompress(string $encoded): array
{
    $decoded = explode(',', gzuncompress($encoded));
    for($i = 1; $i < count($decoded); $i++) $decoded[$i] += $decoded[$i-1];
    return $decoded;
}


/**
 * 将字符串及数组转为Int数组
 * Convert string array to int array.
 *
 * @param  array|string $strArray
 * @access public
 * @return array
 */
function toIntArray(array|string $strArray): array
{
    if(is_string($strArray)) $strArray = explode(',', $strArray);

    $intArray = [];
    foreach($strArray as $val)
    {
        if($val === '') continue;
        $intArray[] = (int)$val;
    }
    return $intArray;
}
