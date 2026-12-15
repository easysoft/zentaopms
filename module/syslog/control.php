<?php
declare(strict_types=1);
/**
 * 统一 JSONL 日志查看器。
 */
class syslog extends control
{
    /**
     * 浏览 JSONL 日志。
     * Browse JSONL logs.
     *
     * @param  string $type
     * @param  string $queryID
     * @param  string $topic
     * @param  string $fromDate
     * @param  string $toDate
     * @param  string $dedupe
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function browse(string $type = 'all', string $queryID = '', string $topic = '', string $fromDate = '', string $toDate = '', string $dedupe = '', string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $queryID = $type === 'bysearch' ? (int)$queryID : 0;
        $caps    = $this->syslog->capabilities();
        $orderBy = $this->normalizeOrderBy($orderBy);
        $topic   = $this->getBrowseTopic($topic);
        $window  = $this->getBrowseWindow($fromDate, $toDate);
        $dedupe  = !empty($caps['dedupe']) && $this->hasDedupe($dedupe);

        $actionURL = $this->createLink('syslog', 'browse', array(
            'type'     => 'bysearch',
            'queryID'  => 'myQueryID',
            'topic'    => $topic,
            'fromDate' => $window['fromParam'],
            'toDate'   => $window['toParam'],
            'dedupe'   => $dedupe ? 1 : '',
            'orderBy'  => $orderBy,
        ));
        $this->syslogZen->buildSearchForm($this->config->syslog->search, $queryID, $actionURL);
        $this->syslogZen->buildBrowseMenu($topic);

        $filters = $this->getBrowseFilters();
        if($type === 'bysearch') $filters = array_merge($this->syslogZen->getLogSearchFilters($queryID), $filters);
        if($dedupe) $filters['dedupe'] = true;
        $filters['topics']   = array($topic);
        $filters['fromDate'] = str_replace('-', '', $window['from']);
        $filters['toDate']   = str_replace('-', '', $window['to']);

        $fullScan = !empty($filters['dedupe']) || !in_array($orderBy, array('time_desc', 'time_asc'), true);
        $maxRows  = (int)($caps['maxPageRows'] ?? 0);
        $offset   = max(0, ($pager->pageID - 1) * $pager->recPerPage);
        $result   = $this->syslog->browseLogs($filters, $offset, $pager->recPerPage, $orderBy);

        $realTotal = $fullScan || !empty($caps['exactBrowseTotal']) ? (int)$result['total'] : $this->syslog->countLogs($filters);
        $pageTotal = $maxRows > 0 && $realTotal > $maxRows ? $maxRows : $realTotal;
        $capped    = $pageTotal < $realTotal || ($fullScan && !empty($result['truncated']));
        $cappedInfo = array(
            'total'     => $realTotal,
            'limit'     => $maxRows,
            'truncated' => !empty($result['truncated']),
        );

        $pager->recTotal = $pageTotal;
        $pager->setPageTotal();
        if($pager->pageID > $pager->pageTotal)
        {
            $pager->pageID = max(1, $pager->pageTotal);
            $pager->setPageTotal();
            $offset = max(0, ($pager->pageID - 1) * $pager->recPerPage);
            $result = $this->syslog->browseLogs($filters, $offset, $pager->recPerPage, $orderBy);
        }

        $queryVars = array(
            'type'     => $type,
            'queryID'  => $queryID,
            'topic'    => $topic,
            'fromDate' => $window['fromParam'],
            'toDate'   => $window['toParam'],
            'dedupe'   => $dedupe ? 1 : '',
        );

        $logList = array();
        foreach($result['list'] as $row)
        {
            $log = (object)$row;
            $log->levelName    = $this->levelName((string)$log->level);
            $log->levelType    = $this->syslog->getLevelType((string)$log->level);
            $log->topicName    = $this->syslog->topicName((string)$log->topic);
            $log->moduleMethod = logRows::moduleMethod($log);
            $log->timeLabel    = $this->formatTime((string)($log->time ?? ''));
            $logList[] = $log;
        }

        $this->view->title           = $this->lang->syslog->common . $this->lang->hyphen . $this->lang->syslog->browse;
        $this->view->logList         = $logList;
        $this->view->pager           = $pager;
        $this->view->orderBy         = $orderBy;
        $this->view->filters         = $filters;
        $this->view->type            = $type;
        $this->view->queryID         = $queryID;
        $this->view->queryVars       = $queryVars;
        $this->view->dedupe          = $dedupe;
        $this->view->topic           = $topic;
        $this->view->fromDate        = $window['from'];
        $this->view->toDate          = $window['to'];
        $this->view->minDate         = $window['min'];
        $this->view->maxDate         = $window['max'];
        $this->view->dedupeSupported = !empty($caps['dedupe']);
        $this->view->canSort         = !empty($caps['orderBy']);
        $this->view->capped          = $capped;
        $this->view->cappedInfo      = $cappedInfo;
        $this->display();
    }

    /**
     * 设置日志保存天数并立即清理过期日志。
     * Set log retention days and clean expired logs.
     *
     * @access public
     * @return void
     */
    public function setting()
    {
        if($_POST)
        {
            $days = form::data()->get()->days;
            if(!validater::checkInt($days, 1))
            {
                return $this->send(array('result' => 'fail', 'message' => array('days' => $this->lang->syslog->saveDaysRange)));
            }

            $days = (int)$days;
            if(!$this->loadModel('setting')->setItem('system.common.logRetentionDays', (string)$days) || dao::isError())
            {
                return $this->send(array('result' => 'fail', 'message' => dao::getError()));
            }

            $this->config->logRetentionDays = $days;
            $log = $this->app->service('log');
            $log->setRetentionDays($days);
            $log->prune();
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true, 'closeModal' => true));
        }

        $this->view->title    = $this->lang->syslog->setting;
        $this->view->saveDays = $this->app->service('log')->retentionDays();
        $this->display();
    }

    /**
     * 查看单条日志详情。
     * View a log entry.
     *
     * @param  string $eventID
     * @access public
     * @return void
     */
    public function view(string $eventID = '')
    {
        if($eventID === '') return $this->sendError($this->lang->syslog->notFound);
        $log = $this->syslog->getByEventID($eventID);
        if(!$log) return $this->sendError($this->lang->syslog->notFound);
        foreach((array)($log->fields ?? array()) as $key => $value)
        {
            if($key === '' || property_exists($log, $key)) continue;
            $log->$key = $value;
        }
        $log->moduleMethod = logRows::moduleMethod($log);

        $log->levelName = $this->levelName((string)$log->level);
        $log->levelType = $this->syslog->getLevelType((string)$log->level);
        $log->topicName = $this->syslog->topicName((string)$log->topic);
        $log->timeLabel = $this->formatTime((string)($log->time ?? ''));
        if(isset($log->firstTime)) $log->firstTimeLabel = $this->formatTime((string)$log->firstTime);
        if(isset($log->lastTime))  $log->lastTimeLabel  = $this->formatTime((string)$log->lastTime);

        $this->view->title = $this->lang->syslog->view;
        $this->view->log   = $log;
        $this->display();
    }

    /**
     * 根据请求ID获取日志。
     * Get logs by request ID.
     *
     * @param  string $requestID 已经过 safe64 编码的请求ID。
     * @access public
     * @return void
     */
    public function ajaxGetLog(string $requestID = '')
    {
        $requestID = helper::safe64Decode($requestID);
        if($requestID === '') return $this->send(array('result' => 'fail', 'message' => $this->lang->syslog->notFound));

        $account = (string)($this->app->user->account ?? '');
        $isAdmin = !empty($this->app->user->admin);
        $logs    = $this->syslog->getByRequestID($requestID, $isAdmin ? '' : $account);
        if(empty($logs)) return $this->send(array('result' => 'fail', 'message' => $this->lang->syslog->notFound));
        foreach($logs as $log)
        {
            $log->levelName = $this->levelName((string)$log->level);
            $log->levelType = $this->syslog->getLevelType((string)$log->level);
            $log->topicName = $this->syslog->topicName((string)$log->topic);
            $log->moduleMethod = logRows::moduleMethod($log);
        }
        return $this->send(array('result' => 'success', 'data' => $logs));
    }

    /**
     * 清理超过保留期的日志文件。
     * Delete expired log files.
     *
     * @access public
     * @return bool
     */
    public function deleteExpired()
    {
        $this->app->service('log')->prune();
        return true;
    }

    /**
     * 获取日志级别的显示名称。
     * Get the display name of a log level.
     *
     * @param  string $level
     * @access protected
     * @return string
     */
    protected function levelName(string $level): string
    {
        return isset($this->lang->syslog->levelNameList[$level]) ? $this->lang->syslog->levelNameList[$level] : $level;
    }

    /**
     * 获取日志浏览过滤条件。
     * Get log browse filters.
     *
     * @access protected
     * @return array
     */
    protected function getBrowseFilters(): array
    {
        $filters = array();
        $knownLevels = array('debug', 'info', 'notice', 'warning', 'error');
        $levels = isset($_GET['level']) ? $_GET['level'] : array();
        if(is_string($levels)) $levels = array_filter(explode(',', $levels));
        $levels = array_values(array_intersect((array)$levels, $knownLevels));
        if(!empty($levels)) $filters['levels'] = $levels;
        foreach(array('module', 'method', 'account', 'requestID', 'message') as $key)
        {
            $value = trim((string)zget($_GET, $key, ''));
            if($value !== '') $filters[$key] = substr($value, 0, 255);
        }
        return $filters;
    }

    /**
     * 获取并校验当前浏览的日志主题。
     * Get and validate the current browse topic.
     *
     * @param  string $topic
     * @access protected
     * @return string
     */
    protected function getBrowseTopic(string $topic = ''): string
    {
        $topics = $this->syslogZen->getBrowseTopics();
        if($topic === '') $topic = (string)zget($_GET, 'topic', '');
        $topic = trim($topic);
        if($topic !== '' && in_array($topic, $topics, true)) return $topic;
        return in_array('error', $topics, true) ? 'error' : (string)reset($topics);
    }

    /**
     * 获取并校验日志查询日期范围。
     * Get and validate the log query date range.
     *
     * @param  string $fromDate
     * @param  string $toDate
     * @access protected
     * @return array
     */
    protected function getBrowseWindow(string $fromDate = '', string $toDate = ''): array
    {
        $maxDate = date(DT_DATE1);
        $minDate = date(DT_DATE1, strtotime('-' . ($this->app->service('log')->retentionDays() - 1) . ' days'));
        if($fromDate === '') $fromDate = (string)zget($_GET, 'fromDate', '');
        if($toDate === '')   $toDate   = (string)zget($_GET, 'toDate', '');

        $from = $this->normalizeDate($fromDate);
        $to   = $this->normalizeDate($toDate);
        if($from === '') $from = date(DT_DATE1, strtotime('yesterday'));
        if($to === '')   $to   = $maxDate;
        if($from > $to) { $swap = $from; $from = $to; $to = $swap; }
        if($from < $minDate) $from = $minDate;
        if($to > $maxDate)   $to   = $maxDate;
        if($from > $to)      $from = $to;

        return array('from' => $from, 'to' => $to, 'min' => $minDate, 'max' => $maxDate, 'fromParam' => str_replace('-', '', $from), 'toParam' => str_replace('-', '', $to));
    }

    /**
     * 判断是否启用日志去重。
     * Check whether log deduplication is enabled.
     *
     * @param  string $dedupe
     * @access protected
     * @return bool
     */
    protected function hasDedupe(string $dedupe = ''): bool
    {
        if($dedupe !== '') return !empty($dedupe);
        return !empty(zget($_GET, 'dedupe', 0));
    }

    /**
     * 将日期参数规范为 Y-m-d 格式。
     * Normalize a date parameter to Y-m-d.
     *
     * @param  string $date
     * @access protected
     * @return string
     */
    protected function normalizeDate(string $date): string
    {
        $date = trim($date);
        if($date === '') return '';
        if(preg_match('/^\d{8}$/', $date)) return date(DT_DATE1, strtotime($date));
        $timestamp = strtotime($date);
        return $timestamp === false ? '' : date(DT_DATE1, $timestamp);
    }

    /**
     * 规范并校验日志排序字段。
     * Normalize and validate the log sort field.
     *
     * @param  string $orderBy
     * @access protected
     * @return string
     */
    protected function normalizeOrderBy(string $orderBy): string
    {
        if($orderBy === 'id_desc' || $orderBy === 'id_asc') return 'time_desc';
        $columns = array('time', 'level', 'topic', 'module', 'account', 'date');
        $direction = '';
        if(str_ends_with($orderBy, '_desc')) $direction = '_desc';
        elseif(str_ends_with($orderBy, '_asc')) $direction = '_asc';
        $base = $direction !== '' ? substr($orderBy, 0, -strlen($direction)) : $orderBy;
        if(!in_array($base, $columns, true)) return 'time_desc';
        return $base . ($direction === '_asc' ? '_asc' : '_desc');
    }

    /**
     * 格式化日志时间。
     * Format a log timestamp.
     *
     * @param  string $time
     * @access protected
     * @return string
     */
    protected function formatTime(string $time): string
    {
        if($time === '') return '';
        $timestamp = strtotime($time);
        return $timestamp === false ? $time : date('Y-m-d H:i:s', $timestamp);
    }
}
