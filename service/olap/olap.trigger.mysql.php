<?php
/**
 * MySQL/OceanBase MySQL 触发器方言。
 */
class olapTriggerMysql extends olapTrigger
{
    public function createStatements(string $sourceTable, string $physicalTable, int $captureEpoch): array
    {
        $physicalTable = $this->identifier($physicalTable);
        $changeTable   = $this->identifier($this->changeTable());
        $names         = $this->triggerNames($sourceTable);
        $statements    = $this->dropStatements($sourceTable, $physicalTable);
        $sourceLiteral = $this->literal($sourceTable);

        foreach($this->operations() as $operation)
        {
            $key      = array('I' => 'insert', 'U' => 'update', 'D' => 'delete')[$operation];
            $name     = $this->identifier($names[$key]);
            $event    = array('I' => 'INSERT', 'U' => 'UPDATE', 'D' => 'DELETE')[$operation];
            $row      = $operation === 'U' ? 'NEW' : 'OLD';
            $statements[] = "CREATE TRIGGER `{$name}` AFTER {$event} ON `{$physicalTable}` FOR EACH ROW " .
                "INSERT INTO `{$changeTable}` (`captureEpoch`,`sourceTable`,`sourceID`,`operation`,`createdAt`) " .
                "VALUES ({$captureEpoch},{$sourceLiteral},{$row}.`id`," . $this->literal($operation) . ",NOW())";
        }
        return $statements;
    }

    public function dropStatements(string $sourceTable, string $physicalTable): array
    {
        $statements = array();
        foreach($this->triggerNames($sourceTable) as $kind => $name)
        {
            if(!in_array($kind, array('update', 'delete'), true)) continue;
            $statements[] = "DROP TRIGGER IF EXISTS `" . $this->identifier($name) . "`";
        }
        return $statements;
    }

    public function inspectSql(string $physicalTable): string
    {
        $physicalTable = $this->literal($this->identifier($physicalTable));
        return "SELECT TRIGGER_NAME AS trigger_name FROM INFORMATION_SCHEMA.TRIGGERS " .
            "WHERE TRIGGER_SCHEMA = DATABASE() AND EVENT_OBJECT_TABLE = {$physicalTable}";
    }

    public function permissionGuidance(string $physicalTable): array
    {
        $table = $this->identifier($physicalTable);
        $change = $this->identifier($this->changeTable());
        $db = $this->database === '' ? '<database>' : $this->database;
        return array(
            'summary' => '需要给 Provisioner 授予目标表 TRIGGER 权限、主键 SELECT 权限和变更表 DML 权限。',
            'sql' => array(
                "GRANT TRIGGER ON `{$db}`.`{$table}` TO 'zt_olap_provisioner'@'<provisioner-host>';",
                "GRANT SELECT (`id`) ON `{$db}`.`{$table}` TO 'zt_olap_provisioner'@'<provisioner-host>';",
                "GRANT INSERT, SELECT, UPDATE, DELETE ON `{$db}`.`{$change}` TO 'zt_olap_provisioner'@'<provisioner-host>';",
            ),
        );
    }
}
