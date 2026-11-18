#!/usr/bin/env php
<?php
/**

title=测试 kanbanModel::getValidCardIDList();
timeout=0
cid=0

- 自建卡片和来源有效的导入卡片均返回 @101,201,203
- 已删除和已归档的卡片不返回 @0
- 来源已删除、来源不存在的导入卡片不返回，未知来源类型按有效处理 @205
- 重复的卡片 ID 只返回一次 @101,201
- 指定看板时其他看板的卡片不返回 @101
- 不指定看板时返回所有看板中的有效卡片 @101,301
- 传入空数组返回空 @0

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

/* 看板1中的自建卡片、导入卡片，以及看板2中的自建卡片。 */
$cardTable = zenData('kanbancard');
$cardTable->id->range('101,102,103,201,202,203,204,205,301');
$cardTable->kanban->range('1{8},2');
$cardTable->fromID->range('0{3},1,2,3,999,4,0');
$cardTable->fromType->range('[]{3},story{2},task,story,unknown,[]{1}');
$cardTable->archived->range('0{2},1,0{6}');
$cardTable->deleted->range('0,1,0{7}');
$cardTable->gen(9);

/* 导入卡片的来源数据：需求 1 有效、需求 2 已删除、任务 3 有效，需求 999 不存在。 */
$storyTable = zenData('story');
$storyTable->id->range('1,2');
$storyTable->deleted->range('0,1');
$storyTable->gen(2);

$taskTable = zenData('task');
$taskTable->id->range('3');
$taskTable->deleted->range('0');
$taskTable->gen(1);

// 3. 用户登录（选择合适角色）
su('admin');

// 4. 创建测试实例（变量名与模块名一致）
$kanban = new kanbanModelTest();

// 5. 强制要求：必须包含至少5个测试步骤
r(implode(',', $kanban->getValidCardIDListTest(array(101, 201, 203)))) && p() && e('101,201,203'); // 自建卡片和来源有效的导入卡片均返回
r(implode(',', $kanban->getValidCardIDListTest(array(102, 103))))       && p() && e('0');          // 已删除和已归档的卡片不返回
r(implode(',', $kanban->getValidCardIDListTest(array(202, 204, 205)))) && p() && e('205');         // 来源已删除、来源不存在的导入卡片不返回，未知来源类型按有效处理
r(implode(',', $kanban->getValidCardIDListTest(array(101, 101, 201)))) && p() && e('101,201');     // 重复的卡片 ID 只返回一次
r(implode(',', $kanban->getValidCardIDListTest(array(101, 301), 1)))   && p() && e('101');         // 指定看板时其他看板的卡片不返回
r(implode(',', $kanban->getValidCardIDListTest(array(101, 301))))      && p() && e('101,301');     // 不指定看板时返回所有看板中的有效卡片
r(implode(',', $kanban->getValidCardIDListTest(array())))              && p() && e('0');           // 传入空数组返回空
