#!/usr/bin/env php
<?php

/**

title=测试 commonModel::getPageSourceKey()
timeout=0
cid=0

- 步骤1：执行 Bug 列表首参 @rnd-execution-bug-6
- 步骤2：执行任务列表首参为 0 @rnd-execution-task-10
- 步骤3：项目 Bug 列表首参 @rnd-project-bug-2
- 步骤4：执行用例列表首参 @rnd-execution-testcase-6
- 步骤5：产品需求列表视图产品 @rnd-product-browse-1
- 步骤6：地盘 Bug 列表非 ID 首参 @rnd-my-bug-0
- 步骤7：反馈管理页全部产品 @rnd-feedback-admin-0
- 步骤8：反馈管理页指定产品 @rnd-feedback-admin-3
- 步骤9：工单列表指定产品 @rnd-ticket-browse-3
- 步骤10：切换到运营界面 @lite-execution-bug-6

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

error_reporting(E_ERROR);

su('admin');

global $app, $config;
$config->vision = 'rnd';
$commonTest     = new commonModelTest();

if(empty($app->control)) $app->control = new stdClass();
if(empty($app->control->view)) $app->control->view = new stdClass();

$app->control->view->executionID = 10;

r($commonTest->getPageSourceKeyTest('execution', 'bug', array(6))) && p() && e('rnd-execution-bug-6');
r($commonTest->getPageSourceKeyTest('execution', 'task', array(0))) && p() && e('rnd-execution-task-10');
r($commonTest->getPageSourceKeyTest('project', 'bug', array(2, 5))) && p() && e('rnd-project-bug-2');
r($commonTest->getPageSourceKeyTest('execution', 'testcase', array(6, 1))) && p() && e('rnd-execution-testcase-6');

$app->control->view->productID = 1;
$app->session->product        = 2;
r($commonTest->getPageSourceKeyTest('product', 'browse', array(0))) && p() && e('rnd-product-browse-1');

r($commonTest->getPageSourceKeyTest('my', 'bug', array('browse'))) && p() && e('rnd-my-bug-0');

$app->control->view->productID = 'all';
r($commonTest->getPageSourceKeyTest('feedback', 'admin', array('wait'))) && p() && e('rnd-feedback-admin-0');

$app->control->view->productID = 3;
r($commonTest->getPageSourceKeyTest('feedback', 'admin', array('wait'))) && p() && e('rnd-feedback-admin-3');
r($commonTest->getPageSourceKeyTest('ticket', 'browse', array('wait'))) && p() && e('rnd-ticket-browse-3');

$config->vision = 'lite';
r($commonTest->getPageSourceKeyTest('execution', 'bug', array(6))) && p() && e('lite-execution-bug-6');

$config->vision = 'rnd';
