<?php
/**
 * The control file of cron of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2026 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.cnezsoft.com)
 * @license     ZPL(http://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Yidong Wang <yidong@cnezsoft.com>
 * @package     cron
 * @version     $Id$
 * @link        https://www.zentao.net
 */
class cron extends control
{
    /**
     * 定时任务首页。
     * Index page.
     *
     * @access public
     * @return void
     */
    public function index()
    {
        $this->view->title         = $this->lang->cron->common;
        $this->view->crons         = $this->cron->getCrons();
        $this->view->executionMode = $this->resolveExecutionMode();
        $this->display();
    }

    /**
     * 开启/关闭定时任务功能。
     * Turnon cron.
     *
     * @access public
     * @return void
     */
    public function turnon()
    {
        $turnon = empty($this->config->global->cron) ? '1' : '0';
        $this->loadModel('setting')->setItem('system.common.global.cron', $turnon);
        return $this->sendSuccess(array('load' => inlink('index')));
    }

    /**
     * 开启进程。
     * Open cron process.
     *
     * @access public
     * @return void
     */
    public function openProcess()
    {
        $this->display();
    }

    /**
     * 创建一个定时任务。
     * Create cron.
     *
     * @access public
     * @return void
     */
    public function create()
    {
        if($_POST)
        {
            $this->cron->create();
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));
            return $this->sendSuccess(array('load' => inlink('index'), 'closeModal' => true));
        }

        $this->view->title = $this->lang->cron->create . $this->lang->cron->common;
        $this->display();
    }

    /**
     * 编辑一个定时任务。
     * Edit cron.
     *
     * @param  int $cronID
     * @access public
     * @return void
     */
    public function edit(int $cronID)
    {
        if($_POST)
        {
            $this->cron->update($cronID);
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));
            return $this->sendSuccess(array('load' => inlink('index'), 'closeModal' => true));
        }

        $this->view->title = $this->lang->cron->edit . $this->lang->cron->common;
        $this->view->cron  = $this->cron->getById($cronID);
        $this->display();
    }

    /**
     * 修改一个定时任务状态。
     * Toggle run cron.
     *
     * @param  int    $cronID
     * @param  string $status
     * @access public
     * @return void
     */
    public function toggle(int $cronID, string $status)
    {
        $this->cron->changeStatus($cronID, $status);
        return $this->send(array('result' => 'success', 'load' => true));
    }

    /**
     * 删除一个定时任务。
     * Delete cron.
     *
     * @param  int $cronID
     * @access public
     * @return void
     */
    public function delete(int $cronID)
    {
        $this->dao->delete()->from(TABLE_CRON)->where('id')->eq($cronID)->exec();
        return $this->sendSuccess(array('load' => true));
    }

    /**
     * 查看定时任务持久队列的执行记录。
     * Browse durable queue executions.
     *
     * @param  int $cronID
     * @param  int $recTotal
     * @param  int $recPerPage
     * @param  int $pageID
     * @access public
     * @return void
     */
    public function queue(int $cronID = 0, int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $cron  = $cronID > 0 ? $this->cron->getById($cronID) : null;
        $tasks = $this->cron->getQueueTasks($cronID, $pager);

        $taskIDs    = array();
        foreach($tasks as $task) $taskIDs[] = (int)$task->id;
        $executions = $this->cron->getTaskExecutionsByQueue($taskIDs);

        foreach($tasks as $task)
        {
            $attempts = isset($executions[$task->id]) ? $executions[$task->id] : array();
            $latest   = end($attempts);
            $task->attemptInfo = $task->attempts . '/' . $task->maxAttempts;
            $durationMs        = $latest ? (int)($latest->durationMs ?? 0) : 0;
            $errorMessage      = $latest ? (string)($latest->errorMessage ?? '') : '';
            $task->duration    = $durationMs > 0 ? round($durationMs / 1000, 2) . 's' : '';
            $task->error       = $errorMessage !== '' ? $errorMessage : (string)($task->lastError ?? '');
            if(strlen((string)$task->error) > 300) $task->error = substr($task->error, 0, 300) . '...';
        }

        $this->view->title = $this->lang->cron->runHistory;
        $this->view->cron  = $cron;
        $this->view->tasks = $tasks;
        $this->view->pager = $pager;
        $this->display();
    }

    /**
     * 清理超过保留期的定时任务执行历史。
     * Prune expired cron queue history.
     *
     * @access public
     * @return void
     */
    public function pruneQueueHistory(): void
    {
        if(empty($_SESSION['fromCron'])) return;

        $deleted = $this->cron->pruneQueueHistory((int)$this->config->cron->historyRetentionDays, (int)$this->config->cron->historyPruneBatch);
        echo "pruned: {$deleted}";
    }

    /**
     * Web fallback entry for PHP-FPM deployments.
     *
     * Production deployments should run bin/php/cron-runner.php under a
     * process manager. This endpoint remains as a compatibility fallback for
     * installations that still rely on page-triggered scheduling.
     *
     * @param  bool $restart
     * @access public
     * @return void
     */
    public function ajaxExec(bool $restart = false)
    {
        if(empty($this->config->global->cron)) return;

        ignore_user_abort(true);
        set_time_limit(0);
        session_write_close();

        $executionMode = $this->resolveExecutionMode();
        if($restart && $executionMode === 'daemon')
        {
            $this->cron->restartCron(0, true);
            $restartResult = $this->app->service('olap')->restartDaemonQueue();
            if(isset($restartResult['error']))
            {
                return $this->send(array(
                    'result'  => 'fail',
                    'message' => sprintf($this->lang->cron->notice->restartDaemonFail, $restartResult['error']),
                ));
            }
            return $this->sendSuccess(array('message' => $this->lang->cron->notice->restartDaemonSuccess, 'load' => true));
        }

        if($restart) $this->cron->restartCron(0);
        $this->detachWebRunner($restart ? array('message' => $this->lang->cron->notice->restartWebSuccess, 'load' => true) : array());
        $this->runQueueLoop('web', 'all');
    }

    /**
     * 获取页面展示和重启分支使用的执行模式。
     *
     * 兼容旧 worker 仍将模式记录为 web、但进程实际由 daemon 管理的情况。
     *
     * @access protected
     * @return string
     */
    protected function resolveExecutionMode(): string
    {
        $executionMode = $this->cron->getExecutionMode();
        if(in_array($executionMode, array('daemon', 'runtime'), true)) return $executionMode;

        $runtime = $this->app->service('olap')->binaryStatus();
        if(!empty($runtime['queue']['running']) && !empty($runtime['queue']['healthy'])) return 'daemon';

        return $executionMode;
    }

    /**
     * Deprecated RoadRunner scheduler entry.
     *
     * @deprecated Use daemon or bin/php/cron-runner.php.
     * @access public
     * @return void
     */
    public function rrSchedule()
    {
        if(PHP_SAPI !== 'cli') return;
        fwrite(STDERR, "RoadRunner cron runner is deprecated; migrate to daemon.\n");
        $this->runQueueLoop('roadrunner', 'scheduler');
    }

    /**
     * Deprecated RoadRunner consumer entry.
     *
     * @deprecated Use daemon or bin/php/cron-runner.php.
     * @access public
     * @return void
     */
    public function rrConsume()
    {
        if(PHP_SAPI !== 'cli') return;
        fwrite(STDERR, "RoadRunner cron runner is deprecated; migrate to daemon.\n");
        $this->runQueueLoop('roadrunner', 'consumer');
    }

    /**
     * CLI queue runner used by daemon. Start one scheduler, one consumer,
     * or both roles.
     *
     * @param  string $roles all|scheduler|consumer
     * @param  int    $sleepSeconds
     * @access public
     * @return void
     */
    public function runQueue(string $roles = 'all', int $sleepSeconds = 5)
    {
        if(PHP_SAPI !== 'cli') return;
        $this->runQueueLoop('daemon', $roles, $sleepSeconds);
    }

    /**
     * Run scheduler and/or consumer roles until the process is stopped.
     *
     * @param  string $mode
     * @param  string $roles
     * @param  int    $sleepSeconds
     * @access protected
     * @return void
     */
    protected function runQueueLoop(string $mode, string $roles, int $sleepSeconds = 5): void
    {
        $roles = strtolower($roles);
        if(!in_array($roles, array('all', 'scheduler', 'consumer'), true)) $roles = 'all';
        $sleepSeconds = max(1, min(60, $sleepSeconds ?: (int)$this->config->cron->runnerSleep));

        ignore_user_abort(true);
        set_time_limit(0);
        session_write_close();

        $owner = $this->createRunnerOwner($mode);
        $executionMode = in_array($mode, array('daemon', 'roadrunner'), true) ? 'daemon' : 'web';
        $webDeadline = $this->getWebRunDeadline($mode);
        $this->loadModel('common');
        $this->common->setCompany();
        $this->common->loadConfigFromDB();

        try
        {
            while(true)
            {
                dbh::resetProfiles();
                if($webDeadline > 0 && time() >= $webDeadline) break;

                if(!$this->cron->acquireExecutionMode($executionMode, $owner, (int)$this->config->cron->leaseTime))
                {
                    if($mode === 'web') break;
                    sleep($sleepSeconds);
                    continue;
                }

                $runScheduler = !empty($this->config->global->cron) && ($roles === 'all' || $roles === 'scheduler');
                $runConsumer  = $roles === 'all' || $roles === 'consumer';
                list($schedulerOK, $consumerOK) = $this->acquireRunnerLeases($owner, $runScheduler, $runConsumer);

                if(!$schedulerOK && !$consumerOK)
                {
                    if($mode === 'web') break;
                    sleep($sleepSeconds);
                    continue;
                }

                if($schedulerOK)
                {
                    $this->cron->scheduleDueTasks($owner);
                    $this->cron->reapExpiredTasks((int)$this->config->cron->maxConsumer * 20);
                }

                if($consumerOK) $this->consumeQueue($owner, $webDeadline);
                sleep($sleepSeconds);
            }
        }
        finally
        {
            $this->cron->releaseCronLeases($owner);
        }
    }

    /**
     * Detach the long-running web fallback from the HTTP client.
     *
     * @param  array  $data
     * @access protected
     * @return void
     */
    protected function detachWebRunner(array $data = array()): void
    {
        if(PHP_SAPI === 'cli') return;

        if(!headers_sent()) header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(array_merge(array('result' => 'success', 'message' => 'cron runner started'), $data));
        if(function_exists('fastcgi_finish_request')) fastcgi_finish_request();
    }

    /**
     * Calculate the web fallback deadline. Zero means unlimited.
     *
     * @param  string $mode
     * @access protected
     * @return int
     */
    protected function getWebRunDeadline(string $mode): int
    {
        if($mode !== 'web') return 0;

        $maxRunTime = (int)$this->config->cron->webRunMaxTime;
        return $maxRunTime > 0 ? time() + $maxRunTime : 0;
    }

    /**
     * Acquire the leases for the enabled runner roles only.
     *
     * @param  string $owner
     * @param  bool   $runScheduler
     * @param  bool   $runConsumer
     * @access protected
     * @return array
     */
    protected function acquireRunnerLeases(string $owner, bool $runScheduler, bool $runConsumer): array
    {
        $schedulerOK = $runScheduler && $this->cron->acquireSchedulerLease($owner, (int)$this->config->cron->leaseTime);
        $consumerOK  = $runConsumer && $this->cron->acquireConsumerLease($owner, (int)$this->config->cron->maxConsumer, (int)$this->config->cron->leaseTime);
        return array($schedulerOK, $consumerOK);
    }

    /**
     * Drain currently available queue tasks for one runner.
     *
     * @param  string $owner
     * @param  int    $deadline
     * @access protected
     * @return int
     */
    protected function consumeQueue(string $owner, int $deadline = 0): int
    {
        $count = 0;
        while($this->runnerCanContinue($deadline) && $count < (int)$this->config->cron->maxConsumer * 10)
        {
            dbh::resetProfiles();
            $task = $this->cron->claimNextTask($owner, (int)$this->config->cron->leaseTime);
            if(!$task) break;

            $started = microtime(true);
            $run     = $this->executeQueueTask($task);
            $elapsed = (int)round((microtime(true) - $started) * 1000);

            $this->cron->finishTask($task, $run['result'], $run['code'], $run['message'], $elapsed);
            $this->cron->logCron(date('G:i:s') . " execute\ncronId: {$task->cron}\nqueueId: {$task->id}\nattempt: {$task->attempts}\nresult: {$run['result']}\nreturn: {$run['code']}\noutput: {$run['message']}\n\n", false, 'info', array(
                'execID'     => (string)$task->leaseOwner,
                'durationMs' => $elapsed,
                'traceID'    => (string)($task->traceID ?? ''),
                'fields'     => array(
                    'cronID'    => (string)$task->cron,
                    'queueID'   => (string)$task->id,
                    'attempt'   => (string)$task->attempts,
                    'result'    => $run['result'],
                    'errorCode' => $run['code'],
                ),
            ));
            $count++;
        }
        return $count;
    }

    /**
     * Check whether a bounded runner may process another task.
     *
     * @param  int $deadline
     * @access protected
     * @return bool
     */
    protected function runnerCanContinue(int $deadline = 0): bool
    {
        return $deadline === 0 || time() < $deadline;
    }

    /**
     * Execute one durable queue task.
     *
     * @param  object $task
     * @access protected
     * @return array
     */
    protected function executeQueueTask(object $task): array
    {
        $handler = strtolower((string)($task->handler ?? ''));
        if($handler === '') $handler = 'cron';
        if(!in_array($handler, (array)$this->config->cron->queueHandlers, true))
        {
            return array('result' => 'failed', 'code' => 'handler_not_allowed', 'message' => 'queue handler is not allowed');
        }

        $payload       = json_decode((string)$task->payload, true);
        $legacyCommand = zget($task, 'command', '');
        if(!is_array($payload) && !empty($legacyCommand))
        {
            $payload = array('type' => zget($task, 'type', 'zentao'), 'command' => $legacyCommand);
        }
        if(!is_array($payload))
        {
            return array('result' => 'failed', 'code' => 'invalid_payload', 'message' => 'queue payload is invalid');
        }
        if($handler === 'olap' && empty($payload['runID'])) return array('result' => 'failed', 'code' => 'invalid_payload', 'message' => 'OLAP run ID is missing');
        if($handler === 'cron' && empty($payload['command'])) return array('result' => 'failed', 'code' => 'invalid_payload', 'message' => 'cron payload is invalid');

        unset($_SESSION['company']);
        unset($this->app->company);
        $_SESSION['fromCron'] = true;
        $this->common->setCompany();
        $this->common->loadConfigFromDB();

        $type    = (string)zget($payload, 'type', 'zentao');
        $command = (string)($payload['command'] ?? '');
        $isOlapSyncTask = $handler === 'olap' || ($type === 'zentao'
            && str_contains($command, 'moduleName=bi')
            && str_contains($command, 'methodName=syncData'));
        $previousHeartbeat = $GLOBALS['cronQueueHeartbeat'] ?? null;
        $GLOBALS['cronQueueLastProgress'] = time();
        $GLOBALS['cronQueueHeartbeat'] = function() use ($task): bool
        {
            $result = $this->cron->heartbeatTask($task, (int)($task->leaseSeconds ?? 0));
            if($result) $GLOBALS['cronQueueLastProgress'] = time();
            return $result;
        };
        $stopWatchdog     = $isOlapSyncTask ? $this->startOlapTaskWatchdog() : null;
        $previousCronTask = $this->app->inCronTask;
        $this->app->inCronTask = true;
        try
        {
            if($handler === 'olap') return $this->executeOlapTask($payload);
            if($handler !== 'cron') return array('result' => 'failed', 'code' => 'handler_not_allowed', 'message' => 'queue handler is not executable');

            if($type === 'zentao')
            {
                parse_str($command, $params);
                if(empty($params['moduleName']) || empty($params['methodName']))
                {
                    return array('result' => 'failed', 'code' => 'invalid_command', 'message' => 'cron command is invalid');
                }

                $this->viewType = 'html';
                $moduleName     = strtolower($params['moduleName']);
                $methodName     = strtolower($params['methodName']);
                $this->app->loadLang($moduleName);
                $this->app->loadConfig($moduleName);
                unset($params['moduleName'], $params['methodName']);

                $canExec = true;
                $taskEditions = $this->config->cron->taskEditions;
                if(isset($taskEditions["{$moduleName}-{$methodName}"]) && !in_array($this->config->edition, $taskEditions["{$moduleName}-{$methodName}"])) $canExec = false;
                if(!$canExec) return array('result' => 'failed', 'code' => 'edition_mismatch', 'message' => 'cron is not available in this edition');

                $output = $this->fetch($moduleName, $methodName, $params);
                return array('result' => 'success', 'code' => '', 'message' => is_string($output) ? substr($output, 0, 2048) : '');
            }

            if($type === 'system')
            {
                if(empty($this->config->features->cronSystemCall))
                {
                    return array('result' => 'failed', 'code' => 'system_command_not_allowed', 'message' => 'system cron is disabled');
                }

                $output = array();
                $return = 0;
                exec($command, $output, $return);
                $message = $output ? substr(implode(PHP_EOL, $output), 0, 2048) : '';
                return $return === 0
                    ? array('result' => 'success', 'code' => '', 'message' => $message)
                    : array('result' => 'retry', 'code' => 'system_command_failed', 'message' => $message);
            }
        }
        catch(EndResponseException $e)
        {
            $message = substr((string)$e->getContent(), 0, 2048);
            if($e->isError() || preg_match('/(?:^|\n)ERROR: /', $message)) return array('result' => 'retry', 'code' => 'framework_error', 'message' => $message);
            return array('result' => 'success', 'code' => '', 'message' => $message);
        }
        catch(Throwable $e)
        {
            return array('result' => 'retry', 'code' => 'handler_exception', 'message' => $this->formatException($e));
        }
        finally
        {
            if($previousHeartbeat === null) unset($GLOBALS['cronQueueHeartbeat']);
            else $GLOBALS['cronQueueHeartbeat'] = $previousHeartbeat;
            if($stopWatchdog !== null) $stopWatchdog();
            unset($GLOBALS['cronQueueLastProgress']);
            $this->app->inCronTask = $previousCronTask;
        }

        return array('result' => 'failed', 'code' => 'unsupported_type', 'message' => 'cron type is not supported');
    }

    /**
     * 执行一次持久化的 OLAP 运行。
     *
     * @param  array $payload
     * @access private
     * @return array
     */
    private function executeOlapTask(array $payload): array
    {
        $runID = trim((string)($payload['runID'] ?? ''));
        if(!preg_match('/^[a-f0-9-]{16,64}$/i', $runID))
        {
            return array('result' => 'failed', 'code' => 'invalid_run_id', 'message' => 'OLAP run ID is invalid');
        }

        $this->app->loadLang('bi');
        $this->app->loadConfig('bi');
        $this->app->service('olap')->refreshConfiguration();
        try
        {
            $result = $this->loadModel('bi')->processOlapRun($runID);
        }
        catch(Throwable $e)
        {
            return array('result' => 'failed', 'code' => 'olap_task_exception', 'message' => $this->formatException($e));
        }

        $status  = (string)($result['result'] ?? '');
        $message = json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if($message === false) $message = '';
        if($status === 'retry' || ($status === 'skipped' && ($result['reason'] ?? '') === 'global_sync_locked'))
        {
            return array('result' => 'retry', 'code' => 'global_sync_locked', 'message' => substr($message, 0, 2048));
        }
        if(in_array($status, array('success', 'skipped'), true))
        {
            return array('result' => 'success', 'code' => '', 'message' => substr($message, 0, 2048));
        }

        $code = (string)($result['error'] ?? ($status === 'failed' ? 'olap_task_failed' : 'olap_task_invalid_result'));
        return array('result' => 'failed', 'code' => substr($code === '' ? 'olap_task_failed' : $code, 0, 64), 'message' => substr($message, 0, 2048));
    }

    /**
     * Build a stable owner id for scheduler and consumer leases.
     *
     * @param  string $mode
     * @access protected
     * @return string
     */
    protected function createRunnerOwner(string $mode): string
    {
        return $mode . ':' . gethostname() . ':' . getmypid() . ':' . bin2hex(random_bytes(4));
    }

    /**
     * Interrupt an OLAP task that stops making progress.
     *
     * @access protected
     * @return callable
     */
    protected function startOlapTaskWatchdog(): callable
    {
        if(!function_exists('pcntl_async_signals') || !function_exists('pcntl_signal') || !function_exists('pcntl_signal_get_handler') || !function_exists('pcntl_alarm') || !defined('SIGALRM')) return static function(): void {};

        $stallSeconds = max(60, (int)($this->config->cron->olapTaskStallTime ?? 300));
        $previousAsync = pcntl_async_signals(true);
        $previousHandler = pcntl_signal_get_handler(SIGALRM);
        pcntl_signal(SIGALRM, static function() use ($stallSeconds): void
        {
            $lastProgress = (int)($GLOBALS['cronQueueLastProgress'] ?? time());
            if(time() - $lastProgress >= $stallSeconds) throw new RuntimeException('olap_task_stalled');
            pcntl_alarm(30);
        });
        pcntl_alarm(30);

        return static function() use ($previousAsync, $previousHandler): void
        {
            pcntl_alarm(0);
            pcntl_signal(SIGALRM, $previousHandler);
            pcntl_async_signals($previousAsync);
        };
    }

    /**
     * Preserve enough exception context for queue diagnostics.
     *
     * @param  Throwable $exception
     * @access protected
     * @return string
     */
    protected function formatException(Throwable $exception): string
    {
        $message = get_class($exception);
        if($exception->getMessage() !== '') $message .= ': ' . $exception->getMessage();
        $message .= sprintf(' (%s:%d)', $exception->getFile(), $exception->getLine());
        return substr($message, 0, 8192);
    }
}
