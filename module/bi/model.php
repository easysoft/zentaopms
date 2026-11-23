<?php

class biModel extends model
{
    /**
     * 当前请求内 DuckDB 列信息缓存。
     *
     * @var array
     * @access protected
     */
    protected array $duckdbColumns = array();

    /**
     * 获得可查看的对象ID列表。
     * Get viewable object idlist.
     *
     * @param  string $objectType dimension|screen|pivot|chart
     * @access public
     * @return array
     */
    public function getViewableObject($objectType)
    {
        if(!in_array($objectType, array('dimension', 'screen', 'pivot', 'chart'))) return array();

        $table = array(
            'dimension' => TABLE_DIMENSION,
            'screen'    => TABLE_SCREEN,
            'pivot'     => TABLE_PIVOT,
            'chart'     => TABLE_CHART
        );

        $objects = $this->dao->select('id,`createdBy`,acl,whitelist')->from($table[$objectType])
            ->where('deleted')->eq('0')
            ->fetchAll('id');

        /* IF table have not acl or whitelist field */
        $object = reset($objects);
        if(!isset($object->acl) || !isset($object->whitelist))
        {
            $objects = $this->dao->select('id')->from($table[$objectType])
                ->where('deleted')->eq('0')
                ->fetchAll('id');

            return array_keys($objects);
        }

        /* IF table have acl and whitelist field */
        if($this->app->user->admin) return array_keys($objects);

        $objectIDList = array();
        $account      = $this->app->user->account;
        foreach($objects as $objectID => $object)
        {
            if($object->createdBy == $account)
            {
                $objectIDList[] = $objectID;
            }
            else
            {
                if($object->acl == 'open')
                {
                    $objectIDList[] = $objectID;
                }
                else
                {
                    $whitelist = explode(',', $object->whitelist);
                    if(in_array($account, $whitelist)) $objectIDList[] = $objectID;
                }
            }
        }

        return $objectIDList;
    }

    /**
     * 解析sql语句。
     * Parse sql to statement.
     *
     * @param  string $sql
     * @access public
     * @return object|false
     */
    public function parseToStatement($sql)
    {
        $this->app->loadClass('sqlparser', true);
        $parser = new sqlparser($sql);

        if(empty($parser->statements) || !isset($parser->statements[0])) return false;

        $statement = $parser->statements[0];

        return !empty($statement) ? $statement : false;
    }

    /**
     * 获取sql中的表、字段。
     * Get tables and fields form sql.
     *
     * @param  string $sql
     * @access public
     * @return array|false
     */
    public function getTableAndFields(string $sql): array|false
    {
        $statement = $this->parseToStatement($sql);

        if(empty($statement)) return false;
        return array('tables' => array_unique($this->getTables($statement, true)), 'fields' => $this->getFields($statement));
    }

    /**
     * 获取sql中的字段。
     * Get fields form sqlparser statment.
     *
     * @param  object $statment
     * @access public
     * @return array
     */
    public function getFields(object $statement): array
    {
        if(!$statement->expr) return array();

        $fields = array();
        foreach($statement->expr as $fieldInfo)
        {
            $field = $fieldInfo->expr;
            $alias = $field;
            if(!empty($fieldInfo->alias))
            {
                $alias = $fieldInfo->alias;
            }
            elseif(strrpos($field, '.') !== false)
            {
                $alias = explode('.', $field)[1];
            }
            $fields[$alias] = $field;
        }
        return $fields;
    }

    /**
     * 获取sql中的表名。
     * Get tables form sqlparser statment.
     *
     * @param  object $statment
     * @param  bool   $deep
     * @access public
     * @return array
     */
    public function getTables(object $statement, bool $deep = false): array
    {
        $tables = array();
        if($statement->from)
        {
            foreach($statement->from as $fromInfo)
            {
                if($fromInfo->table)
                {
                    $tables[] = $fromInfo->table;
                }
                elseif($deep && $fromInfo->subquery)
                {
                    $parser = new sqlparser($fromInfo->expr);
                    $subTables = $this->getTables($parser->statements[0], true);
                    $tables = array_merge($tables, $subTables);
                }
            }
        }

        if($statement->join)
        {
            foreach($statement->join as $joinInfo)
            {
                if($joinInfo->expr->table)
                {
                    $tables[] = $joinInfo->expr->table;
                }
                elseif($deep && $joinInfo->expr->subquery)
                {
                    $parser = new sqlparser($joinInfo->expr->expr);
                    $subTables = $this->getTables($parser->statements[0], true);
                    $tables = array_merge($tables, $subTables);
                }
            }
        }

        return array_filter(array_unique($tables));
    }

    /**
     * 解析sql语句，返回sql中出现的表别名和表名的键值对列表。
     * Parse sql to alias => table list.
     *
     * @param  string $sql
     * @access public
     * @return array
     */
    public function parseTableList($sql)
    {
        $statement = $this->parseToStatement($sql);

        if(!$statement) return array();

        $tableList = array();
        if($statement->from)
        {
            foreach($statement->from as $fromInfo)
            {
                if(!empty($fromInfo->alias) && $fromInfo->subquery == 'SELECT')
                {
                    $tableList[$fromInfo->alias] = $fromInfo->expr;
                }
                elseif(!empty($fromInfo->alias) && !empty($fromInfo->table))
                {
                    $tableList[$fromInfo->alias] = $fromInfo->table;
                }
                elseif(empty($fromInfo->alias) && !empty($fromInfo->table))
                {
                    $tableList[$fromInfo->table] = $fromInfo->table;
                }
            }
        }
        if($statement->join)
        {
            foreach($statement->join as $joinInfo)
            {
                if(!empty($joinInfo->expr->alias) && $joinInfo->expr->subquery == 'SELECT')
                {
                    $tableList[$joinInfo->expr->alias] = $joinInfo->expr->expr;
                }
                elseif(!empty($joinInfo->expr->alias) && !empty($joinInfo->expr->table))
                {
                    $tableList[$joinInfo->expr->alias] = $joinInfo->expr->table;
                }
                elseif(empty($joinInfo->expr->alias) && !empty($joinInfo->expr->table))
                {
                    $tableList[$joinInfo->expr->table] = $joinInfo->expr->table;
                }
            }
        }

        return $tableList;
    }

    /**
     * 解析sql语句，返回sql中查询的字段名和字段所属表的键值对。
     * Parse sql to field => table list.
     *
     * @param  string $sql
     * @access public
     * @return array
     */
    public function getFieldsWithTable($sql)
    {
        $this->loadModel('dev');
        $statement = $this->parseToStatement($sql);

        if(empty($statement) || !isset($statement->expr)) return array();

        $fieldList = array();
        foreach($statement->expr as $expr)
        {
            $table = empty($expr->table) ? $statement->from[0]->table : $this->getTableByAlias($statement, $expr->table);

            if((empty($expr->table) && $expr->expr == "*") || (!empty($expr->table) && $expr->expr == "{$expr->table}.*"))
            {
                $fields = $this->dev->getFields($table);
                foreach($fields as $field => $fieldInfo) $fieldList[$field] = $table;
            }

            if(!empty($expr->column))
            {
                $field = !empty($expr->alias) ? $expr->alias : $expr->column;
                $fieldList[$field] = $table;
            }
        }

        return $fieldList;
    }

    /**
     * Parse sql to alias => field pairs.
     *
     * @param  string $sql
     * @access public
     * @return array
     */
    public function getFieldsWithAlias($sql)
    {
        $statement = $this->parseToStatement($sql);

        if(empty($statement)) return array();

        $fieldList = array();
        foreach($statement->expr as $expr)
        {
            $table = empty($expr->table) ? $statement->from[0]->table : $this->getTableByAlias($statement, $expr->table);

            if(str_ends_with($expr->expr, '*'))
            {
                $fields = $this->dev->getFields($table);
                foreach($fields as $field => $fieldInfo) $fieldList[$field] = $field;
            }
            else
            {
                $alias = !empty($expr->alias) ? $expr->alias : $expr->column;
                $field = $expr->column;

                $fieldList[$alias] = $field;
            }
        }

        return $fieldList;
    }

    /**
     * 根据表的别名获取其在sql语句中的表名。
     * Get table name by it's alias.
     *
     * @param  object $statment
     * @param  string $alias
     * @access public
     * @return string|false
     */
    public function getTableByAlias($statement, $alias)
    {
        $table = false;

        if($statement->from)
        {
            foreach($statement->from as $fromInfo) if($fromInfo->alias == $alias) $table = $fromInfo->table;
        }

        if($statement->join)
        {
            foreach($statement->join as $joinInfo) if($joinInfo->expr->alias == $alias) $table = $joinInfo->expr->table;
        }

        return $table;
    }

    /**
     * 选择实际查询引擎。
     *
     * @param  string $driver
     * @param  string $sql
     * @access protected
     * @return string
     */
    protected function resolveQueryDriver(string $driver, string $sql = ''): string
    {
        return $this->app->service('olap')->resolveQueryDriverForSQL($driver, $sql);
    }

    /**
     * 经独立 OLAP sidecar 执行只读 DuckDB 查询。
     *
     * @param  string $sql
     * @param  int    $maxRows
     * @param  int    $offset
     * @param  bool   $skipCount
     * @access protected
     * @return array|false
     */
    protected function queryDuckDB(string $sql, int $maxRows = 10000, int $offset = 0, bool $skipCount = false): array|false
    {
        return $this->app->service('olap')->query($sql, $maxRows, $offset, $skipCount);
    }

    /**
     * 从已有分页 SQL 提取行数和偏移量。
     *
     * @param  string $limitSql
     * @access protected
     * @return array
     */
    protected function duckdbLimit(string $limitSql): array
    {
        $matches = array();
        if(preg_match_all('/\bLIMIT\s+(\d+)\s*,\s*(\d+)/i', $limitSql, $matches, PREG_SET_ORDER))
        {
            $match = end($matches);
            return array((int)$match[2], (int)$match[1]);
        }
        if(preg_match_all('/\bLIMIT\s+(\d+)(?:\s+OFFSET\s+(\d+))?/i', $limitSql, $matches, PREG_SET_ORDER))
        {
            $match = end($matches);
            return array((int)$match[1], (int)($match[2] ?? 0));
        }
        return array(10000, 0);
    }

    /**
     * Try to explain sql.
     *
     * @param  string     $sql
     * @param  string     $driver mysql|duckdb
     * @access public
     * @return array
     */
    public function explainSQL($sql, $driver = 'mysql')
    {
        $this->checkExecutableSql($sql);

        $driver = $this->resolveQueryDriver($driver, $sql);
        if($driver === 'duckdb')
        {
            $columns = $this->getColumns($sql, 'duckdb');
            if($columns !== false) return array('result' => 'success');
            return array('result' => 'fail', 'message' => 'Sql error.');
        }

        $dbh = $this->app->loadDriver($driver);

        $isDM    = $this->config->db->driver == 'dm';
        $isPgSQL = in_array($this->config->db->driver, zget($this->config, 'pgsqlDriverList', array()));
        $prefixSQL = $driver == 'mysql' ? 'EXPLAIN' : 'PRAGMA enable_profiling=json; EXPLAIN ANALYZE';
        if(($isDM || $isPgSQL) && method_exists($dbh, 'formatSQL')) $sql = $dbh->formatSQL($sql);
        try
        {
            $isDM ? $dbh->exec("$prefixSQL $sql") : $dbh->query("$prefixSQL $sql")->fetchAll(); // [dmdb] EXPLAIN cannot fetch data.
        }
        catch(Exception $e)
        {
            $message = preg_replace("/\r|\n|\t/", "", $e->getMessage());
            $message = strip_tags($message);
            return array('result' => 'fail', 'message' => $message);
        }

        return array('result' => 'success');
    }

    /**
     * Query a sql with driver.
     *
     * @param  string     $driver mysql|duckdb
     * @param  string     $sql
     * @param  bool       $fetchAll
     * @access public
     * @return array|string
     */
    public function queryWithDriver($driver, $sql, $fetchAll = true)
    {
        $this->checkExecutableSql($sql);

        /* 过滤掉模板数据。 */
        if(strpos($sql, 'zt_project') !== false) $sql = preg_replace('/\bzt_project\b(?!\w)/', 'ztv_projectnotpl', $sql);
        if(strpos($sql, 'zt_task') !== false)    $sql = preg_replace('/\bzt_task\b(?!\w)/', 'ztv_tasknotpl', $sql);

        $driver = $this->resolveQueryDriver($driver, $sql);
        if($driver === 'duckdb')
        {
            $result = $this->queryDuckDB($sql, $fetchAll ? 0 : 1, 0, true);
            if($result === false) return $fetchAll ? array() : false;
            return $fetchAll ? $result['rows'] : reset($result['rows']);
        }

        $dbh = $this->app->loadDriver($driver);
        if($fetchAll) $results = $dbh->query($sql)->fetchAll();
        else $results = $dbh->query($sql)->fetch();

        return $results;
    }

    /**
     * Get sql result columns.
     *
     * @param  string     $sql
     * @param  string     $driver mysql|duckdb
     * @param  bool       $returnOrigin
     * @access public
     * @return array|false
     */
    public function getColumns(string $sql, $driver = 'mysql', $returnOrigin = false): array|false
    {
        $this->checkExecutableSql($sql);

        $driver = $this->resolveQueryDriver($driver, $sql);
        if(!in_array($driver, $this->config->bi->drivers)) return false;

        if($driver === 'duckdb')
        {
            $cacheKey = md5($sql);
            if(isset($this->duckdbColumns[$cacheKey]))
            {
                $columns = $this->duckdbColumns[$cacheKey];
            }
            else
            {
                $result = $this->queryDuckDB($sql, 1, 0, true);
                if($result === false) return false;

                $columns = array();
                foreach($result['columns'] as $name)
                {
                    $columns[] = array(
                        'name'        => $name,
                        'native_type' => $result['columnTypes'][$name] ?? 'VARCHAR',
                        'table'       => '',
                    );
                }
                $this->duckdbColumns[$cacheKey] = $columns;
            }
        }
        elseif($driver == 'mysql')
        {
            $columns = $this->dao->getColumns($sql);
        }
        elseif($driver == 'pgsql' || in_array($driver, $this->config->pgsqlDriverList))
        {
            $dbh  = $this->app->loadDriver($driver);
            $stmt = $dbh->query("SELECT * FROM ($sql) AS zt_columns LIMIT 0");
            if($stmt === false) return false;

            $columns = array();
            for($index = 0; $index < $stmt->columnCount(); $index++)
            {
                $column = $stmt->getColumnMeta($index);
                if($column !== false) $columns[] = $column;
            }
        }
        else
        {
            $dbh     = $this->app->loadDriver($driver);
            $columns = $dbh->query("DESCRIBE $sql")->fetchAll();
        }
        if($returnOrigin) return $columns;

        $result = array();
        foreach($columns as $column)
        {
            $column = (array)$column;

            $name       = in_array($driver, array('mysql', 'duckdb')) ? $column['name']        : $column['column_name'];
            $nativeType = in_array($driver, array('mysql', 'duckdb')) ? zget($column, 'native_type', 'string') : zget($column, 'column_type', 'string');

            $result[$name] = array('name' => $name, 'native_type' => $nativeType);
        }

        return $result;
    }

    /**
     * 获取表的字段类型。
     * Get table data.
     *
     * @param  string $sql
     * @param  string $driverName mysql|duckdb
     * @param  array  $columns
     * @access public
     * @return object
     */
    public function getColumnsType(string $sql, string $driverName = 'mysql', array $columns = array()): object
    {
        $driverName = $this->resolveQueryDriver($driverName, $sql);
        if(empty($columns))
        {
            $columns = $this->getColumns($sql, $driverName);
            if($columns === false) return new stdclass();
        }

        $columnTypes = new stdclass();
        foreach($columns as $column)
        {
            $field      = $column['name'];
            $nativeType = $column['native_type'];
            /* DuckDB DECIMAL(prec, scale), NUMERIC(prec, scale), process it to DECIMAL and NUMERIC */
            $nativeType = strpos($nativeType, 'DECIMAL') === 0 ? 'DECIMAL' : $nativeType;
            $nativeType = strpos($nativeType, 'NUMERIC') === 0 ? 'NUMERIC' : $nativeType;
            $type       = zget($this->config->bi->columnTypes->$driverName, $nativeType, 'string');

            if(isset($columnTypes->$field)) $field = $column['table'] . $field;
            $columnTypes->$field = $type;
        }

        return $columnTypes;
    }

    /**
     * Get object options.
     *
     * @param  string $type user|product|project|execution|dept
     * @access public
     * @return array
     */
    public function getScopeOptions($type)
    {
        $options = array();
        switch($type)
        {
            case 'user':
                $options = $this->loadModel('user')->getPairs('noletter');
                break;
            case 'product':
                $options = $this->loadModel('product')->getPairs();
                break;
            case 'project':
                $options = $this->loadModel('project')->getPairsByProgram();
                break;
            case 'execution':
                $options = $this->loadModel('execution')->getPairs();
                break;
            case 'dept':
                $options = $this->loadModel('dept')->getOptionMenu(0);
                break;
            case strpos($type, '.') !== false:
                $params = explode('.', $type);
                if(empty(array_filter($params)))
                {
                    $options = array();
                }
                else
                {
                    $module   = $params[0];
                    $typeList = $params[1] . 'List';
                    $this->app->loadLang($module);
                    $options = $this->lang->$module->$typeList;
                }
                break;
        }

        return $options;
    }

    /**
     * 校验字段来源对象名，只允许字母、数字与下划线，防止路径穿越。
     * Validate the object name of the field source, only letters, digits and underscore are allowed.
     *
     * @param  string $object
     * @access public
     * @return bool
     */
    public static function isSafeTableObject(string $object): bool
    {
        return preg_match('/^[A-Za-z0-9_]+$/', $object) === 1;
    }

    /**
     * 去掉SQL中字符串字面量与注释的内容，便于做关键字校验，避免正常取值、注释说明被误判。
     * Strip the content of the string literals and comments in the sql, so that the keyword check can not be triggered by normal values.
     *
     * 字符串字面量（单引号/双引号，支持反斜杠转义与双写转义）替换为同类型的空字面量；
     * 行注释（-- 与 #）与块注释的内容替换为一个空格，使 into+块注释+outfile 这类被注释分隔的写法
     * 中性化为 into outfile。MySQL 的版本注释（以 /*! 开头，内容会被数据库执行）只去掉注释定界符与版本号、
     * 保留其中的内容，让其关键字同样参与校验。
     *
     * @param  string $sql
     * @access public
     * @return string
     */
    public static function stripSqlLiterals(string $sql): string
    {
        $result = '';
        $length = strlen($sql);
        for($i = 0; $i < $length; $i++)
        {
            $char = $sql[$i];

            /* 行注释：# 到行尾。 */
            if($char === '#')
            {
                for(; $i < $length and $sql[$i] !== "\n"; $i++);
                $result .= ' ';
                continue;
            }

            /* 行注释：-- 后跟空白或控制字符（或到末尾）才是注释，与 MySQL 语义一致，避免把 1--1 这类表达式整段剥离。 */
            if($char === '-' and $i + 1 < $length and $sql[$i + 1] === '-')
            {
                $next = $i + 2 < $length ? $sql[$i + 2] : ' ';
                if(ord($next) <= 0x20)
                {
                    for(; $i < $length and $sql[$i] !== "\n"; $i++);
                    $result .= ' ';
                    continue;
                }
            }

            /* 块注释与 MySQL 版本注释。 */
            if($char === '/' and $i + 1 < $length and $sql[$i + 1] === '*')
            {
                $isVersionComment = ($i + 2 < $length && $sql[$i + 2] === '!');
                $content = '';
                $i += $isVersionComment ? 3 : 2;
                for(; $i < $length; $i++)
                {
                    if($sql[$i] === '*' and $i + 1 < $length and $sql[$i + 1] === '/') break;
                    if($isVersionComment) $content .= $sql[$i];
                }
                $i++;
                $result .= $isVersionComment ? ' ' . preg_replace('/^\s*\d*\s*/', ' ', $content) : ' ';
                continue;
            }

            /* 字符串字面量：内容替换为空，保留引号。 */
            if($char === "'" or $char === '"')
            {
                $quote = $char;
                for($i++; $i < $length; $i++)
                {
                    if($sql[$i] === '\\') { $i++; continue; }
                    if($sql[$i] !== $quote) continue;
                    if($i + 1 < $length and $sql[$i + 1] === $quote) { $i++; continue; }
                    break;
                }
                $result .= $quote . $quote;
                continue;
            }

            $result .= $char;
        }

        return $result;
    }

    /**
     * 判断SQL是否包含写文件、读文件或导入数据等危险语法。
     * Check whether the sql contains dangerous syntax such as writing, reading files or loading data.
     *
     * @param  string $sql
     * @access public
     * @return bool
     */
    public static function isDangerousSql(string $sql): bool
    {
        $sql = self::stripSqlLiterals($sql);
        return preg_match('/\binto\s+(outfile|dumpfile)\b|\bload_file\s*\(|\bload\s+data\b|\bload\s+xml\b/i', $sql) === 1;
    }

    /**
     * 获取 dataview/table 目录下的表结构定义文件，对象名非法或文件越出目录时返回空字符串。
     * Get the schema file under dataview/table, return '' when the object name is illegal or the file is outside the directory.
     *
     * @param  string $object
     * @access public
     * @return string
     */
    public function getTableSchemaFile(string $object): string
    {
        if(!self::isSafeTableObject($object)) return '';

        $root = realpath($this->app->getModuleRoot() . 'dataview' . DS . 'table');
        if($root === false) return '';

        $path = realpath($root . DS . $object . '.php');
        if($path === false) return '';
        if(strncmp($path, $root . DS, strlen($root) + 1) !== 0) return '';

        return is_file($path) ? $path : '';
    }

    /**
     * Get object options.
     *
     * @param  string $object
     * @param  string $field
     * @access public
     * @return array
     */
    public function getDataviewOptions($object, $field)
    {
        $options = array();
        $path    = $this->getTableSchemaFile((string)$object);
        if($path)
        {
            include $path;
            $fieldConfig = zget($schema->fields, $field, array());
            $options = zget($fieldConfig, 'options', array());
        }

        return is_array($options) ? $options : array();
    }

    /**
     * Get object options.
     *
     * @param  string $object
     * @param  string $field
     * @access public
     * @return array
     */
    public function getObjectOptions($object, $field)
    {
        $options = array();
        $useTable = $object;
        $useField = $field;

        $path = $this->getTableSchemaFile((string)$object);
        if($path)
        {
            include $path;
            $fieldObject = isset($schema->fields[$field]['object']) ? $schema->fields[$field]['object'] : '';
            $fieldShow   = isset($schema->fields[$field]['show']) ? explode('.', $schema->fields[$field]['show']) : array();

            if($fieldObject) $useTable = $fieldObject;
            if(count($fieldShow) == 2) $useField = $fieldShow[1];
        }

        $table = isset($this->config->objectTables[$useTable]) ? $this->config->objectTables[$useTable] : zget($this->config->objectTables, $object, '');
        if($table)
        {
            $columns = $this->dao->descTable($table);
            foreach($columns as $id => $column) $columns[$id] = (array)$column;
            $fieldList = array_column($columns, 'field');

            $useField = in_array($useField, $fieldList) ? $useField : 'id';
            $options = $this->dao->select("id, {$useField}")->from($table)->fetchPairs();
            // htmlspecialchars values
            foreach($options as $key => $value) $options[$key] = str_replace('"', '', htmlspecialchars_decode($value));
        }

        return $options;
    }

    /**
     * Get pairs from column by keyField and valueField.
     *
     * @param  string $sql
     * @param  string $keyField
     * @param  string $valueField
     * @param  string $driver
     * @access public
     * @return array
     */
    public function getOptionsFromSql(string $sql, $driver, string $keyField, string $valueField): array
    {
        $this->checkExecutableSql($sql);

        $options = array();
        $cols    = $this->queryWithDriver((string)$driver, $sql);
        $sample  = current($cols);

        if(!isset($sample->$keyField) or !isset($sample->$valueField)) return $options;

        foreach($cols as $col)
        {
            $key   = $col->$keyField;
            $value = $col->$valueField;
            $options[$key] = $value;
        }

        return $options;
    }

    /**
     * 生成水球图参数。
     * Generate water polo options.
     *
     * @param  array $fields
     * @param  array $settings
     * @param  string $sql
     * @param  array $filters
     * @access public
     * @return array
     */
    public function genWaterpolo(array $fields, array $settings, string $sql, array $filters): array
    {
        $this->loadModel('chart');
        $operate = "{$settings['calc']}({$settings['goal']})";
        $sql = "select $operate as count from ($sql) tt ";

        $moleculeSQL    = $sql;
        $denominatorSQL = $sql;

        $moleculeWheres    = array();
        $denominatorWheres = array();
        foreach($settings['conditions'] as $condition)
        {
            $where = "{$condition['field']} {$this->config->chart->conditionList[$condition['condition']]} '{$condition['value']}'";
            $moleculeWheres[]    = $where;
        }

        if(!empty($filters))
        {
            $wheres = array();
            foreach($filters as $field => $filter)
            {
                $this->checkFilter((string)$field, isset($filter['operator']) ? (string)$filter['operator'] : '', isset($filter['value']) ? (string)$filter['value'] : '');
                $wheres[] = "$field {$filter['operator']} {$filter['value']}";
            }
            $moleculeWheres    = array_merge($moleculeWheres, $wheres);
            $denominatorWheres = $wheres;
        }

        if($moleculeWheres)    $moleculeSQL    .= 'where ' . implode(' and ', $moleculeWheres);
        if($denominatorWheres) $denominatorSQL .= 'where ' . implode(' and ', $denominatorWheres);

        $molecule    = $this->queryWithDriver('mysql', $moleculeSQL, false);
        $denominator = $this->queryWithDriver('mysql', $denominatorSQL, false);

        $percent = $denominator->count ? round((float)$molecule->count / (float)$denominator->count, 4) : 0;

        $series  = array(array('type' => 'liquidFill', 'data' => array($percent), 'color' => array('#2e7fff'), 'outline' => array('show' => false), 'label' => array('fontSize' => 26)));
        $tooltip = array('show' => true);
        $options = array('series' => $series, 'tooltip' => $tooltip);

        return $options;
    }

    /**
     * Get multi data.
     *
     * @param  int    $settings
     * @param  int    $defaultSql
     * @param  int    $filters
     * @access public
     * @return void
     */
    public function getMultiData($settings, $defaultSql, $filters, $driver, $sort = false)
    {
        $this->loadModel('chart');

        $group   = isset($settings['xaxis'][0]['field']) ? $settings['xaxis'][0]['field'] : '';
        $date    = isset($settings['xaxis'][0]['group']) ? zget($this->config->chart->dateConvert, $settings['xaxis'][0]['group']) : '';
        $metrics = array();
        $aggs    = array();
        foreach($settings['yaxis'] as $yaxis)
        {
            $metrics[] = $yaxis['field'];
            $aggs[]    = $yaxis['valOrAgg'];
        }
        $yCount  = count($metrics);

        $xLabels = array();
        $yStats  = array();

        for($i = 0; $i < $yCount; $i ++)
        {
            $metric   = $metrics[$i];
            $agg      = $aggs[$i];

            $groupSql   = $groupBySql = "tt.`$group`";
            if(!empty($date))
            {
                $groupSql   = $date == 'MONTH' ? "YEAR(tt.`$group`) as ttyear, $date(tt.`$group`) as ttgroup" : "$date(tt.`$group`) as $group";
                $groupBySql = $date == 'MONTH' ? "YEAR(tt.`$group`), $date(tt.`$group`)" : "$date(tt.`$group`)";
            }

            if($agg == 'distinct')
            {
                $aggSQL = "count($agg tt.`$metric`) as `$metric`";
            }
            else
            {
                $aggSQL = "$agg(tt.`$metric`) as `$metric`";
            }

            $sql = "select $groupSql,$aggSQL from ($defaultSql) tt";
            if(!empty($filters))
            {
                $wheres = array();
                foreach($filters as $field => $filter)
                {
                    $this->checkFilter((string)$field, isset($filter['operator']) ? (string)$filter['operator'] : '', isset($filter['value']) ? (string)$filter['value'] : '');
                    $wheres[] = "`$field` {$filter['operator']} {$filter['value']}";
                }

                $whereStr = implode(' and ', $wheres);
                $sql .= " where $whereStr";
            }
            $sql .= " group by $groupBySql";
            $rows = $this->queryWithDriver($driver, $sql);
            $stat = $this->chart->processRows($rows, $date, $group, $metric);

            $maxCount = 50;
            if($sort) arsort($stat);
            $yStats[] = $stat;

            $xLabels = array_merge($xLabels, array_keys($stat));
            $xLabels = array_unique($xLabels);
        }

        return array($group, $metrics, $aggs, $xLabels, $yStats);
    }

    /**
     * Get all tables with their fields.
     *
     * @access public
     * @return array
     */
    public function getTableFields()
    {
        $this->loadModel('dev');
        $tables = $this->dev->getTables();

        $tableFields = array();
        foreach($tables as $groupTables)
        {
            foreach($groupTables as $table)
            {
                $tableObj = substr($table, strpos($table, '_') + 1);
                if(!isset($this->lang->dev->tableList[$tableObj])) continue;

                $tableFields[$table] = $this->dev->getFields($table);
            }
        }

        return $tableFields;
    }

    /**
     * Get menu of all tables with their fields.
     *
     * @access public
     * @return array
     */
    public function getTableFieldsMenu()
    {
        $tableFields = $this->getTableFields();

        $menu = array();
        foreach($tableFields as $table => $fields)
        {
            $tableItem = array();
            $tableItem['key']   = $table;
            $tableItem['text']  = $table . '(table)';
            $tableItem['items'] = array();

            foreach($fields as $field => $fieldInfo)
            {
                $fieldItem = array();
                $fieldItem['key']  = $field;
                $fieldItem['text'] = $field . '(' . $fieldInfo['type'] . ')';

                $tableItem['items'][] = $fieldItem;

            }

            $menu[] = $tableItem;
        }

        return $menu;
    }

    /*
     * 准备内置的图表sql语句。
     * Prepare builtin chart sql.
     *
     * @access public
     * @return array
     */
    public function prepareBuiltinChartSQL($operate = 'insert')
    {
        $charts = $this->config->bi->builtin->charts;

        $chartSQLs = array();
        foreach($charts as $chart)
        {
            $currentOperate = $operate;
            $chart = (object)$chart;
            $chart->mode = 'text';
            if(isset($chart->settings)) $chart->settings = $this->jsonEncode($chart->settings);
            if(isset($chart->filters))  $chart->filters  = $this->jsonEncode($chart->filters);
            if(isset($chart->fields))   $chart->fields   = $this->jsonEncode($chart->fields);
            if(isset($chart->langs))    $chart->langs    = $this->jsonEncode($chart->langs);
            if(!isset($chart->driver))  $chart->driver   = $this->config->bi->defaultDriver;
            /* DuckDB SQL is generated only when the analysis engine is switched to DuckDB. */
            unset($chart->duckdbSql);

            $exists = $this->dao->select('id')->from(TABLE_CHART)->where('id')->eq($chart->id)->fetch();
            if(!$exists) $currentOperate = 'insert';

            $stmt = null;
            if($currentOperate == 'insert')
            {
                $chart->createdBy   = 'system';
                $chart->createdDate = helper::now();
                $chart->group       = $this->getCorrectGroup($chart->group, $chart->type == 'table' ? 'pivot' : 'chart');

                $stmt = $this->dao->insert(TABLE_CHART)->data($chart);
            }
            if($currentOperate == 'update')
            {
                $id = $chart->id;
                unset($chart->group);
                unset($chart->id);
                $stmt = $this->dao->update(TABLE_CHART)->data($chart)->where('id')->eq($id);
            }

            if(isset($stmt)) $chartSQLs[] = $stmt->get();
        }

        return $chartSQLs;
    }

    /**
     * 准备内置的透视表sql语句。
     * Prepare builtin pivot sql.
     *
     * @param  string  $operate
     * @access public
     * @return array
     */
    public function prepareBuiltinPivotSQL($operate = 'insert')
    {
        $pivots    = $this->config->bi->builtin->pivots;
        $isInstall = $operate == 'insert';

        $pivotSQLs = array();
        foreach($pivots as $pivot)
        {
            $pivot       = (object)$pivot;
            $createdDate = $pivot->createdDate;

            $pivotExists     = $this->dao->select('id,name')->from(TABLE_PIVOT)->where('id')->eq($pivot->id)->fetch();
            $pivotSpecExists = $this->dao->select('pivot,version')->from(TABLE_PIVOTSPEC)->where('pivot')->eq($pivot->id)->andWhere('version')->eq($pivot->version)->fetch();
            list($pivot, $pivotSpec, $drills) = $this->preparePivotObject($pivot);

            if(!$pivotExists && $pivot->version == '1')
            {
                $pivot->createdBy   = 'system';
                $pivot->group       = $this->getCorrectGroup($pivot->group, 'pivot');
                /* 如果透视表不存在，就要通过安装或者升级来决定创建日期。*/
                /* 如果是安装模式，那么需要采用真实的创建时间，确保用户不会看到“新”标签。*/
                /* 如果是升级模式，那么需要采用当前时间，确保用户可以看到“新”标签。*/
                $pivot->createdDate = $isInstall ? $createdDate : helper::now();
                $pivotStmt = $this->dao->insert(TABLE_PIVOT)->data($pivot);
                $pivotSQLs[] = $pivotStmt->get();
            }

            if(!$pivotSpecExists)
            {
                /* 如果透视表版本不存在，就要通过安装或者升级来决定创建日期。*/
                /* 如果是安装模式，那么需要采用真实的创建时间，确保用户不会看到“新”标签。*/
                /* 如果是升级模式，那么需要采用当前时间，确保用户可以看到“新”标签。*/
                $pivotSpec->createdDate = $isInstall ? $createdDate : helper::now();
                $pivotSpecStmt = $this->dao->insert(TABLE_PIVOTSPEC)->data($pivotSpec);
                $pivotSQLs[] = $pivotSpecStmt->get();

                $pivotSQLs = array_merge($pivotSQLs, $this->prepareBuilitinPivotDrillSQL($pivot->id, $drills, $pivot->version));
            }
        }

        return $pivotSQLs;
    }

    /**
     * 准备透视表对象。
     * Prepare pivot object.
     *
     * @param  object  $pivot
     * @access public
     * @return array
     */
    public function preparePivotObject($pivot)
    {
            $pivot = (object)$pivot;

            $pivotSpec = new stdclass();
            $pivotSpec->version     = $pivot->version;
            $pivotSpec->pivot       = $pivot->id;
            $pivotSpec->mode        = 'text';
            $pivotSpec->sql         = $pivot->sql;
            $pivotSpec->name        = $this->jsonEncode($pivot->name);

            if(isset($pivot->desc))     $pivotSpec->desc     = $this->jsonEncode($pivot->desc);
            if(isset($pivot->settings)) $pivotSpec->settings = $this->jsonEncode($pivot->settings);
            if(isset($pivot->filters))  $pivotSpec->filters  = $this->jsonEncode($pivot->filters);
            if(isset($pivot->fields))   $pivotSpec->fields   = $this->jsonEncode($pivot->fields);
            if(isset($pivot->langs))    $pivotSpec->langs    = $this->jsonEncode($pivot->langs);
            if(isset($pivot->vars))     $pivotSpec->vars     = $this->jsonEncode($pivot->vars);
            if(!isset($pivot->driver))  $pivotSpec->driver   = $this->config->bi->defaultDriver;

            if(!isset($pivot->settings)) $pivotSpec->settings = null;
            if(!isset($pivot->filters))  $pivotSpec->filters  = null;
            if(!isset($pivot->fields))   $pivotSpec->fields   = null;
            if(!isset($pivot->langs))    $pivotSpec->langs    = null;
            if(!isset($pivot->vars))     $pivotSpec->vars     = null;

            unset($pivot->driver);
            unset($pivot->name);
            unset($pivot->desc);
            unset($pivot->sql);
            unset($pivot->duckdbSql);
            unset($pivot->settings);
            unset($pivot->filters);
            unset($pivot->fields);
            unset($pivot->langs);
            unset($pivot->vars);

            $drills = zget($pivot, 'drills', array());
            unset($pivot->drills);

            return array($pivot, $pivotSpec, $drills);
    }

    /**
     * 为内置 MySQL SQL 预生成 DuckDB SQL。
     *
     * @param  string $sql
     * @param  string $driver
     * @access public
     * @return string|null
     */
    public function prepareDuckDBSQL(string $sql, string $driver = 'mysql', string $key = ''): ?string
    {
        $sql = trim($sql);
        if($sql === '' || $driver === 'duckdb') return $sql === '' ? null : $sql;
        $overrides = $this->config->bi->duckdbSqlOverrides ?? array();
        if($key !== '' && !empty($overrides[$key])) return (string)$overrides[$key];

        $prefix = (string)($this->config->db->prefix ?? 'zt_');
        foreach(olapSyncConfig::excludedTables() as $table)
        {
            $physical = str_starts_with($table, 'zt_') ? $prefix . substr($table, 3) : $table;
            if(preg_match('/(?:`|")?\b' . preg_quote($physical, '/') . '\b(?:`|")?/i', $sql)) return null;
        }

        try
        {
            $tableMap = array();
            foreach(olapConfig::tables() as $table) $tableMap[$prefix . substr($table, 3)] = $table;
            $allowedTables = array_merge(olapConfig::tables(), olapConfig::logicalViews());
            preg_match_all('/\b((?:zt|ztv)_[A-Za-z0-9_]+)\b/i', $sql, $matches);
            foreach(array_unique($matches[1] ?? array()) as $table)
            {
                if(!in_array(strtolower($table), $allowedTables, true)) return null;
            }
            return olapCompiler::compile($sql, 'duckdb', $tableMap)->sql;
        }
        catch(Throwable $e)
        {
            return null;
        }
    }

    /**
     * 按稳定业务键生成内置对象的 DuckDB SQL。
     *
     * @access public
     * @return bool
     */
    public function generateBuiltinDuckDBSQL(): bool
    {
        foreach($this->config->bi->builtin->charts as $chart)
        {
            $chart = (object)$chart;
            if(empty($chart->builtin)) continue;

            $duckdbSql = $this->prepareDuckDBSQL((string)$chart->sql, (string)($chart->driver ?? $this->config->bi->defaultDriver), 'chart:' . $chart->code);
            $code = $this->dao->dbh->quote((string)$chart->code);
            $row  = $this->fetchOlapRow("SELECT id FROM " . TABLE_CHART . " WHERE builtin = 1 AND code = {$code}");
            if(!$row) continue;
            if((int)$row->id !== (int)$chart->id) continue;

            $this->dao->update(TABLE_CHART)->set('duckdbSql')->eq($duckdbSql)->where('id')->eq((int)$row->id)->exec();
        }

        foreach($this->config->bi->builtin->pivots as $pivot)
        {
            $pivot = (object)$pivot;
            $code   = $this->dao->dbh->quote((string)$pivot->code);
            $parent = $this->fetchOlapRow("SELECT id FROM " . TABLE_PIVOT . " WHERE builtin = 1 AND code = {$code}");
            if(!$parent || (int)$parent->id !== (int)$pivot->id) continue;

            $duckdbSql = $this->prepareDuckDBSQL((string)$pivot->sql, (string)($pivot->driver ?? $this->config->bi->defaultDriver), 'pivot:' . $pivot->id . '@' . $pivot->version);
            $this->dao->update(TABLE_PIVOTSPEC)
                ->set('duckdbSql')->eq($duckdbSql)
                ->where('pivot')->eq((int)$pivot->id)
                ->andWhere('version')->eq((string)$pivot->version)
                ->exec();
        }

        foreach($this->config->bi->builtin->dataviews as $dataview)
        {
            $dataview = (object)$dataview;
            $duckdbSql = $this->prepareDuckDBSQL((string)$dataview->sql, (string)($dataview->driver ?? $this->config->bi->defaultDriver), 'dataview:' . $dataview->code);
            $this->dao->update(TABLE_DATAVIEW)
                ->set('duckdbSql')->eq($duckdbSql)
                ->where('code')->eq($dataview->code)
                ->andWhere('view')->eq((string)($dataview->view ?? 'ztv_' . $dataview->code))
                ->exec();
        }

        return !dao::isError();
    }

    /**
     * 获取内置对象的 DuckDB SQL 覆盖率。
     *
     * @access public
     * @return array
     */
    public function getOlapDuckDBCoverage(): array
    {
        $chartRows = $this->fetchOlapCoverageRows("SELECT duckdbSql FROM " . TABLE_CHART . " WHERE builtin = 1");
        $chart = (object)array(
            'total' => count($chartRows),
            'ready' => count(array_filter($chartRows, static fn(object $row): bool => trim((string)($row->duckdbSql ?? '')) !== '')),
        );

        $pivotRows = $this->fetchOlapCoverageRows(
            "SELECT s.duckdbSql FROM " . TABLE_PIVOT . " AS p " .
            "INNER JOIN " . TABLE_PIVOTSPEC . " AS s ON p.id = s.pivot " .
            "WHERE p.builtin = 1"
        );
        $pivot = (object)array(
            'total' => count($pivotRows),
            'ready' => count(array_filter($pivotRows, static fn(object $row): bool => trim((string)($row->duckdbSql ?? '')) !== '')),
        );

        $dataviewCodes = array();
        foreach($this->config->bi->builtin->dataviews as $dataview) $dataviewCodes[] = (string)$dataview['code'];
        $dataview = (object)array('total' => 0, 'ready' => 0);
        if($dataviewCodes)
        {
            $quotedCodes = array_map(fn(string $code): string => $this->dao->dbh->quote($code), $dataviewCodes);
            $dataviewRows = $this->fetchOlapCoverageRows(
                "SELECT duckdbSql FROM " . TABLE_DATAVIEW . " WHERE code IN (" . implode(',', $quotedCodes) . ")"
            );
            $dataview = (object)array(
                'total' => count($dataviewRows),
                'ready' => count(array_filter($dataviewRows, static fn(object $row): bool => trim((string)($row->duckdbSql ?? '')) !== '')),
            );
        }

        return array(
            'chart'    => array('total' => (int)($chart->total ?? 0), 'ready' => (int)($chart->ready ?? 0)),
            'pivot'    => array('total' => (int)($pivot->total ?? 0), 'ready' => (int)($pivot->ready ?? 0)),
            'dataview' => array('total' => (int)($dataview->total ?? 0), 'ready' => (int)($dataview->ready ?? 0)),
        );
    }

    /**
     * 读取管理页需要实时展示的覆盖率数据，绕过 DAO 查询结果缓存。
     *
     * @param  string $sql
     * @access protected
     * @return array
     */
    protected function fetchOlapCoverageRows(string $sql): array
    {
        $statement = $this->dao->query($sql);
        return $statement ? $statement->fetchAll() : array();
    }

    /**
     * 读取一条实时记录，绕过 DAO 查询结果缓存。
     *
     * @param  string $sql
     * @access protected
     * @return object|false
     */
    protected function fetchOlapRow(string $sql)
    {
        $statement = $this->dao->query($sql);
        return $statement ? $statement->fetch() : false;
    }

    /**
     * 准备内置透视表的下钻sql。
     * Prepare built-in pivot drill sql.
     *
     * @param  int    $pivotID
     * @param  array  $drills
     * @access public
     * @return array
     */
    public function prepareBuilitinPivotDrillSQL($pivotID, $drills, $version)
    {
        if(empty($drills)) return array();

        $sqls = array();
        $sqls[] = $this->dao->delete()->from(TABLE_PIVOTDRILL)->where('pivot')->eq($pivotID)->get();
        foreach($drills as $drill)
        {
            $drill = (object)$drill;
            $drill->condition = $this->jsonEncode($drill->condition);
            $drill->pivot     = $pivotID;
            $drill->status    = 'published';
            $drill->type      = 'manual';
            $drill->version   = $version;

            $sqls[] = $this->dao->insert(TABLE_PIVOTDRILL)->data($drill)->get();
        }

        return $sqls;
    }

    /**
     * 准备内置的度量项sql语句。
     * Prepare builtin metric sql.
     *
     * @param  string  $operate
     * @access public
     * @return array
     */
    public function prepareBuiltinMetricSQL($operate = 'insert')
    {
        $metrics = $this->config->bi->builtin->metrics;

        $metricSQLs = array();
        $this->dao->delete()->from(TABLE_METRIC)
            ->where('builtin')->eq('1')
            ->andWhere('code')->notIn(array_column($metrics, 'code'))
            ->andWhere('type')->eq('php')
            ->exec();
        foreach($metrics as $metric)
        {
            $currentOperate = $operate;
            $metric = (object)$metric;
            $metric->stage   = 'released';
            $metric->type    = 'php';
            $metric->builtin = '1';

            $exists = $this->dao->select('code')->from(TABLE_METRIC)->where('code')->eq($metric->code)->fetch();
            if(!$exists) $currentOperate = 'insert';

            $stmt = null;
            if($currentOperate == 'insert')
            {
                $metric->createdBy   = 'system';
                $metric->createdDate = helper::now();
                $stmt = $this->dao->insert(TABLE_METRIC)->data($metric);
            }
            if($currentOperate == 'update')
            {
                $code = $metric->code;
                unset($metric->code);
                $stmt = $this->dao->update(TABLE_METRIC)->data($metric)->where('code')->eq($code);
            }

            if(isset($stmt)) $metricSQLs[] = $stmt->get();
        }

        return $metricSQLs;
    }

    /**
     * 准备内置的大屏sql语句。
     * Prepare builtin screen sql.
     *
     * @param  string  $operate
     * @access public
     * @return array
     */
    public function prepareBuiltinScreenSQL($operate = 'insert')
    {
        $screens = $this->config->bi->builtin->screens;

        $screenSQLs = array();
        foreach($screens as $screenID)
        {
            $currentOperate = $operate;
            $screenJson = file_get_contents(__DIR__ . DS . 'json' . DS . "screen{$screenID}.json");
            $screen = json_decode($screenJson);
            if(isset($screen->scheme)) $screen->scheme = json_encode($screen->scheme, JSON_UNESCAPED_UNICODE);

            $exists = $this->dao->select('id')->from(TABLE_SCREEN)->where('id')->eq($screenID)->fetch();

            if(!$exists) $currentOperate = 'insert';

            $screen->status = 'published';

            $stmt = null;
            if($currentOperate == 'insert')
            {
                $screen->createdBy   = 'system';
                $screen->createdDate = helper::now();
                $stmt = $this->dao->insert(TABLE_SCREEN)->data($screen);
            }
            if($currentOperate == 'update')
            {
                $id = $screen->id;
                unset($screen->id);
                $stmt = $this->dao->update(TABLE_SCREEN)->data($screen)->where('id')->eq($id);
            }

            if(isset($stmt)) $screenSQLs[] = $stmt->get();
        }

        return $screenSQLs;
    }

    /*
     * 获取DuckDB的可执行文件路径。
     * Get DcukDB path.
     *
     * @access public
     * @return object|false
     */
    public function getDuckDBPath()
    {
        $duckdbBin  = $this->getDuckdbBinConfig();
        $sourcePath = $this->app->getTmpRoot() . 'duckdb' . DS;

        $checkSourceCode = $this->checkDuckDBFile($sourcePath, $duckdbBin);

        if($checkSourceCode !== false) return $checkSourceCode;

        return $this->checkDuckDBFile($duckdbBin['path'], $duckdbBin);
    }

    /**
     * 检查duckDB引擎文件是否存在。
     * Check duckDB bin file exists or not.
     *
     * @param  string $path
     * @param  array  $bin
     * @access public
     * @return false|object
     */
    public function checkDuckDBFile($path, $bin)
    {
        $file      = $path . $bin['file'];
        $extension = $path . $bin['extension'];

        if(!file_exists($file) && !file_exists($extension) && !is_executable($file)) return false;

        return (object)array('bin' => $file, 'extension' => $extension);
    }

    /**
     * 获取ducbDB的bin目录配置。
     * Get duckdb bin config.
     *
     * @param string  $driver
     * @access public
     * @return array
     */
    public function getDuckdbBinConfig()
    {
        $os        = PHP_OS == 'WINNT' ? 'win' : 'linux';
        $duckdbBin = $this->config->bi->duckdbBin[$os];
        $driver    = $this->config->db->driver;

        /* 如果不是mysql数据库，那么统一使用达梦的扩展配置。*/
        /* If it is not a mysql database, then use the same extension configuration of Dameng. */
        if($driver == 'oceanbase') $driver = 'mysql';
        if($driver !== 'mysql')    $driver = 'dm';

        $duckdbBin['extension'] = $this->config->bi->duckdbExt[$os][$driver];

        $duckdbBin['extension_dm']       = $this->config->bi->duckdbExt[$os]['dm'];
        $duckdbBin['extension_mysql']    = $this->config->bi->duckdbExt[$os]['mysql'];
        $duckdbBin['extensionUrl_dm']    = $this->config->bi->duckdbExtUrl[$os]['dm'];
        $duckdbBin['extensionUrl_mysql'] = $this->config->bi->duckdbExtUrl[$os]['mysql'];

        if($os == 'win') $duckdbBin['path'] = dirname(dirname($this->app->getBasePath())) . $duckdbBin['path'];

        return $duckdbBin;
    }

    /**
     * 获取DuckDB临时目录。
     * Get DuckDB temp directory.
     *
     * @access public
     * @return string|false
     */
    public function getDuckDBTmpDir($static = false)
    {
        $duckdbTmpPath = $this->app->getTmpRoot() . 'duckdb' . DS . 'bi' . DS;
        if($static) return $duckdbTmpPath;
        if(!is_dir($duckdbTmpPath) && !mkdir($duckdbTmpPath, 0755, true)) return false;

        return $duckdbTmpPath;
    }

    /**
     * Get sql by month.
     *
     * @param  string $month
     * @access public
     * @return array
     */
    public function getSqlByMonth($year = 'Y', $month = 'm')
    {
        $sqls   = array();
        $prefix = $this->config->db->prefix;
        $year   = date($year);
        $month  = date($month);

        $begin  = date("{$year}-{$month}-01 00:00:00");
        $end    = date("{$year}-{$month}-t 23:59:59", strtotime("$year-$month-01"));
        $sqls[$prefix . "action_{$year}_{$month}"] = "select * from zt_action where date >= TIMESTAMP '$begin' and date <= TIMESTAMP '$end'";

        return $sqls;
    }

    /**
     * Get action sync sql.
     *
     * @param  string $range
     * @access public
     * @return array
     */
    public function getActionSyncSql($range = 'current')
    {
        if($range == 'current') return $this->getSqlByMonth();

        $actionDate = $this->biTao->fetchActionDate();
        $begin      = new DateTime($actionDate->minDate);
        $end        = new DateTime($actionDate->maxDate);

        $sqls = array();
        while($begin <= $end)
        {
            $year  = $begin->format('Y');
            $month = $begin->format('m');
            $sqls  += $this->getSqlByMonth($year, $month);
            $begin->modify('+1 month');
        }

        return $sqls;
    }

    /**
     * Init parquet.
     *
     * @access public
     * @return void
     */
    public function initParquet()
    {
        $duckdb = $this->getDuckDBPath();
        if(!$duckdb) return $this->lang->bi->binNotExists;

        $duckdbTmpPath = $this->getDuckDBTmpDir();
        if(!$duckdbTmpPath) return sprintf($this->lang->bi->tmpPermissionDenied, $this->getDuckDBTmpDir(true), $this->getDuckDBTmpDir(true));

        $tables = $this->biTao->fetchAllTables();
        $copySQLs = array();
        foreach($tables as $table) $copySQLs[] = "copy (select * from {$table}) to '{$duckdbTmpPath}{$table}.parquet'";

        $date = date("Y-m-01 00:00:00");
        $prefix = $this->config->db->prefix;

        $copySQLs[] = "copy (select * from {$prefix}action where date < TIMESTAMP '$date') to '{$duckdbTmpPath}{$prefix}action_" . date('Y_m', strtotime('-1 month')) . ".parquet'";

        $copySQL = implode(';', $copySQLs);
        if(empty($copySQL)) return true;

        $command = $this->prepareSyncCommand($duckdb->bin, $duckdb->extension, $copySQL);
        $output  = shell_exec($command);
        $this->saveLogs("Sync command: $command");
        return $output;
    }

    /**
     * 准备同步数据库所需的复制SQL。
     * Prepare copy SQL for sync.
     *
     * @param  string $duckdbTmpPath
     * @access public
     * @return string
     */
    public function prepareCopySQL($duckdbTmpPath)
    {
        $tables = $this->biTao->fetchTableQueue();

        if(empty($tables)) return '';

        $copySQLs  = array();
        foreach($tables as $table) $copySQLs[] = "copy (select * from {$table}) to '{$duckdbTmpPath}{$table}.parquet'";

        $actions = $this->getActionSyncSql();
        foreach($actions as $table => $sql) $copySQLs[] = "copy ({$sql}) to '{$duckdbTmpPath}{$table}.parquet'";

        $this->biTao->updateSyncTime($tables);

        return implode(';', $copySQLs);
    }

    /**
     * 准备同步命令。
     * Prepare sync command.
     *
     * @param  string    $binPath
     * @param  string    $extensionPath
     * @param  string    $copySQL
     * @access public
     * @return string
     */
    public function prepareSyncCommand($binPath, $extensionPath, $copySQL)
    {
        $dbConfig   = $this->config->db;
        $driver     = $dbConfig->driver;
        $sqlContent = $this->config->bi->duckSQLTemp[$driver];
        $variables  = array(
            '{EXTENSIONPATH}' => $extensionPath,
            '{DRIVER}'        => $driver,
            '{DATABASE}'      => $dbConfig->name,
            '{USER}'          => $dbConfig->user,
            '{PASSWORD}'      => $dbConfig->password,
            '{HOST}'          => $dbConfig->host,
            '{PORT}'          => $dbConfig->port,
            '{COPYSQL}'       => $copySQL
        );

        foreach($variables as $key => $value)
        {
            $sqlContent = str_replace($key, $value, $sqlContent);
        }

        if($driver == 'mysql') return "$binPath :memory: \"$sqlContent\" 2>&1";
        return "$sqlContent 2>&1";
    }

    /**
     * Generate parquet file.
     *
     * @access public
     * @return string|true
     */
    public function generateParquetFile()
    {
        $duckdb = $this->getDuckDBPath();
        if(!$duckdb) return $this->lang->bi->binNotExists;

        $duckdbTmpPath = $this->getDuckDBTmpDir();
        if(!$duckdbTmpPath) return sprintf($this->lang->bi->tmpPermissionDenied, $this->getDuckDBTmpDir(true), $this->getDuckDBTmpDir(true));

        $copySQL = $this->prepareCopySQL($duckdbTmpPath);
        if(empty($copySQL)) return true;

        $command = $this->prepareSyncCommand($duckdb->bin, $duckdb->extension, $copySQL);
        $output  = shell_exec($command);
        $this->saveLogs("Sync command: $command");
        if(!empty($output)) return $output;

        return true;
    }

    /**
     * 获取日志文件路径。
     * Get log file.
     *
     * @access public
     * @return string
     */
    public function getLogFile(): string
    {
        return logFileBackend::path('bi_sync', $this->app->service('log')->nodeID());
    }

    /**
     * 存储日志。
     * Save logs.
     *
     * @param  string $log
     * @access public
     * @return void
     */
    public function saveLogs(string $log): void
    {
        $this->app->service('log')->send(trim($log), array('topic' => 'bi_sync', 'level' => 'info'));
    }

    /**
     * 在sql中将变量解析为空字符串。
     * Parse variables to null string in sql.
     *
     * @param  string $sql
     * @param  array  $filters
     * @access public
     * @return string
     */
    public function parseSqlVars(string $sql, array $filters): string
    {
        $vars = array();
        if($filters)
        {
            foreach($filters as $filter)
            {
                if(!isset($filter['default']) || !isset($filter['from']) || $filter['from'] !== 'query') continue;

                $field = isset($filter['field']) ? (string)$filter['field'] : '';
                if($field === '') continue;

                $literal = $this->quoteFilterValue($filter['default']);

                if(strpos($sql, $field . 'Condition') !== false)
                {
                    $relatedField = isset($filter['relatedField']) ? (string)$filter['relatedField'] : '';
                    if(!self::isSafeFilterField($field) || !self::isSafeFilterField($relatedField)) $this->denyIllegalFilter('field');

                    $vars['$' . $field . 'Condition'] = "{$relatedField}={$literal}";
                }
                elseif(strpos($sql, '$' . $field) !== false)
                {
                    /* 变量不在SQL中时不做替换，保持原有的空操作行为。If the variable is not in the sql, keep the old no-op behavior. */
                    if(!self::isSafeFilterField($field)) $this->denyIllegalFilter('field');

                    $vars['$' . $field] = $literal;
                }
            }
        }

        $sql = $this->replaceSqlVars($sql, $vars);

        $matchRule = "[\$]+[a-zA-Z0-9]+_[0-9]";
        if(strpos($sql, 'Condition') !== false && strpos($sql, 'Variale_') !== false) $matchRule .= "+Condition";

        if(preg_match_all("/{$matchRule}/", $sql, $out))
        {
            foreach($out[0] as $match) $sql = str_replace($match, "''", $sql);
        }

        return $sql;
    }

    /**
     * Process filter variables in sql.
     *
     * @param  string $sql
     * @param  array  $filters
     * @access public
     * @return string
     */
    public function processVars($sql, $filters = array(), $emptyValue = false)
    {
        foreach($filters as $index => $filter)
        {
            if(empty($filter['default'])) continue;
            if(!isset($filter['from']) || $filter['from'] != 'query') continue;

            if($filter['type'] == 'date' || $filter['type'] == 'datetime') $filters[$index]['default'] = $this->loadModel('pivot')->processDateVar($filter['default']);
            if($filter['type'] == 'datetime') $filters[$index]['default'] .= ':00.000000000';
            if($filter['type'] == 'multipleselect' && is_array($filter['default'])) $filters[$index]['default'] = implode("','", $filter['default']);

            if($emptyValue) $filters[$index]['default'] = $filter['type'] == 'date' || $filter['type'] == 'datetime' ? '1970-01-01' : '';
        }
        $sql = $this->parseSqlVars($sql, $filters);
        $sql = trim($sql, ';');

        return $sql;
    }

    /**
     * Build statement object from sql.
     *
     * @param  string    $sql
     * @access public
     * @return object
     */
    public function sql2Statement($sql, $mode = 'text')
    {
        $this->app->loadClass('sqlparser', true);
        $parser = new sqlparser($sql);

        if(!isset($this->lang->dataview)) $this->app->loadLang('dataview');

        if($parser->statementsCount == 0)
        {
            if($mode == 'builder') return $this->lang->dataview->emptyBuilder;
            return $this->lang->dataview->empty;
        }
        if($parser->statementsCount > 1)  return $this->lang->dataview->onlyOne;

        if(!$parser->isSelect) return $this->lang->dataview->allowSelect;

        return $parser->statement;
    }

    /**
     * Parse sql.
     *
     * @param  string    $sql
     * @access public
     * @return array
     */
    public function parseSql(string $sql): array
    {
        $this->app->loadClass('sqlparser', true);
        $parser = new sqlparser($sql);
        $parser->setDAO($this->dao);
        $parser->parseStatement();

        return $parser->matchColumnsWithTable();
    }

    /**
     * Get expression.
     *
     * @param  mixed  $table
     * @param  mixed  $column
     * @param  mixed  $alias
     * @param  mixed  $function
     * @access public
     * @return object
     */
    public function getExpression(mixed $table = null, mixed $column = null, mixed $alias = null, mixed $function = null): object
    {
        $this->app->loadClass('sqlparser', true);
        $parser = new sqlparser(null);

        return $parser->getExpression($table, $column, $alias, $function);
    }

    /**
     * Get condition.
     *
     * @param  mixed  $tableA
     * @param  mixed  $columnA
     * @param  string $operator
     * @param  mixed  $tableB
     * @param  mixed  $columnB
     * @param  int    $group
     * @access public
     * @return object
     */
    public function getCondition(mixed $tableA = null, mixed $columnA = null, string $operator = '', mixed $tableB = null, mixed $columnB = null, int $group = 1, bool $quote = true): object
    {
        $this->app->loadClass('sqlparser', true);
        $parser = new sqlparser(null);

        return $parser->getCondition($tableA, $columnA, $operator, $tableB, $columnB, $group, $quote);
    }

    /**
     * buildSQL
     *
     * @param  array $selects
     * @param  array $from
     * @param  array $joins
     * @param  array $functions
     * @param  array $wheres
     * @param  array $querys
     * @param  array $groups
     * @access public
     * @return object
     */
    public function buildSQL(array $selects, array $from, array $joins = array(), array $functions = array(), array $wheres = array(), array $querys = array(), array $groups = array()): object
    {
        $this->app->loadClass('sqlparser', true);
        $parser = new sqlparser(null);

        $parser->createStatement();

        foreach($selects as $select) $parser->addSelect($parser->getExpression($select));

        if(!empty($functions)) foreach($functions as $function) $parser->addSelect($parser->getExpression($function));

        $parser->setFrom($parser->getExpression($from));

        foreach($joins as $join)
        {
            list($table, $alias, $ons) = $join;
            $onExprs      = $parser->getConditionsFromArray($ons);
            $leftJoinExpr = $parser->getLeftJoin($table, $alias, $onExprs);
            $parser->addJoin($leftJoinExpr);
        }

        if(!empty($wheres)) $parser->addWhere($parser->combineConditions($parser->getConditionsFromArray($wheres)));
        if(!empty($querys)) $parser->addWhere($parser->combineConditions($parser->getConditionsFromArray($querys)));
        if(!empty($groups)) foreach($groups as $group) $parser->addGroup($parser->getGroup($parser->getExpression($group)));

        return $parser->statement;
    }

    /**
     * Validate sql.
     *
     * @param  string    $sql
     * @access public
     * @return string|true
     */
    public function validateSql($sql, $driver = 'mysql')
    {
        $this->loadModel('dataview');

        if(empty($sql)) return $this->lang->dataview->empty;

        $driver = $this->resolveQueryDriver($driver, $sql);
        if($driver !== 'duckdb')
        {
            $result = $this->explainSQL($sql, $driver);
            if($result['result'] === 'fail') return $result['message'];
        }

        $sqlColumns = $this->getColumns($sql, $driver);
        if($sqlColumns === false) return 'Sql error.';
        list($isUnique, $repeatColumn) = $this->dataview->checkUniColumn($sql, $driver, true, $sqlColumns);

        if(!$isUnique) return sprintf($this->lang->dataview->duplicateField, implode(',', $repeatColumn));

        return true;
    }

    /**
     * Prepare pager from sql.
     *
     * @param  object    $statement
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return string
     */
    public function prepareSqlPager($statement, $recPerPage, $pageID, $driver)
    {
        if(!$statement->limit)
        {
            $statement->limit = new stdclass();
        }
        $statement->limit->offset   = $recPerPage * ($pageID - 1);
        $statement->limit->rowCount = $recPerPage;

        if($driver == 'mysql' && $this->config->db->driver == 'mysql')
        {
            $statement->options->options[] = 'SQL_CALC_FOUND_ROWS';
        }

        $limitSql = $statement->build();

        return $limitSql;
    }

    /**
     * Prepare columns setting from sql.
     *
     * @param  string    $sql
     * @param  object    $statement
     * @access public
     * @return array
     */
    public function prepareColumns($sql, $statement, $driver)
    {
        list($columnTypes, $columnFields) = $this->getSqlTypeAndFields($sql, $driver);
        $rebuildParams  = $this->getParams4Rebuild($sql, $statement, $columnFields);
        $fieldPairs     = $rebuildParams[2];
        $relatedObjects = $rebuildParams[3];

        $columns     = array();
        $clientLang  = $this->app->getClientLang();
        foreach($fieldPairs as $field => $langName)
        {
            $columns[$field] = array('name' => $field, 'field' => $field, 'type' => $columnTypes->$field, 'object' => $relatedObjects[$field], $clientLang => $langName);
        }

        $objectFields = $this->loadModel('dataview')->getObjectFields();
        $columns = $this->rebuildFieldSettings($fieldPairs, $columnTypes, $relatedObjects, $columns, $objectFields);

        return array($columns, $relatedObjects);
    }

    /**
     * Get sql columnTypes and columnFields.
     *
     * @param  string $sql
     * @param  string $driver
     * @access public
     * @return array
     */
    public function getSqlTypeAndFields($sql, $driver)
    {
        $driver = $this->resolveQueryDriver($driver, $sql);
        $sqlColumns   = $this->getColumns($sql, $driver);
        $columnTypes  = $this->getColumnsType($sql, $driver, $sqlColumns);
        $columnFields = array();
        foreach($columnTypes as $column => $type) $columnFields[$column] = $column;

        return array($columnTypes, $columnFields);
    }

    /**
     * Get params for rebuild fieldSetting.
     *
     * @param  string $sql
     * @param  object $statement
     * @param  array  $columnFields
     * @access public
     * @return array
     */
    public function getParams4Rebuild($sql, $statement, $columnFields)
    {
        $tableAndFields = $this->getTableAndFields($sql);
        $tables   = $tableAndFields['tables'];
        $fields   = $tableAndFields['fields'];

        $moduleNames = array();
        $aliasNames  = array();
        $this->loadModel('dataview');
        if($tables)
        {
            $moduleNames = $this->dataview->getModuleNames($tables);
            $aliasNames  = $this->dataview->getAliasNames($statement, $moduleNames);
        }
        list($fieldPairs, $relatedObjects) = $this->dataview->mergeFields($columnFields, $fields, !empty($moduleNames) ? $moduleNames : $tables, $aliasNames);

        foreach($fieldPairs as $field => $name)
        {
            // 只保留数字、中文、英文和下划线的字符
            $fieldPairs[$field] = preg_replace('/[^\x{4e00}-\x{9fa5}0-9a-zA-Z_]/u', '', $name);
        }

        return array($moduleNames, $aliasNames, $fieldPairs, $relatedObjects);
    }

    /**
     * Get SQL.
     *
     * @param  string $sql
     * @param  string $driver
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return array
     */
    public function getSQL($sql, $driver = 'mysql', $recPerPage = 10, $pageID = 1)
    {
        $statement = $this->sql2Statement($sql);
        $useParser = is_object($statement) && !in_array($driver, array('pgsql', 'postgres', 'duckdb'), true);
        $limitSql  = $useParser ? $this->prepareSqlPager($statement, $recPerPage, $pageID, $driver) : $this->prepareSqlPagerBySQL($sql, $recPerPage, $pageID, $driver);

        if($driver == 'mysql' && $this->config->db->driver == 'mysql')
        {
            $countSql = "SELECT FOUND_ROWS() AS count";
        }
        else
        {
            $countSql = "SELECT COUNT(1) AS count FROM ($sql) AS t1";
        }

        return array($limitSql, $countSql);
    }

    /**
     * 不依赖 SQL Parser 生成分页 SQL。
     *
     * @param  string $sql
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @param  string $driver
     * @access protected
     * @return string
     */
    protected function prepareSqlPagerBySQL(string $sql, int $recPerPage, int $pageID, string $driver): string
    {
        $offset = $recPerPage * ($pageID - 1);
        $mysql  = $driver == 'mysql' && $this->config->db->driver == 'mysql';
        $select = $mysql ? 'SELECT SQL_CALC_FOUND_ROWS *' : 'SELECT *';
        $limit  = in_array($driver, array('pgsql', 'postgres', 'duckdb'), true) ? "LIMIT $recPerPage OFFSET $offset" : "LIMIT $offset, $recPerPage";

        return "$select FROM ($sql) AS zt_query $limit";
    }

    /**
     * Query sql.
     *
     * @param  string     $sql
     * @param  string     $limitSql
     * @param  string     $driver mysql|duckdb
     * @access public
     * @return array
     */
    public function querySQL($sql, $limitSql, $driver = 'mysql')
    {
        $this->checkExecutableSql($sql);

        $driver = $this->resolveQueryDriver($driver, $sql);
        if($driver === 'duckdb')
        {
            list($maxRows, $offset) = $this->duckdbLimit($limitSql);
            $result = $this->queryDuckDB($sql, $maxRows, $offset);
            if($result === false) return array('result' => 'fail', 'message' => 'Sql error.');
            return array('result' => 'success', 'rows' => $result['rows'], 'rowsCount' => $result['total']);
        }

        $dbh = $this->app->loadDriver($driver);

        try
        {
            $stmt = $dbh->query($limitSql);
            if($stmt === false) return array('result' => 'fail', 'message' => 'Sql error.');

            $rows     = $stmt->fetchAll();
            $countSql = $this->getSQL($sql, $driver)[1];

            $count     = $dbh->query($countSql)->fetch();
            $rowsCount = $count->count;
        }
        catch(Exception $e)
        {
            $message = preg_replace("/\r|\n|\t/", "", $e->getMessage());
            $message = strip_tags($message);
            return array('result' => 'fail', 'message' => $message);
        }

        return array('result' => 'success', 'rows' => $rows, 'rowsCount' => $rowsCount);
    }

    /**
     * Query sql.
     *
     * @param  string    $sql
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return object
     */
    public function query($stateObj, $driver = 'mysql', $useFilter = true)
    {
        $sql = $stateObj->sql;
        $driver = $this->resolveQueryDriver($driver, $sql);
        $this->checkExecutableSql($sql);

        if($useFilter) $sql = $this->processVars($sql, $stateObj->getFilters(), true);

        $stateObj->beforeQuerySql();

        $statement = $this->sql2Statement($sql, $stateObj->mode);
        if(is_string($statement)) return $stateObj->setError($statement);

        $checked = $this->validateSql($sql, $driver);
        if($checked !== true) return $stateObj->setError($checked);

        if($useFilter) $sql = $this->processVars($stateObj->sql, $stateObj->getFilters());

        $recPerPage = $stateObj->pager['recPerPage'];
        $pageID     = $stateObj->pager['pageID'];

        if($driver === 'duckdb')
        {
            $result = $this->queryDuckDB($sql, $recPerPage, $recPerPage * ($pageID - 1));
            if($result === false) return $stateObj->setError('Sql error.');

            $stateObj->queryData = $result['rows'];
            $stateObj->setPager($result['total'], $recPerPage, $pageID);

            list($columns, $relatedObject) = $this->prepareColumns($sql, $statement, $driver);
            $stateObj->setFieldSettings($columns);
            $stateObj->setFieldRelatedObject($relatedObject);
            $stateObj->buildQuerySqlCols();

            list($isUnique, $repeatColumn) = $this->loadModel('dataview')->checkUniColumn($sql, $driver, true);
            if(!$isUnique) $stateObj->setError(sprintf($this->lang->dataview->duplicateField, implode(',', $repeatColumn)));
            return $stateObj;
        }

        $dbh = $this->app->loadDriver($driver);
        list($limitSql, $countSql) = $this->getSQL($sql, $this->config->db->driver, $recPerPage, $pageID);
        if($this->config->db->driver)
        {
            $limitSql = $dbh->formatSQL($limitSql);
            $countSql = $dbh->formatSQL($countSql);
        }

        try
        {
            $stateObj->queryData = $dbh->query($limitSql)->fetchAll();
            $total = $dbh->query($countSql)->fetch();
            $total = isset($total->count) ? $total->count : 0;

            list($columns, $relatedObject) = $this->prepareColumns($limitSql, $statement, $driver);

            $stateObj->setPager($total, $recPerPage, $pageID);
            $stateObj->setFieldSettings($columns);
            $stateObj->setFieldRelatedObject($relatedObject);
            $stateObj->buildQuerySqlCols();
        }
        catch(Exception $e)
        {
            return $stateObj->setError($e);
        }

        if(!$stateObj->isError())
        {
            list($isUnique, $repeatColumn) = $this->loadModel('dataview')->checkUniColumn($sql, $driver, true);
            if(!$isUnique) $stateObj->setError(sprintf($this->lang->dataview->duplicateField, implode(',', $repeatColumn)));
        }

        return $stateObj;
    }

    /**
     * Get table list.
     *
     * @param  bool    $hasDataview
     * @param  bool    $withPrefix
     * @access public
     * @return array
     */
    public function getTableList($hasDataview = true, $withPrefix = true)
    {
        $originTableTreeMenu = $this->loadModel('dataview')->getOriginTreeMenu();
        $dataviewTreeMenu    = $this->loadModel('tree')->getGroupTree(0, 'dataview');

        $originTablePrefix = $withPrefix ? $this->config->db->prefix : '';

        $tableList = array();
        foreach($originTableTreeMenu as $menu)
        {
            if(empty($menu->items)) continue;

            foreach($menu->items as $item)
            {
                if(!is_array($item))
                {
                    $text = $item->key == 'story' ? $this->lang->story->common : $item->text;
                    $tableList[$originTablePrefix . $item->key] = $text;
                    continue;
                }

                foreach($item->items as $subItem) $tableList[$originTablePrefix . $subItem->key] = $subItem->text;
            }
        }

        if(!$hasDataview) return $tableList;

        $dataviewPrefix = $withPrefix ? 'ztv_' : '';
        foreach($dataviewTreeMenu as $menu)
        {
            if(empty($menu->items)) continue;

            foreach($menu->items as $item)
            {
                if(!is_array($item))
                {
                    $tableList[$dataviewPrefix . $item->key] = $item->text;
                    continue;
                }

                foreach($item->items as $subItem) $tableList[$dataviewPrefix . $subItem->key] = $subItem->text;
            }
        }

        return $tableList;
    }

    /**
     * Build table columns from query result.
     *
     * @param  array    $fieldSettings
     * @access public
     * @return array
     */
    public function buildQueryResultTableColumns($fieldSettings)
    {
        $cols = array();
        $clientLang = $this->app->getClientLang();
        foreach($fieldSettings as $field => $settings)
        {
            $settings = (array)$settings;
            $title    = isset($settings[$clientLang]) ? $settings[$clientLang] : $field;
            $type     = $settings['type'];

            $cols[] = array('name' => $field, 'title' => $title, 'sortType' => false);
        }

        return $cols;
    }

    /**
     * Prepare field objects.
     *
     * @access public
     * @return array
     */
    public function prepareFieldObjects()
    {
        $this->loadModel('dataview');
        $options = array();
        foreach($this->lang->dataview->objects as $table => $name)
        {
            $fields = $this->dataview->getTypeOptions($table);
            $options[] = array('text' => $name, 'value' => $table, 'fields' => $fields);
        }

        return $options;
    }

    /**
     * Prepare field setting form data.
     *
     * @param  object    $settings
     * @access public
     * @return array
     */
    public function prepareFieldSettingFormData($settings)
    {
        $formData = array();
        foreach((array)$settings as $key => $setting)
        {
            $setting = (array)$setting;
            $setting['key'] = $key;
            $formData[] = $setting;
        }

        return $formData;
    }

    /**
     * 重建透视表filedSettings字段
     * Rebuild fieldSettings field of pivot.
     *
     * @param  object  $pivot
     * @param  array   $fieldPairs
     * @param  object  $columns
     * @param  array   $relatedObject
     * @param  object  $fieldSettings
     * @param  array   $objectFields
     * @access private
     * @return object
     */
    public function rebuildFieldSettings(array $fieldPairs, object $columns, array $relatedObject, object|array $fieldSettings, array $objectFields): object|array
    {
        $isArray = is_array($fieldSettings);
        if($isArray) $fieldSettings = json_decode(json_encode($fieldSettings));
        $fieldSettingsNew = new stdclass();

        foreach($fieldPairs as $index => $field)
        {
            $defaultType   = $columns->{$index};
            $defaultObject = $relatedObject[$index];

            if(isset($objectFields[$defaultObject][$index])) $defaultType = $objectFields[$defaultObject][$index]['type'] == 'object' ? 'string' : $objectFields[$defaultObject][$index]['type'];

            if(!isset($fieldSettings->{$index}))
            {
                /* 如果字段设置中没有该字段，则使用默认的配置。 */
                /* If the field is not set in the field settings, use the default value. */
                $fieldItem = new stdclass();
                $fieldItem->name   = $field;
                $fieldItem->object = $defaultObject;
                $fieldItem->field  = $index;
                $fieldItem->type   = $defaultType;

                $fieldSettingsNew->{$index} = $fieldItem;
            }
            else
            {
                /* 兼容旧版本的字段设置，当为空或者为布尔值时，使用默认值 */
                /* Compatible with old version of field settings, use default value when empty or boolean. */
                if(!isset($fieldSettings->{$index}->object) || is_bool($fieldSettings->{$index}->object) || strlen($fieldSettings->{$index}->object) == 0) $fieldSettings->{$index}->object = $defaultObject;

                /* 当字段设置中没有字段名时，使用默认的字段名配置。 */
                /* When there is no field name in the field settings, use the default field name configuration. */
                if(!isset($fieldSettings->{$index}->field) || strlen($fieldSettings->{$index}->field) == 0)
                {
                    $fieldSettings->{$index}->field  = $index;
                    $fieldSettings->{$index}->object = $defaultObject;
                    $fieldSettings->{$index}->type   = 'string';
                }

                $object = $fieldSettings->{$index}->object;
                $type   = $fieldSettings->{$index}->type;
                if($object == $defaultObject && $type != $defaultType) $fieldSettings->{$index}->type = $defaultType;

                $fieldSettingsNew->{$index} = $fieldSettings->{$index};
            }
        }

        if($isArray) $fieldSettingsNew = json_decode(json_encode($fieldSettingsNew), true);
        return $fieldSettingsNew;
    }

    /**
     * 把自定义透视表的数据转换为数据表格可以使用的格式。
     * Convert the data of custom pivot to the format that can be used by data table.
     *
     * @param  object $data
     * @param  array  $configs
     * @access public
     * @return array
     */
    public function convertDataForDtable(object $data, array $configs, string $version, string $status): array
    {
        $columns      = array();
        $rows         = array();
        $cellSpan     = array();
        $columnMaxLen = array();

        $headerRow1 = !empty($data->cols[0]) ? $data->cols[0] : array();
        $headerRow2 = !empty($data->cols[1]) ? $data->cols[1] : array();

        /* 定义数据表格的列配置。*/
        /* Define the column configuration of the data table. */
        $index = 0;
        foreach($headerRow1 as $column)
        {
            /* 如果 colspan 属性不为空则且isSlice标记列为true且存在第二行表头表示该列包含切片字段。*/
            /* If the colspan attribute is not empty, it means that the column contains slice fields. */
            if(!empty($column->colspan) && $column->isSlice && !empty($headerRow2))
            {
                /* 找到实际切片的字段。*/
                /* Find the actual sliced field. */
                $colspan = 0;
                while($colspan < $column->colspan)
                {
                    $subColumn = array_shift($headerRow2);

                    $field = 'field' . $index;
                    $columns[$field]['name']     = $field;
                    $columns[$field]['title']    = empty($subColumn->label) ? ' ' : $subColumn->label;
                    $columns[$field]['width']    = 16 * mb_strlen($subColumn->label);
                    $columns[$field]['minWidth'] = 128;
                    $columns[$field]['align']    = 'center';

                    if(isset($subColumn->isDrilling) && $subColumn->isDrilling)
                    {
                        $columns[$field]['link']       = '#';
                        $columns[$field]['drillField'] = $subColumn->drillField;
                        $columns[$field]['condition']  = $subColumn->condition;
                    }

                    $columnMaxLen[$field] = mb_strlen($column->label);

                    /* 把被切片的字段名设置为数据表格的列配置的 headerGroup 属性。*/
                    /* Set the sliced field name as the headerGroup attribute of the column configuration of the data table. */
                    $columns[$field]['headerGroup'] = $column->label;

                    /* 数据表格不支持表头第二行合并单元格，如果有这种情况把被合并的所有列视为一列，记录 colspan 属性并跳过其它列。*/
                    /* The data table does not support merging cells in the second row of the header. If this is the case, all the merged columns are regarded as one column, the colspan attribute is recorded and other columns are skipped. */
                    if(!empty($subColumn->colspan) && $subColumn->colspan > 1) $columns[$field]['colspan'] = $subColumn->colspan;

                    $colspan += $subColumn->colspan ?: 1;
                    $index++;
                }

                continue;
            }

            $field = 'field' . $index;
            $columns[$field]['name']     = $field;
            $columns[$field]['title']    = empty($column->label) ? ' ' : $column->label;
            $columns[$field]['width']    = 16 * mb_strlen($column->label);
            $columns[$field]['minWidth'] = 128;
            $columns[$field]['align']    = 'center';

            if(isset($column->isDrilling) && $column->isDrilling)
            {
                $columns[$field]['link'] = '#';
                $columns[$field]['drillField'] = $column->drillField;
                $columns[$field]['condition']  = $column->condition;
            }

            $columnMaxLen[$field] = mb_strlen($column->label);

            if(isset($column->colspan) && $column->colspan > 1) $columns[$field]['colspan'] = $column->colspan;

            // if(isset($data->groups[$index])) $columns[$field]['fixed'] = 'left';

            $index++;
        }

        $drills = !empty($data->drills) ? array_values($data->drills) : array();
        foreach($data->array as $rowKey => $rowData)
        {
            $index           = 0;
            $columnKeys      = array_keys($rowData);
            $rowData         = array_values($rowData);
            $drillConditions = array();
            $isDrill         = array();

            $totalLang    = $this->lang->pivot->total;
            $totalColspan = 0;

            foreach($rowData as $value) if($value === $totalLang) $totalColspan++;

            for($i = 0; $i < count($rowData); $i++)
            {
                $field     = 'field' . $index;
                $value     = $rowData[$i];
                $columnKey = $columnKeys[$i];

                if(!empty($columns[$field]['colspan']))
                {
                    $colspan = $columns[$field]['colspan'];
                    $value   = array_slice($rowData, $i, $colspan);

                    $i += $colspan - 1;
                }

                /* 定义数据表格的行数据。*/
                /* Defind row data of the data table. */
                $rows[$rowKey][$field]   = $value;
                $drillFields             = $this->getDrillFields($rowKey, $columnKey, $drills);
                $drillConditions[$field] = $this->processDrills($field, $drillFields, $columns);
                $isDrill[$field]         = isset($columns[$field]['link']) && $totalColspan === 0;

                if(is_string($value)) $columnMaxLen[$field] = max(zget($columnMaxLen, $field, 0), mb_strlen($value));

                /* 定义数据表格合并单元格的配置。*/
                /* Define configuration to merge cell of the data table. */
                if(isset($configs[$rowKey][$index]) && $configs[$rowKey][$index] > 1)
                {
                    $rows[$rowKey][$field . '_rowspan'] = $configs[$rowKey][$index];
                    $cellSpan[$field]['rowspan'] = $field . '_rowspan';
                }

                if($value === $totalLang)
                {
                    $rows[$rowKey][$field . '_colspan'] = $totalColspan;
                    $cellSpan[$field]['colspan'] = $field . '_colspan';
                }

                $index++;
            }

            $rows[$rowKey]['conditions'] = $drillConditions;
            $rows[$rowKey]['isDrill']    = $isDrill;
            $rows[$rowKey]['isTotal']    = $totalColspan > 0;
            $rows[$rowKey]['ROW_ID']     = $rowKey;
            $rows[$rowKey]['version']    = $version;
            $rows[$rowKey]['status']     = $status;
        }

        foreach($columns as $field => $column) $columns[$field]['width'] = 16 * $columnMaxLen[$field];

        return array($columns, $rows, $cellSpan);
    }

    /**
     * Get drill fields.
     *
     * @param  int     $rowIndex
     * @param  string  $columnKey
     * @param  array   $drills
     * @access public
     * @return array
     */
    public function getDrillFields(int $rowIndex, string $columnKey, array $drills): array
    {
        if(empty($drills) || !isset($drills[$rowIndex]) || !isset($drills[$rowIndex]['drillFields'][$columnKey])) return array();

        list($drillFields) = array_values($drills[$rowIndex]);
        return $drillFields[$columnKey];
    }

    /**
     * Process dirlls.
     *
     * @param  int    $rowIndex
     * @param  array  $rowData
     * @param  array  $drills
     * @access public
     * @return array
     */
    public function processDrills(string $field, array $drillFields, array $columns): array
    {
        $column = zget($columns, $field, array());
        if(!isset($column['drillField'])) return array();

        return $this->prepareDrillConditions($drillFields, $column['condition'], $column['drillField']);
    }

    /**
     * Prepare drill conditions.
     *
     * @param  array $drillFields
     * @param  array $conditions
     * @param  string $originField
     * @access public
     * @return array
     */
    public function prepareDrillConditions(array $drillFields, array $conditions, string $originField): array
    {
        foreach($conditions as $index => $condition)
        {
            extract($condition);
            if(!isset($drillFields[$queryField])) continue;
            $conditions[$index]['value'] = $drillFields[$queryField];
        }

        return array($originField, $conditions);
    }

    /**
     * Convert json string to array.
     *
     * @param  string|object|array    $json
     * @access public
     * @return array
     */
    public function json2Array(string|object|array|null $json): array
    {
        if(empty($json)) return array();
        if(is_string($json)) return json_decode($json, true);
        if(is_object($json)) return json_decode(json_encode($json), true);

        return $json;
    }

    /**
     * 根据类型和模块ID获取正确的模块ID。
     * Get correct group id with type.
     *
     * @param  string $id
     * @param  string $type
     * @access public
     * @return string
     */
    public function getCorrectGroup($id, $type)
    {
        if(strpos($id, ',') !== false)
        {
            $ids = explode(',', $id);
            $correctIds = array();
            foreach($ids as $id) $correctIds[] = $this->getCorrectGroup($id, $type);

            $correctIds = array_filter($correctIds);

            return empty($correctIds) ? '' : implode(',', $correctIds);
        }

        $key = "{$type}s";

        $builtinModules = $this->config->bi->builtin->modules->$key;

        if(!isset($builtinModules[$id])) return '';

        $builtinModule = $builtinModules[$id];
        extract($builtinModule);

        $moduleID = $this->dao->select('id')->from(TABLE_MODULE)
            ->where('root')->eq($root)
            ->andWhere('name')->eq($name)
            ->andWhere('type')->eq($type)
            ->andWhere('grade')->eq($grade)
            ->fetch('id');

        return empty($moduleID) ? '' : $moduleID;
    }

    /**
     * 下载duckdb引擎。
     * Download duckdb.
     *
     * @access public
     * @return string
     */
    public function downloadDuckdb(): string
    {
        $check = $this->checkDuckdbInstall();

        if($check['loading']) return 'loading';

        $this->loadModel('bi');
        $binRoot   = $this->app->getTmpRoot() . 'duckdb' . DS;
        $duckdbBin = $this->getDuckdbBinConfig();

        if(!is_dir($binRoot)) mkdir($binRoot, 0755, true);

        $this->updateDownloadingTagFile('file', 'create');
        $this->updateDownloadingTagFile('extension_dm', 'create');
        $this->updateDownloadingTagFile('extension_mysql', 'create');

        $downloadDuckdb   = $this->downloadFile($duckdbBin['fileUrl'],            $binRoot, $duckdbBin['file']);
        $downloadExtDM    = $this->downloadFile($duckdbBin['extensionUrl_dm'],    $binRoot, $duckdbBin['extension_dm']);
        $downloadExtMysql = $this->downloadFile($duckdbBin['extensionUrl_mysql'], $binRoot, $duckdbBin['extension_mysql']);

        $this->updateDownloadingTagFile('file', 'remove');
        $this->updateDownloadingTagFile('extension_dm', 'remove');
        $this->updateDownloadingTagFile('extension_mysql', 'remove');

        return $downloadDuckdb && $downloadExtDM && $downloadExtMysql ? 'ok' : 'fail';
    }

    /**
     * 检查 DuckDB 安装状态。
     * Check duckdb install status.
     *﹡
     * @access public
     * @return array
     */
    public function checkDuckdbInstall()
    {
        $checkDuckdb   = $this->updateDownloadingTagFile('file', 'check');
        $checkExtDM    = $this->updateDownloadingTagFile('extension_dm', 'check');
        $checkExtMysql = $this->updateDownloadingTagFile('extension_mysql', 'check');

        $loading = $checkDuckdb == 'loading' || $checkExtDM == 'loading' || $checkExtMysql == 'loading';
        $ok      = $checkDuckdb == 'ok' && $checkExtDM == 'ok' && $checkExtMysql == 'ok';
        $fail    = $checkDuckdb == 'fail' || $checkExtDM == 'fail' || $checkExtMysql == 'fail';

        return array('loading' => $loading, 'ok' => $ok, 'fail' => $fail, 'duckdb' => $checkDuckdb, 'ext_dm' => $checkExtDM, 'ext_mysql' => $checkExtMysql);
    }

    /**
     * 更新tab文件下载状态。
     * Update downloading tab file status.
     *
     * @param  string $type
     * @param  string $action
     * @access public
     * @return string
     */
    public function updateDownloadingTagFile(string $type = 'file', string $action = 'create'): string
    {
        $downloading = '.downloading';
        $binRoot     = $this->app->getTmpRoot() . 'duckdb' . DS;
        $duckdbBin   = $this->getDuckdbBinConfig();
        $binFile     = $binRoot . $duckdbBin[$type];
        $zboxFile    = $duckdbBin['path'] . $duckdbBin[$type];
        $tagFile     = $binFile . $downloading;

        if($action == 'create')
        {
            if(file_exists($tagFile)) return 'fail';
            file_put_contents($tagFile, 'Downloading...');
            return 'ok';
        }

        if($action == 'check')
        {
            if(file_exists($binFile) || file_exists($zboxFile)) return 'ok';
            if(file_exists($tagFile)) return 'loading';
            return 'fail';
        }
        if($action == 'remove')
        {
            if(!file_exists($tagFile)) return 'fail';
            unlink($tagFile);
        }
        return 'ok';
    }

    /**
     * 解压文件。
     * Unzip file.
     *
     * @param  string    $path
     * @param  string    $file
     * @param  string    $extractFile
     * @access public
     * @return bool
     */
    public function unzipFile(string $path, string $file, string $extractFile): bool
    {
        $this->app->loadClass('pclzip', true);
        $zip = new pclzip($file);

        /* 限制解压的文件内容以阻止 ZIP 解压缩的目录穿越漏洞。*/
        /* Limit the file content to prevent the directory traversal vulnerability of ZIP decompression. */
        $extractFiles = array($extractFile);
        return $zip->extract(PCLZIP_OPT_PATH, $path, PCLZIP_OPT_BY_NAME, $extractFiles) === 0;
    }

    /**
     * 下载文件。
     * Download file.
     *
     * @param  string    $url
     * @param  string    $savePath
     * @param  string    $finalFile
     * @access public
     * @return bool
     */
    public function downloadFile(string $url, string $savePath, string $finalFile): bool
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        $fileContents = curl_exec($ch);

        if (curl_errno($ch))
        {
            helper::closeCurl($ch);
            return false;
        }

        $result = json_decode($fileContents, true);
        if(isset($result['error']))
        {
            helper::closeCurl($ch);
            return false;
        }

        $filename = basename($url);
        $filename = $savePath . $filename;
        $result   = file_put_contents($filename, $fileContents);
        if($result === false)
        {
            helper::closeCurl($ch);
            return false;
        }

        helper::closeCurl($ch);
        chmod($filename, 0755);

        if(pathinfo($filename, PATHINFO_EXTENSION) === 'zip')
        {
            $this->unzipFile($savePath, $filename, $finalFile);
            unlink($filename);
        }

        return chmod($savePath . $finalFile, 0755);
    }

    /**
     * Encode json.
     *
     * @param  object|array  $object
     * @access private
     * @return string|null
     */
    private function jsonEncode($object)
    {
        if(empty($object)) return null;
        if(is_scalar($object)) return $object;
        return json_encode($object);
    }

    /**
     * 过滤操作符白名单。
     * Filter operator whitelist.
     *
     * @param  string $operator
     * @access public
     * @return bool
     */
    public static function isAllowedFilterOperator(string $operator): bool
    {
        $allowed = array('IN', 'NOT IN', 'LIKE', 'NOT LIKE', 'BETWEEN', '=', '!=', '<>', '>', '<', '>=', '<=', 'IS NULL', 'IS NOT NULL');
        return in_array(strtoupper(trim($operator)), $allowed);
    }

    /**
     * 校验一条过滤器（字段名、操作符、值），非法时拒绝请求。
     * Check one filter(field, operator and value), deny the request when it is illegal.
     *
     * @param  string $field
     * @param  string $operator
     * @param  string $value
     * @access public
     * @return void
     */
    public function checkFilter(string $field, string $operator, string $value): void
    {
        if(!self::isSafeFilterField($field))            $this->denyIllegalFilter('field');
        if(!self::isAllowedFilterOperator($operator))   $this->denyIllegalFilter('operator');
        if(!self::isSafeFilterValue($value, $operator)) $this->denyIllegalFilter('value');
    }

    /**
     * 过滤器不合法时拒绝请求。
     * Deny the request when the filter is illegal.
     *
     * @param  string $type field|operator|value
     * @access public
     * @return void
     */
    public function denyIllegalFilter(string $type = 'value')
    {
        if(empty($this->lang->bi->errorIllegalFilter)) $this->app->loadLang('bi');

        $messages = !empty($this->lang->bi->errorIllegalFilter) ? $this->lang->bi->errorIllegalFilter : array();
        $message  = isset($messages[$type]) ? $messages[$type] : zget($messages, 'value', 'Illegal filter, the request has been denied.');
        if(!empty($this->app->control)) return $this->app->control->sendError($message);

        helper::end($message);
    }

    /**
     * 待执行的SQL包含危险语法时拒绝请求。
     * Deny the request when the sql to be executed contains dangerous syntax.
     *
     * @param  string $sql
     * @access public
     * @return void
     */
    public function checkExecutableSql(string $sql): void
    {
        if(self::isDangerousSql($sql)) $this->denyIllegalSql();
    }

    /**
     * SQL 包含危险语法时拒绝请求。
     * Deny the request when the sql is illegal.
     *
     * @access public
     * @return void
     */
    public function denyIllegalSql()
    {
        if(empty($this->lang->bi->errorIllegalSql)) $this->app->loadLang('bi');

        $message = !empty($this->lang->bi->errorIllegalSql) ? $this->lang->bi->errorIllegalSql : 'The sql is illegal, the request has been denied.';
        if(!empty($this->app->control)) return $this->app->control->sendError($message);

        helper::end($message);
    }

    /**
     * 过滤值转SQL字面量，数组按元素转字面量后以逗号连接，非标量值拒绝请求。
     * Convert the filter value to sql literals, an array is converted item by item and joined by comma.
     * The request is denied when the value is not scalar.
     *
     * @param  mixed $value
     * @access public
     * @return string
     */
    public function quoteFilterValue($value): string
    {
        if(is_array($value))
        {
            $literals = array();
            foreach($value as $item)
            {
                if(!is_scalar($item)) $this->denyIllegalFilter('value');
                $literals[] = $this->dbh->quote((string)$item);
            }

            return implode(', ', $literals);
        }

        if(!is_scalar($value)) $this->denyIllegalFilter('value');

        return $this->dbh->quote((string)$value);
    }

    /**
     * 替换SQL中的变量。只扫描传入的SQL，且不替换字符串、反引号标识符及注释中的同名文本，
     * 替换结果不会被再次扫描，避免嵌套变量逃逸出字面量。
     *
     * Replace the variables in the sql. Only the given sql is scanned and the same text inside
     * string literals, quoted identifiers or comments is kept unchanged, so the replaced content
     * will never be scanned again.
     *
     * @param  string $sql
     * @param  array  $vars  array($varName => $sqlLiteral)
     * @access public
     * @return string
     */
    public function replaceSqlVars(string $sql, array $vars): string
    {
        if(empty($vars)) return $sql;

        $varNames     = array_keys($vars);
        $length       = strlen($sql);
        $result       = '';
        $quote        = '';
        $lineComment  = false;
        $blockComment = false;

        for($offset = 0; $offset < $length; $offset ++)
        {
            $char = $sql[$offset];
            $next = isset($sql[$offset + 1]) ? $sql[$offset + 1] : '';

            if($blockComment)
            {
                $result .= $char;
                if($char === '*' && $next === '/') { $result .= '/'; $offset ++; $blockComment = false; }
                continue;
            }

            if($lineComment)
            {
                $result .= $char;
                if($char === "\n") $lineComment = false;
                continue;
            }

            if($quote === '')
            {
                if($char === '-' && $next === '-') { $result .= '--'; $offset ++; $lineComment = true; continue; }
                if($char === '#')                   { $result .= $char; $lineComment  = true; continue; }
                if($char === '/' && $next === '*')  { $result .= '/*'; $offset ++; $blockComment = true; continue; }
            }

            if($quote !== '' && $quote !== '`' && $char === '\\' && $next !== '')
            {
                $result .= $char . $next;
                $offset ++;
                continue;
            }

            if($quote !== '')
            {
                if($char === $quote)
                {
                    /* 双写引号表示转义。A doubled quote is an escaped quote. */
                    if($next === $quote) { $result .= $char . $next; $offset ++; continue; }
                    $quote = '';
                }

                $result .= $char;
                continue;
            }

            if($char === "'" || $char === '"' || $char === '`')
            {
                $quote  = $char;
                $result .= $char;
                continue;
            }

            if($char === '$')
            {
                $matched = '';
                foreach($varNames as $varName)
                {
                    if(strlen($varName) <= strlen($matched)) continue;
                    if(substr($sql, $offset, strlen($varName)) === $varName) $matched = $varName;
                }

                if($matched !== '')
                {
                    $result .= $vars[$matched];
                    $offset += strlen($matched) - 1;
                    continue;
                }
            }

            $result .= $char;
        }

        return $result;
    }

    /**
     * 过滤字段标识符校验。
     * Validate the filter field identifier.
     *
     * @param  string $field
     * @access public
     * @return bool
     */
    public static function isSafeFilterField(string $field): bool
    {
        return preg_match('/^[A-Za-z_][A-Za-z0-9_]*(\.[A-Za-z_][A-Za-z0-9_]*)?$/', $field) === 1;
    }

    /**
     * 过滤值字面量校验。
     * Validate the filter value, only sql literals are allowed.
     *
     * @param  string $value
     * @param  string $operator
     * @access public
     * @return bool
     */
    public static function isSafeFilterValue(string $value, string $operator = ''): bool
    {
        $operator = strtoupper(trim($operator));
        $value    = trim($value);

        if($operator == 'IS NULL' or $operator == 'IS NOT NULL') return $value === '';
        if($value === '') return false;

        if($operator == 'IN' or $operator == 'NOT IN')
        {
            if(!preg_match('/^\((.*)\)$/s', $value, $matches)) return false;

            $items = array_filter(array_map('trim', explode(',', $matches[1])), 'strlen');
            foreach($items as $item) if(!self::isScalarLiteral($item)) return false;

            return true;
        }

        if($operator == 'BETWEEN')
        {
            if(!preg_match('/^(.+?)\s+and\s+(.+)$/is', $value, $matches)) return false;
            return self::isScalarLiteral(trim($matches[1])) and self::isScalarLiteral(trim($matches[2]));
        }

        return self::isScalarLiteral($value);
    }

    /**
     * 是否为标量字面量（数字或引号包裹的字符串）。
     * Whether the value is a scalar literal.
     *
     * @param  string $value
     * @access public
     * @return bool
     */
    public static function isScalarLiteral(string $value): bool
    {
        if(preg_match('/^[+-]?\d+(\.\d+)?$/', $value) === 1) return true;
        if(preg_match("/^'(?:[^'\\\\]|\\\\.|'')*'$/s", $value) === 1) return true;
        if(preg_match('/^"(?:[^"\\\\]|\\\\.|"")*"$/s', $value) === 1) return true;

        return false;
    }

    /**
     * 创建一次 OLAP 同步运行。
     *
     * @param  string $triggerType
     * @param  array  $tables
     * @access public
     * @return string
     */
    public function createOlapRun(string $triggerType, array $tables = array()): string
    {
        if($triggerType === 'cron')
        {
            $active = $this->dao->select('runID')->from(TABLE_OLAPSYNCRUN)
                ->where('status')->in(array('queued', 'running'))
                ->orderBy('id_desc')
                ->limit(1)
                ->fetch('runID');
            if($active) return $active;
        }

        if($tables)
        {
            $allowed = array_keys(olapSyncConfig::all()['tables']);
            $tables  = array_values(array_unique(array_intersect($tables, $allowed)));
            if(!$tables) throw new InvalidArgumentException('no valid OLAP table selected');
        }
        if(!$tables) $tables = array_keys(olapSyncConfig::all()['tables']);

        $now   = helper::now();
        $runID = sprintf('%s-%s-%s-%s-%s', bin2hex(random_bytes(4)), bin2hex(random_bytes(2)), bin2hex(random_bytes(2)), bin2hex(random_bytes(2)), bin2hex(random_bytes(6)));
        $node  = trim((string)getenv('ZENTAO_NODE_ID'));
        if($node === '') $node = (string)gethostname();
        $items = array();
        foreach($tables as $table)
        {
            $spec = olapSyncConfig::resolved($table);
            $items[] = array(
                'table'        => $table,
                'sourceType'   => $spec['sourceType'] ?? 'builtin',
                'mode'         => $spec['mode'] ?? '',
                'status'       => 'queued',
                'phase'        => 'queued',
                'rows'         => 0,
                'generation'   => 0,
                'errorCode'    => '',
                'errorMessage' => '',
            );
        }
        $data = (object)array(
            'runID'          => $runID,
            'triggerType'    => $triggerType,
            'status'         => 'queued',
            'items'          => json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'totalTables'    => count($tables),
            'completedTables'=> 0,
            'failedTables'   => 0,
            'currentTable'   => '',
            'currentPhase'   => '',
            'processedRows'  => 0,
            'startedBy'      => !empty($this->app->user->account) ? $this->app->user->account : 'system',
            'nodeID'         => substr($node, 0, 64),
            'createdDate'    => $now,
            'editedDate'     => $now,
            'version'        => 1,
        );
        $this->dao->insert(TABLE_OLAPSYNCRUN)->data($data)->exec();
        return $runID;
    }

    /**
     * 数据目录切换后终止旧运行并排队一次全量重建。
     *
     * @access public
     * @return string
     */
    public function queueOlapFullRebuildAfterDataRootChange(): string
    {
        $now = helper::now();
        $this->dao->update(TABLE_OLAPSYNCRUN)
            ->set('status')->eq('failed')
            ->set('currentPhase')->eq('finished')
            ->set('errorCode')->eq('olap_data_root_changed')
            ->set('errorMessage')->eq('OLAP data root changed; the previous run was superseded.')
            ->set('finishedDate')->eq($now)
            ->set('editedDate')->eq($now)
            ->set('version = version + 1')
            ->where('status')->in(array('queued', 'running'))
            ->exec();
        if(dao::isError()) throw new RuntimeException('olap_run_reset_failed');

        return $this->createOlapRun('manual', array_keys(olapSyncConfig::all()['tables']));
    }

    /**
     * 获取最近一次 OLAP 运行。
     *
     * @access public
     * @return object|false
     */
    public function getLatestOlapRun()
    {
        return $this->dao->select('*')->from(TABLE_OLAPSYNCRUN)->orderBy('id_desc')->limit(1)->fetch();
    }

    /**
     * 获取 OLAP 表状态。
     *
     * @access public
     * @return array
     */
    public function getOlapTableStates(): array
    {
        return $this->dao->select('*')->from(TABLE_OLAPSYNC)->fetchAll('sourceTable');
    }

    /**
     * 处理一条排队的 OLAP 重建任务。
     *
     * @param  string|null $runID
     * @access public
     * @return array
     */
    public function processOlapRun(?string $runID = null): array
    {
        $now = helper::now();
        $this->dao->delete()->from(TABLE_OLAPSYNCRUN)
            ->where('status')->in(array('success', 'failed'))
            ->andWhere('finishedDate')->lt(date('Y-m-d H:i:s', time() - 30 * 86400))
            ->exec();
        $this->dao->update(TABLE_OLAPSYNCRUN)
            ->set('status')->eq('failed')
            ->set('errorCode')->eq('olap_run_timeout')
            ->set('finishedDate')->eq($now)
            ->set('editedDate')->eq($now)
            ->where('status')->eq('running')
            ->andWhere('editedDate')->lt(date('Y-m-d H:i:s', time() - 7200))
            ->exec();

        $query = $this->dao->select('*')->from(TABLE_OLAPSYNCRUN)->where('status')->eq('queued');
        if($runID !== null && $runID !== '') $query->andWhere('runID')->eq($runID);
        $run = $query->orderBy('id')->limit(1)->fetch();
        if(!$run) return array('result' => 'skipped', 'reason' => 'no_queued_run');

        $affected = $this->dao->update(TABLE_OLAPSYNCRUN)
            ->set('status')->eq('running')
            ->set('startedDate')->eq($now)
            ->set('editedDate')->eq($now)
            ->set('version')->eq((int)$run->version + 1)
            ->where('id')->eq((int)$run->id)
            ->andWhere('status')->eq('queued')
            ->andWhere('version')->eq((int)$run->version)
            ->exec();
        if((int)$affected !== 1) return array('result' => 'skipped', 'reason' => 'run_claimed');

        $items = json_decode((string)$run->items, true);
        if(!is_array($items) || !$items) $items = array();
        $tables = array();
        foreach($items as $item) $tables[] = (string)$item['table'];
        if(!$tables) $tables = array_keys(olapSyncConfig::all()['tables']);

        $completed = 0;
        $failed    = 0;
        $rows      = 0;
        $lastErrorCode = '';
        $lastErrorMessage = '';
        $currentTable = '';
        $callback = function(string $table, string $phase, mixed $result) use (&$completed, &$failed, &$rows, &$items, &$lastErrorCode, &$lastErrorMessage, &$currentTable, $run): void
        {
            $now = helper::now();
            $currentTable = $table;
            $itemIndex = null;
            foreach($items as $index => $item)
            {
                if($item['table'] === $table)
                {
                    $itemIndex = $index;
                    break;
                }
            }
            if($phase === 'export')
            {
                $processedRows = is_int($result) ? $rows + $result : $rows;
                $update = $this->dao->update(TABLE_OLAPSYNCRUN)
                    ->set('currentTable')->eq($table)
                    ->set('currentPhase')->eq($phase)
                    ->set('processedRows')->eq($processedRows)
                    ->set('editedDate')->eq($now);
                if(!is_int($result) && $itemIndex !== null)
                {
                    $items[$itemIndex]['status'] = 'running';
                    $items[$itemIndex]['phase']  = 'export';
                    $update->set('items')->eq(json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
                }
                $update->where('id')->eq((int)$run->id)->exec();
                return;
            }

            $completed++;
            if(($result['status'] ?? '') === 'failed')
            {
                $failed++;
                $lastErrorCode    = (string)($result['error'] ?? 'olap_table_failed');
                $lastErrorMessage = (string)($result['message'] ?? $lastErrorCode);
            }
            $rows += (int)($result['rows'] ?? 0);
            if($itemIndex !== null)
            {
                $items[$itemIndex]['status']       = $result['status'] ?? 'failed';
                $items[$itemIndex]['phase']        = 'done';
                $items[$itemIndex]['rows']         = (int)($result['rows'] ?? 0);
                $items[$itemIndex]['generation']   = (int)($result['generation'] ?? 0);
                $items[$itemIndex]['errorCode']    = (string)($result['error'] ?? '');
                $items[$itemIndex]['errorMessage'] = (string)($result['message'] ?? '');
            }
            $this->dao->update(TABLE_OLAPSYNCRUN)
                ->set('completedTables')->eq($completed)
                ->set('failedTables')->eq($failed)
                ->set('processedRows')->eq($rows)
                ->set('currentTable')->eq($table)
                ->set('currentPhase')->eq('done')
                ->set('errorCode')->eq($failed ? $lastErrorCode : null)
                ->set('errorMessage')->eq($failed ? $lastErrorMessage : null)
                ->set('items')->eq(json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
                ->set('editedDate')->eq($now)
                ->where('id')->eq((int)$run->id)
                ->exec();
        };

        try
        {
            $runtime = $this->app->service('olap')->ensureRuntime();
            if(!empty($runtime['error'])) throw new RuntimeException($runtime['error']);
            $olap = $this->app->service('olap');
            $result = $run->triggerType === 'cron' ? $olap->runDueWithProgress($tables, $callback) : $olap->rebuildWithProgress($tables, $callback);
        }
        catch(Throwable $e)
        {
            $now = helper::now();
            foreach($items as $index => $item)
            {
                if($item['table'] !== $currentTable || $item['status'] !== 'running') continue;
                $items[$index]['status']       = 'failed';
                $items[$index]['phase']        = 'done';
                $items[$index]['errorCode']    = 'olap_run_exception';
                $items[$index]['errorMessage'] = substr($e->getMessage(), 0, 1000);
            }
            $this->dao->update(TABLE_OLAPSYNCRUN)
                ->set('status')->eq('failed')
                ->set('errorCode')->eq('olap_run_exception')
                ->set('errorMessage')->eq(substr($e->getMessage(), 0, 1000))
                ->set('items')->eq(json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
                ->set('finishedDate')->eq($now)
                ->set('editedDate')->eq($now)
                ->where('id')->eq((int)$run->id)
                ->exec();
            return array('result' => 'failed', 'runID' => $run->runID, 'error' => $e->getMessage());
        }
        $now    = helper::now();
        if(isset($result['__global__']))
        {
            if($run->triggerType === 'manual')
            {
                foreach($items as $index => $item)
                {
                    if(($item['status'] ?? '') !== 'queued') continue;
                    $items[$index]['status']       = 'failed';
                    $items[$index]['phase']        = 'done';
                    $items[$index]['errorCode']    = 'global_sync_locked';
                    $items[$index]['errorMessage'] = 'global_sync_locked';
                }
                $this->dao->update(TABLE_OLAPSYNCRUN)
                    ->set('status')->eq('failed')
                    ->set('currentPhase')->eq('finished')
                    ->set('errorCode')->eq('global_sync_locked')
                    ->set('errorMessage')->eq('global_sync_locked')
                    ->set('items')->eq(json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
                    ->set('finishedDate')->eq($now)
                    ->set('editedDate')->eq($now)
                    ->set('version')->eq((int)$run->version + 2)
                    ->where('id')->eq((int)$run->id)
                    ->exec();
                return array('result' => 'failed', 'runID' => $run->runID, 'error' => 'global_sync_locked');
            }
            $this->dao->update(TABLE_OLAPSYNCRUN)
                ->set('status')->eq('queued')
                ->set('currentPhase')->eq('waiting_global_lock')
                ->set('editedDate')->eq($now)
                ->where('id')->eq((int)$run->id)
                ->exec();
            return array('result' => 'skipped', 'reason' => 'global_sync_locked');
        }

        if(isset($result['state'])) $failed++;
        $status = $failed ? 'failed' : 'success';
        $this->dao->update(TABLE_OLAPSYNCRUN)
            ->set('status')->eq($status)
            ->set('finishedDate')->eq($now)
            ->set('editedDate')->eq($now)
            ->set('currentPhase')->eq('finished')
            ->set('failedTables')->eq($failed)
            ->set('errorCode')->eq($failed ? $lastErrorCode : null)
            ->set('errorMessage')->eq($failed ? $lastErrorMessage : null)
            ->set('version')->eq((int)$run->version + 2)
            ->where('id')->eq((int)$run->id)
            ->exec();
        return array('result' => $status, 'runID' => $run->runID, 'tables' => count($tables), 'failed' => $failed, 'rows' => $rows);
    }
}
