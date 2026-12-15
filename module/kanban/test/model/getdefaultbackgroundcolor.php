#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->getDefaultBackgroundColor();
timeout=0
cid=0

- 第1个颜色 @dbd3e9
- 第2个颜色 @e7e5d0
- 第16个颜色 @c9c9ca
- 第17个颜色循环 @dbd3e9
- 第32个颜色循环 @c9c9ca

*/

$kanban = new kanbanModelTest();

r(ltrim($kanban->getDefaultBackgroundColorTest(0), '#')) && p() && e('dbd3e9');
r(ltrim($kanban->getDefaultBackgroundColorTest(1), '#')) && p() && e('e7e5d0');
r(ltrim($kanban->getDefaultBackgroundColorTest(15), '#')) && p() && e('c9c9ca');
r(ltrim($kanban->getDefaultBackgroundColorTest(16), '#')) && p() && e('dbd3e9');
r(ltrim($kanban->getDefaultBackgroundColorTest(31), '#')) && p() && e('c9c9ca');
