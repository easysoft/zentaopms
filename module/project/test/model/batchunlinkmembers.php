#!/usr/bin/env php
<?php

/**

title=测试 projectModel::batchUnlinkMembers();
timeout=0
cid=0

- 步骤1：批量移除项目1中的user1、user2，返回true @1
- 步骤2：移除后项目1剩余成员数量 @3
- 步骤3：移除后admin仍在项目1的成员列表中 @admin
- 步骤4：跳过空账号批量移除user3，返回true @1
- 步骤5：移除后项目1剩余成员数量 @2
- 步骤6：批量移除项目2的全部成员，返回true @1
- 步骤7：移除后项目2的成员数量 @0
- 步骤8：传入空账号列表时返回true且不删除成员 @1
- 步骤9：项目1每位被移除成员各产生一条维护历史 @3

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';

/* 准备项目数据：项目1、项目2、项目3。 */
$project = zenData('project');
$project->id->range('1-3');
$project->project->range('0');
$project->name->prefix('项目')->range('1-3');
$project->code->prefix('project')->range('1-3');
$project->model->range('scrum');
$project->type->range('project');
$project->status->range('doing');
$project->gen(3);

/* 准备用户数据：admin、user1-user9。 */
zenData('user')->gen(10);

/* 准备团队成员数据：项目1有5名成员，项目2有2名成员。 */
$team = zenData('team');
$team->id->range('1-7');
$team->root->range('1{5},2{2}');
$team->type->range('project');
$team->account->range('admin,user1,user2,user3,user4,admin,user1');
$team->limited->range('no');
$team->join->range('`2023-04-02`');
$team->days->range('7');
$team->hours->range('7');
$team->gen(7);

su('admin');

global $tester;
$tester->loadModel('project');

/* 批量移除项目1中的user1、user2。 */
$result1  = $tester->project->batchUnlinkMembers(1, array('user1', 'user2'));
$members1 = $tester->project->getTeamMemberPairs(1);

/* 跳过空账号，批量移除项目1中的user3。 */
$result2  = $tester->project->batchUnlinkMembers(1, array('', 'user3', ''));
$members2 = $tester->project->getTeamMemberPairs(1);

/* 批量移除项目2的全部成员。 */
$result3  = $tester->project->batchUnlinkMembers(2, array('admin', 'user1'));
$members3 = $tester->project->getTeamMemberPairs(2);

/* 传入空账号列表，不应删除任何成员。 */
$result4 = $tester->project->batchUnlinkMembers(3, array());

/* 统计项目1被移除成员产生的维护历史条数。 */
$historyCount = $tester->dao->select('COUNT(*) AS count')->from(TABLE_ACTION)
    ->where('objectType')->eq('project')
    ->andWhere('objectID')->eq(1)
    ->andWhere('action')->eq('managedteam')
    ->fetch('count');

r($result1) && p() && e('1');             // 步骤1：批量移除项目1中的user1、user2，返回true
r(count($members1)) && p() && e('3');     // 步骤2：移除后项目1剩余成员数量
r($members1) && p('admin') && e('admin'); // 步骤3：移除后admin仍在项目1的成员列表中
r($result2) && p() && e('1');             // 步骤4：跳过空账号批量移除user3，返回true
r(count($members2)) && p() && e('2');     // 步骤5：移除后项目1剩余成员数量
r($result3) && p() && e('1');             // 步骤6：批量移除项目2的全部成员，返回true
r(count($members3)) && p() && e('0');     // 步骤7：移除后项目2的成员数量
r($result4) && p() && e('1');             // 步骤8：传入空账号列表时返回true且不删除成员
r($historyCount) && p() && e('3');        // 步骤9：项目1每位被移除成员各产生一条维护历史
