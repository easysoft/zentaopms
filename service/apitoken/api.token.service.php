<?php
declare(strict_types=1);
/**
 * 长期 API Token 服务。
 * Persistent API token service.
 *
 * Token 只绑定用户账号，不保存 PHP Session Payload。API 请求认证后由
 * commonModel 重新加载用户并计算实时权限。
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @package     apitoken
 * @link        https://www.zentao.net
 */
class apiTokenService
{
    public const TOKEN_PREFIX     = 'at_';
    public const TOKEN_PATTERN    = '/^at_[a-f0-9]{64}$/D';
    public const TOUCH_INTERVAL   = 300;
    private const DATETIME_FORMAT = 'Y-m-d H:i:s';

    /**
     * DAO。
     *
     * @var object|null
     */
    private $dao;

    /**
     * 最近一次失败原因。
     *
     * @var string
     */
    private string $lastError = '';

    /**
     * @param object|null $dao
     */
    public function __construct($dao = null)
    {
        $this->dao = $dao;
    }

    /**
     * 判断字符串是否符合长期 API Token 格式。
     *
     * @param  string $token
     * @access public
     * @return bool
     */
    public static function isToken(string $token): bool
    {
        return preg_match(self::TOKEN_PATTERN, $token) === 1;
    }

    /**
     * 计算 Token 摘要。
     *
     * @param  string $token
     * @access public
     * @return string
     */
    public static function hashToken(string $token): string
    {
        return hash('sha256', $token);
    }

    /**
     * 签发长期 Token。
     *
     * @param  string      $account
     * @param  string      $createdBy
     * @param  string|null $expiresDate
     * @access public
     * @return string|false
     */
    public function issue(string $account, string $createdBy = 'system', ?string $expiresDate = null)
    {
        if(!$this->available())
        {
            $this->lastError = 'token_service_unavailable';
            return false;
        }

        $account = trim($account);
        if($account === '')
        {
            $this->lastError = 'token_account_required';
            return false;
        }
        if($expiresDate !== null && $expiresDate !== '')
        {
            $expiresTimestamp = strtotime($expiresDate);
            if($expiresTimestamp === false)
            {
                $this->lastError = 'token_expiry_invalid';
                return false;
            }
            if($expiresTimestamp <= time())
            {
                $this->lastError = 'token_expiry_past';
                return false;
            }
            $expiresDate = date(self::DATETIME_FORMAT, $expiresTimestamp);
        }

        try
        {
            $userError = $this->userValidationError($this->findUserByAccount($account));
        }
        catch(Throwable $exception)
        {
            $this->lastError = 'token_user_lookup_failed';
            return false;
        }
        if($userError !== '')
        {
            $this->lastError = $userError;
            return false;
        }

        try
        {
            $token = self::TOKEN_PREFIX . bin2hex(random_bytes(32));
        }
        catch(Throwable $exception)
        {
            $this->lastError = 'token_generation_failed';
            return false;
        }

        $now  = date(self::DATETIME_FORMAT);
        $data = new stdclass();
        $data->account     = $account;
        $data->prefix = substr($token, 0, 11);
        $data->hash   = self::hashToken($token);
        $data->expiresDate   = $expiresDate !== null && $expiresDate !== '' ? $expiresDate : null;
        $data->revokedDate   = null;
        $data->lastUsedDate  = null;
        $data->createdBy   = trim($createdBy) !== '' ? mb_substr(trim($createdBy), 0, 30) : 'system';
        $data->createdDate = $now;
        $data->version     = 1;

        try
        {
            if(!$this->insertToken($data))
            {
                $this->lastError = 'token_insert_failed';
                return false;
            }
        }
        catch(Throwable $exception)
        {
            $this->lastError = 'token_insert_failed';
            return false;
        }

        $this->lastError = '';
        return $token;
    }

    /**
     * 认证长期 Token 并返回 Token 行与用户。
     *
     * @param  string $token
     * @access public
     * @return object|null {token: object, user: object}
     */
    public function authenticate(string $token): ?object
    {
        $token = trim($token);
        if(!self::isToken($token))
        {
            $this->lastError = 'token_invalid';
            return null;
        }
        if(!$this->available())
        {
            $this->lastError = 'token_service_unavailable';
            return null;
        }

        try
        {
            $tokenRow = $this->findTokenByHash(self::hashToken($token));
            if(!$tokenRow)
            {
                $this->lastError = 'token_not_found';
                return null;
            }
            if(!$this->isEmptyDate($tokenRow->revokedDate ?? null))
            {
                $this->lastError = 'token_revoked';
                return null;
            }
            if(!$this->isEmptyDate($tokenRow->expiresDate ?? null) && strtotime((string)$tokenRow->expiresDate) <= time())
            {
                $this->lastError = 'token_expired';
                return null;
            }

            $user = $this->findUserByAccount((string)$tokenRow->account);
            $userError = $this->userValidationError($user);
            if($userError !== '')
            {
                $this->lastError = $userError;
                return null;
            }
        }
        catch(Throwable $exception)
        {
            $this->lastError = 'token_auth_failed';
            return null;
        }

        $this->lastError = '';
        $this->touch($tokenRow);
        return (object)array('token' => $tokenRow, 'user' => $user);
    }

    /**
     * 撤销 Token。
     *
     * @param  int    $tokenID
     * @param  string $operator
     * @access public
     * @return bool
     */
    public function revoke(int $tokenID, string $operator = ''): bool
    {
        if($tokenID < 1 || !$this->available())
        {
            $this->lastError = 'token_service_unavailable';
            return false;
        }

        try
        {
            $this->revokeTokenRecord($tokenID, date(self::DATETIME_FORMAT));
        }
        catch(Throwable $exception)
        {
            $this->lastError = 'token_revoke_failed';
            return false;
        }

        $this->lastError = '';
        return true;
    }

    /**
     * 最近一次失败原因。
     *
     * @access public
     * @return string
     */
    public function lastError(): string
    {
        return $this->lastError;
    }

    /**
     * 服务是否可用。
     *
     * @access protected
     * @return bool
     */
    protected function available(): bool
    {
        return $this->dao !== null && defined('TABLE_APITOKEN') && defined('TABLE_USER');
    }

    /**
     * 持久化 Token 行。
     *
     * @param  object $data
     * @access protected
     * @return bool
     */
    protected function insertToken(object $data): bool
    {
        $this->dao->insert(TABLE_APITOKEN)->data($data)->exec();
        return !dao::isError();
    }

    /**
     * 按哈希查询 Token。
     *
     * @param  string $tokenHash
     * @access protected
     * @return object|null
     */
    protected function findTokenByHash(string $tokenHash): ?object
    {
        $row = $this->dao->select('id,account,prefix,hash,expiresDate,revokedDate,lastUsedDate,createdBy,createdDate,version')
            ->from(TABLE_APITOKEN)
            ->where('hash')->eq($tokenHash)
            ->fetch();
        return $row ?: null;
    }

    /**
     * 按账号查询用户。
     *
     * @param  string $account
     * @access protected
     * @return object|null
     */
    protected function findUserByAccount(string $account): ?object
    {
        $user = $this->dao->select('*')->from(TABLE_USER)->where('account')->eq($account)->fetch();
        return $user ?: null;
    }

    /**
     * 校验 Token 绑定用户是否可用于认证。
     *
     * @param  object|null $user
     * @access protected
     * @return string
     */
    protected function userValidationError(?object $user): string
    {
        if(!$user || (string)($user->account ?? '') === '' || (string)$user->account === 'guest') return 'token_user_missing';
        if((string)($user->deleted ?? '0') !== '0') return 'token_user_deleted';
        if(!$this->isEmptyDate($user->locked ?? null)) return 'token_user_locked';

        return '';
    }

    /**
     * 节流更新最近使用时间。
     *
     * @param  object $tokenRow
     * @access protected
     * @return void
     */
    protected function touch(object $tokenRow): void
    {
        $lastUsedDate = (string)($tokenRow->lastUsedDate ?? '');
        if(!$this->isEmptyDate($lastUsedDate) && strtotime($lastUsedDate) > time() - self::TOUCH_INTERVAL) return;
        try
        {
            $this->updateTokenLastUsed((int)$tokenRow->id, date(self::DATETIME_FORMAT));
        }
        catch(Throwable $exception)
        {
            /* 最近使用时间不影响认证结果。 */
        }
    }

    /**
     * 更新最近使用时间。
     *
     * @param  int    $tokenID
     * @param  string $lastUsedDate
     * @access protected
     * @return void
     */
    protected function updateTokenLastUsed(int $tokenID, string $lastUsedDate): void
    {
        $this->dao->update(TABLE_APITOKEN)->set('lastUsedDate')->eq($lastUsedDate)->where('id')->eq($tokenID)->exec();
    }

    /**
     * 更新撤销时间。
     *
     * @param  int    $tokenID
     * @param  string $revokedDate
     * @access protected
     * @return void
     */
    protected function revokeTokenRecord(int $tokenID, string $revokedDate): void
    {
        $this->dao->update(TABLE_APITOKEN)->set('revokedDate')->eq($revokedDate)->where('id')->eq($tokenID)->exec();
    }

    /**
     * 判断数据库日期是否为空日期。
     *
     * @param  mixed $value
     * @access protected
     * @return bool
     */
    protected function isEmptyDate(mixed $value): bool
    {
        $value = trim((string)$value);
        return $value === '' || str_starts_with($value, '0000-00-00');
    }
}
