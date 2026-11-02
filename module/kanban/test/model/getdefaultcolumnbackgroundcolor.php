#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->getDefaultColumnBackgroundColor();
timeout=0
cid=0

- 第1个颜色 @e2e3e5
- 第2个颜色 @ecedf0
- 第16个颜色 @f8f4fe
- 第17个颜色循环 @e2e3e5
- 第32个颜色循环 @f8f4fe

*/

$kanban = new kanbanModelTest();

r(ltrim($kanban->getDefaultColumnBackgroundColorTest(0), '#')) && p() && e('e2e3e5');
r(ltrim($kanban->getDefaultColumnBackgroundColorTest(1), '#')) && p() && e('ecedf0');
r(ltrim($kanban->getDefaultColumnBackgroundColorTest(15), '#')) && p() && e('f8f4fe');
r(ltrim($kanban->getDefaultColumnBackgroundColorTest(16), '#')) && p() && e('e2e3e5');
r(ltrim($kanban->getDefaultColumnBackgroundColorTest(31), '#')) && p() && e('f8f4fe');
