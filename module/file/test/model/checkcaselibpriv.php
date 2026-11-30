#!/usr/bin/env php
<?php

/**

title=测试 fileModel::checkCaseLibPriv();
timeout=0
cid=0

- 有普通用例库查看权限时允许 @1
- 已删除用例库拒绝 @0
- 非用例库类型按关联产品权限判断 @1
- 非用例库关联产品不可见时拒绝 @0
- 用例库不存在时拒绝 @0
- 无普通用例库查看权限时拒绝 @0
- 非用例库类型仍按关联产品权限判断 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->gen(5);
zenData('userview')->gen(0);
zenData('usergroup')->gen(0);
zenData('grouppriv')->gen(0);

$product = zenData('product');
$product->id->range('1-2');
$product->acl->range('private{2}');
$product->deleted->range('0{2}');
$product->gen(2);

$suite = zenData('testsuite');
$suite->id->range('1-5');
$suite->product->range('0,0,1,2,0');
$suite->project->range('0{5}');
$suite->type->range('library,library,suite,suite,library');
$suite->deleted->range('0,0,0,0,1');
$suite->gen(5);

$usergroup = zenData('usergroup');
$usergroup->account->range('user1');
$usergroup->group->range('1');
$usergroup->gen(1);

$grouppriv = zenData('grouppriv');
$grouppriv->group->range('1');
$grouppriv->module->range('caselib');
$grouppriv->method->range('viewCase');
$grouppriv->gen(1);

global $tester;
$fileTest = new fileModelTest();

su('user1');
$tester->app->user->admin = false;
$tester->app->user->view  = (object)array('products' => '1', 'projects' => '', 'sprints' => '');

r($fileTest->checkCaseLibPrivTest(1))   && p() && e('1');
r($fileTest->checkCaseLibPrivTest(5))   && p() && e('0');
r($fileTest->checkCaseLibPrivTest(3))   && p() && e('1');
r($fileTest->checkCaseLibPrivTest(4))   && p() && e('0');
r($fileTest->checkCaseLibPrivTest(999)) && p() && e('0');

su('user2');
$tester->app->user->admin = false;
$tester->app->user->view  = (object)array('products' => '1', 'projects' => '', 'sprints' => '');
r($fileTest->checkCaseLibPrivTest(1)) && p() && e('0');
r($fileTest->checkCaseLibPrivTest(3)) && p() && e('1');
