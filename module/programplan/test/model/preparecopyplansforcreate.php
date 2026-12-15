#!/usr/bin/env php
<?php

/**

title=测试 programplanModel->prepareCopyPlansForCreate();
cid=0

- 步骤1：空数组返回空数组 @0
- 步骤2：去掉原编号并重置状态
 - 属性0 @0
 - 属性1 @0
 - 属性2 @8
 - 属性3 @wait
 - 属性4 @0
 - 属性5 @8
- 步骤3：补齐访问控制并保留已有值
 - 属性enabled @on
 - 属性acl @open
 - 属性stageID @3
 - 属性enabled @off
 - 属性acl @private
 - 属性stageID @9
- 步骤4：评审点写入选项 @TR1
- 步骤5：零日期不平移且零偏移保持原日期 @|0000-00-00|2026-01-05|2026-01-10
- 步骤6：按天数平移起止日期 @2026-01-08,2026-01-13
- 步骤7：日程和日历同步平移，无法解析的日期保持原样 @not-a-date|2026-03-03|2026-03-03|2026-03-04|2026-03-03/2026-03-04|2026-03-03/2026-03-04|2
- 步骤8：复制阶段使用目标项目并行设置 @1,0,0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');

$programplan = new programplanModelTest();

r($programplan->prepareCopyPlansForCreateTest(array())) && p() && e('0'); // 步骤1：空数组返回空数组

$origin = new stdclass();
$origin->id = 8;
$origin->hasDeliverable = 'yes';
$origin->name = '概念';
$copy = $programplan->prepareCopyPlansForCreateTest(array($origin))[0];
r(array(isset($copy->id) ? 1 : 0, isset($copy->hasDeliverable) ? 1 : 0, $copy->sourceID, $copy->status, $copy->setMilestone ? 1 : 0, $origin->id)) && p('0,1,2,3,4,5') && e('0,0,8,wait,0,8'); // 步骤2：去掉原编号并重置状态

$emptyAcl = new stdclass();
$emptyAcl->id = 3;
$emptyAcl->enabled = '';
$emptyAcl->acl = '';
$keptAcl = new stdclass();
$keptAcl->id = 4;
$keptAcl->enabled = 'off';
$keptAcl->acl = 'private';
$keptAcl->stageID = 9;
$aclCopies = $programplan->prepareCopyPlansForCreateTest(array($emptyAcl, $keptAcl));
r($aclCopies) && p('0:enabled,acl,stageID;1:enabled,acl,stageID') && e('on,open,3,off,private,9'); // 步骤3：补齐访问控制并保留已有值

$pointPlan = new stdclass();
$pointPlan->id = 5;
$pointPlan->enabledPoints = array(10 => 'TR1');
r($programplan->prepareCopyPlansForCreateTest(array($pointPlan))[0]->pointItems[10]) && p() && e('TR1'); // 步骤4：评审点写入选项

$zeroDate = new stdclass();
$zeroDate->id = 6;
$zeroDate->begin = '';
$zeroDate->end = '0000-00-00';
$zeroCopy = $programplan->prepareCopyPlansForCreateTest(array($zeroDate), 5)[0];
$sameDate = new stdclass();
$sameDate->id = 7;
$sameDate->begin = '2026-01-05';
$sameDate->end = '2026-01-10';
$sameCopy = $programplan->prepareCopyPlansForCreateTest(array($sameDate), 0)[0];
r($zeroCopy->begin . '|' . $zeroCopy->end . '|' . $sameCopy->begin . '|' . $sameCopy->end) && p() && e('|0000-00-00|2026-01-05|2026-01-10'); // 步骤5：零日期不平移且零偏移保持原日期

$shiftPlan = new stdclass();
$shiftPlan->id = 8;
$shiftPlan->begin = '2026-01-05';
$shiftPlan->end = '2026-01-10';
r($programplan->prepareCopyPlansForCreateTest(array($shiftPlan), 3)[0]) && p('begin,end') && e('2026-01-08,2026-01-13'); // 步骤6：按天数平移起止日期

$schedulePlan = new stdclass();
$schedulePlan->id = 11;
$schedulePlan->begin = 'not-a-date';
$schedulePlan->end = '2026-03-01';
$schedulePlan->schedule = json_encode(array('begin' => '2026-03-01', 'end' => '2026-03-02', 'calendar' => array('2026-03-01' => '2026-03-01', '2026-03-02' => '2026-03-02')));
$scheduleCopy = $programplan->prepareCopyPlansForCreateTest(array($schedulePlan), 2)[0];
$schedule = json_decode($scheduleCopy->schedule, true);
r($scheduleCopy->begin . '|' . $scheduleCopy->end . '|' . $schedule['begin'] . '|' . $schedule['end'] . '|' . implode('/', array_keys($schedule['calendar'])) . '|' . implode('/', array_values($schedule['calendar'])) . '|' . $scheduleCopy->days) && p() && e('not-a-date|2026-03-03|2026-03-03|2026-03-04|2026-03-03/2026-03-04|2026-03-03/2026-03-04|2'); // 步骤7：日程和日历同步平移，无法解析的日期保持原样

$parallelPlan = new stdclass();
$parallelPlan->id = 12;
$parallelPlan->parallel = 1;
$parallelCopy = $programplan->prepareCopyPlansForCreateTest(array($parallelPlan), 0, 0)[0];
r(array($parallelPlan->parallel, $parallelCopy->parallel, isset($parallelCopy->id) ? 1 : 0)) && p('0,1,2') && e('1,0,0'); // 步骤8：复制阶段使用目标项目并行设置
