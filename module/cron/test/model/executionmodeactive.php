#!/usr/bin/env php
<?php

/**

title=测试 cronModel::executionModeActive();
timeout=0
cid=0

- 执行cron模块的executionModeActiveTest方法，参数是'web'  @1
- 执行cron模块的executionModeActiveTest方法，参数是'roadrunner'  @1
- 执行cron模块的executionModeActiveTest方法，参数是'web'  @0
- 执行cron模块的executionModeActiveTest方法，参数是'web'  @0
- 执行cron模块的executionModeActiveTest方法，参数是'web'  @0
- 执行cron模块的executionModeActiveTest方法，参数是'web'  @0

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$cron = new cronModelTest();
$cron->init();

$tester->dbh->exec("UPDATE zt_servernode SET state = 'active', role = 'web', leaderEnd = DATE_ADD(NOW(), INTERVAL 1 MINUTE) WHERE nodeID = '__cron_mode__'");
r($cron->executionModeActiveTest('web')) && p() && e('1');

$tester->dbh->exec("UPDATE zt_servernode SET role = 'daemon' WHERE nodeID = '__cron_mode__'");
r($cron->executionModeActiveTest('roadrunner')) && p() && e('1');
r($cron->executionModeActiveTest('web')) && p() && e('0');

$tester->dbh->exec("UPDATE zt_servernode SET role = 'web', leaderEnd = DATE_SUB(NOW(), INTERVAL 1 MINUTE) WHERE nodeID = '__cron_mode__'");
r($cron->executionModeActiveTest('web')) && p() && e('0');

$tester->dbh->exec("UPDATE zt_servernode SET state = 'stopped', leaderEnd = DATE_ADD(NOW(), INTERVAL 1 MINUTE) WHERE nodeID = '__cron_mode__'");
r($cron->executionModeActiveTest('web')) && p() && e('0');

$tester->dbh->exec("UPDATE zt_servernode SET state = 'active', leaderEnd = NULL WHERE nodeID = '__cron_mode__'");
r($cron->executionModeActiveTest('web')) && p() && e('0');