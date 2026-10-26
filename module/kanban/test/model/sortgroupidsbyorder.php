#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->sortGroupIDsByOrder();
timeout=0
cid=73153

- 按区域顺序排序泳道组 ID
 - 结果 @3,1,2
- 顺序中没有的 ID 按默认顺序追加
 - 结果 @2,1,3
- 顺序中的无效 ID 不影响有效顺序
 - 结果 @3,1,2
- 完整顺序重排泳道组 ID
 - 结果 @3,1,2
- 空顺序保持默认顺序
 - 结果 @1,2,3

*/
$kanban = new kanbanModelTest();

$result = $kanban->sortGroupIDsByOrderTest(array(1, 2, 3), array(3, 1));
r(implode(',', $result)) && p() && e('3,1,2');

$result = $kanban->sortGroupIDsByOrderTest(array(1, 2, 3), array(2));
r(implode(',', $result)) && p() && e('2,1,3');

$result = $kanban->sortGroupIDsByOrderTest(array(1, 2, 3), array(99, 3));
r(implode(',', $result)) && p() && e('3,1,2');

$result = $kanban->sortGroupIDsByOrderTest(array(1, 2, 3), array(3, 1, 2));
r(implode(',', $result)) && p() && e('3,1,2');

$result = $kanban->sortGroupIDsByOrderTest(array(1, 2, 3), array());
r(implode(',', $result)) && p() && e('1,2,3');
