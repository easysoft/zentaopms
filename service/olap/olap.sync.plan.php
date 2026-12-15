<?php
/**
 * OLAP 增量同步计划。
 */
class olapSyncPlan
{
    /**
     * 生成候选查询。
     *
     * @param  string      $table
     * @param  string|null $physicalTable
     * @access public
     * @return array|null
     */
    public static function candidateQueries(string $table, ?string $physicalTable = null): ?array
    {
        $spec = self::spec($table);
        $primaryKey  = self::identifier($spec['idWatermark']);
        $quotedTable = self::identifier($physicalTable ?? $table);
        $newRows     = "SELECT `{$primaryKey}` FROM `{$quotedTable}` WHERE `{$primaryKey}` > :watermarkID";
        return array('newRows' => $newRows);
    }

    /**
     * 生成新增 ID 查询。
     *
     * @param  string      $table
     * @param  int         $watermarkID
     * @param  string|null $physicalTable
     * @access public
     * @return string
     */
    public static function newRowsQuery(string $table, int $watermarkID, ?string $physicalTable = null, ?int $maxID = null): string
    {
        $queries = self::candidateQueries($table, $physicalTable);
        if($queries === null) throw new InvalidArgumentException("OLAP table {$table} does not use incremental sync");
        $sql = str_replace(':watermarkID', (string)$watermarkID, $queries['newRows']);
        if($maxID !== null && $maxID > 0) $sql .= ' AND `id` <= ' . $maxID;
        return $sql;
    }

    /**
     * 计算主键所在 bucket。
     *
     * @param  string $table
     * @param  int    $id
     * @access public
     * @return int
     */
    public static function bucketOf(string $table, int $id): int
    {
        $spec = self::spec($table);
        return intdiv($id, (int)$spec['bucketSize']);
    }

    /**
     * 将 ID 归并为 bucket => ids。
     *
     * @param  string $table
     * @param  array  $ids
     * @access public
     * @return array
     */
    public static function bucketsFor(string $table, array $ids): array
    {
        $buckets = array();
        foreach($ids as $id) $buckets[self::bucketOf($table, (int)$id)][] = (int)$id;
        ksort($buckets);
        return $buckets;
    }

    /**
     * 获取 bucket 的半开 ID 区间。
     *
     * @param  string $table
     * @param  int    $bucket
     * @access public
     * @return array
     */
    public static function bucketRange(string $table, int $bucket): array
    {
        $spec = self::spec($table);
        if($bucket < 0) throw new InvalidArgumentException('invalid OLAP bucket');
        $size = (int)$spec['bucketSize'];
        return array('start' => $bucket * $size, 'end' => ($bucket + 1) * $size);
    }

    private static function spec(string $table): array
    {
        $spec = olapSyncConfig::resolved($table);
        if($spec === null) throw new InvalidArgumentException("unknown OLAP source table: {$table}");
        return $spec;
    }

    private static function identifier(string $identifier): string
    {
        if(!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $identifier)) throw new InvalidArgumentException('invalid OLAP SQL identifier');
        return $identifier;
    }

}
