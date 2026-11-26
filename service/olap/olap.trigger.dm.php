<?php
/**
 * DM8 触发器方言。
 */
class olapTriggerDm extends olapTrigger
{
    protected function quoted(string $identifier): string
    {
        return '"' . str_replace('"', '""', $this->identifier($identifier)) . '"';
    }

    public function createStatements(string $sourceTable, string $physicalTable, int $captureEpoch): array
    {
        $names      = $this->triggerNames($sourceTable);
        $trigger    = $this->quoted($names['combined']);
        $table      = $this->quoted($physicalTable);
        $change     = $this->quoted($this->changeTable());
        $source     = $this->literal($sourceTable);
        $operations = $this->operations();
        $events     = array();
        foreach($operations as $operation) $events[] = array('I' => 'INSERT', 'U' => 'UPDATE', 'D' => 'DELETE')[$operation];

        $body = array();
        $index = 0;
        foreach($operations as $operation)
        {
            $condition = array('I' => 'INSERTING', 'U' => 'UPDATING', 'D' => 'DELETING')[$operation];
            $row       = $operation === 'U' ? 'NEW' : 'OLD';
            $prefix    = $index++ === 0 ? 'IF' : 'ELSIF';
            $body[] = "{$prefix} {$condition} THEN INSERT INTO {$change} (\"captureEpoch\",\"sourceTable\",\"sourceID\",\"operation\",\"createdAt\") " .
                "VALUES ({$captureEpoch},{$source},:{$row}.\"id\",'{$operation}',SYSDATE);";
        }

        return array(
            "CREATE OR REPLACE TRIGGER {$trigger} AFTER " . implode(' OR ', $events) . " ON {$table} FOR EACH ROW BEGIN " . implode(' ', $body) . " END IF; END;",
        );
    }

    public function dropStatements(string $sourceTable, string $physicalTable): array
    {
        $names = $this->triggerNames($sourceTable);
        return array("DROP TRIGGER IF EXISTS " . $this->quoted($names['combined']));
    }

    public function inspectSql(string $physicalTable): string
    {
        $table = $this->literal($this->identifier($physicalTable));
        return "SELECT TRIGGER_NAME AS trigger_name FROM ALL_TRIGGERS WHERE OWNER = USER AND TABLE_NAME = {$table}";
    }

    public function permissionGuidance(string $physicalTable): array
    {
        $table  = strtoupper($physicalTable);
        $change = strtoupper($this->changeTable());
        return array(
            'summary' => '需要给 Provisioner 授予 CREATE TRIGGER、目标表 SELECT 和变更表 DML 权限。',
            'sql' => array(
                'GRANT CREATE TRIGGER TO "ZENTAO_OLAP_PROVISIONER";',
                "GRANT SELECT ON \"{$table}\" TO \"ZENTAO_OLAP_PROVISIONER\";",
                "GRANT INSERT, SELECT, UPDATE, DELETE ON \"{$change}\" TO \"ZENTAO_OLAP_PROVISIONER\";",
            ),
        );
    }
}
