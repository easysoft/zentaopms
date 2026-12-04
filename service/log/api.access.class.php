<?php
/**
 * API 请求访问日志。
 */
class apiAccessLog
{
    private const TOPIC = 'api_access';
    private const MAX_BODY_BYTES = 32768;
    private const MAX_BODY_ITEMS = 100;
    private const MAX_BODY_FIELD_BYTES = 4096;
    private const MAX_BODY_DEPTH = 8;

    private object $app;
    private float $startedAt;
    private string $requestID;
    private array $request;
    private bool $finished = false;

    /**
     * 构造 API 访问日志记录器。
     *
     * @param  object $app
     * @param  float  $startedAt
     * @param  string $requestID
     * @param  array  $request
     * @access public
     * @return void
     */
    public function __construct(object $app, float $startedAt, string $requestID, array $request = array())
    {
        $this->app       = $app;
        $this->startedAt = $startedAt;
        $this->requestID = $requestID;
        $this->request   = array_merge(array(
            'rawBody'       => '',
            'contentType'   => '',
            'contentLength' => 0,
            'method'        => '',
            'userAgent'     => '',
            'remoteAddr'    => '',
            'forwardedFor'  => '',
            'post'          => array(),
            'files'         => array(),
        ), $request);
    }

    /**
     * 判断是否启用 API 访问日志。
     *
     * @param  object $app
     * @access public
     * @return bool
     */
    public static function enabled(object $app): bool
    {
        return isset($app->config->debug) && (int)$app->config->debug > 1;
    }

    /**
     * 获取或生成请求 ID。
     *
     * @param  object $app
     * @access public
     * @return string
     */
    public static function requestID(object $app): string
    {
        $requestID = trim((string)($app->requestID ?? ''));
        if(!preg_match('/^[A-Za-z0-9][A-Za-z0-9._:-]{0,127}$/', $requestID))
        {
            try
            {
                $requestID = 'api-' . bin2hex(random_bytes(12));
            }
            catch(Throwable $e)
            {
                $requestID = 'api-' . md5(uniqid('', true));
            }
        }

        $app->requestID = $requestID;
        if(!headers_sent())
        {
            header('X-Zin-Request-ID: ' . $requestID);
            header('Access-Control-Expose-Headers: X-Zin-Request-ID');
        }
        return $requestID;
    }

    /**
     * 在请求结束时写入访问日志。
     *
     * @access public
     * @return void
     */
    public function finish(): void
    {
        if($this->finished) return;
        $this->finished = true;

        try
        {
            $statusCode = function_exists('http_response_code') ? (int)http_response_code() : 0;
            if($statusCode < 100 || $statusCode > 599) $statusCode = 200;
            $durationMs = max(0, (int)round((microtime(true) - $this->startedAt) * 1000));
            $event      = $this->buildEvent($statusCode, $durationMs);
            $this->app->service('log')->send($event['message'], $event['options']);
        }
        catch(Throwable $e)
        {
            error_log('API access log failed: ' . get_class($e) . ': ' . $e->getMessage());
        }
    }

    /**
     * 构造一条待写入的访问日志事件。
     *
     * @param  int $statusCode
     * @param  int $durationMs
     * @access public
     * @return array
     */
    public function buildEvent(int $statusCode, int $durationMs): array
    {
        $method  = strtoupper((string)$this->request['method']);
        $method  = preg_match('/^[A-Z]+$/', $method) ? $method : 'UNKNOWN';
        $route   = $this->route();
        $apiVersion = (string)($this->app->apiVersion ?? '');
        if($apiVersion === '') $apiVersion = 'legacy';

        $fields = array(
            'apiVersion'   => $apiVersion,
            'httpMethod'   => $method,
            'route'        => $route,
            'uri'          => $route,
            'entry'        => (string)($this->app->entry ?? ''),
            'action'       => (string)($this->app->action ?? ''),
            'module'       => $this->moduleName(),
            'method'       => $this->methodName(),
            'account'      => (string)($this->app->user->account ?? ''),
            'remoteAddr'   => substr((string)$this->request['remoteAddr'], 0, 128),
            'forwardedFor' => logRedact::truncate((string)$this->request['forwardedFor'], 512),
            'userAgent'    => logRedact::truncate((string)$this->request['userAgent'], 512),
            'contentType'  => logRedact::truncate((string)$this->request['contentType'], 255),
            'requestBytes' => max(strlen((string)$this->request['rawBody']), max(0, (int)$this->request['contentLength'])),
        );

        $body = $this->sanitizeRequestBody();
        if($body['data'] !== null) $fields['requestBody'] = $body['data'];
        if($body['omitted'] !== '') $fields['bodyOmitted'] = $body['omitted'];
        if($body['fileContentsOmitted']) $fields['fileContentsOmitted'] = true;

        $level = 'debug';
        if($statusCode >= 500) $level = 'error';
        elseif($statusCode >= 400) $level = 'warning';

        return array(
            'message' => $method . ' ' . $route . ' ' . $statusCode,
            'options' => array(
                'topic'      => self::TOPIC,
                'level'      => $level,
                'requestID'  => $this->requestID,
                'durationMs' => max(0, $durationMs),
                'statusCode' => $statusCode,
                'fields'     => $fields,
            ),
        );
    }

    /**
     * 获取不包含查询参数的请求路径。
     *
     * @access private
     * @return string
     */
    private function route(): string
    {
        $route = (string)($this->app->path ?? '');
        if($route === '')
        {
            $route = (string)parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
        }
        $route = preg_replace('/[\x00-\x1F\x7F]+/', '', $route);
        if($route === '' || $route[0] !== '/') $route = '/' . ltrim($route, '/');
        return logRedact::truncate($route, 1024);
    }

    /**
     * 获取当前请求模块。
     *
     * @access private
     * @return string
     */
    private function moduleName(): string
    {
        try
        {
            return method_exists($this->app, 'getModuleName') ? (string)$this->app->getModuleName() : '';
        }
        catch(Throwable $e)
        {
            return '';
        }
    }

    /**
     * 获取当前请求方法。
     *
     * @access private
     * @return string
     */
    private function methodName(): string
    {
        try
        {
            return method_exists($this->app, 'getMethodName') ? (string)$this->app->getMethodName() : '';
        }
        catch(Throwable $e)
        {
            return '';
        }
    }

    /**
     * 解析并脱敏请求体。
     *
     * @access private
     * @return array
     */
    private function sanitizeRequestBody(): array
    {
        $rawBody       = (string)$this->request['rawBody'];
        $contentType   = strtolower(trim(explode(';', (string)$this->request['contentType'], 2)[0]));
        $method        = strtoupper((string)$this->request['method']);
        $post          = is_array($this->request['post']) ? $this->request['post'] : array();
        $files         = is_array($this->request['files']) ? $this->request['files'] : array();
        $contentLength = max(0, (int)$this->request['contentLength']);
        $requestBytes  = max(strlen($rawBody), $contentLength);

        if($rawBody === '' && !$post && !$files) return $this->bodyResult(null, '');
        if(in_array($method, array('GET', 'HEAD'), true)) return $this->bodyResult(null, '');

        if(str_contains($contentType, 'multipart/form-data'))
        {
            $data = array();
            if($post) $data['fields'] = logRedact::redactMap($post, self::MAX_BODY_ITEMS, self::MAX_BODY_FIELD_BYTES, true, 0, self::MAX_BODY_DEPTH);
            if($files)
            {
                $metadata = $this->fileMetadata($files);
                if($metadata) $data['files'] = $metadata;
            }
            return $this->bodyResult($data ?: null, '', !empty($files));
        }

        if($requestBytes > self::MAX_BODY_BYTES) return $this->bodyResult(null, 'too_large');

        $jsonLike = str_contains($contentType, 'json') || str_starts_with(ltrim($rawBody), '{') || str_starts_with(ltrim($rawBody), '[');
        if($jsonLike)
        {
            $decoded = json_decode($rawBody, true, 64);
            if(json_last_error() !== JSON_ERROR_NONE) return $this->bodyResult(null, 'invalid_json');
            if(!is_array($decoded)) $decoded = array('value' => $decoded);
            return $this->bodyResult(logRedact::redactMap($decoded, self::MAX_BODY_ITEMS, self::MAX_BODY_FIELD_BYTES, true, 0, self::MAX_BODY_DEPTH), '');
        }

        if(str_contains($contentType, 'application/x-www-form-urlencoded') || ($post && $rawBody === ''))
        {
            $decoded = $post;
            if($rawBody !== '') parse_str($rawBody, $decoded);
            return $this->bodyResult(logRedact::redactMap($decoded, self::MAX_BODY_ITEMS, self::MAX_BODY_FIELD_BYTES, true, 0, self::MAX_BODY_DEPTH), '');
        }

        return $this->bodyResult(null, 'unsupported_content_type');
    }

    /**
     * 构造请求体解析结果。
     *
     * @param  mixed  $data
     * @param  string $omitted
     * @param  bool   $fileContentsOmitted
     * @access private
     * @return array
     */
    private function bodyResult(mixed $data, string $omitted, bool $fileContentsOmitted = false): array
    {
        return array('data' => $data, 'omitted' => $omitted, 'fileContentsOmitted' => $fileContentsOmitted);
    }

    /**
     * 提取上传文件元数据并移除临时路径和文件内容。
     *
     * @param  array $files
     * @access private
     * @return array
     */
    private function fileMetadata(array $files): array
    {
        $metadata = array();
        foreach($files as $field => $info)
        {
            if(!is_array($info)) continue;
            if(!array_key_exists('name', $info))
            {
                $nested = $this->fileMetadata($info);
                if($nested) $metadata[$field] = $nested;
                continue;
            }
            $metadata[$field] = $this->normalizeFileSpec($info);
        }
        return logRedact::redactMap($metadata, self::MAX_BODY_ITEMS, self::MAX_BODY_FIELD_BYTES, true, 0, self::MAX_BODY_DEPTH);
    }

    /**
     * 规范化单个上传文件结构。
     *
     * @param  array $info
     * @access private
     * @return array
     */
    private function normalizeFileSpec(array $info): array
    {
        if(!is_array($info['name'] ?? null))
        {
            return array(
                'name'  => (string)($info['name'] ?? ''),
                'type'  => (string)($info['type'] ?? ''),
                'size'  => (int)($info['size'] ?? 0),
                'error' => (int)($info['error'] ?? 0),
            );
        }

        $result = array();
        foreach($info['name'] as $index => $name)
        {
            if(is_array($name))
            {
                $nested = array();
                foreach(array('name', 'type', 'tmp_name', 'error', 'size') as $key)
                {
                    if(isset($info[$key][$index]) && is_array($info[$key][$index])) $nested[$key] = $info[$key][$index];
                }
                $result[$index] = $this->normalizeFileSpec($nested);
                continue;
            }
            $result[$index] = array(
                'name'  => (string)$name,
                'type'  => (string)($info['type'][$index] ?? ''),
                'size'  => (int)($info['size'][$index] ?? 0),
                'error' => (int)($info['error'][$index] ?? 0),
            );
        }
        return $result;
    }
}
