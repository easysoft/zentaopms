<?php declare(strict_types=1);
/**
 * ZenTaoPHP的helper类。
 * The helper class file of ZenTaoPHP framework.
 *
 * The author disclaims copyright to this source code. In place of
 * a legal notice, here is a blessing:
 *
 *  May you do good and not evil.
 *  May you find forgiveness for yourself and forgive others.
 *  May you share freely, never taking more than you give.
 */

/**
 * 该类实现了一些常用的方法
 * The helper class, contains the tool functions.
 *
 * @package framework
 */
include_once __DIR__ . '/base/helper.class.php';
class helper extends baseHelper
{
    public static function getViewType(bool $source = false)
    {
        global $config, $app;
        if($config->requestType != 'GET')
        {
            $pathInfo = $app->getPathInfo();
            if(!empty($pathInfo))
            {
                $dotPos = strrpos((string) $pathInfo, '.');
                if($dotPos)
                {
                    $viewType = substr((string) $pathInfo, $dotPos + 1);
                }
                else
                {
                    $config->default->view = $config->default->view == 'mhtml' ? 'html' : $config->default->view;
                }
            }
        }
        elseif($config->requestType == 'GET')
        {
            if(isset($_GET[$config->viewVar]))
            {
                $viewType = $_GET[$config->viewVar];
            }
            else
            {
                /* Set default view when url has not module name. such as only domain. */
                $config->default->view = ($config->default->view == 'mhtml' and isset($_GET[$config->moduleVar])) ? 'html' : $config->default->view;
            }
        }
        if($source and isset($viewType)) return $viewType;

        if(isset($viewType) and !str_contains((string) $config->views, ',' . $viewType . ',')) $viewType = $config->default->view;
        return $viewType ?? $config->default->view;
    }

    /**
     * Encode json for $.parseJSON
     *
     * @param  array  $data
     * @param  int    $options
     * @static
     * @access public
     * @return string
     */
    public static function jsonEncode4Parse(array $data, int $options = 0)
    {
        $json = json_encode($data);
        if($options) $json = str_replace(array("'", '"'), array('\u0027', '\u0022'), $json);

        $escapers     = array("\\", "/", "\"", "'", "\n", "\r", "\t", "\x08", "\x0c", "\\\\u");
        $replacements = array("\\\\", "\\/", "\\\"", "\'", "\\n", "\\r", "\\t", "\\f", "\\b", "\\u");
        return str_replace($escapers, $replacements, $json);
    }

    /**
     * Verify that the system has opened on the feature.
     *
     * @param  string $feature    scrum_risk | risk | scrum
     * @static
     * @access public
     * @return bool
     */
    public static function hasFeature(string $feature): bool
    {
        global $config;

        if(in_array($feature, array('waterfall', 'waterfallplus')))
        {
            return !str_contains(",$config->disabledFeatures,", ",{$feature},"); // 轻量级模式排除瀑布、融合瀑布模型
        }

        if(str_contains($feature, '_'))
        {
            $code = explode('_', $feature);
            $code = $code[0] . ucfirst($code[1]);
            return !str_contains(",$config->disabledFeatures,", ",{$code},");
        }

        $hasFeature       = false;
        $canConfigFeature = false;
        foreach($config->featureGroup as $group => $modules)
        {
            foreach($modules as $module)
            {
                if($feature != $group && $feature != $module) continue;

                $canConfigFeature = true;
                $hasFeature |= helper::hasFeature("{$group}_{$module}");
            }
        }

        return !$canConfigFeature || ($hasFeature && !str_contains(",$config->disabledFeatures,", ",{$feature},"));
    }

    /**
     * Convert encoding.
     *
     * @param  string $string
     * @param  string $fromEncoding
     * @param  string $toEncoding
     * @static
     * @access public
     * @return string
     */
    public static function convertEncoding(string $string, string $fromEncoding, string $toEncoding = 'utf-8'): string
    {
        $toEncoding = str_replace('utf8', 'utf-8', $toEncoding);
        if(function_exists('mb_convert_encoding'))
        {
            /* Remove like utf-8//TRANSLIT. */
            $position = strpos($toEncoding, '//');
            if($position !== false) $toEncoding = substr($toEncoding, 0, $position);

            /* Check string encoding. */
            $encodings = array_merge(array('GB2312', 'GBK', 'BIG5'), mb_list_encodings());
            $encoding  = strtolower(mb_detect_encoding($string, $encodings));
            if($encoding == $toEncoding) return $string;
            return mb_convert_encoding($string, $toEncoding, $encoding);
        }
        elseif(function_exists('iconv'))
        {
            if($fromEncoding == $toEncoding) return $string;

            $errorlevel    = error_reporting();
            error_reporting(0);
            $convertString = iconv($fromEncoding, $toEncoding, $string);
            error_reporting($errorlevel);

            /* iconv error then return original. */
            if(!$convertString) return $string;
            return $convertString;
        }

        return $string;
    }

    /**
     * Calculate two working days.
     *
     * @param string $begin
     * @param string $end
     */
    public static function workDays(string $begin, string $end): bool|float
    {
        $begin = strtotime($begin);
        $end   = strtotime($end);
        if($end < $begin) return false;

        $double = floor(($end - $begin) / (7 * 24 * 3600));
        $begin  = date('w', $begin);
        $end    = date('w', $end);
        $end    = $begin > $end ? $end + 5 : $end;
        return $double * 5 + $end - $begin;
    }

    /**
     * Unify string to standard chars.
     *
     * @param  string    $string
     * @param  string    $to
     * @static
     * @access public
     * @return string
     */
    public static function unify(string $string, string $to = ',')
    {
        $labels = array('_', '、', ' ', '-', '?', '@', '&', '%', '~', '`', '+', '*', '/', '\\', '，', '。');
        $string = str_replace($labels, $to, $string);
        return preg_replace("/[{$to}]+/", $to, trim($string, $to));
    }

    /**
     * Format version to semver formate.
     *
     * @param  string    $version
     * @static
     * @access public
     * @return string
     */
    public static function formatVersion(string $version)
    {
        return preg_replace_callback(
            '/([0-9]+)((?:\.[0-9]+)?)((?:\.[0-9]+)?)(?:[\s\-\+]?)((?:[a-z]+)?)((?:\.?[0-9]+)?)/i',
            function($matches)
            {
                $major      = $matches[1];
                $minor      = $matches[2];
                $patch      = $matches[3];
                $preRelease = $matches[4];
                $build      = $matches[5];

                $versionStrs = array($major, $minor ?: ".0", $patch ?: ".0");

                if($preRelease ?: $build) array_push($versionStrs, "-");
                if($preRelease) array_push($versionStrs, $preRelease);
                if($build)
                {
                    if(!$preRelease) array_push($versionStrs, "build");
                    if(mb_substr($build, 0, 1) !== ".") array_push($versionStrs, ".");

                    array_push($versionStrs, $build);
                }
                return implode('', $versionStrs);
            },
            $version
        );
    }

    /**
     * Process traffic.
     *
     * @param  float  $traffic
     * @param  int    $precision
     * @access public
     * @return string
     */
    public static function formatKB($traffic, $precision = 2)
    {
        if(!$traffic) return 0;
        $base     = log((float)$traffic, 1024);
        $suffixes = array('B', 'KB', 'MB', 'GB', 'TB');

        return round(pow(1024, $base - floor($base)), $precision) . $suffixes[floor($base)];
    }

	/**
	 * Trim version to xuanxuan version format.
	 *
	 * @param  string    $version
	 * @access public
	 * @return string
	 */
	public function trimVersion(string $version)
	{
		return preg_replace_callback(
			'/([0-9]+)((?:\.[0-9]+)?)((?:\.[0-9]+)?)(?:[\s\-\+]?)((?:[a-z]+)?)((?:\.?[0-9]+)?)/i',
			function($matches)
			{
				$major      = $matches[1];
				$minor      = $matches[2];
				$patch      = $matches[3];
				$preRelease = $matches[4];
				$build      = $matches[5];

				$versionStrs = array($major, $minor ?: ".0");

				if($patch && $patch !== ".0" && $patch !== "0") array_push($versionStrs, $patch);
				if($preRelease ?: $build) array_push($versionStrs, " ");
				if($preRelease) array_push($versionStrs, $preRelease);
				if($build)
				{
					if(!$preRelease) array_push($versionStrs, "build");
					array_push($versionStrs, mb_substr($build, 0, 1) === "." ? substr($build, 1) : $build);
				}
				return implode('', $versionStrs);
			},
			$version
		);
	}

    /**
     * Request API.
     *
     * @param  string    $url
     * @static
     * @access public
     * @return string
     */
    public static function requestAPI(string $url)
    {
        global $config;

        $url .= (str_contains($url, '?') ? '&' : '?') . $config->sessionVar . '=' . session_id();
        if(isset($_SESSION['user'])) $url .= '&account=' . $_SESSION['user']->account;
        $response = common::http($url);
        $jsonDecode = json_decode((string) $response);
        if(empty($jsonDecode)) return $response;
        return $jsonDecode;
    }

    /**
     * Get date interval.
     *
     * @param  string     $format  %Y-%m-%d %H:%i:%s
     * @static
     * @access public
     */
    public static function getDateInterval(string|int $begin, string|int $end = '', string $format = ''): object|string
    {
        if(empty($end))    $end   = time();
        if(is_int($begin)) $begin = date('Y-m-d H:i:s', $begin);
        if(is_int($end))   $end   = date('Y-m-d H:i:s', $end);

        $begin    = date_create($begin);
        $end      = date_create($end);
        $interval = date_diff($begin, $end);

        if($format)
        {
            $dateInterval = $interval->format($format);
        }
        else
        {
            $dateInterval = new stdClass();
            $dateInterval->year    = $interval->format('%y');
            $dateInterval->month   = $interval->format('%m');
            $dateInterval->day     = $interval->format('%d');
            $dateInterval->hour    = $interval->format('%H');
            $dateInterval->minute  = $interval->format('%i');
            $dateInterval->secound = $interval->format('%s');
            $dateInterval->year    = $dateInterval->year == '00' ? 0 : ltrim($dateInterval->year, '0');
            $dateInterval->month   = $dateInterval->month == '00' ? 0 : ltrim($dateInterval->month, '0');
            $dateInterval->day     = $dateInterval->day == '00' ? 0 : ltrim($dateInterval->day, '0');
            $dateInterval->hour    = $dateInterval->hour == '00' ? 0 : ltrim($dateInterval->hour, '0');
            $dateInterval->minute  = $dateInterval->minute == '00' ? 0 : ltrim($dateInterval->minute, '0');
            $dateInterval->secound = $dateInterval->secound == '00' ? 0 : ltrim($dateInterval->secound, '0');
        }
        return $dateInterval;
    }

    /**
     * 是否是内网。
     * Check is intranet.
     *
     * @return bool
     */
    public static function isIntranet()
    {
        return !defined('USE_INTRANET') ? false : USE_INTRANET;
    }

    /**
     * 检查是否启用缓存。
     * Check is enable cache.
     *
     * @return bool
     */
    public static function isCacheEnabled()
    {
        if(isset($_GET['_nocache']) || isset($_SERVER['HTTP_X_ZT_REFRESH'])) return false;
        global $config;
        return $config->cache->enable;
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
        return extension_loaded('apcu') && ini_get('apc.enabled') == '1';
    }

    /**
     * 检查条件是否成立。
     *
     * @param  mixed  $value1
     * @param  mixed  $value2
     * @param  string $operator
     * @static
     * @access public
     * @return bool
     */
    public static function checkCondition($value1, $value2, $operator): bool
    {
        $operatorList = array('=' => 'equal', '==' => 'equal', '!=' => 'notequal', '>' => 'gt', '>=' => 'ge', '<' => 'lt', '<=' => 'le');
        if(!isset($operatorList[$operator]) && !in_array($operator, $operatorList)) return false;

        $operator  = isset($operatorList[$operator]) ? zget($operatorList, $operator) : $operator;
        $checkFunc = 'check' . $operator;
        return validater::$checkFunc($value1, $value2);
    }

    /**
     * 替换 Emoji 为指定字符串。
     * Replace Emoji to a specified string.
     *
     * @param  string $subject
     * @param  string $replace
     * @access public
     * @return string
     */
    public static function replaceEmoji(string $subject, string $replace = '[Emoji]'): string
    {
        /* 匹配大部分常见 Emoji 范围（包括符号、旗帜、交通工具等）。 */
        $pattern = '/[\x{1F300}-\x{1F5FF}\x{1F600}-\x{1F64F}\x{1F680}-\x{1F6FF}\x{2600}-\x{26FF}\x{2700}-\x{27BF}\x{1F900}-\x{1F9FF}]/u';
        return preg_replace($pattern, $replace, $subject);
    }

    /**
     * 将 SQL 语句解析为语义化描述数组
     *
     * @param  string $sql 单条 SQL 语句
     * @static
     * @access protected
     * @return array[]
     */
    public static function parseSqlToSemantic(string $sql): array
    {
        $sql = trim($sql);
        if($sql === '') return [];

        /* 移除末尾分号 */
        $sql = rtrim($sql, " \t\n\r;");

        if(preg_match('/^create\s+(or\s+replace\s+)?view\s+((?:`[^`]*`|\S)+)/i', $sql, $matches))               return [['mode' => 'create', 'action' => 'createView',  'view'  => static::extractTableName($matches[2])]]; // CREATE VIEW / CREATE OR REPLACE VIEW
        if(preg_match('/^drop\s+view\s+(if\s+exists\s+)?((?:`[^`]*`|\S)+)/i', $sql, $matches))                  return [['mode' => 'delete', 'action' => 'dropView',    'view'  => static::extractTableName($matches[2])]]; // DROP VIEW
        if(preg_match('/^create\s+(unique\s+)?index\s+`?([\w]+)`?\s+on\s+((?:`[^`]*`|\S)+)/i', $sql, $matches)) return [['mode' => 'create', 'action' => 'addIndex',    'table' => static::extractTableName($matches[3]), 'index' => static::extractTableName($matches[2])]]; // CREATE INDEX idx ON table_name
        if(preg_match('/^drop\s+index\s+`?([\w]+)`?\s+on\s+((?:`[^`]*`|\S)+)/i', $sql, $matches))               return [['mode' => 'delete', 'action' => 'dropIndex',   'table' => static::extractTableName($matches[2]), 'index' => static::extractTableName($matches[1])]]; // DROP INDEX idx ON table_name
        if(preg_match('/^create\s+table\s+(if\s+not\s+exists\s+)?((?:`[^`]*`|\S)+)/i', $sql, $matches))         return [['mode' => 'create', 'action' => 'createTable', 'table' => static::extractTableName($matches[2])]]; // CREATE TABLE
        if(preg_match('/^drop\s+table\s+(if\s+exists\s+)?((?:`[^`]*`|\S)+)/i', $sql, $matches))                 return [['mode' => 'delete', 'action' => 'dropTable',   'table' => static::extractTableName($matches[2])]]; // DROP TABLE
        if(preg_match('/^rename\s+table\s+((?:`[^`]*`|\S)+)\s+to\s+((?:`[^`]*`|\S)+)/i', $sql, $matches))       return [['mode' => 'update', 'action' => 'renameTable', 'old'   => static::extractTableName($matches[1]), 'new' => static::extractTableName($matches[2])]]; // RENAME TABLE
        if(preg_match('/^(insert|replace)\s+into\s+((?:`[^`]*`|\S)+)/i', $sql, $matches))                       return [['mode' => 'create', 'action' => 'insertValue', 'table' => static::extractTableName($matches[2])]]; // INSERT / REPLACE
        if(preg_match('/^update\s+((?:`[^`]*`|\S)+)/i', $sql, $matches))                                        return [['mode' => 'update', 'action' => 'updateValue', 'table' => static::extractTableName($matches[1])]]; // UPDATE
        if(preg_match('/^delete\s+from\s+((?:`[^`]*`|\S)+)/i', $sql, $matches))                                 return [['mode' => 'delete', 'action' => 'deleteValue', 'table' => static::extractTableName($matches[1])]]; // DELETE

        /* ALTER TABLE */
        $sql = str_replace("\n", ' ', $sql); // 将换行替换为空格，方便后续处理
        if(preg_match('/^alter\s+table\s+((?:`[^`]*`|\S)+)\s+(.+)/i', $sql, $matches))
        {
            $tableName = static::extractTableName($matches[1]);
            $alterBody = ltrim($matches[2]);

            /* 先检查是否是整表重命名：ALTER TABLE t RENAME TO new_t */
            if(preg_match('/^\s*rename\s+to\s+((?:`[^`]*`|\S)+)\s*$/i', $alterBody, $m)) return [['mode' => 'update', 'action' => 'renameTable', 'old' => $tableName, 'new' => trim($m[1], '`')]];

            $results = [];
            $clauses = static::splitAlterClauses($alterBody);
            foreach($clauses as $clause)
            {
                $clause = trim($clause);
                if ($clause === '') continue;

                /* 提取关键词（忽略大小写） */
                $upperClause = preg_replace('/\s+/', ' ', strtoupper($clause));
                $words       = explode(' ', $upperClause);

                if(empty($words)) continue;

                $first = $words[0];

                /* --- ADD [COLUMN/INDEX/KEY] --- */
                if($first === 'ADD')
                {
                    /* 先尝试匹配 ADD INDEX / ADD KEY / ADD UNIQUE，再尝试匹配 ADD COLUMN 或 ADD field_name（即字段） */
                    if(preg_match('/^add\s+(unique\s+)?(index|key)\s+(`[^`]*`|\w+)/i', $clause, $m))
                    {
                        $results[] = ['mode' => 'create', 'action' => 'addIndex', 'table' => $tableName, 'index' => trim($m[3], '`')];
                    }
                    else
                    {
                        /* 跳过 "COLUMN" */
                        $pos = 1;
                        if(isset($words[1]) && $words[1] === 'COLUMN') $pos = 2;

                        /* 提取字段名（支持反引号，可能含空格） */
                        if(isset($words[$pos]) && preg_match('/^add\s+(column\s+)?(`[^`]*`|\w+)/i', $clause, $m)) $results[] = ['mode' => 'create', 'action' => 'addField', 'table' => $tableName, 'field' => trim($m[2], '`')];
                    }
                    continue;
                }

                /* --- DROP [COLUMN/INDEX/KEY] --- */
                if($first === 'DROP')
                {
                    if(isset($words[1]) && in_array($words[1], ['COLUMN', 'INDEX', 'KEY']))
                    {
                        /* 字段或索引 */
                        if(preg_match('/^drop\s+(column|index|key)\s+(`[^`]*`|\w+)/i', $clause, $m))
                        {
                            $type = strtolower($m[1]);

                            if($type === 'column')
                            {
                                $results[] = ['mode' => 'delete', 'action' => 'dropField', 'table' => $tableName, 'field' => trim($m[2], '`')];
                            }
                            else
                            {
                                $results[] = ['mode' => 'delete', 'action' => 'dropIndex', 'table' => $tableName, 'index' => trim($m[2], '`')];
                            }
                        }
                    }
                    else
                    {
                        /* 简写 DROP field_name */
                        if(preg_match('/^drop\s+(`[^`]*`|\w+)/i', $clause, $m)) $results[] = ['mode' => 'delete', 'action' => 'dropField', 'table' => $tableName, 'field' => trim($m[1], '`')];
                    }
                    continue;
                }

                /* --- MODIFY [COLUMN] --- */
                if($first === 'MODIFY')
                {
                    $pos = 1;
                    if(isset($words[1]) && $words[1] === 'COLUMN') $pos = 2;
                    if(isset($words[$pos]) && preg_match('/^modify\s+(column\s+)?(`[^`]*`|\w+)/i', $clause, $m)) $results[] = ['mode' => 'update', 'action' => 'modifyField', 'table' => $tableName, 'field' => trim($m[2], '`')];
                    continue;
                }

                /* --- CHANGE [COLUMN] --- */
                if($first === 'CHANGE')
                {
                    /* CHANGE [COLUMN] old_name new_name ... */
                    $pos = 1;
                    if(isset($words[1]) && $words[1] === 'COLUMN') $pos = 2;

                    /* 使用原始子句提取两个标识符 */
                    if(isset($words[$pos + 1]) && preg_match('/^change\s+(column\s+)?(`[^`]*`|\w+)\s+(`[^`]*`|\w+)/i', $clause, $m))
                    {
                        $old = trim($m[2], '`');
                        $new = trim($m[3], '`');
                        if($old == $new)
                        {
                            $results[] = ['mode' => 'update', 'action' => 'modifyField', 'table' => $tableName, 'field' => $old];
                        }
                        else
                        {
                            $results[] = ['mode' => 'update', 'action' => 'renameField', 'table' => $tableName, 'old' => $old, 'new' => $new];
                        }
                    }
                    continue;
                }

                /* --- RENAME COLUMN old_name TO new_name (MySQL 8.0+) --- */
                if($first === 'RENAME' && isset($words[1]) && $words[1] === 'COLUMN' && preg_match('/^rename\s+column\s+(`[^`]*`|\w+)\s+to\s+(`[^`]*`|\w+)/i', $clause, $m)) $results[] = ['mode' => 'update', 'action' => 'renameField', 'table' => $tableName, 'old' => trim($m[1], '`'), 'new' => trim($m[2], '`')];
            }
            return $results;
        }

        return [];
    }

    /**
     * 从可能带数据库前缀的标识符中提取表名（如从 `db`.`table` 或 db.table 中提取 table）
     *
     * @param  string $full 被反引号或不带反引号的标识符（如 "db.table" 或 "`my db`.`my-table`"）
     * @static
     * @access private
     * @return string 表名（不含反引号）
     */
    private static function extractTableName(string $full): string
    {
        $full = trim($full); // 去除首尾空白

        // 截断第一个未被反引号包围的左括号之前的内容
        $trimmed = '';
        $inBacktick = false;
        for($i = 0; $i < strlen($full); $i++)
        {
            $c = $full[$i];
            if($c === '`')
            {
                $inBacktick = !$inBacktick;
                $trimmed .= $c;
            }
            elseif($c === '(' && !$inBacktick)
            {
                break; // 遇到未在反引号内的 '('，截断
            }
            else
            {
                $trimmed .= $c;
            }
        }
        $full = trim($trimmed);

        /* 按未被反引号包围的点分割 */
        $parts      = [];
        $current    = '';
        $inBacktick = false;
        for($i = 0; $i < strlen($full); $i++)
        {
            $c = $full[$i];
            if($c === '`')
            {
                $inBacktick = !$inBacktick;
                continue; // 反引号本身不存入
            }
            if($c === '.' && !$inBacktick)
            {
                $parts[] = $current;
                $current = '';
            }
            else
            {
                $current .= $c;
            }
        }
        $parts[] = $current;

        $tableName = end($parts); // 最后一个 part 就是表名
        return $tableName !== false ? $tableName : $full;
    }

    /**
     * 安全拆分 ALTER TABLE 子句，跳过字符串和括号内的逗号
     *
     * @param  string $body
     * @static
     * @access private
     * @return string[]
     */
    private static function splitAlterClauses(string $body): array
    {
        $clauses    = [];
        $current    = '';
        $len        = strlen($body);
        $inSingle   = false;
        $inDouble   = false;
        $parenLevel = 0;

        for($i = 0; $i < $len; $i++)
        {
            $c = $body[$i];
            $next = ($i + 1 < $len) ? $body[$i + 1] : '';

            /* 处理转义（简化：跳过下一个字符） */
            if($c === '\\' && ($inSingle || $inDouble))
            {
                $current .= $c . $next;
                $i++;
                continue;
            }

            if($c === "'" && !$inDouble)
            {
                $inSingle = !$inSingle;
            }
            elseif($c === '"' && !$inSingle)
            {
                $inDouble = !$inDouble;
            }
            elseif($c === '(' && !$inSingle && !$inDouble)
            {
                $parenLevel++;
            }
            elseif($c === ')' && !$inSingle && !$inDouble)
            {
                $parenLevel--;
            }
            elseif($c === ',' && !$inSingle && !$inDouble && $parenLevel === 0)
            {
                $clauses[] = $current;
                $current = '';
                continue;
            }

            $current .= $c;
        }

        if($current !== '') $clauses[] = $current;

        return $clauses;
    }

    /**
     * 将 textarea 纯文本换行转为编辑器可识别的段落 HTML。
     * Convert plain textarea newlines to paragraph HTML for zen-editor/TipTap.
     *
     * TipTap 默认 preferHardBreak=false，会丢弃 <br>，因此不能用 nl2br。
     *
     * @param  string $text
     * @access public
     * @return string
     */
    public static function textarea2Html(string $text): string
    {
        if($text === '') return '';
        if(strip_tags($text) !== $text) return $text;

        $text  = htmlspecialchars_decode($text, ENT_QUOTES);
        $text  = str_replace(array("\r\n", "\r"), "\n", $text);
        $lines = explode("\n", $text);
        $html  = '';
        foreach($lines as $line)
        {
            $html .= '<p>' . ($line === '' ? '<br />' : htmlspecialchars($line, ENT_QUOTES)) . '</p>';
        }
        return $html;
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
}

/**
 * 检查是否是onlybody模式。
 * Check exist onlybody param.
 *
 * @access public
 * @return bool
 */
function isonlybody(): bool
{
    return helper::inOnlyBodyMode();
}

/**
 * 检查页面是否是弹窗中。
 * Check page is modal.
 *
 * @access public
 * @return bool
 */
function isInModal(): bool
{
    return helper::isAjaxRequest('modal');
}

/**
 * Format time.
 *
 * @param  string|null $time
 * @param  string      $format
 * @access public
 * @return string
 */
function formatTime(string|null $time, string $format = ''): string
{
    if($time === null) return '';
    $time = str_replace('0000-00-00', '', $time);
    $time = str_replace('00:00:00', '', $time);
    if(trim($time) == '') return '';
    if($format) return date($format, strtotime($time));
    return trim($time);
}

/**
 * Init page title based on the module name and the method name.
 *
 * @access public
 * @return string
 */
function initPageTitle(): string
{
    global $app, $lang;
    $module = $app->rawModule;
    $method = $app->rawMethod;

    if(empty($lang->$module)) $app->loadLang($module);

    if(!empty($lang->$module->{$method . 'Action'})) return $lang->$module->{$method . 'Action'};
    if(!empty($lang->$module->$method)) return $lang->$module->$method;
    return zget($lang, $method);
}

/**
 * Init page entity based on configuration of objectNameFields.
 *
 * @param  object $object
 * @access public
 * @return array
 */
function initPageEntity(object $object): array
{
    if(empty($object)) return array();

    global $app, $config;
    $app->loadModuleConfig('action');

    $module     = $app->getModuleName();
    $idField    = isset($config->action->objectIdFields[$module])   ? $config->action->objectIdFields[$module]   : 'id';
    $titleField = isset($config->action->objectNameFields[$module]) ? $config->action->objectNameFields[$module] : 'title';

    return array(zget($object, $titleField, ''), zget($object, $idField, 0));
}

/**
 * Init table data of zin.
 *
 * @param  array  $items
 * @param  array  $fieldList
 * @param  object $model
 * @access public
 * @return array
 */
function initTableData(array $items, array &$fieldList, ?object $model = null): array
{
    if(!empty($_GET['orderBy']) && strpos($_GET['orderBy'], '_') !== false) list($orderField, $orderValue) = explode('_', $_GET['orderBy']);
    if(!empty($orderField) && !empty($orderValue) && !empty($fieldList[$orderField]))
    {
        $sortType = false;
        $col      = $fieldList[$orderField];
        if(empty($col['sortType']) && !empty($col['type']) && in_array($col['type'], array('id', 'title'))) $sortType = true;
        if(!empty($col['sortType'])) $sortType = $col['sortType'];
        if(is_bool($sortType)) $fieldList[$orderField]['sortType'] = $orderValue;
    }

    $items = setParent($items);
    if(empty($fieldList['actions'])) return $items;

    foreach($fieldList['actions']['menu'] as $actionMenu)
    {
        if(is_array($actionMenu))
        {
            foreach($actionMenu as $actionMenuKey => $actionName)
            {
                if($actionMenuKey === 'other')
                {
                    foreach($actionName as $otherActionName) initTableActions($fieldList, $otherActionName);
                }
                else
                {
                    initTableActions($fieldList, $actionName);
                }
            }
        }
        else
        {
            initTableActions($fieldList, $actionMenu);
        }
    }

    global $app, $lang;
    if(empty($model))
    {
        $module = $app->getModuleName();
        $model  = $app->control->loadModel($module);
    }

    $maxActionCount = 0;
    foreach($items as $item)
    {
        $item->actions = array();

        $actionList = zget($fieldList['actions'], 'list', array());
        foreach($fieldList['actions']['menu'] as $actionKey => $actionMenu)
        {
            if(isset($actionMenu['other']))
            {
                $currentActionMenu = $actionMenu[0];
                initItemActions($item, $currentActionMenu, $actionList, $model);

                $otherActionMenus = $actionMenu['other'];
                $otherAction      = '';
                foreach($otherActionMenus as $otherActionMenu)
                {
                    $otherActions = explode('|', $otherActionMenu);
                    foreach($otherActions as $otherActionName)
                    {
                        if(!checkOtherPriv(zget($actionList, $otherActionName, array()), $otherActionName, $item, $model)) continue;
                        if(in_array($otherActionName, array_column($item->actions, 'name'))) continue;

                        if(method_exists($model, 'isClickable') && !$model->isClickable($item, $otherActionName)) $otherAction .= '-';

                        if(substr($otherAction, -1) != '-' && !in_array($model->config->edition, array('open', 'gitfox')))
                        {
                            if(!checkFlowActionCondition(zget($actionList, $otherActionName, array()), $otherActionName, $item, $model)) $otherAction .= '-';
                        }

                        $otherAction .= $otherActionName . ',';
                    }
                }
                if($otherAction) $item->actions[] = 'other:' . $otherAction;
            }
            elseif($actionKey === 'more')
            {
                $moreAction = '';
                foreach($actionMenu as $moreActionName)
                {
                    if(!checkOtherPriv(zget($actionList, $moreActionName, array()), $moreActionName, $item, $model)) continue;

                    if(method_exists($model, 'isClickable') && !$model->isClickable($item, $moreActionName)) $moreAction .= '-';

                    if(substr($moreAction, -1) != '-' && !in_array($model->config->edition, array('open', 'gitfox')))
                    {
                        if(!checkFlowActionCondition(zget($actionList, $moreActionName, array()), $moreActionName, $item, $model)) $moreAction .= '-';
                    }
                    $moreAction .= $moreActionName . ',';
                }

               if($moreAction) $item->actions[] = 'more:' . $moreAction;
            }
            elseif(is_array($actionMenu))       // Two or more grups.
            {
                /*
                 * Menu可能会有多套，如果只有一套可以直接用一维数组。
                 * There are maybe two or more groups of action menus.
                 */
                $item->actions = array();
                $isClickable   = false;
                foreach($actionMenu as $actionName) $isClickable |= initItemActions($item, $actionName, zget($fieldList['actions'], 'list', array()), $model);

                if($isClickable) break;     // If the action is clickable, use this group.
            }
            else // Only one group of action menus.
            {
                initItemActions($item, $actionMenu, zget($fieldList['actions'], 'list', array()), $model);
            }
        }

        if(count($item->actions) > $maxActionCount) $maxActionCount = count($item->actions);
    }

    if(isset($fieldList['actions']))
    {
        $fieldList['actions']['minWidth'] = $maxActionCount * 24 + 24;
        if(!empty($fieldList['actions']['flow'])) $fieldList['actions']['minWidth'] *= 2;
        if(empty($fieldList['actions']['title'])) $fieldList['actions']['title'] = $lang->actions;
    }
    if($fieldList['actions']['minWidth'] < 48) $fieldList['actions']['minWidth'] = 48;

    return array_values($items);
}

/**
 * Check other action priv.
 *
 * @param  array  $actionList
 * @param  string $actionName
 * @param  object $item
 * @param  object $model
 * @access public
 * @return bool
 */
function checkOtherPriv(array $actionConfig, string $action, object $item, object $model)
{
    global $app;

    $module = $model->getModuleName();
    if($module == 'flow') $module = $app->rawModule;
    if(!empty($actionConfig['url']['module']) && $module != $actionConfig['url']['module']) $module = $actionConfig['url']['module'];

    $method = $action;
    if(!empty($actionConfig['url']['method']) && $method != $actionConfig['url']['method']) $method = $actionConfig['url']['method'];
    return common::hasPriv($module, $method, $item);
}

/**
 * Set the parent property of the data.
 *
 * @param  array  $items
 * @access public
 * @return array
 */
function setParent(array $items)
{
    foreach($items as $item)
    {
        if(isset($item->isParent)) continue;

        /* Set parent attribute. */
        $item->isParent = false;
        if(isset($item->parent) && $item->parent == -1)
        {
            /* When the parent is -1, the hierarchical structure is displayed incorrectly. */
            $item->parent   = 0;
            $item->isParent = true;
        }

        if(!empty($item->parent) && isset($items[$item->parent]) && isset($item->type) && $item->type == 'stage') $items[$item->parent]->isParent = true;
    }
    return $items;
}

/**
 * Init column actions of a table.
 *
 * @param  array  $fieldList
 * @param  string $actionMenu
 * @access public
 * @return void
 */
function initTableActions(array &$fieldList, string $actionMenu): void
{
    $actions = explode('|', $actionMenu);
    foreach($actions as $action)
    {
        if(!isset($fieldList['actions']['list'][$action])) continue;

        $actionConfig = $fieldList['actions']['list'][$action];
        if(!empty($actionConfig['icon'])) $actionConfig['text'] = '';

        if(!empty($actionConfig['url']['module']) && !empty($actionConfig['url']['method']))
        {
            $module = $actionConfig['url']['module'];
            $method = $actionConfig['url']['method'];
            $params = !empty($actionConfig['url']['params']) ? $actionConfig['url']['params'] : array();

            $actionConfig['url'] = helper::createLink($module, $method, $params, '', !empty($actionConfig['url']['onlybody']));
        }

        $fieldList['actions']['actionsMap'][$action] = $actionConfig;
    }
}

/**
 * Init row actions of a item.
 *
 * @param  object $item
 * @param  string $actionMenu
 * @param  array  $actionList
 * @param  object $model
 * @access public
 * @return bool
 */
function initItemActions(object &$item, string $actionMenu, array $actionList, object $model): bool
{
    if($actionMenu == 'divider')
    {
        $item->actions[] = array('name' => 'divider', 'type' => 'divider');
        return true;
    }

    global $app;
    $module = $model->getModuleName();
    if($module == 'flow') $module = $app->rawModule;
    $method = '';

    $isClickable = false;
    $actions     = explode('|', $actionMenu);
    foreach($actions as $action)
    {
        if(!isset($actionList[$action])) continue;

        $actionConfig = $actionList[$action];
        $notLoadModel = !empty($actionConfig['notLoadModel']) ? $actionConfig['notLoadModel'] : false;
        if(!empty($actionConfig['url']['module']) && $module != $actionConfig['url']['module'])
        {
            $module = $actionConfig['url']['module'];
            if(!$notLoadModel)
            {
                $rawModule = $module == 'projectbuild' ? 'build' : $module;
                $model = $app->control->loadModel($rawModule);
            }
        }

        $method = $action;
        if(!empty($actionConfig['url']['method']) && $method != $actionConfig['url']['method']) $method = $actionConfig['url']['method'];

        if(!method_exists($model, 'isClickable') || $model->isClickable($item, !$notLoadModel ? $method : $action))
        {
            $isClickable = true;
            break;
        }
    }

    if(!$method || !common::hasPriv($module, $method, $item)) return $isClickable;

    /* Check flow conditions for this object. */
    if(!in_array($model->config->edition, array('open', 'gitfox')) && $isClickable) $isClickable = checkFlowActionCondition($actionConfig, $method, $item, $model);

    $item->actions[] = array('name' => $action, 'disabled' => !$isClickable);

    return $isClickable;
}

/**
 * Check flow action conditions.
 *
 * @param  array  $actionConfig
 * @param  string $action
 * @param  object $item
 * @param  object $model
 * @access public
 * @return bool
 */
function checkFlowActionCondition(array $actionConfig, string $action, object $item, object $model): bool
{
    global $app;

    $module = $model->getModuleName();
    if($module == 'flow') $module = $app->rawModule;
    if(!empty($actionConfig['url']['module']) && $module != $actionConfig['url']['module']) $module = $actionConfig['url']['module'];

    $method = $action;
    if(!empty($actionConfig['url']['method']) && $method != $actionConfig['url']['method']) $method = $actionConfig['url']['method'];

    if($module == 'testtask' && $method == 'runCase') $module = 'testcase';
    if($module == 'projectrelease') $module = 'release';

    static $flowActions = [];
    if(empty($flowActions[$module])) $flowActions[$module] = $model->loadModel('workflowaction')->getList($module);

    if(empty($flowActions[$module])) return true;

    $model->loadModel('flow');
    foreach($flowActions[$module] as $flowAction)
    {
        if($flowAction->action == $method && $flowAction->extensionType != 'none' && $flowAction->status == 'enable' && !empty($flowAction->conditions))
        {
            if(!$model->flow->checkConditions($flowAction->conditions, $item)) return false;
        }
    }

    return true;
}

/**
 * 生成随机数。
 * Generate random number.
 *
 * @access public
 * @return int
 */
function updateSessionRandom(): int
{
    $random = mt_rand();
    $_SESSION['rand'] = $random;
    return $random;
}

/**
 * 获取可用的界面列表。
 * Get available vision list.
 *
 * @access public
 * @return array
 */
function getVisions(): array
{
    global $config, $lang;
    $visions    = array_flip(array_unique(array_filter(explode(',', trim($config->visions, ',')))));
    $visionList = $lang->visionList;
    return array_intersect_key($visionList, $visions);
}

/**
 * Save debug log to the php log file which prefix with 'debug.<today>'.
 *
 * @param  mixed ...$messages
 * @return void
 */
function debug(mixed ...$messages): void
{
    if(count($messages) > 1)
    {
        foreach($messages as $message) debug($message);
        return;
    }

    $message = current($messages);

    static $times = [];
    $time     = microtime(true);
    $duration = $times ? $time - end($times) : 0;
    $times[]  = $time;

    static $counts = [];
    $count    = $counts ? end($counts) + 1 : 1;
    $counts[] = $count;

    $logFile  = dirname(__FILE__, 2) . '/tmp/log/debug.' . date('Ymd') . '.log.php';
    $uid      = $_SERVER['HTTP_X_ZIN_UID'] ?? '';
    $count    = sprintf('%04d', $count);
    $time     = date('H:i:s');
    $duration = round($duration, 3);
    if($duration < 0.001) $duration = 0.001;
    if(is_object($message) || is_array($message)) $message = json_encode($message, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    file_put_contents($logFile, $count . ($uid ? " uid=$uid" : '') . " time=$time duration={$duration}s message=$message\n", FILE_APPEND);
}

/**
 * 为数组使用字母排序。
 * Use alphabetical sorting for arrays.
 *
 * @param  array  $data
 * @param  string $fieldName
 * @param  string $suffix
 * @return void
 */
function addPrefixToField(&$data, $fieldName, $suffix = '. ')
{
    $key = 0;
    foreach($data as &$item)
    {
        $prefix = '';
        $index  = $key;
        while($index >= 0)
        {
            $prefix = chr(65 + ($index % 26)) . $prefix;
            $index  = floor($index / 26) - 1;
        }
        if(is_array($item))
        {
            $item[$fieldName] = $prefix . $suffix . $item[$fieldName];
        }
        else
        {
            $item->{$fieldName} = $prefix . $suffix . $item->{$fieldName};
        }
        $key++;
    }
}
