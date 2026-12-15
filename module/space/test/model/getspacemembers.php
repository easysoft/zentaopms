#!/usr/bin/env php
<?php

/**

title=测试 spaceModel::getSpaceMembers();
timeout=0
cid=0

- 查询空间1下的成员数量 @3
- 查询空间2下的成员数量 @1
- 查询所有空间汇总成员数量 @4
- 查询不存在空间的成员为空 @0
- 查询空间1在全视图下的成员数量 @4
- 查询空间1中管理员角色 @manager

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$user = zenData('user');
$user->id->range('1-5');
$user->account->range('admin,test1,test2,test3,test4');
$user->deleted->range('0{5}');
$user->gen(5);

zenData('ops_spaceuser')->gen(0);
zenData('group')->gen(0);
zenData('usergroup')->gen(0);
zenData('ops_repo')->gen(0);
zenData('ops_repouser')->gen(0);

global $tester;
$vision      = $tester->config->vision;
$otherVision = $vision == 'rnd' ? 'or' : 'rnd';

$spaceUser = zenData('ops_spaceuser');
$spaceUser->id->range('1-2');
$spaceUser->space->range('201,202');
$spaceUser->account->range('admin,test3');
$spaceUser->role->range('manager,manager');
$spaceUser->gen(2);

$group = zenData('group');
$group->id->range('1-3');
$group->name->range('space1-group,space2-group,space1-hidden-group');
$group->project->range('0{3}');
$group->devopsSpace->range('201,202,201');
$group->vision->range("{$vision},{$vision},{$otherVision}");
$group->gen(3);

$userGroup = zenData('usergroup');
$userGroup->account->range('admin,test1,test3,test4');
$userGroup->group->range('1,1,2,3');
$userGroup->project->range('0{4}');
$userGroup->gen(4);

$repo = zenData('ops_repo');
$repo->id->range('201-202');
$repo->spaceID->range('201,202');
$repo->product->range('1,2');
$repo->name->range('repo-one,repo-two');
$repo->status->range('active{2}');
$repo->deleted->range('0{2}');
$repo->gen(2);

$repoUser = zenData('ops_repouser');
$repoUser->id->range('1-3');
$repoUser->repo->range('201,201,202');
$repoUser->account->range('admin,test2,test3');
$repoUser->gen(3);

su('admin');

$spaceTester = new spaceModelTest();

r($spaceTester->getSpaceMembersCountTest(201)) && p() && e('3'); // 查询空间1下的成员数量
r($spaceTester->getSpaceMembersCountTest(202)) && p() && e('1'); // 查询空间2下的成员数量
r($spaceTester->getSpaceMembersCountTest(0)) && p() && e('4'); // 查询所有空间汇总成员数量
r($spaceTester->getSpaceMembersCountTest(9999)) && p() && e('0'); // 查询不存在空间的成员为空
r($spaceTester->getSpaceMembersCountTest(201, true)) && p() && e('4'); // 查询空间1在全视图下的成员数量
r($spaceTester->getSpaceMembersFieldTest(201, 'admin', 'role')) && p() && e('manager'); // 查询空间1中管理员角色
