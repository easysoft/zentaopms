#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->gen(5);

global $tester;
$dao = $tester->dao;

$chartIDList = array(901, 902, 903, 904);
$dao->delete()->from(TABLE_CHART)->where('id')->in($chartIDList)->exec();

$chartList = array(
    array('id' => 901, 'name' => '开放图表', 'createdBy' => 'admin', 'acl' => 'open',    'whitelist' => '',      'deleted' => '0'),
    array('id' => 902, 'name' => '用户私有图', 'createdBy' => 'user1', 'acl' => 'private', 'whitelist' => '',      'deleted' => '0'),
    array('id' => 903, 'name' => '白名单图表', 'createdBy' => 'admin', 'acl' => 'private', 'whitelist' => 'user2', 'deleted' => '0'),
    array('id' => 904, 'name' => '受限图表',   'createdBy' => 'admin', 'acl' => 'private', 'whitelist' => 'admin', 'deleted' => '0')
);

foreach($chartList as $chart) $dao->insert(TABLE_CHART)->data($chart)->exec();

/**

title=测试 chartModel::checkAccess()
timeout=0
cid=0

- 执行chartModelTest模块的checkAccessTest方法，参数是901  @1
- 执行chartModelTest模块的checkAccessTest方法，参数是902  @1
- 执行chartModelTest模块的checkAccessTest方法，参数是903  @1
- 执行chartModelTest模块的checkAccessTest方法，参数是904  @0
- 执行chartModelTest模块的checkAccessTest方法，参数是999  @0

*/

$chartModelTest = new chartModelTest();

su('admin');
r($chartModelTest->checkAccessTest(901)) && p() && e(1);

su('user1');
r($chartModelTest->checkAccessTest(902)) && p() && e(1);

su('user2');
r($chartModelTest->checkAccessTest(903)) && p() && e(1);

su('user1');
r($chartModelTest->checkAccessTest(904)) && p() && e(0);

su('admin');
r($chartModelTest->checkAccessTest(999)) && p() && e(0);