#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->upgradeExecutionLaneColors();
timeout=0
cid=0

- 执行成功 @1
- 第一个执行第 1 条泳道取第一色 @f8f4fe
- 第一个执行第 2 条泳道取第二色 @fcfbee
- 第二个执行重新从第一色开始 @f8f4fe
- 空间看板泳道不在处理范围 @000000
- 已删除泳道保持不变 @000000

*/

zenData('kanbanlane')->gen(0);

$kanban = new kanbanModelTest();
$dao    = $kanban->instance->dao;

$add = function($data) use ($dao)
{
    $row = (object)$data;
    $dao->insert(TABLE_KANBANLANE)->data($row)->exec();
    return (int)$dao->lastInsertID();
};

$color = function($id) use ($dao)
{
    return (string)$dao->select('color')->from(TABLE_KANBANLANE)->where('id')->eq($id)->fetch('color');
};

$lane1 = $add(array('execution' => 1001, 'region' => 0, 'name' => 'E1', 'order' => 1, 'color' => '#000000'));
$lane2 = $add(array('execution' => 1001, 'region' => 0, 'name' => 'E2', 'order' => 2, 'color' => '#000000'));
$lane3 = $add(array('execution' => 1002, 'region' => 0, 'name' => 'E3', 'order' => 1, 'color' => '#000000'));
$spaceLane = $add(array('execution' => 0, 'region' => 1, 'name' => 'S1', 'order' => 1, 'color' => '#000000'));
$deletedLane = $add(array('execution' => 1001, 'region' => 0, 'name' => 'E4', 'order' => 3, 'color' => '#000000', 'deleted' => 1));

$result = $kanban->upgradeExecutionLaneColorsTest();
$passed = $result === true;

r($passed) && p() && e('1');
r(ltrim($color($lane1), '#')) && p() && e('f8f4fe');
r(ltrim($color($lane2), '#')) && p() && e('fcfbee');
r(ltrim($color($lane3), '#')) && p() && e('f8f4fe');
r(ltrim($color($spaceLane), '#')) && p() && e('000000');
r(ltrim($color($deletedLane), '#')) && p() && e('000000');
