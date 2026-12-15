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
    protected function callStream(string $method, string $path, array $pathParams = array(), array $query = array(), array $body = array(), array $options = array(), bool $requireDone = true): Generator
    {
        return $this->client->stream($method, $path, $pathParams, $query, $body, $options, $requireDone);
    }

    /**
     * 应用 OpenAPI 声明的令牌权限。
     *
     * policy:
     *   admin  仅 appAdminAuth（ak-）
     *   user   仅 externalUserAuth（ek-）
     *   any    bearerAuth 或未声明安全要求，默认 ek-，允许请求级切到 ak-
     *
     * @param  string $policy
     * @param  array  $options
     * @access protected
     * @return array
     */
    protected function auth(string $policy, array $options): array
    {
        $requested = null;
        if(isset($options['tokenType']))
        {
            $requested = (string)$options['tokenType'];
        }
        elseif(array_key_exists('admin', $options))
        {
            $requested = !empty($options['admin']) ? 'admin' : 'user';
        }

        $requested = $this->normalizeTokenType($requested);
        if($policy === 'admin')
        {
            if($requested === 'user') throw new zaiClientError(zaiClientError::INVALID_INPUT, '该接口仅接受管理员令牌（ak-）');
            $options['admin'] = true;
        }
        elseif($policy === 'user')
        {
            if($requested === 'admin') throw new zaiClientError(zaiClientError::INVALID_INPUT, '该接口仅接受普通用户令牌（ek-）');
            $options['admin'] = false;
        }
        elseif($requested !== null)
        {
            $options['admin'] = $requested === 'admin';
        }

        return $options;
    }

    /**
     * @param  string|null $tokenType
     * @access private
     * @return string|null
     */
    private function normalizeTokenType(?string $tokenType): ?string
    {
        if($tokenType === null || $tokenType === '') return null;
        if(in_array($tokenType, array('admin', 'ak', 'ak-'), true)) return 'admin';
        if(in_array($tokenType, array('user', 'ek', 'ek-'), true)) return 'user';
        throw new zaiClientError(zaiClientError::INVALID_INPUT, 'tokenType 只接受 admin / ak 或 user / ek');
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

    /**
     * 原始二进制上传（`application/octet-stream`）。
     *
     * @param  string $method
     * @param  string $path
     * @param  array  $pathParams
     * @param  array  $query
     * @param  array  $body array('content' => string[, 'filename' => string])
     * @param  array  $options
     * @access protected
     * @return array
     */
    protected function callBinaryUpload(string $method, string $path, array $pathParams = array(), array $query = array(), array $body = array(), array $options = array()): array
    {
        return (array)$this->client->request($method, $path, $pathParams, $query, $body, $options, 'binary-upload');
    }
}
