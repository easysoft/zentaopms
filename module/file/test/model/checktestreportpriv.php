#!/usr/bin/env php
<?php

/**

title=测试 fileModel::checkTestreportPriv();
timeout=0
cid=0

- 已删除测试报告拒绝 @0
- 测试报告执行可见时允许 @1
- 测试报告项目可见时允许 @1
- 测试报告不存在时拒绝 @0
- 测试报告所属产品不可见时拒绝 @0
- 测试报告所属产品可见时允许 @1
- 仅产品可见时允许附件访问 @1
- 仅项目可见时允许附件访问 @1
- 仅执行可见时允许附件访问 @1
- 产品、项目和执行均不可见时拒绝 @0
- 已删除测试报告在允许删除对象时按所属对象权限允许 @1
- 无测试报告所属对象权限时即使允许删除对象也拒绝 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->gen(5);
zenData('userview')->gen(0);
zenData('usergroup')->gen(0);

$product = zenData('product');
$product->id->range('1-2');
$product->acl->range('private{2}');
$product->deleted->range('0{2}');
$product->gen(2);

$report = zenData('testreport');
$report->id->range('1-8');
$report->product->range('2,2,1,1,1,2,2,2');
$report->project->range('0,0,0,1,2,1,2,2');
$report->execution->range('0,0,1,0,2,2,1,2');
$report->deleted->range('0,1,0,0,0,0,0,0');
$report->gen(8);

global $tester;
$fileTest = new fileModelTest();

su('user1');
$tester->app->user->admin = false;
$tester->app->user->view  = (object)array('products' => '1', 'projects' => '1', 'sprints' => '1');

r($fileTest->checkTestreportPrivTest(2))   && p() && e('0');
r($fileTest->checkTestreportPrivTest(3))   && p() && e('1');
r($fileTest->checkTestreportPrivTest(4))   && p() && e('1');
r($fileTest->checkTestreportPrivTest(999)) && p() && e('0');
r($fileTest->checkTestreportPrivTest(1))   && p() && e('0');
r($fileTest->checkTestreportPrivTest(5))   && p() && e('1');
r($fileTest->checkTestreportPrivTest(6))   && p() && e('1');
r($fileTest->checkTestreportPrivTest(7))   && p() && e('1');
r($fileTest->checkTestreportPrivTest(8))   && p() && e('0');

$tester->app->user->view = (object)array('products' => '2', 'projects' => '', 'sprints' => '');
r($fileTest->checkTestreportPrivTest(1))        && p() && e('1');
r($fileTest->checkTestreportPrivTest(2, true))  && p() && e('1');

$tester->app->user->view = (object)array('products' => '1', 'projects' => '', 'sprints' => '');
r($fileTest->checkTestreportPrivTest(2, true)) && p() && e('0');
