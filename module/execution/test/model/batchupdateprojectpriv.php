#!/usr/bin/env php
<?php

/**

title=测试 executionModel::batchUpdate() 修改执行项目时的对象权限
timeout=0
cid=0

- 目标项目不可见时拒绝批量迁移 @没有项目 #102 的访问权限。
- 拒绝后执行项目不变 @101
- 原项目不可见但目标项目可见时允许批量迁移 @102
- 两个项目均可见时允许批量迁移 @102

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
$execution->end->range('20230212 000000:0,20240212 000000:0,20230212 000000:0,20230212 000000:0')->type('timestamp')->format('YY/MM/DD');
$execution->gen(4);
$tester->dao->update(TABLE_PROJECT)->set('end')->eq('2024-02-12')->where('id')->eq(102)->exec();

zenData('product')->gen(1);

$executionTester = new executionModelTest();

su('user1');
$tester->app->user->admin = false;
$tester->app->user->view->projects = '101';
$tester->app->user->view->sprints  = '104';

r($executionTester->batchUpdateObject(array('name' => array(104 => '执行A'), 'code' => array(104 => 'execA'), 'begin' => array(104 => '2023-01-03'), 'end' => array(104 => '2023-02-12'), 'project' => array(104 => 102)), 104)) && p('project') && e('没有项目 #102 的访问权限。');
r($tester->dbh->query("SELECT project FROM zt_project WHERE id = 104")->fetch()) && p('project') && e('101');

$tester->app->user->view->projects = '102';
dao::$errors = array();
$executionTester->batchUpdateObject(array('name' => array(104 => '执行A'), 'code' => array(104 => 'execA'), 'begin' => array(104 => '2023-01-03'), 'end' => array(104 => '2023-02-12'), 'days' => array(104 => 5), 'project' => array(104 => 102)), 104);
r($tester->dbh->query("SELECT project FROM zt_project WHERE id = 104")->fetch()) && p('project') && e('102');

$tester->dao->update(TABLE_PROJECT)->set('project')->eq(101)->where('id')->eq(104)->exec();
$tester->app->user->view->projects = '101,102';
dao::$errors = array();
$executionTester->batchUpdateObject(array('name' => array(104 => '执行A'), 'code' => array(104 => 'execA'), 'begin' => array(104 => '2023-01-03'), 'end' => array(104 => '2023-02-12'), 'days' => array(104 => 5), 'project' => array(104 => 102)), 104);
r($tester->dbh->query("SELECT project FROM zt_project WHERE id = 104")->fetch()) && p('project') && e('102');
