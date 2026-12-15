#!/usr/bin/env php
<?php

/**

title=测试 syslogModel 查看器查询与能力；
timeout=0
cid=0

- 本地存储支持去重显示 @1
- 本地存储单页最多收集 50000 行 @50000
- 本地存储返回精确浏览总数 @1
- browseLogs 返回过滤后的总数 @2
- browseLogs 按分页只返回 1 条 @1
- browseLogs 保留原始 eventID @event-warning-1
- countLogs 返回过滤后的精确计数 @2

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
require_once dirname(__FILE__, 2) . '/lib/syslogfixture.class.php';

error_reporting(E_ERROR);

$logRoot = syslogTestFixture::init('query');
syslogTestFixture::write(array(
    syslogTestFixture::event('event-warning-1', array(
        'time'  => gmdate('Y-m-d\TH:i:s\Z', time() - 10),
        'level' => 'warning',
    )),
    syslogTestFixture::event('event-warning-2', array(
        'time'  => gmdate('Y-m-d\TH:i:s\Z', time() - 20),
        'level' => 'warning',
    )),
    syslogTestFixture::event('event-info', array(
        'time'  => gmdate('Y-m-d\TH:i:s\Z', time() - 30),
        'level' => 'info',
    )),
));

su('admin');
$log     = new syslogModelTest();
$filters = array('topics' => array('error'), 'levels' => array('warning'), 'fromDate' => date('Ymd'), 'toDate' => date('Ymd'));
$result  = $log->browseLogsTest($filters, 0, 1);
$caps    = $log->capabilitiesTest();

r($caps['dedupe']) && p() && e('1');
r($caps['maxPageRows']) && p() && e('50000');
r($caps['exactBrowseTotal']) && p() && e('1');
r($result['total']) && p() && e('2');
r(count($result['list'])) && p() && e('1');
r($result['list'][0]['eventID']) && p() && e('event-warning-1');
r($log->countLogsTest($filters)) && p() && e('2');

syslogTestFixture::cleanup($logRoot);
