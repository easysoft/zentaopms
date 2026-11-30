#!/usr/bin/env php
<?php

/**

title=测试 cronModel::acquireExecutionMode();
timeout=0
cid=0

- 执行cron模块的acquireExecutionModeTest方法，参数是'invalid', 'test:invalid'  @0
- 执行cron模块的acquireExecutionModeTest方法，参数是'web', ''  @0
- 执行cron模块的acquireExecutionModeTest方法，参数是'web', 'test:web-runner'  @1
- 执行cron模块的executionModeActiveTest方法，参数是'web'  @1
- 执行cron模块的acquireExecutionModeTest方法，参数是'daemon', 'test:daemon-runner'  @1
- 执行cron模块的acquireExecutionModeTest方法，参数是'web', 'test:web-runner'  @0
- 执行cron模块的acquireExecutionModeTest方法，参数是'runtime', 'test:runtime-runner'  @1
- 执行cron模块的acquireExecutionModeTest方法，参数是'daemon', 'test:daemon-runner'  @0

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$cron = new cronModelTest();
$cron->init();

$tester->dbh->exec("UPDATE zt_servernode SET state = 'stopped', role = '', leaderEnd = NULL, version = '0' WHERE nodeID = '__cron_mode__'");

r($cron->acquireExecutionModeTest('invalid', 'test:invalid')) && p() && e('0');
r($cron->acquireExecutionModeTest('web', '')) && p() && e('0');
r($cron->acquireExecutionModeTest('web', 'test:web-runner')) && p() && e('1');
r($cron->executionModeActiveTest('web')) && p() && e('1');
r($cron->acquireExecutionModeTest('daemon', 'test:daemon-runner')) && p() && e('1');
r($cron->acquireExecutionModeTest('web', 'test:web-runner')) && p() && e('0');
r($cron->acquireExecutionModeTest('runtime', 'test:runtime-runner')) && p() && e('1');
r($cron->acquireExecutionModeTest('daemon', 'test:daemon-runner')) && p() && e('0');