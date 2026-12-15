#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('entry')->loadYaml('entry', false, 2)->gen(1, true, false);
zenData('ops_scan_rules')->loadYaml('ops_scan_rules', false, 2)->gen(3);
su('admin');

/**

title=测试 codescanModel->getScanRules();
timeout=0
cid=0

- 空参数触发的无效路由返回空结果 @array,0,0,0,0
- 默认分页参数返回全部规则 @object,3,3,1,30
- 按 ID 查询返回唯一规则 @1,1,9102,php
- 按语言查询返回对应规则 @1,1,9101,java
- 按 pageSize 查询返回第一页边界数据 @2,3,1,2,9103
- 按第二页查询返回剩余规则 @1,3,2,2,9101
- 按状态查询只返回禁用规则 @1,1,9103
- 不存在的 ID 返回空数据页 @0,0,1,30,0

*/

$test = new codescanModelTest();

r($test->getScanRulesSummaryTest(array())) && p('type,count,total,page,pageSize') && e('array,0,0,0,0');
r($test->getScanRulesSummaryTest(array('page' => 1))) && p('type,count,total,page,pageSize') && e('object,3,3,1,30');
r($test->getScanRulesSummaryTest(array('id' => 9102))) && p('count,total,firstID,firstLang') && e('1,1,9102,php');
r($test->getScanRulesSummaryTest(array('lang' => 'java'))) && p('count,total,firstID,firstLang') && e('1,1,9101,java');
r($test->getScanRulesSummaryTest(array('pageSize' => 2))) && p('count,total,page,pageSize,firstID') && e('2,3,1,2,9103');
r($test->getScanRulesSummaryTest(array('page' => 2, 'pageSize' => 2))) && p('count,total,page,pageSize,firstID') && e('1,3,2,2,9101');
r($test->getScanRulesSummaryTest(array('status' => 'disabled'))) && p('count,total,firstID') && e('1,1,9103');
r($test->getScanRulesSummaryTest(array('id' => 999999))) && p('count,total,page,pageSize,firstID') && e('0,0,1,30,0');
