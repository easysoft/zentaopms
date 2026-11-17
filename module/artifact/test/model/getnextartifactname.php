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

$zd_company = zenData('company');
$zd_company->id->range('1');
$zd_company->name->range('禅道软件');
$zd_company->admins->range('admin');
$zd_company->guest->range('0');
$zd_company->gen(1);
$dbh->exec("UPDATE zt_company SET admins = ',admin,' WHERE id = 1");
global $app;
$app->company = $dbh->query('SELECT * FROM zt_company WHERE id = 1')->fetch(PDO::FETCH_OBJ);

su('admin');
$tester->loadModel('artifact');

zenData('ops_artifact_libs')->gen(0);
$lib = zenData('ops_artifact_libs');
$lib->id->range('1');
$lib->spaceID->range('1');
$lib->repoID->range('0');
$lib->name->range('重命名测试库');
$lib->code->range('rename-test');
$lib->desc->range('测试制品重命名');
$lib->type->range('file');
$lib->scope->range('space');
$lib->createdBy->range('admin');
$lib->createdDate->range('`2026-01-01 00:00:00`');
$lib->editedBy->range('admin');
$lib->editedDate->range('`2026-01-01 00:00:00`');
$lib->deleted->range('0');
$lib->gen(1);

zenData('ops_artifact_groups')->gen(0);
$group = zenData('ops_artifact_groups');
$group->id->range('1');
$group->artifactLibID->range('1');
$group->parentID->range('0');
$group->name->range('release');
$group->type->range('file');
$group->createdBy->range('admin');
$group->createdDate->range('`2026-01-01 00:00:00`');
$group->editedBy->range('admin');
$group->editedDate->range('`2026-01-01 00:00:00`');
$group->deleted->range('0');
$group->gen(1);

$group = zenData('ops_artifact_groups');
$group->id->range('2');
$group->artifactLibID->range('1');
$group->parentID->range('1');
$group->name->range('build');
$group->type->range('file');
$group->createdBy->range('admin');
$group->createdDate->range('`2026-01-01 00:00:00`');
$group->editedBy->range('admin');
$group->editedDate->range('`2026-01-01 00:00:00`');
$group->deleted->range('0');
$group->gen(1);

$group = zenData('ops_artifact_groups');
$group->id->range('3');
$group->artifactLibID->range('1');
$group->parentID->range('2');
$group->name->range('linux');
$group->type->range('file');
$group->createdBy->range('admin');
$group->createdDate->range('`2026-01-01 00:00:00`');
$group->editedBy->range('admin');
$group->editedDate->range('`2026-01-01 00:00:00`');
$group->deleted->range('0');
$group->gen(1);

zenData('ops_artifact_assets')->gen(0);
$assetList = array(
    array('id' => 1, 'groupID' => 3, 'basename' => 'demo.jar', 'deleted' => '0'),
    array('id' => 2, 'groupID' => 3, 'basename' => 'demo(1).jar', 'deleted' => '0'),
    array('id' => 3, 'groupID' => 3, 'basename' => 'demo(2).jar', 'deleted' => '0'),
    array('id' => 4, 'groupID' => 3, 'basename' => 'demo(3).jar', 'deleted' => '1'),
    array('id' => 5, 'groupID' => 3, 'basename' => 'demo.tar.gz', 'deleted' => '0'),
    array('id' => 6, 'groupID' => 3, 'basename' => 'demo(1).tar.gz', 'deleted' => '0'),
    array('id' => 7, 'groupID' => 3, 'basename' => '.bashrc', 'deleted' => '0'),
    array('id' => 8, 'groupID' => 2, 'basename' => 'report.zip', 'deleted' => '0')
);

foreach($assetList as $assetData)
{
    $asset = zenData('ops_artifact_assets');
    $asset->id->range((string)$assetData['id']);
    $asset->artifactLibID->range('1');
    $asset->groupID->range((string)$assetData['groupID']);
    $asset->packageID->range('0');
    $asset->versionID->range('0');
    $asset->blobID->range('0');
    $asset->type->range('file');
    $asset->basename->range($assetData['basename']);
    $asset->contentType->range('application/octet-stream');
    $asset->rank->range('main');
    $asset->checksum->range('');
    $asset->createdBy->range('admin');
    $asset->createdDate->range('`2026-01-01 00:00:00`');
    $asset->editedBy->range('admin');
    $asset->editedDate->range('`2026-01-01 00:00:00`');
    $asset->deleted->range($assetData['deleted']);
    $asset->gen(1);
}

$testObj = new artifactModelTest();
/**

title=测试 artifactModel::getNextArtifactName()
timeout=0
cid=0

- 步骤1：制品库不存在时返回空 @
- 步骤2：目录不存在时返回空 @
- 步骤3：连续名称和已删除记录处理 @demo(3).jar
- 步骤4：文件名大小写不敏感 @DEMO(3).JAR
- 步骤5：复合扩展名处理 @demo(2).tar.gz
- 步骤6：隐藏文件处理 @.bashrc(1)
- 步骤7：只查询当前目录 @report(1).zip

*/

r($testObj->getNextArtifactNameTest(999, 'release/build/linux', 'demo.jar') === '') && p() && e('1');       // 步骤1：制品库不存在时返回空
r($testObj->getNextArtifactNameTest(1, 'missing/linux', 'demo.jar') === '') && p() && e('1');              // 步骤2：目录不存在时返回空
r($testObj->getNextArtifactNameTest(1, 'release/build/linux', 'demo.jar')) && p() && e('demo(3).jar');     // 步骤3：连续名称和已删除记录处理
r($testObj->getNextArtifactNameTest(1, 'release/build/linux', 'DEMO.JAR')) && p() && e('DEMO(3).JAR');     // 步骤4：文件名大小写不敏感
r($testObj->getNextArtifactNameTest(1, 'release/build/linux', 'demo.tar.gz')) && p() && e('demo(2).tar.gz'); // 步骤5：复合扩展名处理
r($testObj->getNextArtifactNameTest(1, 'release/build/linux', '.bashrc')) && p() && e('.bashrc(1)');       // 步骤6：隐藏文件处理
r($testObj->getNextArtifactNameTest(1, 'release/build', 'report.zip')) && p() && e('report(1).zip');       // 步骤7：只查询当前目录
