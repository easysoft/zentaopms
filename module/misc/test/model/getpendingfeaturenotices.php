#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

error_reporting(E_ERROR);

$zd_user = zenData('user');
$zd_user->id->range('1-1');
$zd_user->account->range('1-1');
$zd_user->last->range('(M)-(w)')->type('timestamp')->format('YYYY-MM-DD hh:mm:ss');
$zd_user->feedback->range('0');
$zd_user->scoreLevel->range('0');
$zd_user->resetExpired->range('0');
$zd_user->jira->range('0');
$zd_user->deleted->range('0');
$zd_user->gen(1);

su('admin');

$tester->loadModel('misc');

$testObj = new miscModelTest();

/**

title=测试 miscModel::getPendingFeatureNotices()
timeout=0
cid=0

- 步骤1：open 版本只返回不限制版本的功能 @1
- 步骤2：biz 版本返回可用功能并跳过无效配置 @2
- 步骤3：设置 hideUpgradeGuide 后跳过 ui20 @1
- 步骤4：已提醒 ui20 后只返回 common @1
- 步骤5：所有可用功能均已提醒后返回空 @0

*/

global $config;
$originalEdition       = $config->edition;
$originalFeatureNotice = $config->featureNotice;

$config->featureNotice = array(
    array(
        'code'     => 'ui20',
        'editions' => array('biz'),
        'images'   => array('ui20.png')
    ),
    array(
        'code'   => 'common',
        'images' => array('common.png')
    ),
    array(
        'code'     => 'max-only',
        'editions' => array('max'),
        'images'   => array('max.png')
    ),
    array(
        'images' => array('invalid.png')
    )
);

$config->edition = 'open';
$config->global->showUpgradeGuide = '';
$config->global->hideUpgradeGuide = '';
$result = $testObj->getPendingFeatureNoticesTest();
r(count($result)) && p() && e('1'); // 步骤1：open 版本只返回不限制版本的功能

$config->edition = 'biz';
$result = $testObj->getPendingFeatureNoticesTest();
r(count($result)) && p() && e('2'); // 步骤2：biz 版本返回可用功能并跳过无效配置

$config->global->hideUpgradeGuide = '1';
$result = $testObj->getPendingFeatureNoticesTest();
r(count($result)) && p() && e('1'); // 步骤3：设置 hideUpgradeGuide 后跳过 ui20

$config->global->hideUpgradeGuide = '';
$config->global->showUpgradeGuide = ',ui20,';
$result = $testObj->getPendingFeatureNoticesTest();
r(count($result)) && p() && e('1'); // 步骤4：已提醒 ui20 后只返回 common

$config->global->showUpgradeGuide = ',ui20,common,';
$result = $testObj->getPendingFeatureNoticesTest();
r(count($result)) && p() && e('0'); // 步骤5：所有可用功能均已提醒后返回空

$config->edition       = $originalEdition;
$config->featureNotice = $originalFeatureNotice;