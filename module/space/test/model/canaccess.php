#!/usr/bin/env php
<?php

/**

title=测试 spaceModel::canAccess();
timeout=0
cid=0

- 空间管理员是本空间成员 @1
- 空间组成员是所属空间成员 @1
- 仓库成员是所属空间成员 @1
- 普通用户不是其他空间成员 @0
- 开放空间的非成员可以访问 @1
- 系统管理员可以访问存在的空间 @1
- 系统管理员检查其他非成员用户时不能借用管理员身份 @0
- 系统管理员检查当前用户时可以访问私有空间 @1
- 系统管理员不能访问不存在的空间 @0
- 空间 ID 为 0 时返回 false @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

global $tester;

zenData('user')->gen(5);
zenData('ops_space')->gen(4);
zenData('ops_spaceuser')->gen(0);
zenData('group')->gen(0);
zenData('usergroup')->gen(0);
zenData('ops_repo')->gen(0);
zenData('ops_repouser')->gen(0);

$tester->dao->update(TABLE_SPACE)->set('acl')->eq('open')->where('id')->eq(4)->exec();

$spaceUser = zenData('ops_spaceuser');
$spaceUser->id->range('1');
$spaceUser->space->range('1');
$spaceUser->account->range('user1');
$spaceUser->role->range('manager');
$spaceUser->gen(1);

$group = zenData('group');
$group->id->range('901');
$group->name->range('space-group');
$group->project->range('0');
$group->devopsSpace->range('2');
$group->vision->range($tester->config->vision);
$group->gen(1);

$userGroup = zenData('usergroup');
$userGroup->account->range('user2');
$userGroup->group->range('901');
$userGroup->project->range('0');
$userGroup->gen(1);

$repo = zenData('ops_repo');
$repo->id->range('901');
$repo->spaceID->range('3');
$repo->product->range('1');
$repo->name->range('space-repo');
$repo->status->range('active');
$repo->deleted->range('0');
$repo->gen(1);

$repoUser = zenData('ops_repouser');
$repoUser->id->range('901');
$repoUser->repo->range('901');
$repoUser->account->range('user3');
$repoUser->gen(1);

su('admin');
$spaceTester = new spaceModelTest();

$tester->app->user->admin = false;
r($spaceTester->canAccessTest(1, 'user1')) && p() && e('1'); // 空间管理员是本空间成员
r($spaceTester->canAccessTest(2, 'user2')) && p() && e('1'); // 空间组成员是所属空间成员
r($spaceTester->canAccessTest(3, 'user3')) && p() && e('1'); // 仓库成员是所属空间成员
r($spaceTester->canAccessTest(2, 'user1')) && p() && e('0'); // 普通用户不是其他私有空间成员
r($spaceTester->canAccessTest(4, 'user1')) && p() && e('1'); // 开放空间的非成员可以访问

$tester->app->user->admin = true;
r($spaceTester->canAccessTest(4, 'user1'))   && p() && e('1'); // 系统管理员可以访问存在的空间
r($spaceTester->canAccessTest(2, 'user1'))   && p() && e('0'); // 系统管理员检查其他非成员用户时不能借用管理员身份
r($spaceTester->canAccessTest(2, ''))        && p() && e('1'); // 系统管理员检查当前用户时可以访问私有空间
r($spaceTester->canAccessTest(999, 'user1')) && p() && e('0'); // 系统管理员不能访问不存在的空间
r($spaceTester->canAccessTest(0, 'user1'))   && p() && e('0'); // 空间 ID 为 0 时返回 false
