#!/usr/bin/env php
<?php

/**

title=测试 projectModel::batchShiftPlanDate();
timeout=0
cid=0

- 步骤1：项目不存在属性result @fail
- 步骤2：任务没有起止日期属性message @任务3 未设置起止日期，已过滤。
- 步骤3：任务已关闭属性message @任务4 状态为已关闭，已过滤。
- 步骤4：执行超出项目范围属性message @迭代6 超出项目范围，已过滤。
- 步骤5：天数都是0属性message @没有需要调整的计划日期。
- 步骤6：任务超出所属迭代范围属性message @任务5 超出所属迭代范围，已过滤。
- 步骤7：后移1个自然日并写库
 - 属性result @success
 - 属性task5Begin @2026-04-03
 - 属性task5End @2026-04-11

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
include dirname(__FILE__, 2) . '/lib/shiftplan.php';

zenData('user')->gen(5);
zenData('holiday')->gen(0);
initShiftPlanData();
su('admin');

global $config;
$config->execution->weekend = 2;
$config->execution->restDay = 0;

$projectTest = new projectModelTest();

r($projectTest->batchShiftPlanDateTest(0, array(), array(5), 'backward', 1, 'backward', 1, 'natural')) && p('result') && e('fail'); // 步骤1：项目不存在
r($projectTest->batchShiftPlanDateTest(1, array(), array(3), 'backward', 1, 'backward', 1, 'natural')) && p('message') && e('任务3 未设置起止日期，已过滤。'); // 步骤2：任务没有起止日期
r($projectTest->batchShiftPlanDateTest(1, array(), array(4), 'backward', 1, 'backward', 1, 'natural')) && p('message') && e('任务4 状态为已关闭，已过滤。'); // 步骤3：任务已关闭
r($projectTest->batchShiftPlanDateTest(1, array(6), array(), 'forward', 200, 'forward', 200, 'natural')) && p('message') && e('迭代6 超出项目范围，已过滤。'); // 步骤4：执行超出项目范围
r($projectTest->batchShiftPlanDateTest(1, array(), array(1), 'backward', 0, 'backward', 0, 'natural')) && p('message') && e('没有需要调整的计划日期。'); // 步骤5：天数都是0
r($projectTest->batchShiftPlanDateTest(1, array(), array(5), 'backward', 30, 'backward', 30, 'natural')) && p('result,message,task5Begin,task5End') && e('fail,任务5 超出所属迭代范围，已过滤。,2026-04-02,2026-04-10'); // 步骤6：任务超出所属迭代范围
r($projectTest->batchShiftPlanDateTest(1, array(), array(5), 'backward', 1, 'backward', 1, 'natural')) && p('result,task5Begin,task5End') && e('success,2026-04-03,2026-04-11'); // 步骤7：后移1个自然日并写库
