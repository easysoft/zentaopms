#!/usr/bin/env php
<?php

/**

title=测试 zaiModel->callAdminAPI();
timeout=0
cid=19760

- 未配置时管理员请求返回配置错误 @1
- 旧用户密钥不能用于管理员请求 @1
- 无效管理配置不产生 HTTP 请求 @0
- 管理包装方法完整转发路径、参数、请求体和显式配置
 - 属性result @success
 - 第data条的uri属性 @/management/request?page=2
 - 第data条的method属性 @POST
 - 第data条的body属性 @{"name":"test"}
- 管理 API 直接使用 API Key 签名且不请求 signing_secret @1
- 未传显式配置时读取数据库中的 API Key
 - 属性result @success
 - 第data条的uri属性 @/v8/request
 - 第data条的method属性 @GET
- 管理包装方法保留显式空前缀和 DELETE 方法
 - 第data条的uri属性 @/request
 - 第data条的method属性 @DELETE
- 旧管理请求兼容 v1/zai 路径
 - 属性result @success
 - 第data条的uri属性 @/v1/zai/request
 - 第data条的method属性 @GET
- 旧管理请求使用 adminToken 而非用户密钥 @1
- 路径重构后仍保留具体 HTTP 错误 @1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
include dirname(__FILE__, 2) . '/lib/apiserver.class.php';

zenData('config')->gen(0);
zenData('user')->gen(1);
zenData('ai_useragent')->gen(0);
su('admin');

$zai = new zaiModelTest();
$server = new zaiTestAPIServer();
$setting = $server->setting();
$originalServer = $_SERVER;
unset($_SERVER['HTTPS'], $_SERVER['HTTP_X_FORWARDED_PROTO'], $_SERVER['SERVER_PORT']);

$result = $zai->callAdminAPITest('/request');
r($result['result'] === 'fail' && $result['message'] === $lang->zai->configurationUnavailable) && p() && e('1'); // 未配置时管理员请求返回配置错误

$invalid = $server->setting(true);
unset($invalid->adminToken);
$result = $zai->callAdminAPITest('/request', 'GET', null, null, null, $invalid);
r($result['result'] === 'fail' && $result['message'] === $lang->zai->configurationUnavailable) && p() && e('1'); // 旧用户密钥不能用于管理员请求
r(count($server->requests())) && p() && e('0'); // 无效管理配置不产生 HTTP 请求

$result = $zai->callAdminAPITest('request', 'POST', array('page' => 2), array('name' => 'test'), '/management', $setting);
r($result) && p('result;data:uri,method,body') && e('success;/management/request?page=2,POST,{"name":"test"}'); // 管理包装方法完整转发路径、参数、请求体和显式配置
$requests = $server->requests();
$token = json_decode(base64_decode(substr($requests[0]['authorization'], strlen('Bearer ak-')), true), true);
r(count($requests) === 1 && str_starts_with($requests[0]['authorization'], 'Bearer ak-') && $token['app_id'] === 'test-app' && $token['user_id'] === 'admin' && $token['hash'] === md5('test-api-keytest-appadmin' . $token['expired_time'])) && p() && e('1'); // 管理 API 直接使用 API Key 签名且不请求 signing_secret

$zai->setSettingTest($setting);
$result = $zai->callAdminAPITest('/request', 'GET');
r($result) && p('result;data:uri,method') && e('success;/v8/request,GET'); // 未传显式配置时读取数据库中的 API Key
$result = $zai->callAdminAPITest('/request', 'DELETE', null, null, '', $setting);
r($result) && p('data:uri,method') && e('/request,DELETE'); // 管理包装方法保留显式空前缀和 DELETE 方法

$server->reset();
$legacy = $server->setting(true);
$result = $zai->callAdminAPITest('/request', 'GET', null, null, null, $legacy);
r($result) && p('result;data:uri,method') && e('success;/v1/zai/request,GET'); // 旧管理请求兼容 v1/zai 路径
$requests = $server->requests();
$token = json_decode(base64_decode(substr($requests[0]['authorization'], strlen('Bearer ak-')), true), true);
r(str_starts_with($requests[0]['authorization'], 'Bearer ak-') && $token['hash'] === md5('legacy-admin-secrettest-appadmin' . $token['expired_time'])) && p() && e('1'); // 旧管理请求使用 adminToken 而非用户密钥

$server->respond(array('error' => 'missing'), 404);
$result = $zai->callAdminAPITest('/missing', 'GET', null, null, null, $setting);
r($result['result'] === 'fail' && $result['code'] === 404 && $result['message'] === $lang->notFound) && p() && e('1'); // 路径重构后仍保留具体 HTTP 错误

$_SERVER = $originalServer;
$server->stop();