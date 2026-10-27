#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');
zenData('kanbanlane')->gen(0);

/**
title=测试 kanbanModel->getTaskKanbanLaneMap();
timeout=0
cid=0
- 综合看板返回除业务需求和用户需求外的全部泳道 @9003,9004,9005,9006,9007
- 综合看板的完整集合和可见集合一致 @5,5
- 研发需求看板只返回研发需求泳道 @9004
- 评审阶段隐藏研发需求和 Bug 泳道 @9003,9006,9007
- 模板执行隐藏研发需求和 Bug 泳道 @9003,9006,9007
- 运维类执行隐藏研发需求和 Bug 泳道 @9003,9006,9007
- 已删除的执行返回空集合 @0,0
*/
global $tester;
foreach(array(9001 => 'epic', 9002 => 'requirement', 9003 => 'parentStory', 9004 => 'story', 9005 => 'bug', 9006 => 'task', 9007 => 'risk') as $laneID => $laneType) $tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => $laneID, 'execution' => 9001, 'type' => $laneType, 'region' => 0, 'group' => 0, 'name' => "泳道{$laneID}", 'order' => $laneID - 9000, 'deleted' => 0))->exec();
$tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => 9008, 'execution' => 9001, 'type' => 'story', 'region' => 0, 'group' => 0, 'name' => '已删除泳道', 'order' => 8, 'deleted' => 1))->exec();
$execution = new stdClass();
$execution->id = 9001; $execution->deleted = '0'; $execution->isTpl = '0'; $execution->lifetime = 'short'; $execution->attribute = ''; $execution->hasProduct = 1;

$kanban = new kanbanModelTest();
$result = $kanban->getTaskKanbanLaneMapTest($execution, 'all');
r(implode(',', array_keys($result['all']))) && p() && e('9003,9004,9005,9006,9007');
r(count($result['all']) . ',' . count($result['visible'])) && p() && e('5,5');
r(implode(',', array_keys($kanban->getTaskKanbanLaneMapTest($execution, 'story')['visible']))) && p() && e('9004');
$reviewExecution = clone $execution; $reviewExecution->attribute = 'review';
r(implode(',', array_keys($kanban->getTaskKanbanLaneMapTest($reviewExecution, 'all')['visible']))) && p() && e('9003,9006,9007');
$tplExecution = clone $execution; $tplExecution->isTpl = '1';
r(implode(',', array_keys($kanban->getTaskKanbanLaneMapTest($tplExecution, 'all')['visible']))) && p() && e('9003,9006,9007');
$opsExecution = clone $execution; $opsExecution->lifetime = 'ops';
r(implode(',', array_keys($kanban->getTaskKanbanLaneMapTest($opsExecution, 'all')['visible']))) && p() && e('9003,9006,9007');
$deletedExecution = clone $execution; $deletedExecution->deleted = '1';
$result = $kanban->getTaskKanbanLaneMapTest($deletedExecution, 'all');
r(count($result['all']) . ',' . count($result['visible'])) && p() && e('0,0');
