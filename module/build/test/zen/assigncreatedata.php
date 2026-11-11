#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

error_reporting(E_ERROR);

$zd_user = zenData('user');
$zd_user->id->range('1-1');
$zd_user->account->range('1-1');
$zd_user->last->range('(M)-(w)')->type('timestamp')->format('YYYY-MM-DD hh:mm:ss');
$zd_user->feedback->range('0');
$zd_user->scoreLevel->range('0');
$zd_user->resetExpired->range('0');
$zd_user->jira->range('0');
$zd_user->deleted->range('0');
$zd_user->gen(1);

su('admin');

$tester->loadModel('build');
helper::import($tester->app->getModulePath('', 'build') . 'control.php');
helper::import($tester->app->getModulePath('', 'build') . 'zen.php');

/**

title=测试 buildZen::assignCreateData();
timeout=0
cid=0

- 执行$result['result'] @1
- 执行$result['output'] @
- 执行$result['productID'] @1
- 执行$result['executionID'] @11
- 执行$result['product'] @1
- 执行$result['project'] @1
- 执行$result['result'] @1
- 执行$result['productID'] @2
- 执行$result['result'] @0
- 执行$result['output'] @
- 执行$result['result'] @1
- 执行$result['productID'] @1

*/

$user = zenData('user');
$user->id->range('1-2');
$user->account->range('admin,user1');
$user->realname->range('管理员,用户一');
$user->deleted->range('0');
$user->gen(2);

$product = zenData('product');
$product->id->range('1-2');
$product->name->range('Product1,Product2');
$product->type->range('normal');
$product->status->range('normal');
$product->acl->range('open');
$product->deleted->range('0');
$product->gen(2);

$project = zenData('project');
$project->id->range('1,2,11,12');
$project->name->range('Project1,Project2,Sprint1,Sprint2');
$project->type->range('project,project,sprint,sprint');
$project->project->range('0,0,1,1');
$project->model->range('scrum');
$project->status->range('doing');
$project->hasProduct->range('1');
$project->multiple->range('1');
$project->parent->range('0,0,1,1');
$project->path->range('`,1,`,`,2,`,`,1,11,`,`,1,12,`');
$project->grade->range('1,1,2,2');
$project->deleted->range('0');
$project->gen(4);

$projectProduct = zenData('projectproduct');
$projectProduct->project->range('1,11,12');
$projectProduct->product->range('1,1,2');
$projectProduct->gen(3);

zenData('build')->gen(1);

global $tester;
su('user1');
$tester->app->user->admin        = false;
$tester->app->user->view         = new stdclass();
$tester->app->user->view->projects = '1';
$tester->app->user->view->sprints  = '11,12';
$tester->app->user->view->products = '1,2';
$tester->app->tab                  = 'project';

$buildTest = new buildZenTest();

$result = $buildTest->assignCreateDataTest(1, 11, 1, '');
r($result['result']) && p() && e('1');
r($result['output']) && p() && e('');
r($result['productID']) && p() && e('1');
r($result['executionID']) && p() && e('11');
r($result['product']) && p() && e('1');
r($result['project']) && p() && e('1');

$result = $buildTest->assignCreateDataTest(2, 12, 1, '');
r($result['result']) && p() && e('1');
r($result['productID']) && p() && e('2');

$tester->app->user->view->projects = '2';
$result = $buildTest->assignCreateDataTest(1, 11, 1, '');
r($result['result']) && p() && e('0');
r($result['output']) && p() && e('');

$tester->app->user->view->projects = '1';
$result = $buildTest->assignCreateDataTest(0, 11, 1, '');
r($result['result']) && p() && e('1');
r($result['productID']) && p() && e('1');