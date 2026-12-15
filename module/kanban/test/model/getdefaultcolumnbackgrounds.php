#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->getDefaultColumnBackgrounds();
timeout=0
cid=0

- 返回列数量 @4
- 第1列背景色 @112233
- 第2列背景色 @223344
- 第3列背景色 @334455
- 第4列背景色 @445566
- 无默认泳道返回空 @1

*/

zenData('kanban')->gen(1);
zenData('kanbanregion')->gen(1);
zenData('kanbangroup')->gen(1);
zenData('kanbanlane')->gen(0);
zenData('kanbancolumn')->gen(0);

$kanban = new kanbanModelTest();

$lane = new stdclass();
$lane->region = 1; $lane->group = 1; $lane->type = 'common'; $lane->name = '默认泳道'; $lane->color = '#dbd3e9'; $lane->order = 1; $lane->groupby = ''; $lane->extra = '';
$kanban->instance->dao->insert(TABLE_KANBANLANE)->data($lane)->exec();

$colors = array('#112233', '#223344', '#334455', '#445566');
foreach($colors as $index => $color)
{
    $column = new stdclass();
    $column->region = 1; $column->group = 1; $column->name = '列' . ($index + 1); $column->type = ''; $column->color = '#333'; $column->backgroundColor = $color; $column->order = $index + 1; $column->limit = -1;
    $kanban->instance->dao->insert(TABLE_KANBANCOLUMN)->data($column)->exec();
}

$backgrounds = $kanban->getDefaultColumnBackgroundsTest(1);
$empty       = $kanban->getDefaultColumnBackgroundsTest(2);

r(count($backgrounds)) && p() && e('4');
r(ltrim($backgrounds[1], '#')) && p() && e('112233');
r(ltrim($backgrounds[2], '#')) && p() && e('223344');
r(ltrim($backgrounds[3], '#')) && p() && e('334455');
r(ltrim($backgrounds[4], '#')) && p() && e('445566');
r(empty($empty)) && p() && e('1');
