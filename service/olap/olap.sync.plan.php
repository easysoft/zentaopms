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
        if($spec['mode'] === 'snapshot') return null;

        $primaryKey  = self::identifier($spec['idWatermark']);
        $quotedTable = self::identifier($physicalTable ?? $table);
        $newRows     = "SELECT `{$primaryKey}` FROM `{$quotedTable}` WHERE `{$primaryKey}` > :watermarkID";
        if($spec['mode'] === 'append') return array('newRows' => $newRows, 'changedRows' => '');

        $timeWatermark = self::identifier($spec['timeWatermark']);
        return array(
            'newRows'     => $newRows,
            'changedRows' => "SELECT `{$primaryKey}` FROM `{$quotedTable}` WHERE `{$timeWatermark}` >= :windowStart AND `{$timeWatermark}` < :safeTime",
        );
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
    public static function newRowsQuery(string $table, int $watermarkID, ?string $physicalTable = null): string
    {
        $queries = self::candidateQueries($table, $physicalTable);
        if($queries === null) throw new InvalidArgumentException("OLAP table {$table} does not use incremental sync");
        return str_replace(':watermarkID', (string)$watermarkID, $queries['newRows']);
    }

    /**
     * 生成变化时间窗口查询。
     *
     * @param  string      $table
     * @param  string      $windowStart
     * @param  string      $safeTime
     * @param  string|null $physicalTable
     * @access public
     * @return string
     */
    public static function changedRowsQuery(string $table, string $windowStart, string $safeTime, ?string $physicalTable = null): string
    {
        $queries = self::candidateQueries($table, $physicalTable);
        if($queries === null || $queries['changedRows'] === '') throw new InvalidArgumentException("OLAP table {$table} does not track changed rows");
        return str_replace(
            array(':windowStart', ':safeTime'),
            array("'" . self::datetimeLiteral($windowStart) . "'", "'" . self::datetimeLiteral($safeTime) . "'"),
            $queries['changedRows']
        );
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
        if($spec['mode'] !== 'rewrite') throw new InvalidArgumentException("OLAP table {$table} does not use rewrite mode");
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
        if($bucket < 0 || $spec['mode'] !== 'rewrite') throw new InvalidArgumentException('invalid OLAP bucket');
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

    private static function datetimeLiteral(string $value): string
    {
        if(!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $value)) throw new InvalidArgumentException('invalid OLAP watermark time');
        return $value;
    }
}
