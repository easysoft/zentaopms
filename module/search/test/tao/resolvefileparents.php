#!/usr/bin/env php
<?php

/**

title=测试 searchTao::resolveFileParents();
timeout=0
cid=0

- 步骤1：空附件缓存返回空解析结果 @0
- 步骤2：普通附件解析为自身归属对象
 - 第1条的resolvedType属性 @task
 - 第1条的resolvedID属性 @11
- 步骤3：评论附件按动态解析真实归属对象
 - 第2条的resolvedType属性 @story
 - 第2条的resolvedID属性 @21
- 步骤4：评论动态不存在时保留评论类型
 - 第3条的resolvedType属性 @comment
 - 第3条的resolvedID属性 @999
- 步骤5：返回全部附件的解析结果 @3

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

global $tester;
$dao = $tester->dao;
$dao->delete()->from(TABLE_ACTION)->exec();

$dao->insert(TABLE_ACTION)->data(array('id' => 101, 'objectType' => 'story', 'objectID' => 21, 'actor' => 'admin', 'action' => 'commented', 'date' => helper::now(), 'vision' => 'rnd'))->exec();
$dao->insert(TABLE_ACTION)->data(array('id' => 102, 'objectType' => 'task',  'objectID' => 22, 'actor' => 'admin', 'action' => 'commented', 'date' => helper::now(), 'vision' => 'rnd'))->exec();

su('admin');

$searchTest = new searchTaoTest();

$fileCache = array(
    1 => (object)array('id' => 1, 'objectType' => 'task',    'objectID' => 11),
    2 => (object)array('id' => 2, 'objectType' => 'comment', 'objectID' => 101),
    3 => (object)array('id' => 3, 'objectType' => 'comment', 'objectID' => 999),
);

$emptyResult  = $searchTest->resolveFileParentsTest(array());
$parentResult = $searchTest->resolveFileParentsTest($fileCache);

r(count($emptyResult))  && p() && e('0'); // 步骤1：空附件缓存返回空解析结果
r($parentResult)        && p('1:resolvedType,resolvedID') && e('task,11');    // 步骤2：普通附件解析为自身归属对象
r($parentResult)        && p('2:resolvedType,resolvedID') && e('story,21');   // 步骤3：评论附件按动态解析真实归属对象
r($parentResult)        && p('3:resolvedType,resolvedID') && e('comment,999'); // 步骤4：评论动态不存在时保留评论类型
r(count($parentResult)) && p() && e('3'); // 步骤5：返回全部附件的解析结果
