#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('ops_scan_issues')->loadYaml('scanissue', false, 2)->gen(2);
zenData('ops_scan_rules')->loadYaml('scanrule', false, 2)->gen(1);
zenData('ops_scan_tasks')->loadYaml('scantask', false, 2)->gen(1);
su('admin');

/**

title=测试 codescanModel->getScanIssueListByIdList();
timeout=0
cid=0

- 按问题ID列表返回两条数据并保持顺序 @2,9904
- 人工问题默认优先级取严重程度 @medium
- 人工问题默认类型取问题分类 @defect
- 人工问题 payload 按 JSON 解析为对象 @object
- 人工问题触发类型来自扫描任务 @cron
- 静态问题优先级来自扫描规则 @high
- 静态问题类型来自扫描规则 @defect
- 静态问题 payload 工具可解析 @phpstan
- 空问题 ID 列表返回空数组 @0
- 字符串问题 ID 列表按整数查询 @9904|9905
- 不存在的问题 ID 返回空数组 @0

*/

$test = new codescanModelTest();

r($test->getScanIssueListByIdListSummaryTest(array(9904, 9905))) && p('count,firstID') && e('2,9904');
r($test->getScanIssueListByIdListSummaryTest(array(9904, 9905))) && p('firstPriority') && e('medium');
r($test->getScanIssueListByIdListSummaryTest(array(9904, 9905))) && p('firstType') && e('defect');
r($test->getScanIssueListByIdListSummaryTest(array(9904, 9905))) && p('firstPayload') && e('object');
r($test->getScanIssueListByIdListSummaryTest(array(9904, 9905))) && p('firstTriggerType') && e('cron');
r($test->getScanIssueListByIdListSummaryTest(array(9904, 9905))) && p('secondRulePriority') && e('high');
r($test->getScanIssueListByIdListSummaryTest(array(9904, 9905))) && p('secondRuleType') && e('defect');
r($test->getScanIssueListByIdListSummaryTest(array(9904, 9905))) && p('secondTool') && e('phpstan');
r($test->getScanIssueListByIdListSummaryTest(array())) && p('count') && e('0');
r($test->getScanIssueListByIdListSummaryTest(array('9904', '9905'))) && p('ids') && e('9904|9905');
r($test->getScanIssueListByIdListSummaryTest(array(999999))) && p('count') && e('0');
