<?php
declare(strict_types=1);
/**
 * The zaiTokenProvider class file of ZenTaoPMS.
 *
 * ZAI 令牌提供者：两种互斥来源（本地签发 / 回调获取），按剩余有效期自动续期。
 *
 *   - 首次请求取令牌；剩余有效期 ≤ refreshBeforeSeconds 时，在下一次请求前刷新；
 *   - 同进程内并发请求共享一次刷新，无后台定时器；
 *   - 刷新失败后，下次调用可再次尝试；新令牌仍有效但已进入窗口时直接使用，不循环刷新；
 *   - expiresAt 为 Unix 秒。
 *
 * @package zaisdk
 */
class zaiTokenProvider
{
    /** @var array 本地签发凭据：appID / appKey / userID / expiresInSeconds */
    private array $credentials = array();
    /** @var callable|null 回调取令牌 */
    private $fetchToken = null;
    /** @var int 提前续期窗口（秒） */
    private int $refreshBeforeSeconds = 60;
    /** @var string 管理密钥（ak-） */
    private string $adminKey = '';
    /** @var array|null 普通令牌缓存 */
    private ?array $cache = null;
    /** @var array|null 管理令牌缓存 */
    private ?array $adminCache = null;

    /**
     * 使用本地凭据签发令牌。
     *
     * @param  string $appID
     * @param  string $appKey              应用密钥（ek- 签名）
     * @param  string $userID
     * @param  int    $expiresInSeconds    有效期（秒），默认 1000
     * @param  int    $refreshBeforeSeconds 提前续期窗口（秒），默认 60
     * @param  string $adminKey            管理密钥（ak- 签名），可选
     * @access public
     * @return zaiTokenProvider
     */
    public static function fromCredentials(string $appID, string $appKey, string $userID, int $expiresInSeconds = 1000, int $refreshBeforeSeconds = 60, string $adminKey = ''): zaiTokenProvider
    {
        if($appID === '' || $appKey === '' || $userID === '') throw new zaiClientError(zaiClientError::INVALID_INPUT, 'appID / appKey / userID 均不能为空');
        if($expiresInSeconds <= 0)                     throw new zaiClientError(zaiClientError::INVALID_INPUT, 'expiresInSeconds 必须为正整数');
        if($refreshBeforeSeconds < 0)                  throw new zaiClientError(zaiClientError::INVALID_INPUT, 'refreshBeforeSeconds 不能为负数');

        $provider = new self();
        $provider->credentials = array('appID' => $appID, 'appKey' => $appKey, 'userID' => $userID, 'expiresInSeconds' => $expiresInSeconds);
        $provider->refreshBeforeSeconds = $refreshBeforeSeconds;
        $provider->adminKey = $adminKey;
        return $provider;
    }

    /**
     * 使用回调从业务后端获取令牌。
     *
     * 回调返回：array('token' => string, 'expiresAt' => int[, 'adminToken' => string, 'adminExpiresAt' => int])
     *
     * @param  callable $fetchToken
     * @param  int      $refreshBeforeSeconds
     * @param  string   $adminKey
     * @access public
     * @return zaiTokenProvider
     */
    public static function fromCallback(callable $fetchToken, int $refreshBeforeSeconds = 60, string $adminKey = ''): zaiTokenProvider
    {
        if($refreshBeforeSeconds < 0) throw new zaiClientError(zaiClientError::INVALID_INPUT, 'refreshBeforeSeconds 不能为负数');

        $provider = new self();
        $provider->fetchToken = $fetchToken;
        $provider->refreshBeforeSeconds = $refreshBeforeSeconds;
        $provider->adminKey = $adminKey;
        return $provider;
    }

    /**
     * 取普通令牌（ek- 签名）。
     *
     * @access public
     * @return array array('token' => string, 'expiresAt' => int)
     */
    public function getToken(): array
    {
        if($this->cache !== null && $this->isFresh($this->cache)) return $this->cache;

        $result = $this->fetch();
        $this->cache = $this->normalize($result, 'token', 'expiresAt');
        return $this->cache;
    }

    /**
     * 取管理令牌（ak- 签名）。
     *
     * @access public
     * @return array array('token' => string, 'expiresAt' => int)
     */
    public function getAdminToken(): array
    {
        if($this->adminCache !== null && $this->isFresh($this->adminCache)) return $this->adminCache;

        $result = $this->fetch();
        if($this->fetchToken !== null)
        {
            $this->adminCache = $this->normalize($result, 'adminToken', 'adminExpiresAt');
        }
        else
        {
            if($this->adminKey === '') throw new zaiClientError(zaiClientError::INVALID_INPUT, '未配置管理密钥（adminKey），无法生成 ak- 令牌');
            $expiresAt = time() + (int)$this->credentials['expiresInSeconds'];
            $this->adminCache = array(
                'token'     => zaiSdk::createAdminToken($this->credentials['appID'], $this->adminKey, $this->credentials['userID'], $expiresAt),
                'expiresAt' => $expiresAt,
            );
        }
        return $this->adminCache;
    }

    /**
     * 当前令牌是否仍在安全窗口内。
     *
     * @param  array $token
     * @access public
     * @return bool
     */
    public function isFresh(array $token): bool
    {
        return isset($token['expiresAt']) && ($token['expiresAt'] - time()) > $this->refreshBeforeSeconds;
    }

    /**
     * 取令牌（本地签发或回调）。
     *
     * @access private
     * @return array
     */
    private function fetch(): array
    {
        if($this->fetchToken !== null)
        {
            try
            {
                $result = call_user_func($this->fetchToken);
            }
            catch(zaiClientError $error)
            {
                throw $error;
            }
            catch(Exception $error)
            {
                throw new zaiClientError(zaiClientError::AUTHENTICATION, '获取 ZAI Token 失败：' . $error->getMessage(), array('cause' => $error));
            }
            if(!is_array($result)) throw new zaiClientError(zaiClientError::AUTHENTICATION, '获取 ZAI Token 失败：回调返回值不合法');
            return $result;
        }

        $expiresAt = time() + (int)$this->credentials['expiresInSeconds'];
        return array(
            'token'     => zaiSdk::createToken($this->credentials['appID'], $this->credentials['appKey'], $this->credentials['userID'], $expiresAt),
            'expiresAt' => $expiresAt,
        );
    }

    /**
     * 校验并规范化令牌结构。
     *
     * @param  array  $result
     * @param  string $tokenKey
     * @param  string $expiresKey
     * @access private
     * @return array
     */
    private function normalize(array $result, string $tokenKey, string $expiresKey): array
    {
        $token     = (string)($result[$tokenKey] ?? '');
        $expiresAt = (int)($result[$expiresKey] ?? 0);

        if($token === '')      throw new zaiClientError(zaiClientError::AUTHENTICATION, "获取 ZAI Token 失败：{$tokenKey} 为空");
        if($expiresAt <= time()) throw new zaiClientError(zaiClientError::AUTHENTICATION, "获取 ZAI Token 失败：{$expiresKey} 不是未来的 Unix 秒时间戳");

        return array('token' => $token, 'expiresAt' => $expiresAt);
    }
}
