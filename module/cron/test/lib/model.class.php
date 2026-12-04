<?php
declare(strict_types = 1);

require_once dirname(__FILE__, 5) . '/test/lib/test.class.php';

class cronModelTest extends baseTest
{
    protected $moduleName = 'cron';
    protected $className  = 'model';

    /**
    ¦* 运行sql重置zt_cron表。
    ¦* Truncate zt_cron and insert data again.
    ¦*
    ¦* @access public
    ¦* @return void
    ¦*/
    public function init()
    {
        global $tester, $app;
        $appPath = $app->getAppRoot();
        $sqlFile = $appPath . 'test/data/cron.sql';
        $queueSQLFile = $appPath . 'test/data/cronqueue.sql';
        $tester->dbh->exec(file_get_contents($queueSQLFile));
        $tester->dbh->exec(file_get_contents($sqlFile));
    }

    /**
     * Get by id test.
     *
     * @param  int    $cronID
     * @access public
     * @return object
     */
    public function getByIdTest($cronID)
    {
        $objects = $this->instance->getById($cronID);

        if(dao::isError()) return dao::getError();

        return $objects;
    }

    /**
     * Get crons test.
     *
     * @param  string $params
     * @access public
     * @return array
     */
    public function getCronsTest($params = '')
    {
        $objects = $this->instance->getCrons($params);

        if(dao::isError()) return dao::getError();

        return $objects;
    }

    /**
     * Parse crons test.
     *
     * @param  array    $crons
     * @access public
     * @return array
     */
    public function parseCronTest($crons)
    {
        $objects = $this->instance->parseCron($crons);

        if(dao::isError()) return dao::getError();

        return $objects;
    }

    /**
     * Change cron status test.
     *
     * @param  int    $cronID
     * @param  string $status
     * @param  bool   $changeTime
     * @access public
     * @return bool
     */
    public function changeStatusTest($cronID, $status, $changeTime = false)
    {
        $objects = $this->instance->changeStatus($cronID, $status, $changeTime);

        if(dao::isError()) return dao::getError();

        return $objects;
    }

    /**
     * Log cron test.
     *
     * @param  string    $log
     * @access public
     * @return void
     */
    public function logCronTest($log, array $options = array())
    {
        $objects = $this->instance->logCron($log, false, 'info', $options);

        if(dao::isError()) return dao::getError();

        return $objects;
    }

    /**
     * Get last execed time test.
     *
     * @access public
     * @return string
     */
    public function getLastTimeTest()
    {
        $objects = $this->instance->getLastTime();

        if(dao::isError()) return dao::getError();

        return $objects;
    }

    /**
     * Get active execution mode test.
     *
     * @access public
     * @return string
     */
    public function getExecutionModeTest()
    {
        $mode = $this->instance->getExecutionMode();

        if(dao::isError()) return dao::getError();

        return $mode;
    }

    /**
     * Runnable cron test.
     *
     * @access public
     * @return bool
     */
    public function runnableTest()
    {
        $objects = $this->instance->runnable();

        if(dao::isError()) return dao::getError();

        return $objects;
    }

    /**
     * Check change cron test.
     *
     * @access public
     * @return bool
     */
    public function checkChangeTest()
    {
        $objects = $this->instance->checkChange();

        if(dao::isError()) return dao::getError();

        return $objects;
    }

    /**
     * Create cron test.
     *
     * @param  array $param
     * @access public
     * @return int
     */
    public function createTest($param)
    {
        foreach($param as $k => $v) $_POST[$k] = $v;
        $cronID = $this->instance->create();
        unset($_POST);

        if(dao::isError()) return dao::getError();

        $objects = $this->instance->getById($cronID);
        return $objects;
    }

    /**
     * Update cron test.
     *
     * @param  int    $cronID
     * @access public
     * @return bool
     */
    public function updateTest($cronID, $param)
    {
        foreach($param as $k => $v) $_POST[$k] = $v;
        $objects = $this->instance->update($cronID);
        unset($_POST);

        if(dao::isError()) return dao::getError();

        $objects = $this->instance->getById($cronID);
        return $objects;
    }

    /**
     * Check cron rule test.
     *
     * @param  object $cron
     * @access public
     * @return string
     */
    public function checkRuleTest($cron)
    {
        $objects = $this->instance->checkRule($cron);

        if(dao::isError()) return dao::getError();

        return $objects;
    }

    /**
     * Update time test.
     *
     * @param  string $role
     * @param  int    $execId
     * @access public
     * @return int
     */
    public function updateTimeTest($role, $execId)
    {
        $this->instance->updateTime($role, $execId);

        if(dao::isError()) return dao::getError();

        if($role == 'scheduler')
        {
            $execId = $this->instance->dao->select('value')->from(TABLE_CONFIG)->where('key')->eq('execId')->fetch('value');
        }
        else
        {
            $execId = $this->instance->dao->select('`key`')->from(TABLE_CONFIG)->where('section')->eq('consumer')->orderBy('value_desc')->fetch('key');
        }

        sleep(1); // Diff time.

        return $execId;
    }

    /**
     * Restart cron test.
     *
     * @param  mixed $execId
     * @param  bool  $keepMode
     * @access public
     * @return array
     */
    public function restartCronTest($execId, bool $keepMode = false)
    {
        $this->instance->restartCron($execId, $keepMode);

        if(dao::isError()) return dao::getError();

        $schedulerState = $this->instance->dao->select('state')->from(TABLE_SERVERNODE)->where('nodeID')->eq('__runtime_scheduler__')->fetch('state');
        $modeState      = $this->instance->dao->select('state')->from(TABLE_SERVERNODE)->where('nodeID')->eq('__cron_mode__')->fetch('state');
        $consumerCount  = $this->instance->dao->select('COUNT(1) AS count')->from(TABLE_SERVERNODE)->where('nodeID')->like('consumer:%')->fetch('count');

        return array('schedulerState' => $schedulerState, 'modeState' => $modeState, 'consumerCount' => (int)$consumerCount);
    }

    /**
     * Acquire scheduler lease test.
     *
     * @param  string $owner
     * @param  int    $leaseSeconds
     * @access public
     * @return bool
     */
    public function acquireSchedulerLeaseTest(string $owner, int $leaseSeconds = 90): bool
    {
        return $this->instance->acquireSchedulerLease($owner, $leaseSeconds);
    }

    /**
     * Acquire execution mode test.
     *
     * @param  string $mode
     * @param  string $owner
     * @access public
     * @return bool
     */
    public function acquireExecutionModeTest(string $mode, string $owner): bool
    {
        return $this->instance->acquireExecutionMode($mode, $owner, 30);
    }

    /**
     * Check execution mode test.
     *
     * @param  string $mode
     * @access public
     * @return bool
     */
    public function executionModeActiveTest(string $mode): bool
    {
        return $this->instance->executionModeActive($mode);
    }

    /**
     * Test executionModeGroup method.
     *
     * @param  string $mode
     * @access public
     * @return string
     */
    public function executionModeGroupTest(string $mode): string
    {
        return $this->invokeArgs('executionModeGroup', array($mode));
    }

    /**
     * Test executionModePriority method.
     *
     * @param  string $mode
     * @access public
     * @return int
     */
    public function executionModePriorityTest(string $mode): int
    {
        return $this->invokeArgs('executionModePriority', array($mode));
    }

    /**
     * Acquire consumer lease test.
     *
     * @param  string $owner
     * @param  int    $maxConsumers
     * @param  int    $leaseSeconds
     * @access public
     * @return bool
     */
    public function acquireConsumerLeaseTest(string $owner, int $maxConsumers = 4, int $leaseSeconds = 90): bool
    {
        return $this->instance->acquireConsumerLease($owner, $maxConsumers, $leaseSeconds);
    }

    /**
     * Enqueue one cron occurrence test.
     *
     * @param  int    $cronID
     * @param  string $command
     * @param  string $scheduledAt
     * @access public
     * @return bool
     */
    public function enqueueCronTaskTest(int $cronID, string $command, string $scheduledAt): bool
    {
        $cron = (object)array('id' => $cronID, 'type' => 'zentao', 'timeout' => 60);
        return $this->instance->enqueueCronTask($cron, $command, $scheduledAt, date(DT_DATETIME1));
    }

    /**
     * Enqueue one OLAP occurrence test.
     *
     * @param  string $runID
     * @access public
     * @return bool
     */
    public function enqueueOlapTaskTest(string $runID): bool
    {
        return $this->instance->enqueueOlapTask($runID, 'test');
    }

    /**
     * Claim one task test.
     *
     * @param  string $owner
     * @access public
     * @return object|false
     */
    public function claimNextTaskTest(string $owner)
    {
        return $this->instance->claimNextTask($owner, 90);
    }

    /**
     * Finish one task test.
     *
     * @param  object $task
     * @param  string $result
     * @access public
     * @return bool
     */
    public function finishTaskTest(object $task, string $result): bool
    {
        $code = $result === 'success' ? '' : 'test_retry';
        return $this->instance->finishTask($task, $result, $code, 'test result', 10);
    }

    /**
     * Reap expired tasks test.
     *
     * @access public
     * @return int
     */
    public function reapExpiredTasksTest(): int
    {
        return $this->instance->reapExpiredTasks(100);
    }
}
