#!/usr/bin/env php
<?php

/**

title=测试 projectTao::shiftPathIdList();
timeout=0
cid=0

- 步骤1：path和自身合并 @3,1,2

- 步骤2：没有path时只保留自身 @8
- 步骤3：多条记录去重合并 @2,1,6

- 步骤4：空列表 @none
- 步骤5：path里的项目编号也保留 @20,10

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

zenData('user')->gen(5);
su('admin');

$one = new stdclass();
$one->id = 3;
$one->path = ',1,2,3,';

$onlyId = new stdclass();
$onlyId->id = 8;
$onlyId->path = '';

$first = new stdclass();
$first->id = 2;
$first->path = ',1,2,';

$second = new stdclass();
$second->id = 6;
$second->path = ',1,2,6,';

$stage = new stdclass();
$stage->id = 20;
$stage->path = ',10,20,';

$projectTest = new projectTaoTest();

r($projectTest->shiftPathIdListTest(array($one))) && p() && e('3,1,2'); // 步骤1：path和自身合并
r($projectTest->shiftPathIdListTest(array($onlyId))) && p() && e('8'); // 步骤2：没有path时只保留自身
r($projectTest->shiftPathIdListTest(array($first, $second))) && p() && e('2,1,6'); // 步骤3：多条记录去重合并
r($projectTest->shiftPathIdListTest(array())) && p() && e('none'); // 步骤4：空列表
r($projectTest->shiftPathIdListTest(array($stage))) && p() && e('20,10'); // 步骤5：path里的项目编号也保留