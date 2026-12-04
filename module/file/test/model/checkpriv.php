#!/usr/bin/env php
<?php

/**

title=测试 fileModel->checkPriv();
timeout=0
cid=0

- 查看超级管理员是否有下载附件1的权限 @1
- 查看超级管理员是否有下载附件2的权限 @1
- 查看超级管理员是否有下载附件3的权限 @1
- 查看超级管理员是否有下载附件4的权限 @1
- 查看超级管理员是否有下载附件6的权限 @0
- 查看没有权限用户是否有下载附件1的权限 @0
- 查看没有权限用户是否有下载附件2的权限 @0
- 查看没有权限用户是否有下载附件3的权限 @0
- 查看没有权限用户是否有下载附件4的权限 @0
- 查看没有权限用户是否有下载附件6的权限 @0
- 管理员可读取有效评论附件 @1
- 评论 extra 与 action 父对象不一致时拒绝 @0
- 评论 action 不存在时管理员也拒绝 @0
- 已删除 bug 的评论附件拒绝 @0
- 管理员可读取有效测试报告附件 @1
- 已删除测试报告的附件拒绝 @0
- 测试报告不存在时拒绝 @0
- 未知附件对象类型默认拒绝 @0
- 产品直属附件按产品访问权限判断 @1
- 私有待办附件仅创建者可读取 @1
- 未绑定对象的附件仅上传者可读取 @1
- 头像附件仅头像所属用户可读取 @1
- 其他用户不能读取头像附件 @0
- 未绑定用户 ID 的历史头像仅上传者可读取 @1
- 非产品成员不能读取评论和产品附件 @0
- 测试报告所属产品成员可以读取报告附件 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';

$file = zenData('file');
$file->objectType->range('task,story,release,doc,bug');
$file->objectID->range('1');
$file->gen(50);

$task = zenData('task');
$task->execution->range('1');
$task->gen(1);

$story = zenData('story');
$story->product->range('1');
$story->gen(1);

$release = zenData('release');
$release->product->range('1');
$release->project->range('0');
$release->gen(1);

zenData('project')->gen(0);
zenData('product')->gen(0);
zenData('bug')->gen(0);
zenData('doc')->gen(1);
zenData('user')->gen(5);
zenData('userview')->gen(0);
zenData('usergroup')->gen(0);

su('admin');

global $tester, $app;
$tester->loadModel('file');
$tester->file->app->user->admin = true;
$file1 = $tester->file->getByID(1);
$file2 = $tester->file->getByID(12);
$file3 = $tester->file->getByID(23);
$file4 = $tester->file->getByID(34);
$file5 = $tester->file->getByID(45);

r($tester->file->checkPriv($file1)) && p() && e(1); // 查看超级管理员是否有下载附件1的权限
r($tester->file->checkPriv($file2)) && p() && e(1); // 查看超级管理员是否有下载附件2的权限
r($tester->file->checkPriv($file3)) && p() && e(1); // 查看超级管理员是否有下载附件3的权限
r($tester->file->checkPriv($file4)) && p() && e(1); // 查看超级管理员是否有下载附件4的权限
r($tester->file->checkPriv($file5)) && p() && e(0); // 查看超级管理员是否有下载附件6的权限

su('user1');
r($tester->file->checkPriv($file1)) && p() && e(0); // 查看没有权限用户是否有下载附件1的权限
r($tester->file->checkPriv($file2)) && p() && e(0); // 查看没有权限用户是否有下载附件2的权限
r($tester->file->checkPriv($file3)) && p() && e(0); // 查看没有权限用户是否有下载附件3的权限
r($tester->file->checkPriv($file4)) && p() && e(0); // 查看没有权限用户是否有下载附件4的权限
r($tester->file->checkPriv($file5)) && p() && e(0); // 查看没有权限用户是否有下载附件6的权限

$product = zenData('product');
$product->id->range('101-102');
$product->acl->range('private{2}');
$product->deleted->range('0{2}');
$product->gen(2);

$bug = zenData('bug');
$bug->id->range('101-102');
$bug->product->range('101{2}');
$bug->deleted->range('0,1');
$bug->gen(2);

$action = zenData('action');
$action->id->range('101-104');
$action->objectType->range('bug{4}');
$action->objectID->range('101,101,999,102');
$action->action->range('commented,edited,commented,commented');
$action->gen(4);

$report = zenData('testreport');
$report->id->range('101-102');
$report->product->range('102{2}');
$report->project->range('0{2}');
$report->execution->range('0{2}');
$report->deleted->range('0,1');
$report->gen(2);

$plan = zenData('productplan');
$plan->id->range('101');
$plan->product->range('101');
$plan->deleted->range('0');
$plan->gen(1);

$case = zenData('case');
$case->id->range('101');
$case->product->range('101');
$case->deleted->range('0');
$case->gen(1);

$todo = zenData('todo');
$todo->id->range('101-102');
$todo->account->range('user1,user2');
$todo->assignedTo->range('user1,user2');
$todo->private->range('1{2}');
$todo->deleted->range('0{2}');
$todo->gen(2);

$user1ID = $tester->dao->select('id')->from(TABLE_USER)->where('account')->eq('user1')->fetch('id');
$user2ID = $tester->dao->select('id')->from(TABLE_USER)->where('account')->eq('user2')->fetch('id');

$fileData = array(
    101 => array('comment',    101,   'bug-101', 'admin'),
    102 => array('comment',    101,   'bug-102', 'admin'),
    103 => array('comment',    999,   'bug-101', 'admin'),
    104 => array('comment',    104,   'bug-102', 'admin'),
    105 => array('testreport', 101,   '',        'admin'),
    106 => array('testreport', 102,   '',        'admin'),
    107 => array('testreport', 999,   '',        'admin'),
    108 => array('unknown',    101,   '',        'admin'),
    109 => array('product',    101,   '',        'admin'),
    110 => array('todo',       101,   '',        'admin'),
    111 => array('editor',     0,     'editor',  'user1'),
    112 => array('avatar',     $user1ID, '',     'user1'),
    113 => array('avatar',     0,     '',        'user1'),
    114 => array('avatar',     $user2ID, '',     'user2')
);
foreach($fileData as $fileID => $data)
{
    $tester->dao->insert(TABLE_FILE)->data((object)array(
        'id'         => $fileID,
        'pathname'   => '',
        'title'      => "授权测试附件{$fileID}",
        'extension'  => 'txt',
        'size'       => 1,
        'objectType' => $data[0],
        'objectID'   => $data[1],
        'gid'        => '',
        'addedBy'    => $data[3],
        'addedDate'  => helper::now(),
        'downloads'  => 0,
        'extra'      => $data[2],
        'deleted'    => 0
    ))->exec();
}

su('admin');
r($tester->file->checkPriv($tester->file->getByID(101))) && p() && e('1');
r($tester->file->checkPriv($tester->file->getByID(102))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(103))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(104))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(105))) && p() && e('1');
r($tester->file->checkPriv($tester->file->getByID(106))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(107))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(108))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(109))) && p() && e('1');
r($tester->file->checkPriv($tester->file->getByID(110))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(111))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(112))) && p() && e('0');

su('user1');
$tester->app->user->admin = false;
$tester->app->user->view  = (object)array('products' => '101', 'projects' => '', 'sprints' => '');
r($tester->file->checkPriv($tester->file->getByID(101))) && p() && e('1');
r($tester->file->checkPriv($tester->file->getByID(102))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(103))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(104))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(105))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(107))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(108))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(109))) && p() && e('1');
r($tester->file->checkPriv($tester->file->getByID(110))) && p() && e('1');
r($tester->file->checkPriv($tester->file->getByID(111))) && p() && e('1');
r($tester->file->checkPriv($tester->file->getByID(112))) && p() && e('1');
r($tester->file->checkPriv($tester->file->getByID(113))) && p() && e('1');
r($tester->file->checkPriv($tester->file->getByID(114))) && p() && e('0');

su('user2');
$tester->app->user->admin = false;
$tester->app->user->view  = (object)array('products' => '102', 'projects' => '', 'sprints' => '');
r($tester->file->checkPriv($tester->file->getByID(101))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(105))) && p() && e('1');
r($tester->file->checkPriv($tester->file->getByID(109))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(110))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(111))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(112))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(113))) && p() && e('0');
r($tester->file->checkPriv($tester->file->getByID(114))) && p() && e('1');
