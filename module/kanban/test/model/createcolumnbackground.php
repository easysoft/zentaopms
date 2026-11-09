#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->createColumn();
timeout=0
cid=0

- 当前列数为 4 时新增列背景色 @eff9fe
- 新增列名称 @新增列
- 新增列排序 @5
- 新增列父列为 0 @0
- 新增后分组列数 @5

*/

$kanban = new kanbanModelTest();
$kanban->instance->dao->delete()->from(TABLE_KANBANCOLUMN)->where('`group`')->eq(999999)->exec();

for($i = 1; $i <= 4; $i++)
{
    $column = new stdclass();
    $column->region = 999999;
    $column->group  = 999999;
    $column->name   = "测试列{$i}";
    $column->color  = '#333';
    $column->limit  = -1;
    $column->order  = $i;

    $kanban->instance->dao->insert(TABLE_KANBANCOLUMN)->data($column)->exec();
}

$newColumn = new stdclass();
$newColumn->name    = '新增列';
$newColumn->limit   = '-1';
$newColumn->noLimit = '-1';
$newColumn->color   = '#333';
$newColumn->group   = '999999';
$newColumn->parent  = '0';
$newColumn->order   = 5;

$result = $kanban->createColumnWithBackgroundTest(999999, $newColumn);

r(ltrim($result->backgroundColor, '#')) && p() && e('eff9fe');
r($result->name) && p() && e('新增列');
r($result->order) && p() && e('5');
r($result->parent) && p() && e('0');
r($kanban->getColumnCountByGroupTest(999999)) && p() && e('5');
