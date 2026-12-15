<?php
declare(strict_types=1);
/**
 * 日志查看器辅助逻辑。
 */
class syslogZen extends syslog
{
    protected function buildSearchForm(array $searchConfig, string|int $queryID, string $actionURL)
    {
        $searchConfig['queryID']   = (int)$queryID;
        $searchConfig['actionURL'] = $actionURL;
        if(isset($searchConfig['params']['level'])) $searchConfig['params']['level']['values'] = $this->lang->syslog->levelNameList;
        $this->loadModel('search')->setSearchParams($searchConfig);
    }

    public function buildBrowseMenu(string $currentTopic)
    {
        $topicList = isset($this->lang->syslog->topicList) && is_array($this->lang->syslog->topicList) ? $this->lang->syslog->topicList : array();
        $mainTabs  = isset($this->config->syslog->browseTabs) && is_array($this->config->syslog->browseTabs) ? $this->config->syslog->browseTabs : array();
        $topics    = $this->getBrowseTopics();

        $featureBar = array();
        $moreItems  = array();
        foreach($mainTabs as $topic)
        {
            if(!in_array($topic, $topics, true)) continue;
            $featureBar[$topic] = $topicList[$topic] ?? $topic;
        }
        foreach($topics as $topic)
        {
            if(in_array($topic, $mainTabs, true)) continue;
            $moreItems[$topic] = $topicList[$topic] ?? $topic;
        }
        if(!empty($moreItems))
        {
            $featureBar['more'] = $this->lang->more;
            if(!isset($this->lang->syslog->moreSelects)) $this->lang->syslog->moreSelects = array();
            $this->lang->syslog->moreSelects['browse']['more'] = $moreItems;
        }
        $this->lang->syslog->featureBar['browse'] = $featureBar;
    }

    public function getBrowseTopics(): array
    {
        $topics = array_keys($this->app->service('log')->topicConfig());
        $hidden = isset($this->config->syslog->browseHiddenTopics) && is_array($this->config->syslog->browseHiddenTopics) ? $this->config->syslog->browseHiddenTopics : array();
        return array_values(array_diff($topics, $hidden));
    }

    public function getLogSearchFilters(int $queryID): array
    {
        $queryName = 'syslogForm';
        if($queryID)
        {
            $query = $this->loadModel('search')->getQuery($queryID);
            if($query) $this->session->set($queryName, $query->form);
        }

        $form = $this->session->$queryName;
        if(!is_array($form)) return array();

        $knownLevels = array('debug', 'info', 'notice', 'warning', 'error');
        $supportedOperators = array('=', 'include', 'belong');
        $levels = array();
        $filters = array();
        foreach($form as $item)
        {
            if(!is_array($item) || !isset($item['value'])) continue;
            $field    = (string)($item['field'] ?? '');
            $operator = (string)($item['operator'] ?? '=');
            $value    = $item['value'];
            if(is_array($value))
            {
                $values = array();
                foreach($value as $part)
                {
                    if(!is_scalar($part)) continue;
                    $part = trim((string)$part);
                    if($part !== '') $values[] = $part;
                }
                $value = implode(',', $values);
            }
            $value = trim((string)$value);
            if($value === '') continue;

            if($field === 'level')
            {
                if(!in_array($operator, $supportedOperators, true)) continue;
                foreach(explode(',', $value) as $level)
                {
                    $level = trim($level);
                    if(in_array($level, $knownLevels, true)) $levels[$level] = $level;
                }
                continue;
            }
            if(in_array($field, array('module', 'account', 'requestID', 'message'), true))
            {
                if(!in_array($operator, $supportedOperators, true)) continue;
                if($field === 'account' && $value === '$@me') $value = (string)$this->app->user->account;
                $filters[$field] = substr($value, 0, 255);
            }
        }
        if(!empty($levels)) $filters['levels'] = array_values($levels);
        return $filters;
    }
}
