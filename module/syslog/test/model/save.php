#!/usr/bin/env php
<?php

/**

title=测试 syslogModel::save();
timeout=0
cid=0

- 保存 Webhook 日志成功 @1
- 按 objectType 和 objectID 查询到日志 @1
- 日志 topic 为 webhook @webhook
- 日志 action 字段保留 @101
- 保存应用接入日志成功 @1
- 应用接入日志 topic 为 entry_access @entry_access
- 保存报告生成日志成功 @1
- 报告生成日志 topic 为 report_generation @report_generation
- 未登记 objectType 拒绝写入 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$logRoot = sys_get_temp_dir() . '/zentao-log-model-' . getmypid() . DIRECTORY_SEPARATOR;
if(!is_dir($logRoot)) mkdir($logRoot, 0700, true);
$tester->app->logRoot = $logRoot;
logFileBackend::setRoot($logRoot);

su('admin');
$log = new syslogModelTest();
$savedWebhook = $log->saveTest(array('objectType' => 'webhook', 'objectID' => 11, 'action' => 101, 'url' => 'https://example.test', 'result' => 'ok'));
$savedEntry   = $log->saveTest(array('objectType' => 'entry', 'objectID' => 22, 'action' => 'access', 'result' => 'entry ok'));
$savedReport  = $log->saveTest(array('objectType' => 'reporttemplate', 'objectID' => 33, 'action' => 'generate', 'result' => 'report ok'));
$savedUnknown = $log->saveTest(array('objectType' => 'unknown', 'objectID' => 44));
$webhookList  = $log->getListTest(array('fields' => array('objectType' => 'webhook', 'objectID' => '11')));
$entryList    = $log->getListTest(array('fields' => array('objectType' => 'entry', 'objectID' => '22')));
$reportList   = $log->getListTest(array('fields' => array('objectType' => 'reporttemplate', 'objectID' => '33')));

r($savedWebhook) && p() && e('1');
r(count($webhookList['list'])) && p() && e('1');
r($webhookList['list'][0]->topic) && p() && e('webhook');
r($webhookList['list'][0]->action) && p() && e('101');
r($savedEntry) && p() && e('1');
r($entryList['list'][0]->topic) && p() && e('entry_access');
r($savedReport) && p() && e('1');
r($reportList['list'][0]->topic) && p() && e('report_generation');
r($savedUnknown) && p() && e('0');

foreach((array)glob($logRoot . '*.jsonl') as $file) unlink($file);
rmdir($logRoot);
