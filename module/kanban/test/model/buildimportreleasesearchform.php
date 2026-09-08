#!/usr/bin/env php
<?php
/**

title=测试 kanbanModel::buildImportReleaseSearchForm();
timeout=0
cid=0

- 分支产品模式下搜索表单模块为看板发布 @kanbanRelease
- 分支产品模式下搜索表单保留分支检索项与参数 @1
- 分支产品模式下分支检索项展示所选产品分支 @分支1
- 搜索配置写入搜索地址与查询ID @http://localhost/kanban-importRelease.html,2
- 发布搜索参数写入会话 @kanbanRelease
- 普通产品模式下搜索表单隐藏分支检索项与参数 @1
- 未选择产品模式下搜索表单隐藏分支检索项与参数 @1
- 缓存模式下缓存搜索参数构造方法 @buildImportReleaseSearchForm
- 缓存模式下返回的配置不含检索选项 @1
- 非检索浏览模式下置空失效的构建条件值 @1
- 检索浏览模式下保留已选构建条件值 @1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

$branch = zenData('branch');
$branch->id->range('1');
$branch->product->range('1');
$branch->name->range('分支1');
$branch->deleted->range('0');
$branch->gen(1);

$branchProduct = new stdclass();
$branchProduct->id   = 1;
$branchProduct->type = 'branch';

$normalProduct = new stdclass();
$normalProduct->id   = 1;
$normalProduct->type = 'normal';

$kanban = new kanbanModelTest();

$actionURL    = 'http://localhost/kanban-importRelease.html';
$searchConfig = $kanban->buildImportReleaseSearchFormTest(2, $actionURL, $branchProduct, 'bysearch', false);

r($searchConfig['module'] ?? '')                                                                                        && p() && e('kanbanRelease'); // 分支产品模式下搜索表单模块为看板发布
r(isset($searchConfig['fields']['branch'], $searchConfig['params']['branch']))                                           && p() && e(1);               // 分支产品模式下搜索表单保留分支检索项与参数
r(($searchConfig['params']['branch']['values'][1] ?? ''))                                                                && p() && e('分支1');         // 分支产品模式下分支检索项展示所选产品分支
r(($searchConfig['actionURL'] ?? '') . ',' . ($searchConfig['queryID'] ?? ''))                                           && p() && e($actionURL . ',2'); // 搜索配置写入搜索地址与查询ID
r($_SESSION['kanbanReleasesearchParams']['module'] ?? '')                                                                && p() && e('kanbanRelease'); // 发布搜索参数写入会话

$normalConfig = $kanban->buildImportReleaseSearchFormTest(0, $actionURL, $normalProduct, 'all', false);
r(isset($normalConfig['fields']['branch'], $normalConfig['params']['branch'])) && p() && e(0); // 普通产品模式下搜索表单隐藏分支检索项与参数

$allConfig = $kanban->buildImportReleaseSearchFormTest(0, $actionURL, null, 'all', false);
r(isset($allConfig['fields']['branch'], $allConfig['params']['branch']))       && p() && e(0); // 未选择产品模式下搜索表单隐藏分支检索项与参数

$cacheConfig = $kanban->buildImportReleaseSearchFormTest(0, $actionURL, $branchProduct, 'all', true);
r($_SESSION['kanbanReleaseSearchFunc']['funcName'] ?? '')        && p() && e('buildImportReleaseSearchForm'); // 缓存模式下缓存搜索参数构造方法
r(empty($cacheConfig['params']['branch']['values']) && empty($cacheConfig['params']['build']['values'])) && p() && e(1); // 缓存模式下返回的配置不含检索选项

$_SESSION['kanbanReleaseForm'] = array(array('field' => 'build', 'operator' => 'include', 'value' => '1'));
$kanban->buildImportReleaseSearchFormTest(0, $actionURL, $normalProduct, 'all', false);
r(($_SESSION['kanbanReleaseForm'][0]['value'] ?? '')) && p() && e(''); // 非检索浏览模式下置空失效的构建条件值

$_SESSION['kanbanReleaseForm'] = array(array('field' => 'build', 'operator' => 'include', 'value' => '1'));
$kanban->buildImportReleaseSearchFormTest(0, $actionURL, $normalProduct, 'bysearch', false);
r(($_SESSION['kanbanReleaseForm'][0]['value'] ?? '')) && p() && e('1'); // 检索浏览模式下保留已选构建条件值
