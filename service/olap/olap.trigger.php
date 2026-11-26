<?php
/**
 * OLAP 触发器方言基类。
 */
abstract class olapTrigger
{
    protected string $driver;
    protected string $tablePrefix;
    protected string $database;
    protected string $schema;

    public function __construct(string $driver, string $tablePrefix = 'zt_', string $database = '', string $schema = 'public')
    {
        $this->driver      = strtolower($driver);
        $this->tablePrefix = $tablePrefix === '' ? 'zt_' : $tablePrefix;
        $this->database    = $database;
        $this->schema      = $schema === '' ? 'public' : $schema;
    }

    /**
     * 判断表是否支持触发器捕获。
     *
     * @param  array $spec
     * @access public
     * @return array
     */
    public function capability(array $spec): array
    {
        if(($spec['primaryKey'] ?? 'id') !== 'id') return array('supported' => false, 'error' => 'olap_trigger_primary_key_unsupported');
        if(($spec['idWatermark'] ?? 'id') !== 'id') return array('supported' => false, 'error' => 'olap_trigger_primary_key_unsupported');
        return array('supported' => true, 'error' => '');
    }

    /**
     * 获取触发器对象名称。
     *
     * @param  string $sourceTable
     * @access public
     * @return array
     */
    public function triggerNames(string $sourceTable): array
    {
        $hash = substr(hash('sha256', $this->tablePrefix . ':' . $sourceTable), 0, 12);
        return array(
            'update'   => 'olap_' . $hash . '_u',
            'delete'   => 'olap_' . $hash . '_d',
            'combined' => 'olap_' . $hash . '_chg',
            'function' => 'olap_' . $hash . '_fn',
        );
    }

    /**
     * 生成创建触发器所需的 DDL。
     *
     * @param  string $sourceTable
     * @param  string $physicalTable
     * @param  int    $captureEpoch
     * @access public
     * @return array
     */
    abstract public function createStatements(string $sourceTable, string $physicalTable, int $captureEpoch): array;

    /**
     * 生成删除触发器所需的 DDL。
     *
     * @param  string $sourceTable
     * @param  string $physicalTable
     * @access public
     * @return array
     */
    abstract public function dropStatements(string $sourceTable, string $physicalTable): array;

    /**
     * 获取触发器巡检 SQL。
     *
     * @param  string $physicalTable
     * @access public
     * @return string
     */
    abstract public function inspectSql(string $physicalTable): string;

    /**
     * 获取 DBA 最小授权建议。
     *
     * @param  string $physicalTable
     * @access public
     * @return array
     */
    abstract public function permissionGuidance(string $physicalTable): array;

    /**
     * 将数据库错误转换为稳定错误码。
     *
     * @param  Throwable $exception
     * @access public
     * @return string
     */
    public function normalizeError(Throwable $exception): string
    {
        $message = strtolower($exception->getMessage());
        if(str_contains($message, 'read-only') || str_contains($message, 'read only') || str_contains($message, 'readonly')) return 'olap_provision_read_only';
        if(str_contains($message, 'lock wait') || str_contains($message, 'lock timeout') || str_contains($message, 'deadlock')) return 'olap_provision_lock_timeout';
        if(str_contains($message, 'already exists') || str_contains($message, 'duplicate trigger')) return 'olap_provision_trigger_conflict';
        if(str_contains($message, 'trigger') && (str_contains($message, 'denied') || str_contains($message, 'permission'))) return 'olap_provision_trigger_privilege_missing';
        if(str_contains($message, 'not supported') || str_contains($message, 'unsupported table')) return 'olap_provision_table_unsupported';
        if(str_contains($message, 'must be owner') || str_contains($message, 'not owner')) return 'olap_provision_permission_denied';
        if(str_contains($message, 'function') && (str_contains($message, 'permission') || str_contains($message, 'denied'))) return 'olap_provision_function_denied';
        if(str_contains($message, 'definer') && str_contains($message, 'denied')) return 'olap_provision_definer_denied';
        if(str_contains($message, 'not allowed') || str_contains($message, 'policy')) return 'olap_provision_policy_denied';
        if(str_contains($message, 'olap_state_unavailable')) return 'olap_state_unavailable';
        if(str_contains($message, 'permission denied') || str_contains($message, 'insufficient privilege') || str_contains($message, 'not authorized')) return 'olap_provision_permission_denied';
        if(str_contains($message, 'binary log') || str_contains($message, 'log_bin_trust_function_creators')) return 'olap_provision_binlog_policy';
        if(str_contains($message, 'does not exist') || str_contains($message, 'unknown table')) return 'olap_provision_table_unsupported';
        return 'olap_trigger_install_failed';
    }

    /**
     * 获取变更表逻辑名称。
     *
     * @access public
     * @return string
     */
    public function changeTable(): string
    {
        return $this->tablePrefix . 'olapchange';
    }

    /**
     * 逻辑表名映射为物理表名。
     *
     * @param  string $table
     * @access public
     * @return string
     */
    public function physicalTable(string $table): string
    {
        return str_starts_with($table, 'zt_') ? $this->tablePrefix . substr($table, 3) : $table;
    }

    /**
     * 校验 SQL 标识符。
     *
     * @param  string $identifier
     * @access protected
     * @return string
     */
    protected function identifier(string $identifier): string
    {
        if(!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $identifier)) throw new InvalidArgumentException('invalid OLAP SQL identifier');
        return $identifier;
    }

    /**
     * 生成单引号 SQL 字符串。
     *
     * @param  string $value
     * @access protected
     * @return string
     */
    protected function literal(string $value): string
    {
        return "'" . str_replace("'", "''", $value) . "'";
    }

    /**
     * 触发器固定捕获的事件列表。
     *
     * @access protected
     * @return array
     */
    public function operations(): array
    {
        return array('U', 'D');
    }
}
