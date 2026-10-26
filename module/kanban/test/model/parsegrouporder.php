#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->parseGroupOrder();
timeout=0
cid=73158

- 解析正常顺序
 - 结果 @12,8,9
- 过滤重复的泳道组 ID
 - 结果 @8,12
- 过滤无效的泳道组 ID
 - 结果 @12
- 空字符串返回空
 - 结果 @0
- 过滤首尾逗号
 - 结果 @12,8

*/
$kanban = new kanbanModelTest();

$result = $kanban->parseGroupOrderTest('12,8,9');
r(implode(',', $result)) && p() && e('12,8,9');

$result = $kanban->parseGroupOrderTest('8,8,12');
r(implode(',', $result)) && p() && e('8,12');

$result = $kanban->parseGroupOrderTest('0,12');
r(implode(',', $result)) && p() && e('12');

r(count($kanban->parseGroupOrderTest(''))) && p() && e('0');

$result = $kanban->parseGroupOrderTest(',12,8,');
r(implode(',', $result)) && p() && e('12,8');
