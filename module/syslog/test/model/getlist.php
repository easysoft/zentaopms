#!/usr/bin/env php
<?php

/**

title=测试 syslogModel::getList();
timeout=0
cid=0

- 未指定 topic 时只查询 Webhook、应用接入和报告生成日志 @3
- 默认按时间倒序返回最新的 Webhook 日志 @webhook
- 按 objectType 和 objectID 精确过滤业务日志 @1
- 过滤结果保留 action 字段 @webhookAction
- 未登记 objectType 不查询任何 topic @0
- 分页查询返回过滤后的总记录数 @3
- 分页偏移后返回 1 条日志 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
require_once dirname(__FILE__, 2) . '/lib/syslogfixture.class.php';

error_reporting(E_ERROR);

$logRoot = syslogTestFixture::init('getlist');
syslogTestFixture::write(array(
    syslogTestFixture::event('event-webhook', array(
        'time'    => gmdate('Y-m-d\TH:i:s\Z', time() - 30),
        'topic'   => 'webhook',
        'message' => 'webhook message',
        'fields'  => array('objectType' => 'webhook', 'objectID' => '11', 'action' => 'webhookAction'),
    )),
    syslogTestFixture::event('event-entry', array(
        'time'    => gmdate('Y-m-d\TH:i:s\Z', time() - 60),
        'topic'   => 'entry_access',
        'message' => 'entry message',
        'fields'  => array('objectType' => 'entry', 'objectID' => '22', 'action' => 'entryAction'),
    )),
    syslogTestFixture::event('event-report', array(
        'time'    => gmdate('Y-m-d\TH:i:s\Z', time() - 90),
        'topic'   => 'report_generation',
        'message' => 'report message',
        'fields'  => array('objectType' => 'reporttemplate', 'objectID' => '33', 'action' => 'reportAction'),
    )),
    syslogTestFixture::event('event-error', array(
        'time'    => gmdate('Y-m-d\TH:i:s\Z', time() - 10),
        'topic'   => 'error',
        'message' => 'error message',
        'fields'  => array('module' => 'syslog', 'method' => 'browse'),
    )),
));

su('admin');
$log = new syslogModelTest();

$all       = $log->getListTest(array());
$webhook   = $log->getListTest(array('fields' => array('objectType' => 'webhook', 'objectID' => '11')));
$unknown   = $log->getListTest(array('fields' => array('objectType' => 'unknown')));
$paginated = $log->getListTest(array(), 1, 1);

r(count($all['list'])) && p() && e('3');
r($all['list'][0]->topic) && p() && e('webhook');
r(count($webhook['list'])) && p() && e('1');
r($webhook['list'][0]->action) && p() && e('webhookAction');
r(count($unknown['list'])) && p() && e('0');
r($paginated['total']) && p() && e('3');
r(count($paginated['list'])) && p() && e('1');

syslogTestFixture::cleanup($logRoot);
