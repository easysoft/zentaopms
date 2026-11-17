#!/usr/bin/env php
<?php

/**

title=测试 ppmModel::getStaticScanIssues();
timeout=0
cid=0

- 执行$all @3
- 执行$pager1->recTotal @3
- 执行ppmModel模块的getStaticScanIssuesTest方法，参数是42, $pagerWait, 81, 'wait'  @2
- 执行ppmModel模块的getStaticScanIssuesTest方法，参数是42, $pagerSolved, 81, 'solved'  @1
- 执行$all, 'scanMethod' @smell,smell,check

- 执行ppmModel模块的getStaticScanIssuesTest方法，参数是42, $pagerRepo, 0, 'all'  @4
- 执行ppmModel模块的getStaticScanIssuesTest方法，参数是42, $pagerPage2, 81, 'all'  @1
- 执行$pagerPage2->recTotal @3
- 执行ppmModel模块的getStaticScanIssuesTest方法，参数是42, $pagerBug, 81, 'bug'  @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

global $app, $lang;
$app->loadClass('pager', true);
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
zenData('bug')->gen(0);
zenData('ops_scan_issues')->loadYaml('ops_scan_issues', false, 2)->gen(8);
zenData('bug')->loadYaml('bug', false, 2)->gen(1);

su('admin');

$ppmModel = new ppmModelTest();
$pager1   = new pager(0, 20, 1);

$all = $ppmModel->getStaticScanIssuesTest(42, $pager1, 81, 'all');
r(count($all)) && p() && e('3');
r($pager1->recTotal) && p() && e('3');

$pagerWait = new pager(0, 20, 1, 'wait');
r(count($ppmModel->getStaticScanIssuesTest(42, $pagerWait, 81, 'wait'))) && p() && e('2');

$pagerSolved = new pager(0, 20, 1, 'solved');
r(count($ppmModel->getStaticScanIssuesTest(42, $pagerSolved, 81, 'solved'))) && p() && e('1');

r(implode(',', array_column($all, 'scanMethod'))) && p() && e('smell,smell,check');

$pagerRepo = new pager(0, 20, 1, 'repo');
r(count($ppmModel->getStaticScanIssuesTest(42, $pagerRepo, 0, 'all'))) && p() && e('4');

$pagerPage2 = new pager(0, 2, 2, 'page2');
r(count($ppmModel->getStaticScanIssuesTest(42, $pagerPage2, 81, 'all'))) && p() && e('1');
r($pagerPage2->recTotal) && p() && e('3');

$pagerBug = new pager(0, 20, 1, 'bug');
r(count($ppmModel->getStaticScanIssuesTest(42, $pagerBug, 81, 'bug'))) && p() && e('0');
