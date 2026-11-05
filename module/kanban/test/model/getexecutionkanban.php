#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');
global $tester;
zenData('project')->loadYaml('kanbanexecution')->gen(5);
zenData('kanbanregion')->loadYaml('rdkanbanregion')->gen(5);
zenData('kanbangroup')->loadYaml('rdkanbangroup')->gen(20);
zenData('kanbancolumn')->gen(20);
zenData('kanbanlane')->loadYaml('rdkanbanlane')->gen(10);
zenData('kanbancell')->loadYaml('rdkanbancell')->gen(20);
zenData('kanbanlaneorder')->gen(0);
zenData('story')->gen(0);
zenData('task')->loadYaml('rdkanbantask')->gen(20);
zenData('bug')->gen(0);

/**
title=测试 kanbanModel->getExecutionKanban();
timeout=0
cid=16916

- 测试获取execution2的执行看板信息 @columns:2, lanes:2, cards:1
- 测试获取execution2 story的执行看板信息 @columns:1, lanes:1, cards:0
- 测试获取execution2 task的执行看板信息 @columns:1, lanes:1, cards:1
- 测试获取execution2 bug的执行看板信息 @columns:10, lanes:1, cards:0
- 测试获取execution3的执行看板信息 @columns:2, lanes:2, cards:1
- 测试获取execution3 story pri的执行看板信息 @columns:0, lanes:1, cards:0
- 测试获取execution3 story category的执行看板信息 @columns:0, lanes:1, cards:0
- 测试获取execution4的执行看板信息 @columns:2, lanes:2, cards:1
- 测试获取execution4 task module的执行看板信息 @columns:2, lanes:1, cards:2
- 测试获取execution4 story source的执行看板信息 @columns:0, lanes:1, cards:0
- 测试execution5的默认泳道组顺序 @group5,group10
- 测试execution5应用用户泳道组顺序 @group10,group5
*/
$executionIDList = array(2, 3, 4);
$browseTypeList  = array('story', 'task', 'bug');
$groupByList     = array('pri', 'category', 'module', 'source', 'assignedTo', 'story', 'severity');

$kanban = new kanbanModelTest();
r($kanban->getExecutionKanbanTest($executionIDList[0])) && p() && e('columns:2, lanes:2, cards:1');
r($kanban->getExecutionKanbanTest($executionIDList[0], $browseTypeList[0])) && p() && e('columns:1, lanes:1, cards:0');
r($kanban->getExecutionKanbanTest($executionIDList[0], $browseTypeList[1])) && p() && e('columns:1, lanes:1, cards:1');
r($kanban->getExecutionKanbanTest($executionIDList[0], $browseTypeList[2])) && p() && e('columns:10, lanes:1, cards:0');
r($kanban->getExecutionKanbanTest($executionIDList[1])) && p() && e('columns:2, lanes:2, cards:1');
r($kanban->getExecutionKanbanTest($executionIDList[1], $browseTypeList[0], $groupByList[0])) && p() && e('columns:0, lanes:1, cards:0');
r($kanban->getExecutionKanbanTest($executionIDList[1], $browseTypeList[0], $groupByList[1])) && p() && e('columns:0, lanes:1, cards:0');
r($kanban->getExecutionKanbanTest($executionIDList[2])) && p() && e('columns:2, lanes:2, cards:1');
r($kanban->getExecutionKanbanTest($executionIDList[2], $browseTypeList[1], $groupByList[2])) && p() && e('columns:2, lanes:1, cards:2');
r($kanban->getExecutionKanbanTest($executionIDList[2], $browseTypeList[0], $groupByList[3])) && p() && e('columns:0, lanes:1, cards:0');
r($kanban->getExecutionKanbanGroupKeysTest(5)) && p() && e('group5,group10');
$tester->dao->insert(TABLE_KANBANLANEORDER)->data(array('account' => 'admin', 'execution' => 5, 'orders' => '10,5', 'editedDate' => '2026-10-26 10:00:00'))->exec();
r($kanban->getExecutionKanbanGroupKeysTest(5)) && p() && e('group10,group5');
