#!/usr/bin/env php
<?php

/**

title=测试 kanbanModel::getColumnCardCount();
timeout=0
cid=0

- 统计列上所有泳道的有效卡片数量 @3
- 已归档和已删除的卡片不计入数量 @1
- 不存在的卡片不计入数量且多泳道重复的卡片只计算一次 @2
- 只有已归档卡片的列返回0 @0
- 只有已删除卡片的列返回0 @0
- 来源数据已删除或来源不存在的导入卡片不计入数量 @2
- 来源数据有效的导入卡片计入数量 @1
- 其他看板的卡片不计入数量 @0
- 没有单元格的列返回0 @0
- 不存在的列返回0 @0

*/

// 1. 导入依赖（路径固定，不可修改）
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

// 2. zendata数据准备（根据需要配置）
$kanbanTable = zenData('kanban');
$kanbanTable->id->range('1,2');
$kanbanTable->space->range('1');
$kanbanTable->name->range('看板1,看板2');
$kanbanTable->deleted->range('0');
$kanbanTable->gen(2);

$columnTable = zenData('kanbancolumn');
$columnTable->id->range('1-9');
$columnTable->parent->range('0');
$columnTable->region->range('1');
$columnTable->group->range('1');
$columnTable->name->range('待处理,进行中,多泳道列,含归档卡片列,含删除卡片列,含其他看板卡片列,空列,含来源删除导入卡片列,含来源有效导入卡片列');
$columnTable->deleted->range('0');
$columnTable->gen(9);

/* 看板1中有效、已归档、已删除和导入的卡片。 */
$cardTable = zenData('kanbancard');
$cardTable->id->range('101,102,103,201,301,302,601,602,104,202,701,702,703,704');
$cardTable->kanban->range('1');
$cardTable->fromID->range('0{10},1,2,3,999');
$cardTable->fromType->range('[]{10},story{2},task,story');
$cardTable->archived->range('0{8},1,0{5}');
$cardTable->deleted->range('0{9},1,0{4}');
$cardTable->gen(14);

/* 看板2中的卡片。 */
$otherCardTable = zenData('kanbancard');
$otherCardTable->id->range('401');
$otherCardTable->kanban->range('2');
$otherCardTable->archived->range('0');
$otherCardTable->deleted->range('0');
$otherCardTable->gen(1);

/* 导入卡片的来源数据：需求 1 有效、需求 2 已删除、任务 3 有效，需求 999 不存在。 */
$storyTable = zenData('story');
$storyTable->id->range('1,2');
$storyTable->deleted->range('0,1');
$storyTable->gen(2);

$taskTable = zenData('task');
$taskTable->id->range('3');
$taskTable->deleted->range('0');
$taskTable->gen(1);

$cellTable = zenData('kanbancell');
$cellTable->kanban->range('1{11}');
$cellTable->lane->range('1,2,3,1,1,2,1,1,1,1,2');
$cellTable->column->range('1,1,1,2,3,3,4,5,6,8,9');
$cellTable->type->range('common{2},story,common{8}');
$cellTable->cards->range('`,101,102,`,`,103,`,`,601,602,`,`,201,202,104,`,`,301,302,999,`,`,301,`,`,104,`,`,202,`,`,401,`,`,701,702,703,704,`,`,701,`');
$cellTable->gen(11);

// 3. 用户登录（选择合适角色）
su('admin');

// 4. 创建测试实例（变量名与模块名一致）
$kanban = new kanbanModelTest();

// 5. 强制要求：必须包含至少5个测试步骤
r($kanban->getColumnCardCountTest(1, 1))  && p() && e(3); // 统计列上所有泳道的有效卡片数量
r($kanban->getColumnCardCountTest(1, 2))  && p() && e(1); // 已归档和已删除的卡片不计入数量
r($kanban->getColumnCardCountTest(1, 3))  && p() && e(2); // 不存在的卡片不计入数量且多泳道重复的卡片只计算一次
r($kanban->getColumnCardCountTest(1, 4))  && p() && e(0); // 只有已归档卡片的列返回0
r($kanban->getColumnCardCountTest(1, 5))  && p() && e(0); // 只有已删除卡片的列返回0
r($kanban->getColumnCardCountTest(1, 8))  && p() && e(2); // 来源数据已删除或来源不存在的导入卡片不计入数量
r($kanban->getColumnCardCountTest(1, 9))  && p() && e(1); // 来源数据有效的导入卡片计入数量
r($kanban->getColumnCardCountTest(1, 6))  && p() && e(0); // 其他看板的卡片不计入数量
r($kanban->getColumnCardCountTest(1, 7))  && p() && e(0); // 没有单元格的列返回0
r($kanban->getColumnCardCountTest(1, 99)) && p() && e(0); // 不存在的列返回0
