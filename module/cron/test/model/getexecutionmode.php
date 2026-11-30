#!/usr/bin/env php
<?php

/**

title=测试 cronModel::getExecutionMode();
timeout=0
cid=0

- 执行cron模块的getExecutionModeTest方法，参数是 ===   @1
- 执行cron模块的getExecutionModeTest方法  @web
- 执行cron模块的getExecutionModeTest方法  @daemon
- 执行cron模块的getExecutionModeTest方法  @runtime
- 执行cron模块的getExecutionModeTest方法，参数是 ===   @1
- 执行cron模块的getExecutionModeTest方法，参数是 ===   @1
- 执行cron模块的getExecutionModeTest方法，参数是 ===   @1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$cron = new cronModelTest();
$cron->init();

$tester->dbh->exec("UPDATE zt_servernode SET state = 'stopped', role = '', leaderEnd = NULL WHERE nodeID = '__cron_mode__'");
r($cron->getExecutionModeTest() === '') && p() && e('1');

$tester->dbh->exec("UPDATE zt_servernode SET state = 'active', role = 'web', leaderEnd = DATE_ADD(NOW(), INTERVAL 1 MINUTE) WHERE nodeID = '__cron_mode__'");
r($cron->getExecutionModeTest()) && p() && e('web');

$tester->dbh->exec("UPDATE zt_servernode SET role = 'roadrunner' WHERE nodeID = '__cron_mode__'");
r($cron->getExecutionModeTest()) && p() && e('daemon');

$tester->dbh->exec("UPDATE zt_servernode SET role = 'runtime' WHERE nodeID = '__cron_mode__'");
r($cron->getExecutionModeTest()) && p() && e('runtime');

$tester->dbh->exec("UPDATE zt_servernode SET role = 'daemon', leaderEnd = DATE_SUB(NOW(), INTERVAL 1 MINUTE) WHERE nodeID = '__cron_mode__'");
r($cron->getExecutionModeTest() === '') && p() && e('1');

$tester->dbh->exec("UPDATE zt_servernode SET state = 'stopped', leaderEnd = DATE_ADD(NOW(), INTERVAL 1 MINUTE) WHERE nodeID = '__cron_mode__'");
r($cron->getExecutionModeTest() === '') && p() && e('1');

$tester->dbh->exec("UPDATE zt_servernode SET state = 'active', leaderEnd = NULL WHERE nodeID = '__cron_mode__'");
r($cron->getExecutionModeTest() === '') && p() && e('1');