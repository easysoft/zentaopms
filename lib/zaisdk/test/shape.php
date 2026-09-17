#!/usr/bin/env php
<?php
declare(strict_types=1);
/**
 * 响应形状与查询参数规范化的用例。
 *
 * 官方 SDK 文档对 models 资源的说明：
 *   all 为字符串 "true" 或 "1"，不是布尔值；
 *   SDK 将数组和 {models} 两种服务端响应统一为 {models}。
 * 本用例覆盖这两条约定（同时不改变本就返回数组的接口：/skills、/memories）。
 *
 * @package zaisdk
 */
require_once __DIR__ . '/bootstrap.php';

/* 裸数组 → 包装为 models */
zaiFakeTransport::reset();
zaiFakeTransport::$responder = function(): array {
    return array('status' => 200, 'headers' => array('content-type' => 'application/json'), 'body' => '[{"id":"deepseek-v4-flash"},{"id":"deepseek-v4-pro"}]');
};
$models = zaiTestClient()->models->list();
zaiTest::assertTrue(isset($models['models']), '裸数组响应被包装为 models 字段');
zaiTest::assertSame(2, count($models['models'] ?? array()), '包装后模型数量正确');
zaiTest::assertSame('deepseek-v4-flash', $models['models'][0]['id'], '包装后首个模型正确');

/* 规范声明的对象结构保持原样 */
zaiFakeTransport::reset();
zaiFakeTransport::$responder = function(): array {
    return array('status' => 200, 'headers' => array('content-type' => 'application/json'), 'body' => '{"models":[{"id":"m1"}]}');
};
$wrapped = zaiTestClient()->models->list();
zaiTest::assertSame(1, count($wrapped['models'] ?? array()), '对象结构响应原样返回');
zaiTest::assertTrue(!isset($wrapped[0]), '对象结构响应不被重复包装');

/* 本就返回数组的接口（/skills、/memories）保持数组语义 */
zaiFakeTransport::reset();
zaiFakeTransport::$responder = function(): array {
    return array('status' => 200, 'headers' => array('content-type' => 'application/json'), 'body' => '[{"id":"skill-1"}]');
};
$skills = zaiTestClient()->skills->list();
zaiTest::assertSame('skill-1', $skills[0]['id'] ?? null, '/skills 仍返回数组');

/* 空数组响应 */
zaiFakeTransport::reset();
zaiFakeTransport::$responder = function(): array {
    return array('status' => 200, 'headers' => array('content-type' => 'application/json'), 'body' => '[]');
};
$empty = zaiTestClient()->models->list();
zaiTest::assertSame(array(), $empty['models'] ?? null, '空数组包装为空 models');

/* all 参数：字符串原样透传 */
foreach(array('true', '1') as $flag)
{
    zaiFakeTransport::reset();
    zaiTestClient()->models->list(array('all' => $flag));
    $recorded = zaiFakeTransport::last();
    zaiTest::assertTrue(strpos($recorded['url'], 'all=' . $flag) !== false, "all={$flag} 字符串原样透传");
}

/* all 参数：布尔 / 整数规范化为字符串（官方 SDK 中布尔属类型错误，PHP 侧规范化） */
zaiFakeTransport::reset();
zaiTestClient()->models->list(array('all' => true));
zaiTest::assertTrue(strpos(zaiFakeTransport::last()['url'], 'all=true') !== false, 'all=true 规范化为 all=true');

zaiFakeTransport::reset();
zaiTestClient()->models->list(array('all' => 1));
zaiTest::assertTrue(strpos(zaiFakeTransport::last()['url'], 'all=1') !== false, 'all=1 规范化为 all=1');

/* all 参数：false / 0 / 空串视为不传 */
foreach(array(false, 0, '') as $falsy)
{
    zaiFakeTransport::reset();
zaiTestClient()->models->list(array('all' => $falsy));
    zaiTest::assertTrue(strpos(zaiFakeTransport::last()['url'], 'all=') === false, 'all=' . var_export($falsy, true) . ' 不传该参数');
}

/* all 参数：非法值提前报错 */
zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function(): void { zaiTestClient()->models->list(array('all' => 'yes')); }, 'all=yes 报 invalid-input');
zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function(): void { zaiTestClient()->models->list(array('all' => 2)); }, 'all=2 报 invalid-input');

/* 其他接口的查询参数不受影响 */
zaiFakeTransport::reset();
zaiTestClient()->sessions->list(array('page' => 2, 'agent_id' => 'a-1'));
$sessionsUrl = zaiFakeTransport::last()['url'];
zaiTest::assertTrue(strpos($sessionsUrl, 'page=2') !== false && strpos($sessionsUrl, 'agent_id=a-1') !== false, '会话列表查询参数正常透传');

exit(zaiTest::summary('shape'));
