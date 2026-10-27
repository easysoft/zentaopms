#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';
su('admin');

zenData('kanbanregion')->gen(0);
zenData('kanbangroup')->gen(0);
zenData('kanbanlane')->gen(0);
zenData('kanbangrouporder')->gen(0);

/**

title=测试 kanbanTao->deleteGroupOrderIfEmpty();
timeout=0
cid=73157

- 删除组内最后一条泳道后移除组 ID
 - 结果 @9002
- 只包含被删除组的用户记录被删除
 - 结果 @0
- 组内仍有泳道时不清理顺序
 - 结果 @9002
- 未包含被删除组的用户记录不更新时间
 - 结果 @2020-01-01 00:00:00
- 删除泳道后更新泳道编辑时间
 - 结果 @1
- 未预先删除泳道时也能清理顺序
 - 结果 @9002
- 未预先删除泳道时更新编辑时间
 - 结果 @1

*/
global $tester;
$tester->dao->insert(TABLE_KANBANREGION)->data(array('id' => 9001, 'kanban' => 9001, 'space' => 0, 'name' => '测试区域', 'order' => 1))->exec();
$tester->dao->insert(TABLE_KANBANGROUP)->data(array('id' => 9001, 'kanban' => 9001, 'region' => 9001, 'order' => 1))->exec();
$tester->dao->insert(TABLE_KANBANGROUP)->data(array('id' => 9002, 'kanban' => 9001, 'region' => 9001, 'order' => 2))->exec();
$tester->dao->insert(TABLE_KANBANGROUP)->data(array('id' => 9003, 'kanban' => 9001, 'region' => 9001, 'order' => 3))->exec();
$tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => 9001, 'execution' => 9001, 'type' => 'story', 'region' => 9001, 'group' => 9001, 'name' => '需求泳道A', 'order' => 1, 'deleted' => 0))->exec();
$tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => 9002, 'execution' => 9001, 'type' => 'bug', 'region' => 9001, 'group' => 9002, 'name' => 'Bug泳道', 'order' => 2, 'deleted' => 0))->exec();
$tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => 9003, 'execution' => 9001, 'type' => 'story', 'region' => 9001, 'group' => 9003, 'name' => '需求泳道C', 'order' => 3, 'deleted' => 0))->exec();
$tester->dao->insert(TABLE_KANBANGROUPORDER)->data(array('account' => 'admin', 'region' => 9001, 'orders' => '9001,9002', 'editedDate' => date('Y-m-d H:i:s')))->exec();
$tester->dao->insert(TABLE_KANBANGROUPORDER)->data(array('account' => 'user2', 'region' => 9001, 'orders' => '9002', 'editedDate' => '2020-01-01 00:00:00'))->exec();
$tester->dao->insert(TABLE_KANBANGROUPORDER)->data(array('account' => 'user3', 'region' => 9001, 'orders' => '9001', 'editedDate' => date('Y-m-d H:i:s')))->exec();
$tester->dao->insert(TABLE_KANBANGROUPORDER)->data(array('account' => 'user4', 'region' => 9001, 'orders' => '9002', 'editedDate' => '2020-01-02 00:00:00'))->exec();
$tester->dao->insert(TABLE_KANBANGROUPORDER)->data(array('account' => 'user5', 'region' => 9001, 'orders' => '9003,9002', 'editedDate' => '2020-01-03 00:00:00'))->exec();

$tester->dao->update(TABLE_KANBANLANE)->set('deleted')->eq(1)->where('id')->eq(9001)->exec();

$kanban = new kanbanTaoTest();
$kanban->deleteGroupOrderIfEmptyTest(9001, 9001);
$kanban->deleteGroupOrderIfEmptyTest(9002);

$orders = $tester->dao->select('orders')->from(TABLE_KANBANGROUPORDER)->where('account')->eq('admin')->andWhere('region')->eq(9001)->fetch('orders');
r($orders) && p() && e('9002');

$user3Count = $tester->dao->select('COUNT(id) AS count')->from(TABLE_KANBANGROUPORDER)->where('account')->eq('user3')->andWhere('region')->eq(9001)->fetch('count');
r((int)$user3Count) && p() && e('0');

$user4 = $tester->dao->select('orders')->from(TABLE_KANBANGROUPORDER)->where('account')->eq('user4')->andWhere('region')->eq(9001)->fetch('orders');
r($user4) && p() && e('9002');

$editedDate = $tester->dao->select('editedDate')->from(TABLE_KANBANGROUPORDER)->where('account')->eq('user2')->andWhere('region')->eq(9001)->fetch('editedDate');
r($editedDate) && p() && e('2020-01-01 00:00:00');

$lane = $tester->dao->select('lastEditedTime')->from(TABLE_KANBANLANE)->where('id')->eq(9001)->fetch();
r(!empty($lane->lastEditedTime)) && p() && e('1');

$kanban->deleteGroupOrderIfEmptyTest(9003, 9003);
$user5 = $tester->dao->select('orders')->from(TABLE_KANBANGROUPORDER)->where('account')->eq('user5')->andWhere('region')->eq(9001)->fetch('orders');
r($user5) && p() && e('9002');

$lane9003 = $tester->dao->select('lastEditedTime')->from(TABLE_KANBANLANE)->where('id')->eq(9003)->fetch();
r(!empty($lane9003->lastEditedTime)) && p() && e('1');
