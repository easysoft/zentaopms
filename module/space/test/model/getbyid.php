#!/usr/bin/env php
<?php

/**
title=测试 spaceModel::getByID();
timeout=0
cid=16025

- 查询ID=0的空间返回空结果 @0
- 查询第1个真实空间的名称匹配动态创建值 @1
- 查询第1个真实空间的唯一标识匹配动态创建值 @1
- 查询第2个真实空间的访问控制 @open
- 查询第1个真实空间中admin的角色 @manager
- 查询第1个真实空间中普通成员test1的角色 @member
- 查询不存在的空间返回空结果 @0
*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$user = zenData('user');
$user->id->range('1-5');
$user->account->range('admin,test1,test2,test3,test4');
$user->deleted->range('0{5}');
$user->gen(5);

zenData('ops_space')->gen(0);
zenData('ops_spaceuser')->gen(0);
zenData('group')->gen(0);
zenData('usergroup')->gen(0);
zenData('ops_repo')->gen(0);
zenData('ops_repouser')->gen(0);

$spaceData = zenData('ops_space');
$spaceData->id->range('301-302');
$spaceData->name->range('ut-getbyid-space-a,ut-getbyid-space-b');
$spaceData->code->range('utgetbyidspacea,utgetbyidspaceb');
$spaceData->acl->range('private,open');
$spaceData->auth->range('extend{2}');
$spaceData->createdBy->range('admin{2}');
$spaceData->createdDate->range('`2026-07-29 10:15:00`,`2026-07-29 10:16:00`');
$spaceData->deleted->range('0{2}');
$spaceData->gen(2);

$spaceUser = zenData('ops_spaceuser');
$spaceUser->id->range('1-3');
$spaceUser->space->range('301,301,302');
$spaceUser->account->range('admin,test1,test2');
$spaceUser->role->range('manager,member,manager');
$spaceUser->gen(3);

global $tester;
$vision = $tester->config->vision;

$group = zenData('group');
$group->id->range('1');
$group->name->range('getbyid-space-group');
$group->project->range('0');
$group->devopsSpace->range('301');
$group->vision->range($vision);
$group->gen(1);

$userGroup = zenData('usergroup');
$userGroup->account->range('admin,test1');
$userGroup->group->range('1,1');
$userGroup->project->range('0{2}');
$userGroup->gen(2);

su('admin');

$spaceTester = new spaceModelTest();

r($spaceTester->getByIDTest(0)) && p('apiMessage') && e('0'); // 查询ID=0的空间返回空结果
r($spaceTester->getByIDFieldEqualsTest(301, 'name', 'ut-getbyid-space-a')) && p() && e('1'); // 查询第1个真实空间的名称匹配动态创建值
r($spaceTester->getByIDFieldEqualsTest(301, 'code', 'utgetbyidspacea')) && p() && e('1'); // 查询第1个真实空间的唯一标识匹配动态创建值
r($spaceTester->getByIDFieldTest(302, 'acl')) && p() && e('open'); // 查询第2个真实空间的访问控制
r($spaceTester->getByIDMemberFieldTest(301, 'admin', 'role')) && p() && e('manager'); // 查询第1个真实空间中admin的角色
r($spaceTester->getByIDMemberFieldTest(301, 'test1', 'role')) && p() && e('member'); // 查询第1个真实空间中普通成员test1的角色
r($spaceTester->getByIDTest(999999)) && p('apiMessage') && e('0'); // 查询不存在的空间返回空结果
