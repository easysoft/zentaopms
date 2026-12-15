#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

zenData('kanban')->gen(5);
zenData('kanbanregion')->gen(20);
zenData('kanbancell')->gen(100);
zenData('kanbancolumn')->gen(100);
zenData('kanbanlane')->gen(100);
zenData('kanbangroup')->gen(100);
zenData('kanbancard')->gen(100);

/**

title=测试 kanbanModel->getKanbanData();
timeout=0
cid=16924

- 查看获取到的kanban1下的列数据
 - 第0条的title属性 @未开始
 - 第0条的type属性 @column1
- 查看获取到的kanban2下的泳道数据
 - 第0条的title属性 @默认泳道
 - 第0条的type属性 @common
- 查看获取到的kanban3下的区域数据 @region3
- 查看获取到的kanban4下的列数据
 - 第0条的title属性 @未开始
 - 第0条的type属性 @column13
- 查看获取到的kanban5下的泳道数据
 - 第0条的title属性 @默认泳道
 - 第0条的type属性 @common
- 测试获取到的kanban下的列、泳道和卡片数量 @columns:4, lanes:1, cards:0

- 测试获取到的kanban下的列、泳道和卡片数量 @columns:4, lanes:1, cards:0

- 测试获取到的kanban下的列、泳道和卡片数量 @columns:4, lanes:1, cards:0

- 测试获取到的kanban下的列、泳道和卡片数量 @columns:4, lanes:1, cards:0

- 测试获取到的kanban下的列、泳道和卡片数量 @columns:4, lanes:1, cards:0

*/

global $tester;
$tester->loadModel('kanban');
$kanbanTest = new kanbanModelTest();

r($tester->kanban->getKanbanData(1)[0]['items'][0]['data']['cols'])  && p('0:title,type') && e('未开始,column1');  // 查看获取到的kanban1下的列数据
r($tester->kanban->getKanbanData(2)[0]['items'][0]['data']['lanes']) && p('0:title,type') && e('默认泳道,common'); // 查看获取到的kanban2下的泳道数据
r($tester->kanban->getKanbanData(3)[0]['key'])                       && p('')             && e('region3');         // 查看获取到的kanban3下的区域数据
r($tester->kanban->getKanbanData(4)[0]['items'][0]['data']['cols'])  && p('0:title,type') && e('未开始,column13'); // 查看获取到的kanban4下的列数据
r($tester->kanban->getKanbanData(5)[0]['items'][0]['data']['lanes']) && p('0:title,type') && e('默认泳道,common'); // 查看获取到的kanban5下的泳道数据

r($kanbanTest->getKanbanDataTest(1)) && p() && e('columns:4, lanes:1, cards:0'); // 测试获取到的kanban下的列、泳道和卡片数量
r($kanbanTest->getKanbanDataTest(2)) && p() && e('columns:4, lanes:1, cards:0'); // 测试获取到的kanban下的列、泳道和卡片数量
r($kanbanTest->getKanbanDataTest(3)) && p() && e('columns:4, lanes:1, cards:0'); // 测试获取到的kanban下的列、泳道和卡片数量
r($kanbanTest->getKanbanDataTest(4)) && p() && e('columns:4, lanes:1, cards:0'); // 测试获取到的kanban下的列、泳道和卡片数量
r($kanbanTest->getKanbanDataTest(5)) && p() && e('columns:4, lanes:1, cards:0'); // 测试获取到的kanban下的列、泳道和卡片数量