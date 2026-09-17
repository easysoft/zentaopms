#!/usr/bin/env php
<?php
declare(strict_types=1);
/**
 * 错误映射与边界用例。
 *
 * @package zaisdk
 */
require_once __DIR__ . '/bootstrap.php';

/**
 * 用固定响应构造客户端。
 *
 * @param  array $response
 * @access public
 * @return zaiClient
 */
function zaiClientWithResponse(array $response): zaiClient
{
    zaiFakeTransport::reset();
    zaiFakeTransport::$responder = function() use ($response): array { return $response; };
    return zaiTestClient();
}

/* 401 / 403 → authentication */
zaiTest::assertThrows(zaiClientError::AUTHENTICATION, function(): void { zaiClientWithResponse(array('status' => 401, 'headers' => array(), 'body' => '{"error":"unauthorized"}'))->agents->list(); }, '401 映射为 authentication');
zaiTest::assertThrows(zaiClientError::AUTHENTICATION, function(): void { zaiClientWithResponse(array('status' => 403, 'headers' => array(), 'body' => ''))->agents->list(); }, '403 映射为 authentication');

/* 其他非 2xx → http */
zaiTest::assertThrows(zaiClientError::HTTP, function(): void { zaiClientWithResponse(array('status' => 404, 'headers' => array(), 'body' => '{"error":"not found"}'))->agents->get('missing'); }, '404 映射为 http');
zaiTest::assertThrows(zaiClientError::HTTP, function(): void { zaiClientWithResponse(array('status' => 500, 'headers' => array(), 'body' => ''))->agents->list(); }, '500 映射为 http');

/* 错误上下文：status / body / method / path */
try
{
    zaiClientWithResponse(array('status' => 404, 'headers' => array(), 'body' => '{"error":"not found"}'))->agents->get('missing');
    zaiTest::assertTrue(false, '404 应抛异常');
}
catch(zaiClientError $error)
{
    zaiTest::assertSame(404, $error->status, '错误带 status');
    zaiTest::assertSame('{"error":"not found"}', $error->body, '错误带 body');
    zaiTest::assertSame('GET', $error->method, '错误带 method');
    zaiTest::assertTrue(strpos((string)$error->path, '/agents/missing') !== false, '错误带 path');
}

/* 非法 JSON → invalid-response */
zaiTest::assertThrows(zaiClientError::INVALID_RESPONSE, function(): void { zaiClientWithResponse(array('status' => 200, 'headers' => array(), 'body' => '<html>oops</html>'))->agents->list(); }, '非法 JSON 映射为 invalid-response');

/* 空响应体 → 空数组 */
$empty = zaiClientWithResponse(array('status' => 204, 'headers' => array(), 'body' => ''))->agents->delete('a', array(), array());
zaiTest::assertSame(array(), $empty, '空响应体返回空数组');

/* 网络失败与取消 */
$failing = zaiTestClient();
zaiFakeTransport::reset();
$failing = zaiSdk::client(array(
    'baseUrl'       => 'https://zai.test/v8',
    'tokenProvider' => zaiTokenProvider::fromCredentials('a', 'k', 'u'),
    'handler'       => function(): array { throw new zaiClientError(zaiClientError::NETWORK, 'connection refused'); },
));
zaiTest::assertThrows(zaiClientError::NETWORK, function() use ($failing): void { $failing->agents->list(); }, 'handler 抛 network 时透传');

zaiFakeTransport::reset();
$cancelled = zaiTestClient();
zaiTest::assertThrows(zaiClientError::ABORTED, function() use ($cancelled): void { $cancelled->agents->list(array('cancel' => function(): bool { return true; })); }, 'cancel 返回 true 时映射为 aborted');

/* 请求构造错误 → invalid-input */
$client = zaiTestClient();
zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function() use ($client): void { $client->buildUrl('/agents/{agent_id}', array('agent_id' => '')); }, '路径参数为空时报 invalid-input');
zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function() use ($client): void { $client->buildUrl('/agents/{agent_id}', array()); }, '路径参数缺失时报 invalid-input');
zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function(): void { zaiTokenProvider::fromCredentials('', 'k', 'u'); }, '凭据缺失时报 invalid-input');
zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function(): void { zaiSdk::client(array('baseUrl' => '', 'tokenProvider' => zaiTokenProvider::fromCredentials('a', 'k', 'u'))); }, 'baseUrl 为空时报 invalid-input');
zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function(): void { zaiSdk::client(array('baseUrl' => 'https://zai.test/v8')); }, '缺少 tokenProvider 时报 invalid-input');
zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function(): void { zaiSdk::fromSetting((object)array('host' => 'zai.test'), 'u'); }, 'ZAI 配置不完整时报 invalid-input');

/* 状态码边界 */
$notFound = zaiClientWithResponse(array('status' => 404, 'headers' => array(), 'body' => ''));
zaiTest::assertThrows(zaiClientError::HTTP, function() use ($notFound): void { $notFound->sessions->get('missing'); }, '会话不存在时映射为 http');

exit(zaiTest::summary('errors'));
