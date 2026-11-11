#!/usr/bin/env php
<?php

/**

title=测试 ppmZen::getCheckResult();
timeout=0
cid=0

- 执行$result @1
- 执行conflictFiles) && is_array($result模块的conflictFiles方法  @1
- 执行$result->message, '有未解决的缺陷类型的问题，请先解决。') !== false @1
- 执行$result->message, '缺陷') !== false @1
- 执行$result->message, '有未解决的类型的问题') === false @1
- 执行$result->message, '性能问题') !== false @1
- 执行$result->message, '有未解决的类型的问题') === false @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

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

zenData('entry')->loadYaml('entry', false, 2)->gen(1);
zenData('user')->gen(3);

zenData('ops_ppm')->gen(0);
zenData('ops_branch_ruleset')->gen(0);
zenData('ops_review_flow')->gen(0);

zenData('ops_ppm')->loadYaml('ops_ppm', false, 2)->gen(2);
zenData('ops_branch_ruleset')->loadYaml('ops_branch_ruleset', false, 2)->gen(2);
zenData('ops_review_flow')->loadYaml('reviewflows', false, 2)->gen(2);

su('admin');

$lang->codescan->typeList['performance'] = '性能问题';

/* 采用核心评审流程模型验证核心 getCheckResult 逻辑，避免定制扩展调用不存在的方法。 */
$extensionLevel = $config->framework->extensionLevel;
$config->framework->extensionLevel = 0;
$app->loadTarget('reporeviewflow');
$config->framework->extensionLevel = $extensionLevel;

$ppmZen = new ppmZenTest();
$defectPPM = (object)array('id' => 9101, 'repoID' => 42, 'targetRepoID' => 42, 'sourceBranch' => 'feature/demo', 'targetBranch' => 'release/main', 'reviewStatus' => 'pending');
$performancePPM = (object)array('id' => 9102, 'repoID' => 42, 'targetRepoID' => 42, 'sourceBranch' => 'feature/performance', 'targetBranch' => 'release/performance', 'reviewStatus' => 'pending');

$issues = array((object)array('status' => 'wait', 'type' => 'defect'));
$result = $ppmZen->getCheckResultTest($defectPPM, 'approved', $issues);
r(is_object($result)) && p() && e('1');
r(isset($result->conflictFiles) && is_array($result->conflictFiles)) && p() && e('1');
r(strpos($result->message, '有未解决的缺陷类型的问题，请先解决。') !== false) && p() && e('1');
r(strpos($result->message, '缺陷') !== false) && p() && e('1');
r(strpos($result->message, '有未解决的类型的问题') === false) && p() && e('1');

$issues = array((object)array('status' => 'wait', 'category' => 'performance'));
$result = $ppmZen->getCheckResultTest($performancePPM, 'approved', $issues);
r(strpos($result->message, '性能问题') !== false) && p() && e('1');
r(strpos($result->message, '有未解决的类型的问题') === false) && p() && e('1');
