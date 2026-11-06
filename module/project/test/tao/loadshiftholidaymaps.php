#!/usr/bin/env php
<?php

/**

title=测试 projectTao::loadShiftHolidayMaps();
timeout=0
cid=0

- 步骤1：首次加载区间内的节假日和补班 @2026-03-01,2026-03-31|2026-03-09|2026-03-07

- 步骤2：请求落在已加载区间内时不缩小缓存 @2026-03-01,2026-03-31|2026-03-09|2026-03-07

- 步骤3：结束日期超出缓存时向后扩展 @2026-03-01,2026-06-15|2026-03-09,2026-06-01|2026-03-07

- 步骤4：开始日期超出缓存时向前扩展 @2026-02-01,2026-06-15|2026-03-09,2026-06-01|2026-03-07

- 步骤5：扩展后再次命中缓存，区间不变 @2026-02-01,2026-06-15|2026-03-09,2026-06-01|2026-03-07

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

zenData('user')->gen(5);
$holiday = zenData('holiday');
$holiday->id->range('1-3');
$holiday->name->range('假期1,补班1,假期2');
$holiday->type->range('holiday,working,holiday');
$holiday->begin->range('`2026-03-09`,`2026-03-07`,`2026-06-01`');
$holiday->end->range('`2026-03-09`,`2026-03-07`,`2026-06-01`');
$holiday->gen(3);
su('admin');

$projectTest = new projectTaoTest();

r($projectTest->loadShiftHolidayMapsTest('2026-03-01', '2026-03-31')) && p() && e('2026-03-01,2026-03-31|2026-03-09|2026-03-07'); // 步骤1：首次加载区间内的节假日和补班
r($projectTest->loadShiftHolidayMapsTest('2026-03-08', '2026-03-10')) && p() && e('2026-03-01,2026-03-31|2026-03-09|2026-03-07'); // 步骤2：请求落在已加载区间内时不缩小缓存
r($projectTest->loadShiftHolidayMapsTest('2026-03-20', '2026-06-15')) && p() && e('2026-03-01,2026-06-15|2026-03-09,2026-06-01|2026-03-07'); // 步骤3：结束日期超出缓存时向后扩展
r($projectTest->loadShiftHolidayMapsTest('2026-02-01', '2026-03-20')) && p() && e('2026-02-01,2026-06-15|2026-03-09,2026-06-01|2026-03-07'); // 步骤4：开始日期超出缓存时向前扩展
r($projectTest->loadShiftHolidayMapsTest('2026-04-01', '2026-04-30')) && p() && e('2026-02-01,2026-06-15|2026-03-09,2026-06-01|2026-03-07'); // 步骤5：扩展后再次命中缓存，区间不变