#!/usr/bin/env php
<?php

/**

title=测试 cronModel::executionModePriority();
timeout=0
cid=0

- 执行cron模块的executionModePriorityTest方法，参数是'web'  @1
- 执行cron模块的executionModePriorityTest方法，参数是'daemon'  @2
- 执行cron模块的executionModePriorityTest方法，参数是'runtime'  @3
- 执行cron模块的executionModePriorityTest方法，参数是'roadrunner'  @0
- 执行cron模块的executionModePriorityTest方法，参数是'unknown'  @0
- 执行cron模块的executionModePriorityTest方法，参数是''  @0

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$cron = new cronModelTest();

r($cron->executionModePriorityTest('web')) && p() && e('1');
r($cron->executionModePriorityTest('daemon')) && p() && e('2');
r($cron->executionModePriorityTest('runtime')) && p() && e('3');
r($cron->executionModePriorityTest('roadrunner')) && p() && e('0');
r($cron->executionModePriorityTest('unknown')) && p() && e('0');
r($cron->executionModePriorityTest('')) && p() && e('0');