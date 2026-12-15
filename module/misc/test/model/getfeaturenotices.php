#!/usr/bin/env php
<?php

/**

title=测试 miscModel::getFeatureNotices();
timeout=0
cid=17216

- 步骤1：open 版本只返回不限制版本的功能 @1
- 步骤2：设置 hideUpgradeGuide 后不再提醒 ui20 @1
- 步骤3：清空提醒记录后返回全部待提醒页 @3
- 步骤4：已提醒过 ui20 时只返回 common @1
- 步骤5：所有功能均已提醒后返回空 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';

zenData('company')->gen(1);
zenData('user')->gen(2);
zenData('config')->gen(0);

su('admin');

global $tester, $config;
$tester->loadModel('misc');

$originalEdition       = $config->edition;
$originalFeatureNotice = $config->featureNotice;

$config->featureNotice = array(
    array(
        'code'     => 'ui20',
        'editions' => array('biz'),
        'images'   => array('ui20-1.png', 'ui20-2.png')
    ),
    array(
        'code'   => 'common',
        'images' => array('common.png')
    )
);

$config->edition = 'open';
$config->global->showUpgradeGuide = '';
$config->global->hideUpgradeGuide = '';
r(count($tester->misc->getFeatureNotices())) && p() && e('1'); // 步骤1：open 版本只返回不限制版本的功能

$config->edition = 'biz';
$config->global->showUpgradeGuide = '';
$config->global->hideUpgradeGuide = '1';
r(count($tester->misc->getFeatureNotices())) && p() && e('1'); // 步骤2：设置 hideUpgradeGuide 后不再提醒 ui20

$config->global->showUpgradeGuide = '';
$config->global->hideUpgradeGuide = '';
r(count($tester->misc->getFeatureNotices())) && p() && e('3'); // 步骤3：清空提醒记录后返回全部待提醒页

$config->global->showUpgradeGuide = ',ui20,';
r(count($tester->misc->getFeatureNotices())) && p() && e('1'); // 步骤4：已提醒过 ui20 时只返回 common

$config->global->showUpgradeGuide = ',ui20,common,';
r(count($tester->misc->getFeatureNotices())) && p() && e('0'); // 步骤5：所有功能均已提醒后返回空

$config->edition       = $originalEdition;
$config->featureNotice = $originalFeatureNotice;