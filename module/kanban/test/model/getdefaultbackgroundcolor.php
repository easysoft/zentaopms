#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->getDefaultBackgroundColor();
timeout=0
cid=0

- 第1个颜色 @f8f4fe
- 第2个颜色 @fcfbee
- 第16个颜色 @e2e3e5
- 第17个颜色循环 @f8f4fe
- 第32个颜色循环 @e2e3e5

*/

$kanban = new kanbanModelTest();

r(ltrim($kanban->getDefaultBackgroundColorTest(0), '#')) && p() && e('f8f4fe');
r(ltrim($kanban->getDefaultBackgroundColorTest(1), '#')) && p() && e('fcfbee');
r(ltrim($kanban->getDefaultBackgroundColorTest(15), '#')) && p() && e('e2e3e5');
r(ltrim($kanban->getDefaultBackgroundColorTest(16), '#')) && p() && e('f8f4fe');
r(ltrim($kanban->getDefaultBackgroundColorTest(31), '#')) && p() && e('e2e3e5');
