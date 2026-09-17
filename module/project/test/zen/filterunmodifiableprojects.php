#!/usr/bin/env php
<?php

/**

title=测试 projectZen::filterUnmodifiableProjects();
timeout=0
cid=17969

- 步骤1:关闭设置为禁止修改,过滤掉已关闭项目,保留可编辑项目数 @1
- 步骤2:关闭设置为禁止修改,被过滤的项目ID @1,2
- 步骤3:关闭设置为允许修改,保留全部项目数 @3
- 步骤4:关闭设置为允许修改,被过滤的项目数 @0
- 步骤5:传入空数组,保留的项目数 @0
- 步骤6:传入空数组,被过滤的项目数 @0
- 步骤7:批量编辑表单数据无status字段时,已关闭项目仍被过滤,保留项目数 @1
- 步骤8:批量编辑表单数据无status字段时,被过滤的项目ID @16

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

/* 16号为已关闭项目、17号为未开始项目。 */
zenData('project')->gen(20);

su('admin');

global $config;

$projectTest = new projectZenTest();

$project1 = new stdclass();
$project1->id     = 1;
$project1->status = 'closed';

$project2 = new stdclass();
$project2->id     = 2;
$project2->status = 'closed';

$project3 = new stdclass();
$project3->id     = 3;
$project3->status = 'doing';

$projects = array(1 => $project1, 2 => $project2, 3 => $project3);

$config->CRProject = 0;
list($keptProjects, $filteredIDList) = $projectTest->filterUnmodifiableProjectsTest($projects);
r(count($keptProjects))          && p() && e('1');   // 步骤1:关闭设置为禁止修改,过滤掉已关闭项目,保留可编辑项目数
r(implode(',', $filteredIDList)) && p() && e('1,2'); // 步骤2:关闭设置为禁止修改,被过滤的项目ID

$config->CRProject = 1;
list($keptProjects, $filteredIDList) = $projectTest->filterUnmodifiableProjectsTest($projects);
r(count($keptProjects))   && p() && e('3'); // 步骤3:关闭设置为允许修改,保留全部项目数
r(count($filteredIDList)) && p() && e('0'); // 步骤4:关闭设置为允许修改,被过滤的项目数

list($keptProjects, $filteredIDList) = $projectTest->filterUnmodifiableProjectsTest(array());
r(count($keptProjects))   && p() && e('0'); // 步骤5:传入空数组,保留的项目数
r(count($filteredIDList)) && p() && e('0'); // 步骤6:传入空数组,被过滤的项目数

/* 批量编辑保存时传入的是表单数据，只有 id 等字段、没有 status，需要按 id 补齐项目状态后再判定。 */
$config->CRProject = 0;
$formProjects = array((object)array('id' => 16, 'name' => '项目16'), (object)array('id' => 17, 'name' => '项目17'));
list($keptProjects, $filteredIDList) = $projectTest->filterUnmodifiableProjectsTest($formProjects);
r(count($keptProjects))          && p() && e('1');  // 步骤7:批量编辑表单数据无status字段时,已关闭项目仍被过滤,保留项目数
r(implode(',', $filteredIDList)) && p() && e('16'); // 步骤8:批量编辑表单数据无status字段时,被过滤的项目ID
