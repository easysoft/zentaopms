#!/usr/bin/env php
<?php

/**

title=测试 customModel::convertStoryEstimate();
timeout=0
cid=166174

- 系数小于等于 0 时写入错误 @1
- 5 工时按 0.125 换成天后为 0.63 @0.63
- 再按 8 换回工时仍为 5 @5
- 1 工时按 0.125 换成天后为 0.13 @0.13
- 再按 8 换回工时仍为 1 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('story')->gen(0);
$storyTable = zenData('story');
$storyTable->estimate->range('5');
$storyTable->gen(1);

su('admin');

$customTester = new customModelTest();

$invalid = $customTester->convertStoryEstimateTest(0);
r(isset($invalid['scaleFactor']) ? 1 : 0) && p() && e('1'); // 系数小于等于 0 时写入错误

r($customTester->convertStoryEstimateTest(0.125)) && p() && e('0.63'); // 5 工时按 0.125 换成天后为 0.63
r($customTester->convertStoryEstimateTest(8)) && p() && e('5');        // 再按 8 换回工时仍为 5

zenData('story')->gen(0);
$storyTable = zenData('story');
$storyTable->estimate->range('1');
$storyTable->gen(1);

r($customTester->convertStoryEstimateTest(0.125)) && p() && e('0.13'); // 1 工时按 0.125 换成天后为 0.13
r($customTester->convertStoryEstimateTest(8)) && p() && e('1');        // 再按 8 换回工时仍为 1
