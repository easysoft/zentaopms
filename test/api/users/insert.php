#!/usr/bin/env php
<?php
include dirname(dirname(dirname(__FILE__))) . '/lib/init.php';

/**

title=测试获取根据ID获取用户真实姓名;
cid=1
pid=1

插入一个新用户,获取邮箱 >> sgm0422@163.com
密码首尾空白归一化后的入库哈希 >> 787431d2a3f064d618abbc487d21365b

*/
global $token;
$insert = array(
    'account'  => 'sgm',
    'password' => '  qaz19950422  ',
    'realname' => '孙广明',
    'email'    => 'sgm0422@163.com',
);
$user = $rest->post('/users', $insert, array('token' => $token->token));

r($user) && c(201) && p('email') && e('sgm0422@163.com'); // 插入一个新用户,获取邮箱

$password = $tester->dao->select('password')->from(TABLE_USER)->where('account')->eq('sgm')->fetch('password');
r($password) && p() && e('787431d2a3f064d618abbc487d21365b'); // 密码首尾空白被归一化后再计算入库哈希。
