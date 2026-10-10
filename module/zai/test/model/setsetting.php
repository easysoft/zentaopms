#!/usr/bin/env php
<?php

/**

title=测试 zaiModel::setSetting();
timeout=0
cid=19777

- 设置 null 后数据库保存空配置 @1
- 空配置读取结果明确为 null @1
- 完整旧配置原样持久化 @1
- 保存后可以读回完整旧配置
 - 属性host @newhost.com
 - 属性port @9999
 - 属性appID @newappid456
 - 属性token @newtoken456
 - 属性adminToken @newadmintoken456
 - 属性zaiTokenTTL @3600
- 部分配置原样保存但不能用于鉴权 @1
- 数据库完整保存 API Key 配置并清空旧密钥 @1
- 新配置可以供内部鉴权读取
 - 属性host @api.zai.test
 - 属性port @8080
 - 属性appID @new-app
 - 属性apiKey @new-api-key
- 保存后公开配置不包含密钥字段 @0
- 清空配置同时清除持久化值和可用配置 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('config')->gen(0);
zenData('user')->gen(1);
zenData('ai_useragent')->gen(0);
su('admin');

global $tester;
$zai = new zaiModelTest();

/* 先清空所有设置 */
$tester->loadModel('setting')->setItem('system.zai.global.setting', '');

/* 测试设置null配置 */
$zai->setSettingTest(null);
$stored = $tester->loadModel('setting')->getItem('owner=system&module=zai&section=global&key=setting');
r($stored === '') && p() && e('1'); // 设置 null 后数据库保存空配置

/* 验证设置为空后的读取结果 */
$emptySetting = $zai->getSettingTest();
r($emptySetting === null) && p() && e('1'); // 空配置读取结果明确为 null

/* 测试设置完整配置 */
$completeSetting = new stdClass();
$completeSetting->host = 'newhost.com';
$completeSetting->port = 9999;
$completeSetting->appID = 'newappid456';
$completeSetting->token = 'newtoken456';
$completeSetting->adminToken = 'newadmintoken456';
$completeSetting->zaiTokenTTL = 3600;
$zai->setSettingTest($completeSetting);
$stored = json_decode($tester->loadModel('setting')->getItem('owner=system&module=zai&section=global&key=setting'));
r($stored == $completeSetting) && p() && e('1'); // 完整旧配置原样持久化

/* 验证完整配置设置成功 */
$savedSetting = $zai->getSettingTest(true);
r($savedSetting) && p('host,port,appID,token,adminToken,zaiTokenTTL') && e('newhost.com,9999,newappid456,newtoken456,newadmintoken456,3600'); // 保存后可以读回完整旧配置

/* 测试设置部分配置信息 */
$partialSetting = new stdClass();
$partialSetting->host = 'partialhost.com';
$partialSetting->port = 7777;
$partialSetting->appID = 'partialappid789';
// 不设置token和adminToken
$zai->setSettingTest($partialSetting);
$stored = json_decode($tester->loadModel('setting')->getItem('owner=system&module=zai&section=global&key=setting'));
r($stored == $partialSetting && $zai->getSettingTest(true) === null) && p() && e('1'); // 部分配置原样保存但不能用于鉴权

/* The settings form now replaces both legacy secrets with one API key. */
$apiSetting = (object)array('host' => 'api.zai.test', 'port' => '8080', 'appID' => 'new-app', 'apiKey' => 'new-api-key', 'token' => '', 'adminToken' => '');
$zai->setSettingTest($apiSetting);
$stored = json_decode($tester->loadModel('setting')->getItem('owner=system&module=zai&section=global&key=setting'));
r($stored == $apiSetting) && p() && e('1'); // 数据库完整保存 API Key 配置并清空旧密钥
r($zai->getSettingTest(true)) && p('host,port,appID,apiKey') && e('api.zai.test,8080,new-app,new-api-key'); // 新配置可以供内部鉴权读取
$publicSetting = $zai->getSettingTest();
r(property_exists($publicSetting, 'apiKey') || property_exists($publicSetting, 'token') || property_exists($publicSetting, 'adminToken')) && p() && e('0'); // 保存后公开配置不包含密钥字段
$zai->setSettingTest(null);
$stored = $tester->loadModel('setting')->getItem('owner=system&module=zai&section=global&key=setting');
r($stored === '' && $zai->getSettingTest(true) === null) && p() && e('1'); // 清空配置同时清除持久化值和可用配置