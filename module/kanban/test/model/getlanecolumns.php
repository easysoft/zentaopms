#!/usr/bin/env php
<?php

/**

title=测试 kanbanModel::getLaneColumns();
timeout=0
cid=0

- 开启在制品数量限制时过滤掉卡片数已达上限的看板列 @1,2,3,4,7
- 返回的看板列中包含不限量的列和子列 @待处理,开发中,测试中,已发布,开发子列
- 卡片在当前列时该列不可选 @1,2,3,4,7
- 卡片在子列时该子列不可选 @1,2,3,4,7
- 卡片不在泳道内的任何单元格中时不过滤任何列 @1,2,3,4,7
- 未开启在制品数量限制时返回分组下的全部列 @9,10,11
- 未开启在制品数量限制时仅过滤卡片所在的列 @9,10,11
- 泳道分组下没有看板列时返回空 @0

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

$regionTable = zenData('kanbanregion');
$regionTable->id->range('1,2');
$regionTable->kanban->range('1,2');
$regionTable->space->range('1');
$regionTable->name->range('区域1,区域2');
$regionTable->deleted->range('0');
$regionTable->gen(2);

$columnTable = zenData('kanbancolumn');
$columnTable->id->range('1-11');
$columnTable->parent->range('0{5},`-1`,2,0{4}');
$columnTable->region->range('1{8},2{3}');
$columnTable->group->range('1{7},2,3{3}');
$columnTable->name->range('待处理,开发中,测试中,已发布,已删除列,已归档列,开发子列,其他分组列,待处理,开发中,测试中');
$columnTable->limit->range('`-1`,3,2,1,2{4},`-1`,2,3');
$columnTable->color->range('#333');
$columnTable->deleted->range('0{4},1,0{6}');
$columnTable->gen(11);

$cellTable = zenData('kanbancell');
$cellTable->kanban->range('1{7},2{3}');
$cellTable->lane->range('10{6},11,20{3}');
$cellTable->column->range('1,2,3,4,7,2,2,9,10,11');
$cellTable->type->range('common{5},story,common{4}');
$cellTable->cards->range('`,101,102,103,`,`,201,202,`,`,301,302,`,`,401,402,403,`,`,701,`,`,501,502,503,`,`,601,602,603,`,`,901,902,903,`,`,910,911,`,`,920,921,922,`');
$cellTable->gen(10);

// 3. 用户登录（选择合适角色）
su('admin');

// 4. 创建测试实例（变量名与模块名一致）
$kanban = new kanbanModelTest();

// 5. 强制要求：必须包含至少5个测试步骤
r(implode(',', array_keys($kanban->getLaneColumnsTest(10, 1, 1, 0))))           && p() && e('1,2,3,4,7');                            // 开启在制品数量限制时过滤掉卡片数已达上限的看板列
r(implode(',', array_column($kanban->getLaneColumnsTest(10, 1, 1, 0), 'name'))) && p() && e('待处理,开发中,测试中,已发布,开发子列'); // 返回的看板列中包含不限量的列和子列
r(implode(',', array_keys($kanban->getLaneColumnsTest(10, 1, 1, 101))))         && p() && e('1,2,3,4,7');                            // 卡片在当前列时该列不可选
r(implode(',', array_keys($kanban->getLaneColumnsTest(10, 1, 1, 701))))         && p() && e('1,2,3,4,7');                            // 卡片在子列时该子列不可选
r(implode(',', array_keys($kanban->getLaneColumnsTest(10, 1, 1, 999))))         && p() && e('1,2,3,4,7');                            // 卡片不在泳道内的任何单元格中时不过滤任何列
r(implode(',', array_keys($kanban->getLaneColumnsTest(20, 2, 3, 0))))           && p() && e('9,10,11');                              // 未开启在制品数量限制时返回分组下的全部列
r(implode(',', array_keys($kanban->getLaneColumnsTest(20, 2, 3, 910))))         && p() && e('9,10,11');                              // 未开启在制品数量限制时仅过滤卡片所在的列
r(count($kanban->getLaneColumnsTest(30, 1, 5, 0)))                              && p() && e('0');                                    // 泳道分组下没有看板列时返回空
