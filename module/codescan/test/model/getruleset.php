#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

/**

title=测试 codescanModel->getRuleset();
timeout=0
cid=0

- 获取第一个规则集详情 @1
- 获取第二个规则集详情 @1
- 获取 0 号规则集详情失败 @0
- 获取不存在的规则集详情失败 @0
- 获取另一个不存在的规则集详情失败 @0

*/

$test = new codescanModelTest();

r(is_object($result = $test->getRulesetTest(1)) && $result->name === 'mock-ruleset-a' && $result->status === 'enabled') && p() && e('1');
r(is_object($result = $test->getRulesetTest(2)) && $result->name === 'mock-ruleset-b' && $result->status === 'enabled') && p() && e('1');
r($test->getRulesetTest(0)) && p() && e('0');
r($test->getRulesetTest(999999999)) && p() && e('0');
r($test->getRulesetTest(1000000000)) && p() && e('0');
