#!/usr/bin/env php
<?php

/**

title=测试 metricModel::processEffortUnitMetrics();
timeout=0
cid=17212

- 步骤1：人天模式下批量处理，只处理工时类度量项 @任务消耗人天数|任务消耗人天数|任务总数
- 步骤2：人天模式下处理单个度量项 @任务预计人天数
- 步骤3：传入空数组时原样返回 @empty
- 步骤4：小时模式下名称原样返回 @任务消耗工时数
- 步骤5：人天模式下非法元素被忽略 @invalid|0

*/

// 1. 导入依赖（路径固定，不可修改）
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

// 2. 用户登录
su('admin');

// 3. 创建测试实例
$metricTest = new metricModelTest();

// 4. 测试步骤（必须包含至少5个测试步骤）
r($metricTest->processEffortUnitMetricsTest('day', 'all'))     && p() && e('任务消耗人天数|任务消耗人天数|任务总数'); // 步骤1：人天模式下批量处理，只处理工时类度量项
r($metricTest->processEffortUnitMetricsTest('day', 'single'))  && p() && e('任务预计人天数'); // 步骤2：人天模式下处理单个度量项
r($metricTest->processEffortUnitMetricsTest('day', 'empty'))   && p() && e('empty'); // 步骤3：传入空数组时原样返回
r($metricTest->processEffortUnitMetricsTest('hour', 'hour'))   && p() && e('任务消耗工时数'); // 步骤4：小时模式下名称原样返回
r($metricTest->processEffortUnitMetricsTest('day', 'invalid')) && p() && e('invalid|0'); // 步骤5：人天模式下非法元素被忽略