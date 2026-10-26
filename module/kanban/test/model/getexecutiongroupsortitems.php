#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

zenData('kanbanregion')->gen(0);
zenData('kanbangroup')->gen(0);
zenData('kanbanlane')->gen(0);
zenData('kanbangrouporder')->gen(0);

/**

title=测试 kanbanModel->getExecutionGroupSortItems();
timeout=0
cid=73154

- 按用户顺序返回当前子类型泳道组
 - 结果 @9002,9001
- 综合看板返回全部泳道组
 - 结果 @9002,9001
- 父研发需求看板返回当前子类型泳道组
 - 结果 @9002,9001
- 当前子类型没有泳道组时返回空
 - 结果 @0
- 不存在的区域返回空
 - 结果 @0
- 非法子类型返回空
 - 结果 @0

*/
global $tester;
$tester->dao->insert(TABLE_KANBANREGION)->data(array('id' => 9001, 'kanban' => 9001, 'space' => 0, 'name' => '测试区域', 'order' => 1))->exec();
$tester->dao->insert(TABLE_KANBANGROUP)->data(array('id' => 9001, 'kanban' => 9001, 'region' => 9001, 'order' => 1))->exec();
$tester->dao->insert(TABLE_KANBANGROUP)->data(array('id' => 9002, 'kanban' => 9001, 'region' => 9001, 'order' => 2))->exec();
$tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => 9001, 'execution' => 9001, 'type' => 'story', 'region' => 9001, 'group' => 9001, 'name' => '需求泳道A', 'order' => 1, 'deleted' => 0))->exec();
$tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => 9002, 'execution' => 9001, 'type' => 'story', 'region' => 9001, 'group' => 9002, 'name' => '需求泳道B', 'order' => 2, 'deleted' => 0))->exec();
$tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => 9003, 'execution' => 9001, 'type' => 'parentStory', 'region' => 9001, 'group' => 9001, 'name' => '父需求泳道A', 'order' => 3, 'deleted' => 0))->exec();
$tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => 9004, 'execution' => 9001, 'type' => 'parentStory', 'region' => 9001, 'group' => 9002, 'name' => '父需求泳道B', 'order' => 4, 'deleted' => 0))->exec();
$tester->dao->insert(TABLE_KANBANGROUPORDER)->data(array('account' => 'admin', 'region' => 9001, 'orders' => '9002,9001', 'editedDate' => date('Y-m-d H:i:s')))->exec();

$kanban = new kanbanModelTest();

$result = $kanban->getExecutionGroupSortItemsTest(9001, 9001, 'story', 'admin');
r(implode(',', array_column($result, 'id'))) && p() && e('9002,9001');

$result = $kanban->getExecutionGroupSortItemsTest(9001, 9001, 'all', 'admin');
r(implode(',', array_column($result, 'id'))) && p() && e('9002,9001');

$result = $kanban->getExecutionGroupSortItemsTest(9001, 9001, 'parentStory', 'admin');
r(implode(',', array_column($result, 'id'))) && p() && e('9002,9001');

r(count($kanban->getExecutionGroupSortItemsTest(9001, 9001, 'bug', 'admin'))) && p() && e('0');
r(count($kanban->getExecutionGroupSortItemsTest(9001, 9002, 'all', 'admin'))) && p() && e('0');
r(count($kanban->getExecutionGroupSortItemsTest(9001, 9001, 'invalid', 'admin'))) && p() && e('0');
