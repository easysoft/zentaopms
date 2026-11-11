#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

/**

title=测试 codescanModel->getIssues();
timeout=0
cid=0

- 执行test模块的getIssuesTest方法  @6
- 执行test模块的getIssuesTest方法，参数是24  @5
- 执行test模块的getIssuesTest方法，参数是0, 5  @5
- 执行test模块的getIssuesTest方法，参数是24, 5  @4
- 执行test模块的getIssuesTest方法，参数是99  @1
- 执行test模块的getIssuesTest方法，参数是0, 0  @7,6,5,3,2,1

- 执行test模块的getIssuesTest方法，参数是24, 5, 'static', 'all'  @2
- 执行test模块的getIssuesTest方法，参数是24, 5, 'ai', 'wait'  @1
- 执行test模块的getIssuesTest方法，参数是24, 5, 'manual', 'wait'  @1
- 执行test模块的getIssuesTest方法，参数是24, 5, 'static', 'wait'  @1
- 执行$firstPage) . ':' . $pager->recTotal @1:2
- 执行test模块的getIssuesTest方法，参数是24, 5, 'manual', 'converted'  @1
- 执行test模块的getIssuesTest方法，参数是24, 5, 'static', 'bug'  @1
- 执行test模块的getIssuesTest方法，参数是24, 5, 'scan', 'all'  @0
- 执行$staticIssues[5], 'bugID', 0 @101
- 执行$staticIssues[6], 'bugID', 0 @0
- 执行test模块的getIssuesTest方法，参数是24, 5, array  @2

*/

global $app, $lang;
$app->loadClass('pager', true);
$app->rawModule = 'codescan';
$app->rawMethod = 'getIssues';
$app->setMethodName('getIssues');
$app->loadLang('codescan');
$lang->codescan->createBug       = '转Bug';
$lang->codescan->ignoreIssue     = '忽略扫描问题';
$lang->codescan->aiIgnoreIssue   = '忽略AI扫描问题';
$lang->codescan->activeIssue     = '激活扫描问题';
$lang->codescan->notice->confirmActivateIssue = '确认激活扫描问题？';

zenData('ops_scan_issues')->gen(0);
zenData('bug')->gen(0);
zenData('ops_scan_issues')->loadYaml('scanissue', false, 2)->gen(7);
zenData('bug')->loadYaml('bug', false, 2)->gen(3);

su('admin');
$test = new codescanModelTest();

r(count($test->getIssuesTest()))                    && p() && e('6');
r(count($test->getIssuesTest(24)))                  && p() && e('5');
r(count($test->getIssuesTest(0, 5)))                && p() && e('5');
r(count($test->getIssuesTest(24, 5)))               && p() && e('4');
r(count($test->getIssuesTest(99)))                  && p() && e('1');
r(implode(',', array_keys($test->getIssuesTest(0, 0)))) && p() && e('7,6,5,3,2,1');
r(count($test->getIssuesTest(24, 5, 'static', 'all'))) && p() && e('2');
r(count($test->getIssuesTest(24, 5, 'ai', 'wait')))    && p() && e('1');
r(count($test->getIssuesTest(24, 5, 'manual', 'wait'))) && p() && e('1');
r(count($test->getIssuesTest(24, 5, 'static', 'wait'))) && p() && e('1');

$pager = new pager(0, 1, 1, 'type');
$firstPage = $test->getIssuesTest(24, 5, 'static', 'all', $pager);
r(count($firstPage) . ':' . $pager->recTotal) && p() && e('1:2');

r(count($test->getIssuesTest(24, 5, 'manual', 'converted'))) && p() && e('1');
r(count($test->getIssuesTest(24, 5, 'static', 'bug')))       && p() && e('1');
r(count($test->getIssuesTest(24, 5, 'scan', 'all')))         && p() && e('0');

$staticIssues = $test->getIssuesTest(24, 5, 'static', 'all');
r(zget($staticIssues[5], 'bugID', 0)) && p() && e('101');
r(zget($staticIssues[6], 'bugID', 0)) && p() && e('0');

r(count($test->getIssuesTest(24, 5, array('check', 'smell'), 'all'))) && p() && e('2');
