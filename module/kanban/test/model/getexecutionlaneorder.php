#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');
zenData('kanbanlaneorder')->gen(0);

/**
title=测试 kanbanModel->getExecutionLaneOrder();
timeout=0
cid=0

- 按用户记录返回泳道顺序 @3,1,2
- 过滤无效 ID 和重复 ID @3,1
- 没有用户记录时返回空 @0
- 账号为空时返回空 @0
- 其他账号的记录不影响当前账号 @0
- 按账号读取各自记录 @1
*/
global $tester;
$tester->dao->insert(TABLE_KANBANLANEORDER)->data(array('account' => 'admin', 'execution' => 9001, 'orders' => '3,1,2', 'editedDate' => '2026-10-26 10:00:00'))->exec();
$tester->dao->insert(TABLE_KANBANLANEORDER)->data(array('account' => 'admin', 'execution' => 9002, 'orders' => '3,x,,1,1,0', 'editedDate' => '2026-10-26 10:00:00'))->exec();
$tester->dao->insert(TABLE_KANBANLANEORDER)->data(array('account' => 'user1', 'execution' => 9003, 'orders' => '1', 'editedDate' => '2026-10-26 10:00:00'))->exec();

$kanban = new kanbanModelTest();
r(implode(',', $kanban->getExecutionLaneOrderTest(9001, 'admin'))) && p() && e('3,1,2');
r(implode(',', $kanban->getExecutionLaneOrderTest(9002, 'admin'))) && p() && e('3,1');
r(count($kanban->getExecutionLaneOrderTest(9004, 'admin'))) && p() && e('0');
r(count($kanban->getExecutionLaneOrderTest(9001, ''))) && p() && e('0');
r(count($kanban->getExecutionLaneOrderTest(9003, 'admin'))) && p() && e('0');
r(implode(',', $kanban->getExecutionLaneOrderTest(9003, 'user1'))) && p() && e('1');
