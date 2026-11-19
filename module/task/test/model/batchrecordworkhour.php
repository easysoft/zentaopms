#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

/**

title=taskModel->batchRecordWorkhour();
timeout=0
cid=1

- 批量记录任务1、2的工时，返回两个任务的变更 @1,2
- 批量记录工时支持为每条记录指定日期 @2022-01-01,2022-01-02
- 未指定日期时默认当天记录工时 @1

- 记录工时后任务1的消耗工时更新为2 @2
- 记录工时后任务1的剩余工时更新为3 @3
- 未开始的任务记录工时后状态变为进行中 @wait-doing
- 传入空数组时返回空变更 @0
- 批量记录单个任务的工时后状态变为进行中 @wait-doing
- 有任务的耗时未填写时返回错误提示 @请填写"耗时"
- 校验失败时其他任务的工时不会被写入 @0
- 剩余工时不是数字时返回错误提示 @1

*/

$project = zenData('project');
$project->gen(7);

$task = zenData('task');
$task->id->range('1-5');
$task->project->range('1');
$task->execution->range('1-5');
$task->name->prefix("任务")->range('1-5');
$task->story->range('0');
$task->consumed->range('0');
$task->left->range('5');
$task->estimate->range('10');
$task->estStarted->range('2022\-01\-01');
$task->assignedTo->prefix("user")->range('1-5');
$task->status->range("wait,doing,wait,doing,wait");
$task->gen(5);

zenData('effort')->gen(0);
zenData('taskteam')->gen(0);
zenData('user')->gen(20);
zenData('relationoftasks')->gen(0);

$taskTest = new taskModelTest();

$effortList = array();
foreach(array(1, 2) as $taskID)
{
    $effortList[$taskID] = new stdclass();
    $effortList[$taskID]->consumed = 2;
    $effortList[$taskID]->left     = 3;
    $effortList[$taskID]->work     = "记录任务{$taskID}的工时";
    $effortList[$taskID]->date     = $taskID == 1 ? '2022-01-01' : '2022-01-02';
}

$batchResult = $taskTest->batchRecordWorkhourTest($effortList);
r(implode(',', array_keys($batchResult))) && p() && e('1,2'); // 批量记录任务1、2的工时，返回两个任务的变更

$effortDateList = $taskTest->objectModel->dao->select('objectID,date')->from(TABLE_EFFORT)
    ->where('objectID')->in('1,2')
    ->andWhere('objectType')->eq('task')
    ->fetchAll('objectID');
r($effortDateList[1]->date . ',' . $effortDateList[2]->date) && p() && e('2022-01-01,2022-01-02'); // 批量记录工时支持为每条记录指定日期

$defaultDateEffort = new stdclass();
$defaultDateEffort->consumed = 1;
$defaultDateEffort->left     = 2;
$defaultDateEffort->work     = '未指定日期';
$taskTest->batchRecordWorkhourTest(array(2 => $defaultDateEffort));
$defaultDate = $taskTest->objectModel->dao->select('date')->from(TABLE_EFFORT)
    ->where('objectID')->eq(2)
    ->andWhere('objectType')->eq('task')
    ->orderBy('id_desc')
    ->limit(1)
    ->fetch('date');
r($defaultDate == helper::today() ? 1 : 0) && p() && e('1'); // 未指定日期时默认当天记录工时

$task1Consumed = '';
foreach($batchResult[1] as $change)
{
    if($change['field'] == 'consumed') $task1Consumed = $change['new'];
}
r($task1Consumed) && p() && e('2'); // 记录工时后任务1的消耗工时更新为2

$task1Left = '';
foreach($batchResult[1] as $change)
{
    if($change['field'] == 'left') $task1Left = $change['new'];
}
r($task1Left) && p() && e('3'); // 记录工时后任务1的剩余工时更新为3

$task1Status = '';
foreach($batchResult[1] as $change)
{
    if($change['field'] == 'status') $task1Status = $change['old'] . '-' . $change['new'];
}
r($task1Status) && p() && e('wait-doing'); // 未开始的任务记录工时后状态变为进行中

r(count($taskTest->batchRecordWorkhourTest(array()))) && p() && e('0'); // 传入空数组时返回空变更

$task3Effort = array();
$task3Effort[3] = new stdclass();
$task3Effort[3]->consumed = 1;
$task3Effort[3]->left     = 4;
$task3Effort[3]->work     = '记录任务3的工时';
$task3Effort[3]->date     = '2022-01-01';

$task3Result = $taskTest->batchRecordWorkhourTest($task3Effort);
$task3Status = '';
foreach($task3Result[3] as $change)
{
    if($change['field'] == 'status') $task3Status = $change['old'] . '-' . $change['new'];
}
r($task3Status) && p() && e('wait-doing'); // 批量记录单个任务的工时后状态变为进行中

$zeroEffort = new stdclass();
$zeroEffort->consumed = 0;
$zeroEffort->left     = 2;
$zeroEffort->work     = '未填写耗时';
$zeroEffort->date     = '2022-01-01';

$validEffort = new stdclass();
$validEffort->consumed = 2;
$validEffort->left     = 2;
$validEffort->work     = '正常记录工时';
$validEffort->date     = '2022-01-01';

$zeroResult = $taskTest->batchRecordWorkhourTest(array(4 => $zeroEffort, 5 => $validEffort));
r($zeroResult['consumed[4]']) && p() && e('请填写"耗时"'); // 有任务的耗时未填写时返回错误提示

$task5EffortCount = $taskTest->objectModel->dao->select('COUNT(1) AS count')->from(TABLE_EFFORT)->where('objectID')->eq(5)->andWhere('objectType')->eq('task')->fetch('count');
r($task5EffortCount) && p() && e('0'); // 校验失败时其他任务的工时不会被写入

$leftNotNumber = new stdclass();
$leftNotNumber->consumed = 2;
$leftNotNumber->left     = 'abc';
$leftNotNumber->work     = '剩余工时不是数字';
$leftNotNumber->date     = '2022-01-01';

$leftResult = $taskTest->batchRecordWorkhourTest(array(1 => $leftNotNumber));
r(strpos($leftResult['left[1]'], 'ID #1 "剩余"必须为数字') !== false ? 1 : 0) && p() && e('1'); // 剩余工时不是数字时返回错误提示