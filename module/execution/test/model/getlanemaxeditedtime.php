#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
su('admin');
zenData('project')->loadYaml('project')->gen(10);
zenData('kanbanlane')->loadYaml('kanbanlane')->gen(10);
zenData('kanbanregion')->gen(0);
zenData('kanbangrouporder')->gen(0);
zenData('kanbanlaneorder')->gen(0);

/**
title=测试 executionModel->getLaneMaxEditedTime();
timeout=0
cid=16325

- 获取迭代看板的最后更新时间 @2022-01-07 00:00:00
- 获取迭代看板的最后更新时间 @2022-01-08 00:00:00
- 获取迭代看板的最后更新时间 @2022-01-09 00:00:00
- 获取迭代看板的最后更新时间 @0
- 获取迭代看板的最后更新时间 @0
- 用户顺序编辑时间纳入最后更新时间 @2022-01-10 00:00:00
- 任务看板泳道顺序编辑时间纳入最后更新时间 @2022-01-11 00:00:00
*/

$executionIdList = array(2, 3, 4, 5, 6);
global $tester;
$tester->loadModel('execution');
r($tester->execution->getLaneMaxEditedTime($executionIdList[0])) && p() && e('2022-01-07 00:00:00'); // 获取迭代看板的最后更新时间
r($tester->execution->getLaneMaxEditedTime($executionIdList[1])) && p() && e('2022-01-08 00:00:00'); // 获取迭代看板的最后更新时间
r($tester->execution->getLaneMaxEditedTime($executionIdList[2])) && p() && e('2022-01-09 00:00:00'); // 获取迭代看板的最后更新时间
r($tester->execution->getLaneMaxEditedTime($executionIdList[3])) && p() && e('0'); // 获取迭代看板的最后更新时间
r($tester->execution->getLaneMaxEditedTime($executionIdList[4])) && p() && e('0'); // 获取迭代看板的最后更新时间
$tester->dao->insert(TABLE_KANBANREGION)->data(array('id' => 9001, 'kanban' => 2, 'space' => 0, 'name' => '测试区域', 'order' => 1, 'deleted' => 0))->exec();
$tester->dao->insert(TABLE_KANBANGROUPORDER)->data(array('account' => 'admin', 'region' => 9001, 'orders' => '1', 'editedDate' => '2022-01-10 00:00:00'))->exec();
r($tester->execution->getLaneMaxEditedTime($executionIdList[0])) && p() && e('2022-01-10 00:00:00'); // 用户顺序编辑时间纳入最后更新时间
$tester->dao->insert(TABLE_KANBANLANEORDER)->data(array('account' => 'admin', 'execution' => 2, 'orders' => '1', 'editedDate' => '2022-01-11 00:00:00'))->exec();
r($tester->execution->getLaneMaxEditedTime($executionIdList[0])) && p() && e('2022-01-11 00:00:00'); // 任务看板泳道顺序编辑时间纳入最后更新时间
