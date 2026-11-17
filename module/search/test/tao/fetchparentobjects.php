#!/usr/bin/env php
<?php

/**

title=测试 searchTao::fetchParentObjects();
timeout=0
cid=0

- 步骤1：只返回需要补充字段的类型 @3
- 步骤2：项目返回 model 字段 @1
- 步骤3：执行返回 type 字段 @1
- 步骤4：需求返回 type 字段 @1
- 步骤5：任务、项目集、未知类型不查询父对象数据 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

$project = zenData('project');
$project->id->range('1-2');
$project->name->range('项目一,执行一');
$project->model->range('scrum');
$project->type->range('project,sprint');
$project->multiple->range('1');
$project->gen(2);

$story = zenData('story');
$story->id->range('1');
$story->title->range('需求标题');
$story->type->range('story');
$story->product->range('1');
$story->gen(1);

$task = zenData('task');
$task->id->range('1');
$task->name->range('任务一');
$task->project->range('1');
$task->execution->range('1');
$task->gen(1);

su('admin');

$searchTest = new searchTaoTest();

$resolvedFileParents = array(
    1 => (object)array('fileID' => 1, 'resolvedType' => 'project',   'resolvedID' => 1),
    2 => (object)array('fileID' => 2, 'resolvedType' => 'execution', 'resolvedID' => 2),
    3 => (object)array('fileID' => 3, 'resolvedType' => 'story',     'resolvedID' => 1),
    4 => (object)array('fileID' => 4, 'resolvedType' => 'task',      'resolvedID' => 1),
    5 => (object)array('fileID' => 5, 'resolvedType' => 'program',   'resolvedID' => 1),
    6 => (object)array('fileID' => 6, 'resolvedType' => 'unknown',   'resolvedID' => 1),
);

$objectList = $searchTest->fetchParentObjectsTest($resolvedFileParents);

$projectHasModel   = $objectList['project'][1]->model === 'scrum';
$executionHasType  = $objectList['execution'][2]->type === 'sprint';
$storyHasType      = $objectList['story'][1]->type === 'story';
$skippedTypes      = !isset($objectList['task']) && !isset($objectList['program']) && !isset($objectList['unknown']);

r(count($objectList)) && p() && e('3'); // 步骤1：只返回需要补充字段的类型
r($projectHasModel)   && p() && e('1'); // 步骤2：项目返回 model 字段
r($executionHasType)  && p() && e('1'); // 步骤3：执行返回 type 字段
r($storyHasType)      && p() && e('1'); // 步骤4：需求返回 type 字段
r($skippedTypes)      && p() && e('1'); // 步骤5：任务、文档、未知类型不查询父对象数据
