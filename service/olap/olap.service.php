<?php
/**
 * 分析引擎与 daemon 后台服务门面。
 */
class olapService
{
    /**
     * 当前应用。
     *
     * @var object
     * @access private
     */
    private object $app;

    private ?olapClient $client = null;
    private ?olapSyncService $syncService = null;
    private ?olapSyncState $syncState = null;
    private ?olapChangeReader $changeReader = null;
    private ?olapQueryGate $queryGate = null;
    private ?olapSyncRunState $syncRunState = null;
    private ?olapEngineState $engineState = null;
    private ?olapTriggerProvisioner $triggerProvisioner = null;
    private ?olapSyncLease $syncLease = null;
    private ?bool $runtimeReady = null;
    private array $customViewSqlCache = array();
    private string $lastError = '';
    private ?array $lastQueryGate = null;
    private string $syncOwner = '';
    private string $retiredExcludedHash = '';

    /* 本次同步运行绑定的数据集标识，发布与取消发布时携带。*/
    private string $syncDatasetID = '';

    /**
     * @param object $app
     * @access public
     */
    public function __construct(object $app)
    {
        $this->app = $app;
        $this->refreshConfiguration();
    }

    /**
     * 刷新当前请求的 OLAP 配置与动态表目录。
     *
     * @access public
     * @return void
     */
    public function refreshConfiguration(): void
    {
        $this->app->loadConfig('bi');
        olapConfig::configure($this->app->config->bi->olap ?? null);
        $syncIntervalMinutes = isset($this->app->config->bi->olap->syncInterval) ? (int)$this->app->config->bi->olap->syncInterval : 0;
        olapSyncConfig::configure(
            $this->app->dao ?? null,
            (string)($this->app->config->db->prefix ?? 'zt_'),
            (string)($this->app->config->db->driver ?? 'mysql'),
            (string)($this->app->config->db->name ?? ''),
            (string)($this->app->config->db->schema ?? 'public'),
            $syncIntervalMinutes > 0 ? $syncIntervalMinutes * 60 : null
        );
    }

    /**
     * 当前分析引擎。
     *
     * @access public
     * @return string
     */
    public function engine(): string
    {
        return olapConfig::engine();
    }

    /**
     * 查询桥是否已配置。
     *
     * @access public
     * @return bool
     */
    public function queryEnabled(): bool
    {
        return olapConfig::enabled() && olapConfig::queryURL() !== '' && olapConfig::token() !== '';
    }

    /**
     * 校验 OLAP 数据目录是否安全。
     *
     * @param  string $dataRoot
     * @access public
     * @return string
     */
    public function validateDataRoot(string $dataRoot): string
    {
        $basePath = (string)$this->app->getBasePath();
        $webRoots = array(rtrim($basePath, '/\\') . DIRECTORY_SEPARATOR . 'www');

        $configuredWebRoot = (string)$this->app->getWwwRoot();
        if(olapConfig::isAbsolutePath($configuredWebRoot)) $webRoots[] = $configuredWebRoot;

        foreach(array_unique($webRoots) as $webRoot)
        {
            $error = olapConfig::validateDataRoot($dataRoot, $basePath, $webRoot);
            if($error !== '') return $error;
        }
        return '';
    }

    /**
     * 选择实际查询引擎。
     *
     * @param  string $driver
     * @access public
     * @return string
     */
    public function resolveQueryDriver(string $driver): string
    {
        if(olapConfig::enabled()) return 'duckdb';
        return $driver === 'duckdb' ? (string)($this->app->config->db->driver ?? 'mysql') : $driver;
    }

    /**
     * 兼容带 SQL 参数的查询引擎选择入口。
     *
     * 当前策略按全局分析引擎选择，不根据 SQL 引用的表回退业务库；
     * $sql 参数保留给既有调用方，避免调用契约分裂。
     *
     * @param  string $driver
     * @param  string $sql
     * @access public
     * @return string
     */
    public function resolveQueryDriverForSQL(string $driver, string $sql = ''): string
    {
        return $this->resolveQueryDriver($driver);
    }

    /**
     * 所有白名单表是否完成首次同步。
     *
     * @access public
     * @return bool
     */
    public function allReady(bool $requireCaughtUp = false): bool
    {
        if($this->runtimeReady !== null && !$requireCaughtUp) return $this->runtimeReady;
        try
        {
            $readiness = $this->readinessReport();
            $this->runtimeReady = $readiness['ready'];
            return $this->runtimeReady && (!$requireCaughtUp || $readiness['backlog'] === 0);
        }
        catch(Throwable $e)
        {
            $this->runtimeReady = false;
        }
        return false;
    }

    /**
     * 获取全局同步锁状态。
     *
     * @access public
     * @return string
     */
    public function syncLockError(): string
    {
        $this->lastError = '';
        try
        {
            $lease  = $this->syncLease();
            $locked = $lease->isLocked();
            $this->lastError = $lease->lastError();
            if($this->lastError !== '') return $this->lastError;
            return $locked ? 'olap_sync_in_progress' : '';
        }
        catch(Throwable $e)
        {
            $this->lastError = 'olap_sync_lease_internal_error';
            return $this->lastError;
        }
    }

    /**
     * 获取核心表就绪详情与当前变更积压。
     *
     * @access public
     * @return array
     */
    public function readinessReport(): array
    {
        $report = array(
            'ready'        => true,
            'captureEpoch' => 0,
            'backlog'      => 0,
            'backlogLimit' => olapConfig::changeBacklogLimit(),
            'tables'       => array(),
        );

        try
        {
            $report['captureEpoch'] = $this->engineState()->captureEpoch();
            $states = $this->syncState()->all();
            foreach(olapSyncConfig::all()['tables'] as $table => $spec)
            {
                if(($spec['enabledPolicy'] ?? 'core') !== 'core') continue;
                $row = $states[$table] ?? null;
                $reasons = array();
                if($row === null)
                {
                    $reasons[] = 'state_missing';
                }
                else
                {
                    if((string)($row->enabledPolicy ?? '') !== 'core') $reasons[] = 'policy_' . (string)($row->enabledPolicy ?? 'unknown');
                    if(empty($row->lastSuccessAt)) $reasons[] = 'never_synced';
                    if((int)($row->activeGeneration ?? 0) < 1) $reasons[] = 'dataset_missing';
                    if((string)($row->status ?? '') !== 'ready') $reasons[] = 'status_' . (string)($row->status ?? 'unknown');
                    if((string)($row->triggerState ?? 'absent') !== 'installed') $reasons[] = 'trigger_' . (string)($row->triggerState ?? 'absent');
                }
                if(!$reasons) continue;

                $report['tables'][] = array(
                    'table'          => $table,
                    'reasons'        => $reasons,
                    'status'         => (string)($row->status ?? ''),
                    'triggerState'   => (string)($row->triggerState ?? ''),
                    'activeGeneration' => (int)($row->activeGeneration ?? 0),
                    'lastSuccessAt'  => (string)($row->lastSuccessAt ?? ''),
                );
            }
            $report['backlog'] = $this->changeReader()->backlog($report['captureEpoch']);
            $report['ready']   = empty($report['tables']);
        }
        catch(Throwable $e)
        {
            $report['ready'] = false;
            $report['error'] = $e->getMessage();
        }
        return $report;
    }

    /**
     * 删除当前配置表的全部触发器。
     *
     * @access public
     * @return array
     */
    public function removeCaptureTriggers(?array $tables = null): array
    {
        $owner = $this->syncOwner();
        if(!$this->acquireSyncLease($owner)) return array('__global__' => array('result' => 'failed', 'status' => 'failed', 'error' => $this->lastError));

        try
        {
            return $this->removeCaptureTriggersUnderLease($tables);
        }
        finally
        {
            $this->syncLease()->release($owner);
        }
    }

    /**
     * 在已持有的全局同步租约内删除触发器。
     *
     * @param  array|null $tables
     * @access private
     * @return array
     */
    private function removeCaptureTriggersUnderLease(?array $tables = null): array
    {
        $selected = $tables === null ? null : array_fill_keys(array_map('strval', $tables), true);
        $result = array();
        foreach($this->syncState()->all() as $table => $row)
        {
            if($selected !== null && !isset($selected[$table])) continue;
            $triggerState = (string)($row->triggerState ?? 'absent');
            if($selected === null)
            {
                $activeTable = in_array((string)($row->enabledPolicy ?? 'disabled'), array('core', 'on_demand'), true);
                if(!$activeTable && !in_array($triggerState, array('installed', 'removing', 'error'), true)) continue;
            }

            $spec = $this->captureSpec($table) ?? array();
            $result[$table] = $this->triggerProvisioner()->remove($table, $spec);
            $activeTable = in_array((string)($row->enabledPolicy ?? 'disabled'), array('core', 'on_demand'), true);
            if(!$activeTable && ($result[$table]['result'] ?? 'success') === 'success')
            {
                $this->syncState()->setPolicy($table, (string)($row->enabledPolicy ?? 'disabled'));
            }
        }
        $failed = false;
        foreach($result as $item) if(($item['result'] ?? 'success') !== 'success') $failed = true;
        if($selected === null && !$failed)
        {
            try
            {
                $purged = $this->changeReader()->purgeAll();
            }
            catch(Throwable $e)
            {
                $purged = false;
            }
            if(!$purged)
            {
                $result['__global__'] = array(
                    'result'  => 'failed',
                    'status'  => 'failed',
                    'error'   => 'olap_change_purge_failed',
                    'message' => 'Failed to purge the completed capture epoch.',
                );
            }
        }
        return $result;
    }

    /**
     * 按当前启用状态对账待删除或遗留触发器。
     *
     * @param  bool $removeAll
     * @access public
     * @return array
     */
    public function reconcileCaptureTriggers(bool $removeAll = false): array
    {
        $tables = array();
        foreach($this->syncState()->all() as $table => $row)
        {
            $triggerState = (string)($row->triggerState ?? 'absent');
            $activeTable = in_array((string)($row->enabledPolicy ?? 'disabled'), array('core', 'on_demand'), true);
            if(!$activeTable && $triggerState === 'absent')
            {
                if((string)($row->status ?? 'idle') !== 'disabled') $this->syncState()->setPolicy($table, (string)($row->enabledPolicy ?? 'disabled'));
                continue;
            }
            if($triggerState === 'absent') continue;
            if($removeAll || !$activeTable || $triggerState === 'removing') $tables[] = $table;
        }
        $result = $tables ? $this->removeCaptureTriggers($tables) : array();
        if(!$removeAll || isset($result['__global__'])) return $result;

        foreach($result as $item)
        {
            if(($item['result'] ?? 'success') !== 'success') return $result;
        }
        try
        {
            $purged = $this->changeReader()->purgeAll();
        }
        catch(Throwable $e)
        {
            $purged = false;
        }
        if(!$purged) return array('__global__' => array('result' => 'failed', 'status' => 'failed', 'error' => 'olap_change_purge_failed'));
        return $result;
    }

    /**
     * 获取表触发器的 DBA 授权建议。
     *
     * @param  string $table
     * @access public
     * @return array
     */
    public function triggerPermissionGuidance(string $table): array
    {
        $trigger = olapTriggerFactory::fromApp($this->app);
        return $trigger->permissionGuidance($trigger->physicalTable($table));
    }

    /**
     * 创建或复用一条同步运行。
     *
     * @param  string $triggerType
     * @param  array  $tables
     * @access public
     * @return string
     */
    public function createSyncRun(string $triggerType, array $tables = array()): string
    {
        if($triggerType === 'enable' && !$this->syncState()->ensureAll()) throw new RuntimeException('olap_state_unavailable');
        return $this->syncRunState()->create($triggerType, $tables);
    }

    /**
     * 获取分析引擎运行健康摘要。
     *
     * @param  array|null $states
     * @access public
     * @return array
     */
    public function statusSummary(?array $states = null): array
    {
        $state = $this->engineState()->get();
        $rows  = $states ?? $this->syncState()->all();
        $coreTables = array_filter(olapSyncConfig::all()['tables'], static fn(array $spec): bool => (string)($spec['enabledPolicy'] ?? 'core') === 'core');
        $core  = array_fill_keys(array_keys($coreTables), true);
        $summary = array(
            'activeEngine'    => (string)($state['activeEngine'] ?? 'business'),
            'desiredEngine'   => (string)($state['desiredEngine'] ?? 'business'),
            'phase'           => (string)($state['phase'] ?? 'idle_business'),
            'captureEpoch'    => (int)($state['captureEpoch'] ?? 0),
            'coreTotal'       => count($core),
            'coreReady'       => 0,
            'onDemandTotal'   => 0,
            'onDemandSyncing' => 0,
            'onDemandQueued'  => 0,
            'onDemandFailed'  => 0,
            'triggers'        => 0,
            'changePending'   => 0,
            'changeOldest'    => '',
        );
        foreach($rows as $table => $row)
        {
            $policy = (string)($row->enabledPolicy ?? 'disabled');
            $status = (string)($row->status ?? 'idle');
            if(isset($core[$table]))
            {
                $spec = olapSyncConfig::resolved($table);
                $ready = $spec !== null
                    && $status === 'ready'
                    && (int)($row->activeGeneration ?? 0) > 0
                    && !empty($row->lastSuccessAt)
                    && (string)($row->triggerState ?? 'absent') === 'installed';
                if($ready) $summary['coreReady']++;
            }
            if($policy === 'on_demand')
            {
                $summary['onDemandTotal']++;
                if(in_array($status, array('queued', 'running'), true)) $summary['onDemandSyncing']++;
                if($status === 'queued') $summary['onDemandQueued']++;
                if($status === 'failed') $summary['onDemandFailed']++;
            }
            if((string)($row->triggerState ?? 'absent') === 'installed') $summary['triggers']++;
        }
        try
        {
            $changes = $this->changeReader()->stats($summary['captureEpoch']);
        }
        catch(Throwable $e)
        {
            $changes = array('pending' => 0, 'oldest' => '');
        }
        $summary['changePending']    = (int)$changes['pending'];
        $summary['changeOldest']     = (string)$changes['oldest'];
        $summary['changeLimit']      = olapConfig::changeBacklogLimit();
        $summary['changeBacklogHigh'] = $summary['changePending'] >= $summary['changeLimit'];
        $summary['issues'] = $this->healthIssues($state, $rows, $summary);
        $summary['healthOk'] = empty($summary['issues']);
        return $summary;
    }

    private function healthIssues(array $state, array $rows, array $summary): array
    {
        $issues = array();
        $activeEngine = (string)($state['activeEngine'] ?? '');
        $desiredEngine = (string)($state['desiredEngine'] ?? '');
        $phase = (string)($state['phase'] ?? '');
        if(!in_array($activeEngine, array('business', 'duckdb'), true) || !in_array($desiredEngine, array('business', 'duckdb'), true))
        {
            $issues[] = array('code' => 'olap_engine_state_invalid', 'severity' => 'error', 'message' => 'The active or desired analysis engine state is invalid.');
        }
        if(!in_array($phase, array('idle_business', 'enabling', 'active_duckdb', 'disabling', 'cleanup_pending', 'enabling_failed', 'capture_broken'), true))
        {
            $issues[] = array('code' => 'olap_engine_phase_invalid', 'severity' => 'error', 'message' => 'The analysis engine transition phase is invalid.');
        }

        $required = array(
            'olapsync' => array('id', 'sourceTable', 'enabledPolicy', 'triggerState', 'triggerNames', 'status', 'activeGeneration'),
            'olapsyncrun' => array('id', 'runID', 'triggerType', 'status', 'items'),
            'olapchange' => array('id', 'captureEpoch', 'sourceTable', 'sourceID', 'operation', 'createdAt'),
        );
        $prefix = (string)($this->app->config->db->prefix ?? 'zt_');
        try
        {
            $tables = array();
            foreach($this->app->dao->showTables() as $row)
            {
                $values = (array)$row;
                $tables[strtolower((string)reset($values))] = true;
            }
            foreach($required as $suffix => $columns)
            {
                $physical = $prefix . $suffix;
                if(!isset($tables[strtolower($physical)]))
                {
                    $issues[] = array('code' => 'olap_control_table_missing', 'severity' => 'error', 'message' => 'Missing control table: ' . $physical);
                    continue;
                }
                $description = $this->app->dao->descTable($physical);
                $fields = array_change_key_case((array)$description, CASE_LOWER);
                $missing = array();
                foreach($columns as $column)
                {
                    if(!isset($fields[strtolower($column)])) $missing[] = $column;
                }
                if($missing)
                {
                    $issues[] = array(
                        'code'    => 'olap_control_table_incomplete',
                        'severity' => 'error',
                        'message' => 'Missing columns in ' . $physical . ': ' . implode(', ', $missing),
                    );
                }
                $idDefinition = null;
                foreach((array)$description as $field => $definition)
                {
                    if(strtolower((string)$field) !== 'id') continue;
                    $idDefinition = $definition;
                    break;
                }
                $hasKeyMetadata = is_object($idDefinition)
                    ? property_exists($idDefinition, 'key')
                    : (is_array($idDefinition) && array_key_exists('key', $idDefinition));
                $idKey = is_object($idDefinition) ? (string)($idDefinition->key ?? '') : (string)($idDefinition['key'] ?? '');
                if($hasKeyMetadata && strtoupper($idKey) !== 'PRI')
                {
                    $issues[] = array(
                        'code'     => 'olap_control_table_primary_key_invalid',
                        'severity' => 'error',
                        'message'  => 'Primary key id is missing or invalid in ' . $physical . '.',
                    );
                }
            }
        }
        catch(Throwable $e)
        {
            $issues[] = array('code' => 'olap_control_table_check_failed', 'severity' => 'error', 'message' => $e->getMessage());
        }

        if(!empty($summary['changeBacklogHigh']))
        {
            $issues[] = array('code' => 'olap_change_backlog_too_large', 'severity' => 'warning', 'message' => 'The analytics change backlog has reached its configured limit.');
        }
        if($activeEngine === 'business' && $phase !== 'disabling')
        {
            foreach($rows as $table => $row)
            {
                if(!in_array((string)($row->triggerState ?? 'absent'), array('installed', 'removing', 'error'), true)) continue;
                $issues[] = array('code' => 'olap_trigger_cleanup_pending', 'severity' => 'warning', 'table' => $table, 'message' => 'A business-mode trigger remains for ' . $table . '.');
            }
        }
        if($activeEngine === 'duckdb' && $phase === 'active_duckdb')
        {
            foreach($rows as $table => $row)
            {
                if((string)($row->triggerState ?? 'absent') !== 'installed') continue;
                $spec = olapSyncConfig::resolved($table);
                if($spec === null) continue;
                $verified = $this->triggerProvisioner()->verify($table, $spec);
                $registry = json_decode((string)($row->triggerNames ?? ''), true);
                $registryMismatch = !is_array($registry) || (int)($registry['epoch'] ?? 0) !== (int)$summary['captureEpoch'];
                if(!empty($verified['valid']) && !$registryMismatch) continue;
                $issues[] = array(
                    'code'     => $registryMismatch ? 'olap_trigger_schema_mismatch' : (string)($verified['error'] ?? 'olap_trigger_missing'),
                    'severity' => 'error',
                    'table'    => $table,
                    'message'  => 'Trigger verification failed for ' . $table . '.',
                );
            }
        }
        return $issues;
    }

    /**
     * 校验当前启用表的触发器完整性。
     *
     * @access public
     * @return array
     */
    public function verifyCaptureTriggers(): array
    {
        $result = array();
        $broken = null;
        foreach($this->syncState()->all() as $table => $row)
        {
            if(!in_array((string)($row->enabledPolicy ?? 'disabled'), array('core', 'on_demand'), true)) continue;
            if(in_array((string)($row->status ?? 'idle'), array('queued', 'provisioning'), true)) continue;
            if((string)($row->triggerState ?? 'absent') === 'requested') continue;
            $spec = olapSyncConfig::resolved($table);
            if($spec === null) continue;
            $verified = $this->triggerProvisioner()->verify($table, $spec);
            $registry = json_decode((string)($row->triggerNames ?? ''), true);
            $registryMismatch = !is_array($registry)
                || (int)($registry['epoch'] ?? 0) !== $this->engineState()->captureEpoch();
            if($registryMismatch)
            {
                $verified['valid']   = false;
                $verified['error']   = 'olap_trigger_schema_mismatch';
                $verified['missing'] = array_merge($verified['missing'] ?? array(), array('metadata'));
            }
            $result[$table] = $verified;
            if(empty($verified['valid']))
            {
                $errorCode = (string)($verified['error'] ?? 'olap_trigger_missing');
                $missing   = array_values(array_filter(array_map('strval', (array)($verified['missing'] ?? array()))));
                if($errorCode === 'olap_trigger_missing')
                {
                    $message = 'Expected trigger is missing for ' . $table;
                    if($missing) $message .= ': ' . implode(', ', $missing);
                    $message .= '.';
                }
                else
                {
                    $message = 'Trigger verification failed for ' . $table . ': ' . $errorCode;
                }
                $this->syncState()->triggerState($table, 'error', null, $errorCode, $message);
                if($broken === null) $broken = array('code' => $errorCode, 'message' => $message);
            }
        }
        if($broken !== null) $this->switchCaptureBrokenToBusiness($broken['code'], $broken['message']);
        return $result;
    }

    /**
     * 采集链路损坏时同步降级到业务库并清理触发器。
     *
     * @param  string $code
     * @param  string $message
     * @access private
     * @return bool
     */
    private function switchCaptureBrokenToBusiness(string $code, string $message): bool
    {
        $engineState = $this->engineState();
        $engineState->captureBroken($code, $message);

        try
        {
            $cleanup = $this->removeCaptureTriggers();
        }
        catch(Throwable $e)
        {
            $cleanup = array('__global__' => array('result' => 'failed', 'error' => 'olap_trigger_cleanup_failed', 'message' => $e->getMessage()));
        }

        $failed = isset($cleanup['__global__']);
        foreach($cleanup as $item)
        {
            if(($item['result'] ?? 'success') !== 'success') $failed = true;
        }

        $state = $engineState->get();
        $state['activeEngine'] = 'business';
        $state['desiredEngine'] = 'business';
        $state['phase'] = $failed ? 'cleanup_pending' : 'idle_business';
        if($failed)
        {
            $state['lastErrorCode'] = 'olap_trigger_cleanup_failed';
            $state['lastError'] = substr($message . ' Trigger cleanup failed after switching to the business database.', 0, 1000);
        }
        $engineState->save($state);
        return !$failed;
    }

    /**
     * 经 sidecar 执行只读 DuckDB 查询。
     *
     * @param  string $sql
     * @param  int    $maxRows
     * @param  int    $offset
     * @param  bool   $skipCount
     * @access public
     * @return array|false
     */
    public function query(string $sql, int $maxRows = 10000, int $offset = 0, bool $skipCount = false): array|false
    {
        $this->lastError = '';
        $gate = $this->ensureQueryReady($sql);
        if(empty($gate['ready']))
        {
            return false;
        }
        try
        {
            $tableMap = array();
            foreach(olapConfig::tables() as $table) $tableMap[$this->app->config->db->prefix . substr($table, 3)] = $table;
            $compiledSql = $this->compileDuckDBSQL($sql, $tableMap);
        }
        catch(Throwable $e)
        {
            $this->setQueryError($e->getMessage(), $sql);
            return false;
        }

        if($maxRows <= 0) $maxRows = olapConfig::maxRows();
        $payload = array(
            'schemaVersion' => 1,
            'sql'           => $compiledSql,
            'maxRows'       => max(1, $maxRows),
            'offset'        => max(0, $offset),
            'skipCount'     => $skipCount,
        );
        if(!olapConfig::hostedBridge())
        {
            $datasetID = olapConfig::datasetID();
            if($datasetID === '')
            {
                $this->setQueryError('olap_dataset_unbound: the OLAP dataset has not been initialized by a sync run', $sql);
                return false;
            }
            $payload['datasetID'] = $datasetID;
        }
        $response = $this->client()->post(olapConfig::queryURL(), $payload, 30);
        if(!is_array($response) || !isset($response['columns'], $response['rows']) || !is_array($response['rows']))
        {
            $message = $this->client()->lastError();
            if(self::isDatasetError($message)) $this->repairRuntimeDataRoot();
            $this->setQueryError($message === '' ? 'olap_query_invalid_response' : $message, $sql);
            return false;
        }
        if((int)($response['schemaVersion'] ?? 0) !== 1)
        {
            $this->setQueryError('olap_query_schema_version_mismatch: expected 1, current ' . (int)($response['schemaVersion'] ?? 0), $sql);
            return false;
        }
        if((int)($response['compatibilityVersion'] ?? 0) !== olapCompiler::COMPATIBILITY_VERSION)
        {
            $this->setQueryError(
                'olap_query_compatibility_mismatch: expected ' . olapCompiler::COMPATIBILITY_VERSION .
                ', current ' . (int)($response['compatibilityVersion'] ?? 0),
                $sql
            );
            return false;
        }
        if(!isset($response['generations']) || !is_array($response['generations']))
        {
            $this->setQueryError('olap_query_generations_missing', $sql);
            return false;
        }
        if(!array_key_exists('total', $response))
        {
            $this->setQueryError('olap_query_total_missing', $sql);
            return false;
        }

        $rows = array();
        foreach($response['rows'] as $row)
        {
            if(is_array($row)) $rows[] = (object)$this->normalizeResultValue($row);
            if(is_object($row)) $rows[] = $row;
        }
        return array(
            'schemaVersion'        => 1,
            'compatibilityVersion' => olapCompiler::COMPATIBILITY_VERSION,
            'columns'              => array_values((array)$response['columns']),
            'columnTypes'          => is_array($response['columnTypes'] ?? null) ? $response['columnTypes'] : array(),
            'rows'                 => $rows,
            'total'                => $skipCount ? 0 : (int)$response['total'],
            'totalKnown'           => !$skipCount,
            'generations'          => $response['generations'],
            'truncated'            => (bool)($response['truncated'] ?? false),
        );
    }

    /**
     * 编译 DuckDB SQL，并将用户数据视图展开为 WITH 子句。
     *
     * @param  string $sql
     * @param  array  $tableMap
     * @access private
     * @return string
     */
    private function compileDuckDBSQL(string $sql, array $tableMap): string
    {
        $compiled = olapCompiler::compile($sql, 'duckdb', $tableMap)->sql;

        $views       = array();
        $resolving   = array();
        $viewSources = array();
        foreach(olapCompiler::referencedTables($sql) as $table)
        {
            if(str_starts_with(strtolower($table), 'ztv_')) $this->resolveCustomView($table, $views, $resolving, $viewSources, $tableMap);
        }
        if(!$views) return $compiled;

        $ctes = array();
        foreach($views as $view) $ctes[] = '"' . $view['name'] . '" AS (' . $view['sql'] . ')';
        return $this->injectCTEs($compiled, $ctes);
    }

    /**
     * 递归解析用户数据视图，保证依赖视图排在前面。
     *
     * @param  string $view
     * @param  array  $views
     * @param  array  $resolving
     * @param  array  $viewSources
     * @param  array  $tableMap
     * @access private
     * @return void
     */
    private function resolveCustomView(string $view, array &$views, array &$resolving, array &$viewSources, array $tableMap): void
    {
        $key = strtolower($view);
        if(isset($views[$key])) return;
        if(isset($resolving[$key])) throw new InvalidArgumentException('OLAP custom view cycle detected: ' . $view);
        if(in_array($key, olapConfig::logicalViews(), true)) return;

        $resolving[$key] = true;
        try
        {
            if(!array_key_exists($key, $viewSources)) $viewSources[$key] = $this->fetchCustomViewSQL($view);
            $source = (string)$viewSources[$key];
            if(trim($source) === '') throw new InvalidArgumentException('OLAP custom view is unavailable: ' . $view);

            foreach(olapCompiler::referencedTables($source) as $dependency)
            {
                if(str_starts_with(strtolower($dependency), 'ztv_')) $this->resolveCustomView($dependency, $views, $resolving, $viewSources, $tableMap);
            }
            $views[$key] = array(
                'name' => $view,
                'sql'  => olapCompiler::compile($source, 'duckdb', $tableMap, 'mysql')->sql,
            );
        }
        finally
        {
            unset($resolving[$key]);
        }
    }

    /**
     * 读取用户数据视图 SQL。
     *
     * @param  string $view
     * @access private
     * @return string
     */
    private function fetchCustomViewSQL(string $view): string
    {
        if(empty($this->app->dao)) return '';
        $key = strtolower($view);
        if(array_key_exists($key, $this->customViewSqlCache)) return $this->customViewSqlCache[$key];

        $table = defined('TABLE_DATAVIEW') ? TABLE_DATAVIEW : (string)$this->app->config->db->prefix . 'dataview';
        $row = $this->app->dao->select('view,sql')->from($table)
            ->where('view')->eq($view)
            ->andWhere('deleted')->eq(0)
            ->fetch();
        $this->customViewSqlCache[$key] = $row ? (string)$row->sql : '';
        return $this->customViewSqlCache[$key];
    }

    /**
     * 在已有 WITH 查询前合并用户视图 CTE。
     *
     * @param  string $sql
     * @param  array  $ctes
     * @access private
     * @return string
     */
    private function injectCTEs(string $sql, array $ctes): string
    {
        if(!$ctes) return $sql;

        $offset = $this->leadingTriviaLength($sql);
        $body   = substr($sql, $offset);
        if(preg_match('/^WITH\s+RECURSIVE\b/i', $body, $matches))
        {
            $insertAt = $offset + strlen($matches[0]);
            return substr($sql, 0, $insertAt) . ' ' . implode(', ', $ctes) . ',' . substr($sql, $insertAt);
        }
        if(preg_match('/^WITH\b/i', $body, $matches))
        {
            $insertAt = $offset + strlen($matches[0]);
            return substr($sql, 0, $insertAt) . ' ' . implode(', ', $ctes) . ',' . substr($sql, $insertAt);
        }
        return substr($sql, 0, $offset) . 'WITH ' . implode(', ', $ctes) . ' ' . substr($sql, $offset);
    }

    /**
     * 获取 SQL 开头空白和注释的长度。
     *
     * @param  string $sql
     * @access private
     * @return int
     */
    private function leadingTriviaLength(string $sql): int
    {
        $length = strlen($sql);
        $offset = 0;
        while($offset < $length)
        {
            if(ctype_space($sql[$offset]))
            {
                $offset++;
                continue;
            }
            if($sql[$offset] === '#' || ($sql[$offset] === '-' && $offset + 1 < $length && $sql[$offset + 1] === '-'))
            {
                while($offset < $length && $sql[$offset] !== "\n") $offset++;
                continue;
            }
            if($sql[$offset] === '/' && $offset + 1 < $length && $sql[$offset + 1] === '*')
            {
                $end = strpos($sql, '*/', $offset + 2);
                $offset = $end === false ? $length : $end + 2;
                continue;
            }
            break;
        }
        return $offset;
    }

    /**
     * 将 sidecar 返回的 DuckDB DECIMAL 值转换为标量。
     *
     * @param  mixed $value
     * @access private
     * @return mixed
     */
    private function normalizeResultValue(mixed $value): mixed
    {
        if(is_array($value))
        {
            if(array_key_exists('Width', $value) && array_key_exists('Scale', $value) && array_key_exists('Value', $value))
            {
                $number = (string)$value['Value'];
                $scale  = max(0, (int)$value['Scale']);
                if($scale === 0) return $number;

                $sign   = str_starts_with($number, '-') ? '-' : '';
                $digits = ltrim($number, '+-');
                if(strlen($digits) <= $scale) $digits = str_repeat('0', $scale - strlen($digits) + 1) . $digits;
                $whole    = substr($digits, 0, -$scale);
                $fraction = substr($digits, -$scale);
                return $sign . $whole . '.' . $fraction;
            }

            foreach($value as $key => $item) $value[$key] = $this->normalizeResultValue($item);
            return $value;
        }
        if(is_object($value))
        {
            foreach(get_object_vars($value) as $key => $item) $value->$key = $this->normalizeResultValue($item);
        }
        return $value;
    }

    /**
     * 运行到期的 PHP 数据同步任务。
     *
     * @param  array $tables
     * @param  bool  $force
     * @access public
     * @return array
     */
    public function runDue(array $tables = array(), bool $force = false): array
    {
        return $this->runDueWithProgress($tables, null, $force);
    }

    /**
     * 获取当前到期的同步表。
     *
     * @param  array $tables
     * @access public
     * @return array
     */
    public function dueTables(array $tables = array()): array
    {
        if(!$this->syncState()->ensureAll()) throw new RuntimeException('olap_state_unavailable');
        return $this->syncRunner()->dueTables($tables ?: null);
    }

    /**
     * 运行到期同步并逐表报告进度。
     *
     * @param  array         $tables
     * @param  callable|null $progress
     * @param  bool          $force
     * @access public
     * @return array
     */
    public function runDueWithProgress(array $tables = array(), ?callable $progress = null, bool $force = false): array
    {
        $owner = $this->syncOwner();
        $this->runtimeReady = null;
        $preflight = $this->verifyLocalDataset();
        if($preflight !== '') return array('state' => array('status' => 'failed', 'error' => self::errorCode($preflight), 'message' => $preflight));
        if(!$this->acquireSyncLease($owner)) return array('__global__' => array('status' => 'skipped', 'reason' => 'global_sync_locked', 'error' => $this->lastError));
        $heartbeat = $this->progressWithHeartbeat($progress, $owner);
        $this->syncService()->setProgressCallback($heartbeat);
        try
        {
            $bound = $this->bindDataset();
            if($bound !== '') return array('state' => array('status' => 'failed', 'error' => self::errorCode($bound), 'message' => $bound));
            if(!$this->syncState()->ensureAll()) return array('state' => array('status' => 'failed', 'error' => 'olap_state_unavailable'));
            try
            {
                $this->retireExcludedTables();
            }
            catch(Throwable $e)
            {
                return array('__retired__' => array('status' => 'failed', 'error' => 'olap_unpublish_failed', 'message' => $e->getMessage()));
            }
            $tables = $tables ?: array_keys(olapSyncConfig::all()['tables']);
            $result = array();
            $runner = $this->syncRunner();
            foreach($tables as $table)
            {
                $table = (string)$table;
                call_user_func($heartbeat, $table, 'export', null);
                $tableResult = $runner->runDue($owner, array($table), $force);
                $result[$table] = $tableResult[$table] ?? array('status' => 'failed', 'error' => 'olap_sync_result_missing');
                call_user_func($heartbeat, $table, 'done', $result[$table]);
            }
            return $result;
        }
        finally
        {
            $this->syncService()->setProgressCallback(null);
            $this->syncDatasetID = '';
            $this->syncLease()->release($owner);
        }
    }

    /**
     * 强制完整重建。
     *
     * @param  array $tables
     * @access public
     * @return array
     */
    public function rebuild(array $tables = array()): array
    {
        return $this->rebuildWithProgress($tables);
    }

    /**
     * 逐表完整重建并报告进度。
     *
     * @param  array    $tables
     * @param  callable $progress
     * @access public
     * @return array
     */
    public function rebuildWithProgress(array $tables = array(), ?callable $progress = null): array
    {
        $owner = $this->syncOwner();
        $this->runtimeReady = null;
        $preflight = $this->verifyLocalDataset();
        if($preflight !== '') return array('state' => array('status' => 'failed', 'error' => self::errorCode($preflight), 'message' => $preflight));
        if(!$this->acquireSyncLease($owner)) return array('__global__' => array('status' => 'skipped', 'reason' => 'global_sync_locked', 'error' => $this->lastError));
        $heartbeat = $this->progressWithHeartbeat($progress, $owner);
        $this->syncService()->setProgressCallback($heartbeat);
        try
        {
            $bound = $this->bindDataset();
            if($bound !== '') return array('state' => array('status' => 'failed', 'error' => self::errorCode($bound), 'message' => $bound));
            if(!$this->syncState()->ensureAll()) return array('state' => array('status' => 'failed', 'error' => 'olap_state_unavailable'));
            try
            {
                $this->retireExcludedTables();
            }
            catch(Throwable $e)
            {
                return array('__retired__' => array('status' => 'failed', 'error' => 'olap_unpublish_failed', 'message' => $e->getMessage()));
            }
            $tables = $tables ?: array_keys(olapSyncConfig::all()['tables']);
            $result = array();
            $runner = $this->syncRunner();
            foreach($tables as $table)
            {
                $table = (string)$table;
                call_user_func($heartbeat, $table, 'export', null);
                $tableResult = $runner->rebuild($owner, array($table));
                $result[$table] = $tableResult[$table] ?? array('status' => 'failed', 'error' => 'olap_sync_result_missing');
                call_user_func($heartbeat, $table, 'done', $result[$table]);
            }
            return $result;
        }
        finally
        {
            $this->syncService()->setProgressCallback(null);
            $this->syncDatasetID = '';
            $this->syncLease()->release($owner);
        }
    }

    /**
     * 发布 PHP 生成的 staging 数据集。
     *
     * @param  array $payload
     * @access public
     * @return array|null
     */
    public function publish(array $payload): ?array
    {
        if($this->syncDatasetID !== '') $payload['datasetID'] = $this->syncDatasetID;
        $result = $this->client()->post(olapConfig::publishURL(), $payload, olapConfig::syncPublishTimeout());
        if($result === null) $this->lastError = $this->client()->lastError();
        return $result;
    }

    /**
     * 从查询目录中移除退役表。
     *
     * @param  string $table
     * @access public
     * @return array|null
     */
    public function unpublish(string $table): ?array
    {
        $payload = array('schemaVersion' => 1, 'table' => $table);
        if($this->syncDatasetID !== '') $payload['datasetID'] = $this->syncDatasetID;
        $result = $this->client()->post(olapConfig::unpublishURL(), $payload, 30);
        if($result === null) $this->lastError = $this->client()->lastError();
        return $result;
    }

    public function lastError(): string
    {
        return $this->lastError;
    }

    /**
     * 获取最近一次查询门禁结果。
     *
     * @access public
     * @return array|null
     */
    public function lastQueryGate(): ?array
    {
        return $this->lastQueryGate;
    }

    /**
     * 检查 SQL 依赖表是否可查询，必要时登记按需同步。
     *
     * @param  string $sql
     * @access public
     * @return array
     */
    public function ensureQueryReady(string $sql): array
    {
        $this->lastQueryGate = null;
        if(!olapConfig::enabled() || !isset($this->app->dao) || !defined('TABLE_OLAPSYNC')) return array('ready' => true);

        try
        {
            $gate = $this->queryGate()->ensure($sql);
            if(empty($gate['ready']))
            {
                $this->lastQueryGate = $gate;
                $code = (string)($gate['code'] ?? 'olap_table_syncing');
                if($code === 'olap_capture_broken') $this->switchCaptureBrokenToBusiness($code, json_encode($gate, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
                if($code === 'olap_table_syncing') $this->markSynchronizingResponse($gate);
                $this->setQueryError($code . ': ' . json_encode($gate, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $sql);
            }
            return $gate;
        }
        catch(Throwable $e)
        {
            $this->setQueryError('olap_query_gate_failed: ' . $e->getMessage(), $sql);
            return array('ready' => false, 'code' => 'olap_query_gate_failed', 'message' => $e->getMessage());
        }
    }

    private function markSynchronizingResponse(array $gate): void
    {
        if(PHP_SAPI === 'cli' || headers_sent() || strtolower((string)($this->app->moduleName ?? '')) === 'dataview') return;

        $tables = json_encode($gate['tables'] ?? array(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        http_response_code(409);
        header('Retry-After: ' . max(1, (int)($gate['retryAfter'] ?? 15)));
        header('X-OLAP-Sync-Code: olap_table_syncing');
        header('X-OLAP-Sync-Message: Analysis data is synchronizing.');
        header('X-OLAP-Sync-Run-ID: ' . (string)($gate['runID'] ?? ''));
        header('X-OLAP-Sync-Retry-After: ' . max(1, (int)($gate['retryAfter'] ?? 15)));
        header('X-OLAP-Sync-Tables: ' . rawurlencode((string)$tables));
    }

    /**
     * 记录查询失败原因，供后台诊断和排查使用。
     *
     * 大屏等用户界面不应直接展示该错误。日志中只记录 SQL 摘要，
     * 不写入完整 SQL，避免把用户查询条件或敏感数据扩散到日志。
     *
     * @param  string $message
     * @param  string $sql
     * @access private
     * @return void
     */
    private function setQueryError(string $message, string $sql): void
    {
        $this->lastError = $message;
        $message = trim(preg_replace('/\s+/', ' ', $message));
        if($message === '') $message = 'olap_query_failed';
        error_log('[OLAP] ' . substr($message, 0, 2048) . ' sql=' . hash('sha256', $sql));
    }

    /**
     * 获取当前节点 sidecar 状态。
     *
     * @access public
     * @return array|null
     */
    public function status(): ?array
    {
        $result = $this->client()->get(olapConfig::statusURL(), 3);
        if($result === null) $this->lastError = $this->client()->lastError();
        return $result;
    }

    /**
     * 确保本机 daemon 的 OLAP 与队列服务使用当前配置运行。
     *
     * @param  int|null    $port
     * @param  string|null $dataRoot
     * @access public
     * @return array
     */
    public function ensureRuntime(?int $port = null, ?string $dataRoot = null): array
    {
        $this->lastError = '';
        $dataRoot = $dataRoot ?? olapConfig::dataRoot();
        $dataRootError = $this->validateDataRoot($dataRoot);
        if($dataRootError !== '')
        {
            $this->lastError = $dataRootError;
            return array('running' => false, 'available' => true, 'error' => $dataRootError);
        }

        $this->restartManagerIfBinaryChanged();
        $appRoot = rtrim((string)$this->app->getBasePath(), '/\\');
        $runner  = $appRoot . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'php' . DIRECTORY_SEPARATOR . 'cron-runner.php';
        $phpCLI  = $this->phpCLI();
        if($phpCLI === '')
        {
            $this->lastError = 'durable queue php CLI is unavailable; configure ZENTAO_PHP_CLI or config->phpCLI';
            return array('running' => false, 'available' => true, 'error' => $this->lastError);
        }
        if(!is_file($runner))
        {
            $this->lastError = 'durable queue runner is unavailable: ' . $runner;
            return array('running' => false, 'available' => true, 'error' => $this->lastError);
        }
        $queueEnabled = true;
        $this->app->loadLang('cron');
        $this->app->loadConfig('cron');
        $queueWorkers = max(1, (int)($this->app->config->cron->maxConsumer ?? 4));
        $queueSleep   = max(1, (int)($this->app->config->cron->runnerSleep ?? 5));
        $result = $this->runJSONCommand(array(
            'ensure',
            '--port', (string)($port ?? olapConfig::port()),
            '--data-root', $dataRoot,
            '--queue-enabled=' . ($queueEnabled ? 'true' : 'false'),
            '--queue-workers', (string)$queueWorkers,
            '--queue-sleep', (string)$queueSleep,
            '--app-root', $appRoot,
            '--php-binary', $phpCLI,
        ), 45);
        if(isset($result['error']))
        {
            $this->lastError = $result['error'];
            return $result;
        }

        $queue = is_array($result['queue'] ?? null) ? $result['queue'] : array();
        if(empty($queue['enabled']) || empty($queue['healthy']))
        {
            $this->lastError = 'durable queue is not running' . (empty($queue['lastError']) ? '' : ': ' . $queue['lastError']);
            $result['error'] = $this->lastError;
        }
        return $result;
    }

    /**
     * 仅重启 daemon 管理的持久队列进程组。
     *
     * 新版本 Manager 会保留 OLAP sidecar；升级前启动的旧 Manager 不识别
     * restart-queue 操作时，回退到重启整个 Manager。
     *
     * @access public
     * @return array
     */
    public function restartDaemonQueue(): array
    {
        $this->restartManagerIfBinaryChanged();
        $status = $this->managerStatus(2);
        if(isset($status['error'])) return $this->ensureRuntime();

        $result = $this->runJSONCommand(array('restart-queue'), 60);
        if(!isset($result['error']))
        {
            $this->lastError = '';
            return $result;
        }

        $error = (string)$result['error'];
        if(!str_contains($error, 'unknown_operation') && !str_contains($error, 'unsupported daemon manager operation'))
        {
            $this->lastError = $error;
            return $result;
        }

        $this->stopManagerAndWait();
        $this->lastError = '';
        return $this->ensureRuntime();
    }

    /**
     * 获取本机 daemon 状态。
     *
     * @param  int $timeout
     * @access public
     * @return array
     */
    public function managerStatus(int $timeout = 5): array
    {
        $result = $this->runJSONCommand(array('status'), $timeout);
        if(isset($result['error'])) $this->lastError = $result['error'];
        return $result;
    }

    /**
     * 数据目录切换后重置所有同步状态。
     *
     * @access public
     * @return bool
     */
    public function resetSyncState(): bool
    {
        $owner = $this->syncOwner();
        $this->runtimeReady = null;
        if(!$this->acquireSyncLease($owner))
        {
            return false;
        }

        try
        {
            $reset = $this->syncState()->resetAllForDataRootChange();
            if(!$reset)
            {
                $this->lastError = 'olap_sync_state_reset_failed';
                return false;
            }
            if(!olapConfig::hostedBridge())
            {
                /* 新目录使用新的数据集标识；立即绑定失败时保留待绑定标记，由下一轮同步重试。 */
                if(!$this->storeDatasetID(bin2hex(random_bytes(16)), true))
                {
                    $this->lastError = 'olap_dataset_store_failed';
                    return false;
                }
                $this->bindDataset();
            }
            return true;
        }
        finally
        {
            $this->syncLease()->release($owner);
        }
    }

    /**
     * 切换为 DuckDB 前清理旧同步记录，并按默认核心表重新初始化。
     *
     * @access public
     * @return bool
     */
    public function resetSyncStateForEngineSwitch(): bool
    {
        $owner = $this->syncOwner();
        $this->runtimeReady = null;
        if(!$this->acquireSyncLease($owner))
        {
            return false;
        }

        try
        {
            return $this->resetSyncStateForEngineSwitchUnderLease();
        }
        finally
        {
            $this->syncLease()->release($owner);
        }
    }

    /**
     * 在已持有的全局同步租约内重置 DuckDB 切换状态。
     *
     * @access private
     * @return bool
     */
    private function resetSyncStateForEngineSwitchUnderLease(): bool
    {
        if(!isset($this->app->dao) || !defined('TABLE_OLAPSYNC') || !defined('TABLE_OLAPSYNCRUN'))
        {
            $this->lastError = 'olap_engine_switch_state_unavailable';
            return false;
        }

        $tables        = olapConfig::hostedBridge() ? array_keys($this->syncState()->all()) : array();
        $manifestReset = null;
        if(!olapConfig::hostedBridge())
        {
            $datasetError = $this->verifyLocalDataset();
            if($datasetError !== '')
            {
                $this->lastError = 'olap_engine_switch_dataset_invalid: ' . $datasetError;
                return false;
            }

            $manifestReset = new olapManifestReset(olapConfig::dataRoot());
        }

        $cleanup = $this->removeCaptureTriggersUnderLease();
        $cleanupFailed = isset($cleanup['__global__']);
        $cleanupError = isset($cleanup['__global__']) ? (string)($cleanup['__global__']['error'] ?? '') : '';
        foreach($cleanup as $table => $item)
        {
            if($table === '__global__' || ($item['result'] ?? 'success') === 'success') continue;
            $cleanupFailed = true;
            if($cleanupError === '') $cleanupError = (string)($item['error'] ?? '');
        }
        if($cleanupFailed)
        {
            $this->lastError = $cleanupError !== '' ? $cleanupError : 'olap_engine_switch_cleanup_failed';
            return false;
        }

        /* 宿主桥接的数据集不在本地 dataRoot；保留逐表取消发布以兼容既有部署。 */
        if(olapConfig::hostedBridge())
        {
            foreach($tables as $table)
            {
                if($this->unpublish($table) !== null) continue;
                $this->lastError = 'olap_engine_switch_unpublish_failed';
                return false;
            }
        }

        $metadataReset = $this->resetSyncMetadataForEngineSwitch();
        if(!$metadataReset['success'])
        {
            $this->lastError = $metadataReset['error'];
            if(!$metadataReset['rollbackSucceeded']) $this->lastError .= '; databaseRollbackFailed';
            error_log($this->lastError);
            return false;
        }

        if($manifestReset !== null && !$manifestReset->reset())
        {
            $this->lastError = 'olap_engine_switch_reset_incomplete: ' . $manifestReset->lastError();
            if($manifestReset->garbageDir() !== '') $this->lastError .= '; manifestGarbage=' . $manifestReset->garbageDir();
            error_log($this->lastError);
            return false;
        }
        if($manifestReset !== null && $manifestReset->cleanupPending()) error_log('OLAP manifest reset cleanup pending: ' . $manifestReset->garbageDir());

        return true;
    }

    /**
     * 在事务中重置同步运行和表状态。
     *
     * @access private
     * @return array
     */
    private function resetSyncMetadataForEngineSwitch(): array
    {
        $dao = $this->app->dao;
        if($dao->inTransaction()) return array('success' => false, 'rollbackSucceeded' => true, 'error' => 'olap_engine_switch_state_transaction_conflict');

        $usesSlave = property_exists($dao, 'slaveDBH');
        $slaveDBH  = $usesSlave ? $dao->slaveDBH : null;
        if($usesSlave) $dao->slaveDBH = false;

        try
        {
            dao::getError();
            if(!$dao->begin()) return array('success' => false, 'rollbackSucceeded' => true, 'error' => 'olap_engine_switch_state_transaction_failed');

            try
            {
                $dao->delete()->from(TABLE_OLAPSYNCRUN)->exec();
                if(dao::isError())
                {
                    $detail = trim((string)dao::getError(true));
                    throw new RuntimeException('olap_engine_switch_run_reset_failed' . ($detail !== '' ? ': ' . $detail : ''));
                }

                $dao->delete()->from(TABLE_OLAPSYNC)->exec();
                if(dao::isError())
                {
                    $detail = trim((string)dao::getError(true));
                    throw new RuntimeException('olap_engine_switch_table_reset_failed' . ($detail !== '' ? ': ' . $detail : ''));
                }

                olapSyncConfig::clearCache();
                if(!$this->syncState()->ensureAll()) throw new RuntimeException('olap_engine_switch_state_initialization_failed');
                if(!$dao->commit()) throw new RuntimeException('olap_engine_switch_state_commit_failed');

                olapSyncConfig::clearCache();
                return array('success' => true, 'rollbackSucceeded' => false, 'error' => '');
            }
            catch(Throwable $e)
            {
                $rollbackSucceeded = !$dao->inTransaction();
                if(!$rollbackSucceeded)
                {
                    try
                    {
                        $rollbackSucceeded = $dao->rollback();
                    }
                    catch(Throwable $rollbackError)
                    {
                        $rollbackSucceeded = false;
                    }
                }
                olapSyncConfig::clearCache();
                return array(
                    'success'           => false,
                    'rollbackSucceeded' => $rollbackSucceeded,
                    'error'             => $e->getMessage() !== '' ? $e->getMessage() : 'olap_engine_switch_state_reset_failed',
                );
            }
        }
        finally
        {
            if($usesSlave) $dao->slaveDBH = $slaveDBH;
        }
    }

    /**
     * 幂等启动 DuckDB 启用切换。
     *
     * @param  callable $saveSettings
     * @access public
     * @return array
     */
    public function beginDuckDBEngineSwitch(callable $saveSettings): array
    {
        $owner = $this->syncOwner();
        $this->runtimeReady = null;
        $this->lastError = '';
        if(!$this->acquireSyncLease($owner))
        {
            throw new RuntimeException($this->lastError);
        }

        $started        = false;
        $resetSucceeded = false;
        try
        {
            $state = $this->engineState()->get();
            $phase = (string)($state['phase'] ?? 'idle_business');
            if($phase === 'enabling'
                && (string)($state['desiredEngine'] ?? '') === 'duckdb'
                && (string)($state['activeEngine'] ?? '') === 'duckdb')
            {
                $runID = $this->createSyncRun('enable', olapSyncConfig::activeTables());
                return array('runID' => $runID, 'started' => false, 'reused' => true, 'active' => false);
            }
            if($phase === 'active_duckdb'
                && (string)($state['desiredEngine'] ?? '') === 'duckdb'
                && (string)($state['activeEngine'] ?? '') === 'duckdb')
            {
                return array('runID' => '', 'started' => false, 'reused' => true, 'active' => true);
            }

            if(!$this->resetSyncStateForEngineSwitchUnderLease())
            {
                throw new RuntimeException($this->lastError !== '' ? $this->lastError : 'olap_engine_switch_reset_failed');
            }
            $resetSucceeded = true;

            call_user_func($saveSettings);
            $this->engineState()->beginEnabling();
            $started = true;
            $runID = $this->createSyncRun('enable', olapSyncConfig::activeTables());
            return array('runID' => $runID, 'started' => true, 'reused' => false, 'active' => false);
        }
        catch(Throwable $e)
        {
            $message = $e->getMessage();
            if($resetSucceeded && !str_contains($message, 'olap_engine_switch_reset_incomplete')) $message = 'olap_engine_switch_reset_incomplete: ' . $message;
            if($started) $this->engineState()->fail('olap_enable_transition_failed', $message);
            throw new RuntimeException($message, 0, $e);
        }
        finally
        {
            $this->syncLease()->release($owner);
        }
    }

    /**
     * 调用当前发布目录中的 daemon 获取节点运行状态。
     *
     * @access public
     * @return array
     */
    public function binaryStatus(): array
    {
        $result = $this->managerStatus();
        if(empty($result['available'])) return $result;
        if(isset($result['error']))
        {
            return array(
                'running'   => false,
                'available' => true,
                'error'     => $result['error'],
                'binary'    => $result['binary'],
            );
        }

        $service = is_array($result['service'] ?? null) ? $result['service'] : array();
        return array(
            'running'   => !empty($service['running']),
            'available' => true,
            'healthy'   => !empty($service['healthy']),
            'port'      => (int)($service['port'] ?? 0),
            'pid'       => (int)($service['pid'] ?? 0),
            'queue'     => is_array($result['queue'] ?? null) ? $result['queue'] : array(),
            'manager'   => $result,
            'binary'    => $result['binary'],
        );
    }

    /**
     * 执行 daemon 子命令并按 JSON 解析结果。
     *
     * @param  array $arguments
     * @param  int   $timeout
     * @access private
     * @return array
     */
    private function runJSONCommand(array $arguments, int $timeout): array
    {
        $binary = $this->binaryPath();
        if(!is_file($binary) || !is_executable($binary))
        {
            return array('running' => false, 'available' => false, 'error' => 'daemon_binary_missing', 'binary' => $binary);
        }

        $command = array_merge(array($binary), $arguments);
        $descriptors = array(1 => array('pipe', 'w'), 2 => array('pipe', 'w'));
        $process = @proc_open($command, $descriptors, $pipes, null, null, array('bypass_shell' => true));
        if(!is_resource($process))
        {
            return array('running' => false, 'available' => true, 'error' => 'daemon_command_spawn_failed', 'binary' => $binary);
        }

        stream_set_blocking($pipes[1], false);
        stream_set_blocking($pipes[2], false);
        $stdout = '';
        $stderr = '';
        $start  = microtime(true);
        while(true)
        {
            $stdout .= stream_get_contents($pipes[1]);
            $stderr .= stream_get_contents($pipes[2]);
            $state   = proc_get_status($process);
            if(!$state['running']) break;
            if(microtime(true) - $start > $timeout)
            {
                proc_terminate($process);
                break;
            }
            usleep(50000);
        }
        $stdout .= stream_get_contents($pipes[1]);
        $stderr .= stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        proc_close($process);

        $status = json_decode(trim($stdout), true);
        if(!is_array($status))
        {
            return array('running' => false, 'available' => true, 'error' => trim($stderr) ?: 'daemon_command_invalid_output', 'binary' => $binary);
        }
        $status['available'] = true;
        $status['binary']    = $binary;
        return $status;
    }

    /**
     * 在当前全局租约内绑定数据集标识。
     *
     * 首次同步或切换数据目录后，业务库中的标识处于待绑定状态，由租约持有者
     * 写入 dataRoot/dataset.id。目录已有标识时以目录为准（例如切回旧目录），
     * 后续的 generation 校验会按表重建不一致的数据。
     *
     * @access private
     * @return string 错误信息，成功返回空字符串
     */
    private function bindDataset(): string
    {
        $this->syncDatasetID = '';
        if(olapConfig::hostedBridge()) return '';

        $id      = $this->storedDatasetID();
        $pending = $this->settingValue('datasetPending') === '1';
        if($id === '')
        {
            $id = bin2hex(random_bytes(16));
            if(!$this->storeDatasetID($id, true)) return 'olap_dataset_store_failed';
            $pending = true;
        }

        if($pending)
        {
            $result = $this->client()->post(olapConfig::datasetClaimURL(), array('schemaVersion' => 1, 'datasetID' => $id), 30);
            $bound  = strtolower((string)($result['datasetID'] ?? ''));
            if(!olapConfig::validDatasetID($bound)) return 'olap_dataset_claim_failed: ' . ($this->client()->lastError() ?: 'invalid response');
            if(!$this->storeDatasetID($bound, false)) return 'olap_dataset_store_failed';
            $id = $bound;
        }

        $this->syncDatasetID = $id;
        return '';
    }

    /**
     * 抢占全局租约前确认本节点挂载的是共享数据集，挂载错误的节点不参与写入。
     *
     * @access private
     * @return string 错误信息，校验通过返回空字符串
     */
    private function verifyLocalDataset(): string
    {
        if(olapConfig::hostedBridge()) return '';
        $expected = $this->storedDatasetID();
        if($expected === '' || $this->settingValue('datasetPending') === '1') return '';

        $status = $this->status();
        if($status === null) return 'olap_runtime_unavailable: ' . $this->lastError;
        if(!empty($status['datasetError'])) return 'olap_dataset_mismatch: ' . $status['datasetError'];
        $actual = strtolower((string)($status['datasetID'] ?? ''));
        if($actual === '') return 'olap_dataset_unbound: ' . (string)($status['dataRoot'] ?? olapConfig::dataRoot()) . ' has no dataset.id; check that this node mounts the shared OLAP data root';
        if($actual !== $expected) return 'olap_dataset_mismatch: ' . (string)($status['dataRoot'] ?? olapConfig::dataRoot()) . " is dataset {$actual}, application expects {$expected}; check that this node mounts the shared OLAP data root";
        return '';
    }

    /**
     * 查询报告数据集不一致时，若本机 sidecar 仍指向旧数据目录则自动切换。
     *
     * 每个节点每 60 秒最多尝试一次，避免查询风暴放大成进程重启风暴。
     *
     * @access private
     * @return void
     */
    private function repairRuntimeDataRoot(): void
    {
        $marker = rtrim((string)$this->app->getTmpRoot(), '/\\') . DIRECTORY_SEPARATOR . 'olap-runtime-repair';
        $handle = @fopen($marker, 'c');
        if($handle === false) return;
        try
        {
            if(!flock($handle, LOCK_EX | LOCK_NB)) return;
            clearstatcache(true, $marker);
            $last = (int)@filemtime($marker);
            if($last > 0 && time() - $last < 60 && filesize($marker) > 0) return;
            ftruncate($handle, 0);
            fwrite($handle, (string)time());
            fflush($handle);

            $status = $this->client()->get(olapConfig::statusURL(), 3);
            $root   = is_array($status) ? (string)($status['dataRoot'] ?? '') : '';
            if($root !== '' && olapConfig::sameLexicalPath($root, olapConfig::dataRoot(), (string)$this->app->getBasePath())) return;
            $this->ensureRuntime();
        }
        catch(Throwable $e)
        {
            /* Repair is opportunistic; the query already reports the error. */
        }
        finally
        {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    private function storedDatasetID(): string
    {
        $id = strtolower($this->settingValue('datasetID'));
        return olapConfig::validDatasetID($id) ? $id : '';
    }

    private function storeDatasetID(string $id, bool $pending): bool
    {
        $setting = $this->app->loadTarget('setting');
        if(!is_object($setting)) return false;
        $saved = $setting->setItem('system.bi.olap.datasetID', $id) && $setting->setItem('system.bi.olap.datasetPending', $pending ? '1' : '0');
        if(!$saved) return false;

        if(!isset($this->app->config->bi)) $this->app->config->bi = new stdclass();
        if(!isset($this->app->config->bi->olap)) $this->app->config->bi->olap = new stdclass();
        $this->app->config->bi->olap->datasetID      = $id;
        $this->app->config->bi->olap->datasetPending = $pending ? '1' : '0';
        olapConfig::configure($this->app->config->bi->olap);
        return true;
    }

    /**
     * 强一致读取 OLAP 配置项，不经过配置缓存。
     */
    private function settingValue(string $key): string
    {
        $setting = $this->app->loadTarget('setting');
        if(!is_object($setting)) return '';
        return trim((string)$setting->getItem('owner=system&module=bi&section=olap&key=' . $key));
    }

    private static function isDatasetError(string $message): bool
    {
        return str_contains($message, 'olap_dataset_mismatch') || str_contains($message, 'olap_dataset_unbound');
    }

    private static function errorCode(string $message): string
    {
        return preg_match('/^([a-z0-9_]{1,64})(?::|$)/', $message, $matches) ? $matches[1] : 'olap_sync_failed';
    }

    private function client(): olapClient
    {
        return $this->client ??= new olapClient();
    }

    private function syncState(): olapSyncState
    {
        return $this->syncState ??= new olapSyncState($this->app->dao, olapConfig::syncLeaseSeconds());
    }

    private function syncService(): olapSyncService
    {
        if($this->syncService === null)
        {
            $this->syncService = new olapSyncService(
                $this->app->dao,
                function(array $payload): ?array
                {
                    $result = $this->publish($payload);
                    if($result === null) throw new RuntimeException($this->lastError ?: 'olap_publish_failed');
                    return $result;
                },
                olapConfig::stagingDir(),
                $this->app->config->db->prefix,
                null,
                fn(string $table): ?array => $this->unpublish($table)
            );
        }
        return $this->syncService;
    }

    private function syncRunner(): olapSyncRunner
    {
        return new olapSyncRunner(
            $this->app->dao,
            $this->syncState(),
            $this->syncService(),
            null,
            $this->app->config->db->prefix,
            fn(string $table): bool => $this->heartbeatSync($table, $this->syncOwner()),
            $this->changeReader(),
            $this->engineState(),
            $this->triggerProvisioner()
        );
    }

    private function engineState(): olapEngineState
    {
        return $this->engineState ??= new olapEngineState($this->app->dao);
    }

    private function triggerProvisioner(): olapTriggerProvisioner
    {
        return $this->triggerProvisioner ??= olapTriggerProvisioner::fromApp($this->app);
    }

    private function captureSpec(string $table): ?array
    {
        return olapSyncConfig::resolved($table) ?? olapSyncConfig::candidates()[$table] ?? null;
    }

    private function changeReader(): olapChangeReader
    {
        return $this->changeReader ??= new olapChangeReader(
            $this->app->dao,
            (string)$this->app->config->db->prefix,
            $this->engineState()
        );
    }

    private function queryGate(): olapQueryGate
    {
        return $this->queryGate ??= new olapQueryGate(
            $this->app->dao,
            $this->syncState(),
            (string)$this->app->config->db->prefix,
            $this->syncRunState(),
            fn(): int => $this->changeReader()->backlog($this->engineState()->captureEpoch())
        );
    }

    private function syncRunState(): olapSyncRunState
    {
        $account = (string)($this->app->user->account ?? '');
        return $this->syncRunState ??= new olapSyncRunState($this->app->dao, null, $account);
    }

    private function syncLease(): olapSyncLease
    {
        return $this->syncLease ??= new olapSyncLease($this->app->dao, olapConfig::syncLeaseSeconds());
    }

    private function acquireSyncLease(string $owner): bool
    {
        $lease = $this->syncLease();
        if($lease->acquire($owner)) return true;
        $this->lastError = $lease->lastError() !== '' ? $lease->lastError() : 'olap_sync_lease_unavailable';
        return false;
    }

    /**
     * 续期全局和当前表租约后转发进度。
     *
     * @param  callable|null $progress
     * @param  string        $owner
     * @access private
     * @return callable
     */
    private function progressWithHeartbeat(?callable $progress, string $owner): callable
    {
        return function(string $table, string $phase, mixed $result) use ($progress, $owner): void
        {
            $this->heartbeatSync($table, $owner);
            if(is_callable($progress)) call_user_func($progress, $table, $phase, $result);
        };
    }

    /**
     * 同步续期表、全局及队列租约。
     *
     * @param  string $table
     * @param  string $owner
     * @access private
     * @return bool
     */
    private function heartbeatSync(string $table, string $owner): bool
    {
        $row = $this->syncState()->get($table);
        if($row !== null && (string)($row->leaseOwner ?? '') === $owner)
        {
            if($this->syncState()->renew($row) === null) throw new RuntimeException('olap_sync_lease_lost');
        }
        if(!$this->syncLease()->renew($owner)) throw new RuntimeException('olap_global_sync_lease_lost');
        if(!empty($GLOBALS['cronQueueHeartbeat']) && is_callable($GLOBALS['cronQueueHeartbeat']))
        {
            if(call_user_func($GLOBALS['cronQueueHeartbeat']) !== true) throw new RuntimeException('cron_queue_lease_lost');
        }
        return true;
    }

    private function syncOwner(): string
    {
        if($this->syncOwner !== '') return $this->syncOwner;
        $host = preg_replace('/[^A-Za-z0-9._-]/', '-', (string)gethostname());
        $node = preg_replace('/[^A-Za-z0-9._-]/', '-', (string)getenv('ZENTAO_NODE_ID'));
        $base = $node !== '' ? $node : $host;
        if($base === '') $base = 'node';
        $this->syncOwner = substr($base . '-' . getmypid() . '-' . bin2hex(random_bytes(4)), 0, 128);
        return $this->syncOwner;
    }

    private function binaryPath(): string
    {
        $name = PHP_OS_FAMILY === 'Windows' ? 'daemon.exe' : 'daemon';
        return $this->app->getBasePath() . 'bin' . DIRECTORY_SEPARATOR . $name;
    }

    /**
     * 获取可执行 PHP CLI，供 daemon 启动持久队列 runner。
     *
     * @access private
     * @return string
     */
    private function phpCLI(): string
    {
        $name        = PHP_OS_FAMILY === 'Windows' ? 'php.exe' : 'php';
        $basePath    = rtrim((string)$this->app->getBasePath(), '/\\');
        $packageRoot = dirname($basePath, 2);
        $candidates  = array(
            getenv('ZENTAO_PHP_CLI') ?: '',
            (string)($this->app->config->phpCLI ?? ''),
            $packageRoot . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . $name,
            $packageRoot . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'php' . DIRECTORY_SEPARATOR . $name,
            $basePath . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'php' . DIRECTORY_SEPARATOR . $name,
        );
        if(PHP_SAPI === 'cli') $candidates[] = PHP_BINARY;
        if(defined('PHP_PREFIX'))
        {
            $prefix = rtrim((string)PHP_PREFIX, '/\\');
            $candidates[] = $prefix . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . $name;
            $candidates[] = $prefix . DIRECTORY_SEPARATOR . $name;
        }
        $candidates[] = rtrim((string)PHP_BINDIR, '/\\') . DIRECTORY_SEPARATOR . $name;

        foreach(array_unique($candidates) as $candidate)
        {
            $resolved = $this->resolvePHPExecutable((string)$candidate);
            if($resolved !== '') return $resolved;
        }
        return '';
    }

    /**
     * 解析并校验 PHP CLI 候选路径。
     *
     * @param  string $candidate
     * @access private
     * @return string
     */
    private function resolvePHPExecutable(string $candidate): string
    {
        $candidate = trim($candidate);
        if($candidate === '') return '';

        $names = array($candidate);
        if(strpbrk($candidate, '/\\') === false)
        {
            $names = array();
            foreach(explode(PATH_SEPARATOR, (string)getenv('PATH')) as $directory)
            {
                $directory = trim($directory);
                if($directory === '' || $directory === '.') continue;
                $names[] = rtrim($directory, '/\\') . DIRECTORY_SEPARATOR . $candidate;
                if(PHP_OS_FAMILY === 'Windows' && !str_ends_with(strtolower($candidate), '.exe')) $names[] = rtrim($directory, '/\\') . DIRECTORY_SEPARATOR . $candidate . '.exe';
            }
        }

        foreach(array_unique($names) as $path)
        {
            if(preg_match('/(?:^|[\\\\\/])(?:php-fpm|php-cgi)[0-9.]*(?:\.exe)?$|(?:^|[\\\\\/])(?:httpd|apache2?)(?:\.exe)?$/i', $path)) continue;
            if(!is_file($path)) continue;
            if(PHP_OS_FAMILY !== 'Windows' && !is_executable($path)) continue;
            return realpath($path) ?: $path;
        }
        return '';
    }

    private function retireExcludedTables(): void
    {
        $tables = olapSyncConfig::excludedTables();
        $hash   = hash('sha256', olapConfig::dataRoot() . "\n" . implode("\n", $tables));
        if($this->retiredExcludedHash === $hash) return;

        $marker = self::joinDataPath('retired-tables');
        if(is_file($marker) && trim((string)@file_get_contents($marker)) === $hash)
        {
            $this->retiredExcludedHash = $hash;
            return;
        }

        foreach($tables as $table)
        {
            if($this->unpublish($table) !== null) continue;
            throw new RuntimeException('olap_unpublish_failed: ' . $table . ': ' . $this->lastError);
        }
        if(@file_put_contents($marker, $hash . "\n", LOCK_EX) === false)
        {
            throw new RuntimeException('olap_retired_tables_marker_failed');
        }
        $this->retiredExcludedHash = $hash;
    }

    private static function joinDataPath(string $file): string
    {
        return rtrim(olapConfig::dataRoot(), '/\\') . DIRECTORY_SEPARATOR . $file;
    }

    private function restartManagerIfBinaryChanged(): void
    {
        $status = $this->managerStatus(2);
        if(isset($status['error']) || empty($status['startedAt'])) return;

        $startedAt = strtotime((string)$status['startedAt']);
        $binaryAt  = @filemtime($this->binaryPath());
        if($startedAt === false || $binaryAt === false || $binaryAt <= $startedAt + 1) return;

        $this->stopManagerAndWait();
        $this->lastError = '';
    }

    /**
     * 停止 Manager 并等待本机控制入口释放。
     *
     * @access private
     * @return void
     */
    private function stopManagerAndWait(): void
    {
        $this->runJSONCommand(array('stop'), 15);
        $deadline = microtime(true) + 5;
        while(microtime(true) < $deadline)
        {
            usleep(100000);
            $current = $this->managerStatus(1);
            if(isset($current['error'])) break;
        }
    }
}
