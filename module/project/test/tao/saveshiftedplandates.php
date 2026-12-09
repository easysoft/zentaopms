#!/usr/bin/env php
<?php

/**

title=测试 projectTao::saveShiftedPlanDates();
timeout=0
cid=0

- 步骤1：只有过滤信息时失败属性result @fail
- 步骤2：过滤提示带上编号属性message @任务4 状态为已关闭，已过滤。
- 步骤3：保存执行的新日期
 - 属性result @success
 - 属性probeBegin @2026-06-02
 - 属性probeEnd @2026-06-28
 - 属性warningMessage @~~
- 步骤4：保存任务的新日期
 - 属性result @success
 - 属性probeBegin @2026-04-03
 - 属性probeEnd @2026-04-11
- 步骤5：日期没有变化属性message @没有需要调整的计划日期。
- 步骤6：同步延长父任务属性message @任务2 超出父任务范围，将同步延长父任务的起止时间。
- 步骤7：返回任务超出迭代范围的提示属性message @任务5 超出所属迭代范围，已过滤。
- 步骤8：部分保存成功时返回过滤警告及成功提示
 - 属性result @success
 - 属性warningMessage @任务5 超出所属迭代范围，已过滤。|其余对象修改成功
- 步骤9：同批返回两条父级越界提示 @阶段2 作为父级修改后会导致子阶段越界，已过滤。,任务1 作为父级修改后会导致子任务越界，已过滤。

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';
include dirname(__FILE__, 2) . '/lib/shiftplan.php';

zenData('user')->gen(5);
zenData('holiday')->gen(0);
initShiftPlanData();
su('admin');

global $config;
$config->execution->weekend = 2;
$config->execution->restDay = 0;

$projectTest = new projectTaoTest();
$project = $projectTest->instance->fetchByID(1);

$filtered = shiftPlanState();
$filtered['project'] = $project;
$filtered['filtered']['closed'][] = 'task:4';

$executionFiltered = shiftPlanState();
$executionFiltered['project'] = $project;
$executionFiltered['filtered']['execution'][] = 'task:5';

$warningState = shiftPlanState();
$warningState['project'] = $project;
$warningState['executionList'][6] = shiftPlanExec(6, 1, 'sprint', '2026-06-01', '2026-06-30');
$warningState['execProposed'][6] = array('begin' => '2026-06-02', 'end' => '2026-06-28');
$warningState['filtered']['execution'][] = 'task:5';

$combinedOverflow = shiftPlanState();
$combinedOverflow['project'] = $project;
$combinedOverflow['filtered']['childStageOverflow'][] = 'stage:2';
$combinedOverflow['filtered']['childTaskOverflow'][]  = 'task:1';

$same = shiftPlanState();
$same['project'] = $project;
$same['taskList'][5] = shiftPlanTask(5, 0, 3, '2026-04-02', '2026-04-10');
$same['taskProposed'][5] = array('begin' => '2026-04-02', 'end' => '2026-04-10');

$execState = shiftPlanState();
$execState['project'] = $project;
$execState['executionList'][6] = shiftPlanExec(6, 1, 'sprint', '2026-06-01', '2026-06-30');
$execState['execProposed'][6] = array('begin' => '2026-06-02', 'end' => '2026-06-28');

$taskState = shiftPlanState();
$taskState['project'] = $project;
$taskState['taskList'][5] = shiftPlanTask(5, 0, 3, '2026-04-02', '2026-04-10');
$taskState['taskProposed'][5] = array('begin' => '2026-04-03', 'end' => '2026-04-11');

$extendState = shiftPlanState();
$extendState['project'] = $project;
$extendState['taskList'][1] = shiftPlanTask(1, 0, 2, '2026-03-02', '2026-03-10');
$extendState['taskList'][2] = shiftPlanTask(2, 1, 2, '2026-03-03', '2026-03-08');
$extendState['taskProposed'][2] = array('begin' => '2026-03-04', 'end' => '2026-03-09');
$extendState['extend'][1] = array('begin' => '2026-03-01', 'end' => '2026-03-12');
$extendState['extendNames'][] = 'task:2';

r($projectTest->saveShiftedPlanDatesTest($filtered)) && p('result') && e('fail'); // 步骤1：只有过滤信息时失败
r($projectTest->saveShiftedPlanDatesTest($filtered)) && p('message') && e('任务4 状态为已关闭，已过滤。'); // 步骤2：过滤提示带上编号
r($projectTest->saveShiftedPlanDatesTest($execState, 0, 6)) && p('result,probeBegin,probeEnd,warningMessage') && e('success,2026-06-02,2026-06-28,~~'); // 步骤3：保存执行的新日期
r($projectTest->saveShiftedPlanDatesTest($taskState, 5, 0)) && p('result,probeBegin,probeEnd') && e('success,2026-04-03,2026-04-11'); // 步骤4：保存任务的新日期
r($projectTest->saveShiftedPlanDatesTest($same)) && p('message') && e('没有需要调整的计划日期。'); // 步骤5：日期没有变化
r($projectTest->saveShiftedPlanDatesTest($extendState, 1, 0)) && p('message') && e('任务2 超出父任务范围，将同步延长父任务的起止时间。'); // 步骤6：同步延长父任务
r($projectTest->saveShiftedPlanDatesTest($executionFiltered)) && p('message') && e('任务5 超出所属迭代范围，已过滤。'); // 步骤7：返回任务超出迭代范围的提示
$warningResult = $projectTest->saveShiftedPlanDatesTest($warningState);
$warningResult['warningMessage'] = str_replace("\n", '|', $warningResult['warningMessage']);
r($warningResult) && p('result,warningMessage') && e('success,任务5 超出所属迭代范围，已过滤。|其余对象修改成功'); // 步骤8：部分保存成功时返回过滤警告及成功提示
r(explode("\n", $projectTest->saveShiftedPlanDatesTest($combinedOverflow)['message'])) && p('0,1') && e('阶段2 作为父级修改后会导致子阶段越界，已过滤。,任务1 作为父级修改后会导致子任务越界，已过滤。'); // 步骤9：同批返回两条父级越界提示
