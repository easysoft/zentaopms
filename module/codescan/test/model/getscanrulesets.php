#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

/**

title=测试 codescanModel->getScanRulesets();
timeout=0
cid=0

- 空参数查询规则集失败 @0
- 按 ID 查询规则集 @1
- 按页码查询规则集列表 @1
- 按 limit 查询规则集分页信息 @1
- 按排序查询规则集列表 @1

*/

$test = new codescanModelTest();

r($test->getScanRulesetsTest(array())) && p() && e('0');
r(is_object($result = $test->getScanRulesetsTest(array('id' => 1))) && $result->data[0]->name === 'mock-ruleset-a' && $result->data[0]->status === 'enabled' && $result->pager->total === 1) && p() && e('1');
r(is_object($result = $test->getScanRulesetsTest(array('page' => 1))) && count($result->data) === 2 && $result->data[0]->name === 'mock-ruleset-a' && $result->data[1]->name === 'mock-ruleset-b') && p() && e('1');
r(is_object($result = $test->getScanRulesetsTest(array('limit' => 10))) && $result->pager->total === 2 && $result->pager->page === 1 && $result->pager->pageSize === 30) && p() && e('1');
r(is_object($result = $test->getScanRulesetsTest(array('sort' => 'id'))) && count($result->data) === 2 && $result->data[0]->name === 'mock-ruleset-a' && $result->data[1]->name === 'mock-ruleset-b') && p() && e('1');
