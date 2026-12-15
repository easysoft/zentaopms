#!/usr/bin/env php
<?php

/**

title=测试 userZen::issueApiToken();
timeout=0
cid=0

- 执行$empty ===  @1
- 执行$apiCount === 0 @1
- 执行$token) && preg_match('/^at_[a-f0-9]{64}$/', $token @1
- 执行$token @67
- 执行$tokenRow属性account @admin
- 执行$tokenRow属性createdBy @admin
- 执行tokenRow && $tokenRow模块的hash === hash方法，参数是'sha256', $token  @1
- 执行tokenRow && $tokenRow模块的prefix === substr方法，参数是$token, 0, 11  @1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

zenData('user')->gen(1);
su('admin');

$userTest = new userZenTest();
$userDao  = $tester->loadModel('user')->dao;
$userDao->delete()->from(TABLE_APITOKEN)->where('account')->eq('admin')->exec();

$user     = (object)array('id' => 1, 'account' => 'admin');
$empty    = $userTest->issueApiTokenTest($user, false);
$apiCount = (int)$userDao->select('COUNT(1)')->from(TABLE_APITOKEN)->where('account')->eq('admin')->fetch('COUNT(1)');
$token    = $userTest->issueApiTokenTest($user, true);
$tokenRow = $userDao->select('*')->from(TABLE_APITOKEN)->where('account')->eq('admin')->fetch();

r($empty === '') && p() && e('1');
r($apiCount === 0) && p() && e('1');
r(is_string($token) && preg_match('/^at_[a-f0-9]{64}$/', $token)) && p() && e('1');
r(strlen($token)) && p() && e('67');
r($tokenRow) && p('account') && e('admin');
r($tokenRow) && p('createdBy') && e('admin');
r($tokenRow && $tokenRow->hash === hash('sha256', $token)) && p() && e('1');
r($tokenRow && $tokenRow->prefix === substr($token, 0, 11)) && p() && e('1');