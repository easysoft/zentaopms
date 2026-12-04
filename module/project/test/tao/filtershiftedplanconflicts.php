#!/usr/bin/env php
<?php

/**

title=测试 projectTao::filterShiftedPlanConflicts();
timeout=0
cid=0

- 步骤1：父阶段包不住未选中子阶段 @childStageOverflow=stage:2;exec=;task=
- 步骤2：父任务包不住未选中子任务 @childTaskOverflow=task:1;exec=;task=
- 步骤3：子阶段超出父阶段 @parentStage=stage:4;exec=;task=
- 步骤4：执行超出项目 @project=sprint:6;exec=;task=
- 步骤5：子任务超出父任务 @parentTask=task:2;exec=;task=
- 步骤6：范围合法时保留 @none;exec=;task=5
- 步骤7：任务超出未选中迭代 @execution=task:7;exec=;task=
- 步骤8：任务在选中迭代新范围内 @none;exec=6;task=7
- 步骤9：父级同时勾选子项时循环复检 @parentStage=stage:4,childStageOverflow=stage:2;exec=;task=
- 步骤10：limitTaskDate 为 1 时执行平移因任务越界过滤 @childTaskOverflow=stage:2;exec=;task=
- 步骤11：limitTaskDate 为 0 时执行平移不因任务越界过滤 @none;exec=2;task=
- 步骤12：limitTaskDate 为 0 时任务可超出所属迭代 @none;exec=;task=7
- 步骤13：limitTaskDate 为 0 时子阶段越界仍过滤 @childStageOverflow=stage:2;exec=;task=
- 步骤14：同批记录子阶段与子任务父级越界 @childStageOverflow=stage:2,childTaskOverflow=task:1;exec=;task=

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';
include dirname(__FILE__, 2) . '/lib/shiftplan.php';

zenData('user')->gen(5);
su('admin');

$projectTest = new projectTaoTest();
$projectTest->objectModel->config->limitTaskDate = 1;

$overflowStage = shiftPlanState();
$overflowStage['executionList'][2] = shiftPlanExec(2, 1, 'stage', '2026-03-01', '2026-03-31');
$overflowStage['executionList'][4] = shiftPlanExec(4, 2, 'stage', '2026-03-05', '2026-03-20', 'wait', 2);
$overflowStage['execProposed'][2] = array('begin' => '2026-03-10', 'end' => '2026-03-15');

$overflowTask = shiftPlanState();
$overflowTask['taskList'][1] = shiftPlanTask(1, 0, 2, '2026-03-02', '2026-03-10');
$overflowTask['taskList'][2] = shiftPlanTask(2, 1, 2, '2026-03-03', '2026-03-08');
$overflowTask['taskProposed'][1] = array('begin' => '2026-03-06', 'end' => '2026-03-07');

$parentStage = shiftPlanState();
$parentStage['executionList'][2] = shiftPlanExec(2, 1, 'stage', '2026-03-05', '2026-03-20');
$parentStage['executionList'][4] = shiftPlanExec(4, 2, 'stage', '2026-03-06', '2026-03-18', 'wait', 2);
$parentStage['execProposed'][4] = array('begin' => '2026-03-01', 'end' => '2026-03-25');

$projectRange = shiftPlanState();
$projectRange['executionList'][6] = shiftPlanExec(6, 1, 'sprint', '2026-06-01', '2026-06-30');
$projectRange['execProposed'][6] = array('begin' => '2025-11-01', 'end' => '2026-06-30');

$parentTask = shiftPlanState();
$parentTask['taskList'][1] = shiftPlanTask(1, 0, 2, '2026-03-02', '2026-03-10');
$parentTask['taskList'][2] = shiftPlanTask(2, 1, 2, '2026-03-03', '2026-03-08');
$parentTask['taskProposed'][2] = array('begin' => '2026-03-01', 'end' => '2026-03-20');

$inside = shiftPlanState();
$inside['taskList'][5] = shiftPlanTask(5, 0, 3, '2026-04-02', '2026-04-10');
$inside['taskProposed'][5] = array('begin' => '2026-04-03', 'end' => '2026-04-11');

$outsideExecution = shiftPlanState();
$outsideExecution['executionList'][6] = shiftPlanExec(6, 1, 'sprint', '2026-06-01', '2026-06-30');
$outsideExecution['taskList'][7] = shiftPlanTask(7, 0, 6, '2026-06-10', '2026-06-20');
$outsideExecution['taskProposed'][7] = array('begin' => '2026-07-01', 'end' => '2026-07-10');

$executionTaskOverflow = shiftPlanState();
$executionTaskOverflow['executionList'][2] = shiftPlanExec(2, 1, 'stage', '2026-03-01', '2026-03-31');
$executionTaskOverflow['taskList'][1] = shiftPlanTask(1, 0, 2, '2026-03-02', '2026-03-10');
$executionTaskOverflow['execProposed'][2] = array('begin' => '2026-03-15', 'end' => '2026-03-31');

$insideProposedExecution = shiftPlanState();
$insideProposedExecution['executionList'][6] = shiftPlanExec(6, 1, 'sprint', '2026-06-01', '2026-06-30');
$insideProposedExecution['execProposed'][6] = array('begin' => '2026-07-01', 'end' => '2026-07-31');
$insideProposedExecution['taskList'][7] = shiftPlanTask(7, 0, 6, '2026-06-10', '2026-06-20');
$insideProposedExecution['taskProposed'][7] = array('begin' => '2026-07-02', 'end' => '2026-07-10');

$mixedOverflow = shiftPlanState();
$mixedOverflow['executionList'][2] = shiftPlanExec(2, 1, 'stage', '2026-03-01', '2026-03-31');
$mixedOverflow['executionList'][4] = shiftPlanExec(4, 2, 'stage', '2026-03-05', '2026-03-20', 'wait', 2);
$mixedOverflow['execProposed'][2] = array('begin' => '2026-03-10', 'end' => '2026-03-15');
$mixedOverflow['execProposed'][4] = array('begin' => '2026-03-05', 'end' => '2026-03-12');

$mixedParentOverflow = shiftPlanState();
$mixedParentOverflow['executionList'][2] = shiftPlanExec(2, 1, 'stage', '2026-03-01', '2026-03-31');
$mixedParentOverflow['executionList'][4] = shiftPlanExec(4, 2, 'stage', '2026-03-05', '2026-03-20', 'wait', 2);
$mixedParentOverflow['execProposed'][2] = array('begin' => '2026-03-10', 'end' => '2026-03-15');
$mixedParentOverflow['taskList'][1] = shiftPlanTask(1, 0, 2, '2026-03-02', '2026-03-10');
$mixedParentOverflow['taskList'][2] = shiftPlanTask(2, 1, 2, '2026-03-03', '2026-03-08');
$mixedParentOverflow['taskProposed'][1] = array('begin' => '2026-03-06', 'end' => '2026-03-07');

r($projectTest->filterShiftedPlanConflictsTest($overflowStage)) && p() && e('childStageOverflow=stage:2;exec=;task='); // 步骤1：父阶段包不住未选中子阶段
r($projectTest->filterShiftedPlanConflictsTest($overflowTask)) && p() && e('childTaskOverflow=task:1;exec=;task='); // 步骤2：父任务包不住未选中子任务
r($projectTest->filterShiftedPlanConflictsTest($parentStage)) && p() && e('parentStage=stage:4;exec=;task='); // 步骤3：子阶段超出父阶段
r($projectTest->filterShiftedPlanConflictsTest($projectRange)) && p() && e('project=sprint:6;exec=;task='); // 步骤4：执行超出项目
r($projectTest->filterShiftedPlanConflictsTest($parentTask)) && p() && e('parentTask=task:2;exec=;task='); // 步骤5：子任务超出父任务
r($projectTest->filterShiftedPlanConflictsTest($inside)) && p() && e('none;exec=;task=5'); // 步骤6：范围合法时保留
r($projectTest->filterShiftedPlanConflictsTest($outsideExecution)) && p() && e('execution=task:7;exec=;task='); // 步骤7：任务超出未选中迭代
r($projectTest->filterShiftedPlanConflictsTest($insideProposedExecution)) && p() && e('none;exec=6;task=7'); // 步骤8：任务在选中迭代新范围内
r($projectTest->filterShiftedPlanConflictsTest($mixedOverflow)) && p() && e('parentStage=stage:4,childStageOverflow=stage:2;exec=;task='); // 步骤9：父级同时勾选子项时循环复检
r($projectTest->filterShiftedPlanConflictsTest($executionTaskOverflow)) && p() && e('childTaskOverflow=stage:2;exec=;task='); // 步骤10：limitTaskDate 为 1 时执行平移因任务越界过滤

$projectTest->objectModel->config->limitTaskDate = 0;
r($projectTest->filterShiftedPlanConflictsTest($executionTaskOverflow)) && p() && e('none;exec=2;task='); // 步骤11：limitTaskDate 为 0 时执行平移不因任务越界过滤
r($projectTest->filterShiftedPlanConflictsTest($outsideExecution)) && p() && e('none;exec=;task=7'); // 步骤12：limitTaskDate 为 0 时任务可超出所属迭代
r($projectTest->filterShiftedPlanConflictsTest($overflowStage)) && p() && e('childStageOverflow=stage:2;exec=;task='); // 步骤13：limitTaskDate 为 0 时子阶段越界仍过滤
r($projectTest->filterShiftedPlanConflictsTest($mixedParentOverflow)) && p() && e('childStageOverflow=stage:2,childTaskOverflow=task:1;exec=;task='); // 步骤14：同批记录子阶段与子任务父级越界
