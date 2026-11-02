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
- 第1列背景色 @e2e3e5
- 第2列背景色 @ecedf0
- 第3列背景色 @e3e9f9
- 第4列背景色 @f2e6f9
- 第16个索引循环取色 @e2e3e5
- 第15个索引取色 @f8f4fe

*/

$kanban = new kanbanModelTest();

$columns = $kanban->createDefaultColumnsWithBackgroundTest(2, 2);
r(count($columns)) && p() && e('4');
r(ltrim($columns[0]->backgroundColor, '#')) && p() && e('e2e3e5');
r(ltrim($columns[1]->backgroundColor, '#')) && p() && e('ecedf0');
r(ltrim($columns[2]->backgroundColor, '#')) && p() && e('e3e9f9');
r(ltrim($columns[3]->backgroundColor, '#')) && p() && e('f2e6f9');
r(ltrim($kanban->getDefaultColumnBackgroundColorTest(16), '#')) && p() && e('e2e3e5');
r(ltrim($kanban->getDefaultColumnBackgroundColorTest(15), '#')) && p() && e('f8f4fe');
