#!/usr/bin/env php
<?php
declare(strict_types=1);
/**
 * 令牌签发与自动续期用例。
 *
 * @package zaisdk
 */
require_once __DIR__ . '/bootstrap.php';

/* 普通令牌：md5(密钥 + appID + userID + expiredTime) → base64(JSON)，前缀 ek- */
$expiredTime = 1700000000;
$token       = zaiSdk::createToken('app-id', 'app-key', 'user-id', $expiredTime);
zaiTest::assertSame('ek-', substr($token, 0, 3), '普通令牌以 ek- 开头');

$payload = json_decode((string)base64_decode(substr($token, 3)), true);
zaiTest::assertSame('app-id', $payload['app_id'], '令牌 app_id 正确');
zaiTest::assertSame('user-id', $payload['user_id'], '令牌 user_id 正确');
zaiTest::assertSame($expiredTime, $payload['expired_time'], '令牌 expired_time 正确');
zaiTest::assertSame(md5('app-key' . 'app-id' . 'user-id' . $expiredTime), $payload['hash'], '普通令牌签名与 zai认证.md 一致');
zaiTest::assertTrue(!isset($payload['user_name']), '未传 userName 时不含 user_name 字段');

/* 管理令牌：使用管理密钥签名，前缀 ak- */
$adminToken = zaiSdk::createAdminToken('app-id', 'admin-key', 'user-id', $expiredTime);
zaiTest::assertSame('ak-', substr($adminToken, 0, 3), '管理令牌以 ak- 开头');
$adminPayload = json_decode((string)base64_decode(substr($adminToken, 3)), true);
zaiTest::assertSame(md5('admin-key' . 'app-id' . 'user-id' . $expiredTime), $adminPayload['hash'], '管理令牌签名正确');

/* 带 userName */
$named = json_decode((string)base64_decode(substr(zaiSdk::createToken('a', 'k', 'u', $expiredTime, '张三'), 3)), true);
zaiTest::assertSame('张三', $named['user_name'], '传入 userName 时写入 user_name');

/* 参数校验 */
zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function(): void { zaiSdk::createToken('', 'k', 'u', 1); }, 'appID 为空时报 invalid-input');
zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function(): void { zaiSdk::createToken('a', '', 'u', 1); }, '密钥为空时报 invalid-input');
zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function(): void { zaiSdk::createToken('a', 'k', 'u', 0); }, 'expiredTime 为 0 时报 invalid-input');

/* 本地签发提供者：默认 1000 / 60，窗口内复用缓存 */
$provider = zaiTokenProvider::fromCredentials('app-id', 'app-key', 'user-id');
$first    = $provider->getToken();
$second   = $provider->getToken();
zaiTest::assertTrue($first['expiresAt'] >= time() + 900 && $first['expiresAt'] <= time() + 1001, '默认有效期为 1000 秒');
zaiTest::assertSame($first, $second, '剩余有效期充足时复用缓存令牌');
zaiTest::assertTrue($provider->isFresh($first), '剩余有效期大于窗口时判定为新鲜');

/* 进入续期窗口后重新签发 */
$windowed = zaiTokenProvider::fromCredentials('app-id', 'app-key', 'user-id', 1000, 1200);
$old      = $windowed->getToken();
sleep(1);
$new = $windowed->getToken();
zaiTest::assertTrue($new['expiresAt'] > $old['expiresAt'], '进入续期窗口后重新签发令牌');

/* 回调提供者：有效期内只调用一次 */
$calls    = 0;
$callback = zaiTokenProvider::fromCallback(function() use (&$calls): array {
    $calls++;
    return array('token' => 'ek-external', 'expiresAt' => time() + 600);
});
zaiTest::assertSame('ek-external', $callback->getToken()['token'], '回调令牌可用');
zaiTest::assertSame(1, $calls, '有效期内不重复调用回调');

/* 回调异常与非法返回 */
$empty = zaiTokenProvider::fromCallback(function(): array { return array('token' => '', 'expiresAt' => time() + 600); });
zaiTest::assertThrows(zaiClientError::AUTHENTICATION, function() use ($empty): void { $empty->getToken(); }, '回调 token 为空时报 authentication');

$expired = zaiTokenProvider::fromCallback(function(): array { return array('token' => 'ek-x', 'expiresAt' => time() - 1); });
zaiTest::assertThrows(zaiClientError::AUTHENTICATION, function() use ($expired): void { $expired->getToken(); }, '回调 expiresAt 已过期时报 authentication');

$throwing = zaiTokenProvider::fromCallback(function(): array { throw new RuntimeException('boom'); });
zaiTest::assertThrows(zaiClientError::AUTHENTICATION, function() use ($throwing): void { $throwing->getToken(); }, '回调抛异常时报 authentication');

/* 管理令牌 */
$adminProvider = zaiTokenProvider::fromCredentials('app-id', 'app-key', 'user-id', 1000, 60, 'admin-key');
zaiTest::assertSame('ak-', substr($adminProvider->getAdminToken()['token'], 0, 3), '配置管理密钥后生成 ak- 令牌');

$noAdmin = zaiTokenProvider::fromCredentials('app-id', 'app-key', 'user-id');
zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function() use ($noAdmin): void { $noAdmin->getAdminToken(); }, '未配置管理密钥时报 invalid-input');

$adminCallback = zaiTokenProvider::fromCallback(function(): array { return array('token' => 'ek-a', 'expiresAt' => time() + 600); });
zaiTest::assertThrows(zaiClientError::AUTHENTICATION, function() use ($adminCallback): void { $adminCallback->getAdminToken(); }, '回调未返回 adminToken 时报 authentication');

/* 参数校验 */
zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function(): void { zaiTokenProvider::fromCredentials('a', 'k', 'u', 0); }, 'expiresInSeconds 非正数时报 invalid-input');
zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function(): void { zaiTokenProvider::fromCallback(function(): array { return array(); }, -1); }, 'refreshBeforeSeconds 为负时报 invalid-input');

exit(zaiTest::summary('token'));
