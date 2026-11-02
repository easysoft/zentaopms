#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->getColumnCountByGroup();
timeout=0
cid=0

- 分组下有 3 个列 @3
- 空分组列数为 0 @0

*/

$kanban = new kanbanModelTest();
$kanban->instance->dao->delete()->from(TABLE_KANBANCOLUMN)->where('`group`')->in(array(999997, 999996))->exec();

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

r($kanban->getColumnCountByGroupTest(999997)) && p() && e('3');
r($kanban->getColumnCountByGroupTest(999996)) && p() && e('0');
