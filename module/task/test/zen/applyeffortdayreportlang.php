#!/usr/bin/env php
<?php

/**

title=测试 taskZen::applyEffortDayReportLang();
timeout=0
cid=0

- 执行$report->charts['tasksPerEstimate'] @按预计人天统计
- 执行$report->charts['tasksPerLeft'] @按剩余人天统计
- 执行$report->charts['tasksPerConsumed'] @按消耗人天统计
- 执行$axisNames @人天,人天,人天

- 执行$report->charts['tasksPerStatus'] @按任务状态统计
- 执行$report->charts['tasksPerEstimate'] @按预计时间统计

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';
su('admin');

global $app, $config;
$taskZenTest = new taskZenTest();
$app->loadLang('task');
$app->loadLang('project');
if(!isset($config->execution)) $config->execution = new stdclass();

$config->execution->effortUnit = 'day';
$report = $taskZenTest->applyEffortDayReportLangTest();
r($report->charts['tasksPerEstimate']) && p() && e('按预计人天统计');
r($report->charts['tasksPerLeft'])     && p() && e('按剩余人天统计');
r($report->charts['tasksPerConsumed']) && p() && e('按消耗人天统计');

$axisNames = implode(',', array(
    $report->tasksPerEstimate->graph->xAxisName,
    $report->tasksPerLeft->graph->xAxisName,
    $report->tasksPerConsumed->graph->xAxisName
));
r($axisNames) && p() && e('人天,人天,人天');
r($report->charts['tasksPerStatus']) && p() && e('按任务状态统计');

$config->execution->effortUnit = 'hour';
$report->charts['tasksPerEstimate'] = '按预计时间统计';
$report->charts['tasksPerLeft']     = '按剩余时间统计';
$report->charts['tasksPerConsumed'] = '按消耗时间统计';
$report->tasksPerEstimate->graph->xAxisName = '时间';
$report->tasksPerLeft->graph->xAxisName     = '时间';
$report->tasksPerConsumed->graph->xAxisName = '时间';
$report = $taskZenTest->applyEffortDayReportLangTest();
r($report->charts['tasksPerEstimate']) && p() && e('按预计时间统计');
