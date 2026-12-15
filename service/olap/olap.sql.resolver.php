<?php
/**
 * BI 对象 SQL 引擎选择器。
 */
class olapSqlResolver
{
    /**
     * 从对象中解析本次查询应使用的 SQL。
     *
     * @param  object $object
     * @param  string $sourceDriver
     * @param  string $tablePrefix
     * @access public
     * @return object
     */
    public static function resolveObject(object $object, string $sourceDriver, string $tablePrefix = 'zt_', ?string $engine = null): object
    {
        $resolved = clone $object;
        $selection = self::resolve((string)($object->sql ?? ''), $object->duckdbSql ?? null, $sourceDriver, $tablePrefix, $engine);

        $resolved->sql                    = $selection->sql;
        $resolved->driver                 = $selection->driver;
        $resolved->olapSourceSql          = $selection->sourceSql;
        $resolved->olapSourceDriver       = $selection->sourceDriver;
        $resolved->olapUsedFallback       = $selection->usedFallback;
        $resolved->olapSelectionReason    = $selection->reason;
        return $resolved;
    }

    /**
     * 选择业务 SQL 或 DuckDB SQL。
     *
     * @param  string      $sql
     * @param  string|null $duckdbSql
     * @param  string      $sourceDriver
     * @param  string      $tablePrefix
     * @access public
     * @return object
     */
    public static function resolve(string $sql, ?string $duckdbSql, string $sourceDriver, string $tablePrefix = 'zt_', ?string $engine = null): object
    {
        $engine    = $engine ?? olapConfig::engine();
        $duckdbSql = trim((string)$duckdbSql);
        $useDuckDB = $engine === 'duckdb';

        if($engine !== 'duckdb')
        {
            $reason = 'business_engine';
        }
        elseif($duckdbSql !== '')
        {
            $reason = 'duckdb_sql';
        }
        else
        {
            $reason = 'source_sql';
        }

        return (object)array(
            'sql'           => $useDuckDB && $duckdbSql !== '' ? $duckdbSql : $sql,
            'driver'        => $useDuckDB ? 'duckdb' : $sourceDriver,
            'sourceSql'     => $sql,
            'sourceDriver'  => $sourceDriver,
            'duckdbSql'     => $duckdbSql,
            'usedFallback'  => false,
            'reason'        => $reason,
        );
    }
}
