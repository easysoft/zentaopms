#!/usr/bin/env php
<?php

/**

title=ssoModel->bindZTUser();
timeout=0
cid=18407

- 没有传入用户密码。 @密码不能为空
- 纯空白密码按空密码处理。 @密码不能为空
- 传入用户密码错误。 @该用户的登录密码错误，或该用户不存在！
- 传入用户账号错误。 @该用户的登录密码错误，或该用户不存在！
- 正确关联ranzhi账号。
 - 属性account @admin
 - 属性ranzhi @ranzhi1
- 首尾空白归一化后正确关联ranzhi账号。
 - 属性account @admin
 - 属性ranzhi @ranzhi2

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
su('admin');

$user = zenData('user');
$user->password->range('e10adc3949ba59abbe56e057f20f883e');
$user->gen(5);

global $tester;
$ssoModel = $tester->loadModel('sso');

$data = new stdclass();
$data->bindUser     = 'admin';
$data->bindPassword = '';

$ssoData = new stdclass();
$ssoData->account    = 'ranzhi1';
$_SESSION['ssoData'] = $ssoData;

$ssoModel->bindZTUser($data);
r(dao::getError()) && p('0') && e('密码不能为空'); //没有传入用户密码。

$data->bindPassword = '   ';
$ssoModel->bindZTUser($data);
r(dao::getError()) && p('0') && e('密码不能为空'); //纯空白密码按空密码处理。

$data->bindPassword = '1234567';
$ssoModel->bindZTUser($data);
r(dao::getError()) && p('0') && e('该用户的登录密码错误，或该用户不存在！'); //传入用户密码错误。

$data->bindPassword = '123456';
$data->bindUser     = 'user10';
$ssoModel->bindZTUser($data);
r(dao::getError()) && p('0') && e('该用户的登录密码错误，或该用户不存在！'); //传入用户账号错误。

$data->bindUser = 'admin';
$ssoModel->bindZTUser($data);
r((array)$ssoModel->fetchById(1, 'user')) && p('account,ranzhi') && e('admin,ranzhi1'); //正确关联ranzhi账号。

$data->bindPassword = ' 123456 ';
$ssoData->account    = 'ranzhi2';
$ssoModel->bindZTUser($data);
r((array)$ssoModel->fetchById(1, 'user')) && p('account,ranzhi') && e('admin,ranzhi2'); //首尾空白归一化后正确关联ranzhi账号。
