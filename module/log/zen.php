<?php
declare(strict_types=1);
/**
 * 日志查看器辅助逻辑。
 */
class logZen extends log
{
    protected function buildSearchForm(array $searchConfig, string|int $queryID, string $actionURL)
    {
        $searchConfig['queryID']   = (int)$queryID;
        $searchConfig['actionURL'] = $actionURL;
        if(isset($searchConfig['params']['level'])) $searchConfig['params']['level']['values'] = $this->lang->log->levelNameList;
        $this->loadModel('search')->setSearchParams($searchConfig);
    }

    public function buildBrowseMenu(string $currentTopic)
    {
        $topicList = isset($this->lang->log->topicList) && is_array($this->lang->log->topicList) ? $this->lang->log->topicList : array();
        $mainTabs  = isset($this->config->log->browseTabs) && is_array($this->config->log->browseTabs) ? $this->config->log->browseTabs : array();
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
            if(!isset($this->lang->log->moreSelects)) $this->lang->log->moreSelects = array();
            $this->lang->log->moreSelects['browse']['more'] = $moreItems;
        }
        $this->lang->log->featureBar['browse'] = $featureBar;
    }

    public function getBrowseTopics(): array
    {
        $topics = array_keys($this->app->service('log')->topicConfig());
        $hidden = isset($this->config->log->browseHiddenTopics) && is_array($this->config->log->browseHiddenTopics) ? $this->config->log->browseHiddenTopics : array();
        return array_values(array_diff($topics, $hidden));
    }

    public function getLogSearchFilters(int $queryID): array
    {
        $queryName = 'logForm';
        if($queryID)
        {
            $query = $this->loadModel('search')->getQuery($queryID);
            if($query) $this->session->set($queryName, $query->form);
        }

        $form = isset($this->session->$queryName) ? $this->session->$queryName : array();
        if(!is_array($form)) return array();

        $knownLevels = array('debug', 'info', 'notice', 'warning', 'error');
        $supportedOperators = array('=', 'include', 'belong');
        $levels = array();
        $filters = array();
        foreach($form as $item)
        {
            if(!is_array($item) || empty($item['value'])) continue;
            $field    = (string)($item['field'] ?? '');
            $operator = (string)($item['operator'] ?? '=');
            $value    = trim((string)$item['value']);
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
