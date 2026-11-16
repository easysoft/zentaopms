#!/usr/bin/env php
<?php

/**

title=测试 programplanModel::applyGanttEffortLang();
timeout=0
cid=0

- 执行execution模块的ganttCustom方法 
 - 属性estimate @预计人天
 - 属性consumed @消耗人天
- 执行execution模块的ganttCustom方法 属性left @剩余人天
- 执行programplan模块的ganttCustom方法 
 - 属性estimate @预计人天
 - 属性consumed @消耗人天
 - 属性left @剩余人天
- 执行execution模块的ganttCustom方法 属性duration @可用工日
- 执行execution模块的ganttCustom方法 
 - 属性estimate @预计工时
 - 属性consumed @消耗工时
- 执行programplan模块的ganttCustom方法 
 - 属性estimate @预计工时
 - 属性consumed @消耗工时

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
su('admin');

global $app, $tester, $config, $lang;
$programplan = $tester->loadModel('programplan');
$app->loadLang('execution');
$app->loadLang('programplan');
if(!isset($config->execution)) $config->execution = new stdclass();

$config->execution->effortUnit = 'day';
$lang->execution->ganttCustom = array(
    'estimate' => '预计',
    'consumed' => '消耗',
    'left'     => '剩余',
    'duration' => '可用工日'
);
$lang->programplan->ganttCustom = array(
    'estimate' => '预计',
    'consumed' => '消耗',
    'left'     => '剩余'
);

$programplan->applyGanttEffortLang();
r($lang->execution->ganttCustom) && p('estimate,consumed') && e('预计人天,消耗人天');
r($lang->execution->ganttCustom) && p('left')               && e('剩余人天');
r($lang->programplan->ganttCustom) && p('estimate,consumed,left') && e('预计人天,消耗人天,剩余人天');
r($lang->execution->ganttCustom) && p('duration')           && e('可用工日');

$config->execution->effortUnit = 'hour';
$lang->execution->ganttCustom = array(
    'estimate' => '预计',
    'consumed' => '消耗',
    'left'     => '剩余'
);
$lang->programplan->ganttCustom = array(
    'estimate' => '预计',
    'consumed' => '消耗',
    'left'     => '剩余'
);

$programplan->applyGanttEffortLang();
r($lang->execution->ganttCustom) && p('estimate,consumed') && e('预计工时,消耗工时');
r($lang->programplan->ganttCustom) && p('estimate,consumed') && e('预计工时,消耗工时');
