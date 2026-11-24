<?php
/**
 * BI MySQL 逻辑 SQL 到 DuckDB 的受限编译器。
 */
class olapCompiler
{
    public const COMPATIBILITY_VERSION = 2;

    /**
     * 获取 SQL 引用的业务表或逻辑视图名称。
     *
     * @param  string $sql
     * @access public
     * @return array
     */
    public static function referencedTables(string $sql): array
    {
        preg_match_all('/\b(?:FROM|JOIN)\s+[`"]?((?:zt|ztv)_[A-Za-z0-9_]+)[`"]?/i', self::cleanSQL($sql), $matches);
        return array_values(array_unique(array_map('strtolower', $matches[1] ?? array())));
    }

    /**
     * 编译只读 SQL。
     *
     * @param  string $sql
     * @param  string $target
     * @param  array  $tableMap
     * @access public
     * @return object
     */
    public static function compile(string $sql, string $target, array $tableMap = array()): object
    {
        $sql = trim($sql);
        $sql = rtrim($sql, " \t\n\r;");
        self::assertReadOnly($sql);

        if($target !== 'mysql') $sql = self::quoteIdentifiers($sql);
        if($target === 'duckdb' && $tableMap) $sql = self::mapTableIdentifiers($sql, $tableMap);
        if($target !== 'mysql') $sql = self::formatLimit($sql);
        if($target === 'duckdb') $sql = self::formatDuckDBFunctions($sql);

        return (object)array(
            'sql'                  => $sql,
            'target'               => $target,
            'compatibilityVersion' => self::COMPATIBILITY_VERSION,
        );
    }

    /**
     * 确认 SQL 是单条只读 SELECT/WITH 查询。
     *
     * @param  string $sql
     * @access private
     * @return void
     */
    private static function assertReadOnly(string $sql): void
    {
        $clean = self::cleanSQL($sql);
        if(!preg_match('/^\s*(SELECT|WITH)\b/i', $clean)) throw new InvalidArgumentException('OLAP SQL is not a read-only SELECT');
        if(str_contains(rtrim(trim($clean), ';'), ';')) throw new InvalidArgumentException('OLAP SQL must contain exactly one statement');

        $securitySQL = preg_replace('/(?:\.|\bAS\s+)CREATE\b/i', ' SAFE_CREATE', $clean);
        $securitySQL = preg_replace('/\bTRUNCATE\s*\(/i', 'SAFE_TRUNCATE(', $securitySQL);
        $forbidden = array(
            'ATTACH', 'INSTALL', 'LOAD', 'COPY', 'PRAGMA', 'CALL', 'EXPORT', 'IMPORT',
            'VACUUM', 'CHECKPOINT', 'INSERT', 'UPDATE', 'DELETE', 'MERGE',
            'ALTER', 'DROP', 'CREATE', 'TRUNCATE', 'READ_CSV', 'READ_JSON', 'READ_PARQUET',
            'READ_BLOB', 'READ_TEXT', 'READ_DATABASE', 'PARQUET_SCAN', 'CSV_SCAN',
            'JSON_SCAN', 'GLOB', 'QUERY', 'QUERY_TABLE', 'MYSQL_SCAN', 'POSTGRES_SCAN',
            'SQLITE_SCAN', 'ICEBERG_SCAN', 'DELTA_SCAN',
        );
        foreach($forbidden as $keyword)
        {
            if(preg_match('/\b' . preg_quote($keyword, '/') . '\b/i', $securitySQL)) throw new InvalidArgumentException('OLAP SQL contains forbidden keyword');
        }
        if(preg_match('/\bREAD_[A-Z0-9_]+\b/i', $securitySQL)) throw new InvalidArgumentException('OLAP SQL contains forbidden file reader');
    }

    /**
     * 移除字符串和注释，保留可分析 SQL 结构。
     *
     * @param  string $sql
     * @access private
     * @return string
     */
    private static function cleanSQL(string $sql): string
    {
        $result = '';
        $length = strlen($sql);
        $quote  = '';
        for($index = 0; $index < $length; $index++)
        {
            $char = $sql[$index];
            $next = $index + 1 < $length ? $sql[$index + 1] : '';

            if($quote !== '')
            {
                if($char === '\\' && $quote === "'" && $index + 1 < $length)
                {
                    $index++;
                    continue;
                }
                if($char === $quote)
                {
                    if($next === $quote)
                    {
                        $index++;
                        continue;
                    }
                    $quote = '';
                    $result .= $char;
                }
                continue;
            }

            if($char === "'" || $char === '"' || $char === '`')
            {
                $quote = $char;
                $result .= $char;
                continue;
            }
            if(($char === '-' && $next === '-') || $char === '#')
            {
                while($index + 1 < $length && $sql[$index + 1] !== "\n") $index++;
                $result .= ' ';
                continue;
            }
            if($char === '/' && $next === '*')
            {
                $index += 2;
                while($index + 1 < $length && !($sql[$index] === '*' && $sql[$index + 1] === '/')) $index++;
                if($index + 1 < $length) $index++;
                $result .= ' ';
                continue;
            }
            $result .= $char;
        }
        return $result;
    }

    /**
     * 反引号转双引号。
     *
     * @param  string $sql
     * @access private
     * @return string
     */
    private static function quoteIdentifiers(string $sql): string
    {
        $result = '';
        $length = strlen($sql);
        $quote  = '';
        for($index = 0; $index < $length; $index++)
        {
            $char = $sql[$index];
            if($quote !== '')
            {
                $result .= $char;
                if($char === '\\' && $quote === "'" && $index + 1 < $length)
                {
                    $result .= $sql[++$index];
                    continue;
                }
                if($char === $quote)
                {
                    if($index + 1 < $length && $sql[$index + 1] === $quote)
                    {
                        $result .= $sql[++$index];
                        continue;
                    }
                    $quote = '';
                }
                continue;
            }

            if($char === "'" || $char === '"')
            {
                $quote   = $char;
                $result .= $char;
                continue;
            }
            if($char !== '`')
            {
                $result .= $char;
                continue;
            }

            $result .= '"';
            while(++$index < $length)
            {
                if($sql[$index] === '`')
                {
                    if($index + 1 < $length && $sql[$index + 1] === '`')
                    {
                        $result .= '""';
                        $index++;
                        continue;
                    }
                    $result .= '"';
                    break;
                }
                $result .= $sql[$index];
            }
        }
        return $result;
    }

    /**
     * MySQL LIMIT offset,count 转标准分页。
     *
     * @param  string $sql
     * @access private
     * @return string
     */
    private static function formatLimit(string $sql): string
    {
        return self::mapOutsideQuotedAndComments($sql, static fn(string $segment): string => preg_replace('/\bLIMIT\s+(\d+)\s*,\s*(\d+)\b/i', 'LIMIT $2 OFFSET $1', $segment));
    }

    /**
     * DuckDB 特有函数改写。
     *
     * @param  string $sql
     * @access private
     * @return string
     */
    private static function formatDuckDBFunctions(string $sql): string
    {
        $identifier = '(?:"(?:[^"]|"")*"|[A-Za-z_][A-Za-z0-9_]*)(?:\.(?:"(?:[^"]|"")*"|[A-Za-z_][A-Za-z0-9_]*))*';
        return self::mapOutsideQuotedAndComments($sql, static function(string $segment) use ($identifier): string
        {
            $segment = preg_replace_callback(
                '/\bIF\s*\(\s*LEFT\s*\(\s*(' . $identifier . ')\s*,\s*4\s*\)\s*=\s*(__ZTOLAP_[A-Za-z0-9_]+__)\s*,\s*LEFT\s*\(\s*(' . $identifier . ')\s*,\s*10\s*\)\s*,\s*(' . $identifier . ')\s*\)/i',
                static fn(array $matches): string => 'IF(substr(CAST(' . $matches[1] . ' AS VARCHAR), 1, 4) = ' . $matches[2] . ', CAST(substr(CAST(' . $matches[3] . ' AS VARCHAR), 1, 10) AS DATE), CAST(' . $matches[4] . ' AS DATE))',
                $segment
            );
            $segment = preg_replace('/\bYEAR\s*\(\s*end\s*\)/i', 'YEAR("end")', $segment);
            $segment = preg_replace_callback(
                '/\bLEFT\s*\(\s*(' . $identifier . ')\s*,\s*(\d+)\s*\)/i',
                static fn(array $matches): string => 'substr(CAST(' . $matches[1] . ' AS VARCHAR), 1, ' . $matches[2] . ')',
                $segment
            );
            $segment = preg_replace_callback(
                '/\bIF\s*\(\s*substr\s*\(\s*CAST\s*\(\s*(' . $identifier . ')\s+AS\s+VARCHAR\s*\)\s*,\s*1\s*,\s*4\s*\)\s*=\s*(__ZTOLAP_[A-Za-z0-9_]+__)\s*,\s*substr\s*\(\s*CAST\s*\(\s*(' . $identifier . ')\s+AS\s+VARCHAR\s*\)\s*,\s*1\s*,\s*10\s*\)\s*,\s*(' . $identifier . ')\s*\)/i',
                static fn(array $matches): string => 'IF(substr(CAST(' . $matches[1] . ' AS VARCHAR), 1, 4) = ' . $matches[2] . ', CAST(substr(CAST(' . $matches[3] . ' AS VARCHAR), 1, 10) AS DATE), CAST(' . $matches[4] . ' AS DATE))',
                $segment
            );
            $segment = preg_replace_callback(
                '/\bYEAR\s*\(\s*CONCAT\s*\(\s*(' . $identifier . ')\s*,\s*(__ZTOLAP_[A-Za-z0-9_]+__)\s*\)\s*\)/i',
                static fn(array $matches): string => 'YEAR(CAST(CONCAT(' . $matches[1] . ', ' . $matches[2] . ') AS DATE))',
                $segment
            );
            return preg_replace_callback(
                '/\bTO_DAYS\s*\(\s*(' . $identifier . '|DATE\s*\'[^\']+\')\s*\)/i',
                static fn(array $matches): string => "(date_diff('day', DATE '0001-01-01', CAST(" . $matches[1] . ' AS DATE)) + 366)',
                $segment
            );
        });
    }

    /**
     * 将物理业务表前缀映射为 Runtime 逻辑 zt_* 表名。
     *
     * @param  string $sql
     * @param  array  $tableMap
     * @access private
     * @return string
     */
    private static function mapTableIdentifiers(string $sql, array $tableMap): string
    {
        $map = array();
        foreach($tableMap as $physical => $logical)
        {
            if(preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $physical) && preg_match('/^[a-z][a-z0-9_]*$/', $logical)) $map[$physical] = $logical;
        }
        if(!$map) return $sql;

        $result = '';
        $plain  = '';
        $length = strlen($sql);
        for($index = 0; $index < $length; $index++)
        {
            $char = $sql[$index];
            $next = $index + 1 < $length ? $sql[$index + 1] : '';
            $isLineComment  = ($char === '-' && $next === '-') || $char === '#';
            $isBlockComment = $char === '/' && $next === '*';
            $isString       = $char === "'";
            $isIdentifier   = $char === '"' || $char === '`';
            if(!$isLineComment && !$isBlockComment && !$isString && !$isIdentifier)
            {
                $plain .= $char;
                continue;
            }

            $result .= self::replaceBareIdentifiers($plain, $map);
            $plain   = '';
            $start   = $index;
            if($isLineComment)
            {
                while($index + 1 < $length && $sql[$index + 1] !== "\n") $index++;
            }
            elseif($isBlockComment)
            {
                $index += 2;
                while($index + 1 < $length && !($sql[$index] === '*' && $sql[$index + 1] === '/')) $index++;
                if($index + 1 < $length) $index++;
            }
            else
            {
                $quote = $char;
                while(++$index < $length)
                {
                    if($sql[$index] === '\\' && $quote === "'" && $index + 1 < $length)
                    {
                        $index++;
                        continue;
                    }
                    if($sql[$index] !== $quote) continue;
                    if($index + 1 < $length && $sql[$index + 1] === $quote)
                    {
                        $index++;
                        continue;
                    }
                    break;
                }
            }

            $token = substr($sql, $start, $index - $start + 1);
            if($isIdentifier && strlen($token) >= 2)
            {
                $identifier = substr($token, 1, -1);
                if(isset($map[$identifier]))
                {
                    $token = '"' . $map[$identifier] . '"';
                }
                elseif($token[0] === '`')
                {
                    $token = '"' . $identifier . '"';
                }
            }
            $result .= $token;
        }
        return $result . self::replaceBareIdentifiers($plain, $map);
    }

    /**
     * 替换普通 SQL 片段中的标识符。
     *
     * @param  string $segment
     * @param  array  $map
     * @access private
     * @return string
     */
    private static function replaceBareIdentifiers(string $segment, array $map): string
    {
        return preg_replace_callback('/\b[A-Za-z_][A-Za-z0-9_]*\b/', static fn(array $matches): string => $map[$matches[0]] ?? $matches[0], $segment);
    }

    /**
     * 仅处理字符串、标识符和注释之外的 SQL 片段。
     *
     * @param  string   $sql
     * @param  callable $mapper
     * @access private
     * @return string
     */
    private static function mapOutsideQuotedAndComments(string $sql, callable $mapper): string
    {
        $result      = '';
        $plain       = '';
        $replacements = array();
        $length      = strlen($sql);
        $tokenPrefix = '__ZTOLAP_' . substr(hash('sha256', $sql), 0, 12) . '_';

        for($index = 0; $index < $length; $index++)
        {
            $char = $sql[$index];
            $next = $index + 1 < $length ? $sql[$index + 1] : '';
            $isLineComment  = ($char === '-' && $next === '-') || $char === '#';
            $isBlockComment = $char === '/' && $next === '*';
            $isQuote        = $char === "'" || $char === '"' || $char === '`';
            if(!$isLineComment && !$isBlockComment && !$isQuote)
            {
                $plain .= $char;
                continue;
            }

            $result .= $plain;
            $plain   = '';
            $start   = $index;
            if($isLineComment)
            {
                while($index + 1 < $length && $sql[$index + 1] !== "\n") $index++;
            }
            elseif($isBlockComment)
            {
                $index += 2;
                while($index + 1 < $length && !($sql[$index] === '*' && $sql[$index + 1] === '/')) $index++;
                if($index + 1 < $length) $index++;
            }
            else
            {
                $quote = $char;
                while(++$index < $length)
                {
                    if($sql[$index] === '\\' && $quote === "'" && $index + 1 < $length)
                    {
                        $index++;
                        continue;
                    }
                    if($sql[$index] !== $quote) continue;
                    if($index + 1 < $length && $sql[$index + 1] === $quote)
                    {
                        $index++;
                        continue;
                    }
                    break;
                }
            }

            $token = $tokenPrefix . count($replacements) . '__';
            $replacements[$token] = substr($sql, $start, $index - $start + 1);
            $result .= $token;
        }

        $result .= $plain;
        $mapped = call_user_func($mapper, $result);
        return strtr($mapped, $replacements);
    }
}
