#!/usr/bin/env php
<?php

/**

title=测试 fileModel::checkAclObjectPriv();
timeout=0
cid=0

- ACL 开放对象允许 @1
- type=public 的公共空间允许访问 @1
- ACL 私有对象所有者允许 @1
- ACL 私有对象团队成员允许 @1
- ACL 私有对象白名单成员允许 @1
- ACL 私有对象非成员拒绝 @0
- 管理员可访问私有 ACL 对象 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->gen(5);

global $tester;
$fileTest = new fileModelTest();

su('user1');
$tester->app->user->admin = false;

r($fileTest->checkAclObjectPrivTest((object)array('acl' => 'open'))) && p() && e('1');
r($fileTest->checkAclObjectPrivTest((object)array('acl' => 'private', 'type' => 'public', 'owner' => 'admin', 'team' => '', 'whitelist' => ''))) && p() && e('1');
r($fileTest->checkAclObjectPrivTest((object)array('acl' => 'private', 'owner' => 'user1', 'team' => '', 'whitelist' => ''))) && p() && e('1');
r($fileTest->checkAclObjectPrivTest((object)array('acl' => 'private', 'owner' => 'admin', 'team' => 'admin,user1', 'whitelist' => ''))) && p() && e('1');
r($fileTest->checkAclObjectPrivTest((object)array('acl' => 'private', 'owner' => 'admin', 'team' => '', 'whitelist' => 'user1'))) && p() && e('1');
r($fileTest->checkAclObjectPrivTest((object)array('acl' => 'private', 'owner' => 'admin', 'team' => 'admin', 'whitelist' => ''))) && p() && e('0');

$tester->app->user->admin = true;
r($fileTest->checkAclObjectPrivTest((object)array('acl' => 'private', 'owner' => 'admin', 'team' => '', 'whitelist' => ''))) && p() && e('1');
