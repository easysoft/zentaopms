#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->upgradeKanbanLaneColors();
timeout=0
cid=0

- 执行成功 @1
- 空间看板第 1 条泳道取第一色 @dbd3e9
- 空间看板第 2 条泳道取第二色 @e7e5d0
- 另一个看板重新从第一色开始 @dbd3e9
- 执行泳道不在处理范围 @000000
- 已删除泳道保持不变 @000000

*/

zenData('kanban')->gen(0);
zenData('kanbanregion')->gen(0);
zenData('kanbanlane')->gen(0);

$kanban = new kanbanModelTest();
$dao    = $kanban->instance->dao;

$add = function($table, $data) use ($dao)
{
    $row = (object)$data;
    $dao->insert($table)->data($row)->exec();
    return (int)$dao->lastInsertID();
};

$color = function($id) use ($dao)
{
    return (string)$dao->select('color')->from(TABLE_KANBANLANE)->where('id')->eq($id)->fetch('color');
};

$kanbanA = $add(TABLE_KANBAN, array('space' => 1, 'name' => 'A', 'acl' => 'open', 'status' => 'active'));
$kanbanB = $add(TABLE_KANBAN, array('space' => 1, 'name' => 'B', 'acl' => 'open', 'status' => 'active'));
$regionA = $add(TABLE_KANBANREGION, array('space' => 1, 'kanban' => $kanbanA, 'name' => 'A', 'order' => 1));
$regionB = $add(TABLE_KANBANREGION, array('space' => 1, 'kanban' => $kanbanB, 'name' => 'B', 'order' => 2));
$laneA1 = $add(TABLE_KANBANLANE, array('region' => $regionA, 'name' => 'A1', 'order' => 1, 'color' => '#000000'));
$laneA2 = $add(TABLE_KANBANLANE, array('region' => $regionA, 'name' => 'A2', 'order' => 2, 'color' => '#000000'));
$executionLane = $add(TABLE_KANBANLANE, array('region' => $regionA, 'name' => 'A3', 'order' => 3, 'color' => '#000000', 'execution' => 1001));
$deletedLane = $add(TABLE_KANBANLANE, array('region' => $regionA, 'name' => 'A4', 'order' => 4, 'color' => '#000000', 'deleted' => 1));
$laneB1 = $add(TABLE_KANBANLANE, array('region' => $regionB, 'name' => 'B1', 'order' => 1, 'color' => '#000000'));

$result = $kanban->upgradeKanbanLaneColorsTest();
$passed = $result === true;

r($passed) && p() && e('1');
r(ltrim($color($laneA1), '#')) && p() && e('dbd3e9');
r(ltrim($color($laneA2), '#')) && p() && e('e7e5d0');
r(ltrim($color($laneB1), '#')) && p() && e('dbd3e9');
r(ltrim($color($executionLane), '#')) && p() && e('000000');
r(ltrim($color($deletedLane), '#')) && p() && e('000000');
