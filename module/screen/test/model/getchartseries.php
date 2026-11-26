#!/usr/bin/env php
<?php

/**

title=测试 screenModel::getChartSeries();
timeout=0
cid=0

- 横向柱状图的两个指标使用独立序列配置
 -  @story
 - 属性1 @bug
- 横向柱状图的两个指标按数据列编码
 -  @1
 - 属性1 @2
- Rate 指标缺少标签格式时自动补百分号
 -  @1
 - 属性1 @1
- 三个指标配置不足时复用第一个序列
 -  @story
 - 属性1 @bug
 - 属性2 @story
- 单个序列配置供多个指标复用
 -  @base
 - 属性1 @base
- 单个 Rate 模板复用时标签格式相互独立
 -  @1
 - 属性1 @1
- 只有一个指标时返回空序列 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');

$screenTest = new screenModelTest();

$storySeries = (object)array('name' => 'story', 'label' => new stdclass());
$bugSeries   = (object)array('name' => 'bug', 'label' => new stdclass());
$baseSeries  = (object)array('name' => 'base');

$barSeries = $screenTest->getChartSeriesTest(array($storySeries, $bugSeries), array('program', 'storyRate', 'bugRate'), 'cluBarY');
r(array_column($barSeries, 'name')) && p('0,1') && e('story,bug'); // 横向柱状图的两个指标使用独立序列配置
r(array_map(function($series){return $series->encode->x;}, $barSeries)) && p('0,1') && e('1,2'); // 横向柱状图的两个指标按数据列编码
$rateSeries = $screenTest->getChartSeriesTest(array($storySeries, $bugSeries), array('program', 'storyRate', 'bugRate'), 'cluBarY', true);
r(array_map(function($series){return $series->label->formatter === '{@[1]}%' || $series->label->formatter === '{@[2]}%' ? 1 : 0;}, $rateSeries)) && p('0,1') && e('1,1'); // Rate 指标缺少标签格式时自动补百分号
r(array_column($screenTest->getChartSeriesTest(array($storySeries, $bugSeries), array('program', 'storyRate', 'bugRate', 'taskRate'), 'cluBarY'), 'name')) && p('0,1,2') && e('story,bug,story'); // 三个指标配置不足时复用第一个序列
r(array_column($screenTest->getChartSeriesTest(array($baseSeries), array('program', 'storyRate', 'bugRate'), 'cluBarY'), 'name')) && p('0,1') && e('base,base'); // 单个序列配置供多个指标复用
$singleRateSeries = $screenTest->getChartSeriesTest(array($baseSeries), array('program', 'storyRate', 'bugRate'), 'cluBarY', true);
r(array_map(function($series, $index){return $series->label->formatter === '{@[' . ($index + 1) . ']}%' ? 1 : 0;}, $singleRateSeries, array_keys($singleRateSeries))) && p('0,1') && e('1,1'); // 单个 Rate 模板复用时标签格式相互独立
r(count($screenTest->getChartSeriesTest(array($storySeries, $bugSeries), array('program'), 'cluBarY'))) && p() && e('0'); // 只有一个指标时返回空序列
