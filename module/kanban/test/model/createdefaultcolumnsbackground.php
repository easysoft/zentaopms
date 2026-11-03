#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

zenData('kanbancolumn')->gen(1);

/**

title=测试 kanbanModel->createDefaultColumns();
timeout=0
cid=0

- 创建带背景色的默认看板列 @4
- 第1列背景色 @f8f4fe
- 第2列背景色 @fcfbee
- 第3列背景色 @fbeefb
- 第4列背景色 @f5fbee
- 第16个索引循环取色 @f8f4fe
- 第15个索引取色 @e2e3e5

*/

$kanban = new kanbanModelTest();

$columns = $kanban->createDefaultColumnsWithBackgroundTest(2, 2);
r(count($columns)) && p() && e('4');
r(ltrim($columns[0]->backgroundColor, '#')) && p() && e('f8f4fe');
r(ltrim($columns[1]->backgroundColor, '#')) && p() && e('fcfbee');
r(ltrim($columns[2]->backgroundColor, '#')) && p() && e('fbeefb');
r(ltrim($columns[3]->backgroundColor, '#')) && p() && e('f5fbee');
r(ltrim($kanban->getDefaultBackgroundColorTest(16), '#')) && p() && e('f8f4fe');
r(ltrim($kanban->getDefaultBackgroundColorTest(15), '#')) && p() && e('e2e3e5');
