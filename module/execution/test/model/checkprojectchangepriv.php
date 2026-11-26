#!/usr/bin/env php
<?php

/**

title=测试 executionModel::checkProjectChangePriv();
timeout=0
cid=0

- 执行所属项目未变化时允许 @1
- 目标项目不可见时拒绝 @0
- 原项目不可见但目标项目可见时允许 @1
- 原项目和新项目均可见时允许 @1
- 目标项目不存在时拒绝 @0
- 目标项目不存在时提示项目不存在 @项目 #999 不存在。
- 目标项目不可见时提示项目访问权限错误 @没有项目 #102 的访问权限。
- 请求未携带项目字段且原项目为 0 时允许 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->gen(5);

$project = zenData('project');
$project->id->range('101-102');
$project->name->range('项目A,项目B');
$project->type->range('project{2}');
$project->project->range('0{2}');
$project->status->range('doing{2}');
$project->deleted->range('0{2}');
$project->gen(2);

global $tester;
$executionTest = new executionModelTest();
$oldExecution  = (object)array('project' => 101);

su('user1');
$tester->app->user->admin = false;
$tester->app->user->view  = (object)array('products' => '', 'projects' => '101', 'sprints' => '');

r($executionTest->checkProjectChangePrivTest($oldExecution, (object)array('project' => 101))) && p() && e('1');
dao::$errors = array();
r($executionTest->checkProjectChangePrivTest($oldExecution, (object)array('project' => 102))) && p() && e('0');
r(zget(dao::$errors, 'project', '')) && p() && e('没有项目 #102 的访问权限。');

$tester->app->user->view->projects = '102';
r($executionTest->checkProjectChangePrivTest($oldExecution, (object)array('project' => 102))) && p() && e('1');

$tester->app->user->view->projects = '101,102';
r($executionTest->checkProjectChangePrivTest($oldExecution, (object)array('project' => 102))) && p() && e('1');
dao::$errors = array();
r($executionTest->checkProjectChangePrivTest($oldExecution, (object)array('project' => 999))) && p() && e('0');
r(zget(dao::$errors, 'project', '')) && p() && e('项目 #999 不存在。');

$zeroProject = (object)array('project' => 0);
r($executionTest->checkProjectChangePrivTest($zeroProject, (object)array())) && p() && e('1');
