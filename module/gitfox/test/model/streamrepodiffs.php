#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
include dirname(__FILE__, 2) . '/lib/repodata.class.php';

zenData('entry')->loadYaml('entry')->gen(1);
su('admin');

$gitfoxTest = new gitfoxModelTest();
$repoData   = new gitfoxRepoData();
$repo       = $repoData->createRepo();
$repoID     = (int)$repo->id;
$branch     = (string)$repo->defaultBranch;
$repoData->createBranch($repoID, 'feat', $branch);

/**

title=测试 gitfoxModel::streamRepoDiffs();
timeout=0
cid=0

- 步骤 1：同分支比较流式请求成功属性result @1
- 步骤 2：同分支比较没有diff输出属性length @0
- 步骤 3：不同分支比较流式请求成功属性result @1
- 步骤 4：不同分支比较不产生 dao 错误属性error @0
- 步骤 5：传入 files 过滤参数请求成功属性result @1

*/

r($gitfoxTest->streamRepoDiffsTest($repoID, $branch, $branch)) && p('result') && e('1'); // 步骤 1：同分支比较流式请求成功
r($gitfoxTest->streamRepoDiffsTest($repoID, $branch, $branch)) && p('length') && e('0'); // 步骤 2：同分支比较没有diff输出
r($gitfoxTest->streamRepoDiffsTest($repoID, 'feat', $branch)) && p('result') && e('1'); // 步骤 3：不同分支比较流式请求成功
r($gitfoxTest->streamRepoDiffsTest($repoID, 'feat', $branch)) && p('error') && e('0'); // 步骤 4：不同分支比较不产生 dao 错误
r($gitfoxTest->streamRepoDiffsTest($repoID, $branch, $branch, array(array('path' => 'README.md', 'start_line' => 0)))) && p('result') && e('1'); // 步骤 5：传入 files 过滤参数请求成功

$repoData->cleanup();