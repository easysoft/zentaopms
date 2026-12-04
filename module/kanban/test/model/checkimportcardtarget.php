#!/usr/bin/env php
<?php

/**

title=测试 kanbanModel->checkImportCardTarget();
timeout=0
cid=0

- 可见看板中的普通来源卡片可以转入 @1
- 无权看板中的来源卡片不能转入 @0
- 已有对象来源卡片不能作为普通卡片转入 @0
- 目标泳道必须属于目标区域和分组 @0
- 已归档的来源卡片不能转入 @0
- 目标看板自己的卡片不能作为转入来源 @0

*/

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

su('user1');
$kanban = new kanbanModelTest();

r($kanban->checkImportCardTargetTest(2, 2, 2, 2, 2, array(1))) && p() && e('1');
r($kanban->checkImportCardTargetTest(2, 2, 2, 2, 2, array(2))) && p() && e('0');
r($kanban->checkImportCardTargetTest(2, 2, 2, 2, 2, array(3))) && p() && e('0');
r($kanban->checkImportCardTargetTest(2, 2, 2, 2, 1, array(1))) && p() && e('0');
r($kanban->checkImportCardTargetTest(2, 2, 2, 2, 2, array(4))) && p() && e('0');
r($kanban->checkImportCardTargetTest(2, 2, 2, 2, 2, array(5))) && p() && e('0');
