#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

$cell = zenData('kanbancell');
$cell->id->range('1-4');
$cell->kanban->range('1');
$cell->lane->range('1{3},2');
$cell->column->range('1,2,3,1');
$cell->type->range('story');
$cell->gen(4);

global $tester;
$tester->dao->update(TABLE_KANBANCELL)->set('cards')->eq(',101,102,103,')->where('id')->eq(1)->exec();
$tester->dao->update(TABLE_KANBANCELL)->set('cards')->eq(',201,')->where('id')->eq(2)->exec();
$tester->dao->update(TABLE_KANBANCELL)->set('cards')->eq(',301,')->where('id')->eq(3)->exec();
$tester->dao->update(TABLE_KANBANCELL)->set('cards')->eq(',501,')->where('id')->eq(4)->exec();

/**

title=测试 kanbanModel->moveExecutionCard();
timeout=0
cid=0

- 移动卡片101到列2，两个单元格内容正确
 - 属性from @,102,103,
 - 属性to @,201,101,
- 移动卡片102到列2，两个单元格内容正确
 - 属性from @,103,
 - 属性to @,201,101,102,
- 分组视图下移动卡片103到列2，源单元格被清空
 - 属性from @~~
 - 属性to @,201,101,102,103,
- 移动卡片201到列3，两个单元格内容正确
 - 属性from @,101,102,103,
 - 属性to @,301,201,
- 移动卡片101到列3，两个单元格内容正确
 - 属性from @,102,103,
 - 属性to @,301,201,101,
- 跨泳道移动卡片501到列2，两个单元格内容正确
 - 属性from @~~
 - 属性to @,102,103,501,

*/
$kanban = new kanbanModelTest();

r($kanban->moveExecutionCardTest(1, 101, 1, 2, 1, 1)) && p('from|to', '|') && e(',102,103,|,201,101,');               // 移动卡片101到列2
r($kanban->moveExecutionCardTest(1, 102, 1, 2, 1, 1)) && p('from|to', '|') && e(',103,|,201,101,102,');              // 移动卡片102到列2
r($kanban->moveExecutionCardTest(1, 103, 1, 2, 1, 1, 'story', 'story')) && p('from|to', '|') && e('~~|,201,101,102,103,'); // 分组视图下移动卡片103到列2
r($kanban->moveExecutionCardTest(1, 201, 2, 3, 1, 1)) && p('from|to', '|') && e(',101,102,103,|,301,201,');           // 移动卡片201到列3
r($kanban->moveExecutionCardTest(1, 101, 2, 3, 1, 1)) && p('from|to', '|') && e(',102,103,|,301,201,101,');           // 移动卡片101到列3
r($kanban->moveExecutionCardTest(1, 501, 1, 2, 2, 1)) && p('from|to', '|') && e('~~|,102,103,501,');                  // 跨泳道移动卡片501到列2
