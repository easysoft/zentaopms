#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$space = zenData('kanbanspace');
$space->id->range('1-3');
$space->name->range('Private admin,Private user target,Private user source');
$space->type->range('private{3}');
$space->owner->range('admin,user1,user1');
$space->team->range('admin,user1,user1');
$space->whitelist->range('');
$space->createdBy->range('admin');
$space->lastEditedBy->range('admin');
$space->deleted->range('0{3}');
$space->gen(3);

$kanban = zenData('kanban');
$kanban->id->range('1-3');
$kanban->space->range('1,2,3');
$kanban->name->range('Private admin kanban,Private user target,Private user source');
$kanban->owner->range('admin,user1,user1');
$kanban->team->range('admin,user1,user1');
$kanban->whitelist->range('');
$kanban->createdBy->range('admin');
$kanban->lastEditedBy->range('admin');
$kanban->deleted->range('0{3}');
$kanban->gen(3);

$region = zenData('kanbanregion');
$region->id->range('1-3');
$region->kanban->range('1-3');
$region->deleted->range('0{3}');
$region->gen(3);

$group = zenData('kanbangroup');
$group->id->range('1-3');
$group->kanban->range('1-3');
$group->region->range('1-3');
$group->gen(3);

$lane = zenData('kanbanlane');
$lane->id->range('1-3');
$lane->region->range('1-3');
$lane->group->range('1-3');
$lane->deleted->range('0{3}');
$lane->gen(3);

$column = zenData('kanbancolumn');
$column->id->range('1-3');
$column->region->range('1-3');
$column->group->range('1-3');
$column->archived->range('0{3}');
$column->deleted->range('0{3}');
$column->gen(3);

$card = zenData('kanbancard');
$card->id->range('1-5');
$card->kanban->range('3,1,3,3,2');
$card->fromID->range('0,0,1,0,0');
$card->fromType->range('[]{3},execution,[]');
$card->archived->range('0,0,0,1,0');
$card->deleted->range('0{5}');
$card->gen(5);

/**

title=测试 kanbanModel->checkImportCardLocation();
timeout=0
cid=0

- 普通用户可定位自己看板的区域分组列 @1
- 普通用户不能定位无权看板的区域 @0
- 跨看板的区域归属被拒绝 @0
- 跨看板的分组归属被拒绝 @0
- 跨看板的列归属被拒绝 @0

*/

su('user1');
$kanban = new kanbanModelTest();

r($kanban->instance->checkImportCardLocation(2, 2, 2, 2)) && p() && e(1); // 普通用户可定位自己看板的区域分组列
r($kanban->instance->checkImportCardLocation(1, 1, 1, 1)) && p() && e(0); // 普通用户不能定位无权看板的区域
r($kanban->instance->checkImportCardLocation(2, 1, 2, 2)) && p() && e(0); // 跨看板的区域归属被拒绝
r($kanban->instance->checkImportCardLocation(2, 2, 1, 2)) && p() && e(0); // 跨看板的分组归属被拒绝
r($kanban->instance->checkImportCardLocation(2, 2, 2, 1)) && p() && e(0); // 跨看板的列归属被拒绝
