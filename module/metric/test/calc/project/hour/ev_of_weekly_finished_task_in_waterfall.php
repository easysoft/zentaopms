#!/usr/bin/env php
<?php

/**

title=ev_of_weekly_finished_task_in_waterfall
timeout=0
cid=1

- 测试分组数。 @2
- 测试项目1。第0条的value属性 @930.45
- 测试IPD项目200。第0条的value属性 @10

*/
include dirname(__FILE__, 7) . '/test/lib/init.php';
include dirname(__FILE__, 4) . '/lib/calc.unittest.class.php';

zendata('project')->loadYaml('waterfall', true, 4)->gen(10, true, false);
zendata('project')->loadYaml('stage', true, 4)->gen(40, false, false);
zendata('task')->loadYaml('task_waterfall', true, 4)->gen(1000, true, false);
zendata('project')->loadYaml('ipd', true, 4)->gen(1, false, false);
zendata('project')->loadYaml('stage_ipd', true, 4)->gen(1, false, false);
zendata('task')->loadYaml('task_waterfall_ipd', true, 4)->gen(1, false, false);

$metric = new metricTest();
$calc   = $metric->calcMetric(__FILE__);

r(count($calc->getResult())) && p('') && e('2'); // 测试分组数。
r($calc->getResult(array('project' => '1', 'year' => '2024', 'week' => '05'))) && p('0:value') && e('930.45'); // 测试项目1。
r($calc->getResult(array('project' => '200', 'year' => '2024', 'week' => '05'))) && p('0:value') && e('10');    // 测试IPD项目200。
