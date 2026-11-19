#!/usr/bin/env php
<?php

/**

title=测试 syslogModel::getByRequestID();
timeout=0
cid=0

- 管理员按 requestID 查询到全部 3 条日志 @3
- 查询结果按时间倒序排列 @event-request-admin
- 普通账号只能看到自己的日志和无账号日志 @2
- 普通账号不能看到其他账号的日志事件 @0
- 不存在的 requestID 返回空列表 @0
- 无账号事件对普通账号仍可见 @1
- requestID 采用精确匹配，不包含前缀相近的其他请求 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
require_once dirname(__FILE__, 2) . '/lib/syslogfixture.class.php';

error_reporting(E_ERROR);

$logRoot = syslogTestFixture::init('getbyrequestid');
syslogTestFixture::write(array(
    syslogTestFixture::event('event-request-admin', array(
        'time'      => gmdate('Y-m-d\TH:i:s\Z', time() - 10),
        'requestID' => 'request-1',
        'fields'    => array('account' => 'admin'),
    )),
    syslogTestFixture::event('event-request-empty', array(
        'time'      => gmdate('Y-m-d\TH:i:s\Z', time() - 20),
        'requestID' => 'request-1',
        'level'     => 'notice',
        'fields'    => array('account' => ''),
    )),
    syslogTestFixture::event('event-request-user', array(
        'time'      => gmdate('Y-m-d\TH:i:s\Z', time() - 30),
        'requestID' => 'request-1',
        'level'     => 'info',
        'fields'    => array('account' => 'user1'),
    )),
    syslogTestFixture::event('event-other-request', array(
        'time'      => gmdate('Y-m-d\TH:i:s\Z', time() - 40),
        'requestID' => 'request-2',
        'fields'    => array('account' => 'admin'),
    )),
    syslogTestFixture::event('event-prefix-request', array(
        'time'      => gmdate('Y-m-d\TH:i:s\Z', time() - 50),
        'requestID' => 'request-10',
        'fields'    => array('account' => 'admin'),
    )),
));

su('admin');
$log = new syslogModelTest();

$adminLogs      = $log->getByRequestIDTest('request-1');
$userLogs       = $log->getByRequestIDTest('request-1', 'user1');
$otherLogs      = $log->getByRequestIDTest('request-1', 'user2');
$notFoundLogs   = $log->getByRequestIDTest('not-exists');
$accountless    = array_values(array_filter($userLogs, static fn($item): bool => $item->eventID === 'event-request-empty'));
$otherAccounts  = array_values(array_filter($otherLogs, static fn($item): bool => $item->account === 'admin'));
$prefixLogs     = $log->getByRequestIDTest('request-10');

r(count($adminLogs)) && p() && e('3');
r($adminLogs[0]->eventID) && p() && e('event-request-admin');
r(count($userLogs)) && p() && e('2');
r(count($otherAccounts)) && p() && e('0');
r(count($notFoundLogs)) && p() && e('0');
r(count($accountless)) && p() && e('1');
r(count($prefixLogs)) && p() && e('1');

syslogTestFixture::cleanup($logRoot);
