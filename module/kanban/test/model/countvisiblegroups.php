#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->countVisibleGroups();
timeout=0
cid=73160

- 统计有泳道的分组
 - 结果 @2
- 只统计指定分组
 - 结果 @1
- 没有泳道时返回 0
 - 结果 @0
- 分组列表为空时返回 0
 - 结果 @0
- 分组和泳道都为空时返回 0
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
    3 => array(array('id' => 3))
);

r($kanban->countVisibleGroupsTest($groups, $laneGroup)) && p() && e('2');
r($kanban->countVisibleGroupsTest(array($groups[1]), $laneGroup)) && p() && e('1');
r($kanban->countVisibleGroupsTest($groups, array())) && p() && e('0');
r($kanban->countVisibleGroupsTest(array(), $laneGroup)) && p() && e('0');
r($kanban->countVisibleGroupsTest(array(), array())) && p() && e('0');
