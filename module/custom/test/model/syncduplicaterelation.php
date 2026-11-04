#!/usr/bin/env php
<?php

/**

title=测试 customModel->syncDuplicateRelation();
timeout=0
cid=0

- 不是重复时不建立关联 @0
- 关闭为重复时建立「重复」关联 @1-2:3:1
- 重复目标变更时删掉旧关联建立新关联 @1-3:3:1
- 取消重复时清掉自动建立的关联 @0
- 手动建立的关联被升级为自动关联 @1-2:3:1
- 手动建立的其他关联不被删除 @1-2:3:1,1-4:3:0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('relation')->gen(0);
zenData('user')->gen(5);

su('admin');

$customTester = new customModelTest();

r($customTester->syncDuplicateRelationTest('story', 1, 0)) && p() && e('0'); // 不是重复时不建立关联
r($customTester->syncDuplicateRelationTest('story', 1, 2)) && p() && e('1-2:3:1'); // 关闭为重复时建立「重复」关联
r($customTester->syncDuplicateRelationTest('story', 1, 3)) && p() && e('1-3:3:1'); // 重复目标变更时删掉旧关联建立新关联
r($customTester->syncDuplicateRelationTest('story', 1, 0)) && p() && e('0'); // 取消重复时清掉自动建立的关联

$tester->dao->insert(TABLE_RELATION)->data(array('product' => 0, 'AType' => 'story', 'AID' => 1, 'BType' => 'story', 'BID' => 2, 'relation' => '3'))->exec();

r($customTester->syncDuplicateRelationTest('story', 1, 2)) && p() && e('1-2:3:1'); // 手动建立的关联被升级为自动关联

$tester->dao->insert(TABLE_RELATION)->data(array('product' => 0, 'AType' => 'story', 'AID' => 1, 'BType' => 'story', 'BID' => 4, 'relation' => '3'))->exec();

r($customTester->syncDuplicateRelationTest('story', 1, 2)) && p() && e('1-2:3:1,1-4:3:0'); // 手动建立的其他关联不被删除