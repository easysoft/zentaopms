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

/* 裸数组 → 包装为 agents（真实服务：GET /v8/agents 返回裸数组） */
zaiFakeTransport::reset();
zaiFakeTransport::$responder = function(): array {
    return array('status' => 200, 'headers' => array('content-type' => 'application/json'), 'body' => '[{"id":"agent-1","name":"应用生成助手","status":"active"}]');
};
$agents = zaiTestClient()->agents->list();
zaiTest::assertSame('agent-1', $agents['agents'][0]['id'] ?? null, '裸数组响应被包装为 agents 字段');

/* 裸对象 → 包装为 agent（真实服务：POST /v8/agents 返回裸对象） */
zaiFakeTransport::reset();
zaiFakeTransport::$responder = function(): array {
    return array('status' => 200, 'headers' => array('content-type' => 'application/json'), 'body' => '{"id":"agent-2","name":"应用生成助手","status":"active"}');
};
$createdAgent = zaiTestClient()->agents->create(array('name' => '应用生成助手'));
zaiTest::assertSame('agent-2', $createdAgent['agent']['id'] ?? null, '裸对象响应被包装为 agent 字段');

/* 裸对象 → 包装为 session（真实服务：POST /v8/agents/{id}/sessions 返回裸对象） */
zaiFakeTransport::reset();
zaiFakeTransport::$responder = function(): array {
    return array('status' => 200, 'headers' => array('content-type' => 'application/json'), 'body' => '{"id":"session-1","agent_id":"agent-2","status":"active"}');
};
$createdSession = zaiTestClient()->sessions->create('agent-2', array('category' => 'chat'));
zaiTest::assertSame('session-1', $createdSession['session']['id'] ?? null, '裸对象响应被包装为 session 字段');

/* 规范结构原样返回（会话列表与单条会话） */
zaiFakeTransport::reset();
zaiFakeTransport::$responder = function(): array {
    return array('status' => 200, 'headers' => array('content-type' => 'application/json'), 'body' => '{"sessions":[{"id":"session-1"}],"page":1,"page_size":100,"total":1,"has_more":false}');
};
$sessionList = zaiTestClient()->sessions->list(array('agent_id' => 'agent-2'));
zaiTest::assertSame(1, count($sessionList['sessions'] ?? array()), '会话列表规范结构原样返回');

zaiFakeTransport::reset();
zaiFakeTransport::$responder = function(): array {
    return array('status' => 200, 'headers' => array('content-type' => 'application/json'), 'body' => '{"session":{"id":"session-1","status":"active"}}');
};
$session = zaiTestClient()->sessions->get('session-1');
zaiTest::assertSame('session-1', $session['session']['id'] ?? null, '单条会话规范结构原样返回');

/* 规范声明为裸对象的接口不被包装（GET /agents/{id}/workspaces/{id}） */
zaiFakeTransport::reset();
zaiFakeTransport::$responder = function(): array {
    return array('status' => 200, 'headers' => array('content-type' => 'application/json'), 'body' => '{"id":"workspace-1","status":"active"}');
};
$workspace = zaiTestClient()->workspaces->get('agent-2', 'workspace-1');
zaiTest::assertSame('workspace-1', $workspace['id'] ?? null, '规范声明为裸对象的接口不被包装');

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

/* 2.0 模型：保留 model_id，同时补工作流兼容字段 id。 */
zaiFakeTransport::reset();
zaiFakeTransport::$responder = function(): array {
    return array('status' => 200, 'headers' => array('content-type' => 'application/json'), 'body' => '{"models":[{"id":9,"model_id":"deepseek-v4-flash","name":"Flash","model_type":"chat","created_at":"2026-11-01"}]}');
};
$v1Models = zaiTestV1Client()->settings->models->list();
zaiTest::assertSame('deepseek-v4-flash', $v1Models['models'][0]['model_id'] ?? null, '2.0 模型保留 model_id');
zaiTest::assertSame('deepseek-v4-flash', $v1Models['models'][0]['id'] ?? null, '2.0 模型附加兼容 id=model_id');

/* 2.0 顶层 models 与 settings.models 指向同一资源。 */
zaiFakeTransport::reset();
zaiTestV1Client()->models->list();
zaiTest::assertTrue(strpos(zaiFakeTransport::last()['url'], '/v1/zai/models') !== false, '2.0 顶层 models 是兼容别名');

exit(zaiTest::summary('shape'));
