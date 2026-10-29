#!/usr/bin/env php
<?php

/**

title=测试 zaiModel->callAPI();
timeout=0
cid=19761

- 无配置返回具体配置错误 @1
- 无配置不发出 HTTP 请求 @0
- 新协议自动补齐斜杠和 v1/zai 前缀并编码查询参数
 - 属性result @success
 - 第data条的uri属性 @/v1/zai/request?q=hello+world&page=2
 - 第data条的method属性 @GET
- 普通用户先取签名密钥再调用目标接口 @2
- 签名密钥请求使用同一显式配置
 - 属性uri @/v1/zai/signing_secret
 - 属性method @GET
- 保留 JSON 请求头 @application/json
- HTTP Authorization 携带真实用户签名 Token @1
- 旧配置使用 v8 前缀并发送 JSON
 - 属性result @success
 - 第data条的uri属性 @/v8/request
 - 第data条的method属性 @POST
 - 第data条的body属性 @{"name":"知识库"}
- 旧用户请求不取远端签名密钥 @1
- 显式 basePath 覆盖默认版本且保留 PUT 与请求体
 - 属性result @success
 - 第data条的uri属性 @/custom/request
 - 第data条的method属性 @PUT
 - 第data条的body属性 @{"enabled":true}
- 空 basePath 表示不添加版本前缀
 - 属性result @success
 - 第data条的uri属性 @/request
 - 第data条的method属性 @DELETE
- 显式空数组仍作为 JSON 请求体发送第data条的body属性 @[]
- 获取 Token 失败时传递上游鉴权错误 @1
- 签名失败后不调用目标业务接口 @1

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

$result = $zai->callAPITest('/request', 'GET');
r($result['result'] === 'fail' && $result['message'] === $lang->zai->configurationUnavailable) && p() && e('1'); // 无配置返回具体配置错误
r(count($server->requests())) && p() && e('0'); // 无配置不发出 HTTP 请求

/* An explicit configuration must work even when there is no saved configuration. */
$result = $zai->callAPITest('request', 'GET', array('q' => 'hello world', 'page' => 2), null, false, null, $setting);
$requests = $server->requests();
r($result) && p('result;data:uri,method') && e('success;/v1/zai/request?q=hello+world&page=2,GET'); // 新协议自动补齐斜杠和 v1/zai 前缀并编码查询参数
r(count($requests)) && p() && e('2'); // 普通用户先取签名密钥再调用目标接口
r($requests[0]) && p('uri,method') && e('/v1/zai/signing_secret,GET'); // 签名密钥请求使用同一显式配置
r($requests[1]['contentType']) && p() && e('application/json'); // 保留 JSON 请求头
$token = json_decode(base64_decode(substr($requests[1]['authorization'], strlen('Bearer ek-')), true), true);
r(str_starts_with($requests[1]['authorization'], 'Bearer ek-') && $token['app_id'] === 'test-app' && $token['user_id'] === 'admin' && $token['hash'] === md5('test-signing-secrettest-appadmin' . $token['expired_time'])) && p() && e('1'); // HTTP Authorization 携带真实用户签名 Token

$server->reset();
$zai->setSettingTest($server->setting(true));
$result = $zai->callAPITest('/request', 'POST', null, array('name' => '知识库'));
r($result) && p('result;data:uri,method,body') && e('success;/v8/request,POST,{"name":"知识库"}'); // 旧配置使用 v8 前缀并发送 JSON
$requests = $server->requests();
$token = json_decode(base64_decode(substr($requests[0]['authorization'], strlen('Bearer ek-')), true), true);
r(count($requests) === 1 && $token['hash'] === md5('legacy-user-secrettest-appadmin' . $token['expired_time'])) && p() && e('1'); // 旧用户请求不取远端签名密钥

$server->reset();
$result = $zai->callAPITest('/request', 'PUT', null, array('enabled' => true), true, '/custom', $setting);
r($result) && p('result;data:uri,method,body') && e('success;/custom/request,PUT,{"enabled":true}'); // 显式 basePath 覆盖默认版本且保留 PUT 与请求体
$result = $zai->callAPITest('/request', 'DELETE', null, null, true, '', $setting);
r($result) && p('result;data:uri,method') && e('success;/request,DELETE'); // 空 basePath 表示不添加版本前缀
$result = $zai->callAPITest('/request', 'POST', null, array(), true, null, $setting);
r($result) && p('data:body') && e('[]'); // 显式空数组仍作为 JSON 请求体发送

$server->reset();
$server->respond(array('error' => 'denied'), 401);
$result = $zai->callAPITest('/request', 'GET', null, null, false, null, $setting);
r($result['result'] === 'fail' && $result['code'] === 401 && $result['message'] === $lang->zai->authenticationFailed) && p() && e('1'); // 获取 Token 失败时传递上游鉴权错误
$requests = $server->requests();
r(count($requests) === 1 && $requests[0]['uri'] === '/v1/zai/signing_secret') && p() && e('1'); // 签名失败后不调用目标业务接口

$_SERVER = $originalServer;
$server->stop();