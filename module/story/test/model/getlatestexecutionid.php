#!/usr/bin/env php
<?php

/**

title=测试 storyModel->getLatestExecutionID();
timeout=0
cid=18711

- 获取有关联执行的需求的最新未关闭非模板执行。 @5
- 获取没有关联执行的需求的最新执行。 @0
- 获取指定项目下需求的最新执行。 @5
- 获取只包含模板执行的项目时返回0。 @0
- 非管理员只能获取有权限的执行。 @2
- 最新有权限的执行关闭后，获取次新执行。 @1
- 剩余关联执行移除后，返回0。 @0

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$project = zenData('project');
$project->id->range('1-7');
$project->project->range('10{3},0,10,20,30');
$project->type->range('sprint,stage,kanban,project,sprint,stage,sprint');
$project->status->range('wait,doing,closed,wait,wait,wait,wait');
$project->isTpl->range('0{6},1');
$project->deleted->range('0{5},1,0');
$project->gen(7);

$projectStory = zenData('projectstory');
$projectStory->id->range('1-7');
$projectStory->project->range('1-7');
$projectStory->product->range('1');
$projectStory->story->range('1{7}');
$projectStory->gen(7);

$storyTest = new storyModelTest();
$storyTest->objectModel->app->user->admin = true;

r($storyTest->getLatestExecutionIDTest(1))     && p() && e('5');
r($storyTest->getLatestExecutionIDTest(2))     && p() && e('0');
r($storyTest->getLatestExecutionIDTest(1, 10)) && p() && e('5');
r($storyTest->getLatestExecutionIDTest(1, 30)) && p() && e('0');

$storyTest->objectModel->app->user->admin = false;
$storyTest->objectModel->app->user->view->sprints = '1,2';
r($storyTest->getLatestExecutionIDTest(1)) && p() && e('2');

$storyTest->objectModel->dao->update(TABLE_EXECUTION)->set('status')->eq('closed')->where('id')->eq(2)->exec();
r($storyTest->getLatestExecutionIDTest(1)) && p() && e('1');

$storyTest->objectModel->dao->delete()->from(TABLE_PROJECTSTORY)->where('id')->eq(1)->exec();
r($storyTest->getLatestExecutionIDTest(1)) && p() && e('0');
