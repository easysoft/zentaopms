#!/usr/bin/env php
<?php

/**

title=测试 searchTao::fetchParentTitles();
timeout=0
cid=0

- 步骤1：只返回支持类型的父对象标题 @4
- 步骤2：任务、Bug、需求分别取对应标题字段
 - 属性1 @任务一
 - 属性2 @Bug标题
 - 属性3 @需求标题
- 步骤3：父对象不存在时标题为空 @1
- 步骤4：不支持的类型不查询标题 @1
- 步骤5：标题结果按文件 ID 返回 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

$task = zenData('task');
$task->id->range('1-2');
$task->name->range('任务一,任务二');
$task->project->range('1');
$task->execution->range('1');
$task->gen(2);

$bug = zenData('bug');
$bug->id->range('1');
$bug->title->range('Bug标题');
$bug->product->range('1');
$bug->gen(1);

$story = zenData('story');
$story->id->range('1');
$story->title->range('需求标题');
$story->type->range('story');
$story->product->range('1');
$story->gen(1);

su('admin');

$searchTest = new searchTaoTest();

$resolvedFileParents = array(
    1 => (object)array('fileID' => 1, 'resolvedType' => 'task',    'resolvedID' => 1),
    2 => (object)array('fileID' => 2, 'resolvedType' => 'bug',     'resolvedID' => 1),
    3 => (object)array('fileID' => 3, 'resolvedType' => 'story',   'resolvedID' => 1),
    4 => (object)array('fileID' => 4, 'resolvedType' => 'user',    'resolvedID' => 1),
    5 => (object)array('fileID' => 5, 'resolvedType' => 'unknown', 'resolvedID' => 1),
    6 => (object)array('fileID' => 6, 'resolvedType' => 'task',    'resolvedID' => 99),
);

$titles = $searchTest->fetchParentTitlesTest($resolvedFileParents);

$missingTitleEmpty = array_key_exists(6, $titles) && $titles[6] === '';
$unsupportedSkipped = !isset($titles[4]) && !isset($titles[5]);
$titlesKeyedByFile = count(array_diff(array(1, 2, 3, 6), array_keys($titles))) === 0;

r(count($titles)) && p() && e('4'); // 步骤1：只返回支持类型的父对象标题
r($titles) && p('1;2;3') && e('任务一;Bug标题;需求标题'); // 步骤2：任务、Bug、需求分别取对应标题字段
r($missingTitleEmpty) && p() && e('1'); // 步骤3：父对象不存在时标题为空
r($unsupportedSkipped) && p() && e('1'); // 步骤4：不支持的类型不查询标题
r($titlesKeyedByFile) && p() && e('1'); // 步骤5：标题结果按文件 ID 返回
