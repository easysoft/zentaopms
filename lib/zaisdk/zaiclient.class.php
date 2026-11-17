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
    /** @var mixed 当前协议档案的 Agent 资源 */
    public $agents;
    /** @var mixed 1.3 执行器资源 */
    public $executor;
    /** @var mixed 1.3 工作区资源 */
    public $workspaces;
    /** @var mixed 1.3 仓库资源 */
    public $repositories;
    /** @var mixed 当前协议档案的会话资源 */
    public $sessions;
    /** @var mixed 当前协议档案的消息资源 */
    public $messages;
    /** @var mixed 当前协议档案的 Agent 技能挂载资源 */
    public $agentSkills;
    /** @var mixed 当前协议档案的技能资源 */
    public $skills;
    /** @var mixed 1.3 为 models，1.4 为 settings.models 兼容别名 */
    public $models;
    /** @var mixed 当前协议档案的记忆资源 */
    public $memories;
    /** @var mixed 1.4 当前用户资源 */
    public $me;
    /** @var mixed 1.4 Chat 资源 */
    public $chat;
    /** @var mixed 1.4 Coding 资源 */
    public $coding;
    /** @var mixed 1.4 QA 资源 */
    public $qa;
    /** @var mixed 1.4 文件提取资源 */
    public $files;
    /** @var mixed 1.4 应用设置资源 */
    public $settings;
    /** @var mixed 1.4 兼容别名，指向 settings.models */
    public $channels;
    /** @var mixed 1.4 兼容别名，指向 settings.signingSecret */
    public $signingSecret;
    /** @var mixed 1.4 兼容别名，指向 me */
    public $quota;

    /** @var string API 根地址（含 /v8 或 /v1/zai） */
    private string $baseUrl = '';
    /** @var zaiApiProfile */
    private zaiApiProfile $profile;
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
     * @param  array $config baseUrl / profile / tokenProvider / headers / timeout / admin / transport / handler /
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

        $this->profile = zaiApiProfile::fromConfig($config);
        $expectedPath = $this->profile->getBasePath();
        $otherPath    = $this->profile->isV1() ? '/v8' : '/v1/zai';
        if(substr($baseUrl, -strlen($otherPath)) === $otherPath)
        {
            throw new zaiClientError(zaiClientError::INVALID_INPUT, "baseUrl 与协议档案 {$this->profile->getName()} 不一致");
        }
        if(substr($baseUrl, -strlen($expectedPath)) !== $expectedPath)
        {
            throw new zaiClientError(zaiClientError::INVALID_INPUT, "baseUrl 必须以 {$expectedPath} 结尾");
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

        $resourcesClass = $this->profile->getResourcesClass();
        $resourcesClass::attach($this);

        if($this->profile->isV1())
        {
            $this->models = $this->settings->models;
            $this->quota  = $this->me;
        }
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
     * 取协议档案。
     *
     * @access public
     * @return zaiApiProfile
     */
    public function getProfile(): zaiApiProfile
    {
        return $this->profile;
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
    public function stream(string $method, string $path, array $pathParams = array(), array $query = array(), array $body = array(), array $options = array(), bool $requireDone = true): Generator
    {
        $url     = $this->buildUrl($path, $pathParams, $query);
        $request = $this->buildRequest($method, $body, $options, 'stream');
        $request['headers']['Accept'] = 'text/event-stream';

        $options['requireDone'] = $requireDone;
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
        $useAdmin = array_key_exists('admin', $options) ? !empty($options['admin']) : $this->admin;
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
        elseif($kind === 'binary-upload')
        {
            $request['body'] = (string)($body['content'] ?? '');
            $headers['Content-Type'] = 'application/octet-stream';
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
            if($key === 'file' || $key === 'files' || $key === 'bundle')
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
        $normalizeTable = $this->profile->isV1() ? zaiResources14::RESPONSE_NORMALIZE : zaiResources::RESPONSE_NORMALIZE;
        $normalizeKey = $normalizeTable[$method . ' ' . $path] ?? '';
        if($normalizeKey !== '' && !array_key_exists($normalizeKey, $data))
        {
            $data = array($normalizeKey => $data);
        }
        if($this->profile->isV1() && $path === '/models') $data = zaiNormalizer::models($data);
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
        if(!$this->profile->isV1() && $path === '/models' && array_key_exists('all', $query)) $query['all'] = $this->normalizeAllFlag($query['all']);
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
        $requireDone = !isset($options['requireDone']) || (bool)$options['requireDone'];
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
                        $decoded = $this->decodeSseData($raw, $event, $id, $method, $url);
                        yield $decoded;
                        if($decoded['type'] === 'done') return;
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

        if(trim($buffer) !== '')
        {
            list($field, $value) = array_pad(explode(':', $buffer, 2), 2, '');
            $value = ltrim($value, ' ');
            if($field === 'data')      $data[] = $value;
            elseif($field === 'event') $event = $value;
            elseif($field === 'id')    $id = $value;
        }
        if($data)
        {
            $raw = implode("\n", $data);
            $decoded = $this->decodeSseData($raw, $event, $id, $method, $url);
            yield $decoded;
            if($decoded['type'] === 'done') return;
        }

        if($requireDone)
        {
            throw new zaiClientError(zaiClientError::INVALID_RESPONSE, 'SSE 流未收到 [DONE] 就结束：' . $url, array('method' => $method, 'path' => $url));
        }
    }

    /**
     * 解析一个 SSE data 事件。
     *
     * @param  string      $raw
     * @param  string      $event
     * @param  string|null $id
     * @param  string      $method
     * @param  string      $url
     * @access private
     * @return array
     */
    private function decodeSseData(string $raw, string $event, ?string $id, string $method, string $url): array
    {
        if(trim($raw) === '[DONE]') return array('type' => 'done');

        $decoded = json_decode($raw, true);
        if(json_last_error() !== JSON_ERROR_NONE)
        {
            throw new zaiClientError(zaiClientError::INVALID_RESPONSE, 'SSE data 不是合法 JSON：' . $url, array('body' => $raw, 'method' => $method, 'path' => $url));
        }
        return array(
            'type'    => 'data',
            'event'   => $event !== '' ? $event : 'message',
            'id'      => $id,
            'rawData' => $raw,
            'data'    => $decoded,
        );
    }
}
