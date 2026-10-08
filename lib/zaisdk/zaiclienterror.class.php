<?php
declare(strict_types=1);
/**
 * The zaiClientError class file of ZenTaoPMS.
 *
 * ZAI 调用失败的统一错误类型，`code` 为稳定枚举，取值：
 *   authentication   Token 获取失败、无效 Token，或 HTTP 401 / 403
 *   http             除 401 / 403 外的非成功 HTTP 响应
 *   network          连接或响应读取失败
 *   aborted          主动取消或超时
 *   invalid-input    无法构造请求、无效路径 ID、上传格式或配置错误
 *   invalid-response 意外成功状态、错误媒体类型、无效 JSON / SSE
 *
 * 用法：`$e->getCode()` 取错误码，`$e->status` / `$e->body` / `$e->method` / `$e->path` /
 * `$e->headers` / `$e->cause` 为可选上下文（仅在信息可用时存在）。
 *
 * @package zaisdk
 */
class zaiClientError extends Exception
{
    /** 错误码：鉴权失败。 */
    public const AUTHENTICATION = 'authentication';
    /** 错误码：其他非成功 HTTP 响应。 */
    public const HTTP = 'http';
    /** 错误码：网络失败。 */
    public const NETWORK = 'network';
    /** 错误码：取消或超时。 */
    public const ABORTED = 'aborted';
    /** 错误码：请求构造失败。 */
    public const INVALID_INPUT = 'invalid-input';
    /** 错误码：响应不符合预期。 */
    public const INVALID_RESPONSE = 'invalid-response';

    /** @var int|null HTTP 状态码 */
    public $status = null;
    /** @var string|null 响应体（截断后的原文） */
    public $body = null;
    /** @var string|null 请求方法 */
    public $method = null;
    /** @var string|null 请求地址 */
    public $path = null;
    /** @var array 响应头（小写键） */
    public $headers = array();
    /** @var Throwable|null 底层异常 */
    public $cause = null;

    /**
     * 构造函数。
     *
     * @param  string     $code    错误码，见类常量
     * @param  string     $message 人类可读描述
     * @param  array      $context 上下文：status / body / method / path / headers / cause
     * @access public
     */
    public function __construct(string $code, string $message = '', array $context = array())
    {
        parent::__construct($message);

        /* Exception::$code 为 protected 且可为字符串，直接赋值后 getCode() 返回该错误码。 */
        $this->code = $code;

        if(isset($context['status']))  $this->status  = (int)$context['status'];
        if(isset($context['body']))    $this->body    = $this->truncate((string)$context['body']);
        if(isset($context['method']))  $this->method  = (string)$context['method'];
        if(isset($context['path']))    $this->path    = (string)$context['path'];
        if(isset($context['headers'])) $this->headers = (array)$context['headers'];
        if(isset($context['cause']))   $this->cause   = $context['cause'];
    }

    /**
     * 取错误码（字符串）。
     *
     * @access public
     * @return string
     */
    public function getErrorCode(): string
    {
        return (string)$this->getCode();
    }

    /**
     * 截断过长的响应体，避免日志与异常信息过大。
     *
     * @param  string $text
     * @access private
     * @return string
     */
    private function truncate(string $text): string
    {
        return strlen($text) > 2048 ? substr($text, 0, 2048) . '…(truncated)' : $text;
    }
}
