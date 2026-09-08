#!/usr/bin/env php
<?php
/**

title=测试 kanbanModel::buildImportBuildSearchForm();
timeout=0
cid=0

- 项目+使用保存的检索条件时，为检索SQL字段添加表别名 @t1.`product` = 1 AND t1.`name` LIKE '%build%'
- 选择项目时产品检索项展示项目关联的产品 @1
- 选择项目时产品检索项不包含未关联的产品 @0
- 所属应用检索项展示全部应用 @1
- 未选择项目时非检索浏览不生成检索SQL @0
- 未选择项目时产品检索项包含产品1 @1
- 未选择项目时产品检索项包含产品2 @1
- 使用会话中的检索条件时，为字段添加表别名 @t1.`date` >= '2026-06-01' AND t1.`system` = 1
- 会话检索条件为空时回退为默认条件 @ 1 = 1
- 非检索浏览模式下即使存在保存的检索条件也不生成检索SQL @0
- 切换项目时非检索浏览不生成检索SQL @0
- 切换项目后不在当前项目产品选项中的产品条件值被置空 @0
- 切换项目后其他条件值不受影响 @abc
- 切换项目时非检索浏览不生成检索SQL @0
- 切换项目后选项内产品条件值保留 @1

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
$system->deleted->range('0{2}');
$system->gen(2);

$query = zenData('userquery');
$query->id->range('1');
$query->module->range('build');
$query->sql->range("`product` = 1 AND `name` LIKE '%build%'");
$query->gen(1);

global $config;
$kanban = new kanbanModelTest();

r($kanban->buildImportBuildSearchFormTest(1, 'http://localhost/kanban-importBuild.html', 1, 'bysearch')) && p() && e("t1.`product` = 1 AND t1.`name` LIKE '%build%'"); // 项目+使用保存的检索条件时，为检索SQL字段添加表别名
r(isset($config->build->search['params']['product']['values'][1]))                                       && p() && e(1);                                               // 选择项目时产品检索项展示项目关联的产品
r(isset($config->build->search['params']['product']['values'][2]))                                       && p() && e(0);                                               // 选择项目时产品检索项不包含未关联的产品
r(isset($config->build->search['params']['system']['values'][1]))                                        && p() && e(1);                                               // 所属应用检索项展示全部应用

r($kanban->buildImportBuildSearchFormTest(0, 'http://localhost/kanban-importBuild.html', 0, 'all')) && p() && e('0'); // 非检索浏览模式不生成检索SQL
r(isset($config->build->search['params']['product']['values'][1]))                                  && p() && e(1);   // 未选择项目时产品检索项包含产品1
r(isset($config->build->search['params']['product']['values'][2]))                                  && p() && e(1);   // 未选择项目时产品检索项包含产品2

$_SESSION['buildQuery'] = "`date` >= '2026-06-01' AND `system` = 1";
r($kanban->buildImportBuildSearchFormTest(0, 'http://localhost/kanban-importBuild.html', 1, 'bysearch')) && p() && e("t1.`date` >= '2026-06-01' AND t1.`system` = 1"); // 使用会话中的检索条件时，为字段添加表别名

$_SESSION['buildQuery'] = false;
r($kanban->buildImportBuildSearchFormTest(0, 'http://localhost/kanban-importBuild.html', 1, 'bysearch')) && p() && e(' 1 = 1'); // 会话检索条件为空时回退为默认条件
r($kanban->buildImportBuildSearchFormTest(1, 'http://localhost/kanban-importBuild.html', 1, 'all'))      && p() && e('0');      // 非检索浏览模式下即使存在保存的检索条件也不生成检索SQL

$_SESSION['buildForm'] = array(array('field' => 'product', 'value' => '5', 'operator' => '='), array('field' => 'name', 'value' => 'abc', 'operator' => 'include'));
r($kanban->buildImportBuildSearchFormTest(0, 'http://localhost/kanban-importBuild.html', 1, 'all')) && p() && e('0');   // 非检索浏览模式不生成检索SQL
r($_SESSION['buildForm'][0]['value'])                                                               && p() && e('0');   // 切换项目后不在当前项目产品选项中的产品条件值被置空
r($_SESSION['buildForm'][1]['value'])                                                               && p() && e('abc'); // 切换项目后其他条件值不受影响

$_SESSION['buildForm'] = array(array('field' => 'product', 'value' => '1', 'operator' => '='));
r($kanban->buildImportBuildSearchFormTest(0, 'http://localhost/kanban-importBuild.html', 1, 'all')) && p() && e('0'); // 非检索浏览模式不生成检索SQL
r($_SESSION['buildForm'][0]['value'])                                                               && p() && e('1'); // 切换项目后选项内产品条件值保留
