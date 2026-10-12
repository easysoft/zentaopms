#!/usr/bin/env php
<?php

/**

title=taskModel->getNeedConfirmList();
timeout=0
cid=0

- 任务ID列表为空时返回空数组 @0
- 管理员查看全部任务，任务1、7、8、11需要确认需求变更 @4
- 需求版本落后的任务返回任务基本信息
 - 第1条的id属性 @1
 - 第1条的assignedTo属性 @admin
 - 第1条的status属性 @wait
- 需求版本落后的任务返回需求版本和确认标记
 - 第1条的storyVersion属性 @1
 - 第1条的latestStoryVersion属性 @2
 - 第1条的needConfirm属性 @1
- 需求版本已是最新的任务不需要确认需求变更 @0
- 关联需求已关闭的任务不需要确认需求变更 @0
- 已关闭和已取消的任务不需要确认需求变更 @0
- 没有关联需求的任务不需要确认需求变更 @0
- 已删除的任务不需要确认需求变更 @0
- 任务ID列表包含不存在的任务时只返回需要确认的任务 @1
- 任务ID都不存在时返回空数组 @0
- 当前登录用户不在团队中时按任务自身的需求版本判断需要确认 @1
- 非多人任务的team属性为false @1
- 多人任务返回团队的成员列表 @2
- 当前用户在团队中时使用团队记录的需求版本 @1
- 当前用户不在团队中时任务的storyVersion为任务自身的需求版本 @1
- user1查看全部任务，任务1、8、11需要确认需求变更 @3
- user1在团队中记录的需求版本已是最新的，不需要确认需求变更 @0

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$config->vision = 'rnd';

zenData('user')->gen(5);
zenData('task')->loadYaml('task')->gen(11);
zenData('story')->loadYaml('story')->gen(10);
zenData('taskteam')->loadYaml('taskteam')->gen(4);

su('admin');

$taskIdList = range(1, 11);

$task = new taskModelTest();
r($task->getNeedConfirmListTest(array()))              && p()                                                && e('0');            // 任务ID列表为空时返回空数组
r(count($task->getNeedConfirmListTest($taskIdList)))   && p()                                                && e('4');            // 管理员查看全部任务，任务1、7、8、11需要确认需求变更
r($task->getNeedConfirmListTest(array(1)))             && p('1:id,assignedTo,status')                        && e('1,admin,wait'); // 需求版本落后的任务返回任务基本信息
r($task->getNeedConfirmListTest(array(1)))             && p('1:storyVersion,latestStoryVersion,needConfirm') && e('1,2,1');        // 需求版本落后的任务返回需求版本和确认标记
r(count($task->getNeedConfirmListTest(array(2))))      && p()                                                && e('0');            // 需求版本已是最新的任务不需要确认需求变更
r(count($task->getNeedConfirmListTest(array(3))))      && p()                                                && e('0');            // 关联需求已关闭的任务不需要确认需求变更
r(count($task->getNeedConfirmListTest(array(4, 5))))   && p()                                                && e('0');            // 已关闭和已取消的任务不需要确认需求变更
r(count($task->getNeedConfirmListTest(array(6))))      && p()                                                && e('0');            // 没有关联需求的任务不需要确认需求变更
r(count($task->getNeedConfirmListTest(array(9))))      && p()                                                && e('0');            // 已删除的任务不需要确认需求变更
r(count($task->getNeedConfirmListTest(array(1, 999)))) && p()                                                && e('1');            // 任务ID列表包含不存在的任务时只返回需要确认的任务
r(count($task->getNeedConfirmListTest(array(999))))    && p()                                                && e('0');            // 任务ID都不存在时返回空数组
r(count($task->getNeedConfirmListTest(array(7))))      && p()                                                && e('1');            // 当前登录用户不在团队中时按任务自身的需求版本判断需要确认

$needConfirmList = $task->getNeedConfirmListTest($taskIdList);

r($needConfirmList[1]->team === false) && p() && e('1'); // 非多人任务的team属性为false
r(count($needConfirmList[8]->team))    && p() && e('2'); // 多人任务返回团队的成员列表
r($needConfirmList[8]->storyVersion)   && p() && e('1'); // 当前用户在团队中时使用团队记录的需求版本
r($needConfirmList[7]->storyVersion)   && p() && e('1'); // 当前用户不在团队中时任务的storyVersion为任务自身的需求版本

su('user1');
r(count($task->getNeedConfirmListTest($taskIdList))) && p() && e('3'); // user1查看全部任务，任务1、8、11需要确认需求变更
r(count($task->getNeedConfirmListTest(array(7))))    && p() && e('0'); // user1在团队中记录的需求版本已是最新的，不需要确认需求变更
