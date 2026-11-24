#!/usr/bin/env php
<?php

/**

title=测试 fileModel::updateSearchIndex();
timeout=0
cid=0

- 步骤1：文件不存在时返回失败 @0
- 步骤2：无父表映射的附件更新成功 @1
- 步骤3：无父表映射时索引使用默认界面和文件 id
 - 属性vision @rnd
 - 属性objectType @file
 - 属性objectID @1
- 步骤4：标题按分词写入且 createdDate 使用传入值
 - 属性title @ alpha
 - 属性createdDate @2026-07-07 10:00:00
- 步骤5：父表没有 vision 列时索引界面仍为 rnd @rnd
- 步骤6：父对象 vision 为 lite 时索引继承 lite @lite
- 步骤7：评论附件取 action 的 vision @or
- 步骤8：createdDate 为空时写入当天 @1
- 步骤9：同一文件再次更新后只保留一条索引 @1
- 步骤10：再次更新后标题被新分词结果替换 @ beta_

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');

zenData('story')->gen(3);
zenData('action')->gen(4);

$file = zenData('file');
$file->objectType->range('traincourse,bug,story,comment,task');
$file->objectID->range('11,2,3,4,5');
$file->gen(5);

$tester->dao->update(TABLE_STORY)->set('vision')->eq('lite')->where('id')->eq(3)->exec();
$tester->dao->update(TABLE_ACTION)->set('vision')->eq('or')->where('id')->eq(4)->exec();
$tester->dao->delete()->from(TABLE_SEARCHINDEX)->exec();

$fileTest = new fileModelTest();

$missing = $fileTest->updateSearchIndexTest(999, 'Missing', '2026-07-07 10:00:00');

$traincourseSaved = $fileTest->updateSearchIndexTest(1, 'Alpha', '2026-07-07 10:00:00');
$traincourseRow   = $tester->dao->select('vision,objectType,objectID,title,createdDate')->from(TABLE_SEARCHINDEX)->where('objectType')->eq('file')->andWhere('objectID')->eq(1)->fetch();

$fileTest->updateSearchIndexTest(2, 'BugFile', '2026-07-07 11:00:00');
$bugRow = $tester->dao->select('vision')->from(TABLE_SEARCHINDEX)->where('objectType')->eq('file')->andWhere('objectID')->eq(2)->fetch();

$fileTest->updateSearchIndexTest(3, 'StoryFile', '2026-07-07 12:00:00');
$storyRow = $tester->dao->select('vision')->from(TABLE_SEARCHINDEX)->where('objectType')->eq('file')->andWhere('objectID')->eq(3)->fetch();

$fileTest->updateSearchIndexTest(4, 'CommentFile', '2026-07-07 13:00:00');
$commentRow = $tester->dao->select('vision')->from(TABLE_SEARCHINDEX)->where('objectType')->eq('file')->andWhere('objectID')->eq(4)->fetch();

$fileTest->updateSearchIndexTest(5, 'TaskFile', '');
$taskRow = $tester->dao->select('createdDate')->from(TABLE_SEARCHINDEX)->where('objectType')->eq('file')->andWhere('objectID')->eq(5)->fetch();
$taskDateMatched = $taskRow && strpos((string)$taskRow->createdDate, helper::today()) === 0;

$fileTest->updateSearchIndexTest(1, 'Beta', '2026-07-07 10:00:00');
$updatedRows = $tester->dao->select('id,title')->from(TABLE_SEARCHINDEX)->where('objectType')->eq('file')->andWhere('objectID')->eq(1)->fetchAll();
$updatedRow  = $tester->dao->select('title')->from(TABLE_SEARCHINDEX)->where('objectType')->eq('file')->andWhere('objectID')->eq(1)->fetch();

r($missing) && p() && e('0'); // 步骤1：文件不存在时返回失败
r($traincourseSaved) && p() && e('1'); // 步骤2：无父表映射的附件更新成功
r($traincourseRow) && p('vision,objectType,objectID') && e('rnd,file,1'); // 步骤3：无父表映射时索引使用默认界面和文件 id
r($traincourseRow) && p('title,createdDate') && e(' alpha,2026-07-07 10:00:00'); // 步骤4：标题按分词写入且 createdDate 使用传入值
r($bugRow->vision) && p() && e('rnd'); // 步骤5：父表没有 vision 列时索引界面仍为 rnd
r($storyRow->vision) && p() && e('lite'); // 步骤6：父对象 vision 为 lite 时索引继承 lite
r($commentRow->vision) && p() && e('or'); // 步骤7：评论附件取 action 的 vision
r($taskDateMatched) && p() && e('1'); // 步骤8：createdDate 为空时写入当天
r(count($updatedRows)) && p() && e('1'); // 步骤9：同一文件再次更新后只保留一条索引
r($updatedRow->title) && p() && e(' beta_'); // 步骤10：再次更新后标题被新分词结果替换