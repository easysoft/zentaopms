#!/usr/bin/env php
<?php
declare(strict_types=1);
/**
 * ZAI SDK 在线自检（真实环境）。
 *
 * 默认在缺少环境变量时跳过（退出码 0），因此 `test/run.php` 仍可离线执行；
 * 传入 --require 时缺少必要变量会以退出码 2 结束，便于人工/CI 显式跑真实环境。
 *
 * 用法：
 *   ZAI_HOST=zai.example.com ZAI_APP_ID=xxx ZAI_APP_KEY=xxx ZAI_USER_ID=xxx \
 *   php lib/zaisdk/test/live.php
 *
 *   ZAI_HOST=zai-dev.example.com ZAI_APP_ID=xxx ZAI_API_KEY=xxx ZAI_USER_ID=xxx \
 *   php lib/zaisdk/test/live.php
 *
 * 环境变量：
 *   ZAI_BASE_URL   可选 API 根地址；也可用 ZAI_HOST（可带 scheme）+ ZAI_PORT + ZAI_SCHEME
 *   ZAI_APP_ID     集成 ID
 *   ZAI_APP_KEY    应用密钥（ek- 签名）
 *   ZAI_API_KEY    ZAI 2.0 应用 API Key；存在时选择 /v1/zai
 *   ZAI_USER_ID    外部用户 ID
 *   ZAI_ADMIN_KEY  管理密钥（ak- 签名），可选
 *   ZAI_MODEL      期望可用的模型 id，可选（用于校验 /v8/models 返回）
 *   ZAI_AGENT_ID   指定 Agent id，可选（默认取第一个 active 的 custom Agent）
 *   ZAI_SESSION_ID 复用已有会话，可选（默认新建并在结束时删除）
 *   ZAI_TIMEOUT    超时秒数，可选（默认 30）
 *   ZAI_STREAM=1   额外验证 SSE 流式
 *   ZAI_LIVE_ADMIN=1 额外验证管理密钥（会创建一个临时 Agent 并立即删除）
 *   ZAI_KEEP_SESSION=1 结束时保留新建的会话
 *   ZAI_LOG_FILE   可选请求日志路径（放在 /repo/tmp 等临时目录）
 *
 * @package zaisdk
 */
require_once __DIR__ . '/../zaisdk.class.php';

$require = in_array('--require', array_slice($argv, 1), true);
$env     = function(string $name, string $default = ''): string {
    $value = getenv($name);
    return $value === false ? $default : (string)$value;
};

$apiKey  = $env('ZAI_API_KEY');
$baseUrl = $env('ZAI_BASE_URL');
if($baseUrl === '' && $env('ZAI_HOST') !== '')
{
    $host   = $env('ZAI_HOST');
    $scheme = $env('ZAI_SCHEME', 'https');
    if(!preg_match('#^https?://#i', $host)) $host = $scheme . '://' . $host;
    $baseUrl = rtrim($host, '/') . ($env('ZAI_PORT') !== '' ? ':' . $env('ZAI_PORT') : '') . ($apiKey === '' ? '/v8' : '/v1/zai');
}

$appID   = $env('ZAI_APP_ID');
$appKey  = $env('ZAI_APP_KEY');
$userID  = $env('ZAI_USER_ID');
$adminKey = $env('ZAI_ADMIN_KEY');
$timeout = (int)$env('ZAI_TIMEOUT', '30');

if($baseUrl === '' || $appID === '' || ($apiKey === '' && $appKey === '') || $userID === '')
{
    $message = "跳过在线自检：缺少 ZAI_BASE_URL（或 ZAI_HOST） / ZAI_APP_ID / ZAI_API_KEY（或 ZAI_APP_KEY） / ZAI_USER_ID。";
    echo $message . "\n";
    echo "用法示例：ZAI_HOST=zai.example.com ZAI_APP_ID=xxx ZAI_APP_KEY=xxx ZAI_USER_ID=xxx php lib/zaisdk/test/live.php\n";
    exit($require ? 2 : 0);
}

$failures = 0;
$step     = function(string $title, callable $callback) use (&$failures): void {
    echo "== {$title}\n";
    try
    {
        $callback();
    }
    catch(zaiClientError $error)
    {
        $failures++;
        echo "  ✗ {$error->getCode()}：" . $error->getMessage() . "\n";
        if($error->status !== null) echo "    status=" . $error->status . "\n";
        if($error->method !== null) echo "    method=" . $error->method . " path=" . $error->path . "\n";
        if($error->body !== null && $error->body !== '') echo "    body=" . $error->body . "\n";
    }
    catch(Throwable $error)
    {
        $failures++;
        echo "  ✗ 异常：" . get_class($error) . ' ' . $error->getMessage() . "\n";
    }
};

$setting = (object)array(
    'baseUrl'    => $baseUrl,
    'appID'      => $appID,
    'apiKey'     => $apiKey,
    'token'      => $appKey,
    'adminToken' => $adminKey,
);
$clientOptions = array('timeout' => $timeout > 0 ? $timeout : 30);
if($env('ZAI_LOG_FILE') !== '') $clientOptions['logFile'] = $env('ZAI_LOG_FILE');
$client = zaiSdk::fromSetting($setting, $userID, false, $clientOptions);
$basePath = $client->getProfile()->getBasePath();

echo "目标：" . $baseUrl . "（协议=" . $client->getProfile()->getName() . "，user_id=" . $userID . "）\n";
if($adminKey !== '' || $apiKey !== '') echo "已提供管理员签名凭据，可用于 ak- 校验\n";

/* 1. 令牌与模型列表 */
$agentID = '';
$createdAgent = false;
$modelID = $env('ZAI_MODEL');
$step('1/5 令牌与模型列表（GET ' . $basePath . '/models）', function() use ($client, $env, &$modelID): void {
    $models = $client->models->list();
    $ids    = array();
    foreach(($models['models'] ?? array()) as $model)
    {
        $id = (string)($model['id'] ?? '');
        $ids[] = $id;
        if($modelID === '' && $client->getProfile()->isV1() && ($model['model_type'] ?? '') === 'chat') $modelID = $id;
    }
    echo "  ✓ 模型数量：" . count($ids) . ($ids ? "（示例：" . implode(', ', array_slice($ids, 0, 5)) . "）" : '') . "\n";
    if(!$ids) echo "  ! 模型列表为空：页面下拉将只有「默认模型」，如需可选请在 ZAI 集成的模型白名单中配置\n";

    $expected = $env('ZAI_MODEL');
    if($expected === '') return;
    if(in_array($expected, $ids, true))
    {
        echo "  ✓ ZAI_MODEL={$expected} 在可用列表中\n";
        return;
    }
    echo "  ! ZAI_MODEL={$expected} 不在可用列表中（会话可能回退到默认模型）\n";
});

/* 2. Agent 列表 */
$step('2/5 Agent 列表（GET ' . $basePath . '/agents）', function() use ($client, $env, &$agentID, &$createdAgent): void {
    $result = $client->agents->list();
    $agents = $result['agents'] ?? array();
    foreach($agents as $agent)
    {
        echo "  · " . ($agent['id'] ?? '?') . ' ' . ($agent['name'] ?? '') . ' type=' . ($agent['type'] ?? '') . ' status=' . ($agent['status'] ?? '') . (!empty($agent['is_default']) ? ' (default)' : '') . "\n";
    }

    $agentID = $env('ZAI_AGENT_ID');
    if($agentID !== '')
    {
        echo "  ✓ 使用 ZAI_AGENT_ID={$agentID}\n";
        return;
    }
    foreach($agents as $agent)
    {
        if(($agent['status'] ?? '') !== 'active') continue;
        if(($agent['type'] ?? '') !== 'custom') continue;
        $agentID = (string)($agent['id'] ?? '');
        break;
    }
    if($agentID === '')
    {
        foreach($agents as $agent)
        {
            if(($agent['status'] ?? '') !== 'active') continue;
            $agentID = (string)($agent['id'] ?? '');
            break;
        }
    }
    if($agentID === '' && $env('ZAI_LIVE_ADMIN') === '1')
    {
        $created = $client->agents->create(array('name' => 'zaisdk-live-check-' . substr(md5((string)microtime(true)), 0, 8), 'type' => 'custom', 'is_default' => false), array('tokenType' => 'admin'));
        $agentID      = (string)($created['agent']['id'] ?? $created['id'] ?? '');
        $createdAgent = $agentID !== '';
        if($agentID !== '') echo "  ✓ 使用 ak- 创建临时 Agent {$agentID}\n";
    }
    if($agentID === '') throw new zaiClientError(zaiClientError::HTTP, '没有可用的 active Agent，请先创建或通过 ZAI_AGENT_ID 指定');
    echo "  ✓ 选用 Agent：{$agentID}\n";
});

if($agentID === '') $failures++;

/* 3. 会话：复用或新建 */
$sessionID    = $env('ZAI_SESSION_ID');
$createdSession = false;
if($failures === 0)
{
    $step('3/5 会话（POST ' . $basePath . '/agents/{id}/sessions）', function() use ($client, &$sessionID, &$createdSession, $agentID, $modelID): void {
        if($sessionID !== '')
        {
            $session = $client->sessions->get($sessionID);
            echo "  ✓ 复用会话 {$sessionID}（状态：" . ($session['session']['status'] ?? '未知') . "）\n";
            return;
        }
        $body = array('title' => 'zaisdk live check ' . date('Y-m-d H:i:s'));
        if($modelID !== '') $body['model'] = $modelID;
        $created = $client->sessions->create($agentID, $body);
        $sessionID     = (string)($created['session']['id'] ?? $created['id'] ?? '');
        $createdSession = true;
        if($sessionID === '') throw new zaiClientError(zaiClientError::INVALID_RESPONSE, '创建会话未返回 id');
        echo "  ✓ 新建会话 {$sessionID}\n";
    });
}

/* 4. 发送消息（同时验证响应是否回显 model） */
if($failures === 0 && $sessionID !== '')
{
    $step('4/5 发送消息（POST ' . $basePath . '/sessions/{id}/messages）', function() use ($client, $sessionID): void {
        $reply = $client->messages->send($sessionID, array(
            'content' => array(array('type' => 'input_text', 'text' => '请只回复两个字：可用')),
            'stream'  => false,
        ));
        $content = $reply['content'] ?? '';
        if(is_array($content)) $content = json_encode($content, JSON_UNESCAPED_UNICODE);
        echo "  ✓ 返回内容：" . (mb_substr((string)$content, 0, 80)) . "\n";
        echo "  · 响应 model 字段：" . (($reply['model'] ?? '') !== '' ? $reply['model'] : '（未返回，页面将回显「默认模型」）') . "\n";
        echo "  · finish_reason：" . (string)($reply['finish_reason'] ?? '') . "\n";
        if(!empty($reply['tool_calls'])) echo "  · tool_calls：" . count($reply['tool_calls']) . " 个\n";
    });
}

/* 5. 可选：SSE */
if($failures === 0 && $sessionID !== '' && $env('ZAI_STREAM') === '1')
{
    $step('5/5 SSE 流式（POST ' . $basePath . '/sessions/{id}/messages + Accept: text/event-stream）', function() use ($client, $sessionID): void {
        $count = 0;
        $done  = false;
        foreach($client->messages->stream($sessionID, array('content' => array(array('type' => 'input_text', 'text' => '请用一句话介绍自己')))) as $event)
        {
            if($event['type'] === 'done') { $done = true; break; }
            $count++;
            if($count <= 3) echo "  · event=" . $event['event'] . ' data=' . mb_substr((string)$event['rawData'], 0, 120) . "\n";
        }
        if(!$done) throw new zaiClientError(zaiClientError::INVALID_RESPONSE, 'SSE 流未收到 [DONE]');
        echo "  ✓ 收到 {$count} 个 data 事件并以 [DONE] 结束\n";
    });
}

/* 可选：管理密钥（创建并删除临时 Agent） */
if($failures === 0 && ($adminKey !== '' || $apiKey !== '') && $env('ZAI_LIVE_ADMIN') === '1')
{
    $step('附加 管理密钥校验（ak-：创建并删除临时 Agent）', function() use ($client): void {
        $created = $client->agents->create(array('name' => 'zaisdk-live-check', 'type' => 'custom', 'is_default' => false), array('admin' => true));
        $tmpID   = (string)($created['agent']['id'] ?? '');
        if($tmpID === '') throw new zaiClientError(zaiClientError::INVALID_RESPONSE, '创建 Agent 未返回 id');
        echo "  ✓ 以 ak- 创建临时 Agent {$tmpID}\n";
        $client->agents->delete($tmpID, array(), array('admin' => true));
        echo "  ✓ 已删除临时 Agent\n";
    });
}

/* 清理：默认删除自建会话 */
if($createdSession && $env('ZAI_KEEP_SESSION') !== '1')
{
    $step('清理：删除自建会话', function() use ($client, $sessionID): void {
        $client->sessions->delete($sessionID);
        echo "  ✓ 已删除会话 {$sessionID}\n";
    });
}

if($createdAgent)
{
    $step('清理：删除自建 Agent', function() use ($client, $agentID): void {
        $listed = $client->agents->list();
        if(count($listed['agents'] ?? array()) <= 1)
        {
            echo "  · 应用要求至少保留一个 Agent，保留 {$agentID}\n";
            return;
        }
        $client->agents->delete($agentID, array(), array('tokenType' => 'admin'));
        echo "  ✓ 已删除 Agent {$agentID}\n";
    });
}

if($failures > 0)
{
    echo "✗ 在线自检失败：{$failures} 个步骤未通过\n";
    exit(1);
}

echo "✓ 在线自检通过：令牌、模型列表、Agent、会话、消息链路均可用\n";
exit(0);
