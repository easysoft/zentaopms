#!/usr/bin/env php
<?php

/**

title=测试 projectTao::shiftDate();
timeout=0
cid=0

- 步骤1：天数为0保持原日期 @2026-03-02
- 步骤2：零日期保持为零日期 @0000-00-00
- 步骤3：自然日后移2天 @2026-03-04
- 步骤4：自然日前移3天 @2026-02-27
- 步骤5：工作日后移1天跳过周末 @2026-03-09
- 步骤6：工作日前移1天 @2026-03-05

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

zenData('user')->gen(5);
zenData('holiday')->gen(0);
su('admin');

global $config;
$config->execution->weekend = 2;
$config->execution->restDay = 0;

$project = new stdclass();
$execution = new stdclass();
$projectTest = new projectTaoTest();

r($projectTest->shiftDateTest('2026-03-02', 0, 'backward', 'natural', $project, $execution)) && p() && e('2026-03-02'); // 步骤1：天数为0保持原日期
r($projectTest->shiftDateTest('0000-00-00', 2, 'backward', 'natural', $project, $execution)) && p() && e('0000-00-00'); // 步骤2：零日期保持为零日期
r($projectTest->shiftDateTest('2026-03-02', 2, 'backward', 'natural', $project, $execution)) && p() && e('2026-03-04'); // 步骤3：自然日后移2天
r($projectTest->shiftDateTest('2026-03-02', 3, 'forward', 'natural', $project, $execution)) && p() && e('2026-02-27'); // 步骤4：自然日前移3天
r($projectTest->shiftDateTest('2026-03-06', 1, 'backward', 'workday', $project, $execution)) && p() && e('2026-03-09'); // 步骤5：工作日后移1天跳过周末
r($projectTest->shiftDateTest('2026-03-06', 1, 'forward', 'workday', $project, $execution)) && p() && e('2026-03-05'); // 步骤6：工作日前移1天
