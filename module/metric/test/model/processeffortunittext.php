#!/usr/bin/env php
<?php

/**

title=测试 metricModel::processEffortUnitText();
timeout=0
cid=17211

- 步骤1：人天模式下把名称中的工时报替换为人天 @按执行统计的任务消耗人天数|消耗人天
- 步骤2：人天模式下把名称中的小时替换为人天 @按系统统计的每年人天数|每年人天
- 步骤3：小时模式下名称和简称原样返回 @按执行统计的任务消耗工时数|消耗工时
- 步骤4：人天模式下非工时类度量项名称原样返回 @按项目统计的任务总数|任务数
- 步骤5：人天模式下已按人天采集的度量项名称原样返回 @任务消耗人天数|消耗人天

*/

// 1. 导入依赖（路径固定，不可修改）
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

// 2. 用户登录
su('admin');

// 3. 创建测试实例
$metricTest = new metricModelTest();

// 4. 测试步骤（必须包含至少5个测试步骤）
r($metricTest->processEffortUnitTextTest('按执行统计的任务消耗工时数', '消耗工时', 'hour', 'hour', 'day'))      && p() && e('按执行统计的任务消耗人天数|消耗人天'); // 步骤1：人天模式下把名称中的工时报替换为人天
r($metricTest->processEffortUnitTextTest('按系统统计的每年小时数', '每年小时', 'hour', 'hour', 'day'))            && p() && e('按系统统计的每年人天数|每年人天'); // 步骤2：人天模式下把名称中的小时替换为人天
r($metricTest->processEffortUnitTextTest('按执行统计的任务消耗工时数', '消耗工时', 'hour', 'hour', 'hour'))        && p() && e('按执行统计的任务消耗工时数|消耗工时'); // 步骤3：小时模式下名称和简称原样返回
r($metricTest->processEffortUnitTextTest('按项目统计的任务总数', '任务数', 'scale', 'count', 'day'))              && p() && e('按项目统计的任务总数|任务数'); // 步骤4：人天模式下非工时类度量项名称原样返回
r($metricTest->processEffortUnitTextTest('任务消耗人天数', '消耗人天', 'hour', 'manday', 'day'))                  && p() && e('任务消耗人天数|消耗人天'); // 步骤5：人天模式下已按人天采集的度量项名称原样返回