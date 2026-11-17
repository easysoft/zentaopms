#!/usr/bin/env php
<?php

error_reporting(E_ERROR);

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$zd_user = zenData('user');
$zd_user->id->range('1');
$zd_user->account->range('admin');
$zd_user->realname->range('admin');
$zd_user->last->range('(M)-(w)')->type('timestamp')->format('YYYY-MM-DD hh:mm:ss');
$zd_user->feedback->range('0');
$zd_user->scoreLevel->range('0');
$zd_user->resetExpired->range('0');
$zd_user->jira->range('0');
$zd_user->deleted->range('0');
$zd_user->gen(1);

su('admin');
$tester->loadModel('artifact');

$testObj = new artifactModelTest();
/**

title=测试 artifactModel::splitArtifactFileName()
timeout=0
cid=0

- 步骤1：普通扩展名 @demo|.jar
- 步骤2：复合扩展名 @demo|.tar.gz
- 步骤3：隐藏文件 @.bashrc|
- 步骤4：带多个点的普通文件名 @version.1.2.3|.txt
- 步骤5：无扩展名文件 @README|
- 步骤6：复合扩展名大小写不敏感 @app|.MIN.JS

*/

r(implode('|', $testObj->splitArtifactFileNameTest('demo.jar')))       && p() && e('demo|.jar');        // 步骤1：普通扩展名
r(implode('|', $testObj->splitArtifactFileNameTest('demo.tar.gz')))    && p() && e('demo|.tar.gz');     // 步骤2：复合扩展名
r(implode('|', $testObj->splitArtifactFileNameTest('.bashrc')))        && p() && e('.bashrc|');         // 步骤3：隐藏文件
r(implode('|', $testObj->splitArtifactFileNameTest('version.1.2.3.txt'))) && p() && e('version.1.2.3|.txt'); // 步骤4：带多个点的普通文件名
r(implode('|', $testObj->splitArtifactFileNameTest('README')))         && p() && e('README|');          // 步骤5：无扩展名文件
r(implode('|', $testObj->splitArtifactFileNameTest('app.MIN.JS')))     && p() && e('app|.MIN.JS');      // 步骤6：复合扩展名大小写不敏感
