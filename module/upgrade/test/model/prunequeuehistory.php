#!/usr/bin/env php
<?php
declare(strict_types=1);

/**

title=测试 upgradeModel->pruneQueueHistory();
timeout=0
cid=0

- 已存在 cron 仅保留最新 done 记录 @1
- 已存在 cron 的 wait 记录不被删除 @1
- 已删除 cron 的 done 记录全部清理 @1
- 重复清理不再删除数据 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->loadYaml('user')->gen(5);

su('admin');

$upgrade = new upgradeModelTest();
$dao     = $tester->dao;
$marker  = 'moduleName=test&methodName=pruneQueueHistory';

$testCronIDs = $dao->select('id')->from(TABLE_CRON)->where('command')->eq($marker)->fetchPairs('id', 'id');
if(!empty($testCronIDs))
{
    $dao->delete()->from(TABLE_QUEUE)->where('cron')->in(array_keys($testCronIDs))->exec();
    $dao->delete()->from(TABLE_CRON)->where('id')->in(array_keys($testCronIDs))->exec();
}

$cron = new stdclass();
$cron->m       = '*';
$cron->h       = '*';
$cron->dom     = '*';
$cron->mon     = '*';
$cron->dow     = '*';
$cron->command = $marker;
$cron->type    = 'zentao';
$cron->status  = 'normal';
$dao->insert(TABLE_CRON)->data($cron)->exec();
$cronID = (int)$dao->lastInsertID();
$missingCronID = $cronID + 100000;

$insertQueue = function(int $cronID, string $status, string $createdDate) use ($dao): int
{
    $queue = new stdclass();
    $queue->cron        = $cronID;
    $queue->type        = 'zentao';
    $queue->command     = 'test';
    $queue->status      = $status;
    $queue->createdDate = $createdDate;
    $dao->insert(TABLE_QUEUE)->data($queue)->exec();
    return (int)$dao->lastInsertID();
};

$oldDoneID     = $insertQueue($cronID, 'done', '2025-01-01 00:00:00');
$latestDoneID  = $insertQueue($cronID, 'done', '2025-02-01 00:00:00');
$waitID        = $insertQueue($cronID, 'wait', '2024-12-01 00:00:00');
$missingDoneID = $insertQueue($missingCronID, 'done', '2025-01-01 00:00:00');
$insertQueue($missingCronID, 'done', '2025-02-01 00:00:00');

r($upgrade->pruneQueueHistory()) && p() && e('1');

$existingDoneIDs = $dao->select('id')->from(TABLE_QUEUE)->where('cron')->eq($cronID)->andWhere('status')->eq('done')->fetchPairs('id', 'id');
r(count($existingDoneIDs) === 1 && isset($existingDoneIDs[$latestDoneID]) && !isset($existingDoneIDs[$oldDoneID])) && p() && e('1');

$waitExists = $dao->select('id')->from(TABLE_QUEUE)->where('id')->eq($waitID)->fetch('id');
r(!empty($waitExists)) && p() && e('1');

$missingDoneCount = (int)$dao->select('COUNT(1) AS countValue')->from(TABLE_QUEUE)->where('cron')->eq($missingCronID)->andWhere('status')->eq('done')->fetch('countValue');
r($missingDoneCount === 0) && p() && e('1');

r($upgrade->pruneQueueHistory()) && p() && e('1');

$dao->delete()->from(TABLE_QUEUE)->where('id')->in(array($latestDoneID, $waitID, $missingDoneID))->exec();
$dao->delete()->from(TABLE_CRON)->where('id')->eq($cronID)->exec();
