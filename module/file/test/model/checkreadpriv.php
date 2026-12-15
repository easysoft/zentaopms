#!/usr/bin/env php
<?php

/**

title=测试 fileModel->checkReadPriv();
timeout=0
cid=0

- 其他用户可以读取无对象文件 @1
- 无对象文件仍不允许其他用户执行写操作 @0
- 其他用户可以读取未保存的编辑器图片 @1
- 其他用户可以读取带 gid 的无对象文件 @1
- 没有上传者的无对象文件也允许读取 @1
- 已删除的无对象文件不允许读取 @0
- 允许读取已删除文件时可以读取无对象文件 @1
- 指向不存在业务对象的文件不允许读取 @0
- 缺少业务对象 ID 的文件允许读取 @1
- 缺少业务对象 ID 的文件仍不允许其他用户执行写操作 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';

zenData('user')->gen(2);

global $tester;
$tester->loadModel('file');

$objectless      = (object)array('objectType' => '',         'objectID' => 0, 'gid' => '',          'extra' => '',       'addedBy' => 'user1', 'deleted' => 0);
$editorFile      = (object)array('objectType' => 'editor',   'objectID' => 0, 'gid' => '',          'extra' => 'editor', 'addedBy' => 'user1', 'deleted' => 0);
$gidFile         = (object)array('objectType' => '',         'objectID' => 0, 'gid' => 'legacy-gid', 'extra' => '',       'addedBy' => 'user1', 'deleted' => 0);
$anonymousFile   = (object)array('objectType' => '',         'objectID' => 0, 'gid' => '',          'extra' => '',       'addedBy' => '',      'deleted' => 0);
$deletedFile     = (object)array('objectType' => '',         'objectID' => 0, 'gid' => '',          'extra' => '',       'addedBy' => 'user1', 'deleted' => 1);
$invalidObject   = (object)array('objectType' => 'unknown',  'objectID' => 1, 'gid' => '',          'extra' => '',       'addedBy' => 'user1', 'deleted' => 0);
$missingObjectID = (object)array('objectType' => 'task',     'objectID' => 0, 'gid' => '',          'extra' => '',       'addedBy' => 'user1', 'deleted' => 0);

su('user2');
$tester->app->user->admin = false;

r($tester->file->checkReadPriv($objectless)) && p() && e('1');
r($tester->file->checkPriv($objectless)) && p() && e('0');
r($tester->file->checkReadPriv($editorFile)) && p() && e('1');
r($tester->file->checkReadPriv($gidFile)) && p() && e('1');
r($tester->file->checkReadPriv($anonymousFile)) && p() && e('1');
r($tester->file->checkReadPriv($deletedFile)) && p() && e('0');
r($tester->file->checkReadPriv($deletedFile, true)) && p() && e('1');
r($tester->file->checkReadPriv($invalidObject)) && p() && e('0');
r($tester->file->checkReadPriv($missingObjectID)) && p() && e('1');
r($tester->file->checkPriv($missingObjectID)) && p() && e('0');
