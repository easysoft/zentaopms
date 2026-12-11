<?php
declare(strict_types=1);
/**
 * The control file of admin module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.cnezsoft.com)
 * @license     ZPL(http://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Chunsheng Wang <chunsheng@cnezsoft.com>
 * @package     admin
 * @version     $Id: control.php 4460 2013-02-26 02:28:02Z chencongzhi520@gmail.com $
 * @link        https://www.zentao.net
 */
class admin extends control
{
    /**
     *
     * @access public
     * @return void
     */
    public function index()
    {
        set_time_limit(0);

        /* 设置导航信息。*/
        /* Set the nav. */
        $this->admin->setMenu();

        /* 处理社区登记。*/
        /* Process community registration. */
        $community = zget($this->config->global, 'community', '');
        if(!$community || $community == 'na')
        {
            $this->view->bind    = false;
            $this->view->ignore  = $community == 'na';
        }
        else
        {
            $this->view->bind    = true;
            $this->view->ignore  = false;
        }

        $this->view->title       = $this->lang->admin->common;
        $this->view->zentaoData  = $this->adminZen->getZentaoData();
        $this->view->dateUsed    = $this->admin->genDateUsed();
        $this->view->hasInternet = $this->admin->checkInternet();
        $this->display();
    }

    /**
     * 分析引擎管理。
     *
     * @access public
     * @return void
     */
    public function olap()
    {
        $this->admin->setMenu();
        $this->loadModel('bi');

        if($_POST)
        {
            $engine   = strtolower(trim((string)($_POST['engine'] ?? '')));
            if($engine === '') $engine = !empty($_POST['enabled']) ? 'duckdb' : 'business';
            if(!in_array($engine, array('business', 'duckdb'), true)) return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->invalidEngine));

            $oldPort  = (int)($this->config->bi->olap->port ?? 8049);
            $oldRoot  = (string)($this->config->bi->olap->dataRoot ?? $this->admin->getOlapDefaultDataRoot());
            $oldSyncInterval = (int)($this->config->bi->olap->syncInterval ?? 15);
            $port         = (int)($_POST['port'] ?? 8049);
            $dataRoot     = trim((string)($_POST['dataRoot'] ?? ''));
            $syncInterval = (int)($_POST['syncInterval'] ?? 15);
            if($engine === 'business')
            {
                $port         = $oldPort;
                $dataRoot     = $oldRoot;
                $syncInterval = $oldSyncInterval;
            }
            $dataRootChanged = !olapConfig::sameLexicalPath($oldRoot, $dataRoot, (string)$this->app->getBasePath());
            $olap = $this->app->service('olap');
            $previousEngine = $olap->engine();
            $switchingToDuckDB = $engine === 'duckdb' && $previousEngine !== 'duckdb';
            if($engine === 'duckdb')
            {
                if($port < 1 || $port > 65535) return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->invalidPort));
                if($dataRoot === '') return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->invalidDataRoot));
                $dataRootError = $olap->validateDataRoot($dataRoot);
                if($dataRootError !== '') return $this->send(array('result' => 'fail', 'message' => $this->formatOlapError($dataRootError)));
                if(!isset($this->lang->admin->olap->syncIntervalList[$syncInterval])) return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->invalidSyncInterval));
                if(!$this->bi->generateBuiltinDuckDBSQL()) return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->generateDuckDBSQLFailed));

                $runtime = $olap->ensureRuntime($port, $dataRoot);
                if(!empty($runtime['error'])) return $this->send(array('result' => 'fail', 'message' => $this->formatOlapError($runtime['error'])));
            }
            if(!$this->admin->updateOlapSyncCron())
            {
                $olap->ensureRuntime($oldPort, $oldRoot);
                return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->syncCronUpdateFailed));
            }
            if($dataRootChanged && !$olap->resetSyncState())
            {
                $olap->ensureRuntime($oldPort, $oldRoot);
                $message = $this->formatOlapLeaseError($olap->lastError(), $this->lang->admin->olap->syncStateResetFailed);
                return $this->send(array('result' => 'fail', 'message' => $message));
            }
            if($switchingToDuckDB)
            {
                $engineState = new olapEngineState($this->dao);
                try
                {
                    $transition = $olap->beginDuckDBEngineSwitch(function() use ($port, $dataRoot, $syncInterval)
                    {
                        $this->loadModel('setting')->setItems('system.bi.olap', array(
                            'engine'       => 'duckdb',
                            'enabled'      => 1,
                            'port'         => $port,
                            'dataRoot'     => $dataRoot,
                            'syncInterval' => $syncInterval,
                        ));
                        if(dao::isError()) throw new RuntimeException((string)dao::getError());
                    });
                }
                catch(Throwable $e)
                {
                    $resetIncomplete = str_contains($e->getMessage(), 'olap_engine_switch_reset_incomplete');
                    $leaseError      = $this->formatOlapLeaseError($e->getMessage(), '');
                    if($leaseError !== '') return $this->send(array('result' => 'fail', 'message' => $leaseError));
                    $this->loadModel('setting')->setItems('system.bi.olap', array(
                        'engine'       => $previousEngine,
                        'enabled'      => $previousEngine === 'duckdb' ? 1 : 0,
                        'port'         => $oldPort,
                        'dataRoot'     => $oldRoot,
                        'syncInterval' => $oldSyncInterval,
                    ));
                    $olap->ensureRuntime($oldPort, $oldRoot);
                    $message = $resetIncomplete ? $this->lang->admin->olap->resetIncomplete : $this->lang->admin->olap->engineSwitchResetFailed;
                    return $this->send(array('result' => 'fail', 'message' => $message));
                }

                $runID = (string)($transition['runID'] ?? '');
                if($runID !== '' && !$this->enqueueOlapTask($runID))
                {
                    $this->bi->failOlapRun($runID, 'olap_queue_enqueue_failed', 'OLAP queue task could not be created.');
                    $engineState->fail('olap_queue_enqueue_failed', 'OLAP queue task could not be created.');
                    return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->enableWorkerStartFailed, 'runID' => $runID, 'queued' => true));
                }
                if(!empty($transition['active'])) $message = $this->lang->admin->olap->enableAlreadyActive;
                elseif(!empty($transition['reused'])) $message = $this->lang->admin->olap->enableQueuedReused;
                else $message = $dataRootChanged ? $this->lang->admin->olap->dataRootChangedQueued : $this->lang->admin->olap->enableQueued;
                return $this->send(array('result' => 'success', 'message' => $message, 'runID' => $runID, 'reused' => !empty($transition['reused']), 'load' => true));
            }

            $activeEngine = $engine;
            $activeEnabled = $activeEngine === 'duckdb' ? 1 : 0;
            $this->loadModel('setting')->setItems('system.bi.olap', array('engine' => $activeEngine, 'enabled' => $activeEnabled, 'port' => $port, 'dataRoot' => $dataRoot, 'syncInterval' => $syncInterval));
            if(dao::isError())
            {
                $olap->ensureRuntime($oldPort, $oldRoot);
                return $this->send(array('result' => 'fail', 'message' => dao::getError()));
            }
            if($engine === 'duckdb' && $dataRootChanged)
            {
                $engineState = new olapEngineState($this->dao);
                $engineState->beginEnabling();
                try
                {
                    $runID = $this->bi->createOlapRun('enable', olapSyncConfig::activeTables());
                }
                catch(Throwable $e)
                {
                    $engineState->fail('olap_enable_queue_failed', $e->getMessage());
                    return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->enableQueueFailed));
                }
                if(!$this->enqueueOlapTask($runID))
                {
                    $this->bi->failOlapRun($runID, 'olap_queue_enqueue_failed', 'OLAP queue task could not be created.');
                    $engineState->fail('olap_queue_enqueue_failed', 'OLAP queue task could not be created.');
                    return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->enableWorkerStartFailed, 'runID' => $runID, 'queued' => true));
                }
                $message = $dataRootChanged ? $this->lang->admin->olap->dataRootChangedQueued : $this->lang->admin->olap->enableQueued;
                return $this->send(array('result' => 'success', 'message' => $message, 'runID' => $runID, 'load' => true));
            }
            if($engine === 'business' && $previousEngine === 'duckdb')
            {
                $engineState = new olapEngineState($this->dao);
                $engineState->beginDisabling();
                set_time_limit(0);
                ignore_user_abort(true);
                session_write_close();
                try
                {
                    $runID = $this->bi->createOlapRun('disable', array_keys($this->bi->getOlapTableStates()));
                    $result = $this->bi->processOlapRun($runID);
                }
                catch(Throwable $e)
                {
                    $engineState->save(array_merge($engineState->get(), array('phase' => 'cleanup_pending', 'lastErrorCode' => 'olap_disable_failed', 'lastError' => $e->getMessage())));
                    return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->disableFailed));
                }
                if(($result['result'] ?? '') !== 'success') return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->disableFailed, 'runID' => $runID, 'load' => true));
                return $this->send(array('result' => 'success', 'message' => $this->lang->admin->olap->disableCompleted, 'runID' => $runID, 'load' => true));
            }
            if($dataRootChanged)
            {
                try
                {
                    $runID = $this->bi->queueOlapFullRebuildAfterDataRootChange();
                    if(!$this->enqueueOlapTask($runID))
                    {
                        $this->bi->failOlapRun($runID, 'olap_queue_enqueue_failed', 'OLAP queue task could not be created.');
                        return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->workerStartFailed, 'runID' => $runID, 'queued' => true, 'load' => true));
                    }
                }
                catch(Throwable $e)
                {
                    return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->dataRootChangedQueueFailed, 'load' => true));
                }
                return $this->send(array('result' => 'success', 'message' => $this->lang->admin->olap->dataRootChangedQueued, 'runID' => $runID, 'load' => true));
            }
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true));
        }

        $runtimeResult    = $this->app->service('olap')->ensureRuntime();
        $settings         = clone $this->config->bi->olap;
        $settings->engine = $this->app->service('olap')->engine();
        $binary           = $this->app->service('olap')->binaryStatus();
        $states           = $this->bi->getOlapTableStates();
        $tableStatistics  = olapSyncConfig::tableStatistics();

        $candidateTables = array();
        foreach(olapSyncConfig::candidates() as $table => $spec)
        {
            $row = $states[$table] ?? null;
            $candidateTables[$table] = array(
                'name'               => $table,
                'sourceType'         => $row->sourceType ?? ($spec['sourceType'] ?? 'builtin'),
                'workflowName'       => $spec['workflowName'] ?? '',
                'enabledPolicy'      => $row->enabledPolicy ?? ($spec['enabledPolicy'] ?? 'disabled'),
                'triggerState'       => $row->triggerState ?? 'absent',
                'status'             => $row->status ?? 'idle',
                'generation'         => (int)($row->activeGeneration ?? 0),
                'lastSuccess'        => $row->lastSuccessAt ?? '',
                'lastError'          => $row->lastError ?? '',
                'permissionGuidance' => $row->permissionGuidance ?? array(),
                'statistics'         => $tableStatistics[$table] ?? array(),
            );
        }

        $this->view->title           = $this->lang->admin->olap->common;
        $this->view->settings        = $settings;
        $this->view->database        = $this->admin->getOlapDatabaseType();
        $this->view->duckdbReady     = $this->app->service('olap')->allReady();
        $this->view->binary          = $binary;
        $this->view->candidateTables = $candidateTables;
        $this->view->olapSummary     = $this->app->service('olap')->statusSummary($states);

        $this->bi->failSupersededEnableRuns();
        $this->view->latestRun = $this->bi->getLatestOlapRun();
        $lastError             = $runtimeResult['error'] ?? $this->app->service('olap')->lastError();
        $this->view->lastError = $lastError === '' ? '' : $this->formatOlapError((string)$lastError);
        $this->display();
    }

    /**
     * 格式化 OLAP 错误信息。
     *
     * @param  string $error
     * @access protected
     * @return string
     */
    protected function formatOlapError(string $error): string
    {
        $messages = array(
            'olap_data_root_empty'                   => $this->lang->admin->olap->invalidDataRoot,
            'olap_data_root_relative'                => $this->lang->admin->olap->dataRootMustBeAbsolute,
            'olap_data_root_invalid'                 => $this->lang->admin->olap->dataRootInvalid,
            'olap_data_root_in_web_root'             => $this->lang->admin->olap->dataRootInWebRoot,
        );
        if(isset($messages[$error])) return $messages[$error];

        $errorText = strtolower($error);
        if(str_contains($errorText, 'daemon_binary_missing')) return $this->lang->admin->olap->binaryMissing;
        $serviceStartFailed = str_contains($errorText, 'olap service exited before becoming healthy')
            || str_contains($errorText, 'olap service readiness timeout')
            || str_contains($errorText, 'start olap service')
            || str_contains($errorText, 'olap_port_in_use')
            || str_contains($errorText, 'address already in use')
            || str_contains($errorText, 'only one usage of each socket address')
            || str_contains($errorText, 'wsaeaddrinuse');
        if($serviceStartFailed) return $this->lang->admin->olap->runtimeStartDiagnosis;
        $startFailed = str_contains($errorText, 'connect control socket')
            || str_contains($errorText, 'daemon manager did not start')
            || str_contains($errorText, 'daemon_command_spawn_failed');
        if($startFailed)
        {
            return $this->lang->admin->olap->runtimeStartFailed;
        }
        if(str_contains($errorText, 'durable queue')) return $this->lang->admin->olap->queueNotRunning;
        return $error;
    }

    /**
     * 格式化 OLAP 全局同步租约错误。
     *
     * @param  string $error
     * @param  string $fallback
     * @access protected
     * @return string
     */
    protected function formatOlapLeaseError(string $error, string $fallback): string
    {
        $messages = array(
            'olap_sync_in_progress'                => $this->lang->admin->olap->syncInProgress,
            'olap_sync_lease_conflict'             => $this->lang->admin->olap->syncLeaseConflict,
            'olap_sync_lease_unavailable'          => $this->lang->admin->olap->syncLeaseUnavailable,
            'olap_sync_lease_transaction_conflict' => $this->lang->admin->olap->syncLeaseUnavailable,
            'olap_sync_lease_transaction_failed'   => $this->lang->admin->olap->syncLeaseUnavailable,
            'olap_sync_lease_internal_error'       => $this->lang->admin->olap->syncLeaseUnavailable,
            'olap_database_time_failed'            => $this->lang->admin->olap->syncLeaseUnavailable,
        );
        return $messages[$error] ?? $fallback;
    }

    /**
     * 获取同步操作前的全局锁提示。
     *
     * @param  object $olap
     * @access protected
     * @return string
     */
    protected function olapSyncLockMessage(object $olap): string
    {
        $error = $olap->syncLockError();
        if($error === '') return '';
        return $this->formatOlapLeaseError($error, $this->lang->admin->olap->syncInProgress);
    }

    /**
     * AJAX: 获取 OLAP 当前状态。
     *
     * @access public
     * @return void
     */
    public function ajaxOlapStatus()
    {
        session_write_close();
        $this->loadModel('bi');
        $states = $this->bi->getOlapTableStates();
        $this->bi->failSupersededEnableRuns();
        $result = array(
            'result'  => 'success',
            'binary'  => $this->app->service('olap')->binaryStatus(),
            'run'     => $this->bi->getLatestOlapRun(),
            'tables'  => $states,
        );
        if(!empty($_GET['health'])) $result['summary'] = $this->app->service('olap')->statusSummary($states);
        return $this->send($result);
    }

    /**
     * AJAX: 立即重建选中表。
     *
     * @access public
     * @return void
     */
    public function ajaxOlapRebuild()
    {
        session_write_close();

        $olap = $this->app->service('olap');
        $this->loadModel('bi');
        $tables = olapSyncConfig::normalizeTables($_POST['tables'] ?? array());
        if(!$tables) return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->selectTable));
        $disabledTables = array_values(array_diff($tables, olapSyncConfig::activeTables()));
        if($disabledTables)
        {
            $message = count($disabledTables) > 3 ? sprintf($this->lang->admin->olap->rebuildDisabledCount, count($disabledTables)) : sprintf($this->lang->admin->olap->rebuildDisabledTables, implode(', ', $disabledTables));
            return $this->send(array(
                'result'         => 'fail',
                'type'           => 'warning',
                'message'        => $message,
                'disabledTables' => $disabledTables,
            ));
        }
        $lockMessage = $this->olapSyncLockMessage($olap);
        if($lockMessage !== '') return $this->send(array('result' => 'fail', 'type' => 'warning', 'message' => $lockMessage));

        try
        {
            $runID = $this->bi->createOlapRun('manual', $tables);
            if(!$this->enqueueOlapTask($runID))
            {
                $this->bi->failOlapRun($runID, 'olap_queue_enqueue_failed', 'OLAP queue task could not be created.');
                return $this->send(array('result' => 'fail', 'runID' => $runID, 'message' => $this->lang->admin->olap->workerStartFailed));
            }
        }
        catch(Throwable $e)
        {
            return $this->send(array('result' => 'fail', 'message' => $e->getMessage()));
        }
        return $this->send(array('result' => 'success', 'runID' => $runID, 'queued' => true, 'message' => $this->lang->admin->olap->rebuildStarted));
    }

    /**
     * 保存表级同步策略。
     *
     * @access public
     * @return void
     */
    public function ajaxOlapTablePolicy()
    {
        $this->app->service('olap');
        $tables        = olapSyncConfig::normalizeTables($_POST['tables'] ?? ($_POST['table'] ?? array()));
        $enabledPolicy = strtolower(trim((string)($_POST['enabledPolicy'] ?? '')));
        if(empty($tables)) return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->invalidTable));
        if(!in_array($enabledPolicy, array('core', 'on_demand', 'disabled', 'forbidden'), true)) return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->invalidTablePolicy));

        $candidates = olapSyncConfig::candidates();
        $state      = new olapSyncState($this->dao);
        $saved      = array();
        $failed     = array();
        $lastMessage = '';
        foreach($tables as $table)
        {
            if($state->setPolicy($table, $enabledPolicy, $candidates[$table] ?? null, false))
            {
                $saved[] = $table;
                continue;
            }
            $failed[] = $table;
            $lastMessage = $this->lang->admin->olap->saveTablePolicyFailed;
        }
        olapSyncConfig::clearCache();
        if(empty($saved)) return $this->send(array('result' => 'fail', 'message' => $lastMessage, 'failed' => $failed));
        $message = $failed ? sprintf($this->lang->admin->olap->tablePolicyPartial, count($saved), count($failed)) . ' ' . $lastMessage : $this->lang->saveSuccess;
        return $this->send(array('result' => 'success', 'message' => $message, 'saved' => $saved, 'failed' => $failed, 'load' => true));
    }

    /**
     * 保存勾选式同步状态。
     *
     * @access public
     * @return void
     */
    public function ajaxOlapSyncStatus()
    {
        $olap       = $this->app->service('olap');
        $tables     = olapSyncConfig::normalizeTables($_POST['enabledTables'] ?? array());
        if(!$tables) return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->selectEnableTable));
        $lockMessage = $this->olapSyncLockMessage($olap);
        if($lockMessage !== '') return $this->send(array('result' => 'fail', 'type' => 'warning', 'message' => $lockMessage));
        $selected   = array_fill_keys($tables, true);
        $candidates = olapSyncConfig::candidates();
        $state      = new olapSyncState($this->dao);
        $enabled    = $state->enabled();
        $changed    = array();
        $runTables  = array();
        $failed     = array();

        foreach(array_keys($selected) as $table)
        {
            if(!isset($candidates[$table]))
            {
                $failed[$table] = $this->lang->admin->olap->invalidTable;
                continue;
            }
            if(!isset($enabled[$table]))
            {
                $policy = (string)($candidates[$table]['enabledPolicy'] ?? 'on_demand');
                if($policy !== 'core') $policy = 'on_demand';
                if(!$state->setPolicy($table, $policy, $candidates[$table], false))
                {
                    $failed[$table] = $this->lang->admin->olap->saveTablePolicyFailed;
                    continue;
                }
                $changed[] = $table;
            }

            $row = $state->get($table);
            if(in_array($table, $changed, true) || $row === null || (string)($row->triggerState ?? 'absent') !== 'installed' || (string)($row->status ?? 'idle') !== 'ready') $runTables[] = $table;
        }
        olapSyncConfig::clearCache();

        if($failed && !$changed && !$runTables) return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->syncStatusSaveFailed, 'failed' => array_keys($failed)));

        $runID = '';
        $queueFailed = false;
        if($runTables && (new olapEngineState($this->dao))->engine() === 'duckdb')
        {
            try
            {
                $this->loadModel('bi');
                $runID = $this->bi->createOlapRun('on_demand', array_values(array_unique($runTables)));
                if(!$this->enqueueOlapTask($runID))
                {
                    $this->bi->failOlapRun($runID, 'olap_queue_enqueue_failed', 'OLAP queue task could not be created.');
                    $queueFailed = true;
                }
            }
            catch(Throwable $e)
            {
                error_log('OLAP sync trigger queue failed: ' . $e->getMessage());
                return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->syncTriggerQueueFailed, 'failed' => array_keys($failed)));
            }
        }

        if($queueFailed) return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->workerStartFailed, 'runID' => $runID, 'queued' => true, 'changed' => $changed, 'failed' => array_keys($failed)));
        $message = $failed ? sprintf($this->lang->admin->olap->tablePolicyPartial, count($changed), count($failed)) : $this->lang->admin->olap->syncStatusSaved;
        return $this->send(array('result' => 'success', 'message' => $message, 'changed' => $changed, 'failed' => array_keys($failed), 'runID' => $runID, 'load' => true));
    }

    /**
     * 关闭勾选表的同步触发器。
     *
     * @access public
     * @return void
     */
    public function ajaxOlapTriggerDisable()
    {
        $olap   = $this->app->service('olap');
        $tables = olapSyncConfig::normalizeTables($_POST['tables'] ?? array());
        if(!$tables) return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->selectDisableTable));
        $lockMessage = $this->olapSyncLockMessage($olap);
        if($lockMessage !== '') return $this->send(array('result' => 'fail', 'type' => 'warning', 'message' => $lockMessage));

        $candidates      = olapSyncConfig::candidates();
        $state           = new olapSyncState($this->dao);
        $changed         = array();
        $runTables       = array();
        $failed          = array();
        $disabledPolicy  = 'disabled';

        foreach($tables as $table)
        {
            if(!isset($candidates[$table]))
            {
                $failed[$table] = $this->lang->admin->olap->invalidTable;
                continue;
            }

            $row = $state->get($table);
            if(!$state->setPolicy($table, $disabledPolicy, $candidates[$table], false))
            {
                $failed[$table] = $this->lang->admin->olap->saveTablePolicyFailed;
                continue;
            }
            $changed[] = $table;

            $triggerState = (string)($row->triggerState ?? 'absent');
            if(in_array($triggerState, array('installed', 'requested', 'removing', 'error'), true)) $runTables[] = $table;
        }
        olapSyncConfig::clearCache();

        if($failed && !$changed) return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->syncStatusSaveFailed, 'failed' => array_keys($failed)));

        $runID = '';
        $queueFailed = false;
        if($runTables)
        {
            try
            {
                $this->loadModel('bi');
                $runID = $this->bi->createOlapRun('trigger_disable', array_values(array_unique($runTables)));
                if(!$this->enqueueOlapTask($runID))
                {
                    $this->bi->failOlapRun($runID, 'olap_queue_enqueue_failed', 'OLAP queue task could not be created.');
                    $queueFailed = true;
                }
            }
            catch(Throwable $e)
            {
                error_log('OLAP trigger disable queue failed: ' . $e->getMessage());
                return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->syncTriggerQueueFailed, 'failed' => array_keys($failed)));
            }
        }

        if($queueFailed) return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->workerStartFailed, 'runID' => $runID, 'queued' => true, 'changed' => $changed, 'failed' => array_keys($failed)));
        $message = $failed ? sprintf($this->lang->admin->olap->tablePolicyPartial, count($changed), count($failed)) : $this->lang->admin->olap->syncStatusSaved;
        return $this->send(array('result' => 'success', 'message' => $message, 'changed' => $changed, 'failed' => array_keys($failed), 'runID' => $runID, 'load' => true));
    }

    /**
     * 重试安装指定表的触发器。
     *
     * @access public
     * @return void
     */
    public function ajaxOlapTriggerRetry()
    {
        $this->app->service('olap');
        $table = trim((string)($_POST['table'] ?? ''));
        if($table === '') return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->invalidTable));
        $state = new olapSyncState($this->dao);
        if(!$state->requestTrigger($table)) return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->retryTriggerFailed));
        $engineState = new olapEngineState($this->dao);
        $current = $engineState->get();
        $runID = '';
        $transitionRetry = false;
        $queueFailed = false;
        try
        {
            $this->loadModel('bi');
            if(in_array((string)($current['phase'] ?? ''), array('enabling_failed', 'capture_broken', 'cleanup_pending'), true))
            {
                $transitionRetry = true;
                $engineState->beginEnabling();
                $tables = olapSyncConfig::activeTables();
                if(!in_array($table, $tables, true)) $tables[] = $table;
                $runID = $this->bi->createOlapRun('enable', $tables);
            }
            else
            {
                $runID = $this->bi->createOlapRun('on_demand', array($table));
            }
            if(!$this->enqueueOlapTask($runID))
            {
                $this->bi->failOlapRun($runID, 'olap_queue_enqueue_failed', 'OLAP queue task could not be created.');
                if($transitionRetry) $engineState->fail('olap_queue_enqueue_failed', 'OLAP queue task could not be created.');
                $queueFailed = true;
            }
        }
        catch(Throwable $e)
        {
            error_log('OLAP trigger retry queue failed: ' . $e->getMessage());
            if($runID !== '') $this->bi->failOlapRun($runID, 'olap_trigger_retry_failed', $e->getMessage());
            if($transitionRetry) $engineState->fail('olap_trigger_retry_failed', $e->getMessage());
            return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->retryTriggerFailed));
        }
        if($queueFailed) return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->olap->workerStartFailed, 'runID' => $runID, 'queued' => true));
        return $this->send(array('result' => 'success', 'message' => $this->lang->admin->olap->retryTriggerQueued, 'runID' => $runID, 'load' => true));
    }

    /**
     * 将 OLAP 运行加入持久队列，由 daemon consumer 执行。
     *
     * @param  string $runID
     * @access private
     * @return bool
     */
    private function enqueueOlapTask(string $runID): bool
    {
        session_write_close();

        $olap    = $this->app->service('olap');
        $runtime = $olap->ensureRuntime();
        if(!empty($runtime['error']))
        {
            $error = (string)$runtime['error'];
            $recoverable = str_contains($error, 'apply_failed')
                || str_contains($error, 'OLAP service readiness timeout')
                || str_contains($error, 'OLAP service exited before becoming healthy');
            if(!$recoverable)
            {
                error_log('OLAP queue is unavailable: ' . $error);
                return false;
            }

            $deadline = microtime(true) + 5;
            $ready    = false;
            do
            {
                $status = $olap->managerStatus(2);
                $service = is_array($status['service'] ?? null) ? $status['service'] : array();
                $queue   = is_array($status['queue'] ?? null) ? $status['queue'] : array();
                $ready   = !empty($service['healthy']) && !empty($queue['enabled']) && !empty($queue['healthy']);
                if($ready) break;
                usleep(200000);
            }
            while(microtime(true) < $deadline);

            if(!$ready)
            {
                error_log('OLAP queue is unavailable after runtime recovery: ' . $error);
                return false;
            }
            error_log('OLAP runtime recovered while queueing task: ' . $error);
        }

        $this->loadModel('bi');
        $account = (string)($this->app->user->account ?? 'system');
        if($this->bi->enqueueOlapRun($runID, $account)) return true;

        error_log('OLAP queue task could not be created: ' . $runID);
        return false;
    }

    /**
     * 获取禅道官网数据。
     * Get zentao.net data by api.
     *
     * @access public
     * @return void
     */
    public function ajaxSetZentaoData()
    {
        session_write_close();
        if(helper::isIntranet()) return $this->send(array('result' => 'ignore'));

        if($this->admin->checkInternet())
        {
            $lastSyncDate = !empty($this->config->zentaoWebsite->lastSyncDate) ? $this->config->zentaoWebsite->lastSyncDate : '';
            $nextWeek     = date('Y-m-d', strtotime('-7 days'));

            $needSync   = empty($lastSyncDate) || $lastSyncDate <= $nextWeek;
            $zentaoData = $this->adminZen->getZentaoData();

            if($needSync || empty($zentaoData->plugins))  $this->adminZen->syncExtensions('plugin', 6);
            if($needSync || empty($zentaoData->patches))  $this->adminZen->syncExtensions('patch', 5);
            if($needSync || empty($zentaoData->dynamics)) $this->adminZen->syncDynamics(3);
            if($needSync || empty($zentaoData->classes))  $this->adminZen->syncPublicClasses(3);

            if($needSync) $this->loadModel('setting')->setItem('system.common.zentaoWebsite.lastSyncDate', date('Y-m-d'));
        }

        return $this->send(array('result' => 'success'));
    }

    /**
     * 系统安全设置。
     * System security Settings.
     *
     * @access public
     * @return void
     */
    public function safe()
    {
        if($_POST)
        {
            $data = form::data()->get();
            $this->loadModel('setting')->setItems('system.common.safe', $data);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true));
        }

        $this->view->title  = $this->lang->admin->safe->common . $this->lang->hyphen . $this->lang->admin->safe->set;
        $this->view->gdInfo = function_exists('gd_info') ? gd_info() : array();
        $this->display();
    }

    /**
     * 弱口令扫描。
     * Check weak user.
     *
     * @access public
     * @return void
     */
    public function checkWeak()
    {
        $this->view->title     = $this->lang->admin->safe->common . $this->lang->hyphen . $this->lang->admin->safe->checkWeak;
        $this->view->weakUsers = $this->loadModel('user')->getWeakUsers();
        $this->display();
    }

    /**
     * ZDOO集成。
     * Config sso for ranzhi.
     *
     * @access public
     * @return void
     */
    public function sso()
    {
        if(!empty($_POST))
        {
            $data = form::data()->get();
            if(!$data->turnon) $data->redirect = $data->turnon;
            $this->loadModel('setting')->setItems('system.sso', $data);

            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => inlink('sso')));
        }

        $this->loadModel('sso');
        if(!isset($this->config->sso)) $this->config->sso = new stdclass();

        $this->view->title    = $this->lang->admin->sso;
        $this->view->turnon   = isset($this->config->sso->turnon)   ? $this->config->sso->turnon   : 1;
        $this->view->redirect = isset($this->config->sso->redirect) ? $this->config->sso->redirect : 0;
        $this->view->addr     = isset($this->config->sso->addr)     ? $this->config->sso->addr     : '';
        $this->view->key      = isset($this->config->sso->key)      ? $this->config->sso->key      : '';
        $this->view->code     = isset($this->config->sso->code)     ? $this->config->sso->code     : '';
        $this->display();
    }

    /**
     * 系统功能配置。
     * Set closed features config.
     *
     * @access public
     * @return void
     */
    public function setModule()
    {
        $this->loadModel('setting');
        $this->loadModel('project');

        if($_POST)
        {
            $data           = form::data()->get();
            $closedFeatures = array();
            foreach($this->config->featureGroup as $group => $features)
            {
                foreach($features as $feature)
                {
                    $code = $group . ucfirst($feature);
                    if(empty($data->module[$code])) $closedFeatures[] = $code;
                }
            }

            foreach($closedFeatures as $closedFeature)
            {
                if(in_array($closedFeature, array('productER', 'productUR')))
                {
                    $this->project->unlinkStoryByType(0, $closedFeature == 'productER' ? 'epic' : 'requirement');
                }

                /* 关闭项目变更后将交付物解冻。*/
                if($closedFeature == 'projectChange')
                {
                    $deliverableReviewPairs = $this->admin->getDeliverableReviewPairs();
                    if(!empty($deliverableReviewPairs)) $this->loadModel('deliverable')->setFrozen(array_filter($deliverableReviewPairs), '', 'all');
                }
            }

            $enableER = $this->config->edition == 'ipd' ? 1 : zget($data->module, 'productER', 0);
            $URAndSR  = $this->config->edition == 'ipd' ? 1 : zget($data->module, 'productUR', 0);

            $this->setting->setItem('system.common.closedFeatures', implode(',', $closedFeatures));
            $this->setting->setItem('system.common.global.scoreStatus', zget($data->module, 'myScore', 0));
            $this->setting->setItem('system.custom.enableER', $enableER);
            $this->setting->setItem('system.custom.URAndSR',  $URAndSR);
            $this->setting->setItem('system.common.setCode', in_array('otherSetCode', $closedFeatures) ? 0 : 1);
            $this->loadModel('custom')->processMeasrecordCron();
            $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'callback' => '$.apps.updateAppsMenu(true);loadCurrentPage();'));
        }

        $closedFeatures = $this->setting->getItem('owner=system&module=common&section=&key=closedFeatures');
        if(empty($this->config->setCode) && strpos(",{$closedFeatures},", ',otherSetCode,') === false) $closedFeatures .= ',otherSetCode';

        $this->view->title            = $this->lang->admin->setModuleIndex;
        $this->view->closedFeatures   = $closedFeatures;
        $this->view->useScore         = $this->setting->getItem('owner=system&module=common&global&key=scoreStatus');
        $this->view->disabledFeatures = $this->setting->getItem('owner=system&module=common&section=&key=disabledFeatures');
        $this->display();
    }

    /**
     * 设置日志保存天数。
     * Set save days of log.
     *
     * @access public
     * @return void
     */
    public function log()
    {
        if($_POST)
        {
            $days = form::data()->get()->days;
            if(!validater::checkInt($days)) return $this->send(array('result' => 'fail', 'message' => array('days' => sprintf($this->lang->admin->notice->int, $this->lang->admin->days))));

            $this->loadModel('setting')->setItem('system.admin.log.saveDays', (string)$days);
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true, 'closeModal' => true));
        }

        $this->app->loadLang('webhook');

        $this->view->title = $this->lang->webhook->setting;
        $this->display();
    }

    /**
     * 删除过期日志。
     * Delete logs older than save days.
     *
     * @access public
     * @return bool
     */
    public function deleteLog()
    {
        $this->app->service('log')->prune();
        return true;
    }

    /**
     * 重置密码设置。
     * Reset password setting.
     *
     * @access public
     * @return void
     */
    public function resetPWDSetting()
    {
        if($_POST)
        {
            $resetPWDByMail = form::data()->get()->resetPWDByMail;
            $this->loadModel('setting')->setItem('system.common.resetPWDByMail', (string)$resetPWDByMail);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true));
        }

        $this->view->title = $this->lang->admin->resetPWDSetting;
        $this->display();
    }

    /**
     * 表引擎。
     * Show table engine.
     *
     * @access public
     * @return void
     */
    public function tableEngine()
    {
        $this->view->title        = $this->lang->admin->tableEngine;
        $this->view->tableEngines = $this->config->db->driver == 'mysql' ? $this->loadModel('upgrade')->getMyISAMTables(false) : array();
        $this->display();
    }

    /**
     * 字符集。
     * Convert table charset.
     *
     * @access public
     * @return void
     */
    public function charset()
    {
        $charsetTables = [];
        if($this->config->db->driver == 'mysql')
        {
            try
            {
                $this->loadModel('upgrade')->convertDatabaseCharset();
                $charsetTables = $this->upgrade->getCharsetDiffTables(false);
            }
            catch(Throwable $e)
            {
                $charsetTables = [];
            }
        }
        $this->view->title         = $this->lang->admin->charset;
        $this->view->charsetTables = $charsetTables;
        $this->display();
    }

    /**
     * 数据库视图。
     * Regenerate database views.
     *
     * @access public
     * @return void
     */
    public function dbview()
    {
        $viewNames = array_column($this->loadModel('upgrade')->getViews(), 'name');
        $this->view->title     = $this->lang->admin->dbView;
        $this->view->viewNames = $viewNames;
        $this->view->viewCount = count($viewNames);
        $this->display();
    }

    /**
     * 更新度量库表的索引。
     * Upgrade metriclib table index.
     *
     * @param  int    $key
     * @access public
     * @return void
     */
    public function metriclib(int $key = 0)
    {
        $sql = $this->config->admin->metricLib->updateSQLs[$key] ?? '';
        if($sql)
        {
            set_time_limit(0);
            session_write_close();

            try
            {
                $this->dbh->exec($sql);
            }
            catch(PDOException $e){}
            if(isset($this->config->admin->metricLib->updateSQLs[++$key])) return $this->send(['result' => 'success', 'key' => $key]);
            return $this->send(['result' => 'success']);
        }

        $this->view->title = $this->lang->admin->metricLib->common;
        $this->display();
    }

    /**
     * 更换单表引擎为InnoDB。
     * Ajax change one table engine.
     *
     * @param  string $table
     * @access public
     * @return void
     */
    public function ajaxChangeTableEngine(string $table = '')
    {
        session_write_close();

        $response = array('result' => 'success', 'message' => '');
        if(empty($table) || $this->config->db->driver != 'mysql') return $this->send($response);

        $table = str_replace('`', '', $table);

        $this->loadModel('upgrade');

        /* 白名单校验，避免传入任意表名执行 ALTER。Whitelist check to avoid arbitrary ALTER. */
        if(!$this->upgrade->isTable($table)) return $this->send($response);

        /* 已非 MyISAM 直接成功。Already converted. */
        if(strtolower($this->upgrade->getTableEngine($table)) != 'myisam') return $this->send($response);

        /* MySQL 5.6 以下跳过 searchindex 表，避免全文索引失效。Skip searchindex tables on MySQL below 5.6. */
        if(stripos($table, 'searchindex') !== false && $this->loadModel('install')->getDatabaseVersion() < 5.6) return $this->send($response);

        /* 检查表是否被占用。Check whether the table is busy. */
        try
        {
            $dbProcesses = $this->dbh->query("SHOW PROCESSLIST")->fetchAll();
            foreach($dbProcesses as $dbProcess)
            {
                if($dbProcess->db != $this->config->db->name) continue;
                if(!empty($dbProcess->Info) && strpos($dbProcess->Info, " {$table} ") !== false)
                {
                    $response['message'] = sprintf($this->lang->admin->changingTable, $table);
                    return $this->send($response);
                }
            }
        }
        catch(PDOException $e){}

        try
        {
            if($this->upgrade->getTableEngine($table) == 'MyISAM')
            {
                $sql = "ALTER TABLE `{$table}` ENGINE='InnoDB'";
                $this->dbh->exec($sql);
            }
            $response['message'] = sprintf($this->lang->admin->changeSuccess, $table);
        }
        catch(PDOException $e)
        {
            $response['result']  = 'fail';
            $response['message'] = sprintf($this->lang->admin->changeFail, $table, htmlspecialchars($e->getMessage()));
        }

        return $this->send($response);
    }

    /**
     * 通过 ajax 请求转换表字符集。
     * Ajax convert table charset.
     *
     * @param  string $table
     * @access public
     * @return void
     */
    public function ajaxChangeCharset(string $table = '')
    {
        session_write_close();

        $response = array('result' => 'success', 'message' => '');
        if(empty($table) || $this->config->db->driver != 'mysql') return $this->send($response);

        $table = str_replace('`', '', $table);

        $this->loadModel('upgrade');
        /* 白名单校验，避免传入任意表名执行 ALTER。Whitelist check to avoid arbitrary ALTER. */
        if(!$this->upgrade->isTable($table)) return $this->send($response);

        if($this->upgrade->convertTableCharset($table))
        {
            $response['message'] = sprintf($this->lang->admin->charsetSuccess, $table);
        }
        else
        {
            $errors = $this->upgrade->getError();
            $response['result']  = 'fail';
            $response['message'] = sprintf($this->lang->admin->charsetFail, $table, htmlspecialchars((string)end($errors)));
        }

        return $this->send($response);
    }

    /**
     * 通过 ajax 请求重建单个数据库视图。
     * Ajax regenerate one database view.
     *
     * @param  string $view
     * @access public
     * @return void
     */
    public function ajaxRegenerateView(string $view = '')
    {
        session_write_close();

        $response = array('result' => 'success', 'message' => '');
        if(empty($view)) return $this->send($response);

        $this->loadModel('upgrade');
        if(!$this->upgrade->regenerateView($view))
        {
            $response['result']  = 'fail';
            $response['message'] = sprintf($this->lang->admin->dbViewFail, $view);
        }

        return $this->send($response);
    }

    /**
     * 设置1.5级后台下拉菜单。
     * AJAX: Get drop menu.
     *
     * @param  string $currentMenuKey
     * @access public
     * @return void
     */
    public function ajaxGetDropMenu(string $currentMenuKey = '')
    {
        $this->admin->checkPrivMenu();

        $data = array();
        foreach($this->lang->admin->menuList as $menuKey => $menuGroup)
        {
            if($this->config->vision == 'lite' && !in_array($menuKey, $this->config->admin->liteMenuList)) continue;

            $data[] = array(
                'id'         => $menuKey,
                'name'       => $menuKey,
                'content'    => array('html' => "<div class='flex items-center my-0.5'>" . (!empty($menuGroup['icon']) ? "<i class='icon icon-{$menuGroup['icon']} svg-icon mr-2 rounded-lg content-center bg-{$menuGroup['bg']} text-white'></i>" : "<img class='mr-2' src='static/svg/admin-{$menuKey}.svg'/>") . " {$menuGroup['name']}</div>"),
                'text'       => $menuGroup['name'],
                'titleClass' => 'hidden',
                'type'       => 'item',
                'disabled'   => $menuGroup['disabled'],
                'url'        => $menuGroup['link'],
                'active'     => $currentMenuKey == $menuKey,
                'rootClass'  => 'admin-menu-item',
                'attrs'      => array('disabled' => $menuGroup['disabled'])
            );
        }

        $this->view->data = $data;
        $this->display();
    }

    /**
     * 将队列中的SQL语句同步到SQLite中。
     * Execute sql from SQLite queue.
     *
     * @access public
     * @return void
     */
    public function execSqliteQueue()
    {
        $now = helper::now();
        $sqlite = $this->app->connectSqlite();

        $querys = $this->dao->select('*')->from(TABLE_SQLITE_QUEUE)->where('status')->eq('wait')->fetchAll();

        $sqlite->beginTransaction();
        foreach($querys as $query)
        {
            $sqlite->exec($query->sql);
            $this->dao->update(TABLE_SQLITE_QUEUE)
                ->set('status')->eq('done')
                ->set('`execDate`')->eq($now)
                ->where('id')->eq($query->id)
                ->exec();
        }
        $sqlite->commit();

        echo 'success';
    }

    /**
     *  绑定社区账号。
     *  Bind community account.
     *
     * @access public
     * @return void
     */
    public function register()
    {
        if($this->loadModel('user')->isLogon() && !$this->app->user->admin) $this->locate(helper::createLink('user', 'deny', 'module=admin&method=register'));

        $bindCommunity = $this->config->admin->register->bindCommunity == 'true';
        $agreeUX       = $this->config->admin->register->agreeUX == 'true';

        $this->view->bindCommunity = $bindCommunity;
        $this->view->agreeUX       = $agreeUX;

        if($bindCommunity)
        {
            if(!$this->loadModel('user')->isLogon()) $this->locate(helper::createLink('user', 'deny', 'module=admin&method=register'));
            $bindCommunityMobile = $this->config->admin->register->bindCommunityMobile;
            $this->view->bindCommunityMobile = $bindCommunityMobile;
        }
        else
        {
            if(!empty($_POST))
            {
                $data = form::data($this->config->admin->form->register)->get();

                $apiRoot    = $this->config->admin->register->apiRoot;
                $apiURL     = $apiRoot . "/user-apiRegister.json";

                if(empty($this->config->global->sn)) $this->loadModel('setting')->setSN();
                $httpData['sn']     = $this->config->global->sn;
                $httpData['mobile'] = $data->mobile;
                $httpData['code']   = $data->code;
                $httpData['token']  = md5(session_id());

                $response = common::http($apiURL, $httpData);

                $response = json_decode($response, true);

                if(isset($response['result']) && $response['result'] == 'success')
                {
                    $this->loadModel('setting')->setItem('system.admin.register.bindCommunity', 'true');
                    $this->loadModel('setting')->setItem('system.admin.register.bindCommunityMobile', $data->mobile);
                    $this->config->admin->register->bindCommunity = 'true';
                    $this->config->admin->register->bindCommunityMobile = $data->mobile;

                    $agreeUX = $data->agreeUX;
                    $agreeUX = $agreeUX == 'on' ? 'true' : 'false';
                    $this->loadModel('setting')->setItem('system.admin.register.agreeUX', $agreeUX);
                    $this->config->admin->agreeUX = $agreeUX;

                    $eventData = new stdClass();
                    $eventData->fingerprint = $data->fingerprint;
                    $eventData->location    = 'join-community';
                    $this->loadModel('misc')->sendInstallEvent($eventData);

                    $callBack = $this->loadModel('user')->isLogon() ? 'loadToRegister()' : 'loadToIndex()';

                    return $this->send(array('result' => 'success', 'message' => $this->lang->admin->community->joinSuccess, 'callback' => $callBack));
                }
                return $this->send(array('result' => 'fail', 'message' => isset($response['message']) ? $response['message'] : $this->lang->admin->community->loginFailed));
            }
        }

        $this->view->title = $this->lang->admin->community->registerTitle;
        $this->display();
    }

    /**
     *  解绑社区账号
     *  Unbind community account。
     *
     * @access public
     * @return void
     */
    public function unBindCommunity()
    {
        $this->loadModel('setting')->setItem('system.admin.register.bindCommunity', 'false');
        $this->loadModel('setting')->setItem('system.admin.register.bindCommunityMobile', '');
        $this->loadModel('setting')->setItem('system.admin.register.agreeUX', 'false');
        $this->config->admin->register->bindCommunity       = 'false';
        $this->config->admin->register->bindCommunityMobile = '';
        $this->config->admin->register->agreeUX             = 'false';
        return $this->send(array('result' => 'success', 'message' => $this->lang->admin->community->unBind->success, 'load' => inlink('register')));
    }

    /**
     *  切换同意改进计划
     *  Change the agreement to improve the plan。
     *
     * @access public
     * @return void
     */
    public function changeAgreeUX()
    {
        $agreeUX = $this->post->agreeUX;
        $this->loadModel('setting')->setItem('system.admin.register.agreeUX', $agreeUX);
        $this->config->admin->register->agreeUX = $agreeUX;
        $message = $agreeUX == 'true' ? $this->lang->admin->community->uxPlan->agree : $this->lang->admin->community->uxPlan->cancel;
        return $this->send(array('result' => 'success', 'message' => $message));
    }

    /**
     *  获取图形验证码
     *  Obtain graphical captcha。
     *
     * @access public
     * @return void
     */
    public function getCaptcha()
    {
        $apiRoot    = $this->config->admin->register->apiRoot;
        $apiURL     = $apiRoot . "/guarder-apiGetCaptcha.json";

        $httpData['token'] = md5(session_id());

        $response = common::http($apiURL, $httpData);
        $response = json_decode($response, true);
        return $this->send($response);
    }

    /**
     *  发动短信验证码
     *  Activate SMS verification code
     *
     * @access public
     * @return void
     */
    public function sendCode()
    {
        $apiRoot    = $this->config->admin->register->apiRoot;
        $apiURL     = $apiRoot . "/sms-apiSendCode.json";

        $_POST['token'] = md5(session_id());

        $response   = common::http($apiURL, $_POST);
        $response   = json_decode($response, true);
        return $this->send($response);
    }

    /**
     *  用户体验改进计划详情
     *
     * @access public
     * @return void
     */
    public function planModal()
    {
        $this->display();
    }

    /**
     *  填写信息表单
     *
     * @access public
     * @return void
     */
    public function giftPackage()
    {
        if(!empty($_POST))
        {
            $data = form::data($this->config->admin->form->giftPackage)->get();

            $bindCommunityMobile = $this->config->admin->register->bindCommunityMobile;
            if(!$bindCommunityMobile) return $this->send(array('result' => 'fail', 'message' => $this->lang->admin->community->giftPackageFailed));

            $apiRoot    = $this->config->admin->register->apiRoot;
            $apiURL     = $apiRoot . "/user-apiSaveProfile.json";

            if(empty($this->config->global->sn)) $this->loadModel('setting')->setSN();
            $httpData['sn']             = $this->config->global->sn;
            $httpData['nickname']       = $data->nickname;
            $httpData['position']       = $data->position;
            $httpData['company']        = $data->company;
            $httpData['solvedProblems'] = json_encode($data->solvedProblems);
            $httpData['mobile']         = $bindCommunityMobile;
            $httpData['token']          = md5(session_id());

            $response = common::http($apiURL, $httpData);

            $response = json_decode($response, true);

            if(isset($response['result']) && $response['result'] == 'success')
            {
                return $this->send(array('result' => 'success', 'message' => $this->lang->admin->community->giftPackageSuccess, 'closeModal' => true));
            }
            return $this->send(array('result' => 'fail', 'message' => isset($response['message']) ? $response['message'] : $this->lang->admin->community->giftPackageFailed));
        }

        $companyID = isset($this->app->company->id) ? $this->app->company->id : 1;
        $this->loadModel('company');
        $company = $this->company->getByID($companyID);

        $this->view->company = $company->name;
        $this->display();
    }
}
