<?php
/**
 * OLAP 业务库查询超时设置。
 */
class olapDatabaseGuard
{
    /**
     * 为当前业务库连接应用查询超时。
     *
     * 返回值可传给 restore() 恢复连接原有超时；连接不支持时返回 null。
     * 同步运行在 cron 常驻进程的共享连接上，调用方必须在 finally 中恢复，
     * 避免后续任务继承同步专用的超时。
     *
     * @param  object|null $dao
     * @param  int|null    $timeoutSeconds
     * @access public
     * @return array|null
     */
    public static function apply(?object $dao, ?int $timeoutSeconds = null): ?array
    {
        $connection = self::connection($dao);
        if($connection === null) return null;

        $timeoutSeconds = $timeoutSeconds === null ? olapConfig::syncQueryTimeout() : (int)$timeoutSeconds;
        $timeoutSeconds = max(1, $timeoutSeconds);
        $driver = self::driver($connection);
        if($driver === '') return null;

        foreach(self::variables($driver) as $variable => $unit)
        {
            $previous = self::read($connection, $driver, $variable);
            if($previous === null) continue;
            try
            {
                $connection->exec(self::assignment($driver, $variable, $unit === 'ms' ? $timeoutSeconds * 1000 : $timeoutSeconds));
                return array('driver' => $driver, 'variable' => $variable, 'value' => $previous);
            }
            catch(Throwable $e)
            {
                /* Try the next driver-compatible variable. */
            }
        }
        return null;
    }

    /**
     * 恢复 apply() 之前的连接超时。
     *
     * @param  object|null $dao
     * @param  array|null  $previous
     * @access public
     * @return void
     */
    public static function restore(?object $dao, ?array $previous): void
    {
        if($previous === null) return;
        $connection = self::connection($dao);
        if($connection === null) return;

        $driver   = (string)($previous['driver'] ?? '');
        $variable = (string)($previous['variable'] ?? '');
        if(!isset(self::variables($driver)[$variable])) return;
        try
        {
            $connection->exec(self::assignment($driver, $variable, $previous['value']));
        }
        catch(Throwable $e)
        {
            /* Restoring is best effort; the connection keeps working either way. */
        }
    }

    /**
     * 返回驱动对应的超时语句候选。
     *
     * @param  string $driver
     * @param  int    $timeoutSeconds
     * @access public
     * @return array
     */
    public static function statements(string $driver, int $timeoutSeconds): array
    {
        $timeoutSeconds = max(1, $timeoutSeconds);
        $statements = array();
        foreach(self::variables($driver) as $variable => $unit)
        {
            $statements[] = self::assignment($driver, $variable, $unit === 'ms' ? $timeoutSeconds * 1000 : $timeoutSeconds);
        }
        return $statements;
    }

    /**
     * 超时变量及其单位。MySQL 用 max_execution_time（毫秒），MariaDB 用 max_statement_time（秒）。
     */
    private static function variables(string $driver): array
    {
        if($driver === 'mysql') return array('max_execution_time' => 'ms', 'max_statement_time' => 's');
        if($driver === 'pgsql') return array('statement_timeout' => 'ms');
        return array();
    }

    private static function assignment(string $driver, string $variable, mixed $value): string
    {
        if($driver === 'pgsql')
        {
            $value = trim((string)$value);
            if(ctype_digit($value)) return 'SET ' . $variable . ' = ' . $value;
            if(!preg_match('/^[0-9]+(?:\.[0-9]+)?\s*(?:ms|s|min|h|d)$/', $value)) $value = '0';
            return 'SET ' . $variable . " = '" . $value . "'";
        }
        return 'SET SESSION ' . $variable . ' = ' . (is_numeric($value) ? $value + 0 : 0);
    }

    private static function read(PDO $connection, string $driver, string $variable): mixed
    {
        try
        {
            $sql = $driver === 'pgsql' ? 'SHOW ' . $variable : 'SELECT @@SESSION.' . $variable . ' AS value';
            $statement = $connection->query($sql);
            if($statement === false) return null;
            $value = $statement->fetchColumn();
            $statement->closeCursor();
            return $value === false || $value === null ? null : $value;
        }
        catch(Throwable $e)
        {
            return null;
        }
    }

    private static function connection(?object $dao): ?PDO
    {
        if(!is_object($dao) || !property_exists($dao, 'dbh')) return null;
        return $dao->dbh instanceof PDO ? $dao->dbh : null;
    }

    private static function driver(PDO $connection): string
    {
        try
        {
            return strtolower((string)$connection->getAttribute(PDO::ATTR_DRIVER_NAME));
        }
        catch(Throwable $e)
        {
            return '';
        }
    }
}
