#!/usr/bin/env php
<?php

/**

title=测试 fileModel::checkCommentPriv();
timeout=0
cid=0

- 评论 action 有效且 extra 一致时允许 @1
- 评论 extra 与 action 父对象不一致时拒绝 @0
- action 不是 commented 时拒绝 @0
- action 不存在时拒绝 @0
- action 父对象不存在时拒绝 @0
- action 父对象已删除时拒绝 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->gen(5);
zenData('userview')->gen(0);
zenData('usergroup')->gen(0);

$product = zenData('product');
$product->id->range('1');
$product->acl->range('private');
$product->deleted->range('0');
$product->gen(1);

$bug = zenData('bug');
$bug->id->range('1-2');
$bug->product->range('1{2}');
$bug->deleted->range('0,1');
$bug->gen(2);

$action = zenData('action');
$action->id->range('1-4');
$action->objectType->range('bug{4}');
$action->objectID->range('1,1,999,2');
$action->action->range('commented,edited,commented,commented');
$action->gen(4);

global $tester;
$fileTest = new fileModelTest();

su('user1');
$tester->app->user->admin = false;
$tester->app->user->view  = (object)array('products' => '1', 'projects' => '', 'sprints' => '');

r($fileTest->checkCommentPrivTest((object)array('objectID' => 1, 'extra' => 'bug-1')))  && p() && e('1');
r($fileTest->checkCommentPrivTest((object)array('objectID' => 1, 'extra' => 'bug-2')))  && p() && e('0');
r($fileTest->checkCommentPrivTest((object)array('objectID' => 2, 'extra' => 'bug-1')))  && p() && e('0');
r($fileTest->checkCommentPrivTest((object)array('objectID' => 999, 'extra' => 'bug-1'))) && p() && e('0');
r($fileTest->checkCommentPrivTest((object)array('objectID' => 3, 'extra' => 'bug-999'))) && p() && e('0');
r($fileTest->checkCommentPrivTest((object)array('objectID' => 4, 'extra' => 'bug-2')))  && p() && e('0');
