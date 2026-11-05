#!/usr/bin/env php
<?php

/**

title=测试 docZen::formatTaskListEffort();
timeout=0
cid=0

- 步骤1:小时模式格式化预计、消耗、剩余
 - 第0条的estimate属性 @8h
 - 第0条的consumed属性 @4h
 - 第0条的left属性 @2h
- 步骤2:人天模式8小时预计显示为1d @1d
- 步骤3:人天模式4小时消耗显示为0.5d @0.5d
- 步骤4:零值不转换 @0
- 步骤5:已带单位的值不再转换 @1d
- 步骤6:子任务按人天同步格式化 @2d

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

su('admin');

$docTest = new docZenTest();

function createTask($estimate, $consumed, $left, $children = array())
{
    $task = new stdClass();
    $task->estimate = $estimate;
    $task->consumed = $consumed;
    $task->left     = $left;
    if($children) $task->children = $children;
    return $task;
}

r($docTest->formatTaskListEffortTest(array(createTask(8, 4, 2)), 'hour')) && p('0:estimate,consumed,left') && e('8h,4h,2h'); // 步骤1:小时模式格式化预计、消耗、剩余
r($docTest->formatTaskListEffortTest(array(createTask(8, 4, 0)), 'day')[0]->estimate) && p() && e('1d'); // 步骤2:人天模式8小时预计显示为1d
r($docTest->formatTaskListEffortTest(array(createTask(8, 4, 0)), 'day')[0]->consumed) && p() && e('0.5d'); // 步骤3:人天模式4小时消耗显示为0.5d
r($docTest->formatTaskListEffortTest(array(createTask(0, 0, 0)), 'day')[0]->estimate) && p() && e('0'); // 步骤4:零值不转换
r($docTest->formatTaskListEffortTest(array(createTask('1d', '8h', '2h')), 'day')[0]->estimate) && p() && e('1d'); // 步骤5:已带单位的值不再转换
r($docTest->formatTaskListEffortTest(array(createTask(8, 0, 8, array(createTask(16, 0, 8)))), 'day')[0]->children[0]->estimate) && p() && e('2d'); // 步骤6:子任务按人天同步格式化
