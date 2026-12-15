#!/usr/bin/env php
<?php

/**

title=测试 cronModel::parseCron();
timeout=0
cid=15885

- 执行$parse第2条的command属性 @moduleName=execution&methodName=computeburn
- 执行$parse第3条的command属性 @moduleName=execution&methodName=computecfd
- 执行$parse[1]) ? 1 : 0 @1
- 执行$parse第1条的command属性 @~~
- 执行cron模块的parseCronTest方法，参数是array  @1
- 执行cron模块的parseCronTest方法，参数是$invalidCron)) === 0 ? 1 : 0  @1
- 执行$validResult第100条的schema属性 @30 23 * * *
- 执行$parse) > 0 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

$cron = new cronModelTest();
$cron->init();

// 获取现有cron数据进行测试
$crons = $cron->getCronsTest('nostop');
$parse = $cron->parseCronTest($crons);

// 测试步骤1：验证id为2的定时任务解析结果
r($parse) && p('2:command') && e('moduleName=execution&methodName=computeburn');

// 测试步骤2：验证id为3的定时任务解析结果
r($parse) && p('3:command') && e('moduleName=execution&methodName=computecfd');

// 测试步骤3：验证id为1的定时任务解析结果（空命令）
r(isset($parse[1]) ? 1 : 0) && p() && e('1');
r($parse) && p('1:command') && e('~~');

// 测试步骤4：测试空数组输入
r(count($cron->parseCronTest(array())) === 0 ? 1 : 0) && p() && e('1');

// 测试步骤5：测试无效cron表达式处理
$invalidCron = array((object)array(
    'id' => 999,
    'm' => 'invalid',
    'h' => 'invalid',
    'dom' => '*',
    'mon' => '*',
    'dow' => '*',
    'command' => 'test'
));
r(count($cron->parseCronTest($invalidCron)) === 0 ? 1 : 0) && p() && e('1');

// 测试步骤6：测试有效cron表达式的结构
$validCron = array((object)array(
    'id' => 100,
    'm' => '30',
    'h' => '23',
    'dom' => '*',
    'mon' => '*',
    'dow' => '*',
    'command' => 'moduleName=test&methodName=valid'
));
$validResult = $cron->parseCronTest($validCron);
r($validResult) && p('100:schema') && e('30 23 * * *');

// 测试步骤7：测试解析多个有效任务
r(count($parse) > 0) && p() && e('1');