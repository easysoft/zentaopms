#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

error_reporting(E_ERROR);

$zd_user = zenData('user');
$zd_user->id->range('1-1');
$zd_user->account->range('1-1');
$zd_user->last->range('(M)-(w)')->type('timestamp')->format('YYYY-MM-DD hh:mm:ss');
$zd_user->feedback->range('0');
$zd_user->scoreLevel->range('0');
$zd_user->resetExpired->range('0');
$zd_user->jira->range('0');
$zd_user->deleted->range('0');
$zd_user->gen(1);

su('admin');

$tester->loadModel('chart');


$testObj = new chartModelTest();
/**

title=测试 chartModel::getSysOptions();
timeout=0
cid=0

- 步骤1：年份选项按数值升序排列 @2020,2022,2024
- 步骤2：中文年份字段按数值升序排列 @2020,2022,2024
- 步骤3：非年份字段保持SQL返回顺序 @B,A
- 步骤4：不存在的字段返回空数组 @0
- 步骤5：空SQL返回空数组 @0
- 步骤6：无效类型且字段为空返回空数组 @0

*/

$yearSQL = "SELECT 1 AS ord, 2024 AS year UNION ALL SELECT 2 AS ord, 2020 AS year UNION ALL SELECT 3 AS ord, 2022 AS year ORDER BY ord";
$cnYearSQL = "SELECT 1 AS ord, 2024 AS 年份 UNION ALL SELECT 2 AS ord, 2020 AS 年份 UNION ALL SELECT 3 AS ord, 2022 AS 年份 ORDER BY ord";
$codeSQL = "SELECT 1 AS ord, 'b' AS code, 'B' AS label UNION ALL SELECT 2 AS ord, 'a' AS code, 'A' AS label ORDER BY ord";

r($testObj->getSysOptionsTest('number', '', 'year', $yearSQL, '', 'mysql')) && p('2020,2022,2024') && e('2020,2022,2024'); // 步骤1：年份选项按数值升序排列
r($testObj->getSysOptionsTest('number', '', '年份', $cnYearSQL, '', 'mysql')) && p('2020,2022,2024') && e('2020,2022,2024'); // 步骤2：中文年份字段按数值升序排列
r($testObj->getSysOptionsTest('string', '', 'code', $codeSQL, 'label', 'mysql')) && p('b,a') && e('B,A'); // 步骤3：非年份字段保持SQL返回顺序
r(count($testObj->getSysOptionsTest('number', '', 'missing', $yearSQL, '', 'mysql'))) && p() && e('0'); // 步骤4：不存在的字段返回空数组
r(count($testObj->getSysOptionsTest('number', '', 'year', '', '', 'mysql'))) && p() && e('0'); // 步骤5：空SQL返回空数组
r(count($testObj->getSysOptionsTest('unknown', '', '', '', '', 'mysql'))) && p() && e('0'); // 步骤6：无效类型且字段为空返回空数组
