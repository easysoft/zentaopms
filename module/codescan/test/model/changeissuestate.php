#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

global $tester;
$tester->dao->query('TRUNCATE TABLE ' . TABLE_ACTION);
$tester->dao->query('TRUNCATE TABLE ' . TABLE_ACTIONRECENT);
$tester->dao->query('TRUNCATE TABLE ' . TABLE_SCANISSUE);

/**

title=测试 codescanModel->changeIssueState();
timeout=0
cid=0

- 单个问题标记为已解决返回成功  @1
- 批量问题标记为已解决返回成功  @1
- 批量提交为每个问题各写一条操作历史  @3
- 批量的操作历史动作名为 solvedScanIssue（入库转小写）  @solvedscanissue
- 激活回激活态返回成功  @1
- 零号问题提交仍返回成功  @1
- 非法状态提交仍返回成功  @1

*/

su('admin');
$test = new codescanModelTest();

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

$batchActions = $tester->dao->select('`id`,`action`')->from(TABLE_ACTION)
    ->where('objectType')->eq('codescanissue')
    ->andWhere('objectID')->in('3,4,5')
    ->fetchAll('id');
r(count($batchActions)) && p() && e('3');
r(reset($batchActions)->action) && p() && e('solvedscanissue');

r($changeIssueState(6, 'wait')) && p() && e('1');
r($changeIssueState(0, 'wait')) && p() && e('1');
r($changeIssueState(7, 'fixed')) && p() && e('1');
