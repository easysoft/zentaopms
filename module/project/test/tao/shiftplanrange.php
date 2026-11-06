#!/usr/bin/env php
<?php

/**

title=测试 projectTao::shiftPlanRange();
timeout=0
cid=0

- 步骤1：任务用本次拟保存日期 @2026-03-04,2026-03-12

- 步骤2：任务没有拟保存日期时用原日期 @2026-03-02,2026-03-10

- 步骤3：任务不存在 @0000-00-00,0000-00-00

- 步骤4：执行用本次拟保存日期 @2026-04-02,2026-04-20

- 步骤5：执行没有拟保存日期时用原日期 @2026-03-01,2026-03-31

- 步骤6：执行不存在 @0000-00-00,0000-00-00

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';
include dirname(__FILE__, 2) . '/lib/shiftplan.php';

zenData('user')->gen(5);
su('admin');

$stored = shiftPlanState();
$stored['taskList'][1] = shiftPlanTask(1, 0, 2, '2026-03-02', '2026-03-10');
$stored['executionList'][2] = shiftPlanExec(2, 1, 'stage', '2026-03-01', '2026-03-31');

$proposed = $stored;
$proposed['taskProposed'][1] = array('begin' => '2026-03-04', 'end' => '2026-03-12');
$proposed['execProposed'][2] = array('begin' => '2026-04-02', 'end' => '2026-04-20');

$projectTest = new projectTaoTest();

r($projectTest->shiftPlanRangeTest($proposed, 'task', 1)) && p() && e('2026-03-04,2026-03-12'); // 步骤1：任务用本次拟保存日期
r($projectTest->shiftPlanRangeTest($stored, 'task', 1)) && p() && e('2026-03-02,2026-03-10'); // 步骤2：任务没有拟保存日期时用原日期
r($projectTest->shiftPlanRangeTest($stored, 'task', 9)) && p() && e('0000-00-00,0000-00-00'); // 步骤3：任务不存在
r($projectTest->shiftPlanRangeTest($proposed, 'execution', 2)) && p() && e('2026-04-02,2026-04-20'); // 步骤4：执行用本次拟保存日期
r($projectTest->shiftPlanRangeTest($stored, 'execution', 2)) && p() && e('2026-03-01,2026-03-31'); // 步骤5：执行没有拟保存日期时用原日期
r($projectTest->shiftPlanRangeTest($stored, 'execution', 9)) && p() && e('0000-00-00,0000-00-00'); // 步骤6：执行不存在