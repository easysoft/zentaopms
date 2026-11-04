#!/usr/bin/env php
<?php

/**

title=测试 actionZen::buildTrashData();
timeout=0
cid=14995

- 步骤1：系统回收站（actor为空）展示全部可还原记录
 - 属性count @4
 - 属性actors @admin|test|user1
 - 属性currentObjectType @all
 - 属性type @all
- 步骤2：系统回收站的已隐藏列表
 - 属性count @2
 - 属性type @hidden
- 步骤3：个人回收站（admin）只展示admin删除的记录
 - 属性count @2
 - 属性actors @admin
- 步骤4：个人回收站（admin）的已隐藏记录
 - 属性count @1
 - 属性actors @admin
 - 属性type @hidden
- 步骤5：个人回收站（user1）只展示user1删除的记录
 - 属性count @1
 - 属性actors @user1
- 步骤6：个人回收站（test）只展示test删除的记录
 - 属性count @1
 - 属性actors @test
- 步骤7：没有删除数据的账号返回空列表
 - 属性count @0
- 步骤8：系统回收站按对象类型筛选
 - 属性count @4
 - 属性currentObjectType @product
- 步骤9：对象类型下没有删除记录时返回空列表
 - 属性count @0
- 步骤10：视图变量与系统回收站保持一致
 - 属性title @回收站
 - 属性orderBy @date_asc
 - 属性byQuery @0
 - 属性queryID @0
 - 属性hasPager @1
 - 属性hasUsers @1
- 步骤11：个人回收站的featureBar只包含本人有数据的对象类型
 - 属性preferredTypes @product

*/

// 1. 导入依赖（路径固定，不可修改）
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

// 2. zendata数据准备（根据需要配置）
// 6条删除记录：admin 3条（2条可还原、1条已隐藏）、user1 2条（1条可还原、1条已隐藏）、test 1条可还原。
zenData('action')->loadYaml('action_buildtrashdata')->gen(6);
zenData('product')->gen(3);
zenData('user')->gen(5);

// 3. 用户登录（选择合适角色）
su('admin');

// 4. 创建测试实例（变量名与模块名一致）
$actionTest = new actionZenTest();

global $app;
$app->rawModule = 'action';
$app->rawMethod = 'trash';

$app->loadClass('pager', true);
$pager = pager::init(0, 20, 1);

// 5. 强制要求：必须包含至少5个测试步骤
// 步骤1：不传actor，等价于系统回收站，展示全部可还原记录（extra=1）。
r($actionTest->buildTrashDataTest('all', 'all', '')) && p('count,actors,currentObjectType,type') && e('4,admin|test|user1,all,all'); // 步骤1：系统回收站展示全部可还原记录

// 步骤2：系统回收站的已隐藏列表（extra=2）。
r($actionTest->buildTrashDataTest('all', 'hidden', '')) && p('count,type') && e('2,hidden'); // 步骤2：系统回收站已隐藏记录

// 步骤3：个人回收站，只展示admin删除的记录。
r($actionTest->buildTrashDataTest('all', 'all', 'admin')) && p('count,actors') && e('2,admin'); // 步骤3：个人回收站（admin）

// 步骤4：个人回收站的已隐藏列表同样只展示本人删除的记录。
r($actionTest->buildTrashDataTest('all', 'hidden', 'admin')) && p('count,actors,type') && e('1,admin,hidden'); // 步骤4：个人回收站（admin）已隐藏记录

// 步骤5：个人回收站，user1 只有1条可还原记录。
r($actionTest->buildTrashDataTest('all', 'all', 'user1')) && p('count,actors') && e('1,user1'); // 步骤5：个人回收站（user1）

// 步骤6：个人回收站，test 只有1条可还原记录。
r($actionTest->buildTrashDataTest('all', 'all', 'test')) && p('count,actors') && e('1,test'); // 步骤6：个人回收站（test）

// 步骤7：没有删除数据的账号，个人回收站为空。
r($actionTest->buildTrashDataTest('all', 'all', 'nobody')) && p('count') && e('0'); // 步骤7：个人回收站（无数据的账号）

// 步骤8：系统回收站按对象类型筛选。
r($actionTest->buildTrashDataTest('product', 'all', '')) && p('count,currentObjectType') && e('4,product'); // 步骤8：按对象类型筛选（product）

// 步骤9：对象类型下没有删除记录时返回空列表。
r($actionTest->buildTrashDataTest('todo', 'all', '')) && p('count') && e('0'); // 步骤9：按对象类型筛选（无数据的todo）

// 步骤10：视图变量与系统回收站保持一致（标题为「回收站」）。
r($actionTest->buildTrashDataTest('all', 'all', 'admin', 'date_asc', $pager)) && p('title,orderBy,byQuery,queryID,hasPager,hasUsers') && e('回收站,date_asc,0,0,1,1'); // 步骤10：视图变量回填

// 步骤11：个人回收站的featureBar（preferredType）只包含本人有数据的对象类型。
r($actionTest->buildTrashDataTest('all', 'all', 'admin')) && p('preferredTypes') && e('product'); // 步骤11：featureBar按删除人过滤
