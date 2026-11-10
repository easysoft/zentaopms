#!/usr/bin/env php
<?php

/**

title=测试 zaiModel::getZaiLogger();
timeout=0
cid=0

- 关闭日志时不创建记录器 @1
- 开启日志时返回 SDK 记录器 @1
- 记录器绑定当前日志文件 @1
- 默认请求体上限来自 SDK @1
- 配置的请求体上限生效 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');

$zai = new zaiModelTest();
$originalConfig = clone $config->zai;
$originalDebug  = $config->debug;

$config->zai->log = false;
$config->debug    = false;
r($zai->getZaiLoggerTest() === null) && p() && e('1'); // 关闭日志时不创建记录器

$config->zai->log = true;
$logger = $zai->getZaiLoggerTest();
r($logger instanceof zaiLogger) && p() && e('1'); // 开启日志时返回 SDK 记录器
r($logger->getFile() === $zai->getZaiLogFileTest()) && p() && e('1'); // 记录器绑定当前日志文件

$readBodyLimit = function($logger) { return Closure::bind(function() { return $this->bodyLimit; }, $logger, zaiLogger::class)->__invoke(); };
r($readBodyLimit($logger) === zaiLogger::DEFAULT_BODY_LIMIT) && p() && e('1'); // 默认请求体上限来自 SDK

$config->zai->logBodyLimit = 128;
$logger = $zai->getZaiLoggerTest();
r($readBodyLimit($logger) === 128) && p() && e('1'); // 配置的请求体上限生效

$config->zai   = $originalConfig;
$config->debug = $originalDebug;
