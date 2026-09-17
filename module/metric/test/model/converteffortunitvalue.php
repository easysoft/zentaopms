#!/usr/bin/env php
<?php

/**

title=测试 metricModel::convertEffortUnitValue();
timeout=0
cid=17210

- 步骤1：人天模式下按每日工时把小时换算成人天 @2
- 步骤2：人天模式下换算结果保留两位小数 @0.38
- 步骤3：小时模式下数值原样返回 @16
- 步骤4：人天模式下非数字的值原样返回 @abc
- 步骤5：人天模式下每日工时非法时按 8 处理 @2
- 步骤6：人天模式下已按人天采集的度量项数值原样返回 @16

*/

// 1. 导入依赖（路径固定，不可修改）
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

// 2. 用户登录
su('admin');

// 3. 创建测试实例
$metricTest = new metricModelTest();

// 4. 测试步骤（必须包含至少5个测试步骤）
r($metricTest->convertEffortUnitValueTest('hour', 'hour', 16, 'day', 8))       && p() && e('2');    // 步骤1：人天模式下按每日工时把小时换算成人天
r($metricTest->convertEffortUnitValueTest('hour', 'hour', 3, 'day', 8))        && p() && e('0.38'); // 步骤2：人天模式下换算结果保留两位小数
r($metricTest->convertEffortUnitValueTest('hour', 'hour', 16, 'hour', 8))      && p() && e('16');   // 步骤3：小时模式下数值原样返回
r($metricTest->convertEffortUnitValueTest('hour', 'hour', 'abc', 'day', 8))    && p() && e('abc');  // 步骤4：人天模式下非数字的值原样返回
r($metricTest->convertEffortUnitValueTest('hour', 'hour', 16, 'day', 0))       && p() && e('2');    // 步骤5：人天模式下每日工时非法时按 8 处理
r($metricTest->convertEffortUnitValueTest('hour', 'manday', 16, 'day', 8))     && p() && e('16');   // 步骤6：人天模式下已按人天采集的度量项数值原样返回