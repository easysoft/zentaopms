#!/usr/bin/env php
<?php

/**

title=测试 userModel->resetPassword();
timeout=0
cid=19652

- user2 用户不存在，返回 false。属性result @0
- user2 用户不存在，提示错误信息。第errors条的account属性 @用户不存在
- admin 用户存在，但密码为空，返回 false。属性result @0
- admin 用户存在，但密码为空，提示错误信息。第errors条的password1属性 @『密码』不能为空。
- admin 用户存在，但密码长度不够，返回 false。属性result @0
- admin 用户存在，但密码长度不够，提示错误信息。第errors条的password1属性 @密码须6位及以上。
- admin 用户存在，但两次密码不相同，返回 false。属性result @0
- admin 用户存在，但两次密码不相同，提示错误信息。第errors条的password1属性 @两次密码应该相同。
- 强明文配弱密码哈希，返回 false。属性result @0
- 强明文配弱密码哈希，提示错误信息。第errors条的password1属性 @密码校验失败，请刷新页面后重试。
- 校验失败时不能修改用户密码。 @1
- user1 用户存在，且密码符合要求，返回 true。属性result @1
- user1 用户存在，且密码符合要求，不提示错误信息。第errors条的0属性 @~~
- user1 用户存在，且密码符合要求，不提示错误信息。第errors条的password1属性 @~~
- user1 用户密码重置成功。 @1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->gen(2);

su('admin');

$userTest = new userModelTest();

/* 安全配置相关功能在 checkPassword 单元测试用例中有详细测试，此处重置为默认值以减少对当前用例的影响。*/
unset($config->safe->mode);
unset($config->safe->weak);

$password      = md5(123456);
$shortPassword = md5('12345');
$user1    = (object)array('account' => 'user2', 'password' => $password, 'password1' => $password, 'password2' => $password, 'passwordStrength' => 0, 'passwordLength' => 6, 'passwordPlain' => '123456');
$user2    = (object)array('account' => 'admin', 'password' => $password, 'password1' => '',        'password2' => $password, 'passwordStrength' => 0, 'passwordLength' => 6, 'passwordPlain' => '123456');
$user3    = (object)array('account' => 'admin', 'password' => $shortPassword, 'password1' => $shortPassword, 'password2' => $shortPassword, 'passwordStrength' => 0, 'passwordLength' => 5, 'passwordPlain' => '12345');
$user4    = (object)array('account' => 'admin', 'password' => $password, 'password1' => $password, 'password2' => '123456',  'passwordStrength' => 0, 'passwordLength' => 6, 'passwordPlain' => '123456');
$user5    = (object)array('account' => 'user1', 'password' => $password, 'password1' => $password, 'password2' => $password, 'passwordStrength' => 0, 'passwordLength' => 6, 'passwordPlain' => '123456');
$user6    = (object)array('account' => 'user1', 'password' => md5('ab3'), 'password1' => md5('ab3'), 'password2' => md5('ab3'), 'passwordStrength' => 3, 'passwordLength' => 32, 'passwordPlain' => 'Abcd1234!');

$result = $userTest->resetPasswordTest($user1);
r($result) && p('result')         && e(0);            // user2 用户不存在，返回 false。
r($result) && p('errors:account') && e('用户不存在'); // user2 用户不存在，提示错误信息。

$result = $userTest->resetPasswordTest($user2);
r($result) && p('result')           && e(0);                    // admin 用户存在，但密码为空，返回 false。
r($result) && p('errors:password1') && e('『密码』不能为空。'); // admin 用户存在，但密码为空，提示错误信息。

$result = $userTest->resetPasswordTest($user3);
r($result) && p('result')           && e(0);                   // admin 用户存在，但密码长度不够，返回 false。
r($result) && p('errors:password1') && e('密码须6位及以上。'); // admin 用户存在，但密码长度不够，提示错误信息。

$result = $userTest->resetPasswordTest($user4);
r($result) && p('result')           && e(0);                    // admin 用户存在，但两次密码不相同，返回 false。
r($result) && p('errors:password1') && e('两次密码应该相同。'); // admin 用户存在，但两次密码不相同，提示错误信息。

$oldPassword = $userTest->getByIdTest($user6->account)->password;
$result = $userTest->resetPasswordTest($user6);
r($result) && p('result')           && e(0);                     // 强明文配弱密码哈希，返回 false。
r($result) && p('errors:password1') && e('密码校验失败，请刷新页面后重试。'); // 强明文配弱密码哈希，提示错误信息。
$newPassword = $userTest->getByIdTest($user6->account)->password;
r($oldPassword == $newPassword) && p() && e(1); // 校验失败时不能修改用户密码。

$result = $userTest->resetPasswordTest($user5);
r($result) && p('result')           && e(1);    // user1 用户存在，且密码符合要求，返回 true。
r($result) && p('errors:0')         && e('~~'); // user1 用户存在，且密码符合要求，不提示错误信息。
r($result) && p('errors:password1') && e('~~'); // user1 用户存在，且密码符合要求，不提示错误信息。

$resetUser = $userTest->getByIdTest($user5->account);
r($resetUser->password == $password) && p() && e(1); // user1 用户密码重置成功。
