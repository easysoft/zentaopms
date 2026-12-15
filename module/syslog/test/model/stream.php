#!/usr/bin/env php
<?php

/**

title=测试 syslog 大文件流式查询；
timeout=0
cid=0

- 时间倒序第一页返回最新日志 @event-1999
- 流式浏览返回精确总数 @2000
- 流式计数与浏览总数一致 @2000

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
require_once dirname(__FILE__, 2) . '/lib/syslogfixture.class.php';

error_reporting(E_ERROR);

$logRoot = syslogTestFixture::init('stream');
$lines   = '';
$base    = time() - 4000;
for($i = 0; $i < 2000; $i++)
{
    $event = syslogTestFixture::event('event-' . $i, array(
        'time'    => gmdate('Y-m-d\TH:i:s\Z', $base + $i),
        'topic'   => 'cron',
        'message' => str_repeat('x', 2048),
    ));
    $lines .= json_encode($event, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
}
file_put_contents(logFileBackend::path('cron', 'test-node'), $lines);
unset($lines);

su('admin');
$log = new syslogModelTest();
$filters = array('topics' => array('cron'), 'fromDate' => date('Ymd'), 'toDate' => date('Ymd'));
$result  = $log->browseLogsTest($filters, 0, 20, 'time_desc');
$count   = $log->countLogsTest($filters);

r($result['list'][0]['eventID'] ?? '') && p() && e('event-1999');
r($result['total']) && p() && e('2000');
r($count) && p() && e('2000');

syslogTestFixture::cleanup($logRoot);
