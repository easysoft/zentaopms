#!/usr/bin/env php
<?php
declare(strict_types=1);

/**

title=测试 upgradeModel->executeBeforeFunctions();
timeout=0
cid=0

- 配置的前置方法可以执行 @1
- 已执行的前置方法不会重复执行 @1
- 不存在的方法会终止前置流程 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->loadYaml('user')->gen(5);

su('admin');

$upgrade = new upgradeModelTest();
$oldExecFlow = $upgrade->instance->config->upgrade->execFlow;

$upgrade->instance->config->upgrade->execFlow['test_before'] = array('beforeFunctions' => 'pruneQueueHistory');
r($upgrade->executeBeforeFunctions('test_before')) && p() && e('1');
r($upgrade->executeBeforeFunctions('test_before')) && p() && e('1');

$upgrade->instance->config->upgrade->execFlow['test_before'] = array('beforeFunctions' => 'missingBeforeFunction');
r(!$upgrade->executeBeforeFunctions('test_before')) && p() && e('1');

$upgrade->instance->config->upgrade->execFlow = $oldExecFlow;
upgradeModel::$errors = array();
