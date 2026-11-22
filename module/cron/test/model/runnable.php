#!/usr/bin/env php
<?php

/**

title=测试 cronModel::runnable();
timeout=0
cid=15887

- cron全局配置关闭 @0
- 没有调度器心跳 @1
- 调度器心跳新鲜 @0
- 调度器心跳超过阈值 @1
- 恢复到新鲜心跳 @0

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$cron = new cronModelTest();
$cron->init();

$tester->config->global->cron = 0;
r($cron->runnableTest()) && p() && e('0');

$tester->config->global->cron = 1;
$tester->config->cron->maxRunTime = 300;
$tester->dbh->exec('UPDATE zt_servernode SET heartbeatTime = NULL WHERE nodeID = \'__runtime_scheduler__\'');
r($cron->runnableTest()) && p() && e('1');

$tester->dbh->exec("UPDATE zt_servernode SET heartbeatTime = '" . date(DT_DATETIME1, time() - 60) . "' WHERE nodeID = '__runtime_scheduler__'");
r($cron->runnableTest()) && p() && e('0');

$tester->dbh->exec("UPDATE zt_servernode SET heartbeatTime = '" . date(DT_DATETIME1, time() - 600) . "' WHERE nodeID = '__runtime_scheduler__'");
r($cron->runnableTest()) && p() && e('1');

$tester->dbh->exec("UPDATE zt_servernode SET heartbeatTime = '" . date(DT_DATETIME1) . "' WHERE nodeID = '__runtime_scheduler__'");
r($cron->runnableTest()) && p() && e('0');
