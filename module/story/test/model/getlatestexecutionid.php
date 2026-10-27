#!/usr/bin/env php
<?php

/**

title=测试 storyModel->getLatestExecutionID();
timeout=0
cid=18711

- 获取有关联执行的需求的最新执行。 @3
- 获取没有关联执行的需求的最新执行。 @0
- 最新关联执行被删除后，获取次新关联执行。 @2
- 次新关联移除后，获取剩余关联执行。 @1
- 剩余关联执行被删除后，返回0。 @0

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$project = zenData('project');
$project->id->range('1-5');
$project->type->range('sprint,stage,kanban,project,sprint');
$project->deleted->range('0{4},1');
$project->gen(5);

$projectStory = zenData('projectstory');
$projectStory->id->range('1-5');
$projectStory->project->range('1-5');
$projectStory->product->range('1');
$projectStory->story->range('1{5}');
$projectStory->gen(5);

su('admin');

$storyTest = new storyModelTest();

r($storyTest->getLatestExecutionIDTest(1)) && p() && e('3');
r($storyTest->getLatestExecutionIDTest(2)) && p() && e('0');

$storyTest->objectModel->dao->update(TABLE_EXECUTION)->set('deleted')->eq(1)->where('id')->eq(3)->exec();
r($storyTest->getLatestExecutionIDTest(1)) && p() && e('2');

$storyTest->objectModel->dao->delete()->from(TABLE_PROJECTSTORY)->where('id')->eq(2)->exec();
r($storyTest->getLatestExecutionIDTest(1)) && p() && e('1');

$storyTest->objectModel->dao->update(TABLE_EXECUTION)->set('deleted')->eq(1)->where('id')->eq(1)->exec();
r($storyTest->getLatestExecutionIDTest(1)) && p() && e('0');
