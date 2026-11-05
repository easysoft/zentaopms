#!/usr/bin/env php
<?php
declare(strict_types=1);
/**
 * 1.3 与 1.4 全部资源方法的请求组装用例（离线，注入假传输）。
 *
 * @package zaisdk
 */
require_once __DIR__ . '/bootstrap.php';

/**
 * 按点分资源路径取资源对象。
 *
 * @param  zaiClient $client
 * @param  string    $path
 * @access public
 * @return zaiResource
 */
function zaiResourceAt(zaiClient $client, string $path): zaiResource
{
    $resource = $client;
    foreach(explode('.', $path) as $part) $resource = $resource->{$part};
    return $resource;
}

/**
 * 驱动一套资源映射。
 *
 * @param  string $profile
 * @param  string $mapClass
 * @param  string $basePath
 * @param  int    $expected
 * @access public
 * @return void
 */
function checkResources(string $profile, string $mapClass, string $basePath, int $expected): void
{
    zaiFakeTransport::reset();
    $client  = $profile === '1.3' ? zaiTestClient() : zaiTestV1Client();
    $checked = 0;

    foreach($mapClass::MAP as $group => $methods)
    {
        $resource = zaiResourceAt($client, $group);
        foreach($methods as $name => $meta)
        {
            zaiFakeTransport::$requests = array();

            $args = array();
            foreach($meta['params'] as $param) $args[] = 'V-' . $param;
            if($meta['query']) $args[] = array('page' => 2);
            if($meta['kind'] === 'upload')
            {
                $args[] = array('path' => 'input/a.txt', 'filename' => 'a.txt', 'content' => 'hello');
            }
            elseif($meta['kind'] === 'binary-upload')
            {
                $args[] = array('content' => 'binary');
            }
            elseif($meta['body'])
            {
                $args[] = array('k' => 'v');
            }
            $args[] = array();

            $result = $resource->{$name}(...$args);
            if($meta['kind'] === 'stream')
            {
                foreach($result as $event) { /* 触发流式请求 */ }
            }

            $recorded = zaiFakeTransport::last();
            $label    = "{$profile} {$group}.{$name}";
            zaiTest::assertTrue($recorded !== null, "{$label} 发起请求");
            if($recorded === null) continue;

            $expectedPath = $meta['path'];
            foreach($meta['params'] as $param) $expectedPath = str_replace('{' . $param . '}', rawurlencode('V-' . $param), $expectedPath);

            zaiTest::assertSame($meta['http'], $recorded['method'], "{$label} 使用 {$meta['http']}");
            zaiTest::assertTrue(strpos($recorded['url'], 'https://zai.test' . $basePath . $expectedPath) === 0, "{$label} 路径为 {$basePath}{$expectedPath}（实际 {$recorded['url']}）");
            if($meta['query']) zaiTest::assertTrue(strpos($recorded['url'], 'page=2') !== false, "{$label} 带查询串");

            $request = $recorded['request'];
            $prefix  = $meta['auth'] === 'admin' ? 'Bearer ak-' : 'Bearer ek-';
            zaiTest::assertTrue(strpos($request['headers']['Authorization'] ?? '', $prefix) === 0, "{$label} 使用 " . trim(str_replace('Bearer ', '', $prefix)));

            if($meta['kind'] === 'upload')
            {
                zaiTest::assertTrue(!empty($request['multipart']), "{$label} 使用 multipart");
                zaiTest::assertTrue(isset($request['formData']['file']), "{$label} 组装 file 字段");
            }
            elseif($meta['kind'] === 'binary-upload')
            {
                zaiTest::assertSame('application/octet-stream', $request['headers']['Content-Type'] ?? '', "{$label} 使用二进制上传");
                zaiTest::assertSame('binary', $request['body'] ?? '', "{$label} 保留原始请求体");
            }
            elseif($meta['kind'] === 'download')
            {
                zaiTest::assertTrue(is_string($result), "{$label} 返回二进制字符串");
            }
            elseif($meta['body'] || in_array($meta['http'], array('POST', 'PUT', 'PATCH', 'DELETE'), true))
            {
                zaiTest::assertSame('application/json', $request['headers']['Content-Type'] ?? '', "{$label} 使用 JSON 请求体");
            }

            if($meta['kind'] === 'json' && !$meta['body']) zaiTest::assertTrue(is_array($result) && !empty($result), "{$label} 返回解析后的数组");
            $checked++;
        }
    }

    zaiTest::assertSame($expected, $checked, "{$profile} 覆盖 {$expected} 个方法");
}

checkResources('1.3', 'zaiResources', '/v8', 72);
checkResources('1.4', 'zaiResources14', '/v1/zai', 166);

zaiTest::assertSame(10, count(zaiResources::resources()), '1.3 覆盖 10 个逻辑资源');
zaiTest::assertSame(29, count(zaiResources14::resources()), '1.4 覆盖 29 个逻辑资源');

/* 1.4 关键嵌套资源路径。 */
$client = zaiTestV1Client();
zaiTest::assertTrue($client->coding->turns instanceof zaiResource, 'client->coding->turns 可用');
zaiTest::assertTrue($client->coding->runners->instances instanceof zaiResource, 'client->coding->runners->instances 可用');
zaiTest::assertTrue($client->settings->models instanceof zaiResource, 'client->settings->models 可用');
zaiTest::assertSame($client->settings->models, $client->models, '1.4 顶层 models 是 settings.models 的兼容别名');

/* 1.3 管理令牌行为保持不变。 */
zaiFakeTransport::$requests = array();
zaiTestClient(array(
    'handler'       => zaiFakeTransport::handler(),
    'tokenProvider' => zaiTokenProvider::fromCredentials('app-id', 'app-key', 'user-id', 1000, 60, 'admin-key'),
))->agents->create(array('name' => 'x'), array('admin' => true));
$adminRequest = zaiFakeTransport::last();
zaiTest::assertTrue(strpos($adminRequest['request']['headers']['Authorization'], 'Bearer ak-') === 0, '1.3 admin 选项使用 ak- 令牌');

/* 1.4 固定权限接口在本地拒绝冲突令牌。 */
zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function(): void {
    zaiTestV1Client()->coding->keys->getPublic('a', array('tokenType' => 'admin'));
}, 'externalUserAuth 拒绝 ak-');
zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function(): void {
    zaiTestV1Client()->agents->create(array('name' => 'x'), array('tokenType' => 'user'));
}, 'appAdminAuth 拒绝 ek-');

zaiFakeTransport::reset();
$adminDefault = zaiTestV1Client(array('admin' => true));
$adminDefault->coding->keys->getPublic('a');
$fixedUser = zaiFakeTransport::last();
zaiTest::assertTrue(strpos($fixedUser['request']['headers']['Authorization'], 'Bearer ek-') === 0, '客户端默认 admin 也不能覆盖 externalUserAuth');

zaiFakeTransport::reset();
zaiTestV1Client()->settings->models->list(array('tokenType' => 'admin'));
$switched = zaiFakeTransport::last();
zaiTest::assertTrue(strpos($switched['request']['headers']['Authorization'], 'Bearer ak-') === 0, 'bearerAuth 方法允许请求级切换到 ak-');

exit(zaiTest::summary('resources'));
