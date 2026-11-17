#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

zenData('kanbancard')->loadYaml('kanbancard', false, 2)->gen(9);
zenData('kanbancell')->loadYaml('kanbancell', false, 2)->gen(4);

/**

title=测试 kanbanModel->deleteCard();
timeout=0
cid=0

- 删除自建卡片：软删除，卡片记录保留
 - 属性result @1
 - 属性exists @1
 - 属性deleted @1
- 删除导入卡片：物理删除并清理所在格子的卡片ID
 - 属性result @1
 - 属性exists @0
 - 属性cells @1:,1,;1:,3,5,;2:,4,6,;1:,7,8,
- 删除不存在的卡片：返回false且格子数据不变
 - 属性result @0
 - 属性exists @0
 - 属性cells @1:,1,;1:,3,5,;2:,4,6,;1:,7,8,
- 删除另一张导入卡片：只清理对应格子
 - 属性result @1
 - 属性exists @0
 - 属性cells @1:,1,;1:,5,;2:,4,6,;1:,7,8,
- 删除其他看板的导入卡片：只清理对应看板格子
 - 属性result @1
 - 属性exists @0
 - 属性cells @1:,1,;1:,5,;2:,6,;1:,7,8,
- 删除格子中多张卡片的其中一张：保留其他卡片
 - 属性result @1
 - 属性exists @0
 - 属性cells @1:,1,;1:,5,;2:,6,;1:,8,
- 删除格子中的最后一张卡片：空格子的cards置空
 - 属性result @1
 - 属性exists @0
 - 属性cells @1:,1,;1:,5,;2:,6,;1:
- 删除不在格子中的导入卡片：卡片删除成功且格子不变
 - 属性result @1
 - 属性exists @0
 - 属性cells @1:,1,;1:,5,;2:,6,;1:
- 重复删除已软删除的自建卡片：仍然返回成功
 - 属性result @1
 - 属性exists @1
 - 属性deleted @1

*/

$kanban = new kanbanModelTest();

r($kanban->deleteCardTest(1)) && p('result|exists|deleted', '|') && e('1|1|1'); // 删除自建卡片：软删除，卡片记录保留
r($kanban->deleteCardTest(2)) && p('result|exists|cells', '|') && e('1|0|1:,1,;1:,3,5,;2:,4,6,;1:,7,8,'); // 删除导入卡片：物理删除并清理所在格子的卡片ID
r($kanban->deleteCardTest(999)) && p('result|exists|cells', '|') && e('0|0|1:,1,;1:,3,5,;2:,4,6,;1:,7,8,'); // 删除不存在的卡片：返回false且格子数据不变
r($kanban->deleteCardTest(3)) && p('result|exists|cells', '|') && e('1|0|1:,1,;1:,5,;2:,4,6,;1:,7,8,'); // 删除另一张导入卡片：只清理对应格子
r($kanban->deleteCardTest(4)) && p('result|exists|cells', '|') && e('1|0|1:,1,;1:,5,;2:,6,;1:,7,8,'); // 删除其他看板的导入卡片：只清理对应看板格子
r($kanban->deleteCardTest(7)) && p('result|exists|cells', '|') && e('1|0|1:,1,;1:,5,;2:,6,;1:,8,'); // 删除格子中多张卡片的其中一张：保留其他卡片
r($kanban->deleteCardTest(8)) && p('result|exists|cells', '|') && e('1|0|1:,1,;1:,5,;2:,6,;1:'); // 删除格子中的最后一张卡片：空格子的cards置空
r($kanban->deleteCardTest(9)) && p('result|exists|cells', '|') && e('1|0|1:,1,;1:,5,;2:,6,;1:'); // 删除不在格子中的导入卡片：卡片删除成功且格子不变
r($kanban->deleteCardTest(1)) && p('result|exists|deleted', '|') && e('1|1|1'); // 重复删除已软删除的自建卡片：仍然返回成功
