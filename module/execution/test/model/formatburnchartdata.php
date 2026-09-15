#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

/**

title=测试 executionModel::formatBurnChartData();
timeout=0
cid=0

- 步骤1:小时模式不换算 @8
- 步骤2:人天模式8小时换成1天 @1
- 步骤3:人天模式基线4小时换成0.5天 @0.5
- 步骤4:人天模式故事点不换算 @8
- 步骤5:非数字null不转换 @null
- 步骤6:人天模式延期线16小时换成2天 @2

*/

su('admin');

$executionTester = new executionModelTest();

$chartData = array(
    'labels'    => array('1/1', '1/2'),
    'burnLine'  => array(8, 16),
    'baseLine'  => array(8, 4),
    'delayLine' => array(16, 8)
);

$hourResult      = $executionTester->formatBurnChartDataTest($chartData, 'left', 'hour');
$dayResult       = $executionTester->formatBurnChartDataTest($chartData, 'left', 'day');
$storyResult     = $executionTester->formatBurnChartDataTest($chartData, 'storyPoint', 'day');
$nullChart       = array('burnLine' => array('null'));
$nullResult      = $executionTester->formatBurnChartDataTest($nullChart, 'left', 'day');

r($hourResult['burnLine'][0])  && p() && e('8');    // 步骤1:小时模式不换算
r($dayResult['burnLine'][0])   && p() && e('1');    // 步骤2:人天模式8小时换成1天
r($dayResult['baseLine'][1])   && p() && e('0.5');  // 步骤3:人天模式基线4小时换成0.5天
r($storyResult['burnLine'][0]) && p() && e('8');    // 步骤4:人天模式故事点不换算
r($nullResult['burnLine'][0])  && p() && e('null'); // 步骤5:非数字null不转换
r($dayResult['delayLine'][0])  && p() && e('2');    // 步骤6:人天模式延期线16小时换成2天
