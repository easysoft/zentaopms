#!/usr/bin/env php
<?php
/**

title=测试 kanbanModel::buildImportReleaseSearchForm();
timeout=0
cid=0

- 分支产品+使用保存的检索条件时，检索SQL中全部分支条件被替换为1并添加表别名 @1 AND t1.`name` LIKE '%release%'
- 分支产品模式下搜索表单保留分支检索项 @1
- 分支产品模式下搜索表单保留分支检索参数 @1
- 普通产品+使用保存的检索条件时，检索SQL与发布列表一致 @1 AND t1.`name` LIKE '%release%'
- 普通产品模式下搜索表单隐藏分支检索项 @0
- 普通产品模式下搜索表单隐藏分支检索参数 @0
- 使用会话中的检索条件时，为字段添加表别名 @t1.`date` >= '2026-06-01' AND t1.`status` = 'normal'
- 会话检索条件为空时回退为默认条件 @0
- 非检索浏览模式下即使存在保存的检索条件也不生成检索SQL @0

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

$query = zenData('userquery');
$query->id->range('1');
$query->module->range('release');
$query->sql->range("`branch` = 'all' AND `name` LIKE '%release%'");
$query->gen(1);

$branchProduct = new stdclass();
$branchProduct->id   = 1;
$branchProduct->type = 'branch';

$normalProduct = new stdclass();
$normalProduct->id   = 1;
$normalProduct->type = 'normal';

global $config;
$kanban = new kanbanModelTest();

r($kanban->buildImportReleaseSearchFormTest(1, 'http://localhost/kanban-importRelease.html', $branchProduct, 'bysearch')) && p() && e("1 AND t1.`name` LIKE '%release%'"); // 分支产品+使用保存的检索条件时，检索SQL中全部分支条件被替换为1并添加表别名
r(isset($config->release->search['fields']['branch']))                                                                    && p() && e(1);                                  // 分支产品模式下搜索表单保留分支检索项
r(isset($config->release->search['params']['branch']))                                                                    && p() && e(1);                                  // 分支产品模式下搜索表单保留分支检索参数

r($kanban->buildImportReleaseSearchFormTest(1, 'http://localhost/kanban-importRelease.html', $normalProduct, 'bysearch')) && p() && e("1 AND t1.`name` LIKE '%release%'"); // 普通产品+使用保存的检索条件时，检索SQL与发布列表一致
r(isset($config->release->search['fields']['branch']))                                                                    && p() && e(0);                                  // 普通产品模式下搜索表单隐藏分支检索项
r(isset($config->release->search['params']['branch']))                                                                    && p() && e(0);                                  // 普通产品模式下搜索表单隐藏分支检索参数

$_SESSION['releaseQuery'] = "`date` >= '2026-06-01' AND `status` = 'normal'";
r($kanban->buildImportReleaseSearchFormTest(0, 'http://localhost/kanban-importRelease.html', null, 'bysearch')) && p() && e("t1.`date` >= '2026-06-01' AND t1.`status` = 'normal'"); // 使用会话中的检索条件时，为字段添加表别名

$_SESSION['releaseQuery'] = false;
r($kanban->buildImportReleaseSearchFormTest(0, 'http://localhost/kanban-importRelease.html'))              && p() && e('0'); // 会话检索条件为空时回退为默认条件
r($kanban->buildImportReleaseSearchFormTest(1, 'http://localhost/kanban-importRelease.html', null, 'all')) && p() && e('0'); // 非检索浏览模式下即使存在保存的检索条件也不生成检索SQL
