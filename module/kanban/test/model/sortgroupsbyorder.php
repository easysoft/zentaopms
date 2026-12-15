#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->sortGroupsByOrder();
timeout=0
cid=73152

- 按区域顺序重排泳道组
 - 结果 @3,1,2
- 完整顺序重排泳道组
 - 结果 @3,1,2
- 顺序中没有的泳道组按默认顺序追加
 - 结果 @2,1,3
- 顺序中的无效 ID 不影响有效顺序
 - 结果 @3,1,2
- 空顺序保持默认顺序
 - 结果 @1,2,3
- 数字索引列表按默认顺序追加
 - 结果 @1,2,3

*/
$kanban = new kanbanModelTest();

$groups = array(1 => (object)array('id' => 1), 2 => (object)array('id' => 2), 3 => (object)array('id' => 3));

$result = $kanban->sortGroupsByOrderTest($groups, array(3, 1));
r(implode(',', array_keys($result))) && p() && e('3,1,2');

$result = $kanban->sortGroupsByOrderTest($groups, array(3, 1, 2));
r(implode(',', array_keys($result))) && p() && e('3,1,2');

$result = $kanban->sortGroupsByOrderTest($groups, array(2));
r(implode(',', array_keys($result))) && p() && e('2,1,3');

$result = $kanban->sortGroupsByOrderTest($groups, array(99, 3));
r(implode(',', array_keys($result))) && p() && e('3,1,2');

$result = $kanban->sortGroupsByOrderTest($groups, array());
r(implode(',', array_keys($result))) && p() && e('1,2,3');

$listGroups = array_values($groups);
$result     = $kanban->sortGroupsByOrderTest($listGroups, array(1));
r(implode(',', array_column($result, 'id'))) && p() && e('1,2,3');
