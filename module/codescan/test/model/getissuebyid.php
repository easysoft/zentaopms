#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

/**

title=测试 codescanModel->getIssueByID();
timeout=0
cid=0

- 按主键获取问题详情 @1
- 返回问题的文件路径 @/src/a.php
- 返回问题的起始行 @10
- 按主键获取第二个问题 @2
- 不限制扫描方式，扫描任务产生的问题也能取到 @check
- 只按主键查询，已删除的问题同样返回 @3

*/

zenData('ops_scan_issues')->loadYaml('scanissue', false, 2)->gen(3);

su('admin');
$test = new codescanModelTest();

$issue = $test->getIssueByIDTest(1);
r($issue->id)        && p() && e('1');
r($issue->path)      && p() && e('/src/a.php');
r($issue->startLine) && p() && e('10');

r($test->getIssueByIDTest(2)->id)         && p() && e('2');
r($test->getIssueByIDTest(2)->scanMethod) && p() && e('check');
r($test->getIssueByIDTest(3)->id)         && p() && e('3');
