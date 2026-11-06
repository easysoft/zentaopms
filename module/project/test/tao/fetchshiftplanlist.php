#!/usr/bin/env php
<?php

/**

title=测试 projectTao::fetchShiftPlanList();
timeout=0
cid=0

- 步骤1：勾选子任务带出父任务和所属阶段 @2|1,2

- 步骤2：勾选子阶段带出父阶段 @2,4|

- 步骤3：勾选孙任务带出整条任务链 @2|1,2,6

- 步骤4：没有勾选 @|
- 步骤5：任务不属于该项目 @|
- 步骤6：勾选阶段和它下面的任务 @3|5

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';
include dirname(__FILE__, 2) . '/lib/shiftplan.php';

zenData('user')->gen(5);
initShiftPlanData();
su('admin');

$projectTest = new projectTaoTest();

r($projectTest->fetchShiftPlanListTest(1, array(), array(2))) && p() && e('2|1,2'); // 步骤1：勾选子任务带出父任务和所属阶段
r($projectTest->fetchShiftPlanListTest(1, array(4), array())) && p() && e('2,4|'); // 步骤2：勾选子阶段带出父阶段
r($projectTest->fetchShiftPlanListTest(1, array(), array(6))) && p() && e('2|1,2,6'); // 步骤3：勾选孙任务带出整条任务链
r($projectTest->fetchShiftPlanListTest(1, array(), array())) && p() && e('|'); // 步骤4：没有勾选
r($projectTest->fetchShiftPlanListTest(9, array(), array(2))) && p() && e('|'); // 步骤5：任务不属于该项目
r($projectTest->fetchShiftPlanListTest(1, array(3), array(5))) && p() && e('3|5'); // 步骤6：勾选阶段和它下面的任务