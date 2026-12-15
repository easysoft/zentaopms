#!/usr/bin/env php
<?php

/**
title=测试 groupModel->update();
timeout=0
cid=16723

- 测试更新分组为1的分组属性name @更新分组1
- 测试更新分组为2的分组属性desc @更新描述
- 测试更新分组已存在第name条的0属性 @『分组名称』已经有『这是一个新的用户分组5』这条记录了，请调整后再试。
- 测试更新分组为2的分组
 - 属性id @2
 - 属性name @更新分组2
- 测试更新分组为4的分组，并清空描述
 - 属性id @4
 - 属性name @更新分组4
 - 属性desc @~~
*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
zenData('group')->loadYaml('group', false, 2)->gen(5);
su('admin');

$updateName = array('name' => '更新分组1',             'desc' => '');
$updateDesc = array('name' => '更新分组2',             'desc' => '更新描述');
$repeatName = array('name' => '这是一个新的用户分组5', 'desc' => '');
$updateOnly = array('name' => '更新分组2',             'desc' => '只更新描述');
$clearDesc  = array('name' => '更新分组4',             'desc' => '');

$group = new groupModelTest();

r($group->updateTest(1, $updateName)) && p('name')          && e('更新分组1');                // 测试更新分组为1的分组
r($group->updateTest(2, $updateDesc)) && p('desc')          && e('更新描述');                 // 测试更新分组为2的分组
r($group->updateTest(3, $repeatName)) && p('name:0')        && e('『分组名称』已经有『这是一个新的用户分组5』这条记录了，请调整后再试。'); // 测试更新分组已存在
r($group->updateTest(2, $updateOnly)) && p('id,name')       && e('2,更新分组2');              // 测试分组名称保持不变时更新描述
r($group->updateTest(4, $clearDesc))  && p('id,name,desc')  && e('4,更新分组4,~~');           // 测试更新分组并清空描述
