#!/usr/bin/env php
<?php
include dirname(dirname(dirname(__FILE__))) . '/lib/init.php';

/**

title=测试获取根据ID获取用户真实姓名;
cid=1
pid=1

编辑ID为3的用户,获取真实姓名 >> 李铁柱
编辑时密码首尾空白归一化后的入库哈希 >> 44fe47b432c578a5cfd155cfafd707ac
编辑时不提交密码，原密码哈希保持不变 >> 44fe47b432c578a5cfd155cfafd707ac

*/
global $token;
$user = $rest->put('/users/3', array('realname' => '李铁柱', 'password' => '  Abcd12345!  '), array('token' => $token->token));

r($user) && c(200) && p('realname') && e('李铁柱'); // 编辑ID为3的用户,获取真实姓名

$password = $tester->dao->select('password')->from(TABLE_USER)->where('id')->eq(3)->fetch('password');
r($password) && p() && e('44fe47b432c578a5cfd155cfafd707ac'); // 密码首尾空白被归一化后再计算入库哈希。

$user = $rest->put('/users/3', array('realname' => '李铁柱'), array('token' => $token->token));
r($user) && c(200) && p('realname') && e('李铁柱'); // 不提交密码时正常编辑用户。

$password = $tester->dao->select('password')->from(TABLE_USER)->where('id')->eq(3)->fetch('password');
r($password) && p() && e('44fe47b432c578a5cfd155cfafd707ac'); // 不提交密码时原密码哈希保持不变。
