#!/usr/bin/env php
<?php

/**

title=测试 spaceModel::getRepoUsersBySpace();
timeout=0
cid=0

- 查询所有空间的仓库用户数量 @4
- 查询空间1下的仓库用户数量 @3
- 查询无效空间的仓库用户为空 @0
- 查询所有非0空间的仓库用户数量 @4
- 查询空间2下的仓库用户账号 @test2
- 已删除仓库的用户不纳入查询结果 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$user = zenData('user');
$user->id->range('1-5');
$user->account->range('admin,test1,test2,test3,test4');
$user->deleted->range('0{5}');
$user->gen(5);

zenData('ops_repo')->gen(0);
zenData('ops_repouser')->gen(0);

$repo = zenData('ops_repo');
$repo->id->range('101-104');
$repo->spaceID->range('101,102,101,103');
$repo->name->range('repo-one,repo-two,repo-three,repo-deleted');
$repo->gitUID->range('gituid-getrepousers-101,gituid-getrepousers-102,gituid-getrepousers-103,gituid-getrepousers-104');
$repo->status->range('active{4}');
$repo->deleted->range('0,0,0,1');
$repo->gen(4);

$repoUser = zenData('ops_repouser');
$repoUser->id->range('1-5');
$repoUser->repo->range('101,101,102,103,104');
$repoUser->account->range('admin,test1,test2,admin,test4');
$repoUser->gen(5);

su('admin');

$spaceTester = new spaceModelTest();

r($spaceTester->getRepoUsersBySpaceCountTest()) && p() && e('4'); // 查询所有空间的仓库用户数量
r($spaceTester->getRepoUsersBySpaceCountTest(101)) && p() && e('3'); // 查询空间1下的仓库用户数量
r($spaceTester->getRepoUsersBySpaceCountTest(9999)) && p() && e('0'); // 查询无效空间的仓库用户为空
r($spaceTester->getRepoUsersBySpaceCountTest(0)) && p() && e('4'); // 查询所有非0空间的仓库用户数量
r($spaceTester->getRepoUsersBySpaceFieldTest(102, 0, 'account')) && p() && e('test2'); // 查询空间2下的仓库用户账号
r($spaceTester->getRepoUsersBySpaceCountTest(103)) && p() && e('0'); // 已删除仓库的用户不纳入查询结果
