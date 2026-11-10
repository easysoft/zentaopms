#!/usr/bin/env php
<?php

/**

title=测试 variableModel::create();
timeout=0
cid=0

- 正常创建变量并保存名称 @CreateAlpha
- 相同名称在不同空间和仓库下可以创建 @1
- 相同空间和仓库下重复名称创建失败 @1
- 全局重复变量键创建失败 @1
- 名称为空时创建失败 @1
- 类型为空时创建失败 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('ops_variable')->gen(0);
su('admin');

$variableTest = new variableModelTest();

$validVariable = (object)array(
    'spaceID'     => 8101,
    'repoID'      => 8201,
    'name'        => 'CreateAlpha',
    'key'         => 'CreateKeyAlpha',
    'value'       => 'alpha-value',
    'scope'       => 'system',
    'type'        => 'plain',
    'desc'        => 'create variable',
    'createdBy'   => 'admin',
    'createdDate' => '2026-11-10 10:00:00',
    'deleted'     => 0,
);

$sameNameOtherScope = clone $validVariable;
$sameNameOtherScope->spaceID = 8102;
$sameNameOtherScope->repoID  = 8202;
$sameNameOtherScope->key     = 'CreateKeyBeta';

$duplicateName = clone $validVariable;
$duplicateName->key = 'CreateKeyGamma';

$duplicateKey = clone $validVariable;
$duplicateKey->spaceID = 8103;
$duplicateKey->repoID  = 8203;
$duplicateKey->name    = 'CreateBeta';

$missingName = clone $validVariable;
$missingName->name = '';
$missingName->key  = 'CreateKeyDelta';

$missingType = clone $validVariable;
$missingType->name = 'CreateGamma';
$missingType->key  = 'CreateKeyEpsilon';
$missingType->type = '';

r($variableTest->createAndGetFieldTest($validVariable, 'name')) && p() && e('CreateAlpha');
r($variableTest->createTest($sameNameOtherScope) !== false ? 1 : 0) && p() && e('1');
r($variableTest->createTest($duplicateName) === false ? 1 : 0) && p() && e('1');
r($variableTest->createTest($duplicateKey) === false ? 1 : 0) && p() && e('1');
r($variableTest->createTest($missingName) === false ? 1 : 0) && p() && e('1');
r($variableTest->createTest($missingType) === false ? 1 : 0) && p() && e('1');
