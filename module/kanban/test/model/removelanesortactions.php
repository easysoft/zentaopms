#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->removeLaneSortActions();
timeout=0
cid=73159

- 移除单条泳道的排序动作
 - 结果 @editLaneName
- 清理空的动作列表
 - 结果 @0
- 保留其他动作
 - 结果 @editLaneColor,deleteLane
- 结果中不残留排序动作
 - 结果 @0
- 空泳道组返回空
 - 结果 @0

*/
$kanban = new kanbanModelTest();

$laneGroup = array(
    1 => array(
        array('id' => 1, 'actionList' => array('editLaneName', 'sortLane')),
        array('id' => 2, 'actionList' => array('sortLane'))
    ),
    2 => array(
        array('id' => 3, 'actionList' => array('editLaneColor', 'sortLane', 'deleteLane'))
    )
);

$result = $kanban->removeLaneSortActionsTest($laneGroup);
r(implode(',', $result[1][0]['actionList'])) && p() && e('editLaneName');
r(isset($result[1][1]['actionList'])) && p() && e('0');
r(implode(',', $result[2][0]['actionList'])) && p() && e('editLaneColor,deleteLane');
r(substr_count(json_encode($result), 'sortLane')) && p() && e('0');
r(count($kanban->removeLaneSortActionsTest(array()))) && p() && e('0');
