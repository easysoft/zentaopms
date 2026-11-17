#!/usr/bin/env php
<?php

/**

title=测试 searchTao::processFileRecord();
timeout=0
cid=0

- 步骤1：标题不含扩展名时补充扩展名 @说明.txt
- 步骤2：附件摘要使用父对象类型、编号和标题 @1
- 步骤3：附件链接指向父对象详情页 @1
- 步骤4：标题已含扩展名时不再追加 @说明.docx
- 步骤5：评论附件回退为文件下载链接且摘要为空 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

$project = zenData('project');
$project->id->range('1');
$project->name->range('项目一');
$project->model->range('scrum');
$project->type->range('project');
$project->multiple->range('1');
$project->gen(1);

$task = zenData('task');
$task->id->range('1');
$task->name->range('任务一');
$task->project->range('1');
$task->execution->range('1');
$task->gen(1);

su('admin');

$searchTest = new searchTaoTest();

$fileCache = array(
    1 => (object)array('id' => 1, 'objectType' => 'task',    'objectID' => 1, 'title' => '说明',     'extension' => 'txt'),
    2 => (object)array('id' => 2, 'objectType' => 'task',    'objectID' => 1, 'title' => '说明.docx', 'extension' => 'docx'),
    3 => (object)array('id' => 3, 'objectType' => 'comment', 'objectID' => 101, 'title' => '评论图片', 'extension' => 'png'),
);
$resolvedFileParents = array(
    1 => (object)array('fileID' => 1, 'resolvedType' => 'task',    'resolvedID' => 1),
    2 => (object)array('fileID' => 2, 'resolvedType' => 'task',    'resolvedID' => 1),
    3 => (object)array('fileID' => 3, 'resolvedType' => 'comment', 'resolvedID' => 101),
);
$parentTitles = array(1 => '任务一', 2 => '任务一', 3 => '');

$record1 = (object)array('objectType' => 'file', 'objectID' => 1, 'title' => '说明', 'summary' => '');
$record2 = (object)array('objectType' => 'file', 'objectID' => 2, 'title' => '说明.docx', 'summary' => '');
$record3 = (object)array('objectType' => 'file', 'objectID' => 3, 'title' => '评论图片', 'summary' => '');

$result1 = $searchTest->processFileRecordTest($record1, $fileCache, $resolvedFileParents, $parentTitles, array());
$result2 = $searchTest->processFileRecordTest($record2, $fileCache, $resolvedFileParents, $parentTitles, array());
$result3 = $searchTest->processFileRecordTest($record3, $fileCache, $resolvedFileParents, $parentTitles, array());

$taskUrlMatched = strpos($result1->url, 'm=task&f=view') !== false;
$summaryMatched = $result1->summary === '所属任务: #1 任务一';
$fileFallback   = $result3->summary === '' && strpos($result3->url, 'm=file&f=download') !== false;

r($result1->title) && p() && e('说明.txt'); // 步骤1：标题不含扩展名时补充扩展名
r($summaryMatched) && p() && e('1'); // 步骤2：附件摘要使用父对象类型、编号和标题
r($taskUrlMatched) && p() && e('1'); // 步骤3：附件链接指向父对象详情页
r($result2->title) && p() && e('说明.docx'); // 步骤4：标题已含扩展名时不再追加
r($fileFallback) && p() && e('1'); // 步骤5：评论附件回退为文件下载链接且摘要为空
