#!/usr/bin/env php
<?php

/**

title=测试 executionModel::batchUnlinkMembers();
timeout=0
cid=0

- 步骤1：批量移除执行3中的user1、user2，返回true @1
- 步骤2：移除后执行3剩余成员数量 @3
- 步骤3：移除后admin仍在执行3的成员列表中 @admin
- 步骤4：跳过空账号批量移除user3，返回true @1
- 步骤5：移除后执行3剩余成员数量 @2
- 步骤6：批量移除执行4的全部成员，返回true @1
- 步骤7：移除后执行4的成员数量 @0
- 步骤8：传入空账号列表时返回true且不删除成员 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

/* 准备执行数据：1、2为项目，3、4为敏捷执行。 */
$execution = zenData('project');
$execution->id->range('1-4');
$execution->name->range('项目1,项目2,执行1,执行2');
$execution->type->range('project{2},sprint{2}');
$execution->status->range('doing');
$execution->parent->range('0,0,1,1');
$execution->grade->range('2{2},1{2}');
$execution->path->range('1,2,`1,3`,`1,4`')->prefix(',')->postfix(',');
$execution->gen(4);

/* 准备用户数据：admin、user1-user9。 */
zenData('user')->gen(10);

/* 准备团队成员数据：执行3有5名成员，执行4有2名成员。 */
$team = zenData('team');
$team->id->range('1-7');
$team->root->range('3,3,3,3,3,4,4');
$team->account->range('admin,user1,user2,user3,user4,admin,user1');
$team->role->range('研发');
$team->type->range('execution');
$team->limited->range('no');
$team->join->range('`2023-04-02`');
$team->gen(7);

su('admin');

$executionTest = new executionModelTest();

r($executionTest->batchUnlinkMembersTest(3, array('user1', 'user2')))  && p()                 && e('1');     // 步骤1：批量移除执行3中的user1、user2，返回true
r($executionTest->getTeamMembersTest(3, 1))                            && p()                 && e('3');     // 步骤2：移除后执行3剩余成员数量
r($executionTest->getTeamMembersTest(3, 0))                            && p('admin:realname') && e('admin'); // 步骤3：移除后admin仍在执行3的成员列表中
r($executionTest->batchUnlinkMembersTest(3, array('', 'user3', '')))   && p()                 && e('1');     // 步骤4：跳过空账号批量移除user3，返回true
r($executionTest->getTeamMembersTest(3, 1))                            && p()                 && e('2');     // 步骤5：移除后执行3剩余成员数量
r($executionTest->batchUnlinkMembersTest(4, array('admin', 'user1')))  && p()                 && e('1');     // 步骤6：批量移除执行4的全部成员，返回true
r($executionTest->getTeamMembersTest(4, 1))                            && p()                 && e('0');     // 步骤7：移除后执行4的成员数量
r($executionTest->batchUnlinkMembersTest(3, array()))                  && p()                 && e('1');     // 步骤8：传入空账号列表时返回true且不删除成员
