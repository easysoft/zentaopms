#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
zenData('entry')->loadYaml('entry', false, 2)->gen(1, true, false);
zenData('ops_scan_issues')->loadYaml('scanissue', false, 2)->gen(6);
zenData('bug')->loadYaml('bug', false, 2)->gen(1);

$company = zenData('company');
$company->id->range('1');
$company->name->range('禅道软件');
$company->admins->prefix(',')->range('admin')->postfix(',');
$company->guest->range('0');
$company->gen(1);

global $app, $lang;
$app->rawModule = 'codescan';
$app->rawMethod = 'getScanIssue';
$app->setMethodName('getScanIssue');
$app->loadLang('codescan');
$lang->codescan->createBug                   = '转Bug';
$lang->codescan->ignoreIssue                 = '忽略扫描问题';
$lang->codescan->aiIgnoreIssue               = '忽略AI扫描问题';
$lang->codescan->activeIssue                 = '激活扫描问题';
$lang->codescan->notice->confirmActivateIssue = '确认激活扫描问题？';
$app->company = $dbh->query('SELECT * FROM zt_company WHERE id = 1')->fetch(PDO::FETCH_OBJ);

$user = zenData('user');
$user->id->range('1');
$user->account->range('admin');
$user->realname->range('admin');
$user->password->range('e10adc3949ba59abbe56e057f20f883e');
$user->visions->range('rnd');
$user->deleted->range('0');
$user->gen(1);

su('admin');

/**

title=测试 codescanModel->getScanIssue();
timeout=0
cid=0

- 展示缺陷时返回问题及其关联缺陷 @1,101
- 不展示缺陷时返回问题状态和行号 @wait,20
- 查询其他问题返回对应ID @3
- 查询问题标题返回对应内容 @问题4
- 主键为0时返回空 @0
- 不存在的问题返回空 @0

*/

$test = new codescanModelTest();

r($test->getScanIssueTest(1, true)) && p('id,bugID') && e('1,101');
r($test->getScanIssueTest(2, false)) && p('status,rangeStartLine') && e('wait,20');
r($test->getScanIssueTest(3, true)) && p('id') && e('3');
r($test->getScanIssueTest(4, false)) && p('title') && e('问题4');
r($test->getScanIssueTest(0, false)) && p() && e('0');
r($test->getScanIssueTest(999, true)) && p() && e('0');
