<?php
/**
 * OLAP 变更队列读取器。
 */
class olapChangeReader
{
    private ?object $dao;
    private string $tablePrefix;
    private ?olapEngineState $engineState;

    public function __construct(?object $dao = null, string $tablePrefix = 'zt_', ?olapEngineState $engineState = null)
    {
        $this->dao         = $dao;
        $this->tablePrefix = $tablePrefix === '' ? 'zt_' : $tablePrefix;
        $this->engineState = $engineState ?? ($dao === null ? null : new olapEngineState($dao));
    }

    public function epoch(): int
    {
        return $this->engineState === null ? 0 : $this->engineState->captureEpoch();
    }

    /**
     * 读取一张表待处理的变更。
     *
     * @param  string $table
     * @param  int    $epoch
     * @param  int    $limit
     * @access public
     * @return array
     */
    public function pending(string $table, int $epoch, int $limit = 10000): array
    {
        if($this->dao === null || $epoch <= 0) return array();
        $limit = max(1, min(50000, $limit));
        $changeTable = $this->identifier($this->tablePrefix . 'olapchange');
        $table       = $this->value($table);
        $sql = "SELECT `id`,`sourceID`,`operation` FROM `{$changeTable}` " .
            "WHERE `captureEpoch` = {$epoch} AND `sourceTable` = {$table} " .
            "ORDER BY `id` ASC LIMIT {$limit}";
        $statement = $this->dao->query($sql);
        if($statement === false) return array();
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * 标记一批变更已完成。
     *
     * @param  array $ids
     * @param  int   $epoch
     * @access public
     * @return bool
     */
    public function ack(array $ids, int $epoch): bool
    {
        if($this->dao === null || $epoch <= 0 || empty($ids)) return true;
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), static fn(int $id): bool => $id > 0)));
        if(empty($ids)) return true;

        $changeTable = $this->identifier($this->tablePrefix . 'olapchange');
        foreach(array_chunk($ids, 500) as $chunk)
        {
            $this->dao->delete()->from('`' . $changeTable . '`')
                ->where('captureEpoch')->eq($epoch)
                ->andWhere('id')->in($chunk)
                ->exec();
            if(dao::isError()) return false;
        }
        return true;
    }

    /**
     * 队列积压量。
     *
     * @param  int $epoch
     * @access public
     * @return int
     */
    public function backlog(int $epoch): int
    {
        if($this->dao === null || $epoch <= 0) return 0;
        $changeTable = $this->identifier($this->tablePrefix . 'olapchange');
        $row = $this->dao->query("SELECT COUNT(*) AS total FROM `{$changeTable}` WHERE `captureEpoch` = {$epoch}")->fetch(PDO::FETCH_ASSOC);
        return is_array($row) ? (int)($row['total'] ?? 0) : 0;
    }

    /**
     * 获取当前采集周期的队列统计。
     *
     * @param  int $epoch
     * @access public
     * @return array
     */
    public function stats(int $epoch): array
    {
        $summary = array(
            'pending' => 0,
            'oldest'  => '',
        );
        if($this->dao === null || $epoch <= 0) return $summary;

        $changeTable = $this->identifier($this->tablePrefix . 'olapchange');
        $statement = $this->dao->query(
            "SELECT COUNT(*) AS `total`, MIN(`id`) AS `oldestID` FROM `{$changeTable}` WHERE `captureEpoch` = {$epoch}"
        );
        if($statement === false) return $summary;

        $row      = $statement->fetch(PDO::FETCH_ASSOC);
        $oldestID = is_array($row) ? (int)($row['oldestID'] ?? $row['oldestid'] ?? 0) : 0;
        $summary['pending'] = is_array($row) ? (int)($row['total'] ?? 0) : 0;
        if($oldestID > 0)
        {
            $row = $this->dao->query(
                "SELECT `createdAt` FROM `{$changeTable}` WHERE `id` = {$oldestID}"
            )->fetch(PDO::FETCH_ASSOC);
            $summary['oldest'] = is_array($row) ? (string)($row['createdAt'] ?? $row['createdat'] ?? '') : '';
        }
        return $summary;
    }

    /**
     * 在全部触发器确认拆除后清理整张变更队列。
     *
     * @access public
     * @return bool
     */
    public function purgeAll(): bool
    {
        if($this->dao === null) return false;
        $changeTable = $this->identifier($this->tablePrefix . 'olapchange');
        $statement = $this->dao->query("SELECT 1 AS `found` FROM `{$changeTable}` LIMIT 1");
        if($statement === false) return false;
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        if(!is_array($row)) return true;
        $this->dao->delete()->from('`' . $changeTable . '`')->where('1=1')->exec();
        return !dao::isError();
    }

    private function identifier(string $value): string
    {
        if(!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $value)) throw new InvalidArgumentException('invalid OLAP change table identifier');
        return $value;
    }

    private function value(string $value): string
    {
        return "'" . str_replace("'", "''", $value) . "'";
    }
}
