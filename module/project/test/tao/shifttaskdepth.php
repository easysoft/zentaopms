#!/usr/bin/env php
<?php

/**

title=测试 projectTao::shiftTaskDepth();
timeout=0
cid=0

- 步骤1：没有父任务 @0
- 步骤2：一层父任务 @1
- 步骤3：两层父任务 @2
- 步骤4：父任务不在列表里时深度为0 @0
- 步骤5：兄弟任务深度为0 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';
include dirname(__FILE__, 2) . '/lib/shiftplan.php';

zenData('user')->gen(5);
su('admin');

$taskList = array(
    1 => shiftPlanTask(1, 0, 2, '2026-03-02', '2026-03-10'),
    2 => shiftPlanTask(2, 1, 2, '2026-03-03', '2026-03-08'),
    6 => shiftPlanTask(6, 2, 2, '2026-03-04', '2026-03-06'),
    7 => shiftPlanTask(7, 99, 2, '2026-03-04', '2026-03-06'),
    5 => shiftPlanTask(5, 0, 3, '2026-04-02', '2026-04-10'),
);

$projectTest = new projectTaoTest();

r($projectTest->shiftTaskDepthTest(1, $taskList)) && p() && e('0'); // 步骤1：没有父任务
r($projectTest->shiftTaskDepthTest(2, $taskList)) && p() && e('1'); // 步骤2：一层父任务
r($projectTest->shiftTaskDepthTest(6, $taskList)) && p() && e('2'); // 步骤3：两层父任务
r($projectTest->shiftTaskDepthTest(7, $taskList)) && p() && e('0'); // 步骤4：父任务不在列表里时深度为0
r($projectTest->shiftTaskDepthTest(5, $taskList)) && p() && e('0'); // 步骤5：兄弟任务深度为0