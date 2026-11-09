#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 todoModel->isClickable();
timeout=0
cid=19265

- 测试cyclei的值不为空并且action为finish的情况下 @2
- 测试cyclei的值不为空并且action为start的情况下 @2
- 测试cyclei的值为空并且action为finish的情况下 @2
- 测试cyclei的值为空并且action为start的情况下 @1
- 测试cyclei的值为空并且action为done的情况下 @1
- 管理员不能编辑他人的私人待办 @2
- 管理员不能开始他人的私人待办 @2
- 被指派人可以编辑非私人待办 @1
- 被指派人可以开始非私人待办 @1
- 非创建者且非被指派人不能操作非私人待办 @2
- 创建者可以删除私人待办 @1
- 被指派人不能删除非私人待办 @2

*/

function initData()
{
    zenData('todo')->loadYaml('isclickable')->gen(3);
}

initData();

$todo = new todoModelTest();

$action = array('finish', 'start', 'done');

$todoData1 = new stdclass();
$todoData1->account = 'admin';
$todoData1->assignedTo = 'admin';
$todoData1->cycle   = 'click';
$todoData1->status  = 'wait';
$todoData1->private = 0;

$todoData2 = new stdclass();
$todoData2->account = 'admin';
$todoData2->assignedTo = 'admin';
$todoData2->cycle   = '';
$todoData2->status  = 'done';
$todoData2->private = 0;

$todoData3 = new stdclass();
$todoData3->account = 'admin';
$todoData3->assignedTo = 'admin';
$todoData3->cycle   = '';
$todoData3->status  = 'wait';
$todoData3->private = 0;

$otherPrivate = new stdclass();
$otherPrivate->account = 'user1';
$otherPrivate->assignedTo = 'user1';
$otherPrivate->cycle = '';
$otherPrivate->status = 'wait';
$otherPrivate->private = 1;

$assignedPublic = new stdclass();
$assignedPublic->account = 'user1';
$assignedPublic->assignedTo = 'admin';
$assignedPublic->cycle = '';
$assignedPublic->status = 'wait';
$assignedPublic->private = 0;

$otherPublic = new stdclass();
$otherPublic->account = 'user1';
$otherPublic->assignedTo = 'user2';
$otherPublic->cycle = '';
$otherPublic->status = 'wait';
$otherPublic->private = 0;

$ownerPrivate = new stdclass();
$ownerPrivate->account = 'admin';
$ownerPrivate->assignedTo = 'admin';
$ownerPrivate->cycle = '';
$ownerPrivate->status = 'wait';
$ownerPrivate->private = 1;

r($todo->isClickableTest($todoData1, $action[0])) && p() && e('2'); // 测试cyclei的值不为空并且action为finish的情况下
r($todo->isClickableTest($todoData1, $action[1])) && p() && e('2'); // 测试cyclei的值不为空并且action为start的情况下
r($todo->isClickableTest($todoData2, $action[0])) && p() && e('2'); // 测试cyclei的值为空并且action为finish的情况下
r($todo->isClickableTest($todoData3, $action[1])) && p() && e('1'); // 测试cyclei的值为空并且action为start的情况下
r($todo->isClickableTest($todoData3, $action[2])) && p() && e('1'); // 测试cyclei的值为空并且action为done的情况下
r($todo->isClickableTest($otherPrivate, 'edit'))    && p() && e('2'); // 管理员不能编辑他人的私人待办
r($todo->isClickableTest($otherPrivate, 'start'))   && p() && e('2'); // 管理员不能开始他人的私人待办
r($todo->isClickableTest($assignedPublic, 'edit'))  && p() && e('1'); // 被指派人可以编辑非私人待办
r($todo->isClickableTest($assignedPublic, 'start')) && p() && e('1'); // 被指派人可以开始非私人待办
r($todo->isClickableTest($otherPublic, 'start'))    && p() && e('2'); // 非创建者且非被指派人不能操作非私人待办
r($todo->isClickableTest($ownerPrivate, 'delete'))  && p() && e('1'); // 创建者可以删除私人待办
r($todo->isClickableTest($assignedPublic, 'delete')) && p() && e('2'); // 被指派人不能删除非私人待办