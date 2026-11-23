#!/usr/bin/env php
<?php

/**

title=测试 cronModel::getLastTime();
timeout=0
cid=15883

- 初始状态没有调度器心跳 @1
- 写入调度器心跳 @2025-06-01 12:00:00
- 读取最后执行时间 @2025-06-01 12:00:00
- 调度器心跳字符串长度 @19
- 删除调度器心跳后返回空值 @1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$cron = new cronModelTest();
$cron->init();

r($cron->getLastTimeTest() === '') && p() && e('1');

$tester->dbh->exec("UPDATE zt_servernode SET heartbeatTime = '2025-06-01 12:00:00' WHERE nodeID = '__runtime_scheduler__'");
r($cron->getLastTimeTest()) && p() && e('2025-06-01 12:00:00');

$lastTime = $cron->getLastTimeTest();
r(strlen($lastTime)) && p() && e('19');

$tester->dbh->exec("UPDATE zt_servernode SET heartbeatTime = NULL WHERE nodeID = '__runtime_scheduler__'");
r($cron->getLastTimeTest() === '') && p() && e('1');
