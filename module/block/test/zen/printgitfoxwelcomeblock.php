#!/usr/bin/env php
<?php

/**

title=测试 blockZen::printGitfoxWelcomeBlock();
timeout=0
cid=0

- 步骤1：验证与我相关包含三个统计项 @1
- 步骤2：验证待我评审数量正确 @1
- 步骤3：验证我发起的评审数量正确 @2
- 步骤4：验证待我解决的问题数量正确 @2
- 步骤5：验证不再展示指派给我 @0
- 步骤6：验证欢迎语包含陪伴时长 @1

*/

// 1. 导入依赖（路径固定，不可修改）
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

global $app, $config, $lang, $tester;

// 2. 模拟GitFox独立版本
$config->edition = 'gitfox';
$config->vision  = 'gitfox';
$app->rawModule = 'block';
$app->rawMethod = 'printGitfoxWelcomeBlock';
$app->setMethodName('printGitfoxWelcomeBlock');
$app->loadLang('block');
$app->loadLang('ppm');
$app->loadLang('codescan');
$lang->codescan->createBug       = '转Bug';
$lang->codescan->ignoreIssue     = '忽略扫描问题';
$lang->codescan->aiIgnoreIssue   = '忽略AI扫描问题';
$lang->codescan->activeIssue     = '激活扫描问题';
$lang->codescan->notice->confirmActivateIssue = '确认激活扫描问题？';

// 3. 数据准备
zenData('user')->gen(0);
zenData('entry')->gen(0);
zenData('ops_ppm')->gen(0);
zenData('ops_request_reviewers')->gen(0);
zenData('ops_scan_issues')->gen(0);

zendata('user')->loadYaml('user_printwelcomeblock', false, 2)->gen(10);
zendata('company')->loadYaml('company_printwelcomeblock', false, 2)->gen(1);
zenData('entry')->loadYaml('entry', false, 2)->gen(1);
zenData('ops_ppm')->loadYaml('ops_ppm', false, 2)->gen(4);
zenData('ops_request_reviewers')->loadYaml('ops_request_reviewers', false, 2)->gen(1);
zenData('ops_scan_issues')->loadYaml('ops_scan_issues', false, 2)->gen(5);

su('admin');

// 4. 创建测试实例（变量名与模块名一致）
$blockTest = new blockZenTest();

/* GitFox版本的欢迎语与统计项语言项。 */
$extLangPath = $tester->app->getModuleExtPath('block', 'lang');
include $extLangPath['common'] . 'zh-cn/gitfox.php';

$result = $blockTest->printGitfoxWelcomeBlockTest('1年2月3天', '06:00');

// 5. 强制要求：必须包含至少5个测试步骤
r(isset($result->reviewByMe['reviewByMe']) && isset($result->reviewByMe['myCreatedReview']) && isset($result->reviewByMe['myIssue'])) && p() && e('1'); // 步骤1：验证与我相关包含三个统计项
r($result->reviewByMe['reviewByMe']['number'])      && p() && e('1'); // 步骤2：验证待我评审数量正确
r($result->reviewByMe['myCreatedReview']['number']) && p() && e('2'); // 步骤3：验证我发起的评审数量正确
r($result->reviewByMe['myIssue']['number'])         && p() && e('2'); // 步骤4：验证待我解决的问题数量正确
r(count($result->assignToMe))                       && p() && e('0'); // 步骤5：验证不再展示指派给我
r(strpos($result->welcomeSummary, '1年2月3天') !== false) && p() && e('1'); // 步骤6：验证欢迎语包含陪伴时长
