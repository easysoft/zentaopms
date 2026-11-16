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

title=测试 miscModel::buildFeatureNoticePages()
timeout=0
cid=0

- 步骤1：空配置返回空数组 @[]
- 步骤2：旧图片路径写法生成普通图片页 @plain,a.png,,
- 步骤3：每张图片独立携带标题和描述 @标题1,描述1,1.png|标题2,描述2,2.png
- 步骤4：标题和描述可分别省略 @标题1,描述1,1.png|,描述2,2.png|标题3,,3.png

*/

$result = $testObj->buildFeatureNoticePagesTest(array());
r(json_encode($result)) && p() && e('[]'); // 步骤1：空配置返回空数组

$result = $testObj->buildFeatureNoticePagesTest(array(
    array('code' => 'plain', 'images' => array('a.png'))
));
r($result[0]['code'] . ',' . $result[0]['src'] . ',' . $result[0]['title'] . ',' . $result[0]['desc']) && p() && e('plain,a.png,,'); // 步骤2：旧图片路径写法生成普通图片页

$result = $testObj->buildFeatureNoticePagesTest(array(
    array(
        'code'   => 'aipro',
        'images' => array(
            array('src' => '1.png', 'title' => '标题1', 'desc' => '描述1'),
            array('src' => '2.png', 'title' => '标题2', 'desc' => '描述2')
        )
    )
));
r(implode('|', array_map(fn($page) => $page['title'] . ',' . $page['desc'] . ',' . $page['src'], $result))) && p() && e('标题1,描述1,1.png|标题2,描述2,2.png'); // 步骤3：每张图片独立携带标题和描述

$result = $testObj->buildFeatureNoticePagesTest(array(
    array(
        'code'   => 'optional',
        'images' => array(
            array('src' => '1.png', 'title' => '标题1', 'desc' => '描述1'),
            array('src' => '2.png', 'desc' => '描述2'),
            array('src' => '3.png', 'title' => '标题3')
        )
    )
));
r(implode('|', array_map(fn($page) => $page['title'] . ',' . $page['desc'] . ',' . $page['src'], $result))) && p() && e('标题1,描述1,1.png|,描述2,2.png|标题3,,3.png'); // 步骤4：标题和描述可分别省略
