#!/usr/bin/env php
<?php

/**

title=测试 zaiModel->getSetting();
timeout=0
cid=19773

- 未配置时明确返回 null @1
- 仅配置 API Key 即可读取服务信息
 - 属性host @zai.test
 - 属性port @8080
 - 属性appID @test-app
- 默认返回值移除全部密钥字段 @0
- 显式请求密钥时返回 API Key属性apiKey @test-api-key
- 新旧密钥并存时仍全部脱敏 @0
- 脱敏读取不影响后续内部读取
 - 属性apiKey @test-api-key
 - 属性token @legacy-user-secret
 - 属性adminToken @legacy-admin-secret
 - 属性zaiTokenTTL @60
- 脱敏不修改数据库中的原始配置 @1
- 保留向量知识库与当前用户 Agent 信息
 - 属性globalMemory @zentao:global
 - 属性userAgent @agent-test
- 保留技能权限信息 @1
- 缺少主机时配置无效 @1
- 缺少应用 ID 时配置无效 @1
- 仅有旧用户密钥不能构成有效配置 @1
- 兼容旧双密钥配置
 - 属性token @legacy-user-secret
 - 属性adminToken @legacy-admin-secret
- 旧配置同样隐藏用户和管理密钥 @0
- 兼容文件中的旧 URL 和 appToken 格式
 - 属性host @legacy.test
 - 属性port @8081
 - 属性appID @old-app
 - 属性token @old-user-key
 - 属性adminToken @old-admin-key

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('config')->gen(0);
zenData('user')->gen(1);
zenData('ai_useragent')->gen(0);
su('admin');

$zai = new zaiModelTest();
$originalConfig = clone $config->zai;
unset($config->zai->host, $config->zai->apiBaseUrl, $config->zai->appID, $config->zai->apiKey, $config->zai->adminToken);

r($zai->getSettingTest() === null) && p() && e('1'); // 未配置时明确返回 null

$setting = (object)array('host' => 'zai.test', 'port' => 8080, 'appID' => 'test-app', 'apiKey' => 'test-api-key');
$zai->setSettingTest($setting);
$publicSetting = $zai->getSettingTest();
r($publicSetting) && p('host,port,appID') && e('zai.test,8080,test-app'); // 仅配置 API Key 即可读取服务信息
r(property_exists($publicSetting, 'apiKey') || property_exists($publicSetting, 'token') || property_exists($publicSetting, 'adminToken')) && p() && e('0'); // 默认返回值移除全部密钥字段
r($zai->getSettingTest(true)) && p('apiKey') && e('test-api-key'); // 显式请求密钥时返回 API Key

/* Mixed settings must not expose either generation of credentials. */
$setting->token = 'legacy-user-secret';
$setting->adminToken = 'legacy-admin-secret';
$setting->zaiTokenTTL = 60;
$zai->setSettingTest($setting);
$publicSetting = $zai->getSettingTest();
r(property_exists($publicSetting, 'apiKey') || property_exists($publicSetting, 'token') || property_exists($publicSetting, 'adminToken')) && p() && e('0'); // 新旧密钥并存时仍全部脱敏
r($zai->getSettingTest(true)) && p('apiKey,token,adminToken,zaiTokenTTL') && e('test-api-key,legacy-user-secret,legacy-admin-secret,60'); // 脱敏读取不影响后续内部读取
$stored = json_decode($tester->loadModel('setting')->getItem('owner=system&module=zai&section=global&key=setting'));
r($stored == $setting) && p() && e('1'); // 脱敏不修改数据库中的原始配置

$tester->dao->insert(TABLE_AI_USERAGENT)->data(array('account' => 'admin', 'agent' => 'agent-test', 'type' => ''))->exec();
$zai->setVectorizedInfoTest((object)array('key' => 'memory-test'));
$enriched = $zai->getSettingTest();
r($enriched) && p('globalMemory,userAgent') && e('zentao:global,agent-test'); // 保留向量知识库与当前用户 Agent 信息
r(is_bool($enriched->canAddSkill) && $enriched->canAddSkill === common::hasPriv('ai', 'addSkill')) && p() && e('1'); // 保留技能权限信息

$invalid = clone $setting;
$invalid->host = '';
$zai->setSettingTest($invalid);
r($zai->getSettingTest(true) === null) && p() && e('1'); // 缺少主机时配置无效
$invalid = clone $setting;
$invalid->appID = '';
$zai->setSettingTest($invalid);
r($zai->getSettingTest(true) === null) && p() && e('1'); // 缺少应用 ID 时配置无效
$invalid = clone $setting;
$invalid->apiKey = '';
$invalid->adminToken = '';
$zai->setSettingTest($invalid);
r($zai->getSettingTest(true) === null) && p() && e('1'); // 仅有旧用户密钥不能构成有效配置

$legacy = clone $setting;
unset($legacy->apiKey);
$zai->setSettingTest($legacy);
r($zai->getSettingTest(true)) && p('token,adminToken') && e('legacy-user-secret,legacy-admin-secret'); // 兼容旧双密钥配置
$publicSetting = $zai->getSettingTest();
r(property_exists($publicSetting, 'token') || property_exists($publicSetting, 'adminToken')) && p() && e('0'); // 旧配置同样隐藏用户和管理密钥

/* File configuration remains a supported fallback when no database value exists. */
$zai->setSettingTest(null);
$config->zai = (object)array('apiBaseUrl' => 'http://legacy.test:8081/v1', 'appID' => 'old-app', 'appToken' => 'old-user-key', 'adminToken' => 'old-admin-key');
r($zai->getSettingTest(true)) && p('host,port,appID,token,adminToken') && e('legacy.test,8081,old-app,old-user-key,old-admin-key'); // 兼容文件中的旧 URL 和 appToken 格式
$config->zai = $originalConfig;