#!/usr/bin/env php
<?php

/**

title=测试 ppmModel::getIssueTotal();
timeout=0
cid=0

- 执行ppmModel模块的getIssueTotalTest方法，参数是42, 81, array  @6
- 执行ppmModel模块的getIssueTotalTest方法，参数是42, 81, array  @7
- 执行ppmModel模块的getIssueTotalTest方法，参数是42, 81, array  @4
- 执行ppmModel模块的getIssueTotalTest方法，参数是42, 81, array  @2
- 执行ppmModel模块的getIssueTotalTest方法，参数是42, 81, array  @0
- 执行ppmModel模块的getIssueTotalTest方法，参数是42, 81, array  @0
- 执行ppmModel模块的getIssueTotalTest方法，参数是99, 81, array  @1
- 执行ppmModel模块的getIssueTotalTest方法，参数是42, 81, array  @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

global $app, $config, $lang;
$app->rawModule = 'ppm';
$app->rawMethod = 'view';
$app->setMethodName('view');
$app->loadLang('ppm');
$app->loadLang('codescan');
$lang->codescan->createBug       = '转Bug';
$lang->codescan->ignoreIssue     = '忽略扫描问题';
$lang->codescan->aiIgnoreIssue   = '忽略AI扫描问题';
$lang->codescan->activeIssue     = '激活扫描问题';
$lang->codescan->notice->confirmActivateIssue = '确认激活扫描问题？';
$app->loadConfig('ppm');

zenData('ops_scan_issues')->gen(0);
zenData('ops_scan_issues')->loadYaml('ops_scan_issues', false, 2)->gen(10);

$config->ppm->issueScanMethods['ai'] = array('ai');

su('admin');
$ppmModel = new ppmModelTest();

r($ppmModel->getIssueTotalTest(42, 81, array('static', 'manual')))       && p() && e('6');
r($ppmModel->getIssueTotalTest(42, 81, array('static', 'manual', 'ai'))) && p() && e('7');
r($ppmModel->getIssueTotalTest(42, 81, array('static')))                 && p() && e('4');
r($ppmModel->getIssueTotalTest(42, 81, array('manual')))                 && p() && e('2');
r($ppmModel->getIssueTotalTest(42, 81, array('unknown')))                && p() && e('0');
r($ppmModel->getIssueTotalTest(42, 81, array()))                         && p() && e('0');
r($ppmModel->getIssueTotalTest(99, 81, array('static')))                 && p() && e('1');
r(is_int($ppmModel->getIssueTotalTest(42, 81, array('static', 'manual'))) ? 1 : 0) && p() && e('1');
