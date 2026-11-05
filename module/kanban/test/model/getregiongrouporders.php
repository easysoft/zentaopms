#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

zenData('kanbangrouporder')->gen(0);

/**

title=测试 kanbanModel->getRegionGroupOrders();
timeout=0
cid=73155

- 批量读取多个区域的用户顺序
 - 结果 @12,8,9
- 重复的泳道组 ID 去重
 - 结果 @8,12
- 批量结果只包含已有记录的区域
 - 结果 @2
- 重复的区域 ID 不重复返回
 - 结果 @2
- 空账号返回空
 - 结果 @0

*/
global $tester;
$tester->dao->insert(TABLE_KANBANGROUPORDER)->data(array('account' => 'admin', 'region' => 9001, 'orders' => '12,8,9', 'editedDate' => date('Y-m-d H:i:s')))->exec();
$tester->dao->insert(TABLE_KANBANGROUPORDER)->data(array('account' => 'admin', 'region' => 9002, 'orders' => '8,8,12', 'editedDate' => date('Y-m-d H:i:s')))->exec();

$kanban = new kanbanModelTest();

$result = $kanban->getRegionGroupOrdersTest(array(9001, 9002), 'admin');
r(implode(',', $result[9001])) && p() && e('12,8,9');
r(implode(',', $result[9002])) && p() && e('8,12');
r(count($result)) && p() && e('2');

r(count($kanban->getRegionGroupOrdersTest(array(9001, 9001, 9002), 'admin'))) && p() && e('2');

r(count($kanban->getRegionGroupOrdersTest(array(9001, 9002), ''))) && p() && e('0');
