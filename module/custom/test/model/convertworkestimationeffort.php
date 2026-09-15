#!/usr/bin/env php
<?php

/**

title=测试 customModel::convertWorkestimationEffort();
timeout=0

- 小时换人天：5 小时估算换成 0.63 天，单位人工成本 100 元/时换成 800 元/天 @0.63|800
- 人天换小时：0.63 天估算换成 5 小时，单位人工成本 800 元/天换成 100 元/时 @5|100
- 工时单位相同时不做换算 @5|100
- 每日工时为 0 时回退全局每日工时换算 @0.5|1000

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$estimation = zenData('workestimation');
$estimation->program->setNull();
$estimation->createdBy->setNull();
$estimation->createdDate->setNull();
$estimation->editedBy->setNull();
$estimation->editedDate->setNull();
$estimation->id->range('1');
$estimation->scale->range('0');
$estimation->productivity->range('0');
$estimation->duration->range('5');
$estimation->unitLaborCost->range('100');
$estimation->totalLaborCost->range('0');
$estimation->deleted->range('0');
$estimation->dayHour->range('8');
$estimation->gen(1);

su('admin');

$customTester = new customModelTest();

r($customTester->convertWorkestimationEffortTest('hour', 'day'))  && p() && e('0.63|800'); // 小时换人天
r($customTester->convertWorkestimationEffortTest('day', 'hour'))  && p() && e('5|100');    // 人天换小时
r($customTester->convertWorkestimationEffortTest('hour', 'hour')) && p() && e('5|100');    // 工时单位相同时不做换算

$estimation = zenData('workestimation');
$estimation->program->setNull();
$estimation->createdBy->setNull();
$estimation->createdDate->setNull();
$estimation->editedBy->setNull();
$estimation->editedDate->setNull();
$estimation->id->range('1');
$estimation->scale->range('0');
$estimation->productivity->range('0');
$estimation->duration->range('5');
$estimation->unitLaborCost->range('100');
$estimation->totalLaborCost->range('0');
$estimation->deleted->range('0');
$estimation->dayHour->range('0');
$estimation->gen(1, true, false);

r($customTester->convertWorkestimationEffortTest('hour', 'day', 10)) && p() && e('0.5|1000'); // 每日工时为 0 时回退全局每日工时换算
