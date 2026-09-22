<?php
declare(strict_types=1);
/**
 * The zaiClient class file of ZenTaoPMS.
 *
 * ZAI SDK 客户端：负责 baseUrl、令牌、传输、资源装配与请求/响应处理。
 *
 * @package zaisdk
 */
class zaiClient
{
    /**
     * 响应归一化表：把服务端可能返回的多种形状统一为规范声明的字段。
     *
     * 背景：`zai-openapi.json` 声明 `GET /v8/models` 的响应为 {models: [...]}，真实服务返回裸数组 `[...]`，
     * `GET /v8/agents`、`POST /v8/agents`、`POST /v8/agents/{id}/sessions` 等接口同样会返回裸数组或裸对象。
     * 参考实现（f.sh.oop.cc/zai-sdk，与 zaisdk 同源的 TypeScript 前端 SDK）也遇到同一问题，其处理方式是
     * 「将数组和 {models} 两种服务端响应统一为 {models}」；本 SDK 采用同样的归一化方式。
     *
     * 表内容来自 `misc/zai/openapi.json` 中 200 响应为 {字段: 对象|数组} 的接口；新增接口时同步补充。
     * 归一化只在响应缺少该字段时补一层，服务端已返回规范结构时原样返回。
     *
     * @var array<string, string>
     */
    private const RESPONSE_NORMALIZE = array(
        'GET /agents'                                                              => 'agents',
        'POST /agents'                                                             => 'agent',
        'GET /agents/{agent_id}'                                                   => 'agent',
        'PUT /agents/{agent_id}'                                                   => 'agent',
        'GET /agents/{agent_id}/workspaces'                                        => 'workspaces',
        'GET /agents/{agent_id}/sessions'                                          => 'sessions',
        'POST /agents/{agent_id}/sessions'                                         => 'session',
        'GET /agents/{agent_id}/skills'                                            => 'skills',
        'POST /agents/{agent_id}/skills'                                           => 'skill',
        'PATCH /agents/{agent_id}/skills/{skill_id}'                               => 'skill',
        'GET /agents/{agent_id}/workspaces/{workspace_id}/repos'                   => 'repositories',
        'POST /agents/{agent_id}/workspaces/{workspace_id}/repos'                  => 'repository',
        'PATCH /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}' => 'repository',
        'GET /agents/{agent_id}/workspaces/{workspace_id}/repos/{repository_id}'   => 'repository',
        'GET /sessions'                                                            => 'sessions',
        'GET /sessions/{session_id}'                                               => 'session',
        'GET /sessions/{session_id}/messages'                                      => 'messages',
        'GET /sessions/{session_id}/files'                                         => 'root',
        'GET /messages/{message_id}'                                               => 'message',
        'GET /models'                                                              => 'models',
        'POST /skills'                                                             => 'skill',
        'PATCH /skills/{skill_id}'                                                 => 'skill',
        'DELETE /skills/{skill_id}'                                                => 'skill',
        'POST /skills/{skill_id}/undelete'                                         => 'skill',
    );

    /** @var zaiAgentsResource */
    public $agents;
    /** @var zaiExecutorResource */
    public $executor;
    /** @var zaiWorkspacesResource */
    public $workspaces;
    /** @var zaiRepositoriesResource */
    public $repositories;
    /** @var zaiSessionsResource */
    public $sessions;
    /** @var zaiMessagesResource */
    public $messages;
    /** @var zaiAgentSkillsResource */
    public $agentSkills;
    /** @var zaiSkillsResource */
    public $skills;
    /** @var zaiModelsResource */
    public $models;
    /** @var zaiMemoriesResource */
    public $memories;

    /** @var string API 根地址（含 /v8） */
    private string $baseUrl = '';
    /** @var zaiTokenProvider */
    private zaiTokenProvider $tokenProvider;
    /** @var zaiTransport */
    private zaiTransport $transport;
    /** @var array 默认请求头 */
    private array $headers = array();
    /** @var int 默认超时（秒） */
    private int $timeout = 30;
    /** @var bool 是否默认使用管理密钥（ak-） */
    private bool $admin = false;

    /**
     * 构造函数。
     *
     * @param  array $config baseUrl / tokenProvider / headers / timeout / admin / transport / handler /
     *                       logger / logFile / logBodyLimit / logContext
     * @access public
     */
    public function __construct(array $config)
    {
        $baseUrl = rtrim((string)($config['baseUrl'] ?? ''), '/');
        if($baseUrl === '') throw new zaiClientError(zaiClientError::INVALID_INPUT, 'baseUrl 不能为空');

        if(empty($config['tokenProvider']) || !$config['tokenProvider'] instanceof zaiTokenProvider)
        {
            throw new zaiClientError(zaiClientError::INVALID_INPUT, 'tokenProvider 必须是 zaiTokenProvider 实例');
        }

        /* 请求日志：可以直接注入 zaiLogger，也可以给一个日志文件路径（便于禅道侧按开关构造）。 */
        /* Request log: inject a zaiLogger, or just pass a log file path (the ZenTao side builds it from a switch). */
        $logger = $config['logger'] ?? null;
        if(!$logger instanceof zaiLogger && !empty($config['logFile']))
        {
            $logger = new zaiLogger((string)$config['logFile'], (int)($config['logBodyLimit'] ?? zaiLogger::DEFAULT_BODY_LIMIT), (string)($config['logContext'] ?? ''));
        }
        if(!$logger instanceof zaiLogger) $logger = null;

        $this->baseUrl     = $baseUrl;
        $this->tokenProvider = $config['tokenProvider'];
        $this->headers     = (array)($config['headers'] ?? array());
        $this->timeout     = (int)($config['timeout'] ?? 30);
        $this->admin       = !empty($config['admin']);
        $this->transport   = isset($config['transport']) && $config['transport'] instanceof zaiTransport
            ? $config['transport']
            : new zaiTransport($config['handler'] ?? null, $this->timeout, $logger);
        if($logger !== null) $this->transport->setLogger($logger);

        $this->agents      = new zaiAgentsResource($this);
        $this->executor    = new zaiExecutorResource($this);
        $this->workspaces  = new zaiWorkspacesResource($this);
        $this->repositories = new zaiRepositoriesResource($this);
        $this->sessions    = new zaiSessionsResource($this);
        $this->messages    = new zaiMessagesResource($this);
        $this->agentSkills = new zaiAgentSkillsResource($this);
        $this->skills      = new zaiSkillsResource($this);
        $this->models      = new zaiModelsResource($this);
        $this->memories    = new zaiMemoriesResource($this);
    }

    /**
     * 取 API 根地址。
     *
     * @access public
     * @return string
     */
    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    /**
     * 取令牌提供者。
     *
     * @access public
     * @return zaiTokenProvider
     */
    public function getTokenProvider(): zaiTokenProvider
    {
        return $this->tokenProvider;
    }

    /**
     * 取传输层。
     *
     * @access public
     * @return zaiTransport
     */
    public function getTransport(): zaiTransport
    {
        return $this->transport;
    }

    /**
     * 取请求日志记录器。
     *
     * @access public
     * @return zaiLogger|null
     */
    public function getLogger(): ?zaiLogger
    {
        return $this->transport->getLogger();
    }

    /**
     * 设置是否默认使用管理密钥。
     *
     * @param  bool $admin
     * @access public
     * @return void
     */
    public function setAdmin(bool $admin): void
    {
        $this->admin = $admin;
    }

    /**
     * 发起请求并返回解析后的结果。
     *
     * @param  string $method
     * @param  string $path
     * @param  array  $pathParams
     * @param  array  $query
     * @param  array  $body
     * @param  array  $options
     * @param  string $kind json / upload / download
     * @access public
     * @return array|string
     */
    public function request(string $method, string $path, array $pathParams = array(), array $query = array(), array $body = array(), array $options = array(), string $kind = 'json')
    {
        $query    = $this->normalizeQuery($method, $path, $query);
        $url      = $this->buildUrl($path, $pathParams, $query);
        $request  = $this->buildRequest($method, $body, $options, $kind);
        $response = $this->transport->request($method, $url, $request);

        return $this->handleResponse($response, $method, $path, $url, $kind);
    }

    /**
     * 发起 SSE 流式请求，返回事件流。
     *
     * @param  string $method
     * @param  string $path
     * @param  array  $pathParams
     * @param  array  $query
     * @param  array  $body
     * @param  array  $options
     * @access public
     * @return Generator<array>
     */
    public function stream(string $method, string $path, array $pathParams = array(), array $query = array(), array $body = array(), array $options = array()): Generator
    {
        $url     = $this->buildUrl($path, $pathParams, $query);
        $request = $this->buildRequest($method, $body, $options, 'stream');
        $request['headers']['Accept'] = 'text/event-stream';

        return $this->parseSse($this->transport->stream($method, $url, $request), $options, $method, $url);
    }

    /**
     * 拼接请求地址（含查询串）。
     *
     * @param  string $path
     * @param  array  $pathParams
     * @param  array  $query
     * @access public
     * @return string
     */
    public function buildUrl(string $path, array $pathParams = array(), array $query = array()): string
    {
        foreach($pathParams as $name => $value)
        {
            if($value === '' || $value === null) throw new zaiClientError(zaiClientError::INVALID_INPUT, "路径参数 {$name} 不能为空");
            $path = str_replace('{' . $name . '}', rawurlencode((string)$value), $path);
        }
        if(preg_match('/\{[^}]+\}/', $path, $matches)) throw new zaiClientError(zaiClientError::INVALID_INPUT, '路径参数缺失：' . $matches[0]);

        $url = $this->baseUrl . $path;
        $query = array_filter($query, function($value): bool { return $value !== null && $value !== ''; });
        if($query) $url .= (strpos($url, '?') === false ? '?' : '&') . http_build_query($query);
        return $url;
    }

    /**
     * 构造传输层请求数据。
     *
     * @param  string $method
     * @param  array  $body
     * @param  array  $options
     * @param  string $kind
     * @access private
     * @return array
     */
    private function buildRequest(string $method, array $body, array $options, string $kind): array
    {
        $useAdmin = !empty($options['admin']) || $this->admin;
        $token    = $useAdmin ? $this->tokenProvider->getAdminToken() : $this->tokenProvider->getToken();

        $headers = array_merge($this->headers, (array)($options['headers'] ?? array()));
        $headers['Authorization'] = 'Bearer ' . $token['token'];

        $request = array(
            'headers' => $headers,
            'timeout' => (int)($options['timeout'] ?? $this->timeout),
        );
        if(!empty($options['cancel'])) $request['cancel'] = $options['cancel'];

        if($kind === 'upload')
        {
            $request['multipart'] = true;
            $request['formData']  = $this->buildFormData($body);
        }
        elseif($body || in_array($method, array('POST', 'PUT', 'PATCH', 'DELETE'), true))
        {
            $request['body'] = $body ? (string)json_encode($body, JSON_UNESCAPED_UNICODE) : '{}';
            $headers['Content-Type'] = 'application/json';
        }

        $request['headers'] = $headers;
        return $request;
    }

    /**
     * 构造 multipart 表单（转换 file 字段）。
     *
     * @param  array $body
     * @access private
     * @return array
     */
    private function buildFormData(array $body): array
    {
        /* 便捷写法：把顶层 content / filename / mime_type 组装成规范要求的 file 字段。 */
        if(!isset($body['file']) && !isset($body['files']) && array_key_exists('content', $body))
        {
            $body['file'] = array(
                'filename'  => (string)($body['filename'] ?? 'blob'),
                'mime_type' => (string)($body['mime_type'] ?? 'application/octet-stream'),
                'content'   => (string)$body['content'],
            );
            unset($body['content'], $body['filename'], $body['mime_type']);
        }

        $form = array();
        foreach($body as $key => $value)
        {
            if($key === 'file' || $key === 'files')
            {
                $form[$key] = $this->normalizeFile($value);
                continue;
            }
            $form[$key] = is_scalar($value) || $value === null ? (string)$value : (string)json_encode($value, JSON_UNESCAPED_UNICODE);
        }
        return $form;
    }

    /**
     * 规范化上传文件入参：CURLFile / 本地路径 / array('content' => ..., 'filename' => ...)。
     *
     * @param  mixed $value
     * @access private
     * @return CURLFile|array
     */
    private function normalizeFile($value)
    {
        if($value instanceof CURLFile) return $value;
        if(is_string($value))
        {
            if($value === '') throw new zaiClientError(zaiClientError::INVALID_INPUT, '上传文件路径不能为空');
            return array('path' => $value, 'filename' => basename($value));
        }
        if(is_array($value))
        {
            if(array_key_exists('content', $value))
            {
                return array(
                    'filename'  => (string)($value['filename'] ?? 'blob'),
                    'mime_type' => (string)($value['mime_type'] ?? 'application/octet-stream'),
                    'content'   => (string)$value['content'],
                );
            }
            $path = (string)($value['path'] ?? $value['file'] ?? '');
            if($path === '') throw new zaiClientError(zaiClientError::INVALID_INPUT, '上传文件需要提供 content 或 path');
            return array('path' => $path, 'filename' => (string)($value['filename'] ?? basename($path)), 'mime_type' => (string)($value['mime_type'] ?? 'application/octet-stream'));
        }
        throw new zaiClientError(zaiClientError::INVALID_INPUT, '不支持的上传文件类型');
    }

    /**
     * 处理响应：映射错误码并解析结果。
     *
     * @param  array  $response
     * @param  string $method
     * @param  string $path   路径模板（用于匹配响应形状差异）
     * @param  string $url
     * @param  string $kind
     * @access private
     * @return array|string
     */
    private function handleResponse(array $response, string $method, string $path, string $url, string $kind)
    {
        $status = (int)$response['status'];
        if($status === 401 || $status === 403)
        {
            throw new zaiClientError(zaiClientError::AUTHENTICATION, 'HTTP ' . $status . '：' . $url, array(
                'status' => $status, 'body' => $response['body'], 'method' => $method, 'path' => $url, 'headers' => $response['headers'],
            ));
        }
        if($status < 200 || $status >= 300)
        {
            throw new zaiClientError(zaiClientError::HTTP, 'HTTP ' . $status . '：' . $url, array(
                'status' => $status, 'body' => $response['body'], 'method' => $method, 'path' => $url, 'headers' => $response['headers'],
            ));
        }

        if($kind === 'download') return (string)$response['body'];
        if(trim((string)$response['body']) === '') return array();

        $data = json_decode((string)$response['body'], true);
        if(json_last_error() !== JSON_ERROR_NONE)
        {
            throw new zaiClientError(zaiClientError::INVALID_RESPONSE, '响应不是合法 JSON：' . $url, array(
                'status' => $status, 'body' => $response['body'], 'method' => $method, 'path' => $url, 'headers' => $response['headers'],
            ));
        }

        if(!is_array($data)) return array('data' => $data);

        /* 归一化：服务端返回裸数组或裸对象时补成规范声明的对象字段（与参考实现的处理方式一致）。 */
        $normalizeKey = self::RESPONSE_NORMALIZE[$method . ' ' . $path] ?? '';
        if($normalizeKey !== '' && !array_key_exists($normalizeKey, $data))
        {
            $data = array($normalizeKey => $data);
        }
        return $data;
    }

    /**
     * 查询参数规范化。
     *
     * `all` 是 openapi 声明的查询参数（枚举 "true" / "1"，由服务端实现：带上后额外返回历史模型并补 status）。
     * 参考实现把它封装为字符串参数（布尔属类型错误）；本 SDK 保留字符串语义，
     * 同时额外容忍布尔与整数并规范化为字符串，其余非法值提前报 invalid-input：
     *   true  → 'true'，1 → '1'，false / 0 / '' → 不传该参数。
     *
     * @param  string $method
     * @param  string $path
     * @param  array  $query
     * @access private
     * @return array
     */
    private function normalizeQuery(string $method, string $path, array $query): array
    {
        if($path === '/models' && array_key_exists('all', $query)) $query['all'] = $this->normalizeAllFlag($query['all']);
        return $query;
    }

    /**
     * 规范化 models.list 的 all 参数。
     *
     * @param  mixed $value
     * @access private
     * @return string 空字符串表示不传该参数
     */
    private function normalizeAllFlag($value): string
    {
        if(is_bool($value)) return $value ? 'true' : '';
        if(is_int($value))
        {
            if($value === 1) return '1';
            if($value === 0) return '';
            throw new zaiClientError(zaiClientError::INVALID_INPUT, 'all 只接受字符串 "true" 或 "1"（收到整数 ' . $value . '）');
        }
        if(is_string($value))
        {
            $flag = trim($value);
            if($flag === '' || $flag === '0' || strtolower($flag) === 'false') return '';
            if($flag === 'true' || $flag === '1') return $flag;
            throw new zaiClientError(zaiClientError::INVALID_INPUT, 'all 只接受字符串 "true" 或 "1"（收到 "' . $flag . '"）');
        }
        throw new zaiClientError(zaiClientError::INVALID_INPUT, 'all 只接受字符串 "true" 或 "1"');
    }

    /**
     * 解析 SSE 数据流。
     *
     * @param  iterable $chunks
     * @param  array    $options
     * @param  string   $method
     * @param  string   $url
     * @access private
     * @return Generator<array>
     */
    private function parseSse(iterable $chunks, array $options, string $method, string $url): Generator
    {
        $buffer = '';
        $event  = '';
        $id     = null;
        $data   = array();
        $done   = false;
        $limit  = $this->transport->getBufferLimit();

        foreach($chunks as $chunk)
        {
            if(!empty($options['cancel']) && call_user_func($options['cancel']) === true)
            {
                throw new zaiClientError(zaiClientError::ABORTED, '流式请求已被取消', array('method' => $method, 'path' => $url));
            }

            $buffer .= (string)$chunk;
            if(strlen($buffer) > $limit)
            {
                throw new zaiClientError(zaiClientError::INVALID_RESPONSE, 'SSE 解析缓冲超过 ' . $limit . ' 字节：' . $url, array('method' => $method, 'path' => $url));
            }

            while(($position = strpos($buffer, "\n")) !== false)
            {
                $line   = rtrim(substr($buffer, 0, $position), "\r");
                $buffer = substr($buffer, $position + 1);

                if($line === '')
                {
                    if($data)
                    {
                        $raw  = implode("\n", $data);
                        $data = array();
                        if(trim($raw) === '[DONE]')
                        {
                            $done = true;
                            yield array('type' => 'done');
                            return;
                        }
                        $decoded = json_decode($raw, true);
                        if(json_last_error() !== JSON_ERROR_NONE)
                        {
                            throw new zaiClientError(zaiClientError::INVALID_RESPONSE, 'SSE data 不是合法 JSON：' . $url, array('body' => $raw, 'method' => $method, 'path' => $url));
                        }
                        yield array(
                            'type'    => 'data',
                            'event'   => $event !== '' ? $event : 'message',
                            'id'      => $id,
                            'rawData' => $raw,
                            'data'    => $decoded,
                        );
                    }
                    $event = '';
                    $id    = null;
                    continue;
                }

                if(strpos($line, ':') === false) continue;
                list($field, $value) = explode(':', $line, 2);
                $value = ltrim($value, ' ');
                if($field === 'data')       $data[] = $value;
                elseif($field === 'event')  $event  = $value;
                elseif($field === 'id')     $id     = $value;
            }
        }

        if(!$done)
        {
            throw new zaiClientError(zaiClientError::INVALID_RESPONSE, 'SSE 流未收到 [DONE] 就结束：' . $url, array('method' => $method, 'path' => $url));
        }
    }
}
