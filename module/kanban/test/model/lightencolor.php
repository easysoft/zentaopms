#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=测试 kanbanModel->lightenColor();
timeout=0
cid=0

- 深色转浅色 @e2e3e5
- 灰色转浅色 @ecedf0
- 蓝色转浅色 @e3e9f9
- 紫色转浅色 @f2e6f9
- 三位颜色转浅色 @ffffff
- 无井号颜色转浅色 @e3e9f9
- 非法长度颜色保持原值 @12345

*/

$kanban = new kanbanModelTest();

r(ltrim($kanban->lightenColorTest('#3C4353'), '#')) && p() && e('e2e3e5');
r(ltrim($kanban->lightenColorTest('#838A9D'), '#')) && p() && e('ecedf0');
r(ltrim($kanban->lightenColorTest('#476BDA'), '#')) && p() && e('e3e9f9');
r(ltrim($kanban->lightenColorTest('#A65BD4'), '#')) && p() && e('f2e6f9');
r(ltrim($kanban->lightenColorTest('#fff'), '#')) && p() && e('ffffff');
r(ltrim($kanban->lightenColorTest('476BDA'), '#')) && p() && e('e3e9f9');
r(ltrim($kanban->lightenColorTest('#12345'), '#')) && p() && e('12345');
