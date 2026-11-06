#!/usr/bin/env php
<?php

/**

title=测试 projectTao::envelopeShiftDate();
timeout=0
cid=0

- 步骤1：取两边更宽的范围 @2026-03-01,2026-03-20

- 步骤2：右侧开始更早 @2026-03-01,2026-03-18

- 步骤3：左侧开始为零日期 @2026-03-05,2026-03-18

- 步骤4：左侧结束为零日期 @2026-03-02,2026-03-18

- 步骤5：两段相同 @2026-03-02,2026-03-10

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

zenData('user')->gen(5);
su('admin');

$projectTest = new projectTaoTest();

r($projectTest->envelopeShiftDateTest(array('begin' => '2026-03-02', 'end' => '2026-03-10'), array('begin' => '2026-03-01', 'end' => '2026-03-20'))) && p() && e('2026-03-01,2026-03-20'); // 步骤1：取两边更宽的范围
r($projectTest->envelopeShiftDateTest(array('begin' => '2026-03-08', 'end' => '2026-03-18'), array('begin' => '2026-03-01', 'end' => '2026-03-12'))) && p() && e('2026-03-01,2026-03-18'); // 步骤2：右侧开始更早
r($projectTest->envelopeShiftDateTest(array('begin' => '0000-00-00', 'end' => '2026-03-10'), array('begin' => '2026-03-05', 'end' => '2026-03-18'))) && p() && e('2026-03-05,2026-03-18'); // 步骤3：左侧开始为零日期
r($projectTest->envelopeShiftDateTest(array('begin' => '2026-03-02', 'end' => '0000-00-00'), array('begin' => '2026-03-05', 'end' => '2026-03-18'))) && p() && e('2026-03-02,2026-03-18'); // 步骤4：左侧结束为零日期
r($projectTest->envelopeShiftDateTest(array('begin' => '2026-03-02', 'end' => '2026-03-10'), array('begin' => '2026-03-02', 'end' => '2026-03-10'))) && p() && e('2026-03-02,2026-03-10'); // 步骤5：两段相同