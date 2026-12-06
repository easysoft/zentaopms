#!/usr/bin/env php
<?php

/**

title=测试 cronModel durable queue;
timeout=0
cid=166178

- 同一计划时间只能入队一次 @1
- 第二个相同计划时间被幂等去重 @0
- 调度器租约只能被一个节点持有 @1
- 第二个调度器被拒绝 @1
- 消费者槽位达到上限后拒绝新节点 @1
- 任务只能被一个消费者领取 @1
- 领取后再次领取为空 @1
- 第一次失败后进入重试状态 @1
- 第二次成功后进入成功状态 @1
- 每个尝试都有执行记录 @2
- 过期租约可被回收 @1
- OLAP running 任务的队列版本保持不变 @1
- OLAP running 任务可同步新的最大重试次数 @1
- OLAP running 任务完成后 CAS 正常提交 @1
- OLAP running 任务可正常成功结束 @succeeded
- Web 模式可以取得执行租约 @1
- Web 模式可以看到自己处于活动状态 @1
- Daemon 模式可以接管 Web 执行租约 @1
- Daemon 活动时 Web 模式被拒绝 @1
- Runtime 接管后 Web 模式被拒绝 @1
- Runtime 接管后 Daemon 模式被拒绝 @1
- Runtime 活动时 Web 重启不会清空模式租约 @active

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$cron = new cronModelTest();
$cron->init();
$config->cron->queueChannel = 'test-queue-' . bin2hex(random_bytes(4));

$schedulerA = $cron->acquireSchedulerLeaseTest('test:scheduler-a', 30);
$schedulerB = $cron->acquireSchedulerLeaseTest('test:scheduler-b', 30);
r($schedulerA)    && p() && e('1');
r(!$schedulerB)   && p() && e('1');

$consumerA = $cron->acquireConsumerLeaseTest('test:consumer-a', 1, 30);
$consumerB = $cron->acquireConsumerLeaseTest('test:consumer-b', 1, 30);
r($consumerA)    && p() && e('1');
r(!$consumerB)   && p() && e('1');

$scheduledAt = date(DT_DATETIME1, time() - 60);
$first      = $cron->enqueueCronTaskTest(2, 'moduleName=test&methodName=run', $scheduledAt);
$duplicate  = $cron->enqueueCronTaskTest(2, 'moduleName=test&methodName=run', $scheduledAt);
r($first)     && p() && e('1');
r($duplicate) && p() && e('0');

$taskA = $cron->claimNextTaskTest('consumer:a');
$taskB = $cron->claimNextTaskTest('consumer:b');
r(!empty($taskA)) && p() && e('1');
r(strlen((string)$taskA->leaseToken)) && p() && e('36');
r(empty($taskB))  && p() && e('1');

$cron->finishTaskTest($taskA, 'retry');
$status = $tester->dbh->query('SELECT status FROM zt_queue WHERE id = ' . (int)$taskA->id)->fetchColumn();
r($status) && p() && e('retrying');

$tester->dbh->exec('UPDATE zt_queue SET availableDate = NOW() WHERE id = ' . (int)$taskA->id);
$taskB = $cron->claimNextTaskTest('consumer:b');
$cron->finishTaskTest($taskB, 'success');
$status = $tester->dbh->query('SELECT status FROM zt_queue WHERE id = ' . (int)$taskA->id)->fetchColumn();
r($status) && p() && e('succeeded');

$attempts = (int)$tester->dbh->query('SELECT COUNT(1) FROM zt_queueexec WHERE queueID = ' . (int)$taskA->id)->fetchColumn();
r($attempts) && p() && e('2');

$cron->enqueueCronTaskTest(3, 'moduleName=test&methodName=reap', date(DT_DATETIME1, time() - 120));
$taskC = $cron->claimNextTaskTest('consumer:c');
$tester->dbh->exec("UPDATE zt_queue SET leaseEnd = DATE_SUB(NOW(), INTERVAL 1 MINUTE) WHERE id = " . (int)$taskC->id);
r($cron->reapExpiredTasksTest()) && p() && e('1');
$tester->dbh->exec('DELETE FROM zt_queueexec WHERE queueID = ' . (int)$taskC->id);
$tester->dbh->exec('DELETE FROM zt_queue WHERE id = ' . (int)$taskC->id);

$olapRunID = 'aaaaaaaa-bbbb-cccc-dddd-eeeeeeeeeeee';
r($cron->enqueueOlapTaskTest($olapRunID)) && p() && e('1');
$olapTaskID = (int)$tester->dbh->query("SELECT id FROM zt_queue WHERE idempotencyKey = 'olap:" . $olapRunID . "'")->fetchColumn();
$tester->dbh->exec("UPDATE zt_queue SET status = 'running', version = 10, attempts = 1, maxAttempts = 3, leaseOwner = 'test:olap', leaseToken = 'test-token', leaseEnd = DATE_ADD(NOW(), INTERVAL 10 MINUTE), heartbeatTime = NOW(), startedDate = NOW() WHERE id = " . $olapTaskID);
r($cron->enqueueOlapTaskTest($olapRunID)) && p() && e('1');
$olapTask = $tester->dbh->query("SELECT version, maxAttempts FROM zt_queue WHERE id = " . $olapTaskID)->fetch(PDO::FETCH_ASSOC);
r((int)$olapTask['version'] === 10) && p() && e('1');
r((int)$olapTask['maxAttempts'] > 3) && p() && e('1');
$olapQueueTask = (object)array('id' => $olapTaskID, 'attempts' => 1, 'leaseOwner' => 'test:olap', 'leaseToken' => 'test-token', 'startedDate' => date(DT_DATETIME1));
r($cron->finishTaskTest($olapQueueTask, 'success')) && p() && e('1');
$olapStatus = $tester->dbh->query('SELECT status FROM zt_queue WHERE id = ' . $olapTaskID)->fetchColumn();
r($olapStatus) && p() && e('succeeded');
$tester->dbh->exec('DELETE FROM zt_queueexec WHERE queueID = ' . $olapTaskID);
$tester->dbh->exec('DELETE FROM zt_queue WHERE id = ' . $olapTaskID);

r($cron->acquireExecutionModeTest('web', 'test:web-runner')) && p() && e('1');
r($cron->executionModeActiveTest('web')) && p() && e('1');
r($cron->acquireExecutionModeTest('daemon', 'test:daemon-runner')) && p() && e('1');
r($cron->executionModeActiveTest('daemon')) && p() && e('1');
r(!$cron->acquireExecutionModeTest('web', 'test:web-runner')) && p() && e('1');

$tester->dbh->exec("UPDATE zt_servernode SET role = 'runtime', state = 'active', leaderEnd = DATE_ADD(NOW(), INTERVAL 1 MINUTE), tokenHash = SHA2('runtime:1', 256), version = '9' WHERE nodeID = '__cron_mode__'");
r(!$cron->acquireExecutionModeTest('web', 'test:web-runner')) && p() && e('1');
r(!$cron->acquireExecutionModeTest('daemon', 'test:daemon-runner')) && p() && e('1');
$restartResult = $cron->restartCronTest(0);
r($restartResult['modeState']) && p() && e('active');
