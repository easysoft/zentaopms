#!/usr/bin/env php
<?php

/**

title=测试 fileModel::checkPriv() 编辑器附件对象授权
timeout=0

- 管理员可访问私有文档中的编辑器附件 @1
- 普通用户不能访问私有文档中的编辑器附件 @0
- 管理员可访问自己未绑定的编辑器草稿附件 @1
- 管理员不能访问他人的未绑定编辑器草稿附件 @0
- 普通用户不能访问管理员的未绑定编辑器草稿附件 @0
- 上传者可访问自己未绑定的编辑器草稿附件 @1
- 管理员不能访问关联文档不存在的编辑器附件 @0
- 普通用户不能访问关联文档不存在的编辑器附件 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';

zenData('user')->gen(5);
zenData('userview')->gen(0);
zenData('usergroup')->gen(0);

$doc = zenData('doc');
$doc->id->range('1');
$doc->lib->range('1');
$doc->acl->range('private');
$doc->status->range('normal');
$doc->addedBy->range('admin');
$doc->users->range('');
$doc->groups->range('');
$doc->readUsers->range('');
$doc->readGroups->range('');
$doc->gen(1);

$file = zenData('file');
$file->id->range('1-4');
$file->objectType->range('doc{4}');
$file->objectID->range('1,0,0,99');
$file->extra->range('editor{4}');
$file->addedBy->range('admin,admin,user1,admin');
$file->deleted->range('0{4}');
$file->gen(4);

global $tester;
$tester->loadModel('file');

su('admin');
$file1 = $tester->file->getByID(1);
$file2 = $tester->file->getByID(2);
$file3 = $tester->file->getByID(3);
$file4 = $tester->file->getByID(4);

r($tester->file->checkPriv($file1)) && p() && e('1');
r($tester->file->checkPriv($file2)) && p() && e('1');
r($tester->file->checkPriv($file3)) && p() && e('0');
r($tester->file->checkPriv($file4)) && p() && e('0');

su('user1');
r($tester->file->checkPriv($file1)) && p() && e('0');
r($tester->file->checkPriv($file2)) && p() && e('0');
r($tester->file->checkPriv($file3)) && p() && e('1');
r($tester->file->checkPriv($file4)) && p() && e('0');