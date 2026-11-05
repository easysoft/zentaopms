#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

zenData('project')->loadYaml('kanbanexecution')->gen(5);
zenData('kanbanregion')->loadYaml('rdkanbanregion')->gen(5);
zenData('kanbangroup')->loadYaml('rdkanbangroup')->gen(20);
zenData('kanbancolumn')->gen(20);
zenData('kanbanlane')->loadYaml('rdkanbanlane')->gen(10);
zenData('kanbancell')->loadYaml('rdkanbancell')->gen(20);
zenData('task')->loadYaml('rdkanbantask')->gen(20);
zenData('kanbangrouporder')->gen(0);

/**

title=测试 kanbanModel->getRDKanban();
timeout=0
cid=16938

- 获取执行1的看板信息
 - 第0条的id属性 @1
 - 第0条的title属性 @泳道1
- 获取执行2的看板信息
 - 第0条的id属性 @7
 - 第0条的title属性 @任务7
- 获取执行3的看板信息
 - 第0条的id属性 @9
 - 第0条的title属性 @未开始
- 获取执行1的看板信息,传入列类型 @0
- 获取执行2的看板信息,传入列类型
 - 第0条的id属性 @2
 - 第0条的title属性 @泳道2
- 获取执行3的看板信息,传入列类型 @0
- 按用户顺序显示泳道组
 - 第0条的id属性 @9002
 - 第0条的title属性 @泳道9002
- 多组时显示泳道排序入口
 - 结果 @1

*/
$executionIDList = array(1, 2, 3);

$kanban = new kanbanModelTest();

r($kanban->getRDKanbanTest($executionIDList[0])[0]['items'][0]['data']['lanes'])          && p('0:id,title') && e('1,泳道1');  // 获取执行1的看板信息
r($kanban->getRDKanbanTest($executionIDList[1])[0]['items'][0]['data']['items'][7][7])    && p('0:id,title') && e('7,任务7');  // 获取执行2的看板信息
r($kanban->getRDKanbanTest($executionIDList[2])[0]['items'][0]['data']['cols'])           && p('0:id,title') && e('9,未开始'); // 获取执行3的看板信息
r($kanban->getRDKanbanTest($executionIDList[0], 'story')[0]['items'])                     && p('')           && e('0');        // 获取执行1的看板信息,传入列类型
r($kanban->getRDKanbanTest($executionIDList[1], 'task')[0]['items'][0]['data']['lanes'])  && p('0:id,title') && e('2,泳道2');  // 获取执行2的看板信息,传入列类型
r($kanban->getRDKanbanTest($executionIDList[2], 'bug')[0]['items'])                       && p('')           && e('0');        // 获取执行3的看板信息,传入列类型

global $tester;
$tester->dao->insert(TABLE_KANBANGROUP)->data(array('id' => 9002, 'kanban' => 1, 'region' => 1, 'order' => 2))->exec();
$tester->dao->insert(TABLE_KANBANLANE)->data(array('id' => 9002, 'execution' => 1, 'type' => 'task', 'region' => 1, 'group' => 9002, 'name' => '泳道9002', 'order' => 2, 'deleted' => 0))->exec();
$tester->dao->insert(TABLE_KANBANGROUPORDER)->data(array('account' => 'admin', 'region' => 1, 'orders' => '9002,1', 'editedDate' => date('Y-m-d H:i:s')))->exec();

$result = $kanban->getRDKanbanTest(1, 'all', 1);
r($result[0]['items'][0]['data']['lanes']) && p('0:id,title') && e('9002,泳道9002');
r(in_array('sortLane', $result[0]['items'][0]['data']['lanes'][0]['actionList'])) && p() && e('1');