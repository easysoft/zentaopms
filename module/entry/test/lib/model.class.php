<?php
declare(strict_types = 1);

require_once dirname(__FILE__, 5) . '/test/lib/test.class.php';

class entryModelTest extends baseTest
{
    protected $moduleName = 'entry';
    protected $className  = 'model';

    /**
     * 初始化 API Token 测试数据。
     * Initialize API token test data.
     *
     * @access public
     * @return array
     */
    public function initApiTokensTest(): array
    {
        $account = 'apitoken_list_test';
        $now     = time();

        $sqlFile = $this->instance->app->getAppRoot() . 'test/data/apitoken.sql';
        $this->instance->dao->exec(file_get_contents($sqlFile));
        $this->instance->dao->delete()->from(TABLE_APITOKEN)->where('account')->eq($account)->exec();

        $rows = array(
            array('prefix' => 'at_10000001', 'expiresDate' => null,                      'revokedDate' => null,                         'createdBy' => 'admin'),
            array('prefix' => 'at_10000002', 'expiresDate' => date(DT_DATETIME1, $now + 3600), 'revokedDate' => null,                      'createdBy' => 'admin'),
            array('prefix' => 'at_10000003', 'expiresDate' => date(DT_DATETIME1, $now - 3600), 'revokedDate' => null,                      'createdBy' => 'admin'),
            array('prefix' => 'at_10000004', 'expiresDate' => null,                      'revokedDate' => date(DT_DATETIME1, $now - 3600), 'createdBy' => 'admin'),
            array('prefix' => 'at_10000005', 'expiresDate' => null,                      'revokedDate' => null,                         'createdBy' => 'user1')
        );

        $ids = array();
        foreach($rows as $index => $row)
        {
            $data = new stdclass();
            $data->account     = $account;
            $data->prefix      = $row['prefix'];
            $data->hash        = hash('sha256', $account . '-' . $index);
            $data->expiresDate = $row['expiresDate'];
            $data->revokedDate = $row['revokedDate'];
            $data->lastUsedDate = null;
            $data->createdBy   = $row['createdBy'];
            $data->createdDate = date(DT_DATETIME1, $now - 100 + $index);
            $data->version     = 1;

            $this->instance->dao->insert(TABLE_APITOKEN)->data($data)->exec();
            $ids[] = (int)$this->instance->dao->lastInsertID();
        }

        return array('account' => $account, 'ids' => $ids);
    }

    /**
     * 测试创建应用。
     * Test create a object.
     *
     * @param  array $params
     * @access public
     * @return object|array
     */
    public function createObject(array $params): object|array
    {
        $createFields = new stdclass();
        foreach($params as $key => $value)
        {
            if($key == 'allIP' and $value == 'on')
            {
                $createFields->ip = '*';
                continue;
            }

            if($key == 'freePasswd' and $value == '1') $createFields->account = '';

            $createFields->$key = $value;
        }

        $objectID = $this->instance->create($createFields);
        if(dao::isError()) return dao::getError();

        $object = $this->instance->getById($objectID);
        return $object;
    }

    /**
     * 测试更新应用。
     * Test update a entry.
     *
     * @param  int    $entryID
     * @param  int    $params
     * @access public
     * @return object|array
     */
    public function updateObject(int $entryID, array $params): object|array
    {
        $editFields = new stdclass();
        foreach($params as $key => $value)
        {
            if($key == 'allIP' and $value == 'on')
            {
                $editFields->ip = '*';
                continue;
            }

            if($key == 'freePasswd' and $value == '1') $editFields->account = '';

            $editFields->$key = $value;
        }

        $change = $this->instance->update($entryID, $editFields);
        if(dao::isError()) return dao::getError();

        return $change;
    }

    /**
     * 测试更新调用时间。
     * Test update calledTime.
     *
     * @param  int    $code
     * @param  int    $time
     * @access public
     * @return object|false
     */
    public function updateCalledTimeTest(string $code, int $time): object|false
    {
        $this->instance->updateCalledTime($code, $time);
        if(dao::isError()) return dao::getError();

        $object = $this->instance->getByCode($code);
        return $object;
    }

    /**
     * 测试保存日志。
     * Test save a log.
     *
     * @param  int    $entryID
     * @param  string $url
     * @access public
     * @return object|false
     */
    public function saveLogTest(int $entryID, string $url): object|false
    {
        $this->instance->saveLog($entryID, $url);
        if(dao::isError()) return dao::getError();

        $result = $this->instance->loadModel('syslog')->getList(array('fields' => array('objectType' => 'entry', 'objectID' => (string)$entryID)), 0, 1, 'time_desc');
        return $result['list'][0] ?? false;
    }

    /**
     * Test getById method.
     *
     * @param  int $entryID
     * @access public
     * @return object|false|array
     */
    public function getByIdTest(int $entryID): object|false|array
    {
        $result = $this->instance->getById($entryID);
        if(dao::isError()) return dao::getError();

        return $result;
    }

    /**
     * Test getApiTokenList method.
     *
     * @param  string      $browseType
     * @param  string      $orderBy
     * @param  string      $searchQuery
     * @param  object|null $pager
     * @access public
     * @return array
     */
    public function getApiTokenListTest(string $browseType = 'all', string $orderBy = 'id_desc', string $searchQuery = '', ?object $pager = null): array
    {
        $result = $this->instance->getApiTokenList($browseType, $orderBy, $searchQuery, $pager);
        if(dao::isError()) return dao::getError();

        return $result;
    }

    /**
     * Test getApiTokenByID method.
     *
     * @param  int $tokenID
     * @access public
     * @return object|false|array
     */
    public function getApiTokenByIDTest(int $tokenID): object|false|array
    {
        $result = $this->instance->getApiTokenByID($tokenID);
        if(dao::isError()) return dao::getError();

        return $result;
    }

    /**
     * Test prepareApiToken method.
     *
     * @param  object $token
     * @access public
     * @return object|array
     */
    public function prepareApiTokenTest(object $token): object|array
    {
        $result = $this->invokeArgs('prepareApiToken', array($token));
        if(dao::isError()) return dao::getError();

        return $result;
    }

    /**
     * Test revokeApiToken method.
     *
     * @param  int $tokenID
     * @access public
     * @return bool|array
     */
    public function revokeApiTokenTest(int $tokenID): bool|array
    {
        $result = $this->instance->revokeApiToken($tokenID);
        if(dao::isError()) return dao::getError();

        return $result;
    }

    /**
     * Test create an API token.
     *
     * @param  string      $account
     * @param  string      $createdBy
     * @param  string|null $expiresDate
     * @access public
     * @return array
     */
    public function createApiTokenTest(string $account, string $createdBy, ?string $expiresDate = null): array
    {
        $service = $this->instance->app->service('apitoken');
        $token   = $service->issue($account, $createdBy, $expiresDate);
        return array('token' => $token, 'error' => $service->lastError());
    }

    /**
     * Test authenticate an API token.
     *
     * @param  string $token
     * @access public
     * @return object|false
     */
    public function authenticateApiTokenTest(string $token): object|false
    {
        $service = $this->instance->app->service('apitoken');
        $result  = $service->authenticate($token);
        return $result ?: false;
    }

    /**
     * Test getApiTokenSearchQuery method.
     *
     * @param  string $browseType
     * @param  int    $queryID
     * @access public
     * @return string|array
     */
    public function getApiTokenSearchQueryTest(string $browseType, int $queryID): string|array
    {
        $result = $this->instance->getApiTokenSearchQuery($browseType, $queryID);
        if(dao::isError()) return dao::getError();

        return $result;
    }

    /**
     * Test buildApiTokenSearchForm method.
     *
     * @param  int    $queryID
     * @param  string $actionURL
     * @access public
     * @return array
     */
    public function buildApiTokenSearchFormTest(int $queryID, string $actionURL): array
    {
        unset($_SESSION['entryApiTokenSearchFunc'], $_SESSION['entryApiTokensearchParams']);

        $this->instance->app->loadConfig('entry', '', true);
        $this->instance->buildApiTokenSearchForm($queryID, $actionURL);
        if(dao::isError()) return dao::getError();

        return $_SESSION['entryApiTokensearchParams'] ?? array();
    }

    /**
     * Test getByKey method.
     *
     * @param  string $key
     * @access public
     * @return object|false|array
     */
    public function getByKeyTest(string $key): object|false|array
    {
        $result = $this->instance->getByKey($key);
        if(dao::isError()) return dao::getError();

        return $result;
    }

    /**
     * Test getLogs method.
     *
     * @param  int    $id
     * @param  string $orderBy
     * @param  object $pager
     * @access public
     * @return array
     */
    public function getLogsTest(int $id, string $orderBy = 'date_desc', ?object $pager = null): array
    {
        $result = $this->instance->getLogs($id, $orderBy, $pager);
        if(dao::isError()) return dao::getError();

        return $result;
    }

    /**
     * 测试判断操作是否可以点击。
     * Test judge an action is clickable or not.
     *
     * @param  object     $entry
     * @param  string     $action
     * @access public
     * @return int|array
     */
    public function isClickableTest(object $entry, string $action): int|array
    {
        $isClickable = $this->instance->isClickable($entry, $action);
        if(dao::isError()) return dao::getError();
        return $isClickable ? 1 : 0;
    }
}
