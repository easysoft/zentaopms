<?php
declare(strict_types=1);
/**
 * The zaiLogger class file of ZenTaoPMS.
 *
 * ZAI 请求日志：把每次 ZAI 请求与响应追加写入一个日志文件，便于排查与 ZAI 交互时的问题。
 * 参考 KodeFlex 原版 AiClient 的 log 功能，在其基础上补了几点：
 *
 *   - 一条请求一段：请求行（时间 / 方法 / 地址 / 状态码 / 耗时 / 调用入口）+ 请求头 + 请求体 + 响应体 + 错误；
 *   - 请求头里的凭据（Authorization / Cookie / X-Api-Key 等）只保留前缀，其余用 * 掩码；
 *   - 上传的 multipart 只记录字段与文件信息（文件名 / 类型 / 大小），不落文件内容；
 *   - 请求体与响应体超过长度上限时截断并标注原长度；
 *   - 追加写用 FILE_APPEND | LOCK_EX，日志文件首次创建时写入 `<?php die();?>`，避免被直接访问。
 *
 * @package zaisdk
 */
class zaiLogger
{
    /** 默认单条日志里请求体 / 响应体的最大记录长度（字节）。 */
    public const DEFAULT_BODY_LIMIT = 30000;

    /** 需要掩码的请求头（小写名）。 */
    private const SENSITIVE_HEADERS = array('authorization', 'cookie', 'set-cookie', 'proxy-authorization', 'x-api-key');

    /** @var string 日志文件路径 */
    private string $file;
    /** @var int 请求体 / 响应体最大记录长度（字节） */
    private int $bodyLimit;
    /** @var string 调用入口（页面地址或命令行），只影响日志的第一行 */
    private string $context;

    /**
     * 构造函数。
     *
     * @param  string $file      日志文件路径
     * @param  int    $bodyLimit 请求体 / 响应体最大记录长度（字节）
     * @param  string $context   调用入口，便于把日志对回页面
     * @access public
     */
    public function __construct(string $file, int $bodyLimit = self::DEFAULT_BODY_LIMIT, string $context = '')
    {
        $this->file      = $file;
        $this->bodyLimit = $bodyLimit > 0 ? $bodyLimit : self::DEFAULT_BODY_LIMIT;
        $this->context   = $context;
    }

    /**
     * 取日志文件路径。
     *
     * @access public
     * @return string
     */
    public function getFile(): string
    {
        return $this->file;
    }

    /**
     * 记录一次请求。
     *
     * @param  string     $method   请求方法
     * @param  string     $url      完整请求地址
     * @param  array      $request  请求：headers / body / multipart / formData
     * @param  array|null $response 响应：status / headers / body
     * @param  string     $error    错误信息
     * @param  float      $elapsed  耗时（秒）
     * @access public
     * @return void
     */
    public function log(string $method, string $url, array $request, ?array $response = null, string $error = '', float $elapsed = 0.0): void
    {
        $status = isset($response['status']) ? (int)$response['status'] : 0;

        $block  = date('Ymd H:i:s') . " [{$method}] {$url}";
        if($status > 0)   $block .= " {$status}";
        if($elapsed > 0)  $block .= ' (' . number_format($elapsed, 3) . 's)';
        if($this->context !== '') $block .= ' ' . $this->context;
        $block .= "\n";

        $headers = $this->normalizeHeaders((array)($request['headers'] ?? array()));
        if($headers) $block .= '  header:  ' . $this->json($headers) . "\n";

        $body = $this->requestBody($request);
        if($body !== '') $block .= '  data:    ' . $body . "\n";

        $resHeaders = $this->normalizeHeaders((array)($response['headers'] ?? array()));
        if($resHeaders) $block .= '  resp:    ' . $this->json($resHeaders) . "\n";
        if(isset($response['body'])) $block .= '  results: ' . $this->truncate((string)$response['body']) . "\n";
        if($error !== '') $block .= '  error:   ' . $error . "\n";
        $block .= "\n";

        $this->write($block);
    }

    /**
     * 追加写入日志文件，文件不存在时先创建。
     *
     * @param  string $block
     * @access private
     * @return void
     */
    private function write(string $block): void
    {
        $dir = dirname($this->file);
        if(!is_dir($dir)) @mkdir($dir, 0777, true);
        if(!is_dir($dir)) return;

        if(!is_file($this->file)) file_put_contents($this->file, "<?php die();?>\n");
        @file_put_contents($this->file, $block, FILE_APPEND | LOCK_EX);
    }

    /**
     * 取要记录的请求体：multipart 只记录字段与文件信息。
     *
     * @param  array $request
     * @access private
     * @return string
     */
    private function requestBody(array $request): string
    {
        if(!empty($request['multipart']))
        {
            $fields = array();
            foreach((array)($request['formData'] ?? array()) as $name => $value)
            {
                if($value instanceof CURLFile) $value = array('path' => $value->getFilename(), 'filename' => $value->getPostFilename(), 'mime_type' => $value->getMimeType());
                if(is_array($value))
                {
                    $path   = (string)($value['path'] ?? $value['file'] ?? '');
                    $fields[$name] = array(
                        'filename'  => (string)($value['filename'] ?? ($path !== '' ? basename($path) : '')),
                        'mime_type' => (string)($value['mime_type'] ?? ''),
                        'bytes'     => $path !== '' && is_file($path) ? (int)filesize($path) : strlen((string)($value['content'] ?? '')),
                    );
                    continue;
                }
                $fields[$name] = (string)$value;
            }
            return $this->truncate($this->json($fields));
        }

        $body = $request['body'] ?? '';
        if(is_array($body) || is_object($body)) $body = $this->json($body);
        return $this->truncate((string)$body);
    }

    /**
     * 归一化请求头：支持 ['Name: value'] 与 ['Name' => 'value'] 两种写法，并按需掩码。
     *
     * @param  array $headers
     * @access private
     * @return array
     */
    private function normalizeHeaders(array $headers): array
    {
        $result = array();
        foreach($headers as $name => $value)
        {
            if(is_int($name))
            {
                if(strpos((string)$value, ':') === false) continue;
                list($name, $value) = explode(':', (string)$value, 2);
                $value = trim($value);
            }

            $name = trim((string)$name);
            if(in_array(strtolower($name), self::SENSITIVE_HEADERS, true)) $value = $this->mask((string)$value);

            $result[$name] = $value;
        }

        return $result;
    }

    /**
     * 掩码凭据：保留认证方案与密钥前缀（如 `Bearer ek-`），其余用 * 代替。
     *
     * @param  string $value
     * @access private
     * @return string
     */
    private function mask(string $value): string
    {
        if(preg_match('#^(Bearer\s+[a-zA-Z]+-)#', $value, $matches)) return $matches[1] . '****';
        return $value === '' ? '' : '****';
    }

    /**
     * 按长度上限截断文本（按字节，不切断多字节字符），并标注原长度。
     *
     * @param  string $text
     * @access private
     * @return string
     */
    private function truncate(string $text): string
    {
        $length = strlen($text);
        if($length <= $this->bodyLimit) return $text;

        /* 优先按多字节字符边界截断，缺 mbstring 时退回按字节截断。 */
        /* Cut on the multibyte character boundary when mbstring is available, fall back to bytes otherwise. */
        $cut = function_exists('mb_strcut') ? mb_strcut($text, 0, $this->bodyLimit, 'UTF-8') : substr($text, 0, $this->bodyLimit);
        return $cut . "…(截断，共 {$length} 字节)";
    }

    /**
     * JSON 编码（保持中文与原样斜杠）。
     *
     * @param  mixed $data
     * @access private
     * @return string
     */
    private function json($data): string
    {
        return (string)json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
