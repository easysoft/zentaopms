<?php
/**
 * OLAP 触发器 Provisioner。
 */
class olapTriggerProvisioner
{
    private ?object $dao;
    private ?olapTrigger $trigger;
    private ?olapSyncState $state;
    private ?object $provisionDbh;
    private string $lastError = '';
    private string $connectionError = '';

    public function __construct(?object $dao = null, ?olapTrigger $trigger = null, ?olapSyncState $state = null, ?object $provisionDbh = null, string $connectionError = '')
    {
        $this->dao     = $dao;
        $this->trigger = $trigger;
        $this->state   = $state ?? ($dao === null ? null : new olapSyncState($dao));
        $this->provisionDbh = $provisionDbh;
        $this->connectionError = $connectionError;
    }

    /**
     * 从应用对象创建。
     *
     * @param  object $app
     * @access public
     * @return self
     */
    public static function fromApp(object $app): self
    {
        $provisionDbh = null;
        $connectionError = '';
        $host = trim((string)getenv('ZT_OLAP_PROVISION_DB_HOST'));
        $user = trim((string)getenv('ZT_OLAP_PROVISION_DB_USER'));
        if(($host === '') !== ($user === ''))
        {
            $connectionError = 'olap_provision_connection_failed: ZT_OLAP_PROVISION_DB_HOST and ZT_OLAP_PROVISION_DB_USER must be configured together.';
        }
        elseif($host !== '' && $user !== '')
        {
            $password = getenv('ZT_OLAP_PROVISION_DB_PASSWORD');
            $appDriver = strtolower((string)$app->config->db->driver);
            $driver    = strtolower((string)(getenv('ZT_OLAP_PROVISION_DB_DRIVER') ?: $appDriver));
            $name      = (string)(getenv('ZT_OLAP_PROVISION_DB_NAME') ?: $app->config->db->name);
            $schema    = (string)(getenv('ZT_OLAP_PROVISION_DB_SCHEMA') ?: ($app->config->db->schema ?? 'public'));
            $normalizeDriver = static fn(string $value): string => in_array($value, array('pgsql', 'postgres'), true) ? 'postgres' : (in_array($value, array('oceanbase', 'mysql'), true) ? 'mysql' : $value);
            $normalizeSchema = static fn(string $value): string => trim($value) === '' ? 'public' : $value;
            if($normalizeDriver($driver) !== $normalizeDriver($appDriver)
                || $name !== (string)$app->config->db->name
                || $normalizeSchema($schema) !== $normalizeSchema((string)($app->config->db->schema ?? 'public')))
            {
                $connectionError = 'olap_provision_database_mismatch: the privileged connection must target the same database, driver and schema as the application.';
            }
            if($connectionError !== '') return new self($app->dao, olapTriggerFactory::fromApp($app), null, null, $connectionError);

            $params = (object)array(
                'driver'      => $driver,
                'host'        => $host,
                'port'        => getenv('ZT_OLAP_PROVISION_DB_PORT') ?: $app->config->db->port,
                'name'        => $name,
                'user'        => $user,
                'password'    => $password === false ? '' : $password,
                'encoding'    => getenv('ZT_OLAP_PROVISION_DB_ENCODING') ?: $app->config->db->encoding,
                'prefix'      => $app->config->db->prefix,
                'schema'      => $schema,
                'strictMode'  => $app->config->db->strictMode,
            );
            try
            {
                $provisionDbh = $app->connectByPDO($params, 'OLAP-PROVISIONER');
                if(!is_object($provisionDbh))
                {
                    $provisionDbh = null;
                    $connectionError = 'olap_provision_connection_failed: the privileged database connection was not created.';
                }
            }
            catch(Throwable $e)
            {
                $connectionError = 'olap_provision_connection_failed: ' . $e->getMessage();
            }
        }
        return new self($app->dao, olapTriggerFactory::fromApp($app), null, $provisionDbh ?: null, $connectionError);
    }

    public function lastError(): string
    {
        return $this->lastError;
    }

    /**
     * 安装单表触发器。
     *
     * @param  string $table
     * @param  array  $spec
     * @param  int    $captureEpoch
     * @access public
     * @return array
     */
    public function install(string $table, array $spec, int $captureEpoch): array
    {
        $this->lastError = '';
        if($this->connectionError !== '')
        {
            $errorCode = $this->connectionErrorCode();
            try
            {
                if($this->state) $this->state->triggerState($table, 'error', null, $errorCode, substr($this->connectionError, 0, 1000));
            }
            catch(Throwable $e)
            {
            }
            return $this->failure($errorCode, $this->connectionError);
        }
        if($this->dao === null || $this->trigger === null) return $this->failure('olap_trigger_install_failed', 'provisioner unavailable');
        $capability = $this->trigger->capability($spec);
        if(empty($capability['supported'])) return $this->failure((string)$capability['error'], 'table does not support trigger capture');

        $physical = $this->trigger->physicalTable($table);
        $names    = $this->trigger->triggerNames($table);
        try
        {
            foreach($this->trigger->createStatements($table, $physical, $captureEpoch) as $sql)
            {
                $this->execute($sql);
            }
            $names['epoch'] = $captureEpoch;
            $names['schemaHash'] = (string)($spec['schemaHash'] ?? '');
            if($this->state && !$this->state->triggerState($table, 'installed', json_encode($names, JSON_UNESCAPED_SLASHES))) throw new RuntimeException('olap_state_unavailable');
            return array('result' => 'success', 'table' => $table, 'triggerNames' => $names);
        }
        catch(Throwable $e)
        {
            $code = $this->trigger->normalizeError($e);
            if($this->state) $this->state->triggerState($table, 'error', null, $code, substr($e->getMessage(), 0, 1000));
            return $this->failure($code, $e->getMessage());
        }
    }

    /**
     * 删除单表触发器。
     *
     * @param  string $table
     * @param  array  $spec
     * @access public
     * @return array
     */
    public function remove(string $table, array $spec = array()): array
    {
        $this->lastError = '';
        if($this->connectionError !== '')
        {
            $errorCode = $this->connectionErrorCode();
            try
            {
                if($this->state) $this->state->triggerState($table, 'error', null, $errorCode, substr($this->connectionError, 0, 1000));
            }
            catch(Throwable $e)
            {
            }
            return $this->failure($errorCode, $this->connectionError);
        }
        if($this->dao === null || $this->trigger === null) return $this->failure('olap_trigger_cleanup_failed', 'provisioner unavailable');

        $physical = $this->trigger->physicalTable($table);
        try
        {
            foreach($this->trigger->dropStatements($table, $physical) as $sql) $this->execute($sql);
            if($this->state && !$this->state->triggerState($table, 'absent', null)) throw new RuntimeException('olap_state_unavailable');
            return array('result' => 'success', 'table' => $table);
        }
        catch(Throwable $e)
        {
            $code = $this->trigger->normalizeError($e);
            if($code === 'olap_trigger_install_failed') $code = 'olap_trigger_cleanup_failed';
            if($this->state) $this->state->triggerState($table, 'error', null, $code, substr($e->getMessage(), 0, 1000));
            return $this->failure($code, $e->getMessage());
        }
    }

    /**
     * 巡检单表触发器。
     *
     * @param  string $table
     * @access public
     * @return array
     */
    public function inspect(string $table): array
    {
        if($this->connectionError !== '') return array();
        if($this->dao === null || $this->trigger === null) return array();
        $dbh = $this->provisionDbh ?? (property_exists($this->dao, 'dbh') ? $this->dao->dbh : null);
        $statement = is_object($dbh) && method_exists($dbh, 'query')
            ? $dbh->query($this->trigger->inspectSql($this->trigger->physicalTable($table)))
            : $this->dao->query($this->trigger->inspectSql($this->trigger->physicalTable($table)));
        if($statement === false) return array();
        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);
        $names = array();
        foreach($rows as $row) $names[] = (string)reset($row);
        return $names;
    }

    /**
     * 校验表触发器是否完整。
     *
     * @param  string $table
     * @param  array  $spec
     * @access public
     * @return array
     */
    public function verify(string $table, array $spec): array
    {
        if($this->connectionError !== '') return array('valid' => false, 'error' => $this->connectionErrorCode(), 'names' => array());
        if($this->trigger === null) return array('valid' => false, 'error' => 'olap_trigger_missing', 'names' => array());
        $expected = $this->trigger->triggerNames($table);
        $required = array();
        if($this->trigger instanceof olapTriggerMysql)
        {
            foreach($this->trigger->operations() as $operation)
            {
                $key = array('I' => 'insert', 'U' => 'update', 'D' => 'delete')[$operation];
                $required[] = $expected[$key];
            }
        }
        else
        {
            $required[] = $expected['combined'];
        }

        $actual = array_map('strtolower', $this->inspect($table));
        $required = array_map('strtolower', $required);
        $missing = array_values(array_diff($required, $actual));
        return array(
            'valid'   => empty($missing),
            'error'   => empty($missing) ? '' : 'olap_trigger_missing',
            'missing' => $missing,
            'names'   => $actual,
        );
    }

    /**
     * 获取当前表的 DBA 授权建议。
     *
     * @param  string $table
     * @access public
     * @return array
     */
    public function permissionGuidance(string $table): array
    {
        if($this->trigger === null) return array('summary' => '', 'sql' => array());
        return $this->trigger->permissionGuidance($this->trigger->physicalTable($table));
    }

    /**
     * 执行一条触发器 DDL。
     *
     * @param  string $sql
     * @access private
     * @return void
     */
    private function execute(string $sql): void
    {
        $dbh = $this->provisionDbh ?? (property_exists($this->dao, 'dbh') ? $this->dao->dbh : null);
        if(is_object($dbh) && method_exists($dbh, 'rawQuery'))
        {
            $result = $dbh->rawQuery($sql);
            if($result === false) throw new RuntimeException('olap_trigger_ddl_failed');
            return;
        }
        if(!method_exists($this->dao, 'exec')) throw new RuntimeException('olap_trigger_ddl_failed');
        $result = $this->dao->exec($sql);
        if($result === false) throw new RuntimeException('olap_trigger_ddl_failed');
    }

    private function connectionErrorCode(): string
    {
        return str_starts_with($this->connectionError, 'olap_provision_database_mismatch')
            ? 'olap_provision_database_mismatch'
            : 'olap_provision_connection_failed';
    }

    private function failure(string $code, string $message): array
    {
        $this->lastError = $code . ': ' . $message;
        return array('result' => 'failed', 'error' => $code, 'message' => $message);
    }
}
