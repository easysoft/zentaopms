#!/usr/bin/env php
<?php

/**

title=测试 zaiModel::batchSyncTargets()
timeout=0
cid=0

- 空批次无需 ZAI 配置即可成功 @success
- 空批次返回空数据数组 @1
- 非空批次在配置不可用时返回失败 @fail
- 配置不可用时保留错误提示 @1
- 配置不可用时标记为致命错误 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$zai = (new zaiModelTest())->instance;
/* An empty object also prevents fallback to environment-specific ZAI settings. */
$zai->setSetting((object)array());

$result = $zai->batchSyncTargets('memory-test', array());
r($result['result']) && p() && e('success'); // 空批次无需 ZAI 配置即可成功
r($result['data'] === array()) && p() && e('1'); // 空批次返回空数据数组

$contents = array(array('key' => 'bug-1', 'content' => 'Batch sync test', 'content_type' => 'markdown'));
$result = $zai->batchSyncTargets('memory-test', $contents);
r($result['result']) && p() && e('fail'); // 非空批次在配置不可用时返回失败
r($result['message'] === $lang->zai->configurationUnavailable) && p() && e('1'); // 配置不可用时保留错误提示
r($result['fatal'] === true) && p() && e('1'); // 配置不可用时标记为致命错误
