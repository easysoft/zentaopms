#!/usr/bin/env php
<?php

/**

title=测试 executionModel::update() 修改执行项目时的对象权限
timeout=0
cid=0

- 测试目标项目不可见时拒绝修改项目 @没有项目 #102 的访问权限。
- 测试拒绝后执行项目不变 @101
- 测试原项目不可见但目标项目可见时允许修改项目 @project,101,102
- 测试两个项目均可见时允许修改项目 @project,101,102
- 测试执行不存在时返回错误 @1
- 测试执行不存在时记录对象不存在错误 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->gen(5);
su('admin');

$execution = zenData('project');
$execution->id->range('101-104');
$execution->name->range('项目A,项目B,项目C,执行A');
$execution->type->range('project{3},sprint');
$execution->project->range('0{3},101');
$execution->parent->range('0{3},101');
$execution->multiple->range('1{4}');
$execution->status->range('doing{4}');
$execution->begin->range('20230102 000000:0')->type('timestamp')->format('YY/MM/DD');
$execution->end->range('20230212 000000:0')->type('timestamp')->format('YY/MM/DD');
$execution->gen(4);

$product = zenData('product');
$product->id->range('1');
$product->name->range('产品1');
$product->code->range('product1');
$product->type->range('normal');
$product->status->range('normal');
$product->gen(1);

$executionTester = new executionModelTest();

su('user1');
$tester->app->user->admin = false;
$tester->app->user->view->projects = '101';
$tester->app->user->view->sprints  = '104';

r($executionTester->updateObject(104, array('project' => 102, 'name' => '越权迁移'))) && p('project') && e('没有项目 #102 的访问权限。'); // 测试目标项目不可见时拒绝修改项目
r($tester->dbh->query("SELECT project FROM zt_project WHERE id = 104")->fetch()) && p('project') && e('101'); // 测试拒绝后执行项目不变

$tester->app->user->view->projects = '102';
r($executionTester->updateObject(104, array('project' => 102, 'name' => '合法迁移'))) && p('0:field,old,new') && e('project,101,102'); // 测试原项目不可见但目标项目可见时允许修改项目

$tester->dao->update(TABLE_PROJECT)->set('project')->eq(101)->where('id')->eq(104)->exec();
$tester->app->user->view->projects = '101,102';
r($executionTester->updateObject(104, array('project' => 102, 'name' => '合法迁移'))) && p('0:field,old,new') && e('project,101,102'); // 测试两个项目均可见时允许修改项目

dao::$errors = array();
$result = $executionTester->executionModel->update(999999, (object)array());
r($result === false)       && p() && e('1'); // 测试执行不存在时返回错误
r(isset(dao::$errors['id'])) && p() && e('1'); // 测试执行不存在时记录对象不存在错误
