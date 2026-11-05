#!/usr/bin/env php
<?php

/**

title=测试 storyModel->processStoryChange();
timeout=0
cid=0

- 测试步骤1：确认研发需求父需求的变更，查看返回值、子需求的父版本和操作记录 @1,3,story|1
- 测试步骤2：确认用户需求父需求的变更，查看子需求的父版本和操作记录 @2,requirement|4
- 测试步骤3：确认业务需求父需求的变更，查看子需求的父版本、操作记录和操作数量 @5,epic|6,1
- 测试步骤4：需求ID为空时直接返回成功，不更新需求数据也不记录操作 @1,0,0
- 测试步骤5：父需求ID为空时直接返回成功，子需求的父版本不变且不记录操作 @1,1,0
- 测试步骤6：重复确认同一条需求的父需求变更，父版本保持最新并再次记录操作 @1,3,2

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('action')->gen(0);
zenData('user')->gen(5);
$user = zenData('user');
$user->id->range('1');
$user->account->range('admin');
$user->realname->range('管理员');
$user->gen(1);

/* 需求1、4、6分别为研发需求、用户需求、业务需求的父需求，需求2、3、5、7为它们的子需求。 */
$story = zenData('story');
$story->id->range('1-7');
$story->product->range('1');
$story->parent->range('0,1,1,0,4,0,6');
$story->type->range('story,story,story,requirement,requirement,epic,epic');
$story->version->range('3,1,1,2,1,5,1');
$story->parentVersion->range('0,1,1,0,0,0,0');
$story->title->range('父研发需求,子研发需求2,子研发需求3,父用户需求,子用户需求,父业务需求,子业务需求');
$story->gen(7);

su('admin');

$storyTest   = new storyModelTest();
$first       = $storyTest->processStoryChangeTest(2, 1);
$requirement = $storyTest->processStoryChangeTest(5, 4);
$epic        = $storyTest->processStoryChangeTest(7, 6);
$emptyStory  = $storyTest->processStoryChangeTest(0, 1);
$emptyParent = $storyTest->processStoryChangeTest(3, 0);
$repeat      = $storyTest->processStoryChangeTest(2, 1);

r($first)       && p('result,parentVersion,extra')       && e('1,3,story|1');     // 步骤1：确认研发需求父需求的变更，返回值、父版本和操作记录正确
r($requirement) && p('parentVersion,extra')              && e('2,requirement|4'); // 步骤2：确认用户需求父需求的变更，父版本和操作记录正确
r($epic)        && p('parentVersion,extra,actionCount')  && e('5,epic|6,1');      // 步骤3：确认业务需求父需求的变更，父版本、操作记录和操作数量正确
r($emptyStory)  && p('result,id,actionCount')            && e('1,0,0');           // 步骤4：需求ID为空时直接返回成功，不更新需求数据也不记录操作
r($emptyParent) && p('result,parentVersion,actionCount') && e('1,1,0');           // 步骤5：父需求ID为空时直接返回成功，父版本不变且不记录操作
r($repeat)      && p('result,parentVersion,actionCount') && e('1,3,2');           // 步骤6：重复确认时父版本保持最新并再次记录操作
