#!/usr/bin/env php
<?php

/**

title=测试 testreportModel::checkPriv();
timeout=0
cid=0

- 产品不可见且没有其他上下文时拒绝 @0
- 产品不可见但项目可见时允许 @1
- 产品不可见但执行可见时允许 @1
- 产品、项目和执行均不可见时拒绝 @0
- 产品可见时允许 @1
- 已删除测试报告拒绝 @0
- 允许访问已删除对象时按报告所属对象权限允许 @1
- 无报告所属对象权限时即使允许访问已删除对象也拒绝 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->gen(5);
zenData('userview')->gen(0);
zenData('usergroup')->gen(0);

$report = zenData('testreport');
$report->id->range('1-6');
$report->product->range('2,0,0,2,1,1');
$report->project->range('0,101,0,102,0,0');
$report->execution->range('0,0,201,202,0,0');
$report->deleted->range('0,0,0,0,0,1');
$report->gen(6);

global $tester;
$reportTest = new testreportModelTest();

su('user1');
$tester->app->user->admin = false;
$tester->app->user->view  = (object)array('products' => '1', 'projects' => '101', 'sprints' => '201');

r($reportTest->checkPrivTest(1)) && p() && e('0');
r($reportTest->checkPrivTest(2)) && p() && e('1');
r($reportTest->checkPrivTest(3)) && p() && e('1');
r($reportTest->checkPrivTest(4)) && p() && e('0');
r($reportTest->checkPrivTest(5)) && p() && e('1');
r($reportTest->checkPrivTest(6)) && p() && e('0');
r($reportTest->checkPrivTest(6, true)) && p() && e('1');
r($reportTest->checkPrivTest(1, true)) && p() && e('0');
