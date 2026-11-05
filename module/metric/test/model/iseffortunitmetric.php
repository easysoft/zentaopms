#!/usr/bin/env php
<?php

/**

title=测试 metricModel::isEffortUnitMetric();
timeout=0
cid=17209

- 步骤1：人天模式下工时类度量项需要换算 @1
- 步骤2：小时模式下工时类度量项不需要换算 @0
- 步骤3：人天模式下已按人天采集的度量项不再换算 @0
- 步骤4：人天模式下非工时类度量项不需要换算 @0
- 步骤5：传入空的度量项对象时返回 @0

*/

// 1. 导入依赖（路径固定，不可修改）
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

// 2. 用户登录
su('admin');

// 3. 创建测试实例
$metricTest = new metricModelTest();

// 4. 测试步骤（必须包含至少5个测试步骤）
r($metricTest->isEffortUnitMetricTest('hour', 'hour', 'day'))          && p() && e('1'); // 步骤1：人天模式下工时类度量项需要换算
r($metricTest->isEffortUnitMetricTest('hour', 'hour', 'hour'))         && p() && e('0'); // 步骤2：小时模式下工时类度量项不需要换算
r($metricTest->isEffortUnitMetricTest('hour', 'manday', 'day'))        && p() && e('0'); // 步骤3：人天模式下已按人天采集的度量项不再换算
r($metricTest->isEffortUnitMetricTest('scale', 'count', 'day'))        && p() && e('0'); // 步骤4：人天模式下非工时类度量项不需要换算
r($metricTest->isEffortUnitMetricTest('hour', 'hour', 'day', true))    && p() && e('0'); // 步骤5：传入空的度量项对象时返回