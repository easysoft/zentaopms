#!/usr/bin/env php
<?php

/**

title=测试 programplanZen::prepareCopyPlansForCreate() 复制项目模板阶段时保留评审点。
cid=0

- 步骤1：IPD 项目模板阶段可以加载已启用的评审点。
- 步骤2：复制的阶段行可以携带评审点选项。
- 步骤3：复制阶段行数量与来源阶段一致 @1
- 步骤4：复制阶段清除原编号并重置来源、状态和里程碑标记 @0,2,2,wait,0
- 步骤5：复制阶段保留启用状态和访问控制 @on,private
- 步骤6：准备复制不会修改原阶段对象 @2,on

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

$projectTable = zenData('project');
$projectTable->id->range('1-2');
$projectTable->project->range('0,1');
$projectTable->name->range('IPD模板,概念阶段');
$projectTable->type->range('project,stage');
$projectTable->model->range('ipd');
$projectTable->isTpl->range('1');
$projectTable->deleted->range('0');
$projectTable->enabled->range('on');
$projectTable->gen(2);

$objectTable = zenData('object');
$objectTable->id->range('1');
$objectTable->project->range('1');
$objectTable->execution->range('2');
$objectTable->type->range('decision');
$objectTable->category->range('10');
$objectTable->categoryTitle->range('TR1');
$objectTable->enabled->range('1');
$objectTable->deleted->range('0');
$objectTable->gen(1);

su('admin');

$programplanTest = new programplanZenTest();
$stages = $programplanTest->objectModel->getStage(1, 0, 'all', 'id_asc', true);
$copyPlans = $programplanTest->prepareCopyPlansForCreateTest($stages);

r(count($stages)) && p() && e('1');
r(isset($stages[2]->enabledPoints[10])) && p() && e('1');
r(isset($copyPlans[0]->pointItems[10])) && p() && e('1');
r(count($copyPlans)) && p() && e('1');
r(array(isset($copyPlans[0]->id) ? 1 : 0, $copyPlans[0]->sourceID, $copyPlans[0]->stageID, $copyPlans[0]->status, $copyPlans[0]->setMilestone ? 1 : 0)) && p('0,1,2,3,4') && e('0,2,2,wait,0');
r($copyPlans[0]->enabled . ',' . $copyPlans[0]->acl) && p() && e('on,private');
r($stages[2]) && p('id,enabled') && e('2,on');
