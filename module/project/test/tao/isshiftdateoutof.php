#!/usr/bin/env php
<?php

/**

title=测试 projectTao::isShiftDateOutOf();
timeout=0
cid=0

- 步骤1：开始早于下限 @1
- 步骤2：结束晚于上限 @1
- 步骤3：落在范围内 @0
- 步骤4：开始是零日期不比较 @0
- 步骤5：刚好贴边不算超出 @0
- 步骤6：只有完成日期早于下限 @1
- 步骤7：只有开始日期晚于上限 @1
- 步骤8：只有完成日期在范围内 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

zenData('user')->gen(5);
su('admin');

$projectTest = new projectTaoTest();

r($projectTest->isShiftDateOutOfTest('2026-02-28', '2026-03-10', '2026-03-01', '2026-03-31')) && p() && e('1'); // 步骤1：开始早于下限
r($projectTest->isShiftDateOutOfTest('2026-03-01', '2026-04-01', '2026-03-01', '2026-03-31')) && p() && e('1'); // 步骤2：结束晚于上限
r($projectTest->isShiftDateOutOfTest('2026-03-02', '2026-03-20', '2026-03-01', '2026-03-31')) && p() && e('0'); // 步骤3：落在范围内
r($projectTest->isShiftDateOutOfTest('0000-00-00', '2026-03-20', '2026-03-01', '2026-03-31')) && p() && e('0'); // 步骤4：开始是零日期不比较
r($projectTest->isShiftDateOutOfTest('2026-03-01', '2026-03-31', '2026-03-01', '2026-03-31')) && p() && e('0'); // 步骤5：刚好贴边不算超出
r($projectTest->isShiftDateOutOfTest('0000-00-00', '2026-02-28', '2026-03-01', '2026-03-31')) && p() && e('1'); // 步骤6：只有完成日期早于下限
r($projectTest->isShiftDateOutOfTest('2026-04-01', '0000-00-00', '2026-03-01', '2026-03-31')) && p() && e('1'); // 步骤7：只有开始日期晚于上限
r($projectTest->isShiftDateOutOfTest('0000-00-00', '2026-03-20', '2026-03-01', '2026-03-31')) && p() && e('0'); // 步骤8：只有完成日期在范围内