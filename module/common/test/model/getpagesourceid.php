#!/usr/bin/env php
<?php

/**

title=测试 commonModel::getPageSourceId()
timeout=0
cid=0

- 步骤1：执行模块读取视图执行 ID @10
- 步骤2：产品模块读取视图产品 ID @1
- 步骤3：项目模块读取视图项目 ID @2
- 步骤4：项目集模块读取视图项目集 ID @3
- 步骤5：Bug 模块读取会话产品 @4
- 步骤6：用例模块读取会话产品 @4
- 步骤7：其他模块返回 0 @0
- 步骤8：视图属性缺失返回 0 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

error_reporting(E_ERROR);

su('admin');

global $app;
$commonTest = new commonModelTest();

if(empty($app->control)) $app->control = new stdClass();
if(empty($app->control->view)) $app->control->view = new stdClass();

$app->control->view->executionID = 10;
$app->control->view->productID   = 1;
$app->control->view->projectID   = 2;
$app->control->view->programID   = 3;
$app->session->product           = 4;

r($commonTest->getPageSourceIdTest('execution')) && p() && e('10');
r($commonTest->getPageSourceIdTest('product')) && p() && e('1');
r($commonTest->getPageSourceIdTest('project')) && p() && e('2');
r($commonTest->getPageSourceIdTest('program')) && p() && e('3');
r($commonTest->getPageSourceIdTest('bug')) && p() && e('4');
r($commonTest->getPageSourceIdTest('testcase')) && p() && e('4');
r($commonTest->getPageSourceIdTest('task')) && p() && e('0');

unset($app->control->view->programID);
r($commonTest->getPageSourceIdTest('program')) && p() && e('0');
