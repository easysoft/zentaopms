#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';

/**

title=测试 upgradeModel->checkConsistency() 使用自定义表前缀。
timeout=0
cid=0

- 执行$result, 'CREATE TABLE `dd_solution`') !== false && strpos($result, 'CREATE TABLE `zt_solution`') === false @1
- 执行$result, 'CREATE TABLE `zt_xmgl_solution`') !== false && strpos($result, 'zt_xmgl_xmgl_solution') === false @1

*/

global $tester;
$upgrade = $tester->loadModel('upgrade');

$dbhProperty = new ReflectionProperty($upgrade, 'dbh');
$dbhProperty->setAccessible(true);

$config        = $upgrade->config;
$dbh           = $dbhProperty->getValue($upgrade);
$defaultPrefix = $config->db->defaultPrefix;
$prefix        = $config->db->prefix;

$config->db->defaultPrefix = 'zt_';
$config->db->prefix        = 'dd_';
$dbhProperty->setValue($upgrade, new class {
    public function query($sql)
    {
        throw new PDOException('SQLSTATE[42S02]: Base table or view not found: 1146 Table does not exist.');
    }
});

$result = $upgrade->checkConsistency('21.7.2');
r(strpos($result, 'CREATE TABLE `dd_solution`') !== false && strpos($result, 'CREATE TABLE `zt_solution`') === false) && p() && e('1');

$config->db->prefix = 'zt_xmgl_';
$result = $upgrade->checkConsistency('21.7.2');

$dbhProperty->setValue($upgrade, $dbh);
$config->db->defaultPrefix = $defaultPrefix;
$config->db->prefix        = $prefix;

r(strpos($result, 'CREATE TABLE `zt_xmgl_solution`') !== false && strpos($result, 'zt_xmgl_xmgl_solution') === false) && p() && e('1');