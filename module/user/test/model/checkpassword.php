#!/usr/bin/env php
<?php

/**

title=测试 userModel->checkPassword();
timeout=0
cid=19588

- 六套表单密码明文均原样保留。 @1
- 未转义的表单明文可以通过哈希一致性校验。属性result @1
- 密码首尾空白按统一规则归一化。属性result @1
- 密码为空，返回 false。属性result @0
- 密码为空，有错误提示。第errors条的password1属性 @『密码』不能为空。
- 密码为空，允许密码为空，返回 true。属性result @1
- 密码为空，允许密码为空，无错误提示。第errors条的password1属性 @~~
- 密码不为空，两次密码不同，未设置密码安全属性，返回 false。属性result @0
- 密码不为空，两次密码不同，未设置密码安全属性，有错误提示。第errors条的password1属性 @两次密码应该相同。
- 密码不为空，两次密码相同，未设置密码安全属性，返回 false。属性result @0
- 密码不为空，两次密码相同，未设置密码安全属性，有错误提示。第errors条的password1属性 @密码须6位及以上。
- 纯空白密码，返回 false。属性result @0
- 纯空白密码，有错误提示。第errors条的password1属性 @密码必须为六位及以上
- 密码不为空，两次密码相同，密码安全属性设为小于不检查的自定义数字，返回 false。属性result @0
- 密码不为空，两次密码相同，密码安全属性设为小于不检查的自定义数字，有错误提示。第errors条的password1属性 @密码须6位及以上。
- 密码不为空，两次密码相同，密码安全属性设为不检查，返回 false。属性result @0
- 密码不为空，两次密码相同，密码安全属性设为不检查，有错误提示。第errors条的password1属性 @密码须6位及以上。
- 密码不为空，两次密码相同，密码安全属性设为中，返回 false。属性result @0
- 密码不为空，两次密码相同，密码安全属性设为中，有错误提示。第errors条的password1属性 @密码必须6位及以上，且包含大小写字母、数字。
- 密码不为空，两次密码相同，密码安全属性设为强，返回 false。属性result @0
- 密码不为空，两次密码相同，密码安全属性设为强，有错误提示。第errors条的password1属性 @密码必须10位及以上，且包含大小写字母、数字、特殊符号。
- 密码不为空，两次密码相同，密码安全属性设为大于强的自定义数字，返回 false。属性result @0
- 密码不为空，两次密码相同，密码安全属性设为大于强的自定义数字，密码强度小于系统设定，有错误提示。第errors条的password1属性 @您的密码强度小于系统设定。
- 密码不为空，两次密码相同，未设置修改弱口令密码属性，返回 true。属性result @1
- 密码不为空，两次密码相同，未设置修改弱口令密码属性，无错误提示。第errors条的password1属性 @~~
- 明文与入库哈希不一致，返回 false。属性result @0
- 明文与入库哈希不一致，返回密码错误。第errors条的password1属性 @密码校验失败，请刷新页面后重试。
- 明文与空哈希不一致，返回 false。属性result @0
- 明文与空哈希不一致，返回密码错误。第errors条的password1属性 @密码校验失败，请刷新页面后重试。
- 密码不为空，两次密码相同，修改弱口令密码属性设为不强制，返回 true。属性result @1
- 密码不为空，两次密码相同，修改弱口令密码属性设为不强制，无错误提示。第errors条的password1属性 @~~
- 密码不为空，两次密码相同，密码为明文，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，返回 false。属性result @0
- 密码不为空，两次密码相同，密码为明文，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，有错误提示。第errors条的password1属性 @密码不能使用【123456,password,12345,12345678,qwerty,123456789,1234,1234567,abc123,111111,123123】这些常用弱口令。
- 密码不为空，两次密码相同，密码为明文，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，返回 true。属性result @1
- 密码不为空，两次密码相同，密码为明文，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，无错误提示。第errors条的password1属性 @~~
- 密码不为空，两次密码相同，密码为 md5 加密，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，返回 false。属性result @0
- 密码不为空，两次密码相同，密码为 md5 加密，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，有错误提示。第errors条的password1属性 @密码不能使用【123456,password,12345,12345678,qwerty,123456789,1234,1234567,abc123,111111,123123】这些常用弱口令。
- 密码不为空，两次密码相同，密码为 md5 加密，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，返回 true。属性result @1
- 密码不为空，两次密码相同，密码为 md5 加密，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，无错误提示。第errors条的password1属性 @~~
- 密码不为空，两次密码相同，密码为明文，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，返回 true。属性result @1
- 密码不为空，两次密码相同，密码为明文，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，无错误提示。第errors条的password1属性 @~~
- 密码不为空，两次密码相同，密码为明文，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，返回 false。属性result @0
- 密码不为空，两次密码相同，密码为明文，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，有错误提示。第errors条的password1属性 @密码不能使用【password,12345,12345678,qwerty,123456789,1234,1234567,abc123,111111,123123,1234567890】这些常用弱口令。
- 密码不为空，两次密码相同，密码为 md5 加密，修改弱口令密码属性设为必须修改，使用系统内置常用弱口令检查，返回 true。属性result @1
- 密码不为空，两次密码相同，密码为 md5 加密，修改弱口令密码属性设为必须修改，使用系统内置常用弱口令检查，无错误提示。第errors条的password1属性 @~~
- 密码不为空，两次密码相同，密码为 md5 加密，修改弱口令密码属性设为必须修改，使用系统内置常用弱口令检查，返回 false。属性result @0
- 密码不为空，两次密码相同，密码为 md5 加密，修改弱口令密码属性设为必须修改，使用系统内置常用弱口令检查，有错误提示。第errors条的password1属性 @密码不能使用【password,12345,12345678,qwerty,123456789,1234,1234567,abc123,111111,123123,1234567890】这些常用弱口令。

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->gen(1);
zenData('config')->gen(0);  // config 表置空，防止安全设置影响测试结果。

su('admin');

global $config;

include dirname(__FILE__, 5) . '/module/user/config/form.php';
$config->my = new stdclass();
include dirname(__FILE__, 5) . '/module/my/config/form.php';

/* passwordPlain 用于与浏览器计算的密码哈希比对，不能被 HTML 转义。*/
$rawPassword = "Abcd1&<>\"'!";
$passwordForms = array(
    $config->user->form->create,
    $config->user->form->edit,
    $config->user->form->reset,
    $config->user->form->resetPassword,
    $config->my->form->changePassword,
    $config->my->form->editProfile
);
$passwordsPreserved = true;
foreach($passwordForms as $passwordForm)
{
    $_POST = array('passwordPlain' => $rawPassword);
    $formData = form::data($passwordForm)->get();
    if($formData->passwordPlain !== $rawPassword) $passwordsPreserved = false;
}
$_POST = array();
r($passwordsPreserved) && p() && e(1);

$userTest = new userModelTest();

/* checkPassword() 校验后会清除明文属性，每个步骤都需要独立的测试数据，避免相互影响。*/
/* checkPassword() clears the plain password property, every step needs its own test data. */
$rawPassword     = "Abcd1&<>\"'!";
$specialUser = function() use ($rawPassword)
{
    return (object)array(
        'password'         => md5($rawPassword),
        'password1'        => md5($rawPassword),
        'password2'        => md5($rawPassword),
        'passwordStrength' => 0,
        'passwordLength'   => strlen($rawPassword),
        'passwordPlain'    => $rawPassword
    );
};

$config->safe = new stdclass();
$config->safe->mode = 0;
$result = $userTest->checkPasswordTest($specialUser());
r($result) && p('result') && e(1); // 未转义的表单明文可以通过哈希一致性校验。

$trimmedPassword = 'Abcd12345!';
$trimmedUser = (object)array(
    'password'         => md5($trimmedPassword),
    'password1'        => md5($trimmedPassword),
    'password2'        => md5($trimmedPassword),
    'passwordStrength' => 0,
    'passwordLength'   => strlen($trimmedPassword),
    'passwordPlain'    => '  ' . $trimmedPassword . '  '
);
$result = $userTest->checkPasswordTest($trimmedUser);
r($result) && p('result') && e(1); // 密码首尾空白按统一规则归一化。

$user1 = function() { return (object)array('password1' => ''); };
$user2 = function() { return (object)array('password' => md5('123456'), 'password1' => '123456', 'password2' => '12345',  'passwordStrength' => 0, 'passwordLength' => 6, 'passwordPlain' => '123456'); };
$user3 = function() { return (object)array('password' => md5('12345'),  'password1' => '12345',  'password2' => '12345',  'passwordStrength' => 0, 'passwordLength' => 5, 'passwordPlain' => '12345'); };
$user4 = function() { return (object)array('password' => md5('123456'), 'password1' => '123456', 'password2' => '123456', 'passwordStrength' => 0, 'passwordLength' => 6, 'passwordPlain' => '123456'); };
$user5 = function() { return (object)array('password' => md5('1234567890'), 'password1' => '1234567890', 'password2' => '1234567890', 'passwordStrength' => 0, 'passwordLength' => 10, 'passwordPlain' => '1234567890'); };
$user6 = function() { return (object)array('password' => md5('123456'), 'password1' => md5('123456'), 'password2' => md5('123456'), 'passwordStrength' => 0, 'passwordLength' => 6, 'passwordPlain' => '123456'); };
$user7 = function() { return (object)array('password' => md5('1234567890'), 'password1' => md5('1234567890'), 'password2' => md5('1234567890'), 'passwordStrength' => 0, 'passwordLength' => 10, 'passwordPlain' => '1234567890'); };
$user8 = function() { return (object)array('password' => md5('ab3'), 'password1' => md5('ab3'), 'password2' => md5('ab3'), 'passwordStrength' => 3, 'passwordLength' => 32, 'passwordPlain' => 'Abcd1234!'); };
$user9 = function() { return (object)array('password' => md5(''), 'password1' => '   ', 'password2' => '   ', 'passwordStrength' => 3, 'passwordLength' => 32, 'passwordPlain' => ''); };
$user10 = function() { return (object)array('password' => '', 'password1' => md5('Abcd1234!'), 'password2' => md5('Abcd1234!'), 'passwordStrength' => 3, 'passwordLength' => 32, 'passwordPlain' => 'Abcd1234!'); };

/* 密码为空。*/
$result = $userTest->checkPasswordTest($user1());
r($result) && p('result')           && e(0);                    // 密码为空，返回 false。
r($result) && p('errors:password1') && e('『密码』不能为空。'); // 密码为空，有错误提示。

/* 密码为空，允许密码为空。*/
$result = $userTest->checkPasswordTest($user1(), true);
r($result) && p('result')           && e(1);    // 密码为空，允许密码为空，返回 true。
r($result) && p('errors:password1') && e('~~'); // 密码为空，允许密码为空，无错误提示。

$config->safe = new stdclass();

/* 密码不为空，两次密码不同，未设置密码安全属性。*/
$result = $userTest->checkPasswordTest($user2());
r($result) && p('result')           && e(0);                    // 密码不为空，两次密码不同，未设置密码安全属性，返回 false。
r($result) && p('errors:password1') && e('两次密码应该相同。'); // 密码不为空，两次密码不同，未设置密码安全属性，有错误提示。

/* 密码不为空，两次密码相同，未设置密码安全属性。*/
$result = $userTest->checkPasswordTest($user3());
r($result) && p('result') && e(0);                             // 密码不为空，两次密码相同，未设置密码安全属性，返回 false。
r($result) && p('errors:password1') && e('密码须6位及以上。'); // 密码不为空，两次密码相同，未设置密码安全属性，有错误提示。

/* 纯空白密码不能绕过明文校验。*/
$result = $userTest->checkPasswordTest($user9());
r($result) && p('result')           && e(0);                     // 纯空白密码，返回 false。
r($result) && p('errors:password1') && e('密码必须为六位及以上'); // 纯空白密码，有错误提示。

/* 密码不为空，两次密码相同，密码安全属性设为小于不检查的自定义数字。*/
$config->safe->mode = -1;
$result = $userTest->checkPasswordTest($user3());
r($result) && p('result')           && e(0);                   // 密码不为空，两次密码相同，密码安全属性设为小于不检查的自定义数字，返回 false。
r($result) && p('errors:password1') && e('密码须6位及以上。'); // 密码不为空，两次密码相同，密码安全属性设为小于不检查的自定义数字，有错误提示。

/* 密码不为空，两次密码相同，密码安全属性设为不检查。*/
$config->safe->mode = 0;
$result = $userTest->checkPasswordTest($user3());
r($result) && p('result')           && e(0);                   // 密码不为空，两次密码相同，密码安全属性设为不检查，返回 false。
r($result) && p('errors:password1') && e('密码须6位及以上。'); // 密码不为空，两次密码相同，密码安全属性设为不检查，有错误提示。

/* 密码不为空，两次密码相同，密码安全属性设为中。*/
$config->safe->mode = 1;
$result = $userTest->checkPasswordTest($user3());
r($result) && p('result')           && e(0);                                             // 密码不为空，两次密码相同，密码安全属性设为中，返回 false。
r($result) && p('errors:password1') && e('密码必须6位及以上，且包含大小写字母、数字。'); // 密码不为空，两次密码相同，密码安全属性设为中，有错误提示。

/* 密码不为空，两次密码相同，密码安全属性设为强。*/
$config->safe->mode = 2;
$result = $userTest->checkPasswordTest($user3());
r($result) && p('result')           && e(0);                                                        // 密码不为空，两次密码相同，密码安全属性设为强，返回 false。
r($result) && p('errors:password1') && e('密码必须10位及以上，且包含大小写字母、数字、特殊符号。'); // 密码不为空，两次密码相同，密码安全属性设为强，有错误提示。

/* 密码不为空，两次密码相同，密码安全属性设为大于强的自定义数字。*/
$config->safe->mode = 3;
$result = $userTest->checkPasswordTest($user3());
r($result) && p('result')           && e(0);                            // 密码不为空，两次密码相同，密码安全属性设为大于强的自定义数字，返回 false。
r($result) && p('errors:password1') && e('您的密码强度小于系统设定。'); // 密码不为空，两次密码相同，密码安全属性设为大于强的自定义数字，密码强度小于系统设定，有错误提示。

/* 密码不为空，两次密码相同，未设置修改弱口令密码属性。*/
$config->safe->mode = 0;
unset($config->safe->changeWeak);
$result = $userTest->checkPasswordTest($user4());
r($result) && p('result')           && e(1);    // 密码不为空，两次密码相同，未设置修改弱口令密码属性，返回 true。
r($result) && p('errors:password1') && e('~~'); // 密码不为空，两次密码相同，未设置修改弱口令密码属性，无错误提示。

/* 强明文不能为弱密码哈希通过强度校验。*/
$result = $userTest->checkPasswordTest($user8());
r($result) && p('result')           && e(0);                     // 明文与入库哈希不一致，返回 false。
r($result) && p('errors:password1') && e('密码校验失败，请刷新页面后重试。'); // 明文与入库哈希不一致，返回密码错误。

/* 强明文不能为空哈希通过一致性校验。*/
$result = $userTest->checkPasswordTest($user10());
r($result) && p('result')           && e(0);                     // 明文与空哈希不一致，返回 false。
r($result) && p('errors:password1') && e('密码校验失败，请刷新页面后重试。'); // 明文与空哈希不一致，返回密码错误。

/* 密码不为空，两次密码相同，修改弱口令密码属性设置为不强制。*/
$config->safe->mode       = 0;
$config->safe->changeWeak = 0;
$result = $userTest->checkPasswordTest($user4());
r($result) && p('result')           && e(1);    // 密码不为空，两次密码相同，修改弱口令密码属性设为不强制，返回 true。
r($result) && p('errors:password1') && e('~~'); // 密码不为空，两次密码相同，修改弱口令密码属性设为不强制，无错误提示。

/* 密码不为空，两次密码相同，密码为明文，修改弱口令密码属性设为必须修改，使用系统内置常用弱口令检查。*/
$config->safe->mode       = 0;
$config->safe->changeWeak = 1;
$result = $userTest->checkPasswordTest($user4());
r($result) && p('result')                && e(0);                                                                                                                   // 密码不为空，两次密码相同，密码为明文，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，返回 false。
r($result) && p('errors:password1', '|') && e('密码不能使用【123456,password,12345,12345678,qwerty,123456789,1234,1234567,abc123,111111,123123】这些常用弱口令。'); // 密码不为空，两次密码相同，密码为明文，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，有错误提示。
$result = $userTest->checkPasswordTest($user5());
r($result) && p('result')                && e(1);    // 密码不为空，两次密码相同，密码为明文，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，返回 true。
r($result) && p('errors:password1', '|') && e('~~'); // 密码不为空，两次密码相同，密码为明文，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，无错误提示。

/* 密码不为空，两次密码相同，密码为 md5 加密，修改弱口令密码属性设为必须修改，使用系统内置常用弱口令检查。*/
$config->safe->mode       = 0;
$config->safe->changeWeak = 1;
$result = $userTest->checkPasswordTest($user6());
r($result) && p('result')                && e(0);                                                                                                                   // 密码不为空，两次密码相同，密码为 md5 加密，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，返回 false。
r($result) && p('errors:password1', '|') && e('密码不能使用【123456,password,12345,12345678,qwerty,123456789,1234,1234567,abc123,111111,123123】这些常用弱口令。'); // 密码不为空，两次密码相同，密码为 md5 加密，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，有错误提示。
$result = $userTest->checkPasswordTest($user7());
r($result) && p('result')                && e(1);    // 密码不为空，两次密码相同，密码为 md5 加密，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，返回 true。
r($result) && p('errors:password1', '|') && e('~~'); // 密码不为空，两次密码相同，密码为 md5 加密，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，无错误提示。

zenData('config')->loadYaml('config')->gen(1); // 生成自定义常用弱口令。
$tester->loadConfigFromDB();                 // 加载自定义常用弱口令。

/* 密码不为空，两次密码相同，密码为明文，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查。*/
$config->safe->mode       = 0;
$config->safe->changeWeak = 1;
$result = $userTest->checkPasswordTest($user4());
r($result) && p('result')                && e(1);    // 密码不为空，两次密码相同，密码为明文，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，返回 true。
r($result) && p('errors:password1', '|') && e('~~'); // 密码不为空，两次密码相同，密码为明文，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，无错误提示。
$result = $userTest->checkPasswordTest($user5());
r($result) && p('result')                && e(0);                                                                                                                       // 密码不为空，两次密码相同，密码为明文，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，返回 false。
r($result) && p('errors:password1', '|') && e('密码不能使用【password,12345,12345678,qwerty,123456789,1234,1234567,abc123,111111,123123,1234567890】这些常用弱口令。'); // 密码不为空，两次密码相同，密码为明文，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查，有错误提示。

/* 密码不为空，两次密码相同，密码为 md5 加密，修改弱口令密码属性设为必须修改，使用自定义常用弱口令检查。*/
$config->safe->mode       = 0;
$config->safe->changeWeak = 1;
$result = $userTest->checkPasswordTest($user6());
r($result) && p('result')                && e(1);    // 密码不为空，两次密码相同，密码为 md5 加密，修改弱口令密码属性设为必须修改，使用系统内置常用弱口令检查，返回 true。
r($result) && p('errors:password1', '|') && e('~~'); // 密码不为空，两次密码相同，密码为 md5 加密，修改弱口令密码属性设为必须修改，使用系统内置常用弱口令检查，无错误提示。
$result = $userTest->checkPasswordTest($user7());
r($result) && p('result')                && e(0);                                                                                                                       // 密码不为空，两次密码相同，密码为 md5 加密，修改弱口令密码属性设为必须修改，使用系统内置常用弱口令检查，返回 false。
r($result) && p('errors:password1', '|') && e('密码不能使用【password,12345,12345678,qwerty,123456789,1234,1234567,abc123,111111,123123,1234567890】这些常用弱口令。'); // 密码不为空，两次密码相同，密码为 md5 加密，修改弱口令密码属性设为必须修改，使用系统内置常用弱口令检查，有错误提示。
