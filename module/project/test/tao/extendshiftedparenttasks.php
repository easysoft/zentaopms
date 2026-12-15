#!/usr/bin/env php
<?php

/**

title=测试 projectTao::extendShiftedParentTasks();
timeout=0
cid=0

- 步骤1：不是自动延长时直接返回 @0
- 步骤2：子任务超出父任务时延长父任务 @0,1:2026-03-01:2026-03-20

- 步骤3：父任务已关闭则本任务失败 @1,taskCleared

- 步骤4：延长后超出项目则本任务失败 @1,taskCleared

- 步骤5：子任务仍在父任务范围内 @0
- 步骤6：limitTaskDate 为 0 时不校验或放宽执行范围 @0,1:2026-03-02:2026-04-15

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';
include dirname(__FILE__, 2) . '/lib/shiftplan.php';

zenData('user')->gen(5);
su('admin');

$projectTest = new projectTaoTest();
$projectTest->objectModel->config->limitTaskDate = 1;

$limit = shiftPlanState('limit');
$limit['executionList'][2] = shiftPlanExec(2, 1, 'stage', '2026-03-01', '2026-03-31');
$limit['taskList'][1] = shiftPlanTask(1, 0, 2, '2026-03-02', '2026-03-10');
$limit['taskList'][2] = shiftPlanTask(2, 1, 2, '2026-03-03', '2026-03-08');
$limit['taskProposed'][2] = array('begin' => '2026-03-01', 'end' => '2026-03-20');

$extend = shiftPlanState('auto');
$extend['executionList'][2] = shiftPlanExec(2, 1, 'stage', '2026-03-01', '2026-03-31');
$extend['taskList'][1] = shiftPlanTask(1, 0, 2, '2026-03-02', '2026-03-10');
$extend['taskList'][2] = shiftPlanTask(2, 1, 2, '2026-03-03', '2026-03-08');
$extend['taskProposed'][2] = array('begin' => '2026-03-01', 'end' => '2026-03-20');

$closed = shiftPlanState('auto');
$closed['executionList'][2] = shiftPlanExec(2, 1, 'stage', '2026-03-01', '2026-03-31');
$closed['taskList'][1] = shiftPlanTask(1, 0, 2, '2026-03-02', '2026-03-10', 'closed');
$closed['taskList'][2] = shiftPlanTask(2, 1, 2, '2026-03-03', '2026-03-08');
$closed['taskProposed'][2] = array('begin' => '2026-03-01', 'end' => '2026-03-20');

$projectEnd = shiftPlanState('auto', 'scrum', 1, '2026-01-01', '2026-03-31');
$projectEnd['executionList'][2] = shiftPlanExec(2, 1, 'stage', '2026-03-01', '2026-03-20');
$projectEnd['taskList'][1] = shiftPlanTask(1, 0, 2, '2026-03-02', '2026-03-10');
$projectEnd['taskList'][2] = shiftPlanTask(2, 1, 2, '2026-03-03', '2026-03-08');
$projectEnd['taskProposed'][2] = array('begin' => '2026-03-02', 'end' => '2026-04-15');

$inside = shiftPlanState('auto');
$inside['executionList'][2] = shiftPlanExec(2, 1, 'stage', '2026-03-01', '2026-03-31');
$inside['taskList'][1] = shiftPlanTask(1, 0, 2, '2026-03-02', '2026-03-10');
$inside['taskList'][2] = shiftPlanTask(2, 1, 2, '2026-03-03', '2026-03-08');
$inside['taskProposed'][2] = array('begin' => '2026-03-04', 'end' => '2026-03-08');

r($projectTest->extendShiftedParentTasksTest($limit)) && p() && e('0'); // 步骤1：不是自动延长时直接返回
r($projectTest->extendShiftedParentTasksTest($extend)) && p() && e('0,1:2026-03-01:2026-03-20'); // 步骤2：子任务超出父任务时延长父任务
r($projectTest->extendShiftedParentTasksTest($closed)) && p() && e('1,taskCleared'); // 步骤3：父任务已关闭则本任务失败
r($projectTest->extendShiftedParentTasksTest($projectEnd)) && p() && e('1,taskCleared'); // 步骤4：延长后超出项目则本任务失败
r($projectTest->extendShiftedParentTasksTest($inside)) && p() && e('0'); // 步骤5：子任务仍在父任务范围内

$projectTest->objectModel->config->limitTaskDate = 0;
r($projectTest->extendShiftedParentTasksTest($projectEnd)) && p() && e('0,1:2026-03-02:2026-04-15'); // 步骤6：limitTaskDate 为 0 时不校验或放宽执行范围
