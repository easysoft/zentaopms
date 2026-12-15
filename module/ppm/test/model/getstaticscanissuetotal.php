#!/usr/bin/env php
<?php

/**

title=测试 ppmModel::getStaticScanIssueTotal();
timeout=0
cid=0

- 执行ppmModel模块的getStaticScanIssueTotalTest方法，参数是42, 81  @4
- 执行ppmModel模块的getStaticScanIssueTotalTest方法，参数是42, 81)) ? 1 : 0  @1
- 执行ppmModel模块的getStaticScanIssueTotalTest方法，参数是42, 0  @5
- 执行ppmModel模块的getStaticScanIssueTotalTest方法，参数是42, 999  @0
- 执行ppmModel模块的getStaticScanIssueTotalTest方法，参数是0, 81  @0
- 执行ppmModel模块的getStaticScanIssueTotalTest方法，参数是7, 81  @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

global $app, $lang;
$app->rawModule = 'ppm';
$app->rawMethod = 'browse';
$app->setMethodName('browse');
$app->loadLang('ppm');
$app->loadLang('codescan');
$lang->codescan->createBug       = '转Bug';
$lang->codescan->ignoreIssue     = '忽略扫描问题';
$lang->codescan->aiIgnoreIssue   = '忽略AI扫描问题';
$lang->codescan->activeIssue     = '激活扫描问题';
$lang->codescan->notice->confirmActivateIssue = '确认激活扫描问题？';
$app->loadConfig('ppm');

zenData('ops_scan_issues')->gen(0);
zenData('ops_scan_issues')->loadYaml('ops_scan_issues', false, 2)->gen(8);

su('admin');

$ppmModel = new ppmModelTest();

r($ppmModel->getStaticScanIssueTotalTest(42, 81)) && p() && e('4');
r(is_int($ppmModel->getStaticScanIssueTotalTest(42, 81)) ? 1 : 0) && p() && e('1');
r($ppmModel->getStaticScanIssueTotalTest(42, 0)) && p() && e('5');
r($ppmModel->getStaticScanIssueTotalTest(42, 999)) && p() && e('0');
r($ppmModel->getStaticScanIssueTotalTest(0, 81)) && p() && e('0');
r($ppmModel->getStaticScanIssueTotalTest(7, 81)) && p() && e('0');
