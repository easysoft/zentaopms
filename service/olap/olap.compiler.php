<?php
/**
 * BI MySQL 逻辑 SQL 到 DuckDB 的受限编译器。
 */
class olapCompiler
{
    /**
     * SQL 编译器、校验器和兼容宏共同使用的协议版本。
     */
    public const COMPATIBILITY_VERSION = 3;

    /**
     * 获取 SQL 引用的业务表或逻辑视图名称。
     *
     * @param  string $sql
     * @access public
     * @return array
     */
    public static function referencedTables(string $sql): array
    {
        $tokens = self::tokenizeSQL($sql);
        $tables = array();
        $count  = count($tokens);
        for($index = 0; $index < $count; $index++)
        {
            $token = $tokens[$index];
            if($token['type'] !== 'word' || !in_array(strtoupper($token['value']), array('FROM', 'JOIN'), true)) continue;

            $nextIndex = self::nextTokenIndex($tokens, $index);
            if($nextIndex === null) continue;

            $table = '';
            while($nextIndex !== null)
            {
                $candidate = $tokens[$nextIndex];
                if(!in_array($candidate['type'], array('word', 'identifier'), true)) break;
                $table = (string)$candidate['value'];

                $dotIndex = self::nextTokenIndex($tokens, $nextIndex);
                if($dotIndex === null || $tokens[$dotIndex]['type'] !== 'symbol' || $tokens[$dotIndex]['value'] !== '.') break;
                $nextIndex = self::nextTokenIndex($tokens, $dotIndex);
            }
            if(preg_match('/^(?:zt|ztv)_[A-Za-z0-9_]+$/i', $table)) $tables[] = strtolower($table);
        }
        return array_values(array_unique($tables));
    }

    /**
     * 编译只读 SQL。
     *
     * @param  string $sql
     * @param  string $target
     * @param  array  $tableMap
     * @param  string $sourceDialect
     * @access public
     * @return object
     */
    public static function compile(string $sql, string $target, array $tableMap = array(), string $sourceDialect = 'duckdb'): object
    {
        $sql = trim($sql);
        $sql = rtrim($sql, " \t\n\r;");
        self::assertReadOnly($sql);

        if($target !== 'mysql')
        {
            $sql = self::quoteIdentifiers($sql, $sourceDialect);
            if(strtolower($sourceDialect) === 'mysql') self::assertReadOnly($sql);
        }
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
        $tokens = self::tokenizeSQL($sql);
        if(empty($tokens) || $tokens[0]['type'] !== 'word' || !in_array(strtoupper($tokens[0]['value']), array('SELECT', 'WITH'), true))
        {
            throw new InvalidArgumentException('OLAP SQL is not a read-only SELECT');
        }

        $count = count($tokens);
        for($index = 0; $index < $count; $index++)
        {
            if($tokens[$index]['type'] !== 'symbol' || $tokens[$index]['value'] !== ';') continue;
            if(self::nextTokenIndex($tokens, $index) !== null) throw new InvalidArgumentException('OLAP SQL must contain exactly one statement');
        }

        $forbidden = array(
            'ATTACH', 'INSTALL', 'LOAD', 'COPY', 'PRAGMA', 'CALL', 'EXPORT', 'IMPORT',
            'VACUUM', 'CHECKPOINT', 'INSERT', 'UPDATE', 'DELETE', 'MERGE',
            'ALTER', 'DROP', 'CREATE', 'TRUNCATE',
        );
        $fileFunctions = array(
            'SNIFF_CSV', 'PARQUET_SCAN', 'CSV_SCAN', 'JSON_SCAN', 'GLOB', 'QUERY', 'QUERY_TABLE',
            'MYSQL_SCAN', 'POSTGRES_SCAN', 'SQLITE_SCAN', 'ICEBERG_SCAN', 'DELTA_SCAN',
            'PARQUET_METADATA', 'PARQUET_SCHEMA', 'PARQUET_FILE_METADATA', 'PARQUET_KV_METADATA',
            'PARQUET_BLOOM_PROBE',
        );
        $tableFunctions = array('UNNEST', 'GENERATE_SERIES', 'RANGE');
        for($index = 0; $index < $count; $index++)
        {
            $token = $tokens[$index];
            if(!in_array($token['type'], array('word', 'identifier'), true)) continue;

            $keyword = strtoupper($token['value']);
            $nextIndex = self::nextTokenIndex($tokens, $index);
            $next      = $nextIndex === null ? null : $tokens[$nextIndex];
            if($token['type'] === 'word' && in_array($keyword, $forbidden, true) && !self::isExpressionIdentifier($tokens, $index))
            {
                if($keyword === 'TRUNCATE' && $next !== null && $next['type'] === 'symbol' && $next['value'] === '(') continue;
                throw new InvalidArgumentException('OLAP SQL contains forbidden keyword');
            }
            if($next !== null && $next['type'] === 'symbol' && $next['value'] === '(' && (str_starts_with($keyword, 'READ_') || in_array($keyword, $fileFunctions, true)))
            {
                throw new InvalidArgumentException('OLAP SQL contains forbidden file reader');
            }
            if($token['type'] === 'word' && in_array($keyword, array('FROM', 'JOIN'), true))
            {
                if($next === null) continue;
                $sourceIndex = $nextIndex;
                while($sourceIndex !== null && $tokens[$sourceIndex]['type'] === 'word' && in_array(strtoupper($tokens[$sourceIndex]['value']), array('LATERAL', 'ONLY'), true))
                {
                    $sourceIndex = self::nextTokenIndex($tokens, $sourceIndex);
                }
                if($sourceIndex === null) continue;
                $source = $tokens[$sourceIndex];
                if($source['type'] === 'string') throw new InvalidArgumentException('OLAP SQL contains forbidden file source');

                $afterSource = self::nextTokenIndex($tokens, $sourceIndex);
                if(in_array($source['type'], array('word', 'identifier'), true) && $afterSource !== null && $tokens[$afterSource]['type'] === 'symbol' && $tokens[$afterSource]['value'] === '(' &&
                    !in_array(strtoupper($source['value']), $tableFunctions, true))
                {
                    throw new InvalidArgumentException('OLAP SQL contains forbidden table function');
                }
            }
        }
    }

    /**
     * 将 SQL 拆分为结构化 token。
     *
     * @param  string $sql
     * @access private
     * @return array
     */
    private static function tokenizeSQL(string $sql): array
    {
        $tokens = array();
        $length = strlen($sql);
        for($index = 0; $index < $length; $index++)
        {
            $char = $sql[$index];
            $next = $index + 1 < $length ? $sql[$index + 1] : '';
            if(ctype_space($char)) continue;
            if(($char === '-' && $next === '-') || $char === '#')
            {
                while($index + 1 < $length && $sql[$index + 1] !== "\n") $index++;
                continue;
            }
            if($char === '/' && $next === '*')
            {
                $index += 2;
                while($index + 1 < $length && !($sql[$index] === '*' && $sql[$index + 1] === '/')) $index++;
                if($index + 1 >= $length) throw new InvalidArgumentException('OLAP SQL contains an unterminated comment');
                $index++;
                continue;
            }

            if($char === '$' && preg_match('/\G\$[A-Za-z0-9_]*\$/', $sql, $dollar, 0, $index))
            {
                $delimiter = $dollar[0];
                $end       = strpos($sql, $delimiter, $index + strlen($delimiter));
                if($end === false) throw new InvalidArgumentException('OLAP SQL contains an unterminated quoted value');
                $tokens[] = array('type' => 'string', 'value' => substr($sql, $index + strlen($delimiter), $end - $index - strlen($delimiter)));
                $index = $end + strlen($delimiter) - 1;
                continue;
            }

            if($char === "'" || $char === '"' || $char === '`')
            {
                $quote = $char;
                $value = '';
                for($index++; $index < $length; $index++)
                {
                    $current = $sql[$index];
                    if($current === '\\' && $quote === "'" && $index + 1 < $length)
                    {
                        $value .= $sql[++$index];
                        continue;
                    }
                    if($current === $quote)
                    {
                        if($index + 1 < $length && $sql[$index + 1] === $quote)
                        {
                            $value .= $quote;
                            $index++;
                            continue;
                        }
                        break;
                    }
                    $value .= $current;
                }
                if($index >= $length) throw new InvalidArgumentException('OLAP SQL contains an unterminated quoted value');
                $tokens[] = array('type' => $quote === "'" ? 'string' : 'identifier', 'value' => $value);
                continue;
            }

            if(preg_match('/[A-Za-z_]/', $char))
            {
                $value = $char;
                while($index + 1 < $length && preg_match('/[A-Za-z0-9_$]/', $sql[$index + 1])) $value .= $sql[++$index];
                $tokens[] = array('type' => 'word', 'value' => $value);
                continue;
            }

            if(ctype_digit($char))
            {
                $value = $char;
                while($index + 1 < $length && preg_match('/[0-9A-Za-z_.]/', $sql[$index + 1])) $value .= $sql[++$index];
                $tokens[] = array('type' => 'number', 'value' => $value);
                continue;
            }

            $operator = substr($sql, $index, 2);
            if(in_array($operator, array('<=', '>=', '<>', '!=', '||', '::'), true))
            {
                $tokens[] = array('type' => 'symbol', 'value' => $operator);
                $index++;
                continue;
            }
            $tokens[] = array('type' => 'symbol', 'value' => $char);
        }
        return $tokens;
    }

    private static function nextTokenIndex(array $tokens, int $index): ?int
    {
        return isset($tokens[$index + 1]) ? $index + 1 : null;
    }

    private static function isExpressionIdentifier(array $tokens, int $index): bool
    {
        $previous = isset($tokens[$index - 1]) ? strtoupper((string)$tokens[$index - 1]['value']) : '';
        $next     = isset($tokens[$index + 1]) ? strtoupper((string)$tokens[$index + 1]['value']) : '';
        if(in_array($previous, array('.', 'AS'), true)) return true;

        $expressionPrevious = array('SELECT', 'DISTINCT', ',', '(', 'WHERE', 'AND', 'OR', 'ON', 'HAVING', 'BY', 'THEN', 'ELSE', 'WHEN', '=', '!=', '<>', '<', '>', '<=', '>=', '+', '-', '*', '/', '::');
        $expressionNext     = array('FROM', ',', ')', 'AS', 'WHERE', 'GROUP', 'ORDER', 'LIMIT', 'OFFSET', 'HAVING', 'ON', 'JOIN', 'LEFT', 'RIGHT', 'INNER', 'OUTER', 'ASC', 'DESC', 'NULLS', 'COLLATE', 'IN', 'NOT', 'LIKE', 'RLIKE', 'REGEXP', 'GLOB', 'IS', 'BETWEEN', '=', '!=', '<>', '<', '>', '<=', '>=', '+', '-', '*', '/', '::');
        return in_array($previous, $expressionPrevious, true) && ($next === '' || in_array($next, $expressionNext, true));
    }

    /**
     * 根据来源方言转换字符串和标识符引号。
     *
     * @param  string $sql
     * @param  string $sourceDialect
     * @access private
     * @return string
     */
    private static function quoteIdentifiers(string $sql, string $sourceDialect = 'duckdb'): string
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

            if($char === '"' && strtolower($sourceDialect) === 'mysql')
            {
                $result .= "'";
                while(++$index < $length)
                {
                    if($sql[$index] === '\\' && $index + 1 < $length)
                    {
                        $escaped = $sql[++$index];
                        $result .= $escaped === "'" ? "''" : $escaped;
                        continue;
                    }
                    if($sql[$index] === '"')
                    {
                        if($index + 1 < $length && $sql[$index + 1] === '"')
                        {
                            $result .= '"';
                            $index++;
                            continue;
                        }
                        break;
                    }
                    $result .= $sql[$index] === "'" ? "''" : $sql[$index];
                }
                $result .= "'";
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
                '/\bTO_DAYS\s*\(\s*(' . $identifier . '|DATE\s+(?:' . $identifier . '|__ZTOLAP_[A-Za-z0-9_]+__))\s*\)/i',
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
