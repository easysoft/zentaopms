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

title=测试 kanbanTao->saveGroupOrder();
timeout=0
cid=73156

- 保存研发需求子类型并合并完整顺序
 - 结果 @9003,9002,9001,9004,9005
- 保存父研发需求子类型并合并完整顺序
 - 结果 @9003,9002,9001,9005,9004
- 提交其他区域的泳道组时失败
 - 结果 @9003,9002,9001,9005,9004
- 非法子类型保存失败
 - 结果 @0
- 空组列表保存失败
 - 结果 @0

*/
global $tester;
$tester->dao->insert(TABLE_KANBANREGION)->data(array('id' => 9001, 'kanban' => 9001, 'space' => 0, 'name' => '测试区域', 'order' => 1))->exec();
foreach(array(9001, 9002, 9003, 9004, 9005) as $index => $groupID)
{
    $tester->dao->insert(TABLE_KANBANGROUP)->data(array('id' => $groupID, 'kanban' => 9001, 'region' => 9001, 'order' => $index + 1))->exec();
}
$tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => 9001, 'execution' => 9001, 'type' => 'story', 'region' => 9001, 'group' => 9001, 'name' => '需求泳道A', 'order' => 1, 'deleted' => 0))->exec();
$tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => 9002, 'execution' => 9001, 'type' => 'bug', 'region' => 9001, 'group' => 9002, 'name' => 'Bug泳道', 'order' => 2, 'deleted' => 0))->exec();
$tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => 9003, 'execution' => 9001, 'type' => 'story', 'region' => 9001, 'group' => 9003, 'name' => '需求泳道B', 'order' => 3, 'deleted' => 0))->exec();
$tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => 9004, 'execution' => 9001, 'type' => 'parentStory', 'region' => 9001, 'group' => 9004, 'name' => '父需求泳道A', 'order' => 4, 'deleted' => 0))->exec();
$tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => 9005, 'execution' => 9001, 'type' => 'parentStory', 'region' => 9001, 'group' => 9005, 'name' => '父需求泳道B', 'order' => 5, 'deleted' => 0))->exec();

$kanban = new kanbanTaoTest();
$kanban->saveGroupOrderTest(9001, 9001, '9003,9001', 'story', 'admin');
$orders = $tester->dao->select('orders')->from(TABLE_KANBANGROUPORDER)->where('account')->eq('admin')->andWhere('region')->eq(9001)->fetch('orders');
r($orders) && p() && e('9003,9002,9001,9004,9005');

$kanban->saveGroupOrderTest(9001, 9001, '9005,9004', 'parentStory', 'admin');
$orders = $tester->dao->select('orders')->from(TABLE_KANBANGROUPORDER)->where('account')->eq('admin')->andWhere('region')->eq(9001)->fetch('orders');
r($orders) && p() && e('9003,9002,9001,9005,9004');

$kanban->saveGroupOrderTest(9001, 9001, '12,13', 'all', 'admin');
$orders = $tester->dao->select('orders')->from(TABLE_KANBANGROUPORDER)->where('account')->eq('admin')->andWhere('region')->eq(9001)->fetch('orders');
r($orders) && p() && e('9003,9002,9001,9005,9004');

r($kanban->saveGroupOrderTest(9001, 9001, '9001', 'invalid', 'admin') ? '1' : '0') && p() && e('0');
r($kanban->saveGroupOrderTest(9001, 9001, '', 'all', 'admin') ? '1' : '0') && p() && e('0');
