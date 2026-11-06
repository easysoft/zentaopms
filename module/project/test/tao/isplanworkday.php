#!/usr/bin/env php
<?php

/**

title=测试 projectTao::isPlanWorkday();
timeout=0
cid=0

- 步骤1：补班优先算工作日 @1
- 步骤2：节假日不算工作日 @0
- 步骤3：日历把周六标成工作日 @1
- 步骤4：日历未包含周日 @0
- 步骤5：未配置日历时周一是工作日 @1
- 步骤6：未配置日历时周六休息 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

zenData('user')->gen(5);
su('admin');

global $config;
$config->execution->weekend = 2;
$config->execution->restDay = 0;

$projectTest = new projectTaoTest();

r($projectTest->isPlanWorkdayTest('2026-03-07', array(), array('2026-03-07' => true), array('2026-03-07' => true), false)) && p() && e('1'); // 步骤1：补班优先算工作日
r($projectTest->isPlanWorkdayTest('2026-03-09', array(), array('2026-03-09' => true), array(), false)) && p() && e('0'); // 步骤2：节假日不算工作日
r($projectTest->isPlanWorkdayTest('2026-03-07', array('1' => true), array(), array(), true)) && p() && e('1'); // 步骤3：日历把周六标成工作日
r($projectTest->isPlanWorkdayTest('2026-03-08', array('1' => true), array(), array(), true)) && p() && e('0'); // 步骤4：日历未包含周日
r($projectTest->isPlanWorkdayTest('2026-03-09', array(), array(), array(), false)) && p() && e('1'); // 步骤5：未配置日历时周一是工作日
r($projectTest->isPlanWorkdayTest('2026-03-07', array(), array(), array(), false)) && p() && e('0'); // 步骤6：未配置日历时周六休息
