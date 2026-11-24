<?php
declare(strict_types=1);
/**
 * ZAI SDK 测试引导：极简断言与假传输，不依赖禅道框架与真实网络。
 *
 * 用法：php lib/zaisdk/test/<case>.php（退出码 0 表示通过）
 *
 * @package zaisdk
 */
require_once __DIR__ . '/../zaisdk.class.php';

final class zaiTest
{
    private static int $passed = 0;
    private static int $failed = 0;
    private static array $failures = array();

    public static function assertTrue($condition, string $message): void
    {
        if($condition) { self::$passed++; return; }
        self::$failed++;
        self::$failures[] = $message;
        fwrite(STDERR, "  ✗ {$message}\n");
    }

    public static function assertSame($expected, $actual, string $message): void
    {
        if($expected === $actual) { self::$passed++; return; }
        self::$failed++;
        $detail = '期望 ' . var_export($expected, true) . '，实际 ' . var_export($actual, true);
        self::$failures[] = $message . '（' . $detail . '）';
        fwrite(STDERR, "  ✗ {$message}（{$detail}）\n");
    }

    public static function assertThrows(string $code, callable $callback, string $message): void
    {
        try
        {
            $callback();
        }
        catch(zaiClientError $error)
        {
            self::assertSame($code, $error->getErrorCode(), $message);
            return;
        }
        self::$failed++;
        self::$failures[] = $message . '（未抛出异常）';
        fwrite(STDERR, "  ✗ {$message}（未抛出异常）\n");
    }

    public static function summary(string $case): int
    {
        $total = self::$passed + self::$failed;
        if(self::$failed === 0)
        {
            echo "✓ {$case}：{$total} 项断言全部通过\n";
            return 0;
        }
        echo "✗ {$case}：{$total} 项断言，失败 " . self::$failed . " 项\n";
        return 1;
    }
}

/**
 * 假传输：记录请求并按 responder 返回响应，用于离线断言。
 */
final class zaiFakeTransport
{
    /** @var array<int, array> 已记录的请求 */
    public static array $requests = array();
    /** @var callable|null function(string $method, string $url, array $request): array */
    public static $responder = null;

    public static function reset(): void
    {
        self::$requests = array();
        self::$responder = null;
    }

    /**
     * 传给 zaiSdk::client(array('handler' => zaiFakeTransport::handler()))。
     *
     * @access public
     * @return callable
     */
    public static function handler(): callable
    {
        return function(string $method, string $url, array $request): array {
            self::$requests[] = array('method' => $method, 'url' => $url, 'request' => $request);

            if(self::$responder !== null) return call_user_func(self::$responder, $method, $url, $request);
            if(!empty($request['stream']))
            {
                return array('status' => 200, 'headers' => array('content-type' => 'text/event-stream'), 'body' => "data: {\"ok\":true}\n\ndata: [DONE]\n\n");
            }
            if(!empty($request['multipart']))
            {
                return array('status' => 200, 'headers' => array('content-type' => 'application/json'), 'body' => '{"uploaded":true}');
            }
            return array('status' => 200, 'headers' => array('content-type' => 'application/json'), 'body' => '{"ok":true}');
        };
    }

    /**
     * 取最后一个请求。
     *
     * @access public
     * @return array|null
     */
    public static function last(): ?array
    {
        return self::$requests ? self::$requests[count(self::$requests) - 1] : null;
    }
}

/**
 * 构造一个使用假传输的客户端。
 *
 * @param  array $options
 * @access public
 * @return zaiClient
 */
function zaiTestClient(array $options = array()): zaiClient
{
    return zaiSdk::client(array_merge(array(
        'baseUrl'       => 'https://zai.test/v8',
        'tokenProvider' => zaiTokenProvider::fromCredentials('app-id', 'app-key', 'user-id'),
        'handler'       => zaiFakeTransport::handler(),
    ), $options));
}

/**
 * 构造 ZAI 2.0 `/v1/zai` 假传输客户端。
 *
 * @param  array $options
 * @access public
 * @return zaiClient
 */
function zaiTestV1Client(array $options = array()): zaiClient
{
    $provider = zaiTokenProvider::fromApiKey(
        'app-id',
        'api-key',
        'user-id',
        function(): array {
            return array('app_id' => 'app-id', 'signing_secret' => 'signing-secret', 'token_prefix' => 'ek-');
        }
    );

    return zaiSdk::client(array_merge(array(
        'baseUrl'       => 'https://zai.test/v1/zai',
        'profile'       => zaiApiProfile::V1_ZAI,
        'tokenProvider' => $provider,
        'handler'       => zaiFakeTransport::handler(),
    ), $options));
}
