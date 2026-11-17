#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

/**

title=测试 codescanModel->getManualIssues();
timeout=0
cid=0

- 分页查询返回第一页 1 条 @1
- 分页 total 正确 @4
- 按状态过滤人工问题 @2
- 正文保留数据库中的原始内容 @&lt;p&gt;人工问题正文&lt;/p&gt;
- 非人工问题不计入总数 @5
- 非法状态返回空 @0
- 合并请求字段存在时优先按合并请求过滤 @4
- 合并请求为 0 时回退按代码库过滤 @1
- 已转Bug 的问题按缺陷关联过滤 @1

*/

global $app;
$app->loadClass('pager', true);

<<<<<<< HEAD
$tester->dao->query('TRUNCATE TABLE ' . TABLE_SCANISSUE);

$issues = array(
    array('id' => 1, 'issueKey' => 'manual-1', 'repoID' => 24, 'ppmID' => 5, 'scanMethod' => 'manual', 'status' => 'wait',   'deleted' => 0, 'content' => '&lt;p&gt;人工问题正文&lt;/p&gt;'),
    array('id' => 2, 'issueKey' => 'manual-2', 'repoID' => 24, 'ppmID' => 5, 'scanMethod' => 'manual', 'status' => 'solved', 'deleted' => 0),
    array('id' => 3, 'issueKey' => 'manual-3', 'repoID' => 24, 'ppmID' => 5, 'scanMethod' => 'manual', 'status' => 'closed', 'deleted' => 0),
    array('id' => 4, 'issueKey' => 'manual-4', 'repoID' => 24, 'ppmID' => 0, 'scanMethod' => 'manual', 'status' => 'wait',   'deleted' => 0),
    array('id' => 5, 'issueKey' => 'manual-5', 'repoID' => 24, 'ppmID' => 8, 'scanMethod' => 'check',  'status' => 'wait',   'deleted' => 0),
    array('id' => 6, 'issueKey' => 'manual-6', 'repoID' => 99, 'ppmID' => 5, 'scanMethod' => 'manual', 'status' => 'closed', 'deleted' => 0)
);
foreach($issues as $issue) $tester->dao->insert(TABLE_SCANISSUE)->data((object)$issue)->exec();

/* 造一条已转Bug的缺陷，issueKey 存的是扫描问题 ID。 */
$tester->dao->delete()->from(TABLE_BUG)->where('id')->eq(1)->exec();
$tester->dao->delete()->from(TABLE_BUG)->where('issueKey')->eq('2')->exec();
$tester->dao->insert(TABLE_BUG)->data((object)array('id' => 1, 'product' => 1, 'issueKey' => '2', 'deleted' => 0))->exec();
=======
zenData('ops_scan_issues')->loadYaml('scanissue', false, 2)->gen(6);
zenData('bug')->loadYaml('bug', false, 2)->gen(1);
>>>>>>> 5a107c5a4f5b3e13c67400125790b69fbcf92aab

su('admin');
$test = new codescanModelTest();

/* 分页对象会按当前模块和方法生成 cookie 名，补齐上下文避免 ucfirst(null) 的 PHP 告警混进用例输出。 */
$app->rawModule = 'codescan';
$app->rawMethod = 'getmanualissues';

$pager = new pager(0, 1, 1, 'manual');
$all = $test->getManualIssuesTest(0, 24, $pager, 'all');
r(count($all)) && p() && e('1');
r($pager->recTotal) && p() && e('4');

$repoList = $test->getManualIssuesTest(0, 24, null, 'wait');
r(count($repoList)) && p() && e('2');

$contentIssue = zget($repoList, 1, new stdclass());
r($contentIssue->content) && p() && e('&lt;p&gt;人工问题正文&lt;/p&gt;');

/* 总数由列表的 page($pager) 算出，不再单独查 count。 */
$totalPager = new pager(0, 20, 1, 'total');

$test->getManualIssuesTest(0, 0, $totalPager, 'all');
r($totalPager->recTotal) && p() && e('5');

$unknown = $test->getManualIssuesTest(0, 24, null, 'unknown');
r(count($unknown)) && p() && e('0');

$test->getManualIssuesTest(5, 24, $totalPager, 'all');
r($totalPager->recTotal) && p() && e('4');

$test->getManualIssuesTest(0, 99, $totalPager, 'all');
r($totalPager->recTotal) && p() && e('1');

$test->getManualIssuesTest(0, 24, $totalPager, 'converted');
r($totalPager->recTotal) && p() && e('1');
