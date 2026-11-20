#!/usr/bin/env php
<?php

/**

title=测试 webhookModel::getLogList();
timeout=0
cid=19699

- 执行webhook模块的getLogListTest方法，参数是1  @9
- 执行webhook模块的getLogListTest方法，参数是999  @1
- 执行webhook模块的getLogListTest方法，参数是1, 'date_asc'))[0] 属性objectID @1
- 执行webhook模块的getLogListTest方法，参数是2, 'date_asc'))[0] 属性action @webhook test
- 执行webhook模块的getLogListTest方法，参数是3  @2

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->gen(10);

$logRoot = sys_get_temp_dir() . '/zentao-webhook-log-' . getmypid() . DIRECTORY_SEPARATOR;
if(!is_dir($logRoot)) mkdir($logRoot, 0700, true);
$tester->app->logRoot = $logRoot;
logFileBackend::setRoot($logRoot);
$nodeID = $tester->app->service('log')->nodeID();
$ids    = array(1, 1, 1, 1, 1, 1, 1, 1, 1, 2, 2, 2, 3, 3, 999);
$now    = time();
foreach($ids as $index => $objectID)
{
    $action = $index + 1;
    $timestamp = $now - (15 - $index);
    logFileBackend::append(array(
        'schemaVersion' => 1,
        'time' => gmdate('Y-m-d\TH:i:s\Z', $timestamp),
        'date' => date('Ymd', $timestamp),
        'eventID' => 'webhook-log-' . $index,
        'source' => 'php',
        'nodeID' => $nodeID,
        'level' => 'info',
        'topic' => 'webhook',
        'message' => 'http://test.com/' . $objectID,
        'fields' => array(
            'objectType' => 'webhook',
            'objectID' => (string)$objectID,
            'action' => (string)$action,
            'url' => 'http://test.com/' . $objectID,
            'contentType' => 'application/json',
            'data' => '{"text":"webhook test(http://test.com/' . $objectID . ')"}',
            'result' => 'success',
        ),
    ));
}

$actionTable = zenData('action');
$actionTable->id->range('1-15');
$actionTable->objectType->range('story');
$actionTable->objectID->range('1-15');
$actionTable->actor->range('admin');
$actionTable->action->range('opened');
$actionTable->gen(15);
zenData('story')->gen(50);
zenData('task')->gen(50);

su('admin');

$webhook = new webhookModelTest();

r(count($webhook->getLogListTest(1))) && p() && e('9');
r(count($webhook->getLogListTest(999))) && p() && e('1');
r(array_values($webhook->getLogListTest(1, 'date_asc'))[0]) && p('objectID') && e('1');
r(array_values($webhook->getLogListTest(2, 'date_asc'))[0]) && p('action') && e('webhook test');
r(count($webhook->getLogListTest(3))) && p() && e('2');

foreach((array)glob($logRoot . '*.jsonl') as $file) unlink($file);
rmdir($logRoot);
