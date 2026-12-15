<?php
/**
 * PostgreSQL 族触发器方言。
 */
class olapTriggerPgsql extends olapTrigger
{
    protected function quoted(string $identifier): string
    {
        return '"' . str_replace('"', '""', $this->identifier($identifier)) . '"';
    }

    protected function qualified(string $table): string
    {
        return $this->quoted($this->schema) . '.' . $this->quoted($table);
    }

    public function createStatements(string $sourceTable, string $physicalTable, int $captureEpoch): array
    {
        $physicalTable = $this->identifier($physicalTable);
        $names         = $this->triggerNames($sourceTable);
        $function      = $this->quoted($names['function']);
        $functionName  = $this->qualified($names['function']);
        $trigger       = $this->quoted($names['combined']);
        $table         = $this->qualified($physicalTable);
        $change        = $this->qualified($this->changeTable());
        $source        = $this->literal($sourceTable);
        $events        = array();
        foreach($this->operations() as $operation)
        {
            $events[] = array('I' => 'INSERT', 'U' => 'UPDATE', 'D' => 'DELETE')[$operation];
        }

        $functionBody = "CREATE OR REPLACE FUNCTION {$functionName}() RETURNS trigger " .
            "LANGUAGE plpgsql SECURITY DEFINER SET search_path = pg_catalog AS \$olap\$ " .
            "BEGIN " .
            "IF TG_OP = 'DELETE' THEN " .
            "INSERT INTO {$change} (\"captureEpoch\",\"sourceTable\",\"sourceID\",\"operation\",\"createdAt\") " .
            "VALUES ({$captureEpoch},{$source},OLD.\"id\",'D',CURRENT_TIMESTAMP); RETURN OLD; " .
            "END IF; " .
            "INSERT INTO {$change} (\"captureEpoch\",\"sourceTable\",\"sourceID\",\"operation\",\"createdAt\") " .
            "VALUES ({$captureEpoch},{$source},NEW.\"id\",'U',CURRENT_TIMESTAMP); RETURN NEW; " .
            "END \$olap\$;";

        return array(
            "DROP TRIGGER IF EXISTS {$trigger} ON {$table}",
            $functionBody,
            "CREATE TRIGGER {$trigger} AFTER " . implode(' OR ', $events) . " ON {$table} FOR EACH ROW EXECUTE FUNCTION {$function}()",
        );
    }

    public function dropStatements(string $sourceTable, string $physicalTable): array
    {
        $names  = $this->triggerNames($sourceTable);
        $table  = $this->qualified($physicalTable);
        return array(
            "DROP TRIGGER IF EXISTS " . $this->quoted($names['combined']) . " ON {$table}",
            "DROP FUNCTION IF EXISTS " . $this->qualified($names['function']) . "()",
        );
    }

    public function inspectSql(string $physicalTable): string
    {
        $table = $this->literal($this->identifier($physicalTable));
        $schema = $this->literal($this->schema);
        return "SELECT t.tgname AS trigger_name FROM pg_trigger t " .
            "JOIN pg_class c ON c.oid = t.tgrelid JOIN pg_namespace n ON n.oid = c.relnamespace " .
            "WHERE NOT t.tgisinternal AND n.nspname = {$schema} AND c.relname = {$table}";
    }

    public function permissionGuidance(string $physicalTable): array
    {
        $table  = $this->qualified($physicalTable);
        $schema = $this->quoted($this->schema);
        $change = $this->qualified($this->changeTable());
        return array(
            'summary' => '需要给 Provisioner 授予 TRIGGER、Schema CREATE、函数 EXECUTE 和变更表 DML 权限；删除触发器需要表 owner 权限。',
            'sql' => array(
                "GRANT USAGE, CREATE ON SCHEMA {$schema} TO zt_olap_provisioner;",
                "GRANT TRIGGER ON TABLE {$table} TO zt_olap_provisioner;",
                "GRANT SELECT (id) ON TABLE {$table} TO zt_olap_provisioner;",
                "GRANT INSERT, SELECT, UPDATE, DELETE ON TABLE {$change} TO zt_olap_provisioner;",
            ),
        );
    }
}
