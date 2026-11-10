#!/usr/bin/env php
<?php

/**

title=测试 variableModel::update();
timeout=0
cid=0

- 正常修改变量名称并持久化 @UpdateAlphaNew
- 正常修改变量描述并持久化 @Updated description
- 同空间仓库下修改为重复名称失败 @1
- 修改为全局重复变量键失败 @1
- 修改变量ID=999999失败 @1
- 修改变量名称为空失败 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$variables = zenData('ops_variable');
$variables->id->range('7301-7303');
$variables->spaceID->range('8301,8301,8302');
$variables->repoID->range('8401,8401,8402');
$variables->name->range('UpdateAlpha,UpdateBeta,UpdateGamma');
$variables->key->range('UpdateKeyAlpha,UpdateKeyBeta,UpdateKeyGamma');
$variables->value->range('alpha,beta,gamma');
$variables->scope->range('system');
$variables->type->range('plain');
$variables->desc->range('Original description');
$variables->createdBy->range('admin');
$variables->createdDate->range('`2026-11-10 10:00:00`');
$variables->deleted->range('0');
$variables->gen(3);

su('admin');

$variableTest = new variableModelTest();

$validNameUpdate = (object)array(
    'name'       => 'UpdateAlphaNew',
    'key'        => 'UpdateKeyAlpha',
    'type'       => 'plain',
    'value'      => 'alpha-new',
    'editedBy'   => 'admin',
    'editedDate' => '2026-11-10 10:10:00',
);

$validDescUpdate = clone $validNameUpdate;
$validDescUpdate->name = 'UpdateBeta';
$validDescUpdate->key  = 'UpdateKeyBeta';
$validDescUpdate->desc = 'Updated description';

$duplicateName = clone $validNameUpdate;
$duplicateName->name = 'UpdateBeta';
$duplicateName->key  = 'UpdateKeyDelta';

$duplicateKey = clone $validNameUpdate;
$duplicateKey->name = 'UpdateAlphaUnique';
$duplicateKey->key  = 'UpdateKeyGamma';

$missingName = clone $validNameUpdate;
$missingName->name = '';
$missingName->key  = 'UpdateKeyEpsilon';

r($variableTest->updateAndGetFieldTest(7301, $validNameUpdate, 'name')) && p() && e('UpdateAlphaNew');
r($variableTest->updateAndGetFieldTest(7302, $validDescUpdate, 'desc')) && p() && e('Updated description');
r($variableTest->updateTest(7301, $duplicateName) === false ? 1 : 0) && p() && e('1');
r($variableTest->updateTest(7301, $duplicateKey) === false ? 1 : 0) && p() && e('1');
r($variableTest->updateTest(999999, $validNameUpdate) === false ? 1 : 0) && p() && e('1');
r($variableTest->updateTest(7301, $missingName) === false ? 1 : 0) && p() && e('1');
