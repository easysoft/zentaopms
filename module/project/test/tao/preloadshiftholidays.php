#!/usr/bin/env php
<?php

/**

title=测试 projectTao::preloadShiftHolidays();
timeout=0
cid=0

- 步骤1：没有可选日期时不查 @none
- 步骤2：按任务起止向两侧扩展60天 @2026-01-01,2026-05-09|2026-03-09|2026-03-07

- 步骤3：只选中六月阶段时不带上三月记录 @2026-04-02,2026-07-31|2026-06-01|none

- 步骤4：编号不存在或日期为空时不查 @none
- 步骤5：任务和阶段的日期合并成一个区间 @2026-01-01,2026-07-31|2026-03-09,2026-06-01|2026-03-07

- 步骤6：天数变大时区间跟着变宽 @2025-11-12,2026-06-28|2026-03-09,2026-06-01|2026-03-07

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';
include dirname(__FILE__, 2) . '/lib/shiftplan.php';

zenData('user')->gen(5);
$holiday = zenData('holiday');
$holiday->id->range('1-3');
$holiday->name->range('假期1,补班1,假期2');
$holiday->type->range('holiday,working,holiday');
$holiday->begin->range('`2026-03-09`,`2026-03-07`,`2026-06-01`');
$holiday->end->range('`2026-03-09`,`2026-03-07`,`2026-06-01`');
$holiday->gen(3);
su('admin');

$task = shiftPlanTask(2, 1, 2, '2026-03-02', '2026-03-10');
$emptyTask = shiftPlanTask(3, 0, 2, '0000-00-00', '0000-00-00');
$june = shiftPlanExec(6, 1, 'sprint', '2026-06-01', '2026-06-01');

$projectTest = new projectTaoTest();

r($projectTest->preloadShiftHolidaysTest(array(), array(), array(), array(), 1, 1)) && p() && e('none'); // 步骤1：没有可选日期时不查
r($projectTest->preloadShiftHolidaysTest(array(), array(2 => $task), array(), array(2), 1, 1)) && p() && e('2026-01-01,2026-05-09|2026-03-09|2026-03-07'); // 步骤2：按任务起止向两侧扩展60天
r($projectTest->preloadShiftHolidaysTest(array(6 => $june), array(), array(6), array(), 0, 0)) && p() && e('2026-04-02,2026-07-31|2026-06-01|none'); // 步骤3：只选中六月阶段时不带上三月记录
r($projectTest->preloadShiftHolidaysTest(array(), array(3 => $emptyTask), array(9), array(3), 1, 1)) && p() && e('none'); // 步骤4：编号不存在或日期为空时不查
r($projectTest->preloadShiftHolidaysTest(array(6 => $june), array(2 => $task), array(6), array(2), 1, 1)) && p() && e('2026-01-01,2026-07-31|2026-03-09,2026-06-01|2026-03-07'); // 步骤5：任务和阶段的日期合并成一个区间
r($projectTest->preloadShiftHolidaysTest(array(), array(2 => $task), array(), array(2), 10, 20)) && p() && e('2025-11-12,2026-06-28|2026-03-09,2026-06-01|2026-03-07'); // 步骤6：天数变大时区间跟着变宽