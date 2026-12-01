#!/usr/bin/env php
<?php

/**

title=测试 bugModel::checkPriv();
timeout=0
cid=0

- 产品可见时允许 @1
- 产品不可见且没有其他上下文时拒绝 @0
- 产品不可见但项目可见时允许 @1
- 产品不可见且项目不可见时拒绝 @0
- 产品不可见但执行可见时允许 @1
- 产品可见但项目和执行均不可见时允许 @1
- 仅在项目可见时允许 @1
- 产品、项目和执行均为空时拒绝 @0
- 已删除 bug 默认拒绝 @0
- 已删除 bug 只读访问允许 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->gen(5);
zenData('userview')->gen(0);
zenData('usergroup')->gen(0);

global $tester;
$bugTest = new bugModelTest();

su('user1');
$tester->app->user->admin = false;
$tester->app->user->view  = (object)array('products' => '1', 'projects' => '101', 'sprints' => '201');

r($bugTest->checkPrivTest((object)array('id' => 1, 'product' => 1, 'project' => 0,   'execution' => 0)))   && p() && e('1');
r($bugTest->checkPrivTest((object)array('id' => 2, 'product' => 2, 'project' => 0,   'execution' => 0)))   && p() && e('0');
r($bugTest->checkPrivTest((object)array('id' => 3, 'product' => 2, 'project' => 101, 'execution' => 0)))   && p() && e('1');
r($bugTest->checkPrivTest((object)array('id' => 4, 'product' => 2, 'project' => 102, 'execution' => 0)))   && p() && e('0');
r($bugTest->checkPrivTest((object)array('id' => 5, 'product' => 2, 'project' => 102, 'execution' => 201))) && p() && e('1');
r($bugTest->checkPrivTest((object)array('id' => 6, 'product' => 1, 'project' => 102, 'execution' => 202))) && p() && e('1');
r($bugTest->checkPrivTest((object)array('id' => 7, 'product' => 0, 'project' => 101, 'execution' => 0)))   && p() && e('1');
r($bugTest->checkPrivTest((object)array('id' => 8, 'product' => 0, 'project' => 0,   'execution' => 0)))   && p() && e('0');
r($bugTest->checkPrivTest((object)array('id' => 9, 'product' => 1, 'project' => 0,   'execution' => 0, 'deleted' => 1))) && p() && e('0');
r($bugTest->checkPrivTest((object)array('id' => 9, 'product' => 1, 'project' => 0,   'execution' => 0, 'deleted' => 1), true)) && p() && e('1');
