#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->updateColorsByIDList();
timeout=0
cid=0

- 执行成功 @1
- 第一列更新为 112233 @112233
- 第二列更新为 112233 @112233
- 第三列更新为 445566 @445566
- 未传入的第四列保持不变 @000000

*/

zenData('kanbancolumn')->gen(0);

$kanban = new kanbanModelTest();
$dao    = $kanban->instance->dao;

$add = function($data) use ($dao)
{
    $row = (object)$data;
    $dao->insert(TABLE_KANBANCOLUMN)->data($row)->exec();
    return (int)$dao->lastInsertID();
};

$color = function($id) use ($dao)
{
    return (string)$dao->select('backgroundColor')->from(TABLE_KANBANCOLUMN)->where('id')->eq($id)->fetch('backgroundColor');
};

$column1 = $add(array('region' => 0, 'name' => 'c1', 'order' => 1, 'color' => '#333', 'backgroundColor' => '#000000', 'limit' => -1));
$column2 = $add(array('region' => 0, 'name' => 'c2', 'order' => 2, 'color' => '#333', 'backgroundColor' => '#000000', 'limit' => -1));
$column3 = $add(array('region' => 0, 'name' => 'c3', 'order' => 3, 'color' => '#333', 'backgroundColor' => '#000000', 'limit' => -1));
$column4 = $add(array('region' => 0, 'name' => 'c4', 'order' => 4, 'color' => '#333', 'backgroundColor' => '#000000', 'limit' => -1));

$result = $kanban->updateColorsByIDListTest(TABLE_KANBANCOLUMN, 'backgroundColor', array('#112233' => array($column1, $column2), '#445566' => array($column3)));
$passed = $result === true;

r($passed) && p() && e('1');
r(ltrim($color($column1), '#')) && p() && e('112233');
r(ltrim($color($column2), '#')) && p() && e('112233');
r(ltrim($color($column3), '#')) && p() && e('445566');
r(ltrim($color($column4), '#')) && p() && e('000000');
