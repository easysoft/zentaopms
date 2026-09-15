#!/usr/bin/env php
<?php

/**

title=测试 searchTao->setEffortCondition();
timeout=0
cid=0

- 参数单位不是 effort 时返回空字符串 @1
- 参数单位是 hour 时返回空字符串 @1
- 操作符不在处理范围时返回空字符串 @1
- 值不是数字时返回空字符串 @1
- 非人天模式时返回空字符串 @1
- 人天模式下等于按容差取范围 @BETWEEN '12.44' AND '12.52'
- 人天模式下不等于取反向范围 @NOT BETWEEN '12.44' AND '12.52'
- 人天模式下大于按人天换算 @> '12.48'
- 人天模式下大于等于按人天换算 @>= '12.48'
- 人天模式下小于按人天换算 @< '12.48'
- 人天模式下小于等于整数人天按人天换算 @<= '16'
- 人天模式下零值取零附近范围 @BETWEEN '-0.04' AND '0.04'
- 自定义每日工时后等于按自定义值取范围 @BETWEEN '14.9625' AND '15.0375'
- 自定义每日工时后小于按自定义值换算 @< '15'
- 每日工时未配置时按 8 小时换算 @> '16'

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

su('admin');

$search       = new searchTaoTest();
$effortParams = array('unit' => 'effort');

/* 人天模式，每日工时 8 小时。*/
$config->execution->effortUnit       = 'day';
$config->execution->defaultWorkhours = 8;

/* 参数、操作符或值不满足条件时返回空字符串，由调用方走原有的精确匹配逻辑。*/
r($search->setEffortConditionTest('=', '1.56', array()) === '')                 && p() && e('1'); //参数单位不是 effort 时返回空字符串
r($search->setEffortConditionTest('=', '1.56', array('unit' => 'hour')) === '') && p() && e('1'); //参数单位是 hour 时返回空字符串
r($search->setEffortConditionTest('include', '1.56', $effortParams) === '')     && p() && e('1'); //操作符不在处理范围时返回空字符串
r($search->setEffortConditionTest('=', 'abc', $effortParams) === '')            && p() && e('1'); //值不是数字时返回空字符串

/* 小时模式下不做人天换算。*/
$config->execution->effortUnit = 'hour';
r($search->setEffortConditionTest('=', '1.56', $effortParams) === '') && p() && e('1'); //非人天模式时返回空字符串
$config->execution->effortUnit = 'day';

/* 人天模式下把页面上的人天换算回库内小时，「=」「!=」按展示精度取范围，其余操作符套用原操作符。*/
r(trim($search->setEffortConditionTest('=', '1.56', $effortParams)))  && p() && e("BETWEEN '12.44' AND '12.52'");  //人天模式下等于按容差取范围
r(trim($search->setEffortConditionTest('!=', '1.56', $effortParams))) && p() && e("NOT BETWEEN '12.44' AND '12.52'"); //人天模式下不等于取反向范围
r(trim($search->setEffortConditionTest('>', '1.56', $effortParams)))  && p() && e("> '12.48'");                  //人天模式下大于按人天换算
r(trim($search->setEffortConditionTest('>=', '1.56', $effortParams))) && p() && e(">= '12.48'");                 //人天模式下大于等于按人天换算
r(trim($search->setEffortConditionTest('<', '1.56', $effortParams)))  && p() && e("< '12.48'");                  //人天模式下小于按人天换算
r(trim($search->setEffortConditionTest('<=', 2, $effortParams)))      && p() && e("<= '16'");                   //人天模式下小于等于整数人天按人天换算
r(trim($search->setEffortConditionTest('=', '0', $effortParams)))     && p() && e("BETWEEN '-0.04' AND '0.04'"); //人天模式下零值取零附近范围

/* 每日工时按 config->execution->defaultWorkhours 换算。*/
$config->execution->defaultWorkhours = 7.5;
r(trim($search->setEffortConditionTest('=', '2', $effortParams))) && p() && e("BETWEEN '14.9625' AND '15.0375'"); //自定义每日工时后等于按自定义值取范围
r(trim($search->setEffortConditionTest('<', '2', $effortParams))) && p() && e("< '15'");                         //自定义每日工时后小于按自定义值换算

/* 每日工时未配置时按 8 小时换算。*/
$config->execution->defaultWorkhours = 0;
r(trim($search->setEffortConditionTest('>', '2', $effortParams))) && p() && e("> '16'"); //每日工时未配置时按 8 小时换算

/* 还原配置，避免影响后续用例。*/
$config->execution->effortUnit       = 'hour';
$config->execution->defaultWorkhours = 8;