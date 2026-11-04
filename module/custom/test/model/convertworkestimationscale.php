#!/usr/bin/env php
<?php

/**

title=测试 customModel::convertWorkestimationScale();
timeout=0

- 系数小于等于 0 时写入错误 @1
- 5 小时按 0.125 换成天后为 0.63 @0.63
- 再按 8 换回工时仍为 5 @5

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
$estimation->scale->range('5');
$estimation->productivity->range('0');
$estimation->duration->range('0');
$estimation->unitLaborCost->range('0');
$estimation->totalLaborCost->range('0');
$estimation->deleted->range('0');
$estimation->dayHour->range('8');
$estimation->gen(1);

su('admin');

$customTester = new customModelTest();

$invalid = $customTester->convertWorkestimationScaleTest(0);
r(isset($invalid['scaleFactor']) ? 1 : 0) && p() && e('1'); // 系数小于等于 0 时写入错误

r($customTester->convertWorkestimationScaleTest(0.125)) && p() && e('0.63'); // 5 小时按 0.125 换成天后为 0.63
r($customTester->convertWorkestimationScaleTest(8)) && p() && e('5');        // 再按 8 换回工时仍为 5
