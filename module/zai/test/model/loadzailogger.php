#!/usr/bin/env php
<?php

/**

title=测试 zaiModel::loadZaiLogger();
timeout=0
cid=0

- 首次按需加载日志类 @1
- 加载后日志类可用 @1
- 重复调用保持成功 @1
- 日志类来自 SDK 目录 @1
- 日志类具备写入方法 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');

$zai = new zaiModelTest();

r($zai->loadZaiLoggerTest()) && p() && e('1'); // 首次按需加载日志类
r(class_exists('zaiLogger')) && p() && e('1'); // 加载后日志类可用
r($zai->loadZaiLoggerTest()) && p() && e('1'); // 重复调用保持成功

$reflection = new ReflectionClass('zaiLogger');
r($reflection->getFileName() === $app->coreLibRoot . 'zaisdk' . DS . 'zailogger.class.php') && p() && e('1'); // 日志类来自 SDK 目录
r(method_exists('zaiLogger', 'log')) && p() && e('1'); // 日志类具备写入方法
