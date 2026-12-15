#!/usr/bin/env php
<?php
declare(strict_types=1);
include dirname(__FILE__, 5) . '/test/lib/init.php';

zenData('testreport')->gen(1);
zenData('testtask')->gen(5);
zenData('testrun')->gen(10);
zenData('testresult')->gen(10);
zenData('case')->gen(10);
zenData('user')->gen(1);
zenData('product')->gen(1);

su('admin');

/**

title=测试 testreportZen::assignReportData();
timeout=0
cid=0

- 多个测试单同一用例取关联版本中的最新版
 - 属性version @2
 - 属性title @较新关联版本
- 后写入的测试单版本更高时仍取该版本
 - 属性version @3
 - 属性title @后写入的新版本
- 合并后仅保留两个用例 @2
- 第一个用例保留最新关联版本 @2
- 第一个用例保留最新关联版本标题 @较新关联版本
- 第二个用例保留最新关联版本 @3
- 第二个用例保留最新关联版本标题 @后写入的新版本
- 合并后的用例仍保留原用例编号 @1,2

*/

global $tester;
$tester->dao->update(TABLE_CASE)->set('version')->eq(5)->set('title')->eq('当前版本标题')->where('id')->eq(1)->exec();
$tester->dao->update(TABLE_TESTRUN)->set('version')->eq(2)->set('`caseVersion`')->eq(5)->where('task')->eq(1)->andWhere('`case`')->eq(1)->exec();
$tester->dao->delete()->from(TABLE_TESTRUN)->where('task')->eq(2)->andWhere('`case`')->eq(1)->exec();
$tester->dao->insert(TABLE_TESTRUN)->data(array('task' => 2, 'case' => 1, 'version' => 1, 'caseVersion' => 5, 'assignedTo' => 'admin', 'status' => 'normal'))->exec();
$tester->dao->delete()->from(TABLE_CASESPEC)->where('`case`')->eq(1)->exec();
$tester->dao->insert(TABLE_CASESPEC)->data(array('case' => 1, 'version' => 2, 'title' => '较新关联版本', 'precondition' => '', 'files' => ''))->exec();
$tester->dao->insert(TABLE_CASESPEC)->data(array('case' => 1, 'version' => 1, 'title' => '旧关联版本', 'precondition' => '', 'files' => ''))->exec();
$tester->dao->update(TABLE_CASE)->set('version')->eq(9)->set('title')->eq('当前版本标题2')->where('id')->eq(2)->exec();
$tester->dao->update(TABLE_TESTRUN)->set('version')->eq(1)->set('`caseVersion`')->eq(9)->where('task')->eq(1)->andWhere('`case`')->eq(2)->exec();
$tester->dao->delete()->from(TABLE_TESTRUN)->where('task')->eq(2)->andWhere('`case`')->eq(2)->exec();
$tester->dao->insert(TABLE_TESTRUN)->data(array('task' => 2, 'case' => 2, 'version' => 3, 'caseVersion' => 9, 'assignedTo' => 'admin', 'status' => 'normal'))->exec();
$tester->dao->delete()->from(TABLE_CASESPEC)->where('`case`')->eq(2)->exec();
$tester->dao->insert(TABLE_CASESPEC)->data(array('case' => 2, 'version' => 1, 'title' => '旧关联版本2', 'precondition' => '', 'files' => ''))->exec();
$tester->dao->insert(TABLE_CASESPEC)->data(array('case' => 2, 'version' => 3, 'title' => '后写入的新版本', 'precondition' => '', 'files' => ''))->exec();

$report = $tester->dao->select('*')->from(TABLE_TESTREPORT)->where('id')->eq(1)->fetch();
$task1  = new stdclass();
$task1->id = 1;
$task2  = new stdclass();
$task2->id = 2;

$reportData = array(
    'begin'         => $report->begin,
    'end'           => $report->end,
    'productIdList' => array(1 => 1),
    'tasks'         => array(1 => $task1, 2 => $task2),
    'stories'       => array(),
    'bugs'          => array(),
    'builds'        => array(),
    'execution'     => (object)array('id' => 1, 'name' => 'Test'),
    'owner'         => 'admin',
    'cases'         => '1,2'
);

helper::import($tester->app->getModulePath('', 'testreport') . 'control.php');
$zen = $tester->app->loadTarget('testreport', '', 'zen');
$zen->loadModel('testreport');
$view = callZenMethod('testreport', 'assignReportData', array($reportData, 'view', null), 'view');
r(count($view->caseList)) && p() && e('2'); // 合并后仅保留两个用例
r($view->caseList[1]) && p('version') && e('2'); // 多个测试单同一用例取关联版本中的最新版
r($view->caseList[1]) && p('title') && e('较新关联版本'); // 保留最新关联版本标题
r($view->caseList[2]) && p('version') && e('3'); // 后写入的测试单版本更高时仍取该版本
r($view->caseList[2]) && p('title') && e('后写入的新版本'); // 保留后写入测试单的版本标题
r(array($view->caseList[1]->caseID, $view->caseList[2]->caseID)) && p('0,1') && e('1,2'); // 合并后仍保留原用例编号
