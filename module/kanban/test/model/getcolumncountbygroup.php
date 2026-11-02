#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->getColumnCountByGroup();
timeout=0
cid=0

- 分组下有 3 个有效列 @3
- 空分组列数为 0 @0
- 只有已删除列的分组为 0 @0
- 新增有效列后列数 @4
- 再新增有效列后列数 @5

*/

$kanban = new kanbanModelTest();
$kanban->instance->dao->delete()->from(TABLE_KANBANCOLUMN)->where('`group`')->in(array(999997, 999996, 999995))->exec();

for($i = 1; $i <= 3; $i++)
{
    $column = new stdclass();
    $column->region = 999997;
    $column->group  = 999997;
    $column->name   = "测试列{$i}";
    $column->color  = '#333';
    $column->limit  = -1;
    $column->order  = $i;

    $kanban->instance->dao->insert(TABLE_KANBANCOLUMN)->data($column)->exec();
}

$deletedColumn = new stdclass();
$deletedColumn->region  = 999997;
$deletedColumn->group   = 999997;
$deletedColumn->name    = '已删除列';
$deletedColumn->color   = '#333';
$deletedColumn->limit   = -1;
$deletedColumn->order   = 4;
$deletedColumn->deleted = 1;
$kanban->instance->dao->insert(TABLE_KANBANCOLUMN)->data($deletedColumn)->exec();

$archivedColumn = new stdclass();
$archivedColumn->region   = 999997;
$archivedColumn->group    = 999997;
$archivedColumn->name     = '已归档列';
$archivedColumn->color    = '#333';
$archivedColumn->limit    = -1;
$archivedColumn->order    = 5;
$archivedColumn->archived = 1;
$kanban->instance->dao->insert(TABLE_KANBANCOLUMN)->data($archivedColumn)->exec();

$onlyDeletedColumn = new stdclass();
$onlyDeletedColumn->region  = 999996;
$onlyDeletedColumn->group   = 999996;
$onlyDeletedColumn->name    = '仅删除列';
$onlyDeletedColumn->color   = '#333';
$onlyDeletedColumn->limit   = -1;
$onlyDeletedColumn->order   = 1;
$onlyDeletedColumn->deleted = 1;
$kanban->instance->dao->insert(TABLE_KANBANCOLUMN)->data($onlyDeletedColumn)->exec();

r($kanban->getColumnCountByGroupTest(999997)) && p() && e('3');
r($kanban->getColumnCountByGroupTest(999995)) && p() && e('0');
r($kanban->getColumnCountByGroupTest(999996)) && p() && e('0');

$newColumn = new stdclass();
$newColumn->region = 999997;
$newColumn->group  = 999997;
$newColumn->name   = '新增列1';
$newColumn->color  = '#333';
$newColumn->limit  = -1;
$newColumn->order  = 6;
$kanban->instance->dao->insert(TABLE_KANBANCOLUMN)->data($newColumn)->exec();

r($kanban->getColumnCountByGroupTest(999997)) && p() && e('4');

$newColumn2 = new stdclass();
$newColumn2->region = 999997;
$newColumn2->group  = 999997;
$newColumn2->name   = '新增列2';
$newColumn2->color  = '#333';
$newColumn2->limit  = -1;
$newColumn2->order  = 7;
$kanban->instance->dao->insert(TABLE_KANBANCOLUMN)->data($newColumn2)->exec();

r($kanban->getColumnCountByGroupTest(999997)) && p() && e('5');
