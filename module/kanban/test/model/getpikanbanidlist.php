#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->getPIKanbanIDList();
timeout=0
cid=0

- 返回看板 ID 数量 @3
- 包含规划看板 11 @1
- 包含团队看板 12 @1
- 包含只配置规划看板的 21 @1
- 不包含已删除 PI 的看板 31 @0

*/

$kanban = new kanbanModelTest();
$dao    = $kanban->instance->dao;
$dao->delete()->from(TABLE_PI)->exec();

$dao->insert(TABLE_PI)->data((object)array('plankanban' => 11, 'teamkanban' => 12, 'deleted' => 0))->exec();
$dao->insert(TABLE_PI)->data((object)array('plankanban' => 21, 'teamkanban' => 0, 'deleted' => 0))->exec();
$dao->insert(TABLE_PI)->data((object)array('plankanban' => 31, 'teamkanban' => 32, 'deleted' => 1))->exec();

$idList      = $kanban->getPIKanbanIDListTest();
$hasPlan     = in_array(11, $idList);
$hasTeam     = in_array(12, $idList);
$hasOnlyPlan = in_array(21, $idList);
$hasDeleted  = in_array(31, $idList);

r(count($idList)) && p() && e('3');
r($hasPlan) && p() && e('1');
r($hasTeam) && p() && e('1');
r($hasOnlyPlan) && p() && e('1');
r($hasDeleted) && p() && e('0');
