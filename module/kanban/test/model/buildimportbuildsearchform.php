#!/usr/bin/env php
<?php
/**

title=测试 kanbanModel::buildImportBuildSearchForm();
timeout=0
cid=0

- 选择项目时搜索表单模块为看板构建 @kanbanBuild
- 选择项目时产品检索项展示项目关联产品 @产品1
- 选择项目时产品检索项不包含未关联产品 @0
- 选择项目时应用检索项仅展示所选产品下的应用 @1
- 搜索配置保留构建检索字段 @1
- 构建搜索参数写入会话 @kanbanBuild
- 未选择项目时产品检索项包含全部产品 @1
- 未选择项目时产品检索项数量 @2
- 未选择项目时应用检索项展示全部产品下的应用 @0
- 不存在关联项目时产品检索项为空 @1
- 缓存模式下缓存搜索参数构造方法 @buildImportBuildSearchForm
- 缓存模式下缓存所选项目与浏览方式 @1,all
- 缓存模式下不查询产品列表选项为空 @1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

$product = zenData('product');
$product->id->range('1-2');
$product->name->range('产品1,产品2');
$product->vision->range('rnd{2}');
$product->deleted->range('0{2}');
$product->shadow->range('0{2}');
$product->gen(2);

$projectProduct = zenData('projectproduct');
$projectProduct->project->range('1');
$projectProduct->product->range('1');
$projectProduct->branch->range('0');
$projectProduct->gen(1);

$system = zenData('system');
$system->id->range('1-2');
$system->name->range('应用1,应用2');
$system->product->range('1-2');
$system->deleted->range('0{2}');
$system->gen(2);

$kanban = new kanbanModelTest();

$actionURL = 'http://localhost/kanban-importBuild.html';
$searchConfig = $kanban->buildImportBuildSearchFormTest(2, $actionURL, 1, 'all', false);

r($searchConfig['module'] ?? '')                                                                               && p() && e('kanbanBuild'); // 选择项目时搜索表单模块为看板构建
r($searchConfig['params']['product']['values'][1] ?? '')                                                       && p() && e('产品1');       // 选择项目时产品检索项展示项目关联产品
r(isset($searchConfig['params']['product']['values'][2]))                                                      && p() && e(0);             // 选择项目时产品检索项不包含未关联产品
r(isset($searchConfig['params']['system']['values'][1]) && !isset($searchConfig['params']['system']['values'][2])) && p() && e(1); // 选择项目时应用检索项仅展示所选产品下的应用
r(isset($searchConfig['fields']['name'], $searchConfig['fields']['product'], $searchConfig['fields']['date'])) && p() && e(1);             // 搜索配置保留构建检索字段
r($_SESSION['kanbanBuildsearchParams']['module'] ?? '')                                                        && p() && e('kanbanBuild'); // 构建搜索参数写入会话

$allConfig = $kanban->buildImportBuildSearchFormTest(0, $actionURL, 0, 'all', false);
r(isset($allConfig['params']['product']['values'][1], $allConfig['params']['product']['values'][2])) && p() && e(1); // 未选择项目时产品检索项包含全部产品
r(count($allConfig['params']['product']['values']))                                                  && p() && e(2); // 未选择项目时产品检索项数量
r(isset($allConfig['params']['system']['values'][1], $allConfig['params']['system']['values'][2]))   && p() && e(0); // 未选择项目时应用检索项展示全部产品下的应用

$emptyConfig = $kanban->buildImportBuildSearchFormTest(0, $actionURL, 999, 'all', false);
r(empty($emptyConfig['params']['product']['values'])) && p() && e(1);                 // 不存在关联项目时产品检索项为空

$cacheConfig = $kanban->buildImportBuildSearchFormTest(0, $actionURL, 1, 'all', true);
r($_SESSION['kanbanBuildSearchFunc']['funcName'] ?? '')                                                                                             && p() && e('buildImportBuildSearchForm'); // 缓存模式下缓存搜索参数构造方法
r(($_SESSION['kanbanBuildSearchFunc']['funcArgs']['projectID'] ?? '') . ',' . ($_SESSION['kanbanBuildSearchFunc']['funcArgs']['browseType'] ?? '')) && p() && e('1,all');                      // 缓存模式下缓存所选项目与浏览方式
r(empty($cacheConfig['params']['product']['values']))                                                                                               && p() && e(1);                            // 缓存模式下不查询产品列表选项为空
