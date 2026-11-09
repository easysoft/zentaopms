#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->createLane();
timeout=0
cid=0

- 创建独立看板列的泳道 @独立列泳道
- 第1列背景色 @112233
- 第2列背景色 @223344
- 第3列背景色 @334455
- 第4列背景色 @445566
- 默认泳道第1列背景色保持不变 @112233

*/

zenData('kanban')->gen(1);
zenData('kanbanregion')->gen(1);
zenData('kanbangroup')->gen(1);
zenData('kanbanlane')->gen(0);
zenData('kanbancolumn')->gen(0);

$kanban = new kanbanModelTest();

$defaultLane = new stdclass();
$defaultLane->region  = 1;
$defaultLane->group   = 1;
$defaultLane->type    = 'common';
$defaultLane->name    = '默认泳道';
$defaultLane->color   = '#f8f4fe';
$defaultLane->order   = 1;
$defaultLane->groupby = '';
$defaultLane->extra   = '';
$kanban->instance->dao->insert(TABLE_KANBANLANE)->data($defaultLane)->exec();

$colors = array('#112233', '#223344', '#334455', '#445566');
foreach($colors as $index => $color)
{
    $column = new stdclass();
    $column->region          = 1;
    $column->group           = 1;
    $column->name            = '默认列' . ($index + 1);
    $column->type            = '';
    $column->color           = '#333';
    $column->backgroundColor = $color;
    $column->order           = $index + 1;
    $column->limit           = -1;
    $kanban->instance->dao->insert(TABLE_KANBANCOLUMN)->data($column)->exec();
}

$independentLane = new stdclass();
$independentLane->name   = '独立列泳道';
$independentLane->mode   = 'independent';
$independentLane->region = 1;
$independentLane->color  = '#229f24';

$lane = $kanban->createLaneTest(1, 1, $independentLane);
$columns = $kanban->instance->dao->select('`order`,backgroundColor')->from(TABLE_KANBANCOLUMN)
    ->where('`group`')->eq($lane->group)
    ->andWhere('deleted')->eq(0)
    ->orderBy('`order`')
    ->fetchAll('order');
$defaultColumn = $kanban->instance->dao->select('backgroundColor')->from(TABLE_KANBANCOLUMN)
    ->where('`group`')->eq(1)
    ->andWhere('`order`')->eq(1)
    ->andWhere('deleted')->eq(0)
    ->fetch('backgroundColor');

r($lane->name) && p() && e('独立列泳道');
r(ltrim($columns[1]->backgroundColor, '#')) && p() && e('112233');
r(ltrim($columns[2]->backgroundColor, '#')) && p() && e('223344');
r(ltrim($columns[3]->backgroundColor, '#')) && p() && e('334455');
r(ltrim($columns[4]->backgroundColor, '#')) && p() && e('445566');
r(ltrim($defaultColumn, '#')) && p() && e('112233');
