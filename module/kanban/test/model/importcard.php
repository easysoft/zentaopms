#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

zenData('kanban')->gen(6);
zenData('kanbancell')->gen(0);

$card = zenData('kanbancard');
$card->id->range('1-100');
$card->kanban->range('6');
$card->fromID->range('0');
$card->archived->range('0');
$card->deleted->range('0');
$card->gen(100);

$region = zenData('kanbanregion');
$region->id->range('1-5');
$region->kanban->range('1-5');
$region->deleted->range('0{5}');
$region->gen(5);

$group = zenData('kanbangroup');
$group->id->range('1-5');
$group->kanban->range('1-5');
$group->region->range('1-5');
$group->gen(5);

$lane = zenData('kanbanlane');
$lane->id->range('1-5');
$lane->region->range('1-5');
$lane->group->range('1-5');
$lane->deleted->range('0{5}');
$lane->gen(5);

$column = zenData('kanbancolumn');
$column->id->range('1-5');
$column->region->range('1-5');
$column->group->range('1-5');
$column->archived->range('0{5}');
$column->deleted->range('0{5}');
$column->gen(5);

/**

title=测试 kanbanModel->importCard();
timeout=0
cid=16947

- 测试导入卡片72 73 74到column 1属性cards @,72,73,74,
- 测试导入卡片75 76 77到column 2属性cards @,75,76,77,
- 测试导入卡片82 83 84到column 3属性cards @,82,83,84,
- 测试导入卡片85 86 87到column 4属性cards @,85,86,87,
- 测试导入卡片95 96 97到column 5属性cards @,95,96,97,

*/

$cards1 = array('72', '73', '74');
$cards2 = array('75', '76', '77');
$cards3 = array('82', '83', '84');
$cards4 = array('85', '86', '87');
$cards5 = array('95', '96', '97');

$targetLaneIDList = array('1', '2', '3', '4', '5');
$kanbanIDList     = array('1', '2', '3', '4', '5');
$regionIDList     = array('1', '2', '3', '4', '5');
$groupIDList      = array('1', '2', '3', '4', '5');
$columnIDList     = array('1', '2', '3', '4', '5');

$kanban = new kanbanModelTest();

r($kanban->importCardTest($kanbanIDList[0], $regionIDList[0], $groupIDList[0], $columnIDList[0], $cards1, $targetLaneIDList[0])) && p('cards', '|') && e(',72,73,74,'); // 测试导入卡片72 73 74到column 1
r($kanban->importCardTest($kanbanIDList[1], $regionIDList[1], $groupIDList[1], $columnIDList[1], $cards2, $targetLaneIDList[1])) && p('cards', '|') && e(',75,76,77,'); // 测试导入卡片75 76 77到column 2
r($kanban->importCardTest($kanbanIDList[2], $regionIDList[2], $groupIDList[2], $columnIDList[2], $cards3, $targetLaneIDList[2])) && p('cards', '|') && e(',82,83,84,'); // 测试导入卡片82 83 84到column 3
r($kanban->importCardTest($kanbanIDList[3], $regionIDList[3], $groupIDList[3], $columnIDList[3], $cards4, $targetLaneIDList[3])) && p('cards', '|') && e(',85,86,87,'); // 测试导入卡片85 86 87到column 4
r($kanban->importCardTest($kanbanIDList[4], $regionIDList[4], $groupIDList[4], $columnIDList[4], $cards5, $targetLaneIDList[4])) && p('cards', '|') && e(',95,96,97,'); // 测试导入卡片95 96 97到column 5
