#!/usr/bin/env php
<?php

/**

title=测试 biModel::processOlapRun();
timeout=0
cid=0

- 步骤1：队列为空时跳过
 - 属性result @skipped
 - 属性reason @no_queued_run
- 步骤2：指定任务仍在执行时返回进行中
 - 属性result @skipped
 - 属性reason @run_in_progress
- 步骤3：正常重建并持久化进度
 - 属性result @success
 - 属性runStatus @success
 - 属性currentPhase @finished
 - 属性completedTables @1
 - 属性processedRows @12
- 步骤4：定时任务执行到期同步
 - 属性result @success
 - 属性runStatus @success
 - 属性currentPhase @finished
 - 属性completedTables @1
 - 属性processedRows @9
- 步骤5：手工任务遇到全局锁时失败
 - 属性result @failed
 - 属性error @global_sync_locked
 - 属性runStatus @failed
 - 属性errorCode @global_sync_locked
- 步骤6：定时任务遇到全局锁时保留排队等待重试
 - 属性result @retry
 - 属性reason @global_sync_locked
 - 属性runStatus @queued
 - 属性currentPhase @waiting_lock
- 步骤7：运行时启动异常时回写失败
 - 属性result @failed
 - 属性error @sidecar unavailable
 - 属性runStatus @failed
 - 属性errorCode @olap_run_exception
- 步骤8：关闭引擎时成功清理触发器
 - 属性result @success
 - 属性runStatus @success
 - 属性currentPhase @finished
 - 属性completedTables @1
 - 属性failedTables @0
- 步骤9：关闭引擎时清理失败并保留待处理状态
 - 属性result @failed
 - 属性runStatus @failed
 - 属性errorCode @olap_trigger_cleanup_failed
 - 属性failedTables @1
- 步骤10：非启用阶段清理遗留的排队启用任务
 - 属性result @skipped
 - 属性reason @no_queued_run
 - 属性runStatus @failed
 - 属性errorCode @olap_enable_superseded

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

class processOlapRunOlapStub extends olapService
{
    public array $ensureRuntimeResult = array('running' => true);
    public array $cleanupResult = array();
    public array $rebuildResult = array();
    public array $dueResult = array();
    public array $progressEvents = array();
    public ?array $removedTables = null;

    public function ensureRuntime(?int $port = null, ?string $dataRoot = null): array
    {
        return $this->ensureRuntimeResult;
    }

    public function removeCaptureTriggers(?array $tables = null): array
    {
        $this->removedTables = $tables;
        return $this->cleanupResult;
    }

    public function rebuildWithProgress(array $tables = array(), ?callable $progress = null): array
    {
        foreach($this->progressEvents as $event)
        {
            if($progress) $progress($event[0], $event[1], $event[2]);
        }
        return $this->rebuildResult;
    }

    public function runDueWithProgress(array $tables = array(), ?callable $progress = null, bool $force = false): array
    {
        foreach($this->progressEvents as $event)
        {
            if($progress) $progress($event[0], $event[1], $event[2]);
        }
        return $this->dueResult;
    }
}

class processOlapRunLogStub extends logService
{
    public array $messages = array();

    public function send(string $message, array $options = array()): bool
    {
        $this->messages[] = array('message' => $message, 'options' => $options);
        return true;
    }
}

/**
 * Reset OLAP runs before each step.
 *
 * @param  object $dao
 * @access public
 * @return void
 */
function resetProcessOlapRunFixtures(object $dao): void
{
    $dao->delete()->from(TABLE_OLAPSYNCRUN)->exec();
}

/**
 * Ensure the OLAP run queue exists on older test databases.
 *
 * @param  object $dao
 * @access public
 * @return void
 */
function ensureProcessOlapRunFixtureTable(object $dao): void
{
    $table = trim(TABLE_OLAPSYNCRUN, '`');
    $stmt  = $dao->query("SHOW TABLES LIKE " . $dao->dbh->quote($table));
    if($stmt && $stmt->fetchColumn()) return;

    $dao->exec("CREATE TABLE IF NOT EXISTS " . TABLE_OLAPSYNCRUN . " (
        `id` bigint unsigned NOT NULL AUTO_INCREMENT,
        `runID` char(36) NOT NULL DEFAULT '',
        `triggerType` varchar(16) NOT NULL DEFAULT 'manual',
        `status` varchar(16) NOT NULL DEFAULT 'queued',
        `items` text DEFAULT NULL,
        `totalTables` int NOT NULL DEFAULT 0,
        `completedTables` int NOT NULL DEFAULT 0,
        `failedTables` int NOT NULL DEFAULT 0,
        `currentTable` varchar(64) NOT NULL DEFAULT '',
        `currentPhase` varchar(16) NOT NULL DEFAULT '',
        `processedRows` bigint unsigned NOT NULL DEFAULT 0,
        `errorCode` varchar(64) DEFAULT NULL,
        `errorMessage` text DEFAULT NULL,
        `startedBy` varchar(30) NOT NULL DEFAULT '',
        `nodeID` varchar(64) NOT NULL DEFAULT '',
        `startedDate` datetime DEFAULT NULL,
        `finishedDate` datetime DEFAULT NULL,
        `createdDate` datetime NOT NULL,
        `editedDate` datetime NOT NULL,
        `version` int NOT NULL DEFAULT 1,
        PRIMARY KEY (`id`),
        UNIQUE KEY `runID` (`runID`),
        KEY `status_createdDate` (`status`, `createdDate`)
    ) ENGINE=InnoDB");
}

/**
 * Create one OLAP run fixture.
 *
 * @param  object $dao
 * @param  array  $overrides
 * @access public
 * @return object
 */
function createProcessOlapRunFixture(object $dao, array $overrides = array()): object
{
    $now = helper::now();
    $data = (object)array_merge(array(
        'runID'        => 'process-olap-run',
        'triggerType'  => 'manual',
        'status'       => 'queued',
        'items'        => json_encode(array(array('table' => 'zt_bug', 'status' => 'queued', 'phase' => 'queued'))),
        'totalTables'  => 1,
        'createdDate'  => $now,
        'editedDate'   => $now,
        'startedBy'    => 'admin',
        'version'      => 1,
    ), $overrides);

    $dao->insert(TABLE_OLAPSYNCRUN)->data($data)->exec();
    return $data;
}

/**
 * Replace app services with deterministic test stubs.
 *
 * @param  object                       $app
 * @param  processOlapRunOlapStub       $olap
 * @param  processOlapRunLogStub        $log
 * @access public
 * @return void
 */
function installProcessOlapRunServices(object $app, processOlapRunOlapStub $olap, processOlapRunLogStub $log): void
{
    $olapProperty = new ReflectionProperty($app, 'olapServiceInstance');
    $olapProperty->setAccessible(true);
    $olapProperty->setValue($app, $olap);

    $logProperty = new ReflectionProperty($app, 'logServiceInstance');
    $logProperty->setAccessible(true);
    $logProperty->setValue($app, $log);
}

su('admin');

$biTest = new biModelTest();
$dao    = $biTest->instance->dao;
$app    = $biTest->instance->app;
$log    = new processOlapRunLogStub();
$engineState = new olapEngineState($dao);
$originalEngineState = $engineState->get();

ensureProcessOlapRunFixtureTable($dao);
resetProcessOlapRunFixtures($dao);
installProcessOlapRunServices($app, new processOlapRunOlapStub($app), $log);
r($biTest->processOlapRunTest()) && p('result,reason') && e('skipped,no_queued_run'); // 步骤1：队列为空时跳过

resetProcessOlapRunFixtures($dao);
createProcessOlapRunFixture($dao, array('runID' => 'active-run', 'status' => 'running', 'editedDate' => helper::now()));
installProcessOlapRunServices($app, new processOlapRunOlapStub($app), $log);
r($biTest->processOlapRunTest('active-run')) && p('result,reason') && e('skipped,run_in_progress'); // 步骤2：指定任务仍在执行时返回进行中

resetProcessOlapRunFixtures($dao);
createProcessOlapRunFixture($dao, array('runID' => 'successful-run'));
$olap = new processOlapRunOlapStub($app);
$olap->progressEvents = array(
    array('zt_bug', 'export', null),
    array('zt_bug', 'done', array('status' => 'success', 'rows' => 12, 'generation' => 3)),
);
$olap->rebuildResult = array('zt_bug' => array('status' => 'success', 'rows' => 12));
installProcessOlapRunServices($app, $olap, $log);
r($biTest->processOlapRunTest('successful-run')) && p('result,runStatus,currentPhase,completedTables,processedRows') && e('success,success,finished,1,12'); // 步骤3：正常重建并持久化进度

resetProcessOlapRunFixtures($dao);
createProcessOlapRunFixture($dao, array('runID' => 'cron-success-run', 'triggerType' => 'cron'));
$olap = new processOlapRunOlapStub($app);
$olap->progressEvents = array(
    array('zt_bug', 'export', null),
    array('zt_bug', 'done', array('status' => 'success', 'rows' => 9, 'generation' => 4)),
);
$olap->dueResult = array('zt_bug' => array('status' => 'success', 'rows' => 9));
installProcessOlapRunServices($app, $olap, $log);
r($biTest->processOlapRunTest('cron-success-run')) && p('result,runStatus,currentPhase,completedTables,processedRows') && e('success,success,finished,1,9'); // 步骤4：定时任务执行到期同步

resetProcessOlapRunFixtures($dao);
createProcessOlapRunFixture($dao, array('runID' => 'manual-locked-run'));
$olap = new processOlapRunOlapStub($app);
$olap->rebuildResult = array('__global__' => array('status' => 'skipped', 'reason' => 'global_sync_locked'));
installProcessOlapRunServices($app, $olap, $log);
r($biTest->processOlapRunTest('manual-locked-run')) && p('result,error,runStatus,errorCode') && e('failed,global_sync_locked,failed,global_sync_locked'); // 步骤5：手工任务遇到全局锁时失败

resetProcessOlapRunFixtures($dao);
createProcessOlapRunFixture($dao, array('runID' => 'cron-locked-run', 'triggerType' => 'cron'));
$olap = new processOlapRunOlapStub($app);
$olap->dueResult = array('__global__' => array('status' => 'skipped', 'reason' => 'global_sync_locked'));
installProcessOlapRunServices($app, $olap, $log);
r($biTest->processOlapRunTest('cron-locked-run')) && p('result,reason,runStatus,currentPhase') && e('retry,global_sync_locked,queued,waiting_lock'); // 步骤6：定时任务遇到全局锁时保留排队等待重试

resetProcessOlapRunFixtures($dao);
createProcessOlapRunFixture($dao, array('runID' => 'runtime-error-run'));
$olap = new processOlapRunOlapStub($app);
$olap->ensureRuntimeResult = array('error' => 'sidecar unavailable');
installProcessOlapRunServices($app, $olap, $log);
r($biTest->processOlapRunTest('runtime-error-run')) && p('result,error,runStatus,errorCode') && e('failed,sidecar unavailable,failed,olap_run_exception'); // 步骤7：运行时启动异常时回写失败

resetProcessOlapRunFixtures($dao);
createProcessOlapRunFixture($dao, array('runID' => 'disable-success-run', 'triggerType' => 'disable'));
$olap = new processOlapRunOlapStub($app);
$olap->cleanupResult = array('zt_bug' => array('result' => 'success'));
installProcessOlapRunServices($app, $olap, $log);
r($biTest->processOlapRunTest('disable-success-run')) && p('result,runStatus,currentPhase,completedTables,failedTables') && e('success,success,finished,1,0'); // 步骤8：关闭引擎时成功清理触发器

resetProcessOlapRunFixtures($dao);
createProcessOlapRunFixture($dao, array('runID' => 'disable-failed-run', 'triggerType' => 'disable'));
$olap = new processOlapRunOlapStub($app);
$olap->cleanupResult = array('zt_bug' => array('result' => 'failed', 'error' => 'olap_trigger_cleanup_failed', 'message' => 'dropping trigger failed'));
installProcessOlapRunServices($app, $olap, $log);
r($biTest->processOlapRunTest('disable-failed-run')) && p('result,runStatus,errorCode,failedTables') && e('failed,failed,olap_trigger_cleanup_failed,1'); // 步骤9：关闭引擎时清理失败并保留待处理状态

resetProcessOlapRunFixtures($dao);
$engineState->save(array_merge($originalEngineState, array(
    'desiredEngine' => 'duckdb',
    'activeEngine'  => 'business',
    'phase'         => 'enabling_failed',
)));
createProcessOlapRunFixture($dao, array('runID' => 'superseded-enable-run', 'triggerType' => 'enable'));
r($biTest->processOlapRunTest('superseded-enable-run')) && p('result,reason') && e('skipped,no_queued_run'); // 步骤10：非启用阶段清理遗留的排队启用任务
$supersededRun = $dao->select('status,errorCode')->from(TABLE_OLAPSYNCRUN)->where('runID')->eq('superseded-enable-run')->fetch();
r($supersededRun) && p('status,errorCode') && e('failed,olap_enable_superseded');
$engineState->save($originalEngineState);
resetProcessOlapRunFixtures($dao);
