#!/usr/bin/env php
<?php
/**

title=测试 kanbanModel::checkWIPLimit();
timeout=0
cid=0

- 目标列没有任何卡片时允许添加卡片 @1
- 卡片数未达到上限时允许添加卡片 @1
- 卡片数刚好达到上限时允许添加卡片 @1
- 卡片数超过上限时返回错误提示 @该列在制品已达上限 3 个，不能再放入卡片，请先移出部分卡片，或调整在制品限制后再试。
- 一次添加多张卡片超过上限时返回错误提示 @该列在制品上限为 3 个，本次创建后将超出上限，最多还可以放入 2 个卡片，请减少 1 个后再保存。
- 不限制在制品数量的列允许添加卡片 @1
- 已删除的看板列不做在制品数量校验 @1
- 不存在的看板列不做在制品数量校验 @1
- 未开启在制品数量限制的看板不做校验 @1
- 添加数量为0时不做校验 @1
- 已归档的卡片不计入在制品数量 @1
- 已删除的卡片不计入在制品数量 @1
- 单元格中不存在的卡片不计入在制品数量 @1

*/

// 1. 导入依赖（路径固定，不可修改）
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

// 2. zendata数据准备（根据需要配置）
$kanbanTable = zenData('kanban');
$kanbanTable->id->range('1,2');
$kanbanTable->space->range('1');
$kanbanTable->name->range('看板1,看板2');
$kanbanTable->limitWIP->range('1,0');
$kanbanTable->deleted->range('0');
$kanbanTable->gen(2);

$columnTable = zenData('kanbancolumn');
$columnTable->id->range('1-10');
$columnTable->parent->range('0');
$columnTable->region->range('1');
$columnTable->group->range('1');
$columnTable->name->range('待处理,进行中,已完成,已验收,不限量列,已删除列,空列,含归档卡片列,含删除卡片列,含无效卡片列');
$columnTable->limit->range('5,5,3,3,`-1`,1,2,2,2,2');
$columnTable->deleted->range('0{5},1,0{4}');
$columnTable->gen(10);

/* 有效的看板卡片。 */
$cardTable = zenData('kanbancard');
$cardTable->id->range('101,102,103,201,202,203,301,302,303,401,501,502,503,504,601,602,801,803,805');
$cardTable->kanban->range('1');
$cardTable->archived->range('0');
$cardTable->deleted->range('0');
$cardTable->gen(19);

/* 已归档的看板卡片。 */
$archivedCard = zenData('kanbancard');
$archivedCard->id->range('802');
$archivedCard->kanban->range('1');
$archivedCard->archived->range('1');
$archivedCard->deleted->range('0');
$archivedCard->gen(1);

/* 已删除的看板卡片。 */
$deletedCard = zenData('kanbancard');
$deletedCard->id->range('804');
$deletedCard->kanban->range('1');
$deletedCard->archived->range('0');
$deletedCard->deleted->range('1');
$deletedCard->gen(1);

$cellTable = zenData('kanbancell');
$cellTable->kanban->range('1{13}');
$cellTable->lane->range('1,2,1,3,1,1,2,1,1,1,1,1,1');
$cellTable->column->range('1,1,2,2,2,3,3,4,5,6,8,9,10');
$cellTable->type->range('common{4},story,common{8}');
$cellTable->cards->range('`,101,102,`,`,103,`,`,201,202,203,`,`,201,,201,`,`,999,`,`,301,302,`,`,303,`,`,401,`,`,501,502,503,504,`,`,601,602,`,`,801,802,`,`,803,804,`,`,805,808,`');
$cellTable->gen(13);

// 3. 用户登录（选择合适角色）
su('admin');

// 4. 创建测试实例（变量名与模块名一致）
$kanban = new kanbanModelTest();

// 5. 强制要求：必须包含至少5个测试步骤
r($kanban->checkWIPLimitTest(1, 7, 1))  && p()    && e(1);                                                                                             // 目标列没有任何卡片时允许添加卡片
r($kanban->checkWIPLimitTest(1, 1, 1))  && p()    && e(1);                                                                                             // 卡片数未达到上限时允许添加卡片
r($kanban->checkWIPLimitTest(1, 2, 1))  && p()    && e(1);                                                                                             // 卡片数刚好达到上限时允许添加卡片
r($kanban->checkWIPLimitTest(1, 3, 1))  && p('0') && e('该列在制品已达上限 3 个，不能再放入卡片，请先移出部分卡片，或调整在制品限制后再试。');         // 卡片数超过上限时返回错误提示
r($kanban->checkWIPLimitTest(1, 4, 3))  && p('0') && e('该列在制品上限为 3 个，本次创建后将超出上限，最多还可以放入 2 个卡片，请减少 1 个后再保存。'); // 一次添加多张卡片超过上限时返回错误提示
r($kanban->checkWIPLimitTest(1, 5, 1))  && p()    && e(1);                                                                                             // 不限制在制品数量的列允许添加卡片
r($kanban->checkWIPLimitTest(1, 6, 1))  && p()    && e(1);                                                                                             // 已删除的看板列不做在制品数量校验
r($kanban->checkWIPLimitTest(1, 99, 1)) && p()    && e(1);                                                                                             // 不存在的看板列不做在制品数量校验
r($kanban->checkWIPLimitTest(2, 3, 5))  && p()    && e(1);                                                                                             // 未开启在制品数量限制的看板不做校验
r($kanban->checkWIPLimitTest(1, 3, 0))  && p()    && e(1);                                                                                             // 添加数量为0时不做校验
r($kanban->checkWIPLimitTest(1, 8, 1))  && p()    && e(1);                                                                                             // 已归档的卡片不计入在制品数量
r($kanban->checkWIPLimitTest(1, 9, 1))  && p()    && e(1);                                                                                             // 已删除的卡片不计入在制品数量
r($kanban->checkWIPLimitTest(1, 10, 1)) && p()    && e(1);                                                                                             // 单元格中不存在的卡片不计入在制品数量
