#!/usr/bin/env php
<?php

/**

title=cv_weekly_in_waterfall
timeout=0
cid=1

- 测试分组数。 @6
- 测试项目1。第0条的value属性 @108.4647
- 测试IPD项目200。第0条的value属性 @1.5

*/
include dirname(__FILE__, 7) . '/test/lib/init.php';
include dirname(__FILE__, 4) . '/lib/calc.unittest.class.php';

zendata('project')->loadYaml('waterfall', true, 4)->gen(10, true, false);
zendata('project')->loadYaml('stage', true, 4)->gen(40, false, false);
zendata('task')->loadYaml('task_waterfall', true, 4)->gen(1000, true, false);
zendata('effort')->loadYaml('effort_ac', true, 4)->gen(1000, true, false);
zendata('project')->loadYaml('ipd', true, 4)->gen(1, false, false);
zendata('project')->loadYaml('stage_ipd', true, 4)->gen(1, false, false);
zendata('task')->loadYaml('task_waterfall_ipd', true, 4)->gen(1, false, false);
zendata('effort')->loadYaml('effort_ac_ipd', true, 4)->gen(1, false, false);

$metric = new metricTest();
$calc   = $metric->calcMetric(__FILE__);

r(count($metric->getReuseCalcResult($calc))) && p('') && e('6'); // 测试分组数。

r($metric->getReuseCalcResult($calc, array('project' => '1', 'year' => '2024', 'week' => '05'))) && p('0:value') && e('108.4647'); // 测试项目1。
r($metric->getReuseCalcResult($calc, array('project' => '200', 'year' => '2024', 'week' => '05'))) && p('0:value') && e('1.5');   // 测试IPD项目200。
