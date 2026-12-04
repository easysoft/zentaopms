#!/usr/bin/env php
<?php

/**

title=测试 taskModel::checkPriv();
timeout=0
cid=0

- 有执行权限的任务返回 true @1
- 无执行权限的任务返回 false @0
- 已删除任务默认返回 false @0
- 只读详情允许访问已删除任务 @1
- 不存在任务返回 false @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->gen(5);
zenData('userview')->gen(0);
zenData('usergroup')->gen(0);

$task = zenData('task');
$task->id->range('1-3');
$task->execution->range('101,102,101');
$task->deleted->range('0,0,1');
$task->gen(3);

global $tester;
$taskTest = new taskModelTest();

su('user1');
$tester->app->user->admin = false;
$tester->app->user->view  = (object)array('products' => '', 'projects' => '', 'sprints' => '101');

r($taskTest->checkPrivTest(1))   && p() && e('1');
r($taskTest->checkPrivTest(2))   && p() && e('0');
r($taskTest->checkPrivTest(3))   && p() && e('0');
r($taskTest->checkPrivTest(3, true)) && p() && e('1');
r($taskTest->checkPrivTest(999)) && p() && e('0');
