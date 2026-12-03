#!/usr/bin/env php
<?php

/**

title=ac_of_weekly_all_in_waterfall
timeout=0
cid=1

- 测试分组数。 @7
- 测试项目1。第0条的value属性 @8.5
- 测试融合瀑布项目11。第0条的value属性 @6
- 测试IPD项目200。第0条的value属性 @4

*/
include dirname(__FILE__, 7) . '/test/lib/init.php';
include dirname(__FILE__, 4) . '/lib/calc.unittest.class.php';

zendata('project')->loadYaml('waterfall', true, 4)->gen(10, true, false);
zendata('effort')->loadYaml('effort_ac', true, 4)->gen(1000, true, false);
zendata('project')->loadYaml('waterfallplus', true, 4)->gen(1, false, false);
zendata('effort')->loadYaml('effort_ac_waterfallplus', true, 4)->gen(1, false, false);
zendata('project')->loadYaml('ipd', true, 4)->gen(1, false, false);
zendata('effort')->loadYaml('effort_ac_ipd', true, 4)->gen(1, false, false);

$metric = new metricTest();
$calc   = $metric->calcMetric(__FILE__);

r(count($calc->getResult())) && p('') && e('7'); // 测试分组数。

r($calc->getResult(array('project' => '1', 'year' => '2024', 'week' => '05')))  && p('0:value') && e('8.5'); // 测试项目1。
r($calc->getResult(array('project' => '11', 'year' => '2024', 'week' => '05'))) && p('0:value') && e('6');   // 测试融合瀑布项目11。
r($calc->getResult(array('project' => '200', 'year' => '2024', 'week' => '05'))) && p('0:value') && e('4');   // 测试IPD项目200。
