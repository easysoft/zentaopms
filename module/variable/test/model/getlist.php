#!/usr/bin/env php
<?php

/**

title=测试 variableModel::getList();
timeout=0
cid=0

- 默认按ID倒序且排除已删除变量 @7204,7203,7202,7201
- 按ID正序返回变量 @7201,7202,7203,7204
- 默认列表数量为4 @4
- 第一页返回2条并记录总数4 @7204,7203,4
- 第二页返回剩余2条并记录总数4 @7202,7201,4

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

error_reporting(E_ERROR);

$variables = zenData('ops_variable');
$variables->id->range('7201-7205');
$variables->spaceID->range('7101,7101,7102,7102,7103');
$variables->repoID->range('7111,7111,7112,7112,7113');
$variables->name->range('ListAlpha,ListBeta,ListGamma,ListDelta,ListDeleted');
$variables->key->range('ListKeyAlpha,ListKeyBeta,ListKeyGamma,ListKeyDelta,ListKeyDeleted');
$variables->value->range('alpha,beta,gamma,delta,deleted');
$variables->scope->range('system');
$variables->type->range('plain');
$variables->deleted->range('0,0,0,0,1');
$variables->gen(5);

global $app;
$app->loadClass('pager', true);

$variableTest = new variableModelTest();
$firstPager   = new pager(0, 2, 1);
$secondPager  = new pager(0, 2, 2);

r(implode(',', array_keys($variableTest->getListTest()))) && p() && e('7204,7203,7202,7201');
r(implode(',', array_keys($variableTest->getListTest('id_asc')))) && p() && e('7201,7202,7203,7204');
r(count($variableTest->getListTest())) && p() && e('4');
r(implode(',', array_keys($variableTest->getListTest('id_desc', $firstPager))) . ',' . $firstPager->recTotal) && p() && e('7204,7203,4');
r(implode(',', array_keys($variableTest->getListTest('id_desc', $secondPager))) . ',' . $secondPager->recTotal) && p() && e('7202,7201,4');
