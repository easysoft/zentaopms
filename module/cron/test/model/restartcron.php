#!/usr/bin/env php
<?php

/**

title=测试 cronModel::restartCron();
timeout=0
cid=15886

- 重启前调度器处于活动状态 @active
- 重启后调度器租约被释放 @stopped
- 重启后执行模式被释放 @stopped
- 消费者租约被释放 @0
- 保留节点仍存在 @2
- 保留执行模式时 daemon 状态不被释放 @active

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$cronTest = new cronModelTest();
$cronTest->init();

$tester->dbh->exec("UPDATE zt_servernode SET role = 'scheduler', tokenHash = SHA2('web:1', 256), state = 'active', leaderEnd = DATE_ADD(NOW(), INTERVAL 1 MINUTE) WHERE nodeID = '__runtime_scheduler__'");
$tester->dbh->exec("INSERT INTO zt_servernode (nodeID, nodeType, tokenHash, state, role, heartbeatTime, leaderEnd, editedDate, version) VALUES ('consumer:test', 'consumer', SHA2('web:1', 256), 'active', 'consumer', NOW(), DATE_ADD(NOW(), INTERVAL 1 MINUTE), NOW(), '1')");
r($tester->dbh->query("SELECT state FROM zt_servernode WHERE nodeID = '__runtime_scheduler__'")->fetchColumn()) && p() && e('active');

$result = $cronTest->restartCronTest(0);
r($result['schedulerState']) && p() && e('stopped');
r($result['modeState']) && p() && e('stopped');
r($result['consumerCount']) && p() && e('0');

$result = $cronTest->restartCronTest(0);
r($result['consumerCount']) && p() && e('0');

$resultCount = (int)$tester->dbh->query("SELECT COUNT(1) FROM zt_servernode WHERE nodeID IN ('__cron_mode__', '__runtime_scheduler__')")->fetchColumn();
r($resultCount) && p() && e('2');

$tester->dbh->exec("UPDATE zt_servernode SET role = 'daemon', state = 'active', leaderEnd = DATE_ADD(NOW(), INTERVAL 1 MINUTE) WHERE nodeID = '__cron_mode__'");
$result = $cronTest->restartCronTest(0, true);
r($result['modeState']) && p() && e('active');
