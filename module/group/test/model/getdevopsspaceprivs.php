#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

error_reporting(E_ERROR);

global $app, $config;

zenData('user')->gen(0);
$user = zenData('user');
$user->id->range('1-4');
$user->account->range('managerNoPriv,managerLimited,member,sysadmin');
$user->visions->range('gitfox');
$user->deleted->range('0');
$user->gen(4);

zenData('group')->gen(0);
$group = zenData('group');
$group->id->range('1');
$group->project->range('0');
$group->devopsSpace->range('1');
$group->vision->range('gitfox');
$group->gen(1);

zenData('usergroup')->gen(0);
$usergroup = zenData('usergroup');
$usergroup->id->range('1-2');
$usergroup->account->range('managerLimited,member');
$usergroup->group->range('1');
$usergroup->gen(2);

zenData('grouppriv')->gen(0);
$grouppriv = zenData('grouppriv');
$grouppriv->id->range('1-3');
$grouppriv->group->range('1');
$grouppriv->module->range('repo,repo,codescan');
$grouppriv->method->range('browse,review,issue');
$grouppriv->gen(3);

zenData('ops_space')->gen(0);
$space = zenData('ops_space');
$space->id->range('1');
$space->acl->range('private');
$space->auth->range('extend');
$space->gen(1);

zenData('ops_spaceuser')->gen(0);
$spaceuser = zenData('ops_spaceuser');
$spaceuser->id->range('1-3');
$spaceuser->space->range('1');
$spaceuser->account->range('managerNoPriv,managerLimited,member');
$spaceuser->role->range('manager,manager,member');
$spaceuser->gen(3);

$config->edition = 'gitfox';
$config->vision  = 'gitfox';

$tester->loadModel('group');
$testObj = new groupModelTest();

/**

title=测试 groupModel::getDevOpsSpacePrivs()
timeout=0
cid=0

- 步骤1：GitFox空间管理员未配置权限时返回空 @1
- 步骤2：GitFox空间管理员仅获得权限组中的权限 @1
- 步骤3：GitFox系统管理员仍获得全部权限 @1
- 步骤4：非GitFox空间管理员仍获得全部权限 @1
- 步骤5：GitFox普通成员按权限组配置获得权限 @1

*/

su('managerNoPriv');
$result = $testObj->getDevOpsSpacePrivsTest(1);
r($result === null) && p() && e('1'); // 步骤1：GitFox空间管理员未配置权限时返回空

su('managerLimited');
$result = $testObj->getDevOpsSpacePrivsTest(1);
r(isset($result['repo']['review']) && empty($result['repo']['edit'])) && p() && e('1'); // 步骤2：GitFox空间管理员仅获得权限组中的权限

su('managerNoPriv');
$app->user->admin = true;
$result = $testObj->getDevOpsSpacePrivsTest(1);
r(isset($result['repo']['review']) && isset($result['codescan']['resolveissue'])) && p() && e('1'); // 步骤3：GitFox系统管理员仍获得全部权限
$app->user->admin = false;

$config->edition = 'open';
su('managerNoPriv');
$result = $testObj->getDevOpsSpacePrivsTest(1);
r(isset($result['repo']['review']) && isset($result['codescan']['resolveissue'])) && p() && e('1'); // 步骤4：非GitFox空间管理员仍获得全部权限

$config->edition = 'gitfox';
su('member');
$result = $testObj->getDevOpsSpacePrivsTest(1);
r(isset($result['repo']['review']) && empty($result['repo']['edit'])) && p() && e('1'); // 步骤5：GitFox普通成员按权限组配置获得权限
