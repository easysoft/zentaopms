#!/usr/bin/env php
<?php
declare(strict_types=1);
/**
 * 请求日志用例：请求头脱敏、正文截断、上传摘要、成功 / 失败 / 流式与关闭时的行为。
 *
 * @package zaisdk
 */
require_once __DIR__ . '/bootstrap.php';

/**
 * 取一个独立的日志文件路径（每个场景一份，便于断言）。
 *
 * @param  string $name
 * @access public
 * @return string
 */
function zaiLogFile(string $name): string
{
    $file = sys_get_temp_dir() . '/zaisdk-logger-' . getmypid() . '-' . $name . '.case';
    if(is_file($file)) unlink($file);
    return $file;
}

/**
 * 读日志内容。
 *
 * @param  string $file
 * @access public
 * @return string
 */
function zaiLogText(string $file): string
{
    $text = '';
    foreach((array)glob($file . '.jsonl/*.jsonl') as $jsonl)
    {
        foreach((array)file($jsonl, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line)
        {
            $event = json_decode($line, true);
            if(is_array($event)) $text .= (string)($event['message'] ?? '') . "\n";
        }
    }
    return $text;
}

/* 1. 普通请求：请求行、脱敏后的请求头、响应体与调用入口 */
$file = zaiLogFile('basic');
zaiFakeTransport::reset();
$client = zaiTestClient(array('logFile' => $file, 'logContext' => 'unit-test'));
$client->agents->list();

$log = zaiLogText($file);
zaiTest::assertTrue($log !== '', '请求写入统一 JSONL 日志');
zaiTest::assertTrue(strpos($log, '[GET] https://zai.test/v8/agents 200') !== false, '请求行记录方法、地址与状态码');
zaiTest::assertTrue(strpos($log, '"Authorization":"Bearer [REDACTED]"') !== false, '请求头里的密钥被统一脱敏');
zaiTest::assertTrue(strpos($log, 'unit-test') !== false, '请求行记录调用入口');
zaiTest::assertTrue(strpos($log, 'resp:    {"content-type":"application/json"}') !== false, '记录响应头（便于与 ZAI 服务端日志对请求标识）');
zaiTest::assertTrue(strpos($log, 'results: {"ok":true}') !== false, '记录响应体');
zaiTest::assertTrue($client->getLogger() !== null && $client->getLogger()->getFile() === $file, '客户端把日志器交给传输层');

/* 2. 正文超过上限时截断并标注原长度 */
$file = zaiLogFile('truncate');
$payload = '{"data":"' . str_repeat('x', 300) . '"}';
zaiFakeTransport::reset();
zaiFakeTransport::$responder = function() use ($payload): array { return array('status' => 200, 'headers' => array(), 'body' => $payload); };
zaiTestClient(array('logFile' => $file, 'logBodyLimit' => 64))->agents->list();

$log = zaiLogText($file);
zaiTest::assertTrue(strpos($log, '…(截断，共 ') !== false, '超过上限的响应体被截断并标注原长度');

$entry = explode("\n", trim(str_replace("<?php die();?>\n", '', $log)));
$body  = '';
foreach($entry as $line) if(strpos($line, '  results: ') === 0) $body = substr($line, strlen('  results: '));
zaiTest::assertTrue(strlen($body) < 200, '截断后的响应体长度受上限约束');
zaiTest::assertTrue(strpos($body, '共 ' . strlen($payload) . ' 字节') !== false, '截断标注里带原始字节数');

/* 3. 上传只记录文件信息，不落文件内容 */
$file = zaiLogFile('upload');
zaiFakeTransport::reset();
zaiTestClient(array('logFile' => $file))->sessions->uploadFile('session-1', array('file' => array('filename' => 'spec.yaml', 'mime_type' => 'application/yaml', 'content' => 'SECRET-CONTENT')));

$log = zaiLogText($file);
zaiTest::assertTrue(strpos($log, '"filename":"spec.yaml"') !== false, '上传记录文件名');
zaiTest::assertTrue(strpos($log, '"bytes":14') !== false, '上传记录文件大小');
zaiTest::assertTrue(strpos($log, 'SECRET-CONTENT') === false, '上传不落文件内容');

/* 4. 传输层失败：错误码与错误信息 */
$file = zaiLogFile('network');
zaiFakeTransport::reset();
$failing = zaiSdk::client(array(
    'baseUrl'       => 'https://zai.test/v8',
    'tokenProvider' => zaiTokenProvider::fromCredentials('app-id', 'app-key', 'user-id'),
    'handler'       => function(): array { throw new zaiClientError(zaiClientError::NETWORK, 'connection refused'); },
    'logFile'       => $file,
));
try { $failing->agents->list(); } catch(zaiClientError $error) {}

$log = zaiLogText($file);
zaiTest::assertTrue(strpos($log, 'error:   network: connection refused') !== false, '传输失败记录错误码与错误信息');

/* 5. 非 2xx：记录状态码与 ZAI 返回的错误原文 */
$file = zaiLogFile('http500');
zaiFakeTransport::reset();
zaiFakeTransport::$responder = function(): array { return array('status' => 500, 'headers' => array(), 'body' => '{"error":"boom"}'); };
try { zaiTestClient(array('logFile' => $file))->agents->list(); } catch(zaiClientError $error) {}

$log = zaiLogText($file);
zaiTest::assertTrue(strpos($log, 'https://zai.test/v8/agents 500') !== false, '非 2xx 记录状态码');
zaiTest::assertTrue(strpos($log, 'results: {"error":"boom"}') !== false, '非 2xx 记录响应原文');

/* 6. 流式：请求写一次，结束时记录累计的 SSE 原文 */
$file = zaiLogFile('stream');
zaiFakeTransport::reset();
$streamClient = zaiTestClient(array('logFile' => $file));
foreach($streamClient->messages->stream('session-1', array('content' => 'hi')) as $event) {}

$log = zaiLogText($file);
zaiTest::assertTrue(strpos($log, '[POST] https://zai.test/v8/sessions/session-1/messages') !== false, '流式请求记录请求行');
zaiTest::assertTrue(strpos($log, 'data: {"ok":true}') !== false, '流式请求记录累计的 SSE 原文');
zaiTest::assertTrue(substr_count($log, '[POST]') === 1, '流式请求只写一段日志');

/* 7. 未配置日志时不落文件 */
zaiFakeTransport::reset();
zaiTest::assertTrue(zaiTestClient()->getLogger() === null, '未配置日志时客户端不带日志器');

foreach(glob(sys_get_temp_dir() . '/zaisdk-logger-' . getmypid() . '-*.case.jsonl') as $logDir)
{
    foreach((array)glob($logDir . '/*.jsonl') as $logFile) unlink($logFile);
    rmdir($logDir);
}

exit(zaiTest::summary('请求日志'));
