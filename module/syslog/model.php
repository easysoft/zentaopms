<?php
declare(strict_types=1);
/**
 * 统一 JSONL 日志模型。
 */
class syslogModel extends model
{
    /**
     * 业务/集成日志允许写入和查询的字段。
     */
    protected array $integrationFields = array('objectType', 'objectID', 'action', 'url', 'contentType', 'data', 'result');

    /**
     * 业务对象类型到统一 JSONL topic 的映射。
     */
    protected array $topicByObjectType = array(
        'webhook'        => 'webhook',
        'entry'          => 'entry_access',
        'reporttemplate' => 'report_generation',
    );

    /**
     * 写入一条 Webhook、应用接入或报告生成日志。
     *
     * @param  array  $fields  业务/集成日志字段
     * @param  string $message 日志消息，为空时从 result、url 或 objectType 推导
     * @access public
     * @return bool
     */
    public function save(array $fields, string $message = ''): bool
    {
        $data = array();
        foreach($this->integrationFields as $key)
        {
            if(isset($fields[$key])) $data[$key] = logRedact::stringify($fields[$key]);
        }
        if($message === '')
        {
            if(($data['result'] ?? '') !== '') $message = $data['result'];
            elseif(($data['url'] ?? '') !== '') $message = $data['url'];
            else $message = (string)($data['objectType'] ?? 'log');
        }

        $topic = $this->topicForObjectType((string)($data['objectType'] ?? ''));
        if($topic === '') return false;

        return $this->app->service('log')->send($message, array(
            'topic'  => $topic,
            'level'  => 'info',
            'fields' => $data,
        ));
    }

    /**
     * 查询 Webhook、应用接入和报告生成等业务/集成日志。
     *
     * filters 支持 topics、fields、日期、级别、账号、requestID 等 logReader 条件；
     * 未指定 topics 时根据 objectType 推导，缺省限定为三个业务 topic。
     *
     * @param  array  $filters
     * @param  int    $offset
     * @param  int    $limit
     * @param  string $orderBy
     * @access public
     * @return array{list:array,total:int,truncated:bool}
     */
    public function getList(array $filters = array(), int $offset = 0, int $limit = 20, string $orderBy = 'time_desc'): array
    {
        if(empty($filters['topics']))
        {
            $topics = $this->topicsForFilters($filters);
            if(empty($topics)) return array('list' => array(), 'total' => 0, 'truncated' => false);
            $filters['topics'] = $topics;
        }
        if(empty($filters['fromDate'])) $filters['fromDate'] = date('Ymd', strtotime('-' . $this->app->service('log')->retentionDays() . ' days'));
        $result = logReader::browse($filters, $offset, $limit, $this->normalizeOrderBy($orderBy));
        $list = array();
        foreach($result['list'] as $row) $list[] = $this->toLogObject($row);
        $result['list'] = $list;
        return $result;
    }

    /**
     * 将业务对象类型转换为 JSONL topic。
     *
     * @param  string $objectType
     * @access protected
     * @return string 未登记类型返回空串
     */
    protected function topicForObjectType(string $objectType): string
    {
        return $this->topicByObjectType[$objectType] ?? '';
    }

    /**
     * 根据业务日志过滤条件推导需要读取的 topic。
     *
     * @param  array $filters
     * @access protected
     * @return array
     */
    protected function topicsForFilters(array $filters): array
    {
        $objectType = isset($filters['fields']['objectType']) ? (string)$filters['fields']['objectType'] : '';
        if($objectType !== '')
        {
            $topic = $this->topicForObjectType($objectType);
            return $topic === '' ? array() : array($topic);
        }
        return array_values(array_unique(array_values($this->topicByObjectType)));
    }

    /**
     * 将历史 id/date/time 排序名归一化为 logReader 支持的时间排序。
     *
     * @param  string $orderBy
     * @access protected
     * @return string
     */
    protected function normalizeOrderBy(string $orderBy): string
    {
        return in_array($orderBy, array('date_asc', 'id_asc', 'time_asc'), true) ? 'time_asc' : 'time_desc';
    }

    /**
     * 将读取器事件转换为业务日志列表对象。
     *
     * 平铺 fields，并补齐列表依赖的 id/date 语义。
     *
     * @param  array $row
     * @access protected
     * @return object
     */
    protected function toLogObject(array $row): object
    {
        $log = (object)$row;
        $log->id   = (string)($row['eventID'] ?? '');
        $log->date = $this->localTime((string)($row['time'] ?? ''));
        foreach((array)($row['fields'] ?? array()) as $key => $value)
        {
            if($key !== '') $log->$key = is_scalar($value) ? (string)$value : logRedact::stringify($value);
        }
        return $log;
    }

    /**
     * 将事件 UTC 时间转换为本地时间。
     *
     * @param  string $time
     * @access protected
     * @return string 无法解析时原样返回
     */
    protected function localTime(string $time): string
    {
        if($time === '') return '';
        $timestamp = strtotime($time);
        return $timestamp === false ? $time : date('Y-m-d H:i:s', $timestamp);
    }

    /**
     * 返回本地文件存储支持的查询能力。
     *
     * @access public
     * @return array
     */
    public function capabilities(): array
    {
        return logReader::capabilities();
    }

    /**
     * 执行日志查看器分页查询。
     *
     * 返回原始日志行，供查看器保留 eventID、fields 等完整结构。
     *
     * @param  array  $filters
     * @param  int    $offset
     * @param  int    $limit
     * @param  string $orderBy
     * @access public
     * @return array{list:array,total:int,truncated:bool}
     */
    public function browseLogs(array $filters = array(), int $offset = 0, int $limit = 20, string $orderBy = 'time_desc'): array
    {
        return logReader::browse($filters, $offset, $limit, $orderBy);
    }

    /**
     * 统计查看器过滤条件下的日志总数。
     *
     * @param  array $filters
     * @access public
     * @return int
     */
    public function countLogs(array $filters = array()): int
    {
        return logReader::count($filters);
    }

    /**
     * 按事件 ID 获取一条日志详情。
     *
     * @param  string $eventID
     * @access public
     * @return object|false
     */
    public function getByEventID(string $eventID): object|false
    {
        $row = logReader::getByEventID($eventID);
        return $row ? (object)$row : false;
    }

    /**
     * 按 requestID 获取同一请求的日志。
     *
     * 传入 account 时只返回该账号产生的事件，以及账号字段为空的事件。
     *
     * @param  string $requestID
     * @param  string $account
     * @access public
     * @return array
     */
    public function getByRequestID(string $requestID, string $account = ''): array
    {
        $logs = array();
        foreach(logReader::getByRequestID($requestID, $account) as $row) $logs[] = (object)$row;
        return $logs;
    }

    /**
     * 获取 topic 的当前语言显示名。
     *
     * @param  string $topic
     * @access public
     * @return string 未配置语言项时返回原始 topic
     */
    public function topicName(string $topic): string
    {
        $list = isset($this->lang->syslog->topicList) && is_array($this->lang->syslog->topicList) ? $this->lang->syslog->topicList : array();
        return (string)($list[$topic] ?? $topic);
    }

    /**
     * 获取日志级别对应的 ZUI 展示类型。
     *
     * @param  string $level
     * @access public
     * @return string danger|warning|primary
     */
    public function getLevelType(string $level): string
    {
        if(in_array($level, array('error', 'fatal'), true)) return 'danger';
        if(in_array($level, array('warning', 'warn'), true)) return 'warning';
        return 'primary';
    }
}
