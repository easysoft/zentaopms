<?php
/**
 * OLAP localhost HTTP 客户端。
 */
class olapClient
{
    /**
     * 最近一次请求错误。
     *
     * @var string
     * @access private
     */
    private string $lastError = '';

    /**
     * POST 一个 JSON 请求。
     *
     * @param  string $url
     * @param  array  $payload
     * @param  int    $timeout
     * @access public
     * @return array|null
     */
    public function post(string $url, array $payload, int $timeout = 30): ?array
    {
        $this->lastError = '';
        if($url === '' || olapConfig::token() === '') return $this->fail('olap_bridge_not_configured');

        $body = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if($body === false) return $this->fail('json_encode_failed');

        $headers = array(
            'Content-Type: application/json',
            'X-Zentao-OLAP-Token: ' . olapConfig::token(),
            'X-Zentao-OLAP-Schema: ' . olapConfig::schema(),
        );

        if(function_exists('curl_init'))
        {
            $handle = curl_init($url);
            curl_setopt($handle, CURLOPT_POST, true);
            curl_setopt($handle, CURLOPT_POSTFIELDS, $body);
            curl_setopt($handle, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($handle, CURLOPT_CONNECTTIMEOUT, 3);
            curl_setopt($handle, CURLOPT_TIMEOUT, max(1, $timeout));
            $response = curl_exec($handle);
            $status   = (int)curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
            $error    = curl_error($handle);
            helper::closeCurl($handle);

            if($response === false) return $this->fail($error === '' ? 'curl_transport_failed' : $error);
            if($status !== 200) return $this->fail($this->httpError($status, $response));
        }
        else
        {
            $context = stream_context_create(array(
                'http' => array(
                    'method'        => 'POST',
                    'header'        => implode("\r\n", $headers),
                    'content'       => $body,
                    'timeout'       => max(1, $timeout),
                    'ignore_errors' => true,
                ),
            ));
            $response = @file_get_contents($url, false, $context);
            if($response === false) return $this->fail('stream_transport_failed');
            $status = 0;
            if(isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $matches)) $status = (int)$matches[1];
            if($status !== 200) return $this->fail($this->httpError($status, $response));
        }

        $data = json_decode($response, true);
        return is_array($data) ? $data : $this->fail('invalid_json_response');
    }

    /**
     * GET 一个 JSON 状态接口。
     *
     * @param  string $url
     * @param  int    $timeout
     * @access public
     * @return array|null
     */
    public function get(string $url, int $timeout = 3): ?array
    {
        $this->lastError = '';
        if($url === '' || olapConfig::token() === '') return $this->fail('olap_bridge_not_configured');

        $headers = array(
            'X-Zentao-OLAP-Token: ' . olapConfig::token(),
            'X-Zentao-OLAP-Schema: ' . olapConfig::schema(),
        );

        if(function_exists('curl_init'))
        {
            $handle = curl_init($url);
            curl_setopt($handle, CURLOPT_HTTPGET, true);
            curl_setopt($handle, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($handle, CURLOPT_CONNECTTIMEOUT, 1);
            curl_setopt($handle, CURLOPT_TIMEOUT, max(1, $timeout));
            $response = curl_exec($handle);
            $status   = (int)curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
            $error    = curl_error($handle);
            helper::closeCurl($handle);
            if($response === false) return $this->fail($error === '' ? 'curl_transport_failed' : $error);
            if($status !== 200) return $this->fail($this->httpError($status, $response));
        }
        else
        {
            $context = stream_context_create(array('http' => array(
                'method'        => 'GET',
                'header'        => implode("\r\n", $headers),
                'timeout'       => max(1, $timeout),
                'ignore_errors' => true,
            )));
            $response = @file_get_contents($url, false, $context);
            if($response === false) return $this->fail('stream_transport_failed');
            $status = 0;
            if(isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $matches)) $status = (int)$matches[1];
            if($status !== 200) return $this->fail($this->httpError($status, $response));
        }

        $data = json_decode($response, true);
        return is_array($data) ? $data : $this->fail('invalid_json_response');
    }

    /**
     * 最近一次错误。
     *
     * @access public
     * @return string
     */
    public function lastError(): string
    {
        return $this->lastError;
    }

    /**
     * 记录错误并返回 null。
     *
     * @param  string $message
     * @access private
     * @return null
     */
    private function fail(string $message): ?array
    {
        $this->lastError = substr($message, 0, 2048);
        return null;
    }

    /**
     * 解析 sidecar 错误响应。
     *
     * @param  int    $status
     * @param  string $response
     * @access private
     * @return string
     */
    private function httpError(int $status, string $response): string
    {
        $data = json_decode($response, true);
        if(is_array($data) && isset($data['error']['message']))
        {
            $code = (string)($data['error']['code'] ?? '');
            return trim(($code === '' ? '' : $code . ': ') . (string)$data['error']['message']);
        }
        return 'http_status_' . $status;
    }
}
