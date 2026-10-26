#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->addLaneSortActions();
timeout=0
cid=73161

- 为没有动作的泳道添加排序动作
 - 结果 @sortLane
- 保留已有动作并追加排序动作
 - 结果 @editLaneName,sortLane
- 已有排序动作时不重复添加
 - 结果 @1
- 每个可见泳道都包含排序动作
 - 结果 @3
- 空泳道组返回空
 - 结果 @0

*/
$kanban = new kanbanModelTest();

$groups = array(
    1 => (object)array('id' => 1),
    2 => (object)array('id' => 2),
    3 => (object)array('id' => 3)
);
$laneGroup = array(
    1 => array(array('id' => 1)),
    2 => array(array('id' => 2, 'actionList' => array('editLaneName'))),
    3 => array(array('id' => 3, 'actionList' => array('sortLane')))
);

$result = $kanban->addLaneSortActionsTest($laneGroup, $groups);
r(implode(',', $result[1][0]['actionList'])) && p() && e('sortLane');
r(implode(',', $result[2][0]['actionList'])) && p() && e('editLaneName,sortLane');
r(count($result[3][0]['actionList'])) && p() && e('1');
r(substr_count(json_encode($result), 'sortLane')) && p() && e('3');
r(count($kanban->addLaneSortActionsTest(array(), $groups))) && p() && e('0');
