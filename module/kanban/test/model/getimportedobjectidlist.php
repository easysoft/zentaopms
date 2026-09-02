#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

$table = zenData('kanbancard');
$table->id->range('1-20');
$table->kanban->range('1-5');
$table->fromID->range('10-29');
$table->fromType->range('program');
$table->deleted->range('0');
$table->gen(20);

/**

title=测试 kanbanModel->getImportedObjectIDList();
timeout=0
cid=17690

- 看板1中已导入的项目集ID列表 @10,15,20,25
- 看板2中已导入的项目集ID列表 @11,16,21,26
- 看板6中已导入的项目集ID列表 @

*/

$kanban = new kanbanModelTest();

r($kanban->getImportedObjectIDListTest(1, 'program')) && p() && e('10,15,20,25'); // 看板1中已导入的项目集ID列表
r($kanban->getImportedObjectIDListTest(2, 'program')) && p() && e('11,16,21,26'); // 看板2中已导入的项目集ID列表
r($kanban->getImportedObjectIDListTest(6, 'program')) && p() && e('0');           // 看板6中无已导入的项目集
