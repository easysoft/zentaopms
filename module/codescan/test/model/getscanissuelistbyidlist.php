#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
zenData('entry')->loadYaml('entry', false, 2)->gen(1, true, false);
zenData('ops_scan_issues')->loadYaml('scanissue', false, 2)->gen(2);
$zd_company = zenData('company');
$zd_company->id->range('1');
$zd_company->name->range('禅道软件');
$zd_company->admins->prefix(',')->range('admin')->postfix(',');
$zd_company->guest->range('0');
$zd_company->gen(1);
global $app, $lang;
$app->rawModule = 'codescan';
$app->rawMethod = 'getScanIssueListByIdList';
$app->setMethodName('getScanIssueListByIdList');
$app->loadLang('codescan');
$lang->codescan->createBug       = '转Bug';
$lang->codescan->ignoreIssue     = '忽略扫描问题';
$lang->codescan->aiIgnoreIssue   = '忽略AI扫描问题';
$lang->codescan->activeIssue     = '激活扫描问题';
$lang->codescan->notice->confirmActivateIssue = '确认激活扫描问题？';
$app->company = $dbh->query('SELECT * FROM zt_company WHERE id = 1')->fetch(PDO::FETCH_OBJ);

$zd_user = zenData('user');
$zd_user->id->range('1-1');
$zd_user->account->range('admin');
$zd_user->realname->range('admin');
$zd_user->password->range('e10adc3949ba59abbe56e057f20f883e');
$zd_user->visions->range('rnd');
$zd_user->deleted->range('0');
$zd_user->gen(1);

/**

title=测试 codescanModel->getScanIssueListByIdList();
timeout=0
cid=0

- 单个问题 ID @1
- 字符串问题 ID @1
- 存在与不存在的问题 ID @1
- 空列表 @1
- 零号和不存在的问题 ID @1

*/

su('admin');
$test = new codescanModelTest();
$getIssueIDs = function($result)
{
    if(!is_array($result)) return array();

    $issueIDs = array();
    foreach($result as $issue)
    {
        if(isset($issue->id)) $issueIDs[] = (int)$issue->id;
    }

    sort($issueIDs);
    return $issueIDs;
};
$isEmptyResponse = function($result)
{
    return $result === true || $result === array();
};

r(implode(',', $getIssueIDs($test->getScanIssueListByIdListTest(array(1))))) && p() && e('1'); // 单个问题 ID
r(implode(',', $getIssueIDs($test->getScanIssueListByIdListTest(array('1'))))) && p() && e('1'); // 字符串问题 ID
r(implode(',', $getIssueIDs($test->getScanIssueListByIdListTest(array(1, 999999))))) && p() && e('1'); // 存在与不存在的问题 ID
r($isEmptyResponse($test->getScanIssueListByIdListTest(array()))) && p() && e('1'); // 空列表
r($isEmptyResponse($test->getScanIssueListByIdListTest(array(0, 999999)))) && p() && e('1'); // 零号和不存在的问题 ID
