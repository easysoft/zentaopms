<?php
declare(strict_types=1);
/**
 * The zaiApiProfile class file of ZenTaoPMS.
 *
 * 协议档案只描述本地接口形态，不探测服务端版本。
 *
 * @package zaisdk
 */
final class zaiApiProfile
{
    public const LEGACY_V8 = 'legacy-v8';
    public const V1_ZAI    = 'v1-zai';

    /** @var string */
    private string $name;

    /**
     * @param string $name
     * @access private
     */
    private function __construct(string $name)
    {
        $this->name = $name;
    }

    /**
     * 旧版 /v8 档案。
     *
     * @access public
     * @return zaiApiProfile
     */
    public static function legacyV8(): zaiApiProfile
    {
        return new self(self::LEGACY_V8);
    }

    /**
     * ZAI 2.0 /v1/zai 档案。
     *
     * @access public
     * @return zaiApiProfile
     */
    public static function v1Zai(): zaiApiProfile
    {
        return new self(self::V1_ZAI);
    }

    /**
     * 按名称或客户端配置创建档案。
     *
     * @param  string|self $profile
     * @access public
     * @return zaiApiProfile
     */
    public static function fromName($profile): zaiApiProfile
    {
        if($profile instanceof self) return $profile;

        $name = (string)$profile;
        if($name === self::LEGACY_V8 || $name === '1.3' || $name === 'v8') return self::legacyV8();
        if($name === self::V1_ZAI || in_array($name, array('2.0', '2.0.0', 'v1'), true)) return self::v1Zai();
        throw new zaiClientError(zaiClientError::INVALID_INPUT, '未知的 ZAI API 协议档案：' . $name);
    }

    /**
     * 从客户端配置推导档案。
     *
     * @param  array $config
     * @access public
     * @return zaiApiProfile
     */
    public static function fromConfig(array $config): zaiApiProfile
    {
        if(isset($config['profile'])) return self::fromName($config['profile']);

        $baseUrl = rtrim((string)($config['baseUrl'] ?? ''), '/');
        return substr($baseUrl, -7) === '/v1/zai' ? self::v1Zai() : self::legacyV8();
    }

    /**
     * 档案名称。
     *
     * @access public
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * API 根路径。
     *
     * @access public
     * @return string
     */
    public function getBasePath(): string
    {
        return $this->isV1() ? '/v1/zai' : '/v8';
    }

    /**
     * 是否为 ZAI 2.0 档案。
     *
     * @access public
     * @return bool
     */
    public function isV1(): bool
    {
        return $this->name === self::V1_ZAI;
    }

    /**
     * 资源装配类。
     *
     * @access public
     * @return string
     */
    public function getResourcesClass(): string
    {
        return $this->isV1() ? 'zaiResources20' : 'zaiResources';
    }
}
