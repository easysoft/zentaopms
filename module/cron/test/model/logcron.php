#!/usr/bin/env php
<?php

/**

title=测试 cronModel::logCron();
timeout=0
cid=15884

- 写入 cron syslog 事件 @1
- 日志文件使用 jsonl 扩展名 @1
- 日志内容包含 test_log_content @1
- 事件 topic 为 cron @cron
- 结构化字段保留 queueID @9
- 执行耗时保留为 durationMs @42
- 多行内容仍写为单行 JSON @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');

$logRoot = sys_get_temp_dir() . '/zentao-cron-log-' . getmypid() . DIRECTORY_SEPARATOR;
if(!is_dir($logRoot)) mkdir($logRoot, 0777, true);
$tester->app->logRoot = $logRoot;
logFileBackend::setRoot($logRoot);
$cron = new cronModelTest();

$cron->logCronTest('test_log_content', array(
    'execID'     => 'runner:test',
    'durationMs' => 42,
    'fields'     => array('cronID' => '2', 'queueID' => '9'),
));
$files = glob($logRoot . 'cron-*.jsonl');
$file  = $files[0] ?? '';
$content = $file !== '' ? file_get_contents($file) : '';
$event = $content !== '' ? json_decode(trim($content), true) : array();

r($file !== '') && p() && e('1');
r(str_ends_with($file, '.jsonl')) && p() && e('1');
r(strpos($content, 'test_log_content') !== false) && p() && e('1');
r($event['topic'] ?? '') && p() && e('cron');
r($event['fields']['queueID'] ?? '') && p() && e('9');
r($event['durationMs'] ?? '') && p() && e('42');

$cron->logCronTest("multiline\nlog\ncontent");
$lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$valid = count($lines) >= 2;
foreach($lines as $line) if(!is_array(json_decode($line, true))) $valid = false;
r($valid) && p() && e('1');

foreach($files as $logFile) unlink($logFile);
rmdir($logRoot);
