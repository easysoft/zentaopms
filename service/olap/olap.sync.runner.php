<?php
/**
 * OLAP 同步运行器。
 */
require_once __DIR__ . DIRECTORY_SEPARATOR . 'olap.database.guard.php';

class olapSyncRunner
{
    private ?object $dao;
    private olapSyncState $state;
    private olapSyncService $service;
    private $clock;
    private $heartbeat;
    private string $tablePrefix;

    /* 当前表同步期间复用的数据库时间。*/
    private ?string $databaseNowCache = null;

    /* 增量窗口使用的业务写入时钟。*/
    private $businessClock;

    /* 当前表同步期间复用的业务时间。*/
    private ?string $businessNowCache = null;

    /**
     * @param callable|null $clock         数据库时钟，用于到期判断，跨节点一致。
     * @param callable|null $businessClock 业务写入时钟，用于增量窗口，与业务表的 createdDate/editedDate/deletedDate 同时区。
     */
    public function __construct(?object $dao = null, ?olapSyncState $state = null, ?olapSyncService $service = null, ?callable $clock = null, ?string $tablePrefix = null, ?callable $heartbeat = null, ?callable $businessClock = null)
    {
        $this->dao = $dao;
        if(is_object($this->dao) && property_exists($this->dao, 'slaveDBH')) $this->dao->slaveDBH = false;
        $this->state       = $state ?? new olapSyncState($dao);
        $this->service     = $service ?? new olapSyncService($dao, null, null, $tablePrefix);
        $this->clock       = $clock ?? fn(): string => $this->databaseNow();
        $this->heartbeat   = $heartbeat;
        $this->tablePrefix = $tablePrefix ?: 'zt_';
        $this->businessClock = $businessClock;
    }

    /**
     * 运行到期表。
     *
     * @param  string     $owner
     * @param  array|null $tables
     * @param  bool       $force
     * @access public
     * @return array
     */
    public function runDue(string $owner, ?array $tables = null, bool $force = false): array
    {
        $tables = $tables ?: array_keys(olapSyncConfig::all()['tables']);
        $result = array();
        foreach($tables as $table)
        {
            $table = (string)$table;
            if(olapSyncConfig::resolved($table) === null)
            {
                $result[$table] = array('status' => 'failed', 'error' => 'unknown_table');
                continue;
            }
            $result[$table] = $this->runTable($table, $owner, $force, false);
        }
        return $result;
    }

    /**
     * 获取当前到期的同步表。
     *
     * @param  array|null $tables
     * @access public
     * @return array
     */
    public function dueTables(?array $tables = null): array
    {
        $tables = $tables ?: array_keys(olapSyncConfig::all()['tables']);
        $due    = array();
        foreach($tables as $table)
        {
            $table = (string)$table;
            $this->databaseNowCache = null;
            $this->businessNowCache = null;
            $spec  = olapSyncConfig::resolved($table);
            if($spec === null) continue;

            $before        = $this->state->get($table);
            $modeChanged   = $before !== null && (string)($before->syncMode ?? '') !== (string)$spec['mode'];
            $schemaChanged = $before !== null && !empty($spec['schemaHash']) && (string)($before->schemaHash ?? '') !== (string)$spec['schemaHash'];
            if($before === null || $modeChanged || $schemaChanged || $this->legacyState($before) || $this->due($before, $spec)) $due[] = $table;
        }
        return $due;
    }

    /**
     * 强制完整重建。
     *
     * @param  string $owner
     * @param  array  $tables
     * @access public
     * @return array
     */
    public function rebuild(string $owner, array $tables = array()): array
    {
        $tables = $tables ?: array_keys(olapSyncConfig::all()['tables']);
        $result = array();
        foreach($tables as $table)
        {
            $table = (string)$table;
            if(olapSyncConfig::resolved($table) === null)
            {
                $result[$table] = array('status' => 'failed', 'error' => 'unknown_table');
                continue;
            }
            $result[$table] = $this->runTable($table, $owner, true, true);
        }
        return $result;
    }

    private function runTable(string $table, string $owner, bool $force, bool $rebuild, bool $recovering = false): array
    {
        if($this->dao === null) return array('status' => 'failed', 'error' => 'olap_source_dao_unavailable');
        if($recovering) return $this->runTableGuarded($table, $owner, $force, $rebuild, $recovering);

        $timeout = olapDatabaseGuard::apply($this->dao);
        try
        {
            return $this->runTableGuarded($table, $owner, $force, $rebuild, $recovering);
        }
        finally
        {
            olapDatabaseGuard::restore($this->dao, $timeout);
        }
    }

    private function runTableGuarded(string $table, string $owner, bool $force, bool $rebuild, bool $recovering): array
    {
        $this->databaseNowCache = null;
        $this->businessNowCache = null;
        $spec = olapSyncConfig::resolved($table);
        if($spec === null) return array('status' => 'failed', 'error' => 'unknown_table');

        $before = $this->state->get($table);
        $modeChanged   = $before !== null && (string)($before->syncMode ?? '') !== (string)$spec['mode'];
        $schemaChanged = $before !== null && !empty($spec['schemaHash']) && (string)($before->schemaHash ?? '') !== (string)$spec['schemaHash'];
        $schemaChanged = $schemaChanged || $modeChanged || $this->legacyState($before);
        if(!$force && !$modeChanged && !$schemaChanged && $before !== null && !$this->due($before, $spec)) return array('status' => 'skipped', 'reason' => 'not_due');

        $row = $this->state->acquire($table, $owner);
        if($row === null) return array('status' => 'skipped', 'reason' => 'locked');

        try
        {
            $this->heartbeatTable($table);
            if($modeChanged)
            {
                if(!$this->service->unpublish($table)) throw new RuntimeException($this->service->lastError() ?: 'olap_unpublish_failed');
                $row = $this->state->resetForModeChange($row);
                if($row === null) throw new RuntimeException('olap_sync_lease_lost');
            }

            if(!empty($spec['optional']) && !$this->service->tableExists($table))
            {
                $syncID    = $this->batchID($table, 'snapshot', (int)($row->activeGeneration ?? 0));
                $published = $this->service->publishEmptySnapshot($table, (int)($row->activeGeneration ?? 0), $syncID);
                if($published === false) throw new RuntimeException($this->service->lastError() ?: 'olap_publish_failed');
                return $this->complete($row, $published, 0, null, 0, true, $spec);
            }

            $initial = empty($row->lastSuccessAt);
            $rebuild = $rebuild || $schemaChanged;
            if($rebuild)
            {
                if($spec['mode'] === 'snapshot')
                {
                    $published = $this->service->publishSnapshot($table, (int)$row->activeGeneration, $this->batchID($table, 'snapshot', (int)$row->activeGeneration));
                    if($published === false) throw new RuntimeException($this->service->lastError() ?: 'olap_publish_failed');
                    return $this->complete($row, $published, 0, null, 0, true, $spec);
                }
                if($spec['mode'] === 'append')
                {
                    $safeTime = $this->businessNow();
                    $maxID    = $this->maxID($table, $spec['primaryKey']);
                    $published = $this->service->publishFullSnapshot($table, (int)$row->activeGeneration, $this->batchID($table, 'reconcile', (int)$row->activeGeneration), $maxID, $safeTime);
                    if($published === false) throw new RuntimeException($this->service->lastError() ?: 'olap_publish_failed');
                    return $this->complete($row, $published, $maxID, $safeTime, $published['rowsExported'] ?? 0, true, $spec);
                }
                $safeTime = $this->businessNow();
                $full     = true;
            }

            switch($spec['mode'])
            {
                case 'snapshot':
                    $published = $this->service->publishSnapshot($table, (int)$row->activeGeneration, $this->batchID($table, 'snapshot', (int)$row->activeGeneration));
                    if($published === false) throw new RuntimeException($this->service->lastError() ?: 'olap_publish_failed');
                    return $this->complete($row, $published, 0, null, 0, true, $spec);
                case 'append':
                    return $this->runAppend($table, $spec, $row, $initial, $rebuild);
                case 'rewrite':
                    $safeTime = $safeTime ?? $this->businessNow();
                    return $this->runRewrite($table, $spec, $row, $initial, $full ?? false, $safeTime);
            }
            throw new RuntimeException('unsupported_sync_mode');
        }
        catch(Throwable $e)
        {
            if(!$recovering && $this->service->generationMismatch())
            {
                $recovered = $this->recoverGenerationMismatch($table, $owner);
                if($recovered !== null) return $recovered;
            }

            $message = $e->getMessage();
            $code    = preg_match('/^([a-z0-9_]{1,64})(?::|$)/', $message, $matches) ? $matches[1] : 'olap_sync_failed';
            $this->state->fail($row, $code, $message);
            return array('status' => 'failed', 'error' => $code, 'message' => $message);
        }
    }

    /**
     * 仅重置并重建发生 generation 不一致的单表。
     *
     * @param  string $table
     * @param  string $owner
     * @access private
     * @return array|null
     */
    private function recoverGenerationMismatch(string $table, string $owner): ?array
    {
        $current = $this->state->get($table);
        if($current === null || (string)($current->leaseOwner ?? '') !== $owner) return null;

        try
        {
            if(!$this->service->unpublish($table)) throw new RuntimeException('olap_generation_recovery_unpublish_failed: ' . $this->service->lastError());
            $current = $this->state->resetForRebuild($current);
            if($current === null) throw new RuntimeException('olap_sync_lease_lost');

            $result = $this->runTable($table, $owner, true, true, true);
            $result['recovery'] = 'generation_mismatch';
            return $result;
        }
        catch(Throwable $e)
        {
            $message = $e->getMessage();
            $code    = preg_match('/^([a-z0-9_]{1,64})(?::|$)/', $message, $matches) ? $matches[1] : 'olap_generation_recovery_failed';
            $latest  = $this->state->get($table);
            if($latest !== null && (string)($latest->leaseOwner ?? '') === $owner) $this->state->fail($latest, $code, $message);
            return array('status' => 'failed', 'error' => $code, 'message' => $message, 'recovery' => 'generation_mismatch');
        }
    }

    private function runAppend(string $table, array $spec, object $row, bool $initial, bool $forceFull): array
    {
        if($initial || $forceFull || $this->fullReconcileDue($row, $spec))
        {
            $safeTime = $this->businessNow();
            $maxID    = $this->maxID($table, $spec['primaryKey']);
            $published = $this->service->publishFullSnapshot($table, (int)$row->activeGeneration, $this->batchID($table, 'reconcile', (int)$row->activeGeneration), $maxID, $safeTime);
            if($published === false) throw new RuntimeException($this->service->lastError() ?: 'olap_publish_failed');
            return $this->complete($row, $published, $maxID, $safeTime, $published['rowsExported'] ?? 0, true, $spec);
        }

        $maxID = $this->maxID($table, $spec['primaryKey']);
        if($maxID <= (int)$row->watermarkID) return $this->complete($row, null, (int)$row->watermarkID, $row->watermarkTime, 0, false, $spec);

        $published = $this->service->publishAppend($table, (int)$row->activeGeneration, (int)$row->watermarkID, $row->watermarkTime, $this->batchID($table, 'append', (int)$row->activeGeneration));
        if($published === false) throw new RuntimeException($this->service->lastError() ?: 'olap_publish_failed');
        $nextWatermark = (int)($published['manifest']['watermarkID'] ?? $maxID);
        return $this->complete($row, $published, max((int)$row->watermarkID, $nextWatermark), $row->watermarkTime, $published['rowsExported'] ?? 0, false, $spec);
    }

    private function runRewrite(string $table, array $spec, object $row, bool $initial, bool $forceFull, string $safeTime): array
    {
        $full   = $initial || $forceFull || $this->fullReconcileDue($row, $spec);
        $rows   = 0;
        $maxID  = (int)$row->watermarkID;
        $safeID = $this->maxID($table, $spec['idWatermark']);
        $buckets = array();
        if($full)
        {
            $maxID = $this->maxID($table, $spec['primaryKey']);
            $lastBucket = $maxID > 0 ? intdiv($maxID, (int)$spec['bucketSize']) : 0;
            $buckets = range(0, $lastBucket);
        }
        else
        {
            $windowStart = $this->windowStart((string)$row->watermarkTime, (int)$spec['overlapSeconds']);
            $newRowsQuery = olapSyncPlan::newRowsQuery($table, (int)$row->watermarkID, $this->physicalTable($table));
            if($safeID > 0) $newRowsQuery .= ' AND `' . $spec['idWatermark'] . '` <= ' . $safeID;
            $this->collectBuckets(
                $table,
                $newRowsQuery,
                (int)$spec['bucketSize'],
                $buckets
            );
            $this->collectBuckets(
                $table,
                olapSyncPlan::changedRowsQuery($table, $windowStart, $safeTime, $this->physicalTable($table)),
                (int)$spec['bucketSize'],
                $buckets
            );
            $buckets = array_keys($buckets);
            sort($buckets);
            $maxID = max($maxID, $safeID);
        }

        foreach($buckets as $bucket)
        {
            $syncID = $this->batchID($table, $full ? 'reconcile' : 'rewrite', (int)$row->activeGeneration, $bucket);
            $this->heartbeatTable($table);
            $published = $this->service->publishRewrite($table, $bucket, (int)$row->activeGeneration, $full ? $maxID : (int)$row->watermarkID, $full ? $safeTime : $row->watermarkTime, $syncID);
            if($published === false) throw new RuntimeException($this->service->lastError() ?: 'olap_publish_failed');
            $nextGeneration = (int)($published['manifest']['generation'] ?? 0);
            if($nextGeneration <= (int)$row->activeGeneration) throw new RuntimeException('olap_generation_invalid');
            $row = $this->state->progress($row, $nextGeneration);
            if($row === null) throw new RuntimeException('olap_sync_lease_lost');
            $rows += (int)($published['rowsExported'] ?? 0);
        }
        return $this->complete($row, null, $maxID, $safeTime, $rows, $full, $spec);
    }

    private function complete(object $row, ?array $published, int $watermarkID, ?string $watermarkTime, int $rows, bool $full = false, ?array $spec = null): array
    {
        $generation = $published === null ? (int)($row->activeGeneration ?? 0) : (int)($published['manifest']['generation'] ?? 0);
        if($generation <= 0) throw new RuntimeException('olap_generation_invalid');
        if(!$this->state->success($row, $generation, $watermarkID, $watermarkTime, $full, $spec)) throw new RuntimeException('olap_sync_state_update_failed');
        return array('status' => 'success', 'generation' => $generation, 'watermarkID' => $watermarkID, 'rows' => $rows);
    }

    /**
     * 旧版本状态行的 watermarkTime 按 UTC 语义写入，需要一次全量对账修正。
     */
    private function legacyState(?object $row): bool
    {
        return $row !== null && !empty($row->lastSuccessAt) && (int)($row->schemaVersion ?? 1) < olapSyncState::STATE_VERSION;
    }

    private function due(object $row, array $spec): bool
    {
        if(empty($row->lastSuccessAt)) return true;
        return $this->timestamp($this->now()) - $this->timestamp((string)$row->lastSuccessAt) >= (int)$spec['syncInterval'];
    }

    private function fullReconcileDue(object $row, array $spec): bool
    {
        if(empty($row->lastFullAt)) return true;
        return $this->timestamp($this->now()) - $this->timestamp((string)$row->lastFullAt) >= (int)$spec['fullReconcileInterval'];
    }

    private function databaseNow(): string
    {
        if($this->databaseNowCache !== null) return $this->databaseNowCache;
        $statement = $this->dao->query('SELECT CURRENT_TIMESTAMP AS server_time');
        $row = $statement === false ? false : $statement->fetch(PDO::FETCH_ASSOC);
        if(!is_array($row) || empty($row['server_time'])) throw new RuntimeException('olap_database_time_failed');
        $this->databaseNowCache = (string)$row['server_time'];
        return $this->databaseNowCache;
    }

    /**
     * 增量窗口的安全时间。
     *
     * 业务表的时间字段由 PHP 按应用时区写入，数据库会话时区可能不同，
     * 因此窗口上界必须与写入同源：默认取数据库 UTC 时间换算到应用时区，
     * 既保证跨节点一致，又与业务字段可比。
     */
    private function businessNow(): string
    {
        if($this->businessNowCache !== null) return $this->businessNowCache;
        if(is_callable($this->businessClock))
        {
            $value = call_user_func($this->businessClock);
            $this->businessNowCache = is_int($value) ? date('Y-m-d H:i:s', $value) : (string)$value;
            return $this->businessNowCache;
        }

        $driver = 'mysql';
        $connection = property_exists($this->dao, 'dbh') ? $this->dao->dbh : null;
        if($connection instanceof PDO)
        {
            try
            {
                $driver = strtolower((string)$connection->getAttribute(PDO::ATTR_DRIVER_NAME));
            }
            catch(Throwable $e)
            {
            }
        }
        $sql = $driver === 'pgsql'
            ? "SELECT to_char(now() AT TIME ZONE 'UTC', 'YYYY-MM-DD HH24:MI:SS') AS utc_time"
            : 'SELECT UTC_TIMESTAMP() AS utc_time';
        $statement = $this->dao->query($sql);
        $row = $statement === false ? false : $statement->fetch(PDO::FETCH_ASSOC);
        if(!is_array($row) || empty($row['utc_time'])) throw new RuntimeException('olap_database_time_failed');

        $utc = new DateTimeImmutable((string)$row['utc_time'], new DateTimeZone('UTC'));
        $this->businessNowCache = $utc->setTimezone(new DateTimeZone(date_default_timezone_get()))->format('Y-m-d H:i:s');
        return $this->businessNowCache;
    }

    private function maxID(string $table, string $primaryKey): int
    {
        $this->heartbeatTable($table);
        $statement = $this->dao->query('SELECT MAX(`' . $primaryKey . '`) AS max_id FROM `' . $this->physicalTable($table) . '`');
        $row = $statement === false ? false : $statement->fetch(PDO::FETCH_ASSOC);
        if(!is_array($row)) throw new RuntimeException('olap_max_id_query_failed');
        return (int)($row['max_id'] ?? 0);
    }

    private function collectBuckets(string $table, string $sql, int $bucketSize, array &$buckets): void
    {
        if($bucketSize <= 0) throw new RuntimeException('olap_bucket_size_invalid');
        $this->heartbeatTable($table);

        $connection = property_exists($this->dao, 'dbh') ? $this->dao->dbh : null;
        $buffered   = null;
        $statement  = null;
        try
        {
            if($connection instanceof PDO && $connection->getAttribute(PDO::ATTR_DRIVER_NAME) === 'mysql')
            {
                try
                {
                    $buffered = $connection->getAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY);
                    $connection->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, true);
                }
                catch(Throwable $e)
                {
                    $buffered = null;
                }
            }

            $statement = $this->dao->query($sql);
            if($statement === false) throw new RuntimeException('olap_candidate_query_failed');
            $fetched = 0;
            while($row = $statement->fetch(PDO::FETCH_ASSOC))
            {
                $id = (int)reset($row);
                if($id >= 0) $buckets[intdiv($id, $bucketSize)] = true;
                if(++$fetched % 10000 === 0) $this->heartbeatTable($table);
            }
        }
        finally
        {
            try
            {
                if($statement !== null && method_exists($statement, 'closeCursor')) $statement->closeCursor();
                if($buffered !== null) $connection->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, $buffered);
            }
            catch(Throwable $e)
            {
            }
        }
    }

    private function heartbeatTable(string $table): void
    {
        if(!is_callable($this->heartbeat)) return;
        if(call_user_func($this->heartbeat, $table) === false) throw new RuntimeException('olap_sync_lease_lost');
    }

    private function windowStart(string $watermarkTime, int $seconds): string
    {
        if($watermarkTime === '') throw new RuntimeException('olap_watermark_time_missing');
        $watermark = new DateTimeImmutable($watermarkTime, new DateTimeZone('UTC'));
        return $watermark->modify('-' . max(0, $seconds) . ' seconds')->format('Y-m-d H:i:s');
    }

    private function now(): string
    {
        $value = call_user_func($this->clock);
        return is_int($value) ? gmdate('Y-m-d H:i:s', $value) : (string)$value;
    }

    private function timestamp(string $value): int
    {
        try
        {
            return (new DateTimeImmutable($value, new DateTimeZone('UTC')))->getTimestamp();
        }
        catch(Throwable $e)
        {
            throw new RuntimeException('olap_database_time_invalid');
        }
    }

    private function physicalTable(string $table): string
    {
        return str_starts_with($table, 'zt_') ? $this->tablePrefix . substr($table, 3) : $table;
    }

    private function quote(string $value): string
    {
        if(is_object($this->dao) && method_exists($this->dao, 'quote')) return $this->dao->quote($value);
        return "'" . str_replace("'", "''", $value) . "'";
    }

    private function batchID(string $table, string $kind, int $generation, ?int $bucket = null): string
    {
        return $table . '-g' . $generation . '-' . $kind . ($bucket === null ? '' : '-b' . $bucket);
    }
}
