#!/usr/bin/env php
<?php

/**

title=测试 projectZen::processProjectListData();
timeout=0
cid=17959

- 获取处理后的项目数据
 - 第0条的name属性 @瀑布项目2
 - 第0条的budget属性 @799900
 - 第0条的storyPoints属性 @0 h
 - 第0条的estimate属性 @0h
 - 第0条的consume属性 @0h
 - 第0条的left属性 @0h
- 小时单位下列表格式化不应重复追加单位
 - 第0条的estimate属性 @0h
 - 第0条的consume属性 @0h
 - 第0条的left属性 @0h
- 人天单位下列表格式化应使用人天单位
 - 第0条的estimate属性 @0d
 - 第0条的consume属性 @0d
 - 第0条的left属性 @0d

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/projectzen.unittest.class.php';
zenData('project')->loadYaml('project')->gen(5);
zenData('product')->loadYaml('product')->gen(5);
zenData('projectproduct')->loadYaml('projectproduct')->gen(10);
zenData('task')->loadYaml('task')->gen(10);
zenData('effort')->loadYaml('effort')->gen(10);
zenData('branch')->gen(0);
zenData('story')->gen(0);
zenData('user')->gen(5);
su('admin');

global $tester;
$program  = $tester->loadModel('program');
$list     = $program->getProjectStats(0, 'all', 0, 'id_asc');
$firstId  = empty($list) ? 0 : key($list);
if($firstId) $tester->dao->update(TABLE_PROJECT)->set('name')->eq('瀑布项目2')->set('budget')->eq(799900)->set('budgetUnit')->eq('USD')->where('id')->eq($firstId)->exec();

$projectTester = new projectZenTest();
$config->execution->effortUnit = 'hour';
$result = $projectTester->processProjectListDataTest();
r($result) && p('0:name,budget,storyPoints,estimate,consume,left') && e('瀑布项目2,799900,0 h,0h,0h,0h'); // 获取处理后的项目数据

$projectModel = $tester->loadModel('project');
foreach($result as $project) $projectModel->formatDataForList($project, array());
r($result) && p('0:estimate,consume,left') && e('0h,0h,0h'); // 小时单位下列表格式化不应重复追加单位

$config->execution->effortUnit = 'day';
$dayResult = $projectTester->processProjectListDataTest();
foreach($dayResult as $project) $projectModel->formatDataForList($project, array());
r($dayResult) && p('0:estimate,consume,left') && e('0d,0d,0d'); // 人天单位下列表格式化应使用人天单位
$config->execution->effortUnit = 'hour';