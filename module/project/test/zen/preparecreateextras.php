#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';
su('admin');

$projectTable = zenData('project');
$projectTable->id->range('1-11');
$projectTable->name->range('项目1,项目2,项目3,项目4,项目5,项目6,项目7,项目8,项目9,项目10,IPD项目');
$projectTable->type->range('project{11}');
$projectTable->model->range('waterfall{10},ipd');
$projectTable->status->range('wait{11}');
$projectTable->hasProduct->range('0{11}');
$projectTable->multiple->range('1{11}');
$projectTable->parallel->range('0{10},1');
$projectTable->gen(11);

/**

title=测试 projectZen::prepareCreateExtras();
timeout=0
cid=17950

- 执行project模块的prepareCreateExtrasTest方法，参数是$testData, 0 属性end @『计划完成』不能为空。
- 执行project模块的prepareCreateExtrasTest方法，参数是$testData, 0 属性days @可用工作日不能超过『-5』天
- 执行project模块的prepareCreateExtrasTest方法，参数是$testData, 0 属性end @2025-07-17
- 执行project模块的prepareCreateExtrasTest方法，参数是$testData, 1 属性type @project
- 执行project模块的prepareCreateExtrasTest方法，参数是$testData, 0 属性acl @privately
- 执行project模块的prepareCreateExtrasTest方法，参数是$copyIPDProjectData, 11 属性parallel @1
*/

global $tester;
$project = new projectZenTest();

$testData = array();

$testData['name'] = 'test0707';
r($project->prepareCreateExtrasTest($testData, 0)) && p('end') && e('『计划完成』不能为空。');
$testData['end'] = '2025-07-01';
r($project->prepareCreateExtrasTest($testData, 0)) && p('days') && e('可用工作日不能超过『-5』天');
$testData['end'] = '2025-07-17';
r($project->prepareCreateExtrasTest($testData, 0)) && p('end') && e('2025-07-17');
$copyProjectData = array('name' => 'test0708', 'end' => '2025-07-17');
$preparedProject = $project->prepareCreateExtrasTest($copyProjectData, 1);
r($preparedProject->type) && p() && e('project');
$copyIPDProjectData = array('name' => 'test0709', 'end' => '2025-07-17', 'model' => 'ipd');
$preparedProject = $project->prepareCreateExtrasTest($copyIPDProjectData, 11);
r($preparedProject->parallel) && p() && e('1');
$testData['acl'] = 'private';
r($project->prepareCreateExtrasTest($testData, 0)) && p('acl') && e('private');
