#!/usr/bin/env php
<?php

/**

title=测试 fileModel::checkObjectPriv();
timeout=0
cid=0

- 可见产品附件允许 @1
- 不可见产品附件拒绝 @0
- 可见 bug 附件允许 @1
- 已删除 bug 附件拒绝 @0
- 仅项目可见的 bug 附件允许 @1
- 仅执行可见的 bug 附件允许 @1
- 已删除 bug 附件默认拒绝 @0
- 已删除 bug 附件只读访问允许 @1
- 产品计划按产品权限判断 @1
- case 别名按 testcase 产品权限判断 @1
- 私有 todo 创建者允许 @1
- 私有 todo 其他人拒绝 @0
- 未知对象类型拒绝 @0
- comment 类型不能递归进入对象授权 @0
- stepResult 按 testresult 的 case 判断授权 @1
- 全局用例库中的用例按 caselib 查看权限判断 @1
- 无 caselib 查看权限时拒绝全局用例库附件 @0
- approvalnode 按 approval 关联对象判断授权 @1
- approvalnode 关联对象不可见时拒绝 @0
- approvalnode 关联 approval 不存在时拒绝 @0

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

$bug = zenData('bug');
$bug->id->range('1-5');
$bug->product->range('1,1,0,0,1');
$bug->project->range('0,0,101,0,0');
$bug->execution->range('0,0,0,201,0');
$bug->deleted->range('0,1,0,0,1');
$bug->gen(5);

$approval = zenData('approval');
$approval->id->range('1-2');
$approval->objectType->range('bug{2}');
$approval->objectID->range('1,2');
$approval->gen(2);

$approvalnode = zenData('approvalnode');
$approvalnode->id->range('1-3');
$approvalnode->approval->range('1,2,999');
$approvalnode->gen(3);

$plan = zenData('productplan');
$plan->id->range('1');
$plan->product->range('1');
$plan->deleted->range('0');
$plan->gen(1);

$case = zenData('case');
$case->id->range('1,6');
$case->product->range('1,0');
$case->lib->range('0,7');
$case->status->range('normal');
$case->deleted->range('0');
$case->gen(2);

$suite = zenData('testsuite');
$suite->id->range('7');
$suite->product->range('0');
$suite->project->range('0');
$suite->type->range('library');
$suite->deleted->range('0');
$suite->gen(1);

$testrun = zenData('testrun');
$testrun->id->range('9');
$testrun->case->range('9999');
$testrun->gen(1);

$testresult = zenData('testresult');
$testresult->id->range('9');
$testresult->case->range('1');
$testresult->run->range('0');
$testresult->gen(1);

$usergroup = zenData('usergroup');
$usergroup->account->range('user1');
$usergroup->group->range('1');
$usergroup->gen(1);

$grouppriv = zenData('grouppriv');
$grouppriv->group->range('1');
$grouppriv->module->range('caselib');
$grouppriv->method->range('viewCase');
$grouppriv->gen(1);

$todo = zenData('todo');
$todo->id->range('1-2');
$todo->account->range('user1,user2');
$todo->assignedTo->range('user1,user2');
$todo->private->range('1{2}');
$todo->deleted->range('0{2}');
$todo->gen(2);

global $tester;
$fileTest = new fileModelTest();

su('user1');
$tester->app->user->admin = false;
$tester->app->user->view  = (object)array('products' => '1', 'projects' => '101', 'sprints' => '201');

r($fileTest->checkObjectPrivTest('product', 1)) && p() && e('1');
r($fileTest->checkObjectPrivTest('product', 2)) && p() && e('0');
r($fileTest->checkObjectPrivTest('bug', 1))     && p() && e('1');
r($fileTest->checkObjectPrivTest('bug', 2))     && p() && e('0');
r($fileTest->checkObjectPrivTest('bug', 3))     && p() && e('1');
r($fileTest->checkObjectPrivTest('bug', 4))     && p() && e('1');
r($fileTest->checkObjectPrivTest('bug', 5))     && p() && e('0');
r($fileTest->checkObjectPrivTest('bug', 5, true)) && p() && e('1');
r($fileTest->checkObjectPrivTest('plan', 1))    && p() && e('1');
r($fileTest->checkObjectPrivTest('case', 1))    && p() && e('1');
r($fileTest->checkObjectPrivTest('todo', 1))    && p() && e('1');
r($fileTest->checkObjectPrivTest('todo', 2))    && p() && e('0');
r($fileTest->checkObjectPrivTest('unknown', 1)) && p() && e('0');
r($fileTest->checkObjectPrivTest('comment', 1)) && p() && e('0');
r($fileTest->checkObjectPrivTest('stepResult', 9)) && p() && e('1');
r($fileTest->checkObjectPrivTest('case', 6)) && p() && e('1');
r($fileTest->checkObjectPrivTest('approvalnode', 1)) && p() && e('1');
r($fileTest->checkObjectPrivTest('approvalnode', 2)) && p() && e('0');
r($fileTest->checkObjectPrivTest('approvalnode', 3)) && p() && e('0');

su('user2');
$tester->app->user->admin = false;
$tester->app->user->view  = (object)array('products' => '', 'projects' => '', 'sprints' => '');
r($fileTest->checkObjectPrivTest('case', 6)) && p() && e('0');
