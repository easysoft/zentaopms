#!/usr/bin/env php
<?php

/**

title=测试 taskModel::checkPrivList();
timeout=0
cid=0

- 全部任务有权限时返回 true @1
- 任一任务无权限时返回 false @0
- 包含不存在任务时返回 false @0
- 空列表返回 false @0
- 重复任务 ID 不改变结果 @1
- 已删除任务返回 false @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->gen(5);
zenData('userview')->gen(0);
zenData('usergroup')->gen(0);

$task = zenData('task');
$task->id->range('1-4');
$task->execution->range('101,101,102,101');
$task->deleted->range('0,0,0,1');
$task->gen(4);

global $tester;
$taskTest = new taskModelTest();

su('user1');
$tester->app->user->admin = false;
$tester->app->user->view  = (object)array('products' => '', 'projects' => '', 'sprints' => '101');

r($taskTest->checkPrivListTest(array(1, 2)))     && p() && e('1');
r($taskTest->checkPrivListTest(array(1, 3)))     && p() && e('0');
r($taskTest->checkPrivListTest(array(1, 999)))   && p() && e('0');
r($taskTest->checkPrivListTest(array()))         && p() && e('0');
r($taskTest->checkPrivListTest(array(1, 1, 2)))  && p() && e('1');
r($taskTest->checkPrivListTest(array(1, 4)))     && p() && e('0');
