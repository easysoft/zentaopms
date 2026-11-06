#!/usr/bin/env php
<?php

/**

title=测试 projectTao::normalizeShiftDate();
timeout=0
cid=0

- 步骤1：日期时间取前10位 @2026-03-02
- 步骤2：零日期 @0000-00-00
- 步骤3：空字符串 @0000-00-00
- 步骤4：已经是日期 @2026-03-02
- 步骤5：带时间的零日期 @0000-00-00

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

zenData('user')->gen(5);
su('admin');

$projectTest = new projectTaoTest();

r($projectTest->normalizeShiftDateTest('2026-03-02 08:00:00')) && p() && e('2026-03-02'); // 步骤1：日期时间取前10位
r($projectTest->normalizeShiftDateTest('0000-00-00')) && p() && e('0000-00-00'); // 步骤2：零日期
r($projectTest->normalizeShiftDateTest('')) && p() && e('0000-00-00'); // 步骤3：空字符串
r($projectTest->normalizeShiftDateTest('2026-03-02')) && p() && e('2026-03-02'); // 步骤4：已经是日期
r($projectTest->normalizeShiftDateTest('0000-00-00 00:00:00')) && p() && e('0000-00-00'); // 步骤5：带时间的零日期
