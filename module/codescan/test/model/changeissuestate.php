#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

global $tester;
$tester->dao->query('TRUNCATE TABLE ' . TABLE_ACTION);
$tester->dao->query('TRUNCATE TABLE ' . TABLE_ACTIONRECENT);
$tester->dao->query('TRUNCATE TABLE ' . TABLE_SCANISSUE);

for($issueID = 1; $issueID <= 6; $issueID++)
{
    $issue = array(
        'id'         => $issueID,
        'issueKey'   => "issue-{$issueID}",
        'title'      => "问题{$issueID}",
        'repoID'     => 24,
        'status'     => 'wait',
        'scanMethod' => $issueID == 6 ? 'manual' : 'check',
        'deleted'    => 0
    );
    $tester->dao->insert(TABLE_SCANISSUE)->data((object)$issue)->exec();
}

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

$model = new class extends codescanModel
{
    public function loadModel($moduleName, $appName = ''): object|bool
    {
        if($moduleName != 'gitfox') return parent::loadModel($moduleName, $appName);

        $gitfox = new class
        {
            public function request($url, $method = 'GET', $data = array(), $parseResponse = true, string $account = '')
            {
                if($url == '/scan/issues/status' && !in_array($data->status, array('wait', 'solved', 'closed', 'ignore')))
                {
                    dao::$errors['status'][] = 'invalid status';
                    return false;
                }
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
        $issue->title  = "问题{$issueID}";
        return $issue;
    }
};

$changeIssueState = function($issueIdList, string $status, string $solution = '', string $solutionDate = '', int $ignoreDate = 0) use ($model)
{
    dao::$errors = array();
    $result = $model->changeIssueState($issueIdList, $status, $solution, $solutionDate, $ignoreDate);
    return array('result' => (int)$result, 'error' => dao::isError() ? 1 : 0);
};

r($changeIssueState(1, 'solved', 'fixed', '2026-07-01 00:00:00')) && p('result,error') && e('1,0');
r($changeIssueState(array(3, 4, 5), 'solved', 'duplicate', '2026-07-02 00:00:00')) && p('result,error') && e('1,0');

$batchActions = $tester->dao->select('`id`,`action`')->from(TABLE_ACTION)
    ->where('objectType')->eq('codescanissue')
    ->andWhere('objectID')->in('1,3,4,5')
    ->fetchAll('id');
r(count($batchActions)) && p() && e('4');
r(implode(',', array_unique(array_column($batchActions, 'action')))) && p() && e('solvedscanissue');

r($changeIssueState(2, 'wait')) && p('result,error') && e('1,0');
r($changeIssueState(2, 'wait', '', '', 7)) && p('result,error') && e('1,0');
r(count($tester->dao->select('id')->from(TABLE_ACTION)->where('objectID')->eq(2)->andWhere('action')->eq('ignorescanissue')->fetchAll())) && p() && e('1');
r($changeIssueState(6, 'wait')) && p('result,error') && e('1,0');
r($tester->dao->select('objectType')->from(TABLE_ACTION)->where('objectID')->eq(6)->fetch('objectType')) && p() && e('scanissue');
r($changeIssueState(6, 'fixed')) && p('result,error') && e('0,1');
