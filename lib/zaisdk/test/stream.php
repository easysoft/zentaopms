#!/usr/bin/env php
<?php
declare(strict_types=1);
/**
 * SSE 流式用例。
 *
 * @package zaisdk
 */
require_once __DIR__ . '/bootstrap.php';

/**
 * 用固定 SSE 文本构造客户端。
 *
 * @param  string $body
 * @access public
 * @return zaiClient
 */
function zaiSseClient(string $body): zaiClient
{
    zaiFakeTransport::reset();
    zaiFakeTransport::$responder = function() use ($body): array {
        return array('status' => 200, 'headers' => array('content-type' => 'text/event-stream'), 'body' => $body);
    };
    return zaiTestClient();
}

/* 正常事件流：data / done，保留 rawData */
$events = array();
foreach(zaiSseClient("event: message\nid: evt-1\ndata: {\"delta\":\"你\"}\n\ndata: {\"delta\":\"好\"}\n\ndata: [DONE]\n\n")->messages->stream('s1', array('content' => array())) as $event) $events[] = $event;

zaiTest::assertSame(3, count($events), '收到 3 个事件（含 done）');
zaiTest::assertSame('data', $events[0]['type'], '首个事件为 data');
zaiTest::assertSame('message', $events[0]['event'], 'event 字段默认 message');
zaiTest::assertSame('evt-1', $events[0]['id'], 'id 字段被保留');
zaiTest::assertSame('{"delta":"你"}', $events[0]['rawData'], 'rawData 为原始 JSON 文本');
zaiTest::assertSame('你', $events[0]['data']['delta'], 'data 为解析后的数组');
zaiTest::assertSame('done', $events[2]['type'], '收到 [DONE] 后产出 done 事件');

/* 事件顺序：一个 data 事件 + 一个 done */
$single = array();
foreach(zaiSseClient("data: {\"a\":1}\n\ndata: [DONE]\n\n")->messages->stream('s1', array()) as $event) $single[] = $event;
zaiTest::assertSame(2, count($single), '一个 data 事件 + 一个 done');

/* 跨 chunk 的事件解析（模拟真实网络分片） */
zaiFakeTransport::reset();
zaiFakeTransport::$responder = function(): array {
    return array('status' => 200, 'headers' => array(), 'chunks' => array('data: {"a"', ':1}' . "\n", "\n", "data: [DONE]\n\n"));
};
$split = array();
foreach(zaiTestClient()->messages->stream('s1', array()) as $event) $split[] = $event;
zaiTest::assertSame(2, count($split), '跨 chunk 解析出事件与 done');
zaiTest::assertSame(1, $split[0]['data']['a'], '跨 chunk 事件数据正确');

/* 非法 JSON → invalid-response */
zaiTest::assertThrows(zaiClientError::INVALID_RESPONSE, function(): void {
    foreach(zaiSseClient("data: not-json\n\ndata: [DONE]\n\n")->messages->stream('s1', array()) as $event) {}
}, 'SSE data 非法 JSON 时报 invalid-response');

/* 未收到 [DONE] → invalid-response */
zaiTest::assertThrows(zaiClientError::INVALID_RESPONSE, function(): void {
    foreach(zaiSseClient("data: {\"a\":1}\n\n")->messages->stream('s1', array()) as $event) {}
}, 'SSE 未收到 [DONE] 时报 invalid-response');

/* 超长缓冲 → invalid-response */
zaiTest::assertThrows(zaiClientError::INVALID_RESPONSE, function(): void {
    $client = zaiSseClient('data: ' . str_repeat('x', 200) . "\n\n");
    $client->getTransport()->setBufferLimit(64);
    foreach($client->messages->stream('s1', array()) as $event) {}
}, 'SSE 缓冲超过上限时报 invalid-response');

/* 取消 → aborted */
zaiTest::assertThrows(zaiClientError::ABORTED, function(): void {
    $client = zaiSseClient("data: {\"a\":1}\n\ndata: [DONE]\n\n");
    foreach($client->messages->stream('s1', array(), array('cancel' => function(): bool { return true; })) as $event) {}
}, '流式请求取消时报 aborted');

/* 非 2xx 状态在流式请求中同样映射 */
zaiTest::assertThrows(zaiClientError::AUTHENTICATION, function(): void {
    zaiFakeTransport::reset();
    zaiFakeTransport::$responder = function(): array { return array('status' => 401, 'headers' => array(), 'body' => 'unauthorized'); };
    $client = zaiTestClient();
    foreach($client->messages->stream('s1', array()) as $event) {}
}, '流式请求 401 映射为 authentication');

/* send 与 stream 使用同一端点 */
zaiFakeTransport::reset();
$client = zaiTestClient();
$client->messages->send('s1', array('content' => array()));
$send = zaiFakeTransport::last();
foreach($client->messages->stream('s1', array('content' => array())) as $event) {}
$stream = zaiFakeTransport::last();
zaiTest::assertSame($send['url'], $stream['url'], 'send 与 stream 使用同一端点');
zaiTest::assertSame('application/json', $send['request']['headers']['Content-Type'] ?? '', 'send 使用 JSON');
zaiTest::assertSame('text/event-stream', $stream['request']['headers']['Accept'] ?? '', 'stream 请求 Accept 为 text/event-stream');
zaiTest::assertTrue(empty($stream['request']['multipart']), 'stream 不是 multipart');

/* 2.0 Coding 事件流允许正常 EOF，不要求 [DONE]。 */
zaiFakeTransport::reset();
zaiFakeTransport::$responder = function(): array {
    return array('status' => 200, 'headers' => array('content-type' => 'text/event-stream'), 'body' => "id: evt-2\nevent: turn.updated\ndata: {\"status\":\"running\"}\n\n");
};
$codingEvents = array();
foreach(zaiTestV1Client()->coding->events->stream('s1') as $event) $codingEvents[] = $event;
zaiTest::assertSame(1, count($codingEvents), 'Coding events.stream 允许正常 EOF');
zaiTest::assertSame('turn.updated', $codingEvents[0]['event'], 'Coding 事件保留 event');
zaiTest::assertSame('evt-2', $codingEvents[0]['id'], 'Coding 事件保留 id');
zaiTest::assertSame('running', $codingEvents[0]['data']['status'], 'Coding 事件保留 data');

zaiFakeTransport::reset();
zaiFakeTransport::$responder = function(): array {
    return array('status' => 200, 'headers' => array('content-type' => 'text/event-stream'), 'body' => 'data: {"ready":true}');
};
$statusEvents = array();
foreach(zaiTestV1Client()->coding->agents->streamStatus('a1') as $event) $statusEvents[] = $event;
zaiTest::assertSame(true, $statusEvents[0]['data']['ready'] ?? null, 'runner 状态流允许无换行 EOF 并刷新尾事件');

/* 普通消息和 Chat 流仍必须收到 [DONE]。 */
zaiFakeTransport::reset();
zaiFakeTransport::$responder = function(): array {
    return array('status' => 200, 'headers' => array('content-type' => 'text/event-stream'), 'body' => "data: {\"delta\":\"x\"}\n\n");
};
zaiTest::assertThrows(zaiClientError::INVALID_RESPONSE, function(): void {
    foreach(zaiTestV1Client()->messages->stream('s1') as $event) {}
}, '2.0 普通消息流缺少 [DONE] 仍然报错');

zaiFakeTransport::reset();
zaiFakeTransport::$responder = function(): array {
    return array('status' => 200, 'headers' => array('content-type' => 'text/event-stream'), 'body' => "data: {\"delta\":\"x\"}\n\n");
};
zaiTest::assertThrows(zaiClientError::INVALID_RESPONSE, function(): void {
    foreach(zaiTestV1Client()->chat->messages->stream('c1') as $event) {}
}, '2.0 Chat 消息流缺少 [DONE] 仍然报错');

exit(zaiTest::summary('stream'));
