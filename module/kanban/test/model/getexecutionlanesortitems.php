#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');
zenData('kanbanlane')->gen(0);
zenData('kanbanlaneorder')->gen(0);

/**
title=测试 kanbanModel->getExecutionLaneSortItems();
timeout=0
cid=0
- 按用户顺序返回综合看板泳道列表 @9004,9001,9002,9003,9005
- 列表文本取泳道名称并解码 HTML 实体 @任务泳道,父需求泳道,研发需求<A>,Bug泳道,风险泳道
- 研发需求看板只返回研发需求泳道 @9002
- 父研发需求看板只返回父研发需求泳道 @9001
- 非法类型返回空列表 @0
- 已删除的执行返回空列表 @0
- 其他账号没有顺序记录时使用默认顺序 @9001,9002,9003,9004,9005
*/
global $tester;
$lanes = array(9001 => array('parentStory', '父需求泳道'), 9002 => array('story', '研发需求<A>'), 9003 => array('bug', 'Bug泳道'), 9004 => array('task', '任务泳道'), 9005 => array('risk', '风险泳道'));
foreach($lanes as $laneID => $lane) $tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => $laneID, 'execution' => 9001, 'type' => $lane[0], 'region' => 0, 'group' => 0, 'name' => $laneID == 9002 ? '研发需求&lt;A&gt;' : $lane[1], 'order' => $laneID - 9000, 'deleted' => 0))->exec();
$tester->dao->insert(TABLE_KANBANLANEORDER)->data(array('account' => 'admin', 'execution' => 9001, 'orders' => '9004,9001', 'editedDate' => '2026-10-26 10:00:00'))->exec();
$execution = new stdClass();
$execution->id = 9001; $execution->deleted = '0'; $execution->isTpl = '0'; $execution->lifetime = 'short'; $execution->attribute = ''; $execution->hasProduct = 1;

$kanban = new kanbanModelTest();
r(implode(',', array_column($kanban->getExecutionLaneSortItemsTest($execution, 'all', 'admin'), 'id'))) && p() && e('9004,9001,9002,9003,9005');
r(implode(',', array_column($kanban->getExecutionLaneSortItemsTest($execution, 'all', 'admin'), 'text'))) && p() && e('任务泳道,父需求泳道,研发需求<A>,Bug泳道,风险泳道');
r(implode(',', array_column($kanban->getExecutionLaneSortItemsTest($execution, 'story', 'admin'), 'id'))) && p() && e('9002');
r(implode(',', array_column($kanban->getExecutionLaneSortItemsTest($execution, 'parentStory', 'admin'), 'id'))) && p() && e('9001');
r(count($kanban->getExecutionLaneSortItemsTest($execution, 'invalid', 'admin'))) && p() && e('0');
$deletedExecution = clone $execution; $deletedExecution->deleted = '1';
r(count($kanban->getExecutionLaneSortItemsTest($deletedExecution, 'all', 'admin'))) && p() && e('0');
r(implode(',', array_column($kanban->getExecutionLaneSortItemsTest($execution, 'all', 'user1'), 'id'))) && p() && e('9001,9002,9003,9004,9005');
