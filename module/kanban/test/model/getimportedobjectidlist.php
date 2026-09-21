#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

$table = zenData('kanbancard');
$table->id->range('1-20');
$table->kanban->range('1-5');
$table->region->range('1-3');
$table->group->range('1-2');
$table->fromID->range('10-29');
$table->fromType->range('program');
$table->deleted->range('0');
$table->gen(20);

/* 泳道中已存在的卡片。The cards existing in the lanes. */
$cellTable = zenData('kanbancell');
$cellTable->id->range('1-5');
$cellTable->kanban->range('1{3},2{2}');
$cellTable->lane->range('1,2,3,1,2');
$cellTable->column->range('1,1,2,1,2');
$cellTable->type->range('common');
$cellTable->cards->range('`,1,6,`,`,11,`,`,16,`,`,2,`,`,7,`');
$cellTable->gen(5);

/**

title=测试 kanbanModel->getImportedObjectIDList();
timeout=0
cid=17690

- 看板1中已导入的项目集ID列表 @10,15,20,25
- 看板1中区域1已导入的项目集ID列表 @10,25
- 看板1中区域2已导入的项目集ID列表 @20
- 看板1中区域3已导入的项目集ID列表 @15
- 看板1中区域4已导入的项目集ID列表 @0
- 看板1中泳道分组1已导入的项目集ID列表 @10,20
- 看板1中泳道分组2已导入的项目集ID列表 @15,25
- 看板1中区域1泳道分组1已导入的项目集ID列表 @10
- 看板1中区域1泳道分组2已导入的项目集ID列表 @25
- 看板1中泳道1已导入的项目集ID列表 @10,15
- 看板1中泳道2已导入的项目集ID列表 @20
- 看板1中泳道3已导入的项目集ID列表 @25
- 看板1中泳道4已导入的项目集ID列表 @10,15,20,25
- 看板1中指定泳道时泳道优先于区域和泳道分组 @10
- 看板2中已导入的项目集ID列表 @11,16,21,26
- 看板2中区域1已导入的项目集ID列表 @16
- 看板2中泳道分组2已导入的项目集ID列表 @11,21
- 看板2中泳道1已导入的项目集ID列表 @11
- 看板2中泳道2已导入的项目集ID列表 @16
- 看板6中已导入的项目集ID列表 @

*/

$kanban = new kanbanModelTest();

r($kanban->getImportedObjectIDListTest(1, 'program'))       && p() && e('10,15,20,25');    // 看板1中已导入的项目集ID列表
r($kanban->getImportedObjectIDListTest(1, 'program', 1))    && p() && e('10,25');          // 看板1中区域1已导入的项目集ID列表
r($kanban->getImportedObjectIDListTest(1, 'program', 2))    && p() && e('20');             // 看板1中区域2已导入的项目集ID列表
r($kanban->getImportedObjectIDListTest(1, 'program', 3))    && p() && e('15');             // 看板1中区域3已导入的项目集ID列表
r($kanban->getImportedObjectIDListTest(1, 'program', 4))    && p() && e('0');              // 看板1中区域4无已导入的项目集
r($kanban->getImportedObjectIDListTest(1, 'program', 0, 1)) && p() && e('10,20');          // 看板1中泳道分组1已导入的项目集ID列表
r($kanban->getImportedObjectIDListTest(1, 'program', 0, 2)) && p() && e('15,25');          // 看板1中泳道分组2已导入的项目集ID列表
r($kanban->getImportedObjectIDListTest(1, 'program', 1, 1)) && p() && e('10');             // 看板1中区域1泳道分组1已导入的项目集ID列表
r($kanban->getImportedObjectIDListTest(1, 'program', 1, 2)) && p() && e('25');             // 看板1中区域1泳道分组2已导入的项目集ID列表
r($kanban->getImportedObjectIDListTest(1, 'program', 0, 0, 1)) && p() && e('10,15');       // 看板1中泳道1已导入的项目集ID列表
r($kanban->getImportedObjectIDListTest(1, 'program', 0, 0, 2)) && p() && e('20');          // 看板1中泳道2已导入的项目集ID列表
r($kanban->getImportedObjectIDListTest(1, 'program', 0, 0, 3)) && p() && e('25');          // 看板1中泳道3已导入的项目集ID列表
r($kanban->getImportedObjectIDListTest(1, 'program', 0, 0, 4)) && p() && e('10,15,20,25'); // 看板1中泳道4没有卡片
r($kanban->getImportedObjectIDListTest(1, 'program', 1, 1, 1)) && p() && e('10');          // 指定泳道时以泳道的卡片为准
r($kanban->getImportedObjectIDListTest(2, 'program'))       && p() && e('11,16,21,26');    // 看板2中已导入的项目集ID列表
r($kanban->getImportedObjectIDListTest(2, 'program', 1))    && p() && e('16');             // 看板2中区域1已导入的项目集ID列表
r($kanban->getImportedObjectIDListTest(2, 'program', 0, 2)) && p() && e('11,21');          // 看板2中泳道分组2已导入的项目集ID列表
r($kanban->getImportedObjectIDListTest(2, 'program', 0, 0, 1)) && p() && e('11');          // 看板2中泳道1已导入的项目集ID列表
r($kanban->getImportedObjectIDListTest(2, 'program', 0, 0, 2)) && p() && e('16');          // 看板2中泳道2已导入的项目集ID列表
r($kanban->getImportedObjectIDListTest(6, 'program'))       && p() && e('0');              // 看板6中无已导入的项目集
