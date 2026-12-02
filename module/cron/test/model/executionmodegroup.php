#!/usr/bin/env php
<?php

/**

title=测试 cronModel::executionModeGroup();
timeout=0
cid=0

- 执行cron模块的executionModeGroupTest方法，参数是'web'  @web
- 执行cron模块的executionModeGroupTest方法，参数是'daemon'  @daemon
- 执行cron模块的executionModeGroupTest方法，参数是'roadrunner'  @daemon
- 执行cron模块的executionModeGroupTest方法，参数是'runtime'  @runtime
- 执行cron模块的executionModeGroupTest方法，参数是'unknown'  @unknown
- 执行cron模块的executionModeGroupTest方法，参数是'') ===   @1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$cron = new cronModelTest();

r($cron->executionModeGroupTest('web')) && p() && e('web');
r($cron->executionModeGroupTest('daemon')) && p() && e('daemon');
r($cron->executionModeGroupTest('roadrunner')) && p() && e('daemon');
r($cron->executionModeGroupTest('runtime')) && p() && e('runtime');
r($cron->executionModeGroupTest('unknown')) && p() && e('unknown');
r($cron->executionModeGroupTest('') === '') && p() && e('1');