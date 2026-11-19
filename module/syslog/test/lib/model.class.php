<?php
declare(strict_types=1);

require_once dirname(__FILE__, 5) . '/test/lib/test.class.php';

class syslogModelTest extends baseTest
{
    protected $moduleName = 'syslog';
    protected $className  = 'model';

    /**
     * 测试业务日志写入。
     *
     * @param  array  $fields
     * @param  string $message
     * @access public
     * @return bool
     */
    public function saveTest(array $fields, string $message = ''): bool
    {
        return $this->instance->save($fields, $message);
    }

    /**
     * 测试业务日志列表查询。
     *
     * @param  array  $filters
     * @param  int    $offset
     * @param  int    $limit
     * @param  string $orderBy
     * @access public
     * @return array
     */
    public function getListTest(array $filters, int $offset = 0, int $limit = 20, string $orderBy = 'time_desc'): array
    {
        return $this->instance->getList($filters, $offset, $limit, $orderBy);
    }

    /**
     * 测试查看器分页查询。
     *
     * @param  array  $filters
     * @param  int    $offset
     * @param  int    $limit
     * @param  string $orderBy
     * @access public
     * @return array
     */
    public function browseLogsTest(array $filters, int $offset = 0, int $limit = 20, string $orderBy = 'time_desc'): array
    {
        return $this->instance->browseLogs($filters, $offset, $limit, $orderBy);
    }

    /**
     * 测试查看器日志计数。
     *
     * @param  array $filters
     * @access public
     * @return int
     */
    public function countLogsTest(array $filters): int
    {
        return $this->instance->countLogs($filters);
    }

    /**
     * 测试按事件 ID 查询详情。
     *
     * @param  string $eventID
     * @access public
     * @return object|false
     */
    public function getByEventIDTest(string $eventID): object|false
    {
        return $this->instance->getByEventID($eventID);
    }

    /**
     * 测试按 requestID 查询日志及账号权限过滤。
     *
     * @param  string $requestID
     * @param  string $account
     * @access public
     * @return array
     */
    public function getByRequestIDTest(string $requestID, string $account = ''): array
    {
        return $this->instance->getByRequestID($requestID, $account);
    }

    /**
     * 测试 objectType 到 topic 的映射。
     *
     * @param  string $objectType
     * @access public
     * @return string
     */
    public function topicForObjectTypeTest(string $objectType): string
    {
        return $this->invokeArgs('topicForObjectType', array($objectType));
    }

    /**
     * 测试旧排序名归一化。
     *
     * @param  string $orderBy
     * @access public
     * @return string
     */
    public function normalizeOrderByTest(string $orderBy): string
    {
        return $this->invokeArgs('normalizeOrderBy', array($orderBy));
    }

    /**
     * 测试 topic 显示名。
     *
     * @param  string $topic
     * @access public
     * @return string
     */
    public function topicNameTest(string $topic): string
    {
        return $this->instance->topicName($topic);
    }

    /**
     * 测试日志级别展示类型。
     *
     * @param  string $level
     * @access public
     * @return string
     */
    public function getLevelTypeTest(string $level): string
    {
        return $this->instance->getLevelType($level);
    }

    /**
     * 测试本地存储能力声明。
     *
     * @access public
     * @return array
     */
    public function capabilitiesTest(): array
    {
        return $this->instance->capabilities();
    }
}
