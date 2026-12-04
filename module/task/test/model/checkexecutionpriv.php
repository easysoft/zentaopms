#!/usr/bin/env php
<?php

/**

title=测试 taskModel::checkExecutionPriv();
timeout=0
cid=0

- 保持原执行且原执行有权限时允许 @1
- 目标执行与原任务同项目且有权限时允许 @1
- 目标执行属于其他项目时拒绝 @0
- 目标执行不存在时拒绝 @0
- 原任务执行无权限时拒绝 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->gen(5);
zenData('userview')->gen(0);
zenData('usergroup')->gen(0);

$project = zenData('project');
$project->id->range('101-103,201-204');
$project->project->range('0,0,0,101,101,102,101');
$project->type->range('project{3},sprint{4}');
$project->deleted->range('0{7}');
$project->gen(7);

$task = zenData('task');
$task->id->range('1-2');
$task->project->range('101,101');
$task->execution->range('201,204');
$task->deleted->range('0{2}');
$task->gen(2);

global $tester;
$taskTest = new taskModelTest();

su('user1');
$tester->app->user->admin = false;
$tester->app->user->view  = (object)array('products' => '', 'projects' => '101', 'sprints' => '201,202,203');

r($taskTest->checkExecutionPrivTest(1, 201)) && p() && e('1');
r($taskTest->checkExecutionPrivTest(1, 202)) && p() && e('1');
r($taskTest->checkExecutionPrivTest(1, 203)) && p() && e('0');
r($taskTest->checkExecutionPrivTest(1, 999)) && p() && e('0');
r($taskTest->checkExecutionPrivTest(2, 204)) && p() && e('0');
