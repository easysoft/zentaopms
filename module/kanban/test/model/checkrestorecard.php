#!/usr/bin/env php
<?php

/**

title=测试 kanbanModel::checkRestoreCard();
timeout=0
cid=0

- 卡片所在列在制品已达上限时不允许还原 @该列在制品已达上限 3 个，请先移出部分卡片，或调整在制品限制后再试。
- 卡片数刚好达到上限时不允许还原 @该列在制品已达上限 2 个，请先移出部分卡片，或调整在制品限制后再试。
- 卡片数未达到上限时允许还原 @1
- 已归档和已删除的卡片不计入在制品数量 @1
- 不限制在制品数量的列允许还原 @1
- 未开启在制品数量限制的看板允许还原 @1
- 卡片所属看板不存在时不做在制品数量校验 @1
- 单元格所在的列不存在时不做在制品数量校验 @1
- 卡片不在普通类型单元格中时不做在制品数量校验 @1
- 卡片不在任何单元格中时不做在制品数量校验 @1
- 卡片不存在时不做在制品数量校验 @1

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
$columnTable->id->range('1-5');
$columnTable->parent->range('0');
$columnTable->region->range('1');
$columnTable->group->range('1');
$columnTable->name->range('已满列,未满列,含归档已删除卡片列,不限量列,刚好达到上限列');
$columnTable->limit->range('3,3,2,`-1`,2');
$columnTable->deleted->range('0');
$columnTable->gen(5);

/* 看板1中的有效卡片101、102、103、201、301、401、402、403、501、502，已归档卡片104、204、302、304、404、504、994、995、996，已删除卡片303，看板2中的已归档卡片601，看板不存在（99）的已归档卡片701。 */
$cardTable = zenData('kanbancard');
$cardTable->id->range('101,102,103,201,301,401,402,403,501,502,104,204,302,304,404,504,994,995,996,303,601,701');
$cardTable->kanban->range('1{20},2,99');
$cardTable->archived->range('0{10},1{9},0,1,1');
$cardTable->deleted->range('0{19},1,0{2}');
$cardTable->gen(22);

$cellTable = zenData('kanbancell');
$cellTable->kanban->range('1{7}');
$cellTable->lane->range('1,1,2,1,1,1,1');
$cellTable->column->range('1,2,2,3,4,5,99');
$cellTable->type->range('common,common,story,common{4}');
$cellTable->cards->range('`,101,102,103,104,`,`,201,204,`,`,996,`,`,301,302,303,304,`,`,401,402,403,404,`,`,501,502,504,`,`,994,`');
$cellTable->gen(7);

// 3. 用户登录（选择合适角色）
su('admin');

// 4. 创建测试实例（变量名与模块名一致）
$kanban = new kanbanModelTest();

// 5. 强制要求：必须包含至少5个测试步骤
r($kanban->checkRestoreCardTest(104)) && p('0') && e('该列在制品已达上限 3 个，请先移出部分卡片，或调整在制品限制后再试。'); // 卡片所在列在制品已达上限时不允许还原
r($kanban->checkRestoreCardTest(504)) && p('0') && e('该列在制品已达上限 2 个，请先移出部分卡片，或调整在制品限制后再试。'); // 卡片数刚好达到上限时不允许还原
r($kanban->checkRestoreCardTest(204)) && p()    && e(1); // 卡片数未达到上限时允许还原
r($kanban->checkRestoreCardTest(304)) && p()    && e(1); // 已归档和已删除的卡片不计入在制品数量
r($kanban->checkRestoreCardTest(404)) && p()    && e(1); // 不限制在制品数量的列允许还原
r($kanban->checkRestoreCardTest(601)) && p()    && e(1); // 未开启在制品数量限制的看板允许还原
r($kanban->checkRestoreCardTest(701)) && p()    && e(1); // 卡片所属看板不存在时不做在制品数量校验
r($kanban->checkRestoreCardTest(994)) && p()    && e(1); // 单元格所在的列不存在时不做在制品数量校验
r($kanban->checkRestoreCardTest(996)) && p()    && e(1); // 卡片不在普通类型单元格中时不做在制品数量校验
r($kanban->checkRestoreCardTest(995)) && p()    && e(1); // 卡片不在任何单元格中时不做在制品数量校验
r($kanban->checkRestoreCardTest(999)) && p()    && e(1); // 卡片不存在时不做在制品数量校验
