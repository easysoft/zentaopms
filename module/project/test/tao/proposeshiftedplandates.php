#!/usr/bin/env php
<?php

/**

title=测试 projectTao::proposeShiftedPlanDates();
timeout=0
cid=0

- 步骤1：项目不存在属性message @您无权访问该项目！
- 步骤2：任务后移1天属性proposed @task2:2026-03-04:2026-03-09
- 步骤3：已关闭任务被过滤属性filtered @closed=task:4
- 步骤4：空日期任务被过滤属性filtered @emptyDate=task:3
- 步骤5：天数都是0不产生新日期
 - 属性proposed @none
 - 属性filtered @none
- 步骤6：已关闭阶段被过滤属性filtered @closed=stage:5
- 步骤7：调完后开始晚于结束属性filtered @dateOrder=task:5
- 步骤8：只有完成日期时后移完成日期
 - 属性proposed @task7:0000-00-00:2026-04-11
 - 属性filtered @none
- 步骤9：只有完成日期时前移完成日期
 - 属性proposed @task7:0000-00-00:2026-04-09
 - 属性filtered @none
- 步骤10：只有开始日期时后移开始日期
 - 属性proposed @task8:2026-04-03:0000-00-00
 - 属性filtered @none

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';
include dirname(__FILE__, 2) . '/lib/shiftplan.php';

zenData('user')->gen(5);
zenData('holiday')->gen(0);
initShiftPlanData();
su('admin');

$projectTest = new projectTaoTest();

r($projectTest->proposeShiftedPlanDatesTest(0, array(), array(2), 'backward', 1, 'backward', 1, 'natural')) && p('message') && e('您无权访问该项目！'); // 步骤1：项目不存在
r($projectTest->proposeShiftedPlanDatesTest(1, array(), array(2), 'backward', 1, 'backward', 1, 'natural')) && p('proposed') && e('task2:2026-03-04:2026-03-09'); // 步骤2：任务后移1天
r($projectTest->proposeShiftedPlanDatesTest(1, array(), array(4), 'backward', 1, 'backward', 1, 'natural')) && p('filtered') && e('closed=task:4'); // 步骤3：已关闭任务被过滤
r($projectTest->proposeShiftedPlanDatesTest(1, array(), array(3), 'backward', 1, 'backward', 1, 'natural')) && p('filtered') && e('emptyDate=task:3'); // 步骤4：空日期任务被过滤
r($projectTest->proposeShiftedPlanDatesTest(1, array(), array(5), 'backward', 0, 'backward', 0, 'natural')) && p('proposed,filtered') && e('none,none'); // 步骤5：天数都是0不产生新日期
r($projectTest->proposeShiftedPlanDatesTest(1, array(5), array(), 'backward', 1, 'backward', 1, 'natural')) && p('filtered') && e('closed=stage:5'); // 步骤6：已关闭阶段被过滤
r($projectTest->proposeShiftedPlanDatesTest(1, array(), array(5), 'backward', 20, 'forward', 20, 'natural')) && p('filtered') && e('dateOrder=task:5'); // 步骤7：调完后开始晚于结束
r($projectTest->proposeShiftedPlanDatesTest(1, array(), array(7), 'backward', 0, 'backward', 1, 'natural')) && p('proposed,filtered') && e('task7:0000-00-00:2026-04-11,none'); // 步骤8：只有完成日期时后移完成日期
r($projectTest->proposeShiftedPlanDatesTest(1, array(), array(7), 'backward', 0, 'forward', 1, 'natural')) && p('proposed,filtered') && e('task7:0000-00-00:2026-04-09,none'); // 步骤9：只有完成日期时前移完成日期
r($projectTest->proposeShiftedPlanDatesTest(1, array(), array(8), 'backward', 1, 'backward', 0, 'natural')) && p('proposed,filtered') && e('task8:2026-04-03:0000-00-00,none'); // 步骤10：只有开始日期时后移开始日期