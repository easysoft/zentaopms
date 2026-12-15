#!/usr/bin/env php
<?php

/**

title=测试 searchModel->setCondition();
timeout=0
cid=18346

- 测试等于某天的条件 @ and (`createdDate` >= '2023-12-08' AND `createdDate` <= '2023-12-08 23:59:59')
- 测试不等于某天的条件 @ or (`createdDate` < '2023-12-08' OR `createdDate` > '2023-12-08 23:59:59')
- 测试小于等于某天的条件 @ and `createdDate` <= '2023-12-08 23:59:59'
- 测试大于某天的条件 @ or `createdDate` > '2023-12-08 23:59:59'
- 测试其他 @ and `title`  LIKE '%test%'
- 测试下拉单选等于 @ and `status` = 'active'
- 测试下拉多选等于 @ and (1 = 0)
- 测试下拉多选不等于 @ and (1 = 0)
- 测试下拉多选包含 @ and (`status` = 'active' OR `status` = 'closed')
- 测试下拉多选不包含 @ and (`status` != 'active' AND `status` != 'closed')
- 测试下拉多选其他操作符 @ and (1 = 0)
- 测试输入框逗号值不按多选处理 @ and `title` = 'a,b,c'
- 测试下拉空值等于 @ and (`story` = '' OR `story` = '0')
- 测试下拉null等于 @ and (`story` = '' OR `story` = '0')
- 测试下拉空值不等于 @ and (`story` != '' AND `story` != '0')
- 测试人天模式下工时等值搜索取范围 @ and `estimate` BETWEEN '12.44' AND '12.52'
- 测试人天模式下工时不等搜索取反向范围 @ or `estimate` NOT BETWEEN '12.44' AND '12.52'
- 测试人天模式下工时大于按人天换算 @ and `estimate` > '12.48'
- 测试人天模式下工时小于等于按人天换算 @ and `estimate` <= '16'
- 测试小时模式下工时字段保持精确匹配 @ and `estimate` = '1.56'
*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

su('admin');

$fields    = array('createdDate', 'title');
$operators = array('=', '!=', '<=', '>', 'include');
$values    = array('2023-12-08', 'test');
$andOrs    = array('and', 'or');

$search = new searchTaoTest();
r($search->setWhereTest($fields[0], $operators[0], $values[0], $andOrs[0])) && p() && e(" and (`createdDate` >= '2023-12-08' AND `createdDate` <= '2023-12-08 23:59:59')"); //测试等于某天的条件
r($search->setWhereTest($fields[0], $operators[1], $values[0], $andOrs[1])) && p() && e(" or (`createdDate` < '2023-12-08' OR `createdDate` > '2023-12-08 23:59:59')");     //测试不等于某天的条件
r($search->setWhereTest($fields[0], $operators[2], $values[0], $andOrs[0])) && p() && e(" and `createdDate` <= '2023-12-08 23:59:59'");                                     //测试小于等于某天的条件
r($search->setWhereTest($fields[0], $operators[3], $values[0], $andOrs[1])) && p() && e(" or `createdDate` > '2023-12-08 23:59:59'");                                       //测试大于某天的条件
r($search->setWhereTest($fields[1], $operators[4], $values[1], $andOrs[0])) && p() && e(" and `title`  LIKE '%test%'");                                                     //测试其他
r($search->setWhereTest('status', '=', 'active', 'and', 'select')) && p() && e(" and `status` = 'active' ");                                                               //测试下拉单选等于
r($search->setWhereTest('status', '=', 'active,closed,wait', 'and', 'select')) && p() && e(" and (1 = 0)");                                                                 //测试下拉多选等于
r($search->setWhereTest('status', '!=', 'active,closed,wait', 'and', 'select')) && p() && e(" and (1 = 0)");                                                                //测试下拉多选不等于
r($search->setWhereTest('status', 'include', 'active,closed', 'and', 'select')) && p() && e(" and (`status` = 'active' OR `status` = 'closed')");                         //测试下拉多选包含
r($search->setWhereTest('status', 'notinclude', 'active,closed', 'and', 'select')) && p() && e(" and (`status` != 'active' AND `status` != 'closed')");                    //测试下拉多选不包含
r($search->setWhereTest('status', '>', 'active,closed', 'and', 'select')) && p() && e(" and (1 = 0)");                                                                      //测试下拉多选其他操作符
r($search->setWhereTest('title', '=', 'a,b,c', 'and', 'input')) && p() && e(" and `title` = 'a,b,c' ");                                                                    //测试输入框逗号值不按多选处理
r($search->setWhereTest('story', '=', '', 'and', 'select')) && p() && e(" and (`story` = '' OR `story` = '0')");                                                           //测试下拉空值等于
r($search->setWhereTest('story', '=', 'null', 'and', 'select')) && p() && e(" and (`story` = '' OR `story` = '0')");                                                       //测试下拉null等于
r($search->setWhereTest('story', '!=', '', 'and', 'select')) && p() && e(" and (`story` != '' AND `story` != '0')");                                                       //测试下拉空值不等于

/* 人天模式下工时字段需要把页面上的人天换算回库内小时，并按展示精度取范围命中。*/
$config->execution->effortUnit       = 'day';
$config->execution->defaultWorkhours = 8;
$effortParams = array('unit' => 'effort');
r($search->setWhereTest('estimate', '=', '1.56', 'and', 'input', $effortParams)) && p() && e(" and `estimate` BETWEEN '12.44' AND '12.52' "); //测试人天模式下工时等值搜索取范围
r($search->setWhereTest('estimate', '!=', '1.56', 'or', 'input', $effortParams)) && p() && e(" or `estimate` NOT BETWEEN '12.44' AND '12.52' "); //测试人天模式下工时不等搜索取反向范围
r($search->setWhereTest('estimate', '>', '1.56', 'and', 'input', $effortParams)) && p() && e(" and `estimate` > '12.48' ");                  //测试人天模式下工时大于按人天换算
r($search->setWhereTest('estimate', '<=', '2', 'and', 'input', $effortParams)) && p() && e(" and `estimate` <= '16' ");                       //测试人天模式下工时小于等于按人天换算
$config->execution->effortUnit = 'hour';
r($search->setWhereTest('estimate', '=', '1.56', 'and', 'input', $effortParams)) && p() && e(" and `estimate` = '1.56' ");                    //测试小时模式下工时字段保持精确匹配
