#!/usr/bin/env php
<?php

/**

title=测试 entryModel::getLogs();
timeout=0
cid=16250

- 步骤1：正常情况-获取ID为1的entry日志列表数量 @6
- 步骤2：边界值-获取不存在ID的entry日志列表数量 @5
- 步骤3：排序测试-验证日志对象类型和ID
 - 第0条的objectType属性 @entry
 - 第0条的0:objectID属性 @1
- 步骤4：排序测试-验证正序排列
 - 第0条的objectType属性 @entry
 - 第0条的0:objectID属性 @2
- 步骤5：内容验证-检查日志URL和内容类型
 - 第0条的url属性 @/entry/view/1
 - 第0条的0:contentType属性 @html

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$logRoot = sys_get_temp_dir() . '/zentao-entry-log-' . getmypid() . DIRECTORY_SEPARATOR;
if(!is_dir($logRoot)) mkdir($logRoot, 0700, true);
$tester->app->logRoot = $logRoot;
logFileBackend::setRoot($logRoot);
$nodeID = $tester->app->service('log')->nodeID();
$ids    = array(1, 1, 1, 1, 1, 1, 2, 2, 3, 3, 999, 999, 999, 999, 999);
$now    = time();
foreach($ids as $index => $objectID)
{
    $timestamp = $now - (15 - $index);
    logFileBackend::append(array(
        'schemaVersion' => 1,
        'time' => gmdate('Y-m-d\TH:i:s\Z', $timestamp),
        'date' => date('Ymd', $timestamp),
        'eventID' => 'entry-log-' . $index,
        'source' => 'php',
        'nodeID' => $nodeID,
        'level' => 'info',
        'topic' => 'entry_access',
        'message' => '/entry/view/' . $objectID,
        'fields' => array(
            'objectType' => 'entry',
            'objectID' => (string)$objectID,
            'action' => (string)($index + 1),
            'url' => '/entry/view/' . $objectID,
            'contentType' => $objectID === 1 ? 'html' : 'json',
            'result' => 'success',
        ),
    ));
}

zenData('user')->gen(5);

su('admin');

$entryTest = new entryModelTest();

r(count($entryTest->getLogsTest(1))) && p() && e('6'); // 步骤1：正常情况-获取ID为1的entry日志列表数量
r(count($entryTest->getLogsTest(999))) && p() && e('5'); // 步骤2：边界值-获取不存在ID的entry日志列表数量
r(array_values($entryTest->getLogsTest(1, 'date_desc'))) && p('0:objectType,objectID') && e('entry,1'); // 步骤3：排序测试-验证日志对象类型和ID
r(array_values($entryTest->getLogsTest(2, 'date_asc'))) && p('0:objectType,objectID') && e('entry,2'); // 步骤4：排序测试-验证正序排列
r(array_values($entryTest->getLogsTest(1))) && p('0:url,contentType') && e('/entry/view/1,html'); // 步骤5：内容验证-检查日志URL和内容类型

foreach((array)glob($logRoot . '*.jsonl') as $file) unlink($file);
rmdir($logRoot);
