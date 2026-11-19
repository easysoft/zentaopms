#!/usr/bin/env php
<?php

/**

title=测试 logModel::getByEventID();
timeout=0
cid=0

- 按事件 ID 查询到日志详情 @event-detail
- 详情保留事件消息 @detail message
- 详情保留平铺后的文件路径 @module/log/model.php
- 详情保留平铺后的行号 @88
- 空事件 ID 返回空 @0
- 不存在的事件 ID 返回空 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
require_once dirname(__FILE__, 2) . '/lib/logfixture.class.php';

error_reporting(E_ERROR);

$logRoot = logTestFixture::init('getbyeventid');
logTestFixture::write(array(logTestFixture::event('event-detail', array(
    'message' => 'detail message',
    'fields'  => array('file' => 'module/log/model.php', 'line' => '88'),
))));

su('admin');
$log = new logModelTest();

r($log->getByEventIDTest('event-detail')) && p('eventID') && e('event-detail');
r($log->getByEventIDTest('event-detail')) && p('message') && e('detail message');
r($log->getByEventIDTest('event-detail')) && p('file') && e('module/log/model.php');
r($log->getByEventIDTest('event-detail')) && p('line') && e('88');
r($log->getByEventIDTest('')) && p() && e('0');
r($log->getByEventIDTest('not-exists')) && p() && e('0');

logTestFixture::cleanup($logRoot);
