<?php
declare(strict_types=1);
/**
 * The zaiResource class file of ZenTaoPMS.
 *
 * 资源基类：由生成的资源类继承，统一转发到 zaiClient。
 *
 * @package zaisdk
 */
abstract class zaiResource
{
    /** @var zaiClient */
    protected zaiClient $client;

    /**
     * 构造函数。
     *
     * @param  zaiClient $client
     * @access public
     */
    public function __construct(zaiClient $client)
    {
        $this->client = $client;
    }

    /**
     * 取所属客户端。
     *
     * @access public
     * @return zaiClient
     */
    public function getClient(): zaiClient
    {
        return $this->client;
    }

    /**
     * 普通请求（JSON）。
     *
     * @param  string $method
     * @param  string $path
     * @param  array  $pathParams
     * @param  array  $query
     * @param  array  $body
     * @param  array  $options
     * @access protected
     * @return array
     */
    protected function call(string $method, string $path, array $pathParams = array(), array $query = array(), array $body = array(), array $options = array()): array
    {
        return (array)$this->client->request($method, $path, $pathParams, $query, $body, $options, 'json');
    }

    /**
     * 流式请求（SSE）。
     *
     * @param  string $method
     * @param  string $path
     * @param  array  $pathParams
     * @param  array  $query
     * @param  array  $body
     * @param  array  $options
     * @access protected
     * @return Generator<array>
     */
    protected function callStream(string $method, string $path, array $pathParams = array(), array $query = array(), array $body = array(), array $options = array()): Generator
    {
        return $this->client->stream($method, $path, $pathParams, $query, $body, $options);
    }

    /**
     * 下载请求（二进制）。
     *
     * @param  string $method
     * @param  string $path
     * @param  array  $pathParams
     * @param  array  $query
     * @param  array  $options
     * @access protected
     * @return string
     */
    protected function callDownload(string $method, string $path, array $pathParams = array(), array $query = array(), array $options = array()): string
    {
        return (string)$this->client->request($method, $path, $pathParams, $query, array(), $options, 'download');
    }

    /**
     * 上传请求（multipart）。
     *
     * @param  string $method
     * @param  string $path
     * @param  array  $pathParams
     * @param  array  $query
     * @param  array  $body
     * @param  array  $options
     * @access protected
     * @return array
     */
    protected function callUpload(string $method, string $path, array $pathParams = array(), array $query = array(), array $body = array(), array $options = array()): array
    {
        return (array)$this->client->request($method, $path, $pathParams, $query, $body, $options, 'upload');
    }
}
