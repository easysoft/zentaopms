#!/usr/bin/env php
<?php

/**

title=测试 zaiModel::getZaiLogFile();
timeout=0
cid=0

- 日志与调试均关闭时返回空串 @1
 - 开启日志时返回 ZAI JSONL 日志路径 @1
- 仅开启调试时也返回日志路径 @1
- 日志路径位于应用日志目录 @1
- 日志文件名包含当天日期 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');

$zai = new zaiModelTest();
$originalConfig = clone $config->zai;
$originalDebug  = $config->debug;

$config->zai->log = false;
$config->debug    = false;
r($zai->getZaiLogFileTest() === '') && p() && e('1'); // 日志与调试均关闭时返回空串

$config->zai->log = true;
$logFile = $zai->getZaiLogFileTest();
r(str_contains($logFile, 'zai-') && str_ends_with($logFile, '.jsonl')) && p() && e('1'); // 开启日志时返回 ZAI JSONL 日志路径

$config->zai->log = false;
$config->debug    = true;
r($zai->getZaiLogFileTest() !== '') && p() && e('1'); // 仅开启调试时也返回日志路径

$config->zai->log = true;
$logFile = $zai->getZaiLogFileTest();
r(str_starts_with($logFile, $app->getLogRoot())) && p() && e('1'); // 日志路径位于应用日志目录
r(str_contains($logFile, date('Ymd'))) && p() && e('1'); // 日志文件名包含当天日期

$config->zai   = $originalConfig;
$config->debug = $originalDebug;
