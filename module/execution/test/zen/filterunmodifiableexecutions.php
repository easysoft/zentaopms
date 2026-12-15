#!/usr/bin/env php
<?php

/**

title=测试 executionZen::filterUnmodifiableExecutions();
timeout=0
cid=73150

- 步骤1:关闭设置为禁止修改时,已关闭执行被过滤,保留执行数 @1
- 步骤2:关闭设置为禁止修改时,被过滤的执行ID @2
- 步骤3:批量编辑表单数据无status与project字段时仍能过滤,保留执行数 @1
- 步骤4:批量编辑表单数据无status与project字段时,被过滤的执行ID @2
- 步骤5:关闭设置为允许修改时,保留执行数 @2
- 步骤6:关闭设置为允许修改时,被过滤的执行数 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/executionzen.unittest.class.php';

/* 1号为项目，2号为已关闭执行、3号为进行中执行，均属于1号项目。 */
$table = zenData('project');
$table->id->range('1-3');
$table->name->range('测试项目,阶段1,阶段2');
$table->type->range('project,stage,stage');
$table->project->range('0,1,1');
$table->parent->range('0,1,1');
$table->status->range('doing,closed,doing');
$table->gen(3);

su('admin');

global $config, $tester;

$tester->app->user->admin = true;
$executionTest = new executionZenTest();

$closedExecution = new stdclass();
$closedExecution->id      = 2;
$closedExecution->status  = 'closed';
$closedExecution->project = 1;

$doingExecution = new stdclass();
$doingExecution->id      = 3;
$doingExecution->status  = 'doing';
$doingExecution->project = 1;

$executions = array(2 => $closedExecution, 3 => $doingExecution);

$config->CRExecution = 0;
list($keptExecutions, $filteredIDList) = $executionTest->filterUnmodifiableExecutionsTest($executions);
r(count($keptExecutions))        && p() && e('1'); // 步骤1:关闭设置为禁止修改时,已关闭执行被过滤,保留执行数
r(implode(',', $filteredIDList)) && p() && e('2'); // 步骤2:关闭设置为禁止修改时,被过滤的执行ID

/* 批量编辑保存时提交的是表单数据，只有 id、没有 status/project，需要按 id 回查后再判定。 */
$formExecutions = array((object)array('id' => 2, 'name' => '阶段1'), (object)array('id' => 3, 'name' => '阶段2'));
list($keptExecutions, $filteredIDList) = $executionTest->filterUnmodifiableExecutionsTest($formExecutions);
r(count($keptExecutions))        && p() && e('1'); // 步骤3:批量编辑表单数据无status与project字段时仍能过滤,保留执行数
r(implode(',', $filteredIDList)) && p() && e('2'); // 步骤4:批量编辑表单数据无status与project字段时,被过滤的执行ID

$config->CRExecution = 1;
list($keptExecutions, $filteredIDList) = $executionTest->filterUnmodifiableExecutionsTest($executions);
r(count($keptExecutions))   && p() && e('2'); // 步骤5:关闭设置为允许修改时,保留执行数
r(count($filteredIDList))   && p() && e('0'); // 步骤6:关闭设置为允许修改时,被过滤的执行数
