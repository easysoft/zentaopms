#!/usr/bin/env php
<?php

/**

title=测试 myModel::getMyReviewStatistics();
timeout=0
cid=0

- 步骤1：没有评审数据时我发起的评审数为0 @0
- 步骤2：没有评审数据时待我解决的问题数为0 @0
- 步骤3：我发起的未关闭评审计入统计 @2
- 步骤4：待我解决的问题计入统计 @2
- 步骤5：普通用户仅统计自己发起的评审 @1
- 步骤6：普通用户仅统计自己评审中的待解问题 @1
- 步骤7：无评审的用户我发起的评审数为0 @0
- 步骤8：无评审的用户待我解决的问题数为0 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

global $tester;

su('admin');

zenData('ops_ppm')->gen(0);
zenData('ops_scan_issues')->gen(0);

$my = new myModelTest();

r($my->getMyReviewStatisticsFieldTest('createdReviews')) && p() && e('0'); // 步骤1：没有评审数据时我发起的评审数为0
r($my->getMyReviewStatisticsFieldTest('pendingIssues'))  && p() && e('0'); // 步骤2：没有评审数据时待我解决的问题数为0

zenData('ops_ppm')->loadYaml('ops_ppm', false, 2)->gen(5);
zenData('ops_scan_issues')->loadYaml('ops_scan_issues', false, 2)->gen(7);

r($my->getMyReviewStatisticsFieldTest('createdReviews')) && p() && e('2'); // 步骤3：我发起的未关闭评审计入统计
r($my->getMyReviewStatisticsFieldTest('pendingIssues'))  && p() && e('2'); // 步骤4：待我解决的问题计入统计

$tester->app->user->account = 'user1';
r($my->getMyReviewStatisticsFieldTest('createdReviews')) && p() && e('1'); // 步骤5：其他人发起的评审不计入统计
r($my->getMyReviewStatisticsFieldTest('pendingIssues'))  && p() && e('1'); // 步骤6：账号隔离后仅统计本人评审中的待解问题

$tester->app->user->account = 'user2';
r($my->getMyReviewStatisticsFieldTest('createdReviews')) && p() && e('0'); // 步骤7：无评审的用户我发起的评审数为0
r($my->getMyReviewStatisticsFieldTest('pendingIssues'))  && p() && e('0'); // 步骤8：无评审的用户待我解决的问题数为0
