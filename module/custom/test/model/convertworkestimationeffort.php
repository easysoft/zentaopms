#!/usr/bin/env php
<?php

/**

title=测试 customModel::convertWorkestimationEffort();
timeout=0

- 小时换人天：每条估算的每日工时为 8，5 小时估算换成 0.63 天，单位人工成本 100 元/时换成 800 元/天 @0.63|800
- 人天换小时：每条估算的每日工时为 8，5 人天估算换成 40 小时，单位人工成本 100 元/天换成 12.5 元/时 @40|12.5
- 工时单位相同时不做换算 @5|100
- 不支持的工时单位不做换算 @5|100
- 优先按估算自身的每日工时换算：每日工时为 12，5 小时估算换成 0.42 天，单位人工成本换成 1200 元/天 @0.42|1200
- 每条估算的每日工时为 0 时回退全局每日工时换算 @0.5|1000
- 全局每日工时也不合法时按 8 换算 @1.25|400

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

/**
 * 生成工作量估算数据。
 * Seed a workestimation record.
 *
 * @param  float     $duration      估算总工时
 * @param  float     $unitLaborCost 单位人工成本
 * @param  float|int $dayHour       每条估算的每日工时
 * @access public
 * @return void
 */
function seedWorkestimation($duration, $unitLaborCost, $dayHour)
{
    $estimation = zenData('workestimation');
    $estimation->program->setNull();
    $estimation->createdBy->setNull();
    $estimation->createdDate->setNull();
    $estimation->editedBy->setNull();
    $estimation->editedDate->setNull();
    $estimation->id->range('1');
    $estimation->scale->range('0');
    $estimation->productivity->range('0');
    $estimation->duration->range((string)$duration);
    $estimation->unitLaborCost->range((string)$unitLaborCost);
    $estimation->totalLaborCost->range('0');
    $estimation->deleted->range('0');
    $estimation->dayHour->range((string)$dayHour);
    $estimation->gen(1, true, false);
}

su('admin');

$customTester = new customModelTest();

seedWorkestimation(5, 100, 8);
r($customTester->convertWorkestimationEffortTest('hour', 'day')) && p() && e('0.63|800'); // 小时换人天

seedWorkestimation(5, 100, 8);
r($customTester->convertWorkestimationEffortTest('day', 'hour')) && p() && e('40|12.5'); // 人天换小时

seedWorkestimation(5, 100, 8);
r($customTester->convertWorkestimationEffortTest('hour', 'hour')) && p() && e('5|100'); // 工时单位相同时不做换算

seedWorkestimation(5, 100, 8);
r($customTester->convertWorkestimationEffortTest('hour', 'sp')) && p() && e('5|100'); // 不支持的工时单位不做换算

seedWorkestimation(5, 100, 12);
r($customTester->convertWorkestimationEffortTest('hour', 'day')) && p() && e('0.42|1200'); // 优先按估算自身的每日工时换算

seedWorkestimation(5, 100, 0);
r($customTester->convertWorkestimationEffortTest('hour', 'day', 10)) && p() && e('0.5|1000'); // 每日工时为 0 时回退全局每日工时换算

seedWorkestimation(10, 50, 0);
r($customTester->convertWorkestimationEffortTest('hour', 'day', 0)) && p() && e('1.25|400'); // 全局每日工时也不合法时按 8 换算