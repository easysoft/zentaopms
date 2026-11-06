#!/usr/bin/env php
<?php

/**

title=测试 projectTao::filterSerialShiftConflicts();
timeout=0
cid=0

- 步骤1：开源版不检查串行 @0
- 步骤2：IPD版本但项目不是IPD模型 @0
- 步骤3：允许并行时不检查 @0
- 步骤4：企业版不检查串行 @0
- 步骤5：旗舰版不检查串行 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';
include dirname(__FILE__, 2) . '/lib/shiftplan.php';

zenData('user')->gen(5);
su('admin');

global $config;
$projectTest = new projectTaoTest();

$open = shiftPlanState('limit', 'ipd', '');
$config->edition = 'open';

$scrum = shiftPlanState('limit', 'scrum', '');
$parallel = shiftPlanState('limit', 'ipd', 1);
$biz = shiftPlanState('limit', 'ipd', '');
$max = shiftPlanState('limit', 'ipd', '');

r($projectTest->filterSerialShiftConflictsTest($open)) && p() && e('0'); // 步骤1：开源版不检查串行

$config->edition = 'ipd';
r($projectTest->filterSerialShiftConflictsTest($scrum)) && p() && e('0'); // 步骤2：IPD版本但项目不是IPD模型
r($projectTest->filterSerialShiftConflictsTest($parallel)) && p() && e('0'); // 步骤3：允许并行时不检查

$config->edition = 'biz';
r($projectTest->filterSerialShiftConflictsTest($biz)) && p() && e('0'); // 步骤4：企业版不检查串行

$config->edition = 'max';
r($projectTest->filterSerialShiftConflictsTest($max)) && p() && e('0'); // 步骤5：旗舰版不检查串行
