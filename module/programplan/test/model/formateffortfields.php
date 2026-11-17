#!/usr/bin/env php
<?php

/**

title=测试 programplanModel::formatEffortFields();
timeout=0
cid=0

- 执行$item
 - 属性estimate @1
 - 属性consumed @0.5
 - 属性left @1.5
- 执行$nestedItems[0][0]
 - 属性estimate @1
 - 属性consumed @0.5
 - 属性left @1.5
- 执行$customFieldsItem
 - 属性estimate @1
 - 属性consumed @4
 - 属性left @12
- 执行$nonNumericItem
 - 属性estimate @pending
 - 属性consumed @not-number
 - 属性left @0.75
- 执行$hourItem
 - 属性estimate @8
 - 属性consumed @4.5
 - 属性left @12.25
- 执行$negativeItem
 - 属性estimate @0
 - 属性consumed @0
 - 属性left @0

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
su('admin');

global $tester, $config;
$programplan = $tester->loadModel('programplan');
if(!isset($config->execution)) $config->execution = new stdclass();
$config->execution->effortUnit      = 'day';
$config->execution->defaultWorkhours = 8;

$item = new stdclass();
$item->estimate = 8;
$item->consumed = 4;
$item->left     = 12;
$programplan->formatEffortFields($item);
r($item) && p('estimate,consumed,left') && e('1,0.5,1.5');

$nestedItem = new stdclass();
$nestedItem->estimate = 8;
$nestedItem->consumed = 4;
$nestedItem->left     = 12;
$nestedItems = array(array($nestedItem));
$programplan->formatEffortFields($nestedItems);
r($nestedItems[0][0]) && p('estimate,consumed,left') && e('1,0.5,1.5');

$customFieldsItem = new stdclass();
$customFieldsItem->estimate = 8;
$customFieldsItem->consumed = 4;
$customFieldsItem->left     = 12;
$programplan->formatEffortFields($customFieldsItem, array('estimate'));
r($customFieldsItem) && p('estimate,consumed,left') && e('1,4,12');

$nonNumericItem = new stdclass();
$nonNumericItem->estimate = 'pending';
$nonNumericItem->consumed = 'not-number';
$nonNumericItem->left     = 6;
$programplan->formatEffortFields($nonNumericItem);
r($nonNumericItem) && p('estimate,consumed,left') && e('pending,not-number,0.75');

$config->execution->effortUnit = 'hour';
$hourItem = new stdclass();
$hourItem->estimate = 8;
$hourItem->consumed = 4.5;
$hourItem->left     = 12.25;
$programplan->formatEffortFields($hourItem);
r($hourItem) && p('estimate,consumed,left') && e('8,4.5,12.25');

$negativeItem = new stdclass();
$negativeItem->estimate = -1;
$negativeItem->consumed = -2;
$negativeItem->left     = -3;
$programplan->formatEffortFields($negativeItem);
r($negativeItem) && p('estimate,consumed,left') && e('0,0,0');
