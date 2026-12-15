#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->upgradeBackgroundColors();
timeout=0
cid=0

- 迁移入口执行成功 @1
- 空间看板第 1 列取第一色 @dbd3e9
- 空间看板第 17 列循环回第一色 @dbd3e9
- PI 看板列保持不变 @123456
- 空间看板泳道取第一色 @dbd3e9
- 执行看板泳道取第一色 @dbd3e9

*/

zenData('kanban')->gen(0);
zenData('kanbanregion')->gen(0);
zenData('kanbangroup')->gen(0);
zenData('kanbanlane')->gen(0);
zenData('kanbancolumn')->gen(0);

$kanban = new kanbanModelTest();
$dao    = $kanban->instance->dao;
$dao->delete()->from(TABLE_PI)->exec();

$add = function($table, $data) use ($dao)
{
    $row = (object)$data;
    $dao->insert($table)->data($row)->exec();
    return (int)$dao->lastInsertID();
};

$color = function($table, $field, $id) use ($dao)
{
    return (string)$dao->select($field)->from($table)->where('id')->eq($id)->fetch($field);
};

$kanbanA = $add(TABLE_KANBAN, array('space' => 1, 'name' => 'A', 'acl' => 'open', 'status' => 'active'));
$kanbanB = $add(TABLE_KANBAN, array('space' => 1, 'name' => 'B', 'acl' => 'open', 'status' => 'active'));
$regionA = $add(TABLE_KANBANREGION, array('space' => 1, 'kanban' => $kanbanA, 'name' => 'A', 'order' => 1));
$regionB = $add(TABLE_KANBANREGION, array('space' => 1, 'kanban' => $kanbanB, 'name' => 'B', 'order' => 2));
$column1 = $add(TABLE_KANBANCOLUMN, array('region' => $regionA, 'name' => 'c1', 'order' => 1, 'color' => '#333', 'backgroundColor' => '#000000', 'limit' => -1));
$column17 = $add(TABLE_KANBANCOLUMN, array('region' => $regionA, 'name' => 'c17', 'order' => 17, 'color' => '#333', 'backgroundColor' => '#000000', 'limit' => -1));
$piColumn = $add(TABLE_KANBANCOLUMN, array('region' => $regionB, 'name' => 'b1', 'order' => 1, 'color' => '#333', 'backgroundColor' => '#123456', 'limit' => -1));
$laneA = $add(TABLE_KANBANLANE, array('region' => $regionA, 'name' => 'A1', 'order' => 1, 'color' => '#000000'));
$add(TABLE_KANBANLANE, array('region' => $regionB, 'name' => 'B1', 'order' => 1, 'color' => '#000000'));
$executionLane = $add(TABLE_KANBANLANE, array('execution' => 1001, 'region' => 0, 'name' => 'E1', 'order' => 1, 'color' => '#000000'));
$add(TABLE_PI, array('plankanban' => $kanbanB, 'teamkanban' => 0, 'deleted' => 0));

$result = $kanban->upgradeBackgroundColorsTest();

r($result) && p() && e('1');
r(ltrim($color(TABLE_KANBANCOLUMN, 'backgroundColor', $column1), '#')) && p() && e('dbd3e9');
r(ltrim($color(TABLE_KANBANCOLUMN, 'backgroundColor', $column17), '#')) && p() && e('dbd3e9');
r(ltrim($color(TABLE_KANBANCOLUMN, 'backgroundColor', $piColumn), '#')) && p() && e('123456');
r(ltrim($color(TABLE_KANBANLANE, 'color', $laneA), '#')) && p() && e('dbd3e9');
r(ltrim($color(TABLE_KANBANLANE, 'color', $executionLane), '#')) && p() && e('dbd3e9');
