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
- 第1列背景色 @dbd3e9
- 第2列背景色 @e7e5d0
- 第3列背景色 @cbe1ec
- 第4列背景色 @f3ddd8
- 第16个索引循环取色 @dbd3e9
- 第15个索引取色 @c9c9ca

*/

$kanban = new kanbanModelTest();

$columns = $kanban->createDefaultColumnsWithBackgroundTest(2, 2);
r(count($columns)) && p() && e('4');
r(ltrim($columns[0]->backgroundColor, '#')) && p() && e('dbd3e9');
r(ltrim($columns[1]->backgroundColor, '#')) && p() && e('e7e5d0');
r(ltrim($columns[2]->backgroundColor, '#')) && p() && e('cbe1ec');
r(ltrim($columns[3]->backgroundColor, '#')) && p() && e('f3ddd8');
r(ltrim($kanban->getDefaultBackgroundColorTest(16), '#')) && p() && e('dbd3e9');
r(ltrim($kanban->getDefaultBackgroundColorTest(15), '#')) && p() && e('c9c9ca');
