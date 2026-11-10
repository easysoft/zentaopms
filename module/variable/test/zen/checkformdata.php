#!/usr/bin/env php
<?php

/**

title=测试 variableZen::checkFormData();
timeout=0
cid=0

- 合法表单通过校验 @1,0,0,0
- 名称包含空格时仅名称校验失败 @0,1,0,0
- 变量键包含连字符时仅变量键校验失败 @0,0,1,0
- 变量值包含斜杠时仅变量值校验失败 @0,0,0,1
- 名称、变量键和值均为空时全部校验失败 @0,1,1,1
- 中文名称和合法特殊字符通过校验 @1,0,0,0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

zenData('user')->gen(1);
su('admin');

$variableZenTest = new variableZenTest();

$valid = (object)array('name' => 'Variable-A1', 'key' => 'FormKey1', 'value' => 'Value_1-2');
$invalidName  = (object)array('name' => 'Bad Name', 'key' => 'FormKey2', 'value' => 'Value_2');
$invalidKey   = (object)array('name' => 'Variable-A2', 'key' => 'bad-key', 'value' => 'Value_3');
$invalidValue = (object)array('name' => 'Variable-A3', 'key' => 'FormKey3', 'value' => 'bad/value');
$emptyValues  = (object)array('name' => '', 'key' => '', 'value' => '');
$chineseName  = (object)array('name' => '变量-A1', 'key' => 'FormKey4', 'value' => 'Value-4');

r($variableZenTest->checkFormDataTest($valid)) && p('valid,nameError,keyError,valueError') && e('1,0,0,0');
r($variableZenTest->checkFormDataTest($invalidName)) && p('valid,nameError,keyError,valueError') && e('0,1,0,0');
r($variableZenTest->checkFormDataTest($invalidKey)) && p('valid,nameError,keyError,valueError') && e('0,0,1,0');
r($variableZenTest->checkFormDataTest($invalidValue)) && p('valid,nameError,keyError,valueError') && e('0,0,0,1');
r($variableZenTest->checkFormDataTest($emptyValues)) && p('valid,nameError,keyError,valueError') && e('0,1,1,1');
r($variableZenTest->checkFormDataTest($chineseName)) && p('valid,nameError,keyError,valueError') && e('1,0,0,0');
