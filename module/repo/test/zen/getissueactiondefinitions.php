#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

/**

title=测试 repoZen::getIssueActionDefinitions();
timeout=0
cid=0

- 步骤1：人工审查问题生成解决和关闭动作 @resolve,close
- 步骤2：人工审查问题使用人工审查处理方法 @resolveManualIssue,closeManualIssue
- 步骤3：静态扫描问题使用通用问题处理方法 @resolveIssue,closeIssue
- 步骤4：AI问题使用通用问题处理方法 @resolveIssue,closeIssue
- 步骤5：未知问题类型回退到通用问题处理方法 @resolveIssue,closeIssue
- 步骤6：无问题权限的普通用户不能获得操作定义 @0

*/

global $app, $config;

$app->rawModule = 'repo';
$app->rawMethod = 'review';
$app->setMethodName('review');
$app->loadLang('repo');
$app->loadLang('codescan');
$app->loadLang('bug');

/* 核心方法的操作定义来自核心表格配置，测试时预加载核心配置。 */
$extensionLevel = $config->framework->extensionLevel;
$config->framework->extensionLevel = 0;
$app->loadConfig('codescan', '', true);
$app->loadConfig('repo', '', true);
$config->framework->extensionLevel = $extensionLevel;

zenData('user')->gen(3);
zenData('group')->gen(0);
zenData('usergroup')->gen(0);
zenData('grouppriv')->gen(0);

$test = new repoZenTest();
su('admin');

$manualDefinitions = $test->getIssueActionDefinitionsTest('manual');
r(implode(',', array_keys($manualDefinitions))) && p() && e('resolve,close'); // 步骤1：人工审查问题生成解决和关闭动作
r(implode(',', array_column($manualDefinitions, 'method'))) && p() && e('resolveManualIssue,closeManualIssue'); // 步骤2：人工审查问题使用人工审查处理方法

$staticDefinitions = $test->getIssueActionDefinitionsTest('check');
r(implode(',', array_column($staticDefinitions, 'method'))) && p() && e('resolveIssue,closeIssue'); // 步骤3：静态扫描问题使用通用问题处理方法

$aiDefinitions = $test->getIssueActionDefinitionsTest('ai');
r(implode(',', array_column($aiDefinitions, 'method'))) && p() && e('resolveIssue,closeIssue'); // 步骤4：AI问题使用通用问题处理方法

$unknownDefinitions = $test->getIssueActionDefinitionsTest('unknown');
r(implode(',', array_column($unknownDefinitions, 'method'))) && p() && e('resolveIssue,closeIssue'); // 步骤5：未知问题类型回退到通用问题处理方法

su('user1');
$limitedDefinitions = $test->getIssueActionDefinitionsTest('manual');
r(count($limitedDefinitions)) && p() && e('0'); // 步骤6：无问题权限的普通用户不能获得操作定义
