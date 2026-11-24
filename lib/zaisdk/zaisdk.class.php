<?php
declare(strict_types=1);
/**
 * The zaiSdk class file of ZenTaoPMS.
 *
 * ZAI PHP SDK 门面：加载依赖、构造客户端、签发令牌。
 * 用法：`$app->loadClass('zaisdk')` 后使用 `zaiSdk::client(...)` 或 `zaiSdk::fromSetting(...)`。
 *
 * 注意：类名不能是 `zai`，因为 `module/zai/control.php` 已占用该名字。
 *
 * @package zaisdk
 */
require_once __DIR__ . '/zaiclienterror.class.php';
require_once __DIR__ . '/zailogger.class.php';
require_once __DIR__ . '/zaitransport.class.php';
require_once __DIR__ . '/zaitokenprovider.class.php';
require_once __DIR__ . '/zaiapiprofile.class.php';
require_once __DIR__ . '/zainormalizer.class.php';
require_once __DIR__ . '/zairesource.class.php';
require_once __DIR__ . '/zairesources13.class.php';
require_once __DIR__ . '/zairesources20.class.php';
require_once __DIR__ . '/zaiclient.class.php';

class zaiSdk
{
    /** SDK 版本。 */
    public const VERSION = '1.1.0';
    /** 令牌默认有效期（秒）。 */
    public const DEFAULT_EXPIRES_IN_SECONDS = 1000;
    /** 默认提前续期窗口（秒）。 */
    public const DEFAULT_REFRESH_BEFORE_SECONDS = 60;

    /**
     * 创建客户端。
     *
     * @param  array $config baseUrl / tokenProvider / headers / timeout / admin / transport / handler
     * @access public
     * @return zaiClient
     */
    public static function client(array $config): zaiClient
    {
        return new zaiClient($config);
    }

    /**
     * 由禅道的 ZAI 设置构造客户端（禅道适配工厂）。
     *
     * @param  object|null $setting ZAI 设置：host / port / appID / apiKey / token / adminToken / zaiTokenTTL / baseUrl / scheme
     * @param  string      $userID  外部用户 ID（共享身份或账号）
     * @param  bool        $admin   是否默认使用管理密钥（ak-）
     * @param  array       $options 附加客户端配置：headers / timeout / handler / transport
     * @access public
     * @return zaiClient
     */
    public static function fromSetting($setting, string $userID, bool $admin = false, array $options = array()): zaiClient
    {
        if(!is_object($setting) || empty($setting->appID))
        {
            throw new zaiClientError(zaiClientError::INVALID_INPUT, 'ZAI 配置不可用：缺少 appID');
        }
        if($userID === '') throw new zaiClientError(zaiClientError::INVALID_INPUT, 'userID 不能为空');

        $apiKey  = trim((string)($setting->apiKey ?? ''));
        $profile = $apiKey !== '' ? zaiApiProfile::v1Zai() : zaiApiProfile::legacyV8();
        $ttl     = isset($setting->zaiTokenTTL) ? (int)$setting->zaiTokenTTL : self::DEFAULT_EXPIRES_IN_SECONDS;

        $client = null;
        if($apiKey !== '')
        {
            $appID = (string)$setting->appID;
            $provider = zaiTokenProvider::fromApiKey(
                $appID,
                $apiKey,
                $userID,
                function() use (&$client): array {
                    return $client->settings->signingSecret->get();
                },
                $ttl,
                self::DEFAULT_REFRESH_BEFORE_SECONDS
            );
        }
        else
        {
            if(empty($setting->token)) throw new zaiClientError(zaiClientError::INVALID_INPUT, 'ZAI 配置不可用：缺少应用密钥（token）');
            $provider = zaiTokenProvider::fromCredentials(
                (string)$setting->appID,
                (string)$setting->token,
                $userID,
                $ttl,
                self::DEFAULT_REFRESH_BEFORE_SECONDS,
                (string)($setting->adminToken ?? '')
            );
        }

        $config = array(
            'baseUrl'       => self::baseUrlFromSetting($setting, $profile),
            'profile'       => $profile,
            'tokenProvider' => $provider,
            'admin'         => $admin,
        );

        $client = new zaiClient(array_merge($options, $config));
        return $client;
    }

    /**
     * 由设置推导 API 根地址。
     *
     * @param  object             $setting
     * @param  zaiApiProfile|null $profile
     * @access public
     * @return string
     */
    public static function baseUrlFromSetting($setting, ?zaiApiProfile $profile = null): string
    {
        if($profile === null) $profile = !empty($setting->apiKey) ? zaiApiProfile::v1Zai() : zaiApiProfile::legacyV8();
        $basePath = $profile->getBasePath();

        if(!empty($setting->baseUrl))
        {
            $baseUrl = rtrim((string)$setting->baseUrl, '/');
            $otherPath = $profile->isV1() ? '/v8' : '/v1/zai';
            if(substr($baseUrl, -strlen($otherPath)) === $otherPath) throw new zaiClientError(zaiClientError::INVALID_INPUT, "显式 baseUrl 与协议档案 {$profile->getName()} 不一致");
            return substr($baseUrl, -strlen($basePath)) === $basePath ? $baseUrl : $baseUrl . $basePath;
        }

        $host = trim((string)($setting->host ?? ''));
        if($host === '') throw new zaiClientError(zaiClientError::INVALID_INPUT, 'ZAI 配置不可用：缺少主机地址（host）');

        if(!preg_match('#^https?://#i', $host))
        {
            $scheme = !empty($setting->scheme) ? (string)$setting->scheme : 'http';
            $host   = $scheme . '://' . $host . (!empty($setting->port) ? ':' . (int)$setting->port : '');
        }

        return rtrim($host, '/') . $basePath;
    }

    /**
     * 签发普通用户令牌（ek-）。
     *
     * @param  string $appID
     * @param  string $appKey       应用密钥
     * @param  string $userID
     * @param  int    $expiredTime  Unix 秒
     * @param  string $userName     可选外部用户名
     * @access public
     * @return string
     */
    public static function createToken(string $appID, string $appKey, string $userID, int $expiredTime, string $userName = ''): string
    {
        return self::buildToken('ek-', $appKey, $appID, $userID, $expiredTime, $userName);
    }

    /**
     * 签发管理员令牌（ak-）。
     *
     * @param  string $appID
     * @param  string $adminKey     管理密钥
     * @param  string $userID
     * @param  int    $expiredTime  Unix 秒
     * @param  string $userName
     * @access public
     * @return string
     */
    public static function createAdminToken(string $appID, string $adminKey, string $userID, int $expiredTime, string $userName = ''): string
    {
        return self::buildToken('ak-', $adminKey, $appID, $userID, $expiredTime, $userName);
    }

    /**
     * 按 zai认证.md 生成令牌：md5(密钥 + appID + userID + expiredTime) → base64(JSON) → 前缀。
     *
     * @param  string $prefix
     * @param  string $key
     * @param  string $appID
     * @param  string $userID
     * @param  int    $expiredTime
     * @param  string $userName
     * @access private
     * @return string
     */
    private static function buildToken(string $prefix, string $key, string $appID, string $userID, int $expiredTime, string $userName = ''): string
    {
        if($appID === '')  throw new zaiClientError(zaiClientError::INVALID_INPUT, 'appID 不能为空');
        if($key === '')    throw new zaiClientError(zaiClientError::INVALID_INPUT, '密钥不能为空');
        if($userID === '') throw new zaiClientError(zaiClientError::INVALID_INPUT, 'userID 不能为空');
        if($expiredTime <= 0) throw new zaiClientError(zaiClientError::INVALID_INPUT, 'expiredTime 必须是 Unix 秒时间戳');

        $payload = array(
            'hash'         => md5($key . $appID . $userID . $expiredTime),
            'app_id'       => $appID,
            'user_id'      => $userID,
        );
        if($userName !== '') $payload['user_name'] = $userName;
        $payload['expired_time'] = $expiredTime;

        return $prefix . base64_encode((string)json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }
}
