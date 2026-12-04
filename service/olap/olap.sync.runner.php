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
    private ?olapChangeReader $changeReader;
    private ?olapEngineState $engineState;
    private ?olapTriggerProvisioner $triggerProvisioner;

    /* 当前表同步期间复用的数据库时间。*/
    private ?string $databaseNowCache = null;

    /**
     * @param callable|null $clock         数据库时钟，用于到期判断，跨节点一致。
     */
    public function __construct(?object $dao = null, ?olapSyncState $state = null, ?olapSyncService $service = null, ?callable $clock = null, ?string $tablePrefix = null, ?callable $heartbeat = null, ?olapChangeReader $changeReader = null, ?olapEngineState $engineState = null, ?olapTriggerProvisioner $triggerProvisioner = null)
    {
        $this->dao = $dao;
        if(is_object($this->dao) && property_exists($this->dao, 'slaveDBH')) $this->dao->slaveDBH = false;
        $this->state       = $state ?? new olapSyncState($dao);
        $this->service     = $service ?? new olapSyncService($dao, null, null, $tablePrefix);
        $this->clock       = $clock ?? fn(): string => $this->databaseNow();
        $this->heartbeat   = $heartbeat;
        $this->tablePrefix = $tablePrefix ?: 'zt_';
        $this->changeReader  = $changeReader;
        $this->engineState   = $engineState;
        $this->triggerProvisioner = $triggerProvisioner;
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
        $cohortMode = $tables === null;
        $tables     = array_values(array_unique(array_map('strval', $tables ?: array_keys(olapSyncConfig::all()['tables']))));
        $due        = array();
        $coreTables = array();
        $coreDue    = false;
        foreach($tables as $table)
        {
            $this->databaseNowCache = null;
            $spec  = olapSyncConfig::resolved($table);
            if($spec === null) continue;

            $before        = $this->state->get($table);
            if(!self::isTableEnabled($before)) continue;
            $schemaChanged = $before !== null && !empty($spec['schemaHash']) && (string)($before->schemaHash ?? '') !== (string)$spec['schemaHash'];
            $policyPending = self::isPolicyPending($before);
            $triggerPending = $before !== null && in_array((string)($before->triggerState ?? 'absent'), array('requested', 'error', 'removing'), true);
            if(($spec['enabledPolicy'] ?? 'core') === 'on_demand' && $before !== null && empty($before->lastSuccessAt) && (string)($before->status ?? 'idle') === 'idle' && !$triggerPending) continue;
            $isCore = ($spec['enabledPolicy'] ?? 'core') === 'core';
            if($cohortMode && $isCore) $coreTables[] = $table;
            if($before === null || $schemaChanged || $policyPending || $this->legacyState($before) || $this->due($before, $spec))
            {
                $due[$table] = true;
                if($cohortMode && $isCore) $coreDue = true;
            }
        }
        if($cohortMode && $coreDue)
        {
            foreach($coreTables as $table) $due[$table] = true;
        }
        return array_values(array_filter($tables, static fn(string $table): bool => isset($due[$table])));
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
        $spec = olapSyncConfig::resolved($table);
        if($spec === null) return array('status' => 'failed', 'error' => 'unknown_table');

        $before = $this->state->get($table);
        if(!self::isTableEnabled($before)) return array('status' => 'skipped', 'reason' => 'disabled');
        $schemaChanged = $before !== null && !empty($spec['schemaHash']) && (string)($before->schemaHash ?? '') !== (string)$spec['schemaHash'];
        $schemaChanged = $schemaChanged || $this->legacyState($before);
        $policyPending = self::isPolicyPending($before);
        if(!$force && !$schemaChanged && !$policyPending && $before !== null && !$this->due($before, $spec)) return array('status' => 'skipped', 'reason' => 'not_due');

        $row = $this->state->acquire($table, $owner);
        if($row === null) return array('status' => 'skipped', 'reason' => 'locked');

        try
        {
            $this->heartbeatTable($table);
            if($this->engineState !== null && !$this->capturePhaseActive()) throw new RuntimeException('olap_capture_phase_inactive');
            if($schemaChanged)
            {
                if(!$this->service->unpublish($table)) throw new RuntimeException($this->service->lastError() ?: 'olap_unpublish_failed');
                $row = $this->state->resetForRebuild($row);
                if($row === null) throw new RuntimeException('olap_sync_lease_lost');
            }

            $captureEpoch = $this->changeReader === null ? 0 : $this->changeReader->epoch();
            if($captureEpoch <= 0) throw new RuntimeException('olap_capture_epoch_invalid');
            if($this->engineState !== null || $this->triggerProvisioner !== null)
            {
                if($this->engineState === null) throw new RuntimeException('olap_engine_state_unavailable');
                if($this->triggerProvisioner === null) throw new RuntimeException('olap_provisioner_unavailable');
                $installedEpoch = 0;
                $triggerNames = json_decode((string)($row->triggerNames ?? ''), true);
                if(is_array($triggerNames)) $installedEpoch = (int)($triggerNames['epoch'] ?? 0);
                if((string)($row->triggerState ?? 'absent') !== 'installed' || $installedEpoch !== $captureEpoch)
                {
                    $provision = $this->triggerProvisioner->install($table, $spec, $captureEpoch);
                    if(($provision['result'] ?? '') !== 'success')
                    {
                        throw new RuntimeException((string)($provision['error'] ?? 'olap_trigger_install_failed') . ': ' . (string)($provision['message'] ?? ''));
                    }
                    $row = $this->state->get($table) ?? $row;
                }
            }

            $initial = empty($row->lastSuccessAt);
            $rebuild = $rebuild || $schemaChanged || $policyPending;
            return $this->runTriggerSync($table, $spec, $row, $initial, $rebuild);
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
            $failureRow = str_starts_with($code, 'olap_provision_') || str_starts_with($code, 'olap_trigger_') ? ($this->state->get($table) ?? $row) : $row;
            if($failureRow === null) $failureRow = $this->state->get($table);
            if($failureRow !== null) $this->state->fail($failureRow, $code, $message);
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

    /**
     * 状态行存在时以表级启用策略为准，防止旧任务或陈旧目录重新同步禁用表。
     *
     * @param  object|null $row
     * @access private
     * @return bool
     */
    private static function isTableEnabled(?object $row): bool
    {
        if($row === null) return true;
        return in_array((string)($row->enabledPolicy ?? 'disabled'), array('core', 'on_demand'), true);
    }

    private function runTriggerSync(string $table, array $spec, object $row, bool $initial, bool $forceFull): array
    {
        if($this->changeReader === null) throw new RuntimeException('olap_change_reader_unavailable');
        $changeEpoch = $this->changeReader->epoch();
        if($changeEpoch <= 0) throw new RuntimeException('olap_capture_epoch_invalid');

        $full   = $initial || $forceFull || $this->fullReconcileDue($row, $spec);
        $rows   = 0;
        $maxID  = (int)$row->watermarkID;
        $safeID = $this->maxID($table, $spec['idWatermark']);
        $buckets = array();
        $changeBuckets = array();
        foreach($this->changeReader->pending($table, $changeEpoch, 50000) as $change)
        {
            $sourceID = (int)($change['sourceID'] ?? 0);
            if($sourceID <= 0) continue;
            $bucket = intdiv($sourceID, (int)$spec['bucketSize']);
            $changeBuckets[$bucket][] = (int)($change['id'] ?? 0);
            $buckets[$bucket] = true;
        }
        if($full)
        {
            $maxID = $this->maxID($table, $spec['primaryKey']);
            $lastBucket = $maxID > 0 ? intdiv($maxID, (int)$spec['bucketSize']) : 0;
            $buckets = range(0, $lastBucket);
        }
        else
        {
            $newRowsQuery = olapSyncPlan::newRowsQuery($table, (int)$row->watermarkID, $this->physicalTable($table));
            if($safeID > 0) $newRowsQuery .= ' AND `' . $spec['idWatermark'] . '` <= ' . $safeID;
            $this->collectBuckets(
                $table,
                $newRowsQuery,
                (int)$spec['bucketSize'],
                $buckets
            );
            $buckets = array_keys($buckets);
            sort($buckets);
            $maxID = max($maxID, $safeID);
        }

        foreach($buckets as $bucket)
        {
            $syncID = $this->batchID($table, $full ? 'reconcile' : 'change', (int)$row->activeGeneration, $bucket);
            $this->heartbeatTable($table);
            $published = $this->service->publishBucket($table, $bucket, (int)$row->activeGeneration, $full ? $maxID : (int)$row->watermarkID, $syncID, $rows);
            if($published === false) throw new RuntimeException($this->service->lastError() ?: 'olap_publish_failed');
            $nextGeneration = (int)($published['manifest']['generation'] ?? 0);
            if($nextGeneration <= (int)$row->activeGeneration) throw new RuntimeException('olap_generation_invalid');
            $row = $this->state->progress($row, $nextGeneration);
            if($row === null) throw new RuntimeException('olap_sync_lease_lost');
            $rows += (int)($published['rowsExported'] ?? 0);
            if(!empty($changeBuckets[$bucket]) && !$this->changeReader->ack($changeBuckets[$bucket], $changeEpoch))
            {
                throw new RuntimeException('olap_change_ack_failed');
            }
        }
        for($pass = 0; $pass < 3; $pass++)
        {
            $pending = $this->changeReader->pending($table, $changeEpoch, 50000);
            if(empty($pending)) break;
            $catchup = array();
            foreach($pending as $change)
            {
                $sourceID = (int)($change['sourceID'] ?? 0);
                if($sourceID <= 0) continue;
                $bucket = intdiv($sourceID, (int)$spec['bucketSize']);
                $catchup[$bucket][] = (int)($change['id'] ?? 0);
            }
            ksort($catchup);
            foreach($catchup as $bucket => $eventIDs)
            {
                $this->heartbeatTable($table);
                $syncID = $this->batchID($table, 'catchup', (int)$row->activeGeneration, $bucket);
                $published = $this->service->publishBucket($table, $bucket, (int)$row->activeGeneration, $maxID, $syncID, $rows);
                if($published === false) throw new RuntimeException($this->service->lastError() ?: 'olap_publish_failed');
                $nextGeneration = (int)($published['manifest']['generation'] ?? 0);
                if($nextGeneration <= (int)$row->activeGeneration) throw new RuntimeException('olap_generation_invalid');
                $row = $this->state->progress($row, $nextGeneration);
                if($row === null) throw new RuntimeException('olap_sync_lease_lost');
                if(!$this->changeReader->ack($eventIDs, $changeEpoch)) throw new RuntimeException('olap_change_ack_failed');
                $rows += (int)($published['rowsExported'] ?? 0);
            }
        }
        return $this->complete($row, null, $maxID, $rows, $full, $spec);
    }

    /**
     * 当前切换阶段是否允许触发器采集。
     *
     * @param  string $phase
     * @access public
     * @return bool
     */
    public static function phaseAllowsCapture(string $phase): bool
    {
        return in_array($phase, array('enabling', 'active_duckdb'), true);
    }

    private function capturePhaseActive(): bool
    {
        if($this->engineState === null) return true;
        return self::phaseAllowsCapture((string)($this->engineState->get()['phase'] ?? 'idle_business'));
    }

    /**
     * 表处于策略变更后的待重建状态。
     *
     * @param  object|null $row
     * @access public
     * @return bool
     */
    public static function isPolicyPending(?object $row): bool
    {
        return $row !== null && in_array((string)($row->status ?? 'idle'), array('idle', 'queued'), true);
    }

    private function complete(object $row, ?array $published, int $watermarkID, int $rows, bool $full = false, ?array $spec = null): array
    {
        $generation = $published === null ? (int)($row->activeGeneration ?? 0) : (int)($published['manifest']['generation'] ?? 0);
        if($generation <= 0) throw new RuntimeException('olap_generation_invalid');
        if(!$this->state->success($row, $generation, $watermarkID, $full, $spec)) throw new RuntimeException('olap_sync_state_update_failed');
        return array('status' => 'success', 'generation' => $generation, 'watermarkID' => $watermarkID, 'rows' => $rows);
    }

    /**
     * 旧版本状态行需要一次全量对账。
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
     * 获取当前安全的最大自增 ID。
     *
     * 新增数据使用该上界，避免本轮读取到同步窗口之后写入的数据；
     * 更新和删除仍由 zt_olapchange 捕获。
     */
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
