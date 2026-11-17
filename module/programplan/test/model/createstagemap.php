#!/usr/bin/env php
<?php

/**

title=测试 programplanModel->create() 拆分后阶段映射;
timeout=0
cid=0

- 父阶段同步数据时，来源阶段映射到第一个子阶段 @1
- 子阶段自己的来源映射保持指向该子阶段 @1
- 未勾选同步时，来源阶段仍映射到父阶段 @1
- 首轮阶段映射只包含来源父阶段和来源子阶段 @11,22
- 新建子阶段与来源子阶段均挂在复制父阶段下 @1
- 拆分子阶段时任务同步到第一个叶子阶段 @1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
su('admin');

$project = zenData('project');
$project->id->range('1');
$project->type->range('project');
$project->model->range('waterfall');
$project->name->range('瀑布项目');
$project->parent->range('0');
$project->project->range('0');
$project->path->range('`,1,`');
$project->grade->range('1');
$project->status->range('wait');
$project->stageBy->range('project');
$project->hasProduct->range('0');
$project->begin->range('`2026-01-01`');
$project->end->range('`2026-12-31`');
$project->acl->range('open');
$project->deleted->range('0');
$project->vision->range('rnd');
$project->gen(1);

zenData('task')->gen(0);
zenData('action')->gen(0);
zenData('doclib')->gen(0);
zenData('doc')->gen(0);
zenData('module')->gen(0);
zenData('team')->gen(0);
zenData('projectspec')->gen(0);

global $tester;
$programplan = $tester->loadModel('programplan');

$date = date('Y-m-d');
$makePlan = function($name, $level, $syncData, $sourceID, $parent = 1) use ($date)
{
    $plan = new stdclass();
    $plan->id        = 0;
    $plan->type      = 'stage';
    $plan->name      = $name;
    $plan->parent    = $parent;
    $plan->PM        = '';
    $plan->percent   = '0';
    $plan->attribute = 'request';
    $plan->milestone = '0';
    $plan->begin     = $date;
    $plan->end       = $date;
    $plan->realBegan = null;
    $plan->realEnd   = null;
    $plan->acl       = 'open';
    $plan->level     = $level;
    $plan->syncData  = $syncData;
    $plan->sourceID  = $sourceID;
    return $plan;
};

$stageMap = array();
$result   = $programplan->create(array(
    $makePlan('复制父阶段', 0, 1, 11),
    $makePlan('第一个子阶段', 1, 0, 0),
    $makePlan('来源子阶段', 1, 0, 22),
), 1, 0, 0, 0, $stageMap);

$parent    = $tester->dao->select('id,parent')->from(TABLE_PROJECT)->where('name')->eq('复制父阶段')->fetch();
$child     = $tester->dao->select('id,parent')->from(TABLE_PROJECT)->where('name')->eq('第一个子阶段')->fetch();
$own       = $tester->dao->select('id,parent')->from(TABLE_PROJECT)->where('name')->eq('来源子阶段')->fetch();
$parentID  = (int)$parent->id;
$childID   = (int)$child->id;
$ownID     = (int)$own->id;

r($result && !empty($stageMap[11]) && (int)$stageMap[11] === $childID && (int)$stageMap[11] !== $parentID) && p() && e('1');
r($result && (int)$stageMap[22] === $ownID) && p() && e('1');
r(array_keys($stageMap)) && p('0,1') && e('11,22');
r((int)$child->parent === $parentID && (int)$own->parent === $parentID) && p() && e('1');

$stageMap = array();
$result   = $programplan->create(array(
    $makePlan('不同步父阶段', 0, 0, 31),
    $makePlan('不同步子阶段', 1, 0, 0),
), 1, 0, 0, 0, $stageMap);

$keepParentID = (int)$tester->dao->select('id')->from(TABLE_PROJECT)->where('name')->eq('不同步父阶段')->fetch('id');
r($result && (int)$stageMap[31] === $keepParentID) && p() && e('1');

$stageMap = array();
$programplan->create(array($makePlan('待细分开发阶段', 0, 0, 0)), 1, 0, 0, 0, $stageMap);
$developmentStage = $tester->dao->select('id')->from(TABLE_PROJECT)->where('name')->eq('待细分开发阶段')->fetch();

$task = zenData('task');
$task->id->range('1');
$task->execution->range((string)$developmentStage->id);
$task->name->range('开发任务');
$task->deleted->range('0');
$task->gen(1);

$stageMap = array();
$result   = $programplan->create(array(
    $makePlan('开发子阶段', 0, 1, 0, (int)$developmentStage->id),
    $makePlan('开发子子阶段', 1, 1, 0, (int)$developmentStage->id),
), 1, 0, (int)$developmentStage->id, 1, $stageMap);

$childStage    = $tester->dao->select('id,parent')->from(TABLE_PROJECT)->where('name')->eq('开发子阶段')->fetch();
$leafStage     = $tester->dao->select('id,parent')->from(TABLE_PROJECT)->where('name')->eq('开发子子阶段')->fetch();
$taskExecution = (int)$tester->dao->select('execution')->from(TABLE_TASK)->where('name')->eq('开发任务')->fetch('execution');
r($result && $taskExecution === (int)$leafStage->id && (int)$leafStage->parent === (int)$childStage->id) && p() && e('1');
