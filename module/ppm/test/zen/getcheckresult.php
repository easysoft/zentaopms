#!/usr/bin/env php
<?php

/**

title=测试 ppmZen::getCheckResult();
timeout=0
cid=0

- 返回合并检查结果对象且冲突文件为数组 @1
- 人工审查的未解决缺陷命中指定类型规则 @1
- 指定类型规则提示展示问题类型文案 @1
- 未解决指定类型规则不生成缺失类型文案 @1
- 人工审查的未解决性能问题命中指定类型规则 @1
- 静态扫描的未解决缺陷不命中人工审查规则 @1
- 静态扫描问题不生成人工审查指定类型提示 @1
- 全部问题规则不因静态扫描问题阻止合并 @1
- 人工审查的未解决缺陷命中全部问题规则 @1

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

/* 只验证核心评审流程逻辑，避免站点扩展配置未同步时产生干扰。 */
$extensionLevel = $config->framework->extensionLevel;
$config->framework->extensionLevel = 0;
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

$app->loadTarget('reporeviewflow');
$config->framework->extensionLevel = $extensionLevel;

$ppmZen = new ppmZenTest();
$defectPPM = (object)array('id' => 9101, 'repoID' => 42, 'targetRepoID' => 42, 'sourceBranch' => 'feature/demo', 'targetBranch' => 'release/main', 'reviewStatus' => 'pending');
$performancePPM = (object)array('id' => 9102, 'repoID' => 42, 'targetRepoID' => 42, 'sourceBranch' => 'feature/performance', 'targetBranch' => 'release/performance', 'reviewStatus' => 'pending');

$issues = array((object)array('status' => 'wait', 'type' => 'defect', 'scanMethod' => 'manual'));
$result = $ppmZen->getCheckResultTest($defectPPM, 'approved', $issues);
r(is_object($result) && isset($result->conflictFiles) && is_array($result->conflictFiles)) && p() && e('1');
r(strpos($result->message, '有未解决的缺陷类型的问题，请先解决。') !== false) && p() && e('1');
r(strpos($result->message, '缺陷') !== false) && p() && e('1');
r(strpos($result->message, '有未解决的类型的问题') === false) && p() && e('1');

$issues = array((object)array('status' => 'wait', 'category' => 'performance', 'scanMethod' => 'manual'));
$result = $ppmZen->getCheckResultTest($performancePPM, 'approved', $issues);
r(strpos($result->message, '性能问题') !== false) && p() && e('1');
r(strpos($result->message, '有未解决的类型的问题') === false) && p() && e('1');

$issues = array((object)array('status' => 'wait', 'type' => 'defect', 'scanMethod' => 'static'));
$result = $ppmZen->getCheckResultTest($defectPPM, 'approved', $issues);
r(strpos($result->message, '有未解决的缺陷类型的问题') === false) && p() && e('1');
r(strpos($result->message, '缺陷') === false) && p() && e('1');

$flowDefinition = '{"reviewFlow":{"issues":{"addressOption":"allMustBeSolved","mandatoryType":[]}}}';
$ppmZen->instance->dao->update(TABLE_REVIEWFLOW)->set('definition')->eq($flowDefinition)->where('id')->eq(9301)->exec();

$issues = array((object)array('status' => 'wait', 'type' => 'defect', 'scanMethod' => 'static'));
$result = $ppmZen->getCheckResultTest($defectPPM, 'approved', $issues);
r(strpos($result->message, '有未解决的问题') === false) && p() && e('1');

$issues = array((object)array('status' => 'wait', 'type' => 'defect', 'scanMethod' => 'manual'));
$result = $ppmZen->getCheckResultTest($defectPPM, 'approved', $issues);
r(strpos($result->message, '有未解决的问题') !== false) && p() && e('1');
