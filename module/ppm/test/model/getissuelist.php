#!/usr/bin/env php
<?php

/**

title=测试 ppmModel::getIssueList();
timeout=0
cid=0

- 执行$scanMethods @check
- 执行ppmModel模块的getIssueListTest方法，参数是42, 81, 'static', 'solved', $solvedPager  @1
- 执行$manualLineRange @10-10
- 执行$aiIssues @0
- 执行$pager->recTotal @1
- 执行ppmModel模块的getIssueListTest方法，参数是42, 81, 'unknown', 'wait', $invalidPager  @0
- 执行ppmModel模块的getIssueListTest方法，参数是42, 81, 'scan', 'all', $scanPager  @0
- 执行$emptyPager->recTotal @0
- 执行ppmModel模块的getIssueListTest方法，参数是42, 81, 'static', 'all', $allPager  @2
- 执行ppmModel模块的getIssueListTest方法，参数是42, 81, 'static', '', $emptyStatusPager  @2
- 执行ppmModel模块的getIssueListTest方法，参数是42, 81, 'static', 'todo', $todoPager  @0
- 执行ppmModel模块的getIssueListTest方法，参数是42, 81, 'static', 'solving', $solvingPager  @0
- 执行ppmModel模块的getIssueListTest方法，参数是42, 81, 'static', 'bug', $bugPager  @1
- 执行ppmModel模块的getIssueListTest方法，参数是42, 81, 'manual', 'converted', $convertedPager  @1
- 执行ppmModel模块的getIssueListTest方法，参数是42, 81, 'custom', 'wait', $customPager  @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

global $app, $config, $lang;
$app->loadClass('pager', true);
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
zenData('bug')->gen(0);
zenData('ops_scan_issues')->loadYaml('ops_scan_issues', false, 2)->gen(4);
zenData('bug')->loadYaml('bug', false, 2)->gen(2);

$config->ppm->issueStatusList['static'][] = 'bug';
$config->ppm->issueStatusList['manual'][] = 'converted';
$config->ppm->issueScanMethods['custom'] = array('ai');
$config->ppm->issueStatusMaps['custom']  = array('wait' => 'wait');

su('admin');

$ppmModel = new ppmModelTest();

$pager = new pager(0, 20, 1, 'static');
$scanIssues = $ppmModel->getIssueListTest(42, 81, 'static', 'wait', $pager);
$scanMethods = is_array($scanIssues) ? implode(',', array_column($scanIssues, 'scanMethod')) : '';
r($scanMethods) && p() && e('check');

$solvedPager = new pager(0, 20, 1, 'solved');
r(count((array)$ppmModel->getIssueListTest(42, 81, 'static', 'solved', $solvedPager))) && p() && e('1');

$manualPager = new pager(0, 20, 1, 'manual');
$manualIssues = $ppmModel->getIssueListTest(42, 81, 'manual', 'all', $manualPager);
$manualLineRange = is_array($manualIssues) && isset($manualIssues[4]) ? str_replace('#', '', $manualIssues[4]->lineRange) : '';
r($manualLineRange) && p() && e('10-10');

$aiPager = new pager(0, 20, 1, 'ai');
$aiIssues = $ppmModel->getIssueListTest(42, 81, 'ai', 'wait', $aiPager);
r(count((array)$aiIssues)) && p() && e('0');

r($pager->recTotal) && p() && e('1');

$invalidPager = new pager(0, 20, 1, 'invalid');
r(count((array)$ppmModel->getIssueListTest(42, 81, 'unknown', 'wait', $invalidPager))) && p() && e('0');

$scanPager = new pager(0, 20, 1, 'scan');
r(count((array)$ppmModel->getIssueListTest(42, 81, 'scan', 'all', $scanPager))) && p() && e('0');

$emptyPager = new pager(0, 20, 1, 'empty');
$ppmModel->getIssueListTest(42, 81, 'static', 'closed', $emptyPager);
r($emptyPager->recTotal) && p() && e('0');

$allPager = new pager(0, 20, 1, 'all');
r(count((array)$ppmModel->getIssueListTest(42, 81, 'static', 'all', $allPager))) && p() && e('2');

$emptyStatusPager = new pager(0, 20, 1, 'emptyStatus');
r(count((array)$ppmModel->getIssueListTest(42, 81, 'static', '', $emptyStatusPager))) && p() && e('2');

$todoPager = new pager(0, 20, 1, 'todo');
r(count((array)$ppmModel->getIssueListTest(42, 81, 'static', 'todo', $todoPager))) && p() && e('0');

$solvingPager = new pager(0, 20, 1, 'solving');
r(count((array)$ppmModel->getIssueListTest(42, 81, 'static', 'solving', $solvingPager))) && p() && e('0');

$bugPager = new pager(0, 20, 1, 'bug');
r(count((array)$ppmModel->getIssueListTest(42, 81, 'static', 'bug', $bugPager))) && p() && e('1');

$convertedPager = new pager(0, 20, 1, 'converted');
r(count((array)$ppmModel->getIssueListTest(42, 81, 'manual', 'converted', $convertedPager))) && p() && e('1');

$customPager = new pager(0, 20, 1, 'custom');
r(count((array)$ppmModel->getIssueListTest(42, 81, 'custom', 'wait', $customPager))) && p() && e('1');
