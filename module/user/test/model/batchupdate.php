#!/usr/bin/env php
<?php

/**

title=测试 userModel->batchUpdate();
timeout=0
cid=19580

- 传入空数组，返回 false。属性result @0
- 更新用户失败，返回 false。属性result @0
- 更新用户失败，提示错误信息。第errors条的gender属性 @『性别』长度应当不超过『1』，且大于『0』。
- 更新用户成功，返回 true。属性result @1
- API 模式不传允许列表时可成功更新。属性result @1
- 允许列表包含未提交用户时不影响已提交用户更新。属性result @1
- 提交未授权用户时批量更新失败，返回 false。属性result @0
- 提交未授权用户时提示用户不存在。第errors条的account[3]属性 @用户不存在
- 未授权校验失败时不写库。属性realname @用户2
- 篡改用户名后批量更新失败，返回 false。属性result @0
- 篡改用户名后提示记录已被修改。第errors条的account[2]属性 @该记录可能已经被改动。请刷新页面重新编辑！
- 篡改用户 ID 后批量更新失败，返回 false。属性result @0
- 篡改用户 ID 后提示用户不存在。第errors条的account[1]属性 @用户不存在
- 更新不存在的用户失败，返回 false。属性result @0
- 更新不存在的用户提示错误信息。第errors条的account[999]属性 @用户不存在
- 创建日志成功，最后一条记录的对象类型是 user，对象 id 是 2，动作是 edited。
 - 属性objectType @user
 - 属性objectID @2
 - 属性action @edited
- 创建历史记录成功，最后一条日志的历史记录是 2 条。 @2
- 创建历史记录成功，第 1 条历史记录的字段是 account，旧值是 user1，新值是 user11。
 - 第0条的field属性 @realname
 - 第0条的old属性 @用户1
 - 第0条的new属性 @user11
- 创建历史记录成功，第 2 条历史记录的字段是 visions，旧值是 rnd,lite,or，新值是 rnd。
 - 第1条的field属性 @visions
 - 第1条的old属性 @rnd,lite,or
 - 第1条的new属性 @rnd
- 当前登录用户的用户名是 admin，真实姓名是 admin，角色是 qa。
 - 属性account @admin
 - 属性realname @admin
 - 属性role @qa
- 更新当前登录用户成功，返回 true。属性result @1
- 当前登录用户的用户名是 admin，真实姓名是 newAdmin，角色是 newRole。
 - 属性account @admin
 - 属性realname @newAdmin
 - 属性role @newRole
- 事务提交成功，能查询到修改的用户。
 - 属性id @2
 - 属性realname @user11
 - 属性visions @rnd

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

global $tester;
$tester->dao->delete()->from(TABLE_HISTORY)->exec();
$tester->dao->delete()->from(TABLE_ACTION)->exec();
$tester->dao->delete()->from(TABLE_USER)->exec();
$tester->dao->exec('ALTER TABLE ' . TABLE_HISTORY . ' AUTO_INCREMENT = 1');
$tester->dao->exec('ALTER TABLE ' . TABLE_ACTION . ' AUTO_INCREMENT = 1');
$tester->dao->exec('ALTER TABLE ' . TABLE_USER . ' AUTO_INCREMENT = 1');

zenData('user')->gen(3);
zenData('action')->gen(0);
zenData('history')->gen(0);

su('admin');

global $app;

$userTest = new userModelTest();

$random = updateSessionRandom();
$verify = md5($app->user->password . $random);

$users1 = array
(
    2 => (object)array('account' => 'user1', 'realname' => 'user11', 'visions' => 'rnd', 'gender' => 'gender')
);

$users2 = array
(
    2 => (object)array('account' => 'user1', 'realname' => 'user11', 'visions' => 'rnd')
);

$users3 = array
(
    1 => (object)array('account' => 'admin', 'realname' => 'newAdmin', 'visions' => 'rnd', 'role' => 'newRole')
);

$users4 = array
(
    999 => (object)array('account' => 'user999', 'realname' => 'user999', 'visions' => 'rnd')
);

$users5 = array
(
    2 => (object)array('account' => 'user12', 'realname' => 'user11', 'visions' => 'rnd')
);

$users6 = array
(
    1 => (object)array('account' => 'user1', 'realname' => 'user11', 'visions' => 'rnd')
);

$users7 = array
(
    3 => (object)array('account' => 'user2', 'realname' => 'tampered', 'visions' => 'rnd')
);

/**
 * 测试传入空数组的情况。
 */
$result = $userTest->batchUpdateTest(array(), $verify);
r($result) && p('result') && e(0); // 传入空数组，返回 false。

/**
 * 测试更新用户失败情况。
 */
$result = $userTest->batchUpdateTest($users1, $verify);
r($result) && p('result')        && e(0);                                        // 更新用户失败，返回 false。
r($result) && p('errors:gender') && e('『性别』长度应当不超过『1』，且大于『0』。'); // 更新用户失败，提示错误信息。

/**
 * 测试更新用户成功的情况。
 */
$result = $userTest->batchUpdateTest($users2, $verify, array(2));
r($result) && p('result') && e(1); // 更新用户成功，返回 true。

/**
 * 测试 API 模式不传允许列表。
 */
$originalAPIVersion = $app->apiVersion;
$app->apiVersion    = 'v2';
$result = $userTest->batchUpdateTest($users2, '');
$app->apiVersion = $originalAPIVersion;
r($result) && p('result') && e(1); // API 模式不传允许列表时可成功更新。

/**
 * 测试允许列表中的未提交用户。
 */
$result = $userTest->batchUpdateTest($users2, $verify, array(2, 3));
r($result) && p('result') && e(1); // 允许列表包含未提交用户时不影响已提交用户更新。

/**
 * 测试同时篡改用户 ID 和用户名。
 */
$result = $userTest->batchUpdateTest($users7, $verify, array(2));
r($result) && p('result')             && e(0);           // 提交未授权用户时批量更新失败，返回 false。
r($result) && p('errors:account[3]') && e('用户不存在'); // 提交未授权用户时提示用户不存在。

$user = $userTest->getByIdTest('user2');
r($user) && p('realname') && e('用户2'); // 未授权校验失败时不写库。

/**
 * 测试篡改用户名。
 */
$result = $userTest->batchUpdateTest($users5, $verify, array(2));
r($result) && p('result')             && e(0);                                  // 篡改用户名后批量更新失败，返回 false。
r($result) && p('errors:account[2]') && e('该记录可能已经被改动。请刷新页面重新编辑！'); // 篡改用户名后提示记录已被修改。

/**
 * 测试篡改用户 ID。
 */
$result = $userTest->batchUpdateTest($users6, $verify, array(2));
r($result) && p('result')             && e(0);           // 篡改用户 ID 后批量更新失败，返回 false。
r($result) && p('errors:account[1]') && e('用户不存在'); // 篡改用户 ID 后提示用户不存在。

/**
 * 测试更新不存在的用户。
 */
$result = $userTest->batchUpdateTest($users4, $verify, array(999));
r($result) && p('result')              && e(0);           // 更新不存在的用户失败，返回 false。
r($result) && p('errors:account[999]') && e('用户不存在'); // 更新不存在的用户提示错误信息。

$action = $tester->dao->select('*')->from(TABLE_ACTION)->orderBy('id_desc')->limit(1)->fetch();
r($action) && p('objectType,objectID,action') && e('user,2,edited'); // 创建日志成功，最后一条记录的对象类型是 user，对象 id 是 2，动作是 edited。

$histories = $tester->dao->select('field,old,new')->from(TABLE_HISTORY)->where('action')->eq($action->id)->fetchAll();
r(count($histories)) && p()                       && e(2);                         // 创建历史记录成功，最后一条日志的历史记录是 2 条。
r($histories)        && p('0:field,old,new')      && e('realname,用户1,user11');   // 创建历史记录成功，第 1 条历史记录的字段是 account，旧值是 user1，新值是 user11。
r($histories)        && p('1:field|old|new', '|') && e('visions|rnd,lite,or|rnd'); // 创建历史记录成功，第 2 条历史记录的字段是 visions，旧值是 rnd,lite,or，新值是 rnd。

/**
 * 测试更新当前登录用户。
 */
r($app->user) && p('account,realname,role') && e('admin,admin,qa'); // 当前登录用户的用户名是 admin，真实姓名是 admin，角色是 qa。

$result = $userTest->batchUpdateTest($users3, $verify, array(1));
r($result)    && p('result')                && e(1);                        // 更新当前登录用户成功，返回 true。
r($app->user) && p('account,realname,role') && e('admin,newAdmin,newRole'); // 当前登录用户的用户名是 admin，真实姓名是 newAdmin，角色是 newRole。

/**
 * 检测事务提交功能。
 */
$user = $userTest->getByIdTest('user1');
r($user) && p('id,realname,visions') && e('2,user11,rnd'); // 事务提交成功，能查询到修改的用户。