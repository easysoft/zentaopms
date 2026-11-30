<?php
declare(strict_types=1);
/**
 * The model file of entry module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.cnezsoft.com)
 * @license     ZPL(http://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Gang Liu <liugang@cnezsoft.com>
 * @package     entry
 * @version     $Id$
 * @link        https://www.zentao.net
 */
class entryModel extends model
{
    /**
     * 通过ID获取应用。
     * Get an entry by id.
     *
     * @param  int    $entryID
     * @access public
     * @return object|false
     */
    public function getById(int $entryID): object|false
    {
        return $this->dao->select('*')->from(TABLE_ENTRY)->where('id')->eq($entryID)->fetch();
    }

    /**
     * 通过代号获取应用。
     * Get an entry by code.
     *
     * @param  string $code
     * @access public
     * @return object|false
     */
    public function getByCode(string $code): object|false
    {
        return $this->dao->select('*')->from(TABLE_ENTRY)->where('deleted')->eq('0')->andWhere('code')->eq($code)->fetch();
    }

    /**
     * 通过密钥获取应用。
     * Get an entry by key.
     *
     * @param  string $key
     * @access public
     * @return object|false
     */
    public function getByKey(string $key): object|false
    {
        return $this->dao->select('*')->from(TABLE_ENTRY)->where('deleted')->eq('0')->andWhere('`key`')->eq($key)->fetch();
    }

    /**
     * 获取应用列表。
     * Get entry list.
     *
     * @param  string $orderBy
     * @param  object $pager
     * @access public
     * @return array
     */
    public function getList(string $orderBy = 'id_desc', ?object $pager = null): array
    {
        if(strpos($orderBy, 'desc_') !== false) $orderBy = str_replace('desc_', '`desc`_', $orderBy);
        return $this->dao->select('*')->from(TABLE_ENTRY)->where('deleted')->eq('0')->andWhere('code')->ne('gitfox')->orderBy($orderBy)->page($pager)->fetchAll('id');
    }

    /**
     * 获取API凭证列表。
     * Get API token list.
     *
     * @param  string $browseType
     * @param  string $orderBy
     * @param  string $searchQuery
     * @param  object|null $pager
     * @access public
     * @return array
     */
    public function getApiTokenList(string $browseType = 'all', string $orderBy = 'id_desc', string $searchQuery = '', ?object $pager = null): array
    {
        $orderFields = array('id', 'account', 'prefix', 'expiresDate', 'lastUsedDate', 'createdBy', 'createdDate');
        list($orderField, $orderDirection) = array_pad(explode('_', $orderBy, 2), 2, 'desc');
        if(!in_array($orderField, $orderFields)) $orderField = 'id';
        $orderDirection = strtolower($orderDirection) === 'asc' ? 'asc' : 'desc';

        $query = $this->dao->select('id,account,prefix,expiresDate,revokedDate,lastUsedDate,createdBy,createdDate')->from(TABLE_APITOKEN)->where('1=1');
        if($browseType === 'active')
        {
            $now = date(DT_DATETIME1);
            $query->andWhere("`revokedDate` IS NULL AND (`expiresDate` IS NULL OR `expiresDate` > '{$now}')");
        }
        elseif($browseType === 'expired')
        {
            $now = date(DT_DATETIME1);
            $query->andWhere("`revokedDate` IS NULL AND `expiresDate` IS NOT NULL AND `expiresDate` <= '{$now}'");
        }
        elseif($browseType === 'revoked')
        {
            $query->andWhere('`revokedDate` IS NOT NULL');
        }
        if($searchQuery !== '') $query->andWhere($searchQuery);

        $tokens = $query
            ->orderBy("`{$orderField}` {$orderDirection}")
            ->page($pager)
            ->fetchAll();

        foreach($tokens as $token) $this->prepareApiToken($token);
        return $tokens;
    }

    /**
     * 构建API凭证列表的搜索表单。
     * Build the search form of API tokens.
     *
     * @param  int    $queryID
     * @param  string $actionURL
     * @access public
     * @return void
     */
    public function buildApiTokenSearchForm(int $queryID, string $actionURL): void
    {
        $searchConfig = $this->config->entry->apiTokenSearch;
        $searchConfig['queryID']   = $queryID;
        $searchConfig['actionURL'] = $actionURL;
        $searchConfig['onMenuBar'] = 'no';

        $users = $this->loadModel('user')->getPairs('noletter|noclosed');
        if(isset($searchConfig['params']['account']))   $searchConfig['params']['account']['values']   = $users;
        if(isset($searchConfig['params']['createdBy'])) $searchConfig['params']['createdBy']['values'] = $users;

        $this->loadModel('search')->setSearchParams($searchConfig);
    }

    /**
     * 获取API凭证列表的搜索条件。
     * Get the search query of API tokens.
     *
     * @param  string $browseType
     * @param  int    $queryID
     * @access public
     * @return string
     */
    public function getApiTokenSearchQuery(string $browseType, int $queryID): string
    {
        if($browseType !== 'bysearch') return '';

        if(!$this->session->entryApiTokenQuery) $this->session->set('entryApiTokenQuery', ' 1 = 1');
        if($queryID)
        {
            $this->session->set('entryApiTokenQuery', ' 1 = 1');
            $query = $this->loadModel('search')->getQuery($queryID);
            if($query)
            {
                $this->session->set('entryApiTokenQuery', $query->sql);
                $this->session->set('entryApiTokenForm', $query->form);
            }
        }

        return (string)$this->session->entryApiTokenQuery;
    }

    /**
     * 通过ID获取API凭证。
     * Get an API token by ID.
     *
     * @param  int $tokenID
     * @access public
     * @return object|false
     */
    public function getApiTokenByID(int $tokenID): object|false
    {
        if($tokenID < 1) return false;

        $token = $this->dao->select('id,account,prefix,expiresDate,revokedDate,lastUsedDate,createdBy,createdDate')
            ->from(TABLE_APITOKEN)
            ->where('id')->eq($tokenID)
            ->fetch();
        if(!$token) return false;

        return $this->prepareApiToken($token);
    }

    /**
     * 撤销API凭证。
     * Revoke an API token.
     *
     * @param  int $tokenID
     * @access public
     * @return bool
     */
    public function revokeApiToken(int $tokenID): bool
    {
        $token = $this->getApiTokenByID($tokenID);
        if(!$token || $token->status !== 'active') return false;

        return $this->app->service('apitoken')->revoke($tokenID, (string)$this->app->user->account);
    }

    /**
     * 计算API凭证状态。
     * Prepare API token status.
     *
     * @param  object $token
     * @access protected
     * @return object
     */
    protected function prepareApiToken(object $token): object
    {
        $revokedDate = (string)($token->revokedDate ?? '');
        $expiresDate = (string)($token->expiresDate ?? '');
        $expiresTime = $expiresDate !== '' && !helper::isZeroDate($expiresDate) ? strtotime($expiresDate) : false;

        if($revokedDate !== '' && !helper::isZeroDate($revokedDate))
        {
            $token->status = 'revoked';
        }
        elseif($expiresTime !== false && $expiresTime <= time())
        {
            $token->status = 'expired';
        }
        else
        {
            $token->status = 'active';
        }

        return $token;
    }

    /**
     * 获取应用的日志列表。
     * Get log list of an entry .
     *
     * @param  int    $id
     * @param  string $orderBy
     * @param  object $pager
     * @access public
     * @return array
     */
    public function getLogs(int $id, string $orderBy = 'date_desc', ?object $pager = null): array
    {
        $limit  = $pager ? (int)$pager->recPerPage : 20;
        $offset = $pager ? max(0, ((int)$pager->pageID - 1) * $limit) : 0;
        $result = $this->loadModel('syslog')->getList(array('fields' => array('objectType' => 'entry', 'objectID' => (string)$id)), $offset, $limit, $orderBy);
        if($pager) $pager->recTotal = $result['total'];
        $logs = array();
        foreach($result['list'] as $log) $logs[$log->id] = $log;
        return $logs;
    }

    /**
     * 创建一个应用。
     * Create an entry.
     *
     * @param  object   $entry
     * @access public
     * @return false|int
     */
    public function create(object $entry): false|int
    {
        if($entry->freePasswd == 1) $this->config->entry->create->requiredFields = 'name, code, key';

        $this->dao->insert(TABLE_ENTRY)->data($entry)
            ->batchCheck($this->config->entry->create->requiredFields, 'notempty')
            ->check('code', 'code')
            ->check('code', 'unique')
            ->autoCheck()
            ->exec();
        if(dao::isError()) return false;

        return $this->dao->lastInsertId();
    }

    /**
     * 更新一个应用。
     * Update an entry.
     *
     * @param  int        $entryID
     * @param  object     $entry
     * @access public
     * @return false|array
     */
    public function update(int $entryID, object $entry): false|array
    {
        $oldEntry = $this->getById($entryID);

        if($entry->freePasswd == 1) $this->config->entry->edit->requiredFields = 'name, code, key';

        $this->dao->update(TABLE_ENTRY)->data($entry)
            ->batchCheck($this->config->entry->edit->requiredFields, 'notempty')
            ->check('code', 'code')
            ->check('code', 'unique', "id!=$entryID")
            ->autoCheck()
            ->where('id')->eq($entryID)
            ->exec();
        if(dao::isError()) return false;

        return common::createChanges($oldEntry, $entry);
    }

    /**
     * 更新调用时间。
     * Update called time.
     *
     * @param  string $code
     * @param  int    $time
     * @access public
     * @return bool
     */
    public function updateCalledTime(string $code, int $time): bool
    {
        $this->dao->update(TABLE_ENTRY)->set('`calledTime`')->eq($time)->where('code')->eq($code)->exec();
        return !dao::isError();
    }

    /**
     * 保存日志。
     * Save log of an entry.
     *
     * @params int    $entryID
     * @params string $url
     * @access public
     * @return bool
     */
    public function saveLog(int $entryID, string $url): bool
    {
        return $this->loadModel('syslog')->save(array(
            'objectType' => 'entry',
            'objectID'   => $entryID,
            'url'        => $url,
        ));
    }

    /**
     * 判断操作是否可以点击。
     * Judge an action is clickable or not.
     *
     * @param  object $report
     * @param  string $action
     * @access public
     * @return bool
     */
    public function isClickable(object $entry, string $action): bool
    {
        return true;
    }
}
