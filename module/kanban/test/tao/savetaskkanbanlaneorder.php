#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';
su('admin');
zenData('kanbanlane')->gen(0);
zenData('kanbanlaneorder')->gen(0);

/**
title=测试 kanbanTao->saveTaskKanbanLaneOrder();
timeout=0
cid=0
- 综合看板保存成功 @1
- 综合看板保存完整泳道顺序 @9106,9103,9105,9104,9107
- 其他账号保存各自的泳道顺序 @9107,9106,9105,9104,9103
- 其他账号保存不影响当前账号的顺序 @9106,9103,9105,9104,9107
- 单类型保存只替换该类型的顺序位置 @9108,9103,9105,9104,9107,9106
- 提交其他执行的泳道时保存失败 @0
- 非法类型保存失败 @0
- 空泳道列表保存失败 @0
- 已删除的执行保存失败 @0
- 顺序超过字段长度时保存失败且不写入 @0,0
*/
global $tester;
$lanes = array(9101 => array('epic', '业务需求泳道'), 9102 => array('requirement', '用户需求泳道'), 9103 => array('parentStory', '父研发需求泳道'), 9104 => array('story', '研发需求泳道'), 9105 => array('bug', 'Bug泳道'), 9106 => array('task', '任务泳道'), 9107 => array('risk', '风险泳道'));
foreach($lanes as $laneID => $lane) $tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => $laneID, 'execution' => 9101, 'type' => $lane[0], 'region' => 0, 'group' => 0, 'name' => $lane[1], 'order' => $laneID - 9100, 'deleted' => 0))->exec();
$execution = new stdClass();
$execution->id = 9101; $execution->deleted = '0'; $execution->isTpl = '0'; $execution->lifetime = 'short'; $execution->attribute = ''; $execution->hasProduct = 1;

$kanban = new kanbanTaoTest();
r($kanban->saveTaskKanbanLaneOrderTest($execution, '9106,9103,9105,9104,9107', 'all', 'admin') ? '1' : '0') && p() && e('1');
r($tester->dao->select('orders')->from(TABLE_KANBANLANEORDER)->where('account')->eq('admin')->andWhere('execution')->eq(9101)->fetch('orders')) && p() && e('9106,9103,9105,9104,9107');
$kanban->saveTaskKanbanLaneOrderTest($execution, '9107,9106,9105,9104,9103', 'all', 'user1');
r($tester->dao->select('orders')->from(TABLE_KANBANLANEORDER)->where('account')->eq('user1')->andWhere('execution')->eq(9101)->fetch('orders')) && p() && e('9107,9106,9105,9104,9103');
r($tester->dao->select('orders')->from(TABLE_KANBANLANEORDER)->where('account')->eq('admin')->andWhere('execution')->eq(9101)->fetch('orders')) && p() && e('9106,9103,9105,9104,9107');
$tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => 9108, 'execution' => 9101, 'type' => 'task', 'region' => 0, 'group' => 0, 'name' => '任务泳道B', 'order' => 8, 'deleted' => 0))->exec();
$kanban->saveTaskKanbanLaneOrderTest($execution, '9108,9106', 'task', 'admin');
r($tester->dao->select('orders')->from(TABLE_KANBANLANEORDER)->where('account')->eq('admin')->andWhere('execution')->eq(9101)->fetch('orders')) && p() && e('9108,9103,9105,9104,9107,9106');
r($kanban->saveTaskKanbanLaneOrderTest($execution, '9201', 'all', 'admin') ? '1' : '0') && p() && e('0');
r($kanban->saveTaskKanbanLaneOrderTest($execution, '9108,9106', 'invalid', 'admin') ? '1' : '0') && p() && e('0');
r($kanban->saveTaskKanbanLaneOrderTest($execution, '', 'all', 'admin') ? '1' : '0') && p() && e('0');
$deletedExecution = clone $execution; $deletedExecution->deleted = '1';
r($kanban->saveTaskKanbanLaneOrderTest($deletedExecution, '9103', 'all', 'admin') ? '1' : '0') && p() && e('0');
for($index = 1; $index <= 30; $index++) $tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => 2000000000 + $index, 'execution' => 9102, 'type' => 'task', 'region' => 0, 'group' => 0, 'name' => "任务泳道{$index}", 'order' => $index, 'deleted' => 0))->exec();
$longExecution = clone $execution; $longExecution->id = 9102;
$longLaneIDs = implode(',', range(2000000001, 2000000030));
$result = $kanban->saveTaskKanbanLaneOrderTest($longExecution, $longLaneIDs, 'all', 'admin') ? '1' : '0';
$count  = $tester->dao->select('COUNT(id) AS count')->from(TABLE_KANBANLANEORDER)->where('account')->eq('admin')->andWhere('execution')->eq(9102)->fetch('count');
r($result . ',' . $count) && p() && e('0,0');
