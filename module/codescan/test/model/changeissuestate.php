#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
<<<<<<< HEAD

global $tester;
$tester->dao->query('TRUNCATE TABLE ' . TABLE_ACTION);
$tester->dao->query('TRUNCATE TABLE ' . TABLE_ACTIONRECENT);
$tester->dao->query('TRUNCATE TABLE ' . TABLE_SCANISSUE);
=======
zenData('entry')->loadYaml('entry', false, 2)->gen(1, true, false);
zenData('ops_scan_issues')->loadYaml('scanissue', false, 2)->gen(6);

$company = zenData('company');
$company->id->range('1');
$company->name->range('禅道软件');
$company->admins->prefix(',')->range('admin')->postfix(',');
$company->guest->range('0');
$company->gen(1);

global $app, $lang;
$app->rawModule = 'codescan';
$app->rawMethod = 'changeIssueState';
$app->setMethodName('changeIssueState');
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

$space = zenData('ops_space');
$space->id->range('1');
$space->name->range('codescan-space');
$space->code->range('codescan-space');
$space->acl->range('open');
$space->auth->range('extend');
$space->deleted->range('0');
$space->gen(1);

$spaceUser = zenData('ops_spaceuser');
$spaceUser->space->range('1');
$spaceUser->account->range('admin');
$spaceUser->role->range('manager');
$spaceUser->gen(1);

$repo = zenData('ops_repo');
$repo->id->range('24');
$repo->spaceID->range('1');
$repo->product->range('1');
$repo->name->range('codescan-repo');
$repo->gitUID->range('codescan-repo-uid');
$repo->status->range('active');
$repo->deleted->range('0');
$repo->gen(1);

zenData('action')->gen(0);
zenData('actionrecent')->gen(0);
>>>>>>> 5a107c5a4f5b3e13c67400125790b69fbcf92aab

/**

title=测试 codescanModel->changeIssueState();
timeout=0
cid=0

- 单个问题标记为已解决返回成功 @1,0
- 批量问题标记为已解决返回成功 @1,0
- 批量提交为每个问题各写一条操作历史 @4
- 批量的操作历史动作名为 solvedscanissue @solvedscanissue
- 激活回等待态返回成功 @1,0
- 设置忽略日期时写入 ignoreScanIssue 操作 @1
- 人工审查问题的操作对象类型为 scanissue @scanissue
- 非法状态返回失败并记录错误 @0,1

*/

su('admin');
$test = new codescanModelTest();

<<<<<<< HEAD
$model = new class extends codescanModel
{
    public function loadModel($moduleName, $appName = ''): object|bool
    {
        if($moduleName != 'gitfox') return parent::loadModel($moduleName, $appName);

        $gitfox = new class
        {
            public function request($url, $method = 'GET', $data = array(), $parseResponse = true, string $account = '')
            {
                return new stdclass();
            }
        };
        $this->gitfox = $gitfox;
        return $gitfox;
    }

    public function getScanIssue(int $issueID, bool $showBug = true): object|array|bool
    {
        $issue = new stdclass();
        $issue->repoID = 24;
        return $issue;
    }
};

$changeIssueState = function($issueIdList, string $status, string $solution = '', string $solutionDate = '', int $ignoreDate = 0) use ($model)
{
    $result = $model->changeIssueState($issueIdList, $status, $solution, $solutionDate, $ignoreDate);
    return dao::isError() ? array() : $result;
};

r($changeIssueState(1, 'solved', 'fixed', '2026-07-01', 0)) && p() && e('1');
r($changeIssueState(array(3, 4, 5), 'solved', 'duplicate', '2026-07-02', 0)) && p() && e('1');
=======
r($test->changeIssueStateTest(1, 'solved', 'fixed', '2026-07-01 00:00:00')) && p('result,error') && e('1,0');
r($test->changeIssueStateTest(array(3, 4, 5), 'solved', 'duplicate', '2026-07-02 00:00:00')) && p('result,error') && e('1,0');
>>>>>>> 5a107c5a4f5b3e13c67400125790b69fbcf92aab

$batchActions = $tester->dao->select('`id`,`action`')->from(TABLE_ACTION)
    ->where('objectType')->eq('codescanissue')
    ->andWhere('objectID')->in('1,3,4,5')
    ->fetchAll('id');
r(count($batchActions)) && p() && e('4');
r(implode(',', array_unique(array_column($batchActions, 'action')))) && p() && e('solvedscanissue');

<<<<<<< HEAD
r($changeIssueState(6, 'wait')) && p() && e('1');
r($changeIssueState(0, 'wait')) && p() && e('1');
r($changeIssueState(7, 'fixed')) && p() && e('1');
=======
r($test->changeIssueStateTest(2, 'wait')) && p('result,error') && e('1,0');
r($test->changeIssueStateTest(2, 'wait', '', '', 7)) && p('result,error') && e('1,0');
r(count($tester->dao->select('id')->from(TABLE_ACTION)->where('objectID')->eq(2)->andWhere('action')->eq('ignorescanissue')->fetchAll())) && p() && e('1');
r($test->changeIssueStateTest(6, 'wait')) && p('result,error') && e('1,0');
r($tester->dao->select('objectType')->from(TABLE_ACTION)->where('objectID')->eq(6)->fetch('objectType')) && p() && e('scanissue');
r($test->changeIssueStateTest(6, 'fixed')) && p('result,error') && e('0,1');
>>>>>>> 5a107c5a4f5b3e13c67400125790b69fbcf92aab
