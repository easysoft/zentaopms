#!/usr/bin/env php
<?php
/**

title=测试 kanbanModel::getCardPreAndNext();
timeout=0
cid=0

- 同一单元格内连续跳过导入卡片和已删除卡片，卡片1的下一张为卡片3
 - 属性pre @0
 - 属性next @3
- 卡片3的上一张为卡片1，已到单元格末位取不到下一张
 - 属性pre @1
 - 属性next @0
- 同泳道相邻列的单元格内独立排序，卡片5的下一张为卡片7而不跨列
 - 属性pre @0
 - 属性next @7
- 卡片7的上一张为卡片5，已到单元格末位取不到下一张
 - 属性pre @5
 - 属性next @0
- 导入卡片本身不参与切换
 - 属性pre @0
 - 属性next @0
- 已删除卡片不参与切换
 - 属性pre @0
 - 属性next @0
- 已归档卡片不参与切换
 - 属性pre @0
 - 属性next @0
- 另一条泳道的单元格内独立排序，卡片8的下一张为卡片9
 - 属性pre @0
 - 属性next @9
- 卡片9的上一张为卡片8，已到单元格末位取不到下一张
 - 属性pre @8
 - 属性next @0
- 不在任何单元格内的卡片取不到相邻卡片
 - 属性pre @0
 - 属性next @0
- 卡片不属于该看板，取不到相邻卡片
 - 属性pre @0
 - 属性next @0
- 卡片group与泳道group不一致时仍按单元格顺序切换，卡片11的下一张为卡片12
 - 属性pre @0
 - 属性next @12
- 卡片12的上一张为卡片11，已到单元格末位取不到下一张
 - 属性pre @11
 - 属性next @0
- 卡片不存在时取不到相邻卡片
 - 属性pre @0
 - 属性next @0
- 单元格内只有一张可切换卡片时取不到相邻卡片
 - 属性pre @0
 - 属性next @0

*/

// 1. 导入依赖（路径固定，不可修改）
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

// 2. zendata数据准备（根据需要配置）
$lane = zenData('kanbanlane');
$lane->id->range('11,12');
$lane->group->range('1,2');
$lane->gen(2);

$card = zenData('kanbancard');
$card->id->range('1-14');
$card->kanban->range('101{12},102,101');
$card->group->range('1{7},2{2},1,99{2},1{2}');
$card->fromID->range('0,201,0{12}');
$card->deleted->range('0{3},1,0{10}');
$card->archived->range('0{5},1,0{8}');
$card->gen(14);

$cell = zenData('kanbancell');
$cell->id->range('1-5');
$cell->kanban->range('101{5}');
$cell->lane->range('11,11,12,12,11');
$cell->column->range('1,2,1,2,3');
$cell->type->range('common');
$cell->cards->range('`,1,2,4,3,`,`,5,6,7,`,`,8,9,`,`,11,12,`,`,14,`');
$cell->gen(5);

// 3. 用户登录（选择合适角色）
su('admin');

// 4. 创建测试实例（变量名与模块名一致）
$kanban = new kanbanModelTest();

// 5. 强制要求：必须包含至少5个测试步骤
r($kanban->getCardPreAndNextTest(1))   && p('pre,next') && e('0,3');  // 同一单元格内连续跳过导入卡片和已删除卡片，卡片1的下一张为卡片3
r($kanban->getCardPreAndNextTest(3))   && p('pre,next') && e('1,0');  // 卡片3的上一张为卡片1，已到单元格末位取不到下一张
r($kanban->getCardPreAndNextTest(5))   && p('pre,next') && e('0,7');  // 同泳道相邻列的单元格内独立排序，卡片5的下一张为卡片7而不跨列
r($kanban->getCardPreAndNextTest(7))   && p('pre,next') && e('5,0');  // 卡片7的上一张为卡片5，已到单元格末位取不到下一张
r($kanban->getCardPreAndNextTest(2))   && p('pre,next') && e('0,0');  // 导入卡片本身不参与切换
r($kanban->getCardPreAndNextTest(4))   && p('pre,next') && e('0,0');  // 已删除卡片不参与切换
r($kanban->getCardPreAndNextTest(6))   && p('pre,next') && e('0,0');  // 已归档卡片不参与切换
r($kanban->getCardPreAndNextTest(8))   && p('pre,next') && e('0,9');  // 另一条泳道的单元格内独立排序，卡片8的下一张为卡片9
r($kanban->getCardPreAndNextTest(9))   && p('pre,next') && e('8,0');  // 卡片9的上一张为卡片8，已到单元格末位取不到下一张
r($kanban->getCardPreAndNextTest(10))  && p('pre,next') && e('0,0');  // 不在任何单元格内的卡片取不到相邻卡片
r($kanban->getCardPreAndNextTest(13))  && p('pre,next') && e('0,0');  // 卡片不属于该看板，取不到相邻卡片
r($kanban->getCardPreAndNextTest(11))  && p('pre,next') && e('0,12'); // 卡片group与泳道group不一致时仍按单元格顺序切换，卡片11的下一张为卡片12
r($kanban->getCardPreAndNextTest(12))  && p('pre,next') && e('11,0'); // 卡片12的上一张为卡片11，已到单元格末位取不到下一张
r($kanban->getCardPreAndNextTest(999)) && p('pre,next') && e('0,0');  // 卡片不存在时取不到相邻卡片
r($kanban->getCardPreAndNextTest(14))  && p('pre,next') && e('0,0');  // 单元格内只有一张可切换卡片时取不到相邻卡片
