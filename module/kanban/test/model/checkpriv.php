#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$space = zenData('kanbanspace');
$space->id->range('1-3');
$space->name->range('Private admin,Private user,Public space');
$space->type->range('private,private,public');
$space->owner->range('admin,user1,admin');
$space->team->range('admin,user1,admin');
$space->whitelist->range('');
$space->createdBy->range('admin');
$space->lastEditedBy->range('admin');
$space->deleted->range('0{3}');
$space->gen(3);

$kanban = zenData('kanban');
$kanban->id->range('1-3');
$kanban->space->range('1,2,3');
$kanban->name->range('Private admin kanban,Private user kanban,Public kanban');
$kanban->owner->range('admin,user1,admin');
$kanban->team->range('admin,user1,admin');
$kanban->whitelist->range('');
$kanban->createdBy->range('admin');
$kanban->lastEditedBy->range('admin');
$kanban->deleted->range('0{3}');
$kanban->gen(3);

/**

title=测试 kanbanModel->checkPriv();
timeout=0
cid=0

- 普通用户不能访问管理员私有空间中的看板 @0
- 普通用户可以访问自己私有空间中的看板 @1
- 普通用户可以访问公共空间中的看板 @1
- 管理员可以访问私有看板 @1
- 不存在的看板返回无权限 @0

*/

su('user1');
$kanban = new kanbanModelTest();

r($kanban->instance->checkPriv(1))   && p() && e(0); // 普通用户不能访问管理员私有空间中的看板
r($kanban->instance->checkPriv(2))   && p() && e(1); // 普通用户可以访问自己私有空间中的看板
r($kanban->instance->checkPriv(3))   && p() && e(1); // 普通用户可以访问公共空间中的看板

su('admin');

r($kanban->instance->checkPriv(1))   && p() && e(1); // 管理员可以访问私有看板
r($kanban->instance->checkPriv(999)) && p() && e(0); // 不存在的看板返回无权限
