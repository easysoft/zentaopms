#!/usr/bin/env php
<?php

/**

title=测试 kanbanZen::buildExecutionItems();
timeout=0
cid=17701

- 关闭执行归入末尾分组后，总分组数 @4
- 非关闭执行按项目分组后，第一组文案 @所有执行
- 第一组包含的执行数 @1
- 第一组第一个执行的文案 @执行A
- 第一组第一个执行的值 @11
- 第一组第一个执行包含所属项目搜索键 @项目1
- 第二组文案 @项目2
- 第二组第一个执行的值 @13
- 末尾分组文案与执行状态文案一致 @已关闭
- 末尾分组内项目文案 @项目1
- 末尾分组内关闭执行文案 @执行B
- 末尾分组内关闭执行的值 @12

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

$project = zenData('project');
$project->id->range('1,2,3,11,12,13');
$project->type->range('project,project,project,sprint,sprint,sprint');
$project->name->range('项目1,项目2,项目3,执行A,执行B,执行C');
$project->status->range('doing,wait,closed,doing,closed,wait');
$project->vision->range('rnd');
$project->deleted->range('0');
$project->order->range('1,2,3,1,2,1');
$project->project->range('0,0,0,1,1,2');
$project->gen(6);

su('admin');

global $tester, $lang;
$tester->loadModel('program');
$tester->app->user->admin = true;
$closedLabel = zget($lang->program->statusList, 'closed', '');

$kanbanTest = new kanbanZenTest();
$items = $kanbanTest->buildExecutionItemsTest();

r(count($items))                       && p() && e('4');              // 关闭执行归入末尾分组后，总分组数
r($items[0]['text'])                   && p() && e('所有执行');       // 非关闭执行按项目分组后，第一组文案
r(count($items[1]['items']))           && p() && e('1');              // 第一组包含的执行数
r($items[1]['items'][0]['text'])       && p() && e('执行A');           // 第一组第一个执行的文案
r($items[1]['items'][0]['value'])      && p() && e('11');             // 第一组第一个执行的值
r($items[1]['items'][0]['keys'])       && p() && e('项目1');           // 第一组第一个执行包含所属项目搜索键
r($items[2]['text'])                   && p() && e('项目2');           // 第二组文案
r($items[2]['items'][0]['value'])      && p() && e('13');             // 第二组第一个执行的值
r($items[3]['text'])                   && p() && e('已关闭');         // 末尾分组文案与执行状态文案一致
r($items[3]['items'][0]['text'])       && p() && e('项目1');           // 末尾分组内项目文案
r($items[3]['items'][0]['items'][0]['text']) && p() && e('执行B');     // 末尾分组内关闭执行文案
r($items[3]['items'][0]['items'][0]['value']) && p() && e('12');       // 末尾分组内关闭执行的值
