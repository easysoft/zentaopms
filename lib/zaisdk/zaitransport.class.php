<?php
declare(strict_types=1);
/**
 * The zaiTransport class file of ZenTaoPMS.
 *
 * ZAI SDK 的 HTTP 传输层：基于 curl，支持 JSON、multipart、二进制与 SSE 流式；
 * 构造函数可注入 handler（`callable`），用于测试时断言请求形状而无需真实网络。
 *
 * handler 约定：
 *   function(string $method, string $url, array $request): array
 *   返回 array('status' => int, 'headers' => array, 'body' => string)
 *
 * @package zaisdk
 */
class zaiTransport
{
    /** @var callable|null 注入的传输实现（测试用） */
    private $handler = null;
    /** @var int 默认超时（秒） */
    private int $timeout = 30;
    /** @var int SSE 解析缓冲上限（字节） */
    private int $bufferLimit = 1048576;
    /** @var zaiLogger|null 请求日志记录器，为空时不记录 */
    private ?zaiLogger $logger = null;

    /**
     * 构造函数。
     *
     * @param  callable|null $handler 自定义传输实现
     * @param  int           $timeout 默认超时（秒）
     * @param  zaiLogger|null $logger 请求日志记录器
     * @access public
     */
    public function __construct(?callable $handler = null, int $timeout = 30, ?zaiLogger $logger = null)
    {
        $this->handler = $handler;
        $this->timeout = $timeout > 0 ? $timeout : 30;
        $this->logger  = $logger;
    }

    /**
     * 设置请求日志记录器。
     *
     * @param  zaiLogger|null $logger
     * @access public
     * @return void
     */
    public function setLogger(?zaiLogger $logger): void
    {
        $this->logger = $logger;
    }

    /**
     * 取请求日志记录器。
     *
     * @access public
     * @return zaiLogger|null
     */
    public function getLogger(): ?zaiLogger
    {
        return $this->logger;
    }

    /**
     * 取 SSE 缓冲上限。
     *
     * @access public
     * @return int
     */
    public function getBufferLimit(): int
    {
        return $this->bufferLimit;
    }

    /**
     * 设置 SSE 缓冲上限（测试用）。
     *
     * @param  int $limit
     * @access public
     * @return void
     */
    public function setBufferLimit(int $limit): void
    {
        if($limit > 0) $this->bufferLimit = $limit;
    }

    /**
     * 发起一次普通请求。
     *
     * @param  string $method
     * @param  string $url
     * @param  array  $request headers / body / formData / multipart / timeout / cancel
     * @access public
     * @return array array('status' => int, 'headers' => array, 'body' => string)
     */
    public function request(string $method, string $url, array $request): array
    {
        if($this->logger === null) return $this->sendRequest($method, $url, $request);

        $started = microtime(true);
        try
        {
            $response = $this->sendRequest($method, $url, $request);
        }
        catch(Throwable $error)
        {
            $this->logger->log($method, $url, $request, null, $this->errorMessage($error), microtime(true) - $started);
            throw $error;
        }

        $this->logger->log($method, $url, $request, $response, '', microtime(true) - $started);
        return $response;
    }

    /**
     * 发起一次普通请求（不含日志）。
     *
     * @param  string $method
     * @param  string $url
     * @param  array  $request
     * @access private
     * @return array
     */
    private function sendRequest(string $method, string $url, array $request): array
    {
        $this->assertActive($request);
        if($this->handler !== null) return $this->invokeHandler($method, $url, $request);

        $tempFiles = array();
        $ch = $this->createHandle($method, $url, $request, $tempFiles);
        $headers = array();
        curl_setopt($ch, CURLOPT_HEADERFUNCTION, function($ch, string $line) use (&$headers): int {
            return $this->collectHeader($headers, $line);
        });

        $body   = curl_exec($ch);
        $errno  = curl_errno($ch);
        $error  = curl_error($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        /*
         * TODO【zaisdk-请求传输-curl句柄释放】
         * 现状：sendRequest() 在请求结束后直接调用 curl_close($ch) 释放句柄；PHP 8.0 起该调用已无实际效果，PHP 8.5 起会触发 Deprecated 告警。
         * 设计（伪代码）：
         *   if(PHP_VERSION_ID < 80000)
         *   {
         *       curl_close($ch);                                  // PHP 5.x/7.x：保持现有行为，显式释放 curl 资源
         *   }
         *   else
         *   {
         *       unset($ch);                                       // PHP 8.0 及以上（含 8.5）：curl_close 已无效且弃用，改用 unset 释放句柄
         *   }
         * 备注：
         *   - 对齐项目中已有实现：module/common/model.php 与 module/webhook/model.php 均按 PHP_VERSION_ID < 80000 分支处理。
         *   - 项目最低支持 PHP 5.6，PHP_VERSION_ID 常量自 PHP 5.2.7 起可用，无需额外兼容。
         */
        curl_close($ch);
        $this->cleanup($tempFiles);

        if($errno) throw $this->curlError($errno, $error, $method, $url);

        return array('status' => $status, 'headers' => $headers, 'body' => $body === false ? '' : (string)$body);
    }

    /**
     * 发起一次 SSE 流式请求，逐段产出原始数据（未解析事件）。
     *
     * @param  string $method
     * @param  string $url
     * @param  array  $request
     * @access public
     * @return Generator<string>
     */
    public function stream(string $method, string $url, array $request): Generator
    {
        if($this->logger === null)
        {
            yield from $this->sendStream($method, $url, $request);
            return;
        }

        $started = microtime(true);
        $buffer  = '';
        $logged  = false;
        try
        {
            foreach($this->sendStream($method, $url, $request) as $chunk)
            {
                $buffer .= (string)$chunk;
                yield $chunk;
            }
        }
        catch(Throwable $error)
        {
            $logged = true;
            $this->logger->log($method, $url, $request, array('body' => $buffer), $this->errorMessage($error), microtime(true) - $started);
            throw $error;
        }
        finally
        {
            /* 调用方在 [DONE] 处停下来时生成器会被销毁，这里同样要落日志。 */
            /* The consumer may stop at [DONE] and destroy the generator, log it here as well. */
            if(!$logged) $this->logger->log($method, $url, $request, array('body' => $buffer), '', microtime(true) - $started);
        }
    }

    /**
     * 发起一次 SSE 流式请求（不含日志），逐段产出原始数据。
     *
     * @param  string $method
     * @param  string $url
     * @param  array  $request
     * @access private
     * @return Generator<string>
     */
    private function sendStream(string $method, string $url, array $request): Generator
    {
        $this->assertActive($request);
        if($this->handler !== null)
        {
            $response = $this->invokeHandler($method, $url, $request + array('stream' => true));
            $this->assertStatus($response, $method, $url);
            if(isset($response['chunks']) && is_array($response['chunks']))
            {
                foreach($response['chunks'] as $chunk) yield (string)$chunk;
                return;
            }
            if($response['body'] !== '') yield (string)$response['body'];
            return;
        }

        $tempFiles = array();
        $ch        = $this->createHandle($method, $url, $request, $tempFiles);
        $queue     = array();
        $headers   = array();
        $status    = 0;
        $errorMode = false;
        $errorBody = '';
        $deadline  = microtime(true) + (int)($request['timeout'] ?? $this->timeout);

        curl_setopt($ch, CURLOPT_WRITEFUNCTION, function($ch, string $chunk) use (&$queue): int {
            $queue[] = $chunk;
            return strlen($chunk);
        });
        curl_setopt($ch, CURLOPT_HEADERFUNCTION, function($ch, string $line) use (&$headers, &$status): int {
            if(preg_match('#^HTTP/\S+\s+(\d{3})#', $line, $matches)) $status = (int)$matches[1];
            return $this->collectHeader($headers, $line);
        });

        $multi = curl_multi_init();
        curl_multi_add_handle($multi, $ch);
        $running = null;

        try
        {
            do
            {
                $this->assertActive($request);
                if(microtime(true) > $deadline) throw new zaiClientError(zaiClientError::ABORTED, '请求超时：' . $url, array('method' => $method, 'path' => $url));

                curl_multi_exec($multi, $running);

                while($queue)
                {
                    $chunk = (string)array_shift($queue);
                    if($status >= 400)
                    {
                        $errorMode  = true;
                        $errorBody .= $chunk;
                        continue;
                    }
                    yield $chunk;
                }

                if($running) curl_multi_select($multi, 0.2);
            }
            while($running);
        }
        finally
        {
            $errno = curl_errno($ch);
            curl_multi_remove_handle($multi, $ch);
            curl_multi_close($multi);
            /*
             * TODO【zaisdk-流式请求传输-curl句柄释放】
             * 现状：sendStream() 的 finally 块在移除多路句柄后直接调用 curl_close($ch)；PHP 8.0 起该调用已无实际效果，PHP 8.5 起会触发 Deprecated 告警。
             * 设计（伪代码）：
             *   if(PHP_VERSION_ID < 80000)
             *   {
             *       curl_close($ch);                                  // PHP 5.x/7.x：保持现有行为，显式释放 curl 资源
             *   }
             *   else
             *   {
             *       unset($ch);                                       // PHP 8.0 及以上（含 8.5）：curl_close 已无效且弃用，改用 unset 释放句柄
             *   }
             * 备注：
             *   - 与 sendRequest() 中同一问题同批修复，保持两处释放策略一致。
             *   - curl_multi_close() 本身在 PHP 8.0 起也不再是必需的，但不在本次修复范围内，保持现有行为。
             */
            curl_close($ch);
            $this->cleanup($tempFiles);
            if($errno && !$errorMode) throw $this->curlError($errno, '', $method, $url);
        }

        if($status >= 400) throw $this->statusError($status, $errorBody, $method, $url, $headers);
    }

    /**
     * 构造 curl 句柄。
     *
     * @param  string $method
     * @param  string $url
     * @param  array  $request
     * @param  array  $tempFiles
     * @access private
     * @return CurlHandle
     */
    private function createHandle(string $method, string $url, array $request, array &$tempFiles)
    {
        $timeout = (int)($request['timeout'] ?? $this->timeout);
        $ch      = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, max(1, $timeout));
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, max(1, $timeout));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $this->headerLines($request));

        if(!empty($request['multipart']))
        {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $this->buildFormData((array)($request['formData'] ?? array()), $tempFiles));
        }
        elseif(array_key_exists('body', $request) && $request['body'] !== null && $request['body'] !== '')
        {
            curl_setopt($ch, CURLOPT_POSTFIELDS, (string)$request['body']);
        }

        return $ch;
    }

    /**
     * 请求头行（含默认 User-Agent）。
     *
     * @param  array $request
     * @access private
     * @return array
     */
    private function headerLines(array $request): array
    {
        $version = class_exists('zaiSdk') ? zaiSdk::VERSION : '1.0.0';
        $lines   = array('User-Agent: zaisdk/' . $version);
        foreach((array)($request['headers'] ?? array()) as $name => $value)
        {
            $lines[] = $name . ': ' . $value;
        }
        return $lines;
    }

    /**
     * 收集响应头（小写键，同名合并）。
     *
     * @param  array  $headers
     * @param  string $line
     * @access private
     * @return int
     */
    private function collectHeader(array &$headers, string $line): int
    {
        $length  = strlen($line);
        $trimmed = trim($line);
        if($trimmed === '' || strpos($trimmed, ':') === false) return $length;

        list($name, $value) = explode(':', $trimmed, 2);
        $key   = strtolower(trim($name));
        $value = trim($value);
        $headers[$key] = isset($headers[$key]) ? $headers[$key] . ', ' . $value : $value;
        return $length;
    }

    /**
     * 构造 multipart 表单数据，内存内容写成临时文件后用 CURLFile 发送。
     *
     * @param  array $formData
     * @param  array $tempFiles
     * @access private
     * @return array
     */
    private function buildFormData(array $formData, array &$tempFiles): array
    {
        $fields = array();
        foreach($formData as $name => $value)
        {
            if($value instanceof CURLFile)
            {
                $fields[$name] = $value;
                continue;
            }
            if(is_string($value) && self::isUploadFile($value))
            {
                $fields[$name] = new CURLFile($value);
                continue;
            }
            if(is_array($value))
            {
                $filename = (string)($value['filename'] ?? 'blob');
                $mimeType = (string)($value['mime_type'] ?? 'application/octet-stream');
                $path     = (string)($value['path'] ?? $value['file'] ?? '');
                if($path !== '' && is_file($path))
                {
                    $fields[$name] = new CURLFile($path, $mimeType, $filename);
                    continue;
                }
                $content = (string)($value['content'] ?? '');
                $temp    = tempnam(sys_get_temp_dir(), 'zaisdk');
                if($temp === false) throw new zaiClientError(zaiClientError::INVALID_INPUT, '无法创建临时文件用于上传');
                file_put_contents($temp, $content);
                $tempFiles[] = $temp;
                $fields[$name] = new CURLFile($temp, $mimeType, $filename);
                continue;
            }
            $fields[$name] = (string)$value;
        }
        return $fields;
    }

    /**
     * 判断字符串是否应作为上传文件处理：只接受绝对路径。
     * 相对路径（如上传接口的 path 参数）不会因为当前工作目录下恰好存在同名文件而被误判成文件。
     * Check whether a string should be sent as an upload file. Only absolute paths are accepted, so a
     * plain form field such as the upload path parameter is never mistaken for a file when the working
     * directory happens to contain a file with the same relative path.
     *
     * @param  string $path 字段值。Field value.
     * @access public
     * @return bool
     */
    public static function isUploadFile(string $path): bool
    {
        if($path === '' || !is_file($path)) return false;

        return str_starts_with($path, '/') || preg_match('#^[A-Za-z]:[\\\\/]#', $path) === 1 || str_starts_with($path, '\\\\');
    }

    /**
     * 清理临时文件。
     *
     * @param  array $tempFiles
     * @access private
     * @return void
     */
    private function cleanup(array $tempFiles): void
    {
        foreach($tempFiles as $file)
        {
            if(is_file($file)) @unlink($file);
        }
    }

    /**
     * 调用注入的 handler。
     *
     * @param  string $method
     * @param  string $url
     * @param  array  $request
     * @access private
     * @return array
     */
    private function invokeHandler(string $method, string $url, array $request): array
    {
        $result = call_user_func($this->handler, $method, $url, $request);
        if(!is_array($result) || !isset($result['status'])) throw new zaiClientError(zaiClientError::NETWORK, '传输 handler 返回值不合法');
        return array(
            'status'  => (int)$result['status'],
            'headers' => (array)($result['headers'] ?? array()),
            'body'    => (string)($result['body'] ?? ''),
            'chunks'  => isset($result['chunks']) ? (array)$result['chunks'] : null,
        );
    }

    /**
     * 取消检查。
     *
     * @param  array $request
     * @access private
     * @return void
     */
    private function assertActive(array $request): void
    {
        if(!empty($request['cancel']) && call_user_func($request['cancel']) === true)
        {
            throw new zaiClientError(zaiClientError::ABORTED, '请求已被取消');
        }
    }

    /**
     * 异常 → 日志里的错误信息：带上错误码与响应体，便于对着日志定位原因。
     *
     * @param  Throwable $error
     * @access private
     * @return string
     */
    private function errorMessage(Throwable $error): string
    {
        $message = $error->getMessage();
        if($error instanceof zaiClientError)
        {
            $message = $error->getErrorCode() . ': ' . $message;
            if(!empty($error->body)) $message .= ' | ' . $error->body;
        }
        else
        {
            $message = get_class($error) . ': ' . $message;
        }

        return $message;
    }

    /**
     * curl 错误 → SDK 错误。
     *
     * @param  int    $errno
     * @param  string $error
     * @param  string $method
     * @param  string $url
     * @access private
     * @return zaiClientError
     */
    private function curlError(int $errno, string $error, string $method, string $url): zaiClientError
    {
        $aborted = in_array($errno, array(CURLE_OPERATION_TIMEDOUT, CURLE_ABORTED_BY_CALLBACK), true);
        return new zaiClientError(
            $aborted ? zaiClientError::ABORTED : zaiClientError::NETWORK,
            ($aborted ? '请求超时或被取消：' : '请求失败：') . ($error !== '' ? $error : 'curl errno ' . $errno),
            array('method' => $method, 'path' => $url)
        );
    }

    /**
     * HTTP 状态码 → SDK 错误。
     *
     * @param  int    $status
     * @param  string $body
     * @param  string $method
     * @param  string $url
     * @param  array  $headers
     * @access private
     * @return zaiClientError
     */
    private function statusError(int $status, string $body, string $method, string $url, array $headers = array()): zaiClientError
    {
        $code = in_array($status, array(401, 403), true) ? zaiClientError::AUTHENTICATION : zaiClientError::HTTP;
        return new zaiClientError($code, 'HTTP ' . $status . '：' . $url, array(
            'status'  => $status,
            'body'    => $body,
            'method'  => $method,
            'path'    => $url,
            'headers' => $headers,
        ));
    }

    /**
     * 校验 handler 返回状态。
     *
     * @param  array  $response
     * @param  string $method
     * @param  string $url
     * @access private
     * @return void
     */
    private function assertStatus(array $response, string $method, string $url): void
    {
        if($response['status'] >= 400) throw $this->statusError($response['status'], $response['body'], $method, $url, $response['headers']);
    }
}
