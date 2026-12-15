#!/usr/bin/env php
<?php
declare(strict_types=1);
/**
 * 协议选档、基础路径与 ZAI 2.0 signing secret 用例。
 *
 * @package zaisdk
 */
require_once __DIR__ . '/bootstrap.php';

zaiFakeTransport::reset();
$v1 = zaiSdk::fromSetting((object)array(
    'host'      => 'zai.example.test',
    'appID'     => 'app-id',
    'apiKey'    => 'api-key',
    'token'     => 'old-app-key',
    'adminToken'=> 'old-admin-key',
), 'user-id', false, array('handler' => zaiFakeTransport::handler()));

zaiTest::assertSame(zaiApiProfile::V1_ZAI, $v1->getProfile()->getName(), 'apiKey 选择 v1-zai');
zaiTest::assertSame('http://zai.example.test/v1/zai', $v1->getBaseUrl(), '2.0 根路径为 /v1/zai');
zaiTest::assertSame(array(), zaiFakeTransport::$requests, '构造 2.0 客户端不产生网络请求');
zaiTest::assertTrue($v1->coding->turns instanceof zaiResource, '2.0 客户端装配嵌套资源');
zaiTest::assertTrue(zaiApiProfile::fromName('2.0')->isV1(), '2.0 profile 别名映射到 /v1/zai');
zaiTest::assertTrue(zaiApiProfile::fromName('2.0.0')->isV1(), '2.0.0 profile 别名映射到 /v1/zai');

/* 2.0 普通调用：先用 ak 读 signing secret，再用 ek 调模型列表。 */
zaiFakeTransport::reset();
zaiFakeTransport::$responder = function(string $method, string $url): array {
    if(strpos($url, '/signing_secret') !== false)
    {
        return array('status' => 200, 'headers' => array(), 'body' => '{"app_id":"app-id","signing_secret":"signing-secret","token_prefix":"ek-"}');
    }
    return array('status' => 200, 'headers' => array(), 'body' => '{"models":[]}');
};
$v1Live = zaiSdk::fromSetting((object)array(
    'baseUrl' => 'https://zai.example.test/v1/zai',
    'appID'   => 'app-id',
    'apiKey'  => 'api-key',
), 'user-id', false, array('handler' => zaiFakeTransport::handler()));
$v1Live->models->list();
zaiTest::assertSame(2, count(zaiFakeTransport::$requests), '首次普通调用先取 signing secret');
zaiTest::assertTrue(strpos(zaiFakeTransport::$requests[0]['request']['headers']['Authorization'], 'Bearer ak-') === 0, '读取 signing secret 使用 ak-');
zaiTest::assertTrue(strpos(zaiFakeTransport::$requests[1]['request']['headers']['Authorization'], 'Bearer ek-') === 0, '普通模型请求使用 ek-');

$legacy = zaiSdk::fromSetting((object)array(
    'host'      => 'zai.example.test',
    'appID'     => 'app-id',
    'token'     => 'app-key',
    'adminToken'=> 'admin-key',
), 'user-id', false, array('handler' => zaiFakeTransport::handler()));
zaiTest::assertSame(zaiApiProfile::LEGACY_V8, $legacy->getProfile()->getName(), '无 apiKey 选择 legacy-v8');
zaiTest::assertSame('http://zai.example.test/v8', $legacy->getBaseUrl(), '1.3 根路径为 /v8');

$explicitLegacy = zaiSdk::fromSetting((object)array(
    'baseUrl'   => 'https://zai.example.test/v8',
    'appID'     => 'app-id',
    'token'     => 'app-key',
), 'user-id', false, array('handler' => zaiFakeTransport::handler()));
zaiTest::assertSame('https://zai.example.test/v8', $explicitLegacy->getBaseUrl(), '显式 /v8 原样保留');

$explicitV1 = zaiSdk::fromSetting((object)array(
    'baseUrl'   => 'https://zai.example.test/v1/zai',
    'appID'     => 'app-id',
    'apiKey'    => 'api-key',
), 'user-id', false, array('handler' => zaiFakeTransport::handler()));
zaiTest::assertSame('https://zai.example.test/v1/zai', $explicitV1->getBaseUrl(), '显式 /v1/zai 原样保留');

zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function(): void {
    zaiSdk::fromSetting((object)array('baseUrl' => 'https://zai.example.test/v8', 'appID' => 'a', 'apiKey' => 'k'), 'u');
}, '2.0 配置拒绝显式 /v8');
zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function(): void {
    zaiSdk::fromSetting((object)array('baseUrl' => 'https://zai.example.test/v1/zai', 'appID' => 'a', 'token' => 'k'), 'u');
}, '1.3 配置拒绝显式 /v1/zai');

/* 管理员令牌直接用 API Key；普通令牌通过 signing secret 后本地签 ek-。 */
$provider = zaiTokenProvider::fromApiKey('app-id', 'api-key', 'user-id', function(): array {
    return array('app_id' => 'app-id', 'signing_secret' => 'signing-secret', 'token_prefix' => 'ek-');
});
$admin = $provider->getAdminToken();
$user  = $provider->getToken();
zaiTest::assertSame('ak-', substr($admin['token'], 0, 3), '2.0 管理员令牌使用 apiKey 签 ak-');
zaiTest::assertSame('ek-', substr($user['token'], 0, 3), '2.0 普通令牌使用 signing secret 签 ek-');
$payload = json_decode((string)base64_decode(substr($user['token'], 3)), true);
zaiTest::assertSame(md5('signing-secret' . 'app-id' . 'user-id' . $user['expiresAt']), $payload['hash'], '2.0 ek- 签名使用 signing secret');

$secretCalls = 0;
$windowed = zaiTokenProvider::fromApiKey('app-id', 'api-key', 'user-id', function() use (&$secretCalls): array {
    $secretCalls++;
    return array('app_id' => 'app-id', 'signing_secret' => 'signing-secret', 'token_prefix' => 'ek-');
}, 1000, 1200);
$first = $windowed->getToken();
$second = $windowed->getToken();
zaiTest::assertSame(1, $secretCalls, '续期只重新本地签名，signing secret 缓存');
zaiTest::assertTrue($second['expiresAt'] >= $first['expiresAt'], '进入续期窗口后重新签发');

$windowed->invalidate(array('signingSecret' => true));
$windowed->getToken();
zaiTest::assertSame(2, $secretCalls, 'invalidate(signingSecret) 后重新读取签名密钥');
$windowed->dispose();

$badSecret = zaiTokenProvider::fromApiKey('app-id', 'api-key', 'user-id', function(): array {
    return array('app_id' => 'other-app', 'signing_secret' => 'secret', 'token_prefix' => 'ek-');
});
zaiTest::assertThrows(zaiClientError::AUTHENTICATION, function() use ($badSecret): void { $badSecret->getToken(); }, 'signing secret 校验 app_id');

$badPrefix = zaiTokenProvider::fromApiKey('app-id', 'api-key', 'user-id', function(): array {
    return array('app_id' => 'app-id', 'signing_secret' => 'secret', 'token_prefix' => 'ak-');
});
zaiTest::assertThrows(zaiClientError::AUTHENTICATION, function() use ($badPrefix): void { $badPrefix->getToken(); }, 'signing secret 校验 token_prefix');

exit(zaiTest::summary('profile'));
