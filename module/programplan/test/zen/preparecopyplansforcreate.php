#!/usr/bin/env php
<?php

/**

title=测试 programplanZen::prepareCopyPlansForCreate() 复制项目模板阶段时保留评审点。
cid=0

- 步骤1：IPD 项目模板阶段可以加载已启用的评审点。
- 步骤2：复制的阶段行可以携带评审点选项。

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
