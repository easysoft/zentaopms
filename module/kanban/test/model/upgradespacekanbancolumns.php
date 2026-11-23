#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->upgradeSpaceKanbanColumns();
timeout=0
cid=0

- 执行成功 @1
- 第 1 列取第一色 @f8f4fe
- 第 17 列循环回第一色 @f8f4fe
- PI 看板列保持不变 @123456
- 已删除列保持不变 @000000

*/

zenData('kanban')->gen(0);
zenData('kanbanregion')->gen(0);
zenData('kanbancolumn')->gen(0);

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
    return (string)$dao->select('backgroundColor')->from(TABLE_KANBANCOLUMN)->where('id')->eq($id)->fetch('backgroundColor');
};

$kanbanA = $add(TABLE_KANBAN, array('space' => 1, 'name' => 'A', 'acl' => 'open', 'status' => 'active'));
$kanbanB = $add(TABLE_KANBAN, array('space' => 1, 'name' => 'B', 'acl' => 'open', 'status' => 'active'));
$regionA = $add(TABLE_KANBANREGION, array('space' => 1, 'kanban' => $kanbanA, 'name' => 'A', 'order' => 1));
$regionB = $add(TABLE_KANBANREGION, array('space' => 1, 'kanban' => $kanbanB, 'name' => 'B', 'order' => 2));
$column1 = $add(TABLE_KANBANCOLUMN, array('region' => $regionA, 'name' => 'c1', 'order' => 1, 'color' => '#333', 'backgroundColor' => '#000000', 'limit' => -1));
$column17 = $add(TABLE_KANBANCOLUMN, array('region' => $regionA, 'name' => 'c17', 'order' => 17, 'color' => '#333', 'backgroundColor' => '#000000', 'limit' => -1));
$deletedColumn = $add(TABLE_KANBANCOLUMN, array('region' => $regionA, 'name' => 'c2', 'order' => 2, 'color' => '#333', 'backgroundColor' => '#000000', 'limit' => -1, 'deleted' => 1));
$piColumn = $add(TABLE_KANBANCOLUMN, array('region' => $regionB, 'name' => 'b1', 'order' => 1, 'color' => '#333', 'backgroundColor' => '#123456', 'limit' => -1));

$result = $kanban->upgradeSpaceKanbanColumnsTest(array($kanbanB));
$passed = $result === true;

r($passed) && p() && e('1');
r(ltrim($color($column1), '#')) && p() && e('f8f4fe');
r(ltrim($color($column17), '#')) && p() && e('f8f4fe');
r(ltrim($color($piColumn), '#')) && p() && e('123456');
r(ltrim($color($deletedColumn), '#')) && p() && e('000000');
