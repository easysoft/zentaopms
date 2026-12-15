#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

$execution = zenData('project');
$execution->id->range('1-5');
$execution->name->range('1-5')->prefix('执行');
$execution->project->range('0');
$execution->type->range('sprint');
$execution->status->range('wait,doing');
$execution->vision->range('rnd');
$execution->gen(5);

$task = zenData('task');
$task->id->range('1-30');
$task->project->range('0');
$task->execution->range('1-5');
$task->name->range('1-30')->prefix('任务');
$task->status->range('wait,doing,done,cancel,closed');
$task->vision->range('rnd');
$task->deleted->range('0');
$task->gen(30);

/**

title=测试 kanbanModel::getTasks2Imported();
timeout=0
cid=17700

- 默认获取所有可导入任务，按任务ID倒序排列，第一条的id属性 @30
- 默认获取所有可导入任务，按任务ID倒序排列，最后一条的id属性 @1
- 默认获取所有可导入任务的总数 @30
- 按执行ID过滤后，可导入任务的总数 @6
- 按执行ID过滤后，第一条任务的id属性 @26
- 排除已导入的任务ID后，第一条任务的id属性 @29
- 加分页参数后，检查结果条目数 @10
- 检查分页总条目 @30

*/

$kanban = new kanbanModelTest();

r($kanban->getTasks2ImportedTest()) && p('30:id') && e('30'); // 默认获取所有可导入任务，按任务ID倒序排列，第一条的id属性
r($kanban->getTasks2ImportedTest()) && p('1:id')  && e('1');  // 默认获取所有可导入任务，按任务ID倒序排列，最后一条的id属性
r(count($kanban->getTasks2ImportedTest())) && p() && e('30'); // 默认获取所有可导入任务的总数
r(count($kanban->getTasks2ImportedTest(1))) && p() && e('6'); // 按执行ID过滤后，可导入任务的总数
r($kanban->getTasks2ImportedTest(1)) && p('26:id') && e('26'); // 按执行ID过滤后，第一条任务的id属性
r($kanban->getTasks2ImportedTest(0, 0, 'id_desc', null, array(30))) && p('29:id') && e('29'); // 排除已导入的任务ID后，第一条任务的id属性

$kanban->instance->app->rawModule = 'kanban';
$kanban->instance->app->rawMethod = 'view';
$kanban->instance->app->loadClass('pager', true);
$pager = new pager(0, 10, 1);
$tasks = $kanban->getTasks2ImportedTest(0, 0, 'id_desc', $pager);
r(count($tasks)) && p() && e('10'); // 加分页参数后，检查结果条目数
r($pager->recTotal) && p() && e('30'); // 检查分页总条目
