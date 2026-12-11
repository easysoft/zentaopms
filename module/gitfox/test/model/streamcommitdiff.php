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
$params     = array('page' => 1, 'pageSize' => 20, 'ref' => $repo->defaultBranch);
$commitData = $gitfoxTest->apiGetCommitsTest($repoID, $params);
$commits    = is_object($commitData) ? zget(zget($commitData, 'data', null), 'commits', array()) : array();
$commit     = !empty($commits) ? current($commits) : null;
$commitSHA  = is_object($commit) ? (string)zget($commit, 'sha', '') : '';

/**

title=测试 gitfoxModel::streamCommitDiff();
timeout=0
cid=0

- 步骤 1：真实提交流式请求成功属性result @1
- 步骤 2：真实提交流式请求不产生 dao 错误属性error @0
- 步骤 3：真实提交产生diff输出属性hasOutput @1
- 步骤 4：diff输出包含标准文件头属性hasDiff @1
- 步骤 5：初始提交diff包含README内容属性hasReadme @1

*/

r($gitfoxTest->streamCommitDiffTest($repoID, $commitSHA)) && p('result') && e('1'); // 步骤 1：真实提交流式请求成功
r($gitfoxTest->streamCommitDiffTest($repoID, $commitSHA)) && p('error') && e('0'); // 步骤 2：真实提交流式请求不产生 dao 错误
r($gitfoxTest->streamCommitDiffTest($repoID, $commitSHA)) && p('hasOutput') && e('1'); // 步骤 3：真实提交产生diff输出
r($gitfoxTest->streamCommitDiffTest($repoID, $commitSHA)) && p('hasDiff') && e('1'); // 步骤 4：diff输出包含标准文件头
r($gitfoxTest->streamCommitDiffTest($repoID, $commitSHA)) && p('hasReadme') && e('1'); // 步骤 5：初始提交diff包含README内容

$repoData->cleanup();