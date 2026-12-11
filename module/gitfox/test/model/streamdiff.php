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
$params     = array('page' => 1, 'pageSize' => 20, 'ref' => $branch);
$commitData = $gitfoxTest->apiGetCommitsTest($repoID, $params);
$commits    = is_object($commitData) ? zget(zget($commitData, 'data', null), 'commits', array()) : array();
$commit     = !empty($commits) ? current($commits) : null;
$commitSHA  = is_object($commit) ? (string)zget($commit, 'sha', '') : '';

/**

title=测试 gitfoxModel::streamDiff();
timeout=0
cid=0

- 步骤 1：range diff 流式请求成功属性result @1
- 步骤 2：同分支 range diff 没有输出属性length @0
- 步骤 3：range diff 流式请求不产生 dao 错误属性error @0
- 步骤 4：commit diff 流式请求成功属性result @1
- 步骤 5：commit diff 输出包含标准文件头属性hasDiff @1

*/

r($gitfoxTest->streamDiffTest("/repos/{$repoID}/diff", array('range' => "{$branch}...{$branch}"))) && p('result') && e('1'); // 步骤 1：range diff 流式请求成功
r($gitfoxTest->streamDiffTest("/repos/{$repoID}/diff", array('range' => "{$branch}...{$branch}"))) && p('length') && e('0'); // 步骤 2：同分支 range diff 没有输出
r($gitfoxTest->streamDiffTest("/repos/{$repoID}/diff", array('range' => "{$branch}...{$branch}"))) && p('error') && e('0'); // 步骤 3：range diff 流式请求不产生 dao 错误
r($gitfoxTest->streamDiffTest("/repos/{$repoID}/commits/diff", array('sha' => $commitSHA))) && p('result') && e('1'); // 步骤 4：commit diff 流式请求成功
r($gitfoxTest->streamDiffTest("/repos/{$repoID}/commits/diff", array('sha' => $commitSHA))) && p('hasDiff') && e('1'); // 步骤 5：commit diff 输出包含标准文件头

$repoData->cleanup();