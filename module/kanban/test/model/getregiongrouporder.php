#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

zenData('kanbangrouporder')->gen(0);

/**

title=测试 kanbanModel->getRegionGroupOrder();
timeout=0
cid=73151

- 读取用户区域顺序
 - 结果 @12,8,9
- 重复的泳道组 ID 去重
 - 结果 @8,12
- 无效的泳道组 ID 被过滤
 - 结果 @12
- 不存在的区域返回空
 - 结果 @0
- 空账号返回空
 - 结果 @0

*/
global $tester;
$tester->dao->insert(TABLE_KANBANGROUPORDER)->data(array('account' => 'admin', 'region' => 9001, 'orders' => '12,8,9', 'editedDate' => date('Y-m-d H:i:s')))->exec();
$tester->dao->insert(TABLE_KANBANGROUPORDER)->data(array('account' => 'admin', 'region' => 9002, 'orders' => '8,8,12', 'editedDate' => date('Y-m-d H:i:s')))->exec();
$tester->dao->insert(TABLE_KANBANGROUPORDER)->data(array('account' => 'admin', 'region' => 9003, 'orders' => '0,12', 'editedDate' => date('Y-m-d H:i:s')))->exec();

$kanban = new kanbanModelTest();

$result = $kanban->getRegionGroupOrderTest(9001, 'admin');
r(implode(',', $result)) && p() && e('12,8,9');

$result = $kanban->getRegionGroupOrderTest(9002, 'admin');
r(implode(',', $result)) && p() && e('8,12');

$result = $kanban->getRegionGroupOrderTest(9003, 'admin');
r(implode(',', $result)) && p() && e('12');

r(count($kanban->getRegionGroupOrderTest(9004, 'admin'))) && p() && e('0');
r(count($kanban->getRegionGroupOrderTest(9001, ''))) && p() && e('0');
