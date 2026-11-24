#!/usr/bin/env php
<?php

/**

title=测试 searchTao::fetchFileRecords();
timeout=0
cid=0

- 步骤1：空搜索结果返回空附件缓存 @0
- 步骤2：仅非附件记录返回空附件缓存 @0
- 步骤3：按附件记录的文件 ID 返回缓存 @2
- 步骤4：返回附件的标题
 - 第1条的title属性 @任务附件
 - 第3条的title属性 @评论附件
- 步骤5：重复的附件记录只保留一条 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

global $tester;
$dao = $tester->dao;
$dao->delete()->from(TABLE_FILE)->exec();

$fileList = array(
    array('id' => 1, 'objectType' => 'task',    'objectID' => 11, 'title' => '任务附件', 'extension' => 'txt', 'createdBy' => 'admin'),
    array('id' => 2, 'objectType' => 'bug',     'objectID' => 22, 'title' => '缺陷附件', 'extension' => 'png', 'createdBy' => 'admin'),
    array('id' => 3, 'objectType' => 'comment', 'objectID' => 33, 'title' => '评论附件', 'extension' => 'doc', 'createdBy' => 'admin'),
);
foreach($fileList as $file) $dao->insert(TABLE_FILE)->data($file)->exec();

su('admin');

$searchTest = new searchTaoTest();

$emptyResult   = $searchTest->fetchFileRecordsTest(array());
$noFileResult  = $searchTest->fetchFileRecordsTest(array((object)array('objectType' => 'task', 'objectID' => 11)));
$fileResult    = $searchTest->fetchFileRecordsTest(array((object)array('objectType' => 'file', 'objectID' => 1), (object)array('objectType' => 'task', 'objectID' => 11), (object)array('objectType' => 'file', 'objectID' => 3)));
$repeatResult  = $searchTest->fetchFileRecordsTest(array((object)array('objectType' => 'file', 'objectID' => 1), (object)array('objectType' => 'file', 'objectID' => 1)));

r(count($emptyResult))  && p() && e('0'); // 步骤1：空搜索结果返回空附件缓存
r(count($noFileResult)) && p() && e('0'); // 步骤2：仅非附件记录返回空附件缓存
r(count($fileResult))   && p() && e('2'); // 步骤3：按附件记录的文件 ID 返回缓存
r($fileResult)          && p('1:title;3:title') && e('任务附件;评论附件'); // 步骤4：返回附件的标题
r(count($repeatResult)) && p() && e('1'); // 步骤5：重复的附件记录只保留一条
