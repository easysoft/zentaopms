#!/usr/bin/env php
<?php

/**

title=测试 storyModel->update();
timeout=0
cid=18593

- 编辑需求，判断返回的信息
 - 属性title @编辑后的名称1
 - 属性pri @1
 - 属性sourceNote @来源备注1
 - 属性estimate @1.00
- 编辑需求，判断返回的信息
 - 属性title @编辑后的名称2
 - 属性pri @2
 - 属性sourceNote @来源备注2
 - 属性estimate @2.00
- 编辑需求时标题为空则报错 @yes
- 测试编辑时在 spec 中提到的用户发送 mention 通知
 - 属性notifyCount @1
 - 属性mentionUser @user1
- 测试编辑时 spec 无 mention 不发送通知 @0
- 撤回后删除评审人的日志 @admin|user1 -> user1
- 撤回后创建新评审明细 @user1
- 撤回后未修改评审人不记录评审人变更 @0
- 撤回后未修改评审人仍创建完整评审明细 @admin|user1
- 撤回后清空评审人的日志 @admin|user1 -> empty
- 评审中编辑使用当前评审明细作为日志旧值 @admin|user1 -> user1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->gen(0);
$user = zenData('user');
$user->id->range('1-2');
$user->account->range('admin,user1');
$user->realname->range('管理员,用户1');
$user->gen(2);

su('admin');

zenData('story')->loadYaml('story')->gen(2);
zenData('storyspec')->gen(1);
zenData('product')->gen(1);

global $app;
$app->rawModule = 'story';

$params1 = array('title' => '编辑后的名称1', 'pri' => 1, 'sourceNote' => '来源备注1', 'estimate' => 1, 'oldDocs' => array(), 'docVersions' => array(), 'docs' => null, 'linkStories' => '', 'comment' => '');
$params2 = array('title' => '编辑后的名称2', 'pri' => 2, 'sourceNote' => '来源备注2', 'estimate' => 2, 'oldDocs' => array(), 'docVersions' => array(), 'docs' => null, 'linkStories' => '', 'comment' => '');

$story   = new storyModelTest();
$result1 = $story->updateTest(1, $params1);
$result2 = $story->updateTest(2, $params2);

r($result1) && p('title,pri,sourceNote,estimate') && e('编辑后的名称1,1,来源备注1,1.00'); // 编辑需求，判断返回的信息
r($result2) && p('title,pri,sourceNote,estimate') && e('编辑后的名称2,2,来源备注2,2.00'); // 编辑需求，判断返回的信息

$noTitleResult = $story->updateTest(1, array('title' => '', 'oldDocs' => array(), 'docVersions' => array(), 'docs' => null, 'linkStories' => '', 'comment' => ''));
r(is_array($noTitleResult) && !empty($noTitleResult['title']) ? 'yes' : 'no') && p() && e('yes'); // 编辑需求时标题为空则报错

zenData('notify')->gen(0);

$types = array();
$types['story']         = array('mentioned');
$types['requirement']   = array('mentioned');
$tester->config->message->setting = array('message' => array('setting' => $types));

$lang->SRCommon = '研发需求';
$lang->URCommon = '用户需求';
$lang->ERCommon = '业务需求';
$app::$loadedLangs = array();
$app->loadLang('action');
$app->loadLang('message');

$mentionSpan = '<span class="mention-label" data-type="mention" data-id="user1">@user1</span>';
$mentionParams = array('id' => 1, 'title' => '编辑mention需求', 'spec' => $mentionSpan, 'oldDocs' => array(), 'docVersions' => array(), 'docs' => null, 'linkStories' => '', 'comment' => '');
$story->updateTest(1, $mentionParams);
r($story->getLastMentionNotifyInfo()) && p('notifyCount,mentionUser') && e('1,user1'); // 测试编辑时在 spec 中提到的用户发送 mention 通知

$notifyCount = $story->getMentionNotifyCount();
$story->updateTest(2, array('id' => 1, 'title' => '无mention编辑', 'spec' => 'plain spec', 'oldDocs' => array(), 'docVersions' => array(), 'docs' => null, 'linkStories' => '', 'comment' => ''));
r($story->getMentionNotifyCount() - $notifyCount) && p() && e('0'); // 测试编辑时 spec 无 mention 不发送通知

$prepareRecall = function() use ($tester, $story)
{
    $tester->dao->delete()->from(TABLE_STORYREVIEW)->where('story')->eq(1)->exec();
    $tester->dao->update(TABLE_STORY)->set('status')->eq('reviewing')->set('changedBy')->eq('')->set('twins')->eq('')->set('reviewedBy')->eq('admin')->set('version')->eq(1)->set('prevReviewers')->eq('admin,user1')->where('id')->eq(1)->exec();
    foreach(array('admin', 'user1') as $reviewer) $tester->dao->insert(TABLE_STORYREVIEW)->data((object)array('story' => 1, 'version' => 1, 'reviewer' => $reviewer, 'result' => $reviewer == 'admin' ? 'pass' : ''))->exec();
    $story->objectModel->recallReview(1);
};
$getLastActionID = function() use ($tester)
{
    return (int)$tester->dao->select('id')->from(TABLE_ACTION)->where('objectType')->eq('story')->andWhere('objectID')->eq(1)->orderBy('id_desc')->limit(1)->fetch('id');
};
$getReviewerHistory = function($afterID) use ($tester)
{
    return $tester->dao->select('h.old,h.new')->from(TABLE_HISTORY)->alias('h')->leftJoin(TABLE_ACTION)->alias('a')->on('h.action = a.id')->where('a.objectType')->eq('story')->andWhere('a.objectID')->eq(1)->andWhere('a.id')->gt($afterID)->andWhere('h.field')->eq('reviewers')->orderBy('h.id_desc')->fetch();
};
$reviewParams = array('title' => '评审日志测试', 'reviewedBy' => '', 'status' => 'reviewing', 'reviewer' => array('user1'), 'prevReviewers' => 'user1', 'oldDocs' => array(), 'docVersions' => array(), 'docs' => null, 'linkStories' => '', 'comment' => '');
$prepareRecall();
$lastActionID = $getLastActionID();
$story->updateTest(1, $reviewParams);
$history = $getReviewerHistory($lastActionID);
r($history ? str_replace(',', '|', $history->old) . ' -> ' . $history->new : 'missing') && p() && e('admin|user1 -> user1'); // 撤回后删除评审人的日志
r(implode(',', array_keys($story->objectModel->getReviewerPairs(1, 1)))) && p() && e('user1'); // 创建新评审明细

$prepareRecall();
$lastActionID = $getLastActionID();
$reviewParams['reviewer'] = array('admin', 'user1');
$reviewParams['prevReviewers'] = 'admin,user1';
$story->updateTest(1, $reviewParams);
r((int)(bool)$getReviewerHistory($lastActionID)) && p() && e('0'); // 未修改评审人不记录变更
r(implode('|', array_keys($story->objectModel->getReviewerPairs(1, 1)))) && p() && e('admin|user1'); // 未修改仍创建完整评审明细

$prepareRecall();
$lastActionID = $getLastActionID();
$reviewParams['reviewer'] = array();
$reviewParams['status'] = 'active';
$story->updateTest(1, $reviewParams);
$history = $getReviewerHistory($lastActionID);
r($history ? str_replace(',', '|', $history->old) . ' -> ' . ($history->new ?: 'empty') : 'missing') && p() && e('admin|user1 -> empty'); // 清空评审人的日志

$tester->dao->update(TABLE_STORY)->set('status')->eq('reviewing')->set('prevReviewers')->eq('other')->where('id')->eq(1)->exec();
foreach(array('admin', 'user1') as $reviewer) $tester->dao->insert(TABLE_STORYREVIEW)->data((object)array('story' => 1, 'version' => 1, 'reviewer' => $reviewer))->exec();
$lastActionID = $getLastActionID();
$reviewParams['reviewer'] = array('user1');
$reviewParams['status'] = 'reviewing';
$story->updateTest(1, $reviewParams);
$history = $getReviewerHistory($lastActionID);
r($history ? str_replace(',', '|', $history->old) . ' -> ' . $history->new : 'missing') && p() && e('admin|user1 -> user1'); // 评审中以当前明细为准
