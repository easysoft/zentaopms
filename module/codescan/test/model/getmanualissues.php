#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('ops_scan_issues')->loadYaml('scanissue', false, 2)->gen(7);
zenData('bug')->loadYaml('bug', false, 2)->gen(1);
su('admin');

/**

title=测试 codescanModel->getManualIssues();
timeout=0
cid=0

- 分页查询返回 repoID=24 的第一页 1 条且总数正确 @1,4,4
- 按 wait 状态过滤人工问题 @2,4
- 保留数据库中的问题正文 @&lt;p&gt;人工问题正文&lt;/p&gt;
- 非法状态返回空列表 @0
- 不存在的合并请求返回空列表 @0
- 合并请求字段存在时优先按合并请求过滤 @4,4,6
- 合并请求为 0 时回退按 repoID 过滤 @1,1,6
- 已转Bug 的问题按缺陷关联过滤 @1,1,2
- 删除的问题不计入总数 @5,5

*/

global $app;
$app->loadClass('pager', true);

$test = new codescanModelTest();

/* 分页对象会按当前模块和方法生成 cookie 名，补齐上下文避免 ucfirst(null) 告警。 */
$app->rawModule = 'codescan';
$app->rawMethod = 'getmanualissues';

$pager = new pager(0, 1, 1, 'manual');
r($test->getManualIssuesPageSummaryTest(0, 24, $pager, 'all')) && p('count,total,firstID') && e('1,4,4');

r($test->getManualIssuesSummaryTest(0, 24, 'wait')) && p('count,firstID') && e('2,4');
r($test->getManualIssuesSummaryTest(0, 24, 'wait')) && p('content') && e('&lt;p&gt;人工问题正文&lt;/p&gt;');

r($test->getManualIssuesSummaryTest(0, 24, 'unknown')) && p('count') && e('0');
r($test->getManualIssuesSummaryTest(999, 24, 'all')) && p('count') && e('0');

$ppmPager = new pager(0, 20, 1, 'ppm');
r($test->getManualIssuesPageSummaryTest(5, 24, $ppmPager, 'all')) && p('count,total,firstID') && e('4,4,6');

$repoPager = new pager(0, 20, 1, 'repo');
r($test->getManualIssuesPageSummaryTest(0, 99, $repoPager, 'all')) && p('count,total,firstID') && e('1,1,6');

$convertedPager = new pager(0, 20, 1, 'converted');
r($test->getManualIssuesPageSummaryTest(0, 24, $convertedPager, 'converted')) && p('count,total,firstID') && e('1,1,2');

$allPager = new pager(0, 20, 1, 'all');
r($test->getManualIssuesPageSummaryTest(0, 0, $allPager, 'all')) && p('count,total') && e('5,5');
