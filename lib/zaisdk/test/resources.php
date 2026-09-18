#!/usr/bin/env php
<?php
declare(strict_types=1);
/**
 * 全部 72 个资源方法的请求组装用例（离线，注入假传输）。
 *
 * @package zaisdk
 */
require_once __DIR__ . '/bootstrap.php';

zaiFakeTransport::reset();
$client  = zaiTestClient();
$checked = 0;

foreach(zaiResources::MAP as $resource => $methods)
{
    foreach($methods as $name => $meta)
    {
        zaiFakeTransport::$requests = array();

        $args = array();
        foreach($meta['params'] as $param) $args[] = 'V-' . $param;
        if($meta['query']) $args[] = array('page' => 2);
        if($meta['kind'] === 'upload')    $args[] = array('path' => 'input/a.txt', 'filename' => 'a.txt', 'content' => 'hello');
        elseif($meta['body'])             $args[] = array('k' => 'v');
        $args[] = array();

        $result = $client->{$resource}->{$name}(...$args);
        if($meta['kind'] === 'stream')
        {
            foreach($result as $event) { /* 触发流式请求 */ }
        }

        $recorded = zaiFakeTransport::last();
        $label    = "{$resource}.{$name}";
        zaiTest::assertTrue($recorded !== null, "{$label} 发起请求");
        if($recorded === null) continue;

        $expectedPath = $meta['path'];
        foreach($meta['params'] as $param) $expectedPath = str_replace('{' . $param . '}', rawurlencode('V-' . $param), $expectedPath);

        zaiTest::assertSame($meta['http'], $recorded['method'], "{$label} 使用 {$meta['http']}");
        zaiTest::assertTrue(strpos($recorded['url'], 'https://zai.test/v8' . $expectedPath) === 0, "{$label} 路径为 {$expectedPath}（实际 {$recorded['url']}）");
        if($meta['query']) zaiTest::assertTrue(strpos($recorded['url'], 'page=2') !== false, "{$label} 带查询串");

        $request = $recorded['request'];
        zaiTest::assertTrue(isset($request['headers']['Authorization']) && strpos($request['headers']['Authorization'], 'Bearer ek-') === 0, "{$label} 使用 ek- 令牌");

        if($meta['kind'] === 'upload')
        {
            zaiTest::assertTrue(!empty($request['multipart']), "{$label} 使用 multipart");
            zaiTest::assertTrue(isset($request['formData']['file']), "{$label} 组装 file 字段");
        }
        elseif($meta['kind'] === 'download')
        {
            zaiTest::assertTrue(is_string($result), "{$label} 返回二进制字符串");
        }
        else
        {
            if($meta['body'] || in_array($meta['http'], array('POST', 'PUT', 'PATCH', 'DELETE'), true))
            {
                zaiTest::assertSame('application/json', $request['headers']['Content-Type'] ?? '', "{$label} 使用 JSON 请求体");
            }
        }

        if($meta['kind'] === 'json' && !$meta['body']) zaiTest::assertTrue(is_array($result) && !empty($result), "{$label} 返回解析后的数组");
        $checked++;
    }
}

zaiTest::assertSame(72, $checked, '覆盖 72 个方法');
zaiTest::assertSame(10, count(zaiResources::resources()), '覆盖 10 个资源');

/* 管理令牌：显式传 admin 选项时使用 ak- 前缀 */
zaiFakeTransport::$requests = array();
zaiTestClient(array(
    'handler'       => zaiFakeTransport::handler(),
    'tokenProvider' => zaiTokenProvider::fromCredentials('app-id', 'app-key', 'user-id', 1000, 60, 'admin-key'),
))->agents->create(array('name' => 'x'), array('admin' => true));
$adminRequest = zaiFakeTransport::last();
zaiTest::assertTrue(strpos($adminRequest['request']['headers']['Authorization'], 'Bearer ak-') === 0, 'admin 选项使用 ak- 令牌');

exit(zaiTest::summary('resources'));
