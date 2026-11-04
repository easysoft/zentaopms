#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

/**

title=taskModel->appendTeamData();
timeout=0
cid=0

- 团队来源为空时直接返回原团队 @user1,user2,user3
- 禁用的团队来源成员不在提交成员中时补回数据库中的成员 @user3,user2
- 禁用的团队来源成员已被移出团队时不补回 @user1,user2
- 提交成员不等于团队来源顺序时按团队来源的顺序补回成员 @user1,user2,user3
- 团队来源的第一个成员被禁用时补回数据库中该位置的成员 @user2,user3,user3
- 团队来源已有成员且位置相同时保持提交数据不变 @user1,user2,user3
- 团队来源数量大于提交成员数量时补回开头的禁用成员 @user3,~~,user3
- 团队来源成员被禁用且已被移出团队时只保留提交的成员 @user1,user3

*/

zenData('user')->gen(10);
zenData('taskteam')->loadYaml('taskteam')->gen(5);

$taskIdList = array(1, 2);

$task = new taskModelTest();
r($task->appendTeamDataTest($taskIdList[0], array(), array('user1', 'user2', 'user3')))                          && p('0,1,2') && e('user1,user2,user3'); // 团队来源为空时直接返回原团队
r($task->appendTeamDataTest($taskIdList[1], array('', 'user2'), array('user3', 'user2')))                        && p('0,1')   && e('user3,user2');       // 禁用的团队来源成员不在提交成员中时补回数据库中的成员
r($task->appendTeamDataTest($taskIdList[0], array('user1', 'user2'), array('user1', 'user2')))                   && p('0,1')   && e('user1,user2');       // 禁用的团队来源成员已被移出团队时不补回
r($task->appendTeamDataTest($taskIdList[0], array('user3', 'user1', 'user2'), array('user1', 'user2', 'user3'))) && p('0,1,2') && e('user1,user2,user3'); // 提交成员不等于团队来源顺序时按团队来源的顺序补回成员
r($task->appendTeamDataTest($taskIdList[0], array('', 'user2', 'user3'), array('user2', 'user3')))               && p('0,1,2') && e('user2,user3,user3'); // 团队来源的第一个成员被禁用时补回数据库中该位置的成员
r($task->appendTeamDataTest($taskIdList[1], array('user1', 'user2'), array('user1', 'user2', 'user3')))          && p('0,1,2') && e('user1,user2,user3'); // 团队来源已有成员且位置相同时保持提交数据不变
r($task->appendTeamDataTest($taskIdList[0], array('', '', 'user3'), array('user3')))                             && p('0,1,2') && e('user3,~~,user3');    // 团队来源数量大于提交成员数量时补回开头的禁用成员
r($task->appendTeamDataTest($taskIdList[1], array('', ''), array('user1', 'user3')))                             && p('0,1')   && e('user1,user3');       // 团队来源成员被禁用且已被移出团队时只保留提交的成员
