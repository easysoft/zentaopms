#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('bug')->loadYaml('bug', false, 2)->gen(3);

su('admin');
zenData('bug')->gen(0);

/**

title=测试 codescanModel->getLinkedBugList();
timeout=0
cid=0

- 单个问题标识返回关联缺陷 @1
- 返回缺陷的关联问题标识正确 @1
- 多个问题标识返回全部关联缺陷 @2
- 按活动状态过滤关联缺陷 @1
- 已删除缺陷不会返回 @0
- 空问题列表返回空 @0
- 不存在的问题标识返回空 @0

*/

$test = new codescanModelTest();

r(count($test->getLinkedBugListTest(1))) && p() && e('1');
r(zget($test->getLinkedBugListTest(1), 100, new stdclass())->issueKey) && p() && e('1');
r(count($test->getLinkedBugListTest(array(1, 2)))) && p() && e('2');
r(count($test->getLinkedBugListTest(array(1, 2), 'active'))) && p() && e('1');
r(count($test->getLinkedBugListTest(3))) && p() && e('0');
r(count($test->getLinkedBugListTest(array()))) && p() && e('0');
r(count($test->getLinkedBugListTest(999))) && p() && e('0');
