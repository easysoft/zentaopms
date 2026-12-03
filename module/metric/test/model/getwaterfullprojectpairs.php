#!/usr/bin/env php
<?php

/**

title=测试 metricModel::getWaterfullProjectPairs();
timeout=0
cid=17133

- 步骤1：查询rnd视域瀑布项目数量 @5
- 步骤2：rnd视域包含IPD项目 @1
- 步骤3：查询ops视域瀑布项目数量 @0
- 步骤4：查询lite视域瀑布项目数量 @0
- 步骤5：查询test视域瀑布项目数量 @0
- 步骤6：查询不存在视域瀑布项目数量 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('project')->loadYaml('project_getwaterfullprojectpairs')->gen(20, true, false);
zenData('project')->loadYaml('ipd')->gen(1, false, false);

su('admin');

$metricTest = new metricModelTest();

$rndProjects = $metricTest->getWaterfullProjectPairsTest('rnd');
r(count($rndProjects)) && p() && e('5');       // 步骤1：查询rnd视域瀑布项目数量
r(isset($rndProjects[200])) && p() && e('1');  // 步骤2：rnd视域包含IPD项目
r(count($metricTest->getWaterfullProjectPairsTest('ops'))) && p() && e('0');     // 步骤3：查询ops视域瀑布项目数量
r(count($metricTest->getWaterfullProjectPairsTest('lite'))) && p() && e('0');    // 步骤4：查询lite视域瀑布项目数量
r(count($metricTest->getWaterfullProjectPairsTest('test'))) && p() && e('0');    // 步骤5：查询test视域瀑布项目数量
r(count($metricTest->getWaterfullProjectPairsTest('notexist'))) && p() && e('0'); // 步骤6：查询不存在视域瀑布项目数量
