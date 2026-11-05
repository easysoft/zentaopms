#!/usr/bin/env php
<?php

/**

title=测试 zaiModel->getToken();
timeout=0
cid=19775

- 访客优先返回登录错误 @1
- 未登录不调用签名密钥接口 @0
- 拒绝缺少主机的配置 @1
- 拒绝缺少应用 ID 的配置 @1
- 旧用户密钥不能代替 API Key 或管理密钥 @1
- 无效配置不访问上游 @0
- 旧用户 Token 保留应用和用户身份
 - 属性result @success
 - 第data条的appID属性 @test-app
 - 第data条的userID属性 @admin
- 旧用户 Token 使用用户密钥签名 @1
- 未设置 TTL 时使用 1200 秒 @1
- 默认只返回签名字段 @1
- 旧管理员签名 Token 使用 ak 前缀 @ak-
- 旧管理员使用独立的管理密钥 @1
- 自定义 TTL 决定真实过期时间 @1
- 编码后的 Token 使用完整 snake_case 协议字段 @1
- 新管理员 Token 优先使用 API Key @1
- 旧协议和新管理员签名都不请求 signing_secret @0
- 未显式传配置时读取含密钥的数据库配置
 - 属性result @success
 - 第data条的appID属性 @test-app
 - 第data条的userID属性 @admin
- 新用户 Token 使用远端签名密钥且默认不编码 @1
- 新协议同样遵守自定义 TTL @1
- 签名密钥只从新管理接口获取
 - 属性uri @/v1/zai/signing_secret
 - 属性method @GET
- 获取签名密钥的请求使用 API Key 管理员鉴权 @1
- 新用户签名 Token 使用 ek 前缀 @ek-
- 新用户编码内容与真实签名字段一致 @1
- 新用户签名只请求一次签名密钥 @1
- 签名密钥鉴权失败保留具体错误 @1
- 空签名密钥响应直接返回且不伪造 Token @1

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

/* Authentication must be checked before configuration or upstream access. */
$loggedInUser = $app->session->user;
$app->session->set('user', (object)array('account' => 'guest'));
$denied = $zai->getTokenTest((object)array());
r($denied['result'] === 'fail' && $denied['message'] === $lang->zai->illegalZentaoUser && !isset($denied['zai'])) && p() && e('1'); // 访客优先返回登录错误
r(count($server->requests())) && p() && e('0'); // 未登录不调用签名密钥接口
$app->session->set('user', $loggedInUser);

$invalid = clone $setting;
$invalid->host = '';
$result = $zai->getTokenTest($invalid);
r($result['result'] === 'fail' && $result['message'] === $lang->zai->configurationUnavailable) && p() && e('1'); // 拒绝缺少主机的配置
$invalid = clone $setting;
$invalid->appID = '';
$result = $zai->getTokenTest($invalid);
r($result['result'] === 'fail' && $result['message'] === $lang->zai->configurationUnavailable) && p() && e('1'); // 拒绝缺少应用 ID 的配置
$invalid = clone $setting;
$invalid->apiKey = '';
$invalid->token = 'legacy-user-secret';
$result = $zai->getTokenTest($invalid, true);
r($result['result'] === 'fail' && $result['message'] === $lang->zai->configurationUnavailable) && p() && e('1'); // 旧用户密钥不能代替 API Key 或管理密钥
r(count($server->requests())) && p() && e('0'); // 无效配置不访问上游

$legacy = $server->setting(true);
$startedAt = time();
$result = $zai->getTokenTest($legacy);
$data = $result['data'];
r($result) && p('result;data:appID,userID') && e('success;test-app,admin'); // 旧用户 Token 保留应用和用户身份
r($data['hash'] === md5('legacy-user-secrettest-appadmin' . $data['expiredTime'])) && p() && e('1'); // 旧用户 Token 使用用户密钥签名
r($data['expiredTime'] >= $startedAt + 1200 && $data['expiredTime'] <= time() + 1200) && p() && e('1'); // 未设置 TTL 时使用 1200 秒
r($data['token'] === '') && p() && e('1'); // 默认只返回签名字段

$legacy->zaiTokenTTL = 60;
$startedAt = time();
$result = $zai->getTokenTest($legacy, true, true);
$data = $result['data'];
$decoded = json_decode(base64_decode(substr($data['token'], 3), true), true);
r(substr($data['token'], 0, 3)) && p() && e('ak-'); // 旧管理员签名 Token 使用 ak 前缀
r($data['hash'] === md5('legacy-admin-secrettest-appadmin' . $data['expiredTime'])) && p() && e('1'); // 旧管理员使用独立的管理密钥
r($data['expiredTime'] >= $startedAt + 60 && $data['expiredTime'] <= time() + 60) && p() && e('1'); // 自定义 TTL 决定真实过期时间
r($decoded === array('hash' => $data['hash'], 'expired_time' => $data['expiredTime'], 'app_id' => 'test-app', 'user_id' => 'admin')) && p() && e('1'); // 编码后的 Token 使用完整 snake_case 协议字段

$setting->token = 'unused-user-key';
$setting->adminToken = 'unused-admin-key';
$result = $zai->getTokenTest($setting, true, true);
$data = $result['data'];
r($data['hash'] === md5('test-api-keytest-appadmin' . $data['expiredTime']) && str_starts_with($data['token'], 'ak-')) && p() && e('1'); // 新管理员 Token 优先使用 API Key
r(count($server->requests())) && p() && e('0'); // 旧协议和新管理员签名都不请求 signing_secret

/* A normal user must fetch a signing secret with the supplied application configuration. */
$setting->zaiTokenTTL = 90;
$zai->setSettingTest($setting);
$startedAt = time();
$result = $zai->getTokenTest();
$data = $result['data'];
$requests = $server->requests();
r($result) && p('result;data:appID,userID') && e('success;test-app,admin'); // 未显式传配置时读取含密钥的数据库配置
r($data['hash'] === md5('test-signing-secrettest-appadmin' . $data['expiredTime']) && $data['token'] === '') && p() && e('1'); // 新用户 Token 使用远端签名密钥且默认不编码
r($data['expiredTime'] >= $startedAt + 90 && $data['expiredTime'] <= time() + 90) && p() && e('1'); // 新协议同样遵守自定义 TTL
r($requests[0]) && p('uri,method') && e('/v1/zai/signing_secret,GET'); // 签名密钥只从新管理接口获取
$adminToken = json_decode(base64_decode(substr($requests[0]['authorization'], strlen('Bearer ak-')), true), true);
r(str_starts_with($requests[0]['authorization'], 'Bearer ak-') && $adminToken['hash'] === md5('test-api-keytest-appadmin' . $adminToken['expired_time'])) && p() && e('1'); // 获取签名密钥的请求使用 API Key 管理员鉴权

$server->reset();
$result = $zai->getTokenTest($setting, false, true);
$data = $result['data'];
$decoded = json_decode(base64_decode(substr($data['token'], 3), true), true);
r(substr($data['token'], 0, 3)) && p() && e('ek-'); // 新用户签名 Token 使用 ek 前缀
r($decoded === array('hash' => $data['hash'], 'expired_time' => $data['expiredTime'], 'app_id' => 'test-app', 'user_id' => 'admin') && $data['hash'] === md5('test-signing-secrettest-appadmin' . $data['expiredTime'])) && p() && e('1'); // 新用户编码内容与真实签名字段一致
r(count($server->requests())) && p() && e('1'); // 新用户签名只请求一次签名密钥

$server->reset();
$server->respond(array('error' => 'denied'), 401);
$result = $zai->getTokenTest($setting);
r($result['result'] === 'fail' && $result['code'] === 401 && $result['message'] === $lang->zai->authenticationFailed) && p() && e('1'); // 签名密钥鉴权失败保留具体错误
$server->respond(array());
$result = $zai->getTokenTest($setting);
r($result === array('result' => 'success', 'data' => array())) && p() && e('1'); // 空签名密钥响应直接返回且不伪造 Token
$server->stop();