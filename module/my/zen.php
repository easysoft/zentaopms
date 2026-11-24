<?php
declare(strict_types=1);
/**
 * The zen file of my module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Mengyi Liu <liumengyi@easycorp.ltd>
 * @package     my
 * @link        https://www.zentao.net
 */
class myZen extends my
{
    /**
     * 构造任务数据。
     * Build task data.
     *
     * @param  array     $tasks
     * @access protected
     * @return array
     */
    protected function buildTaskData(array $tasks): array
    {
        $parents = array();

        foreach($tasks as $task)
        {
            if(isset($tasks[$task->parent]) || $task->parent <= 0 || isset($parents[$task->parent])) continue;
            $parents[$task->parent] = $task->parent;
        }

        $parentPairs = $this->loadModel('task')->getPairsByIdList($parents);
        foreach($tasks as $task)
        {
            $task->estimate      = helper::formatHours($task->estimate);
            $task->consumed      = helper::formatHours($task->consumed);
            $task->left          = helper::formatHours($task->left);
            $task->status        = !empty($task->storyStatus) && $task->storyStatus == 'active' && $task->latestStoryVersion > $task->storyVersion && !in_array($task->status, array('cancel', 'closed')) ? 'changed' : $task->status;
            $task->canBeChanged  = common::canBeChanged('task', $task);
            $task->isChild       = false;
            $task->parentName    = '';
            $task->executionName = !empty($task->executionMultiple) ? $task->executionName : '';

            if($task->status == 'changed') $task->rawStatus = 'changed';
            if($task->parent > 0)
            {
                if(isset($tasks[$task->parent]))
                {
                    $tasks[$task->parent]->hasChild = true;
                }
                else
                {
                    $task->name    = zget($parentPairs, $task->parent, '') . ' / ' . $task->name;
                    $task->isChild = true;
                    $task->parent  = 0;
                }
            }
        }
        return $tasks;
    }

    /**
     * 构造用例数据。
     * Build case data.
     *
     * @param  array     $cases
     * @param  string    $type  assigntome|openedbyme
     * @access protected
     * @return array
     */
    protected function buildCaseData(array $cases, string $type): array
    {
        $cases = $this->loadModel('story')->checkNeedConfirm($cases);
        $cases = $this->loadModel('testcase')->appendData($cases, $type == 'assigntome' ? 'run' : 'case');
        $users = $this->loadModel('user')->getPairs('noletter');

        $failCount = 0;
        foreach($cases as $case)
        {
            if($case->lastRunResult && $case->lastRunResult != 'pass') $failCount ++;
            if($case->needconfirm)
            {
                $case->status = 'changed';
            }
            else if(isset($case->fromCaseVersion) and $case->fromCaseVersion > $case->version and !$case->needconfirm)
            {
                $case->status = 'casechanged';
            }
            if(!$case->lastRunResult) $case->lastRunResult = $this->lang->testcase->unexecuted;

            $stages         = array();
            $reviewedByList = array();
            foreach(explode(',', $case->stage) as $stage) $stages[] = zget($this->lang->testcase->stageList, $stage, '');
            foreach(explode(',', $case->reviewedBy) as $reviewedBy) $reviewedByList[] = zget($users, $reviewedBy, '');
            $case->stage      = implode(',', array_filter($stages));
            $case->reviewedBy = implode(',', array_filter($reviewedByList));
        }

        $sceneIdList = array_unique(array_column($cases, 'scene'));
        $scenePairs  = $sceneIdList ? $this->loadModel('testcase')->getScenesName($sceneIdList) : array();
        $scenePairs[0] = '/';

        $this->view->failCount = $failCount;
        $this->view->scenePairs = $scenePairs;
        $this->view->stories = array('') + $this->loadModel('story')->getPairs();

        return $cases;
    }

    /**
     * 构造反馈关联的数据。
     * Build related data.
     *
     * @param  array     $feedbacks
     * @access protected
     * @return void
     */
    protected function assignRelatedData(array $feedbacks) : void
    {
        $storyIdList = $bugIdList = $todoIdList = $taskIdList = $ticketIdList = array();
        foreach($feedbacks as $feedback)
        {
            if($feedback->solution == 'tobug')   $bugIdList[]    = $feedback->result;
            if($feedback->solution == 'tostory') $storyIdList[]  = $feedback->result;
            if($feedback->solution == 'totodo')  $todoIdList[]   = $feedback->result;
            if($feedback->solution == 'totask')  $taskIdList[]   = $feedback->result;
            if($feedback->solution == 'ticket')  $ticketIdList[] = $feedback->result;
        }
        $bugs    = $bugIdList    ? $this->loadModel('bug')->getByIdList($bugIdList) : array();
        $stories = $storyIdList  ? $this->loadModel('story')->getByList($storyIdList) : array();
        $todos   = $todoIdList   ? $this->loadModel('todo')->getByList($todoIdList) : array();
        $tasks   = $taskIdList   ? $this->loadModel('task')->getByIdList($taskIdList) : array();
        $tickets = $ticketIdList ? $this->loadModel('ticket')->getByList($ticketIdList) : array();

        $this->view->bugs    = $bugs;
        $this->view->todos   = $todos;
        $this->view->stories = $stories;
        $this->view->tasks   = $tasks;
        $this->view->tickets = $tickets;
    }

    /**
     * 构造反馈的搜索表单。
     * Build search form for feedback.
     *
     * @param  int       $queryID
     * @param  string    $orderBy
     * @access protected
     * @return void
     */
    protected function buildSearchFormForFeedback(int $queryID, string $orderBy): void
    {
        $rawMethod = $this->app->rawMethod;
        $this->config->feedback->search['module']    = $rawMethod . 'Feedback';
        $this->config->feedback->search['actionURL'] = inlink($rawMethod, "mode=feedback&browseType=bysearch&param=myQueryID&orderBy={$orderBy}");
        $this->config->feedback->search['queryID']   = $queryID;
        $this->config->feedback->search['params']['product']['values']     = $this->loadModel('product')->getPairs();
        $this->config->feedback->search['params']['module']['values']      = $this->loadModel('tree')->getOptionMenu(0, 'feedback', 0);
        $this->config->feedback->search['params']['processedBy']['values'] = $this->loadModel('feedback')->getFeedbackPairs('admin');

        if($rawMethod == 'work')
        {
            unset($this->config->feedback->search['fields']['assignedTo']);
            unset($this->config->feedback->search['fields']['closedBy']);
            unset($this->config->feedback->search['fields']['closedDate']);
            unset($this->config->feedback->search['fields']['closedReason']);
            unset($this->config->feedback->search['fields']['processedBy']);
            unset($this->config->feedback->search['fields']['processedDate']);
            unset($this->config->feedback->search['fields']['solution']);
        }

        $this->loadModel('search')->setSearchParams($this->config->feedback->search);
    }

    /**
     * 展示待处理的数量。
     * Show to-do work count.
     *
     * @param  string    $module
     * @param  int       $recTotal
     * @param  int       $recPerPage
     * @param  int       $pageID
     * @access public
     * @return array|int
     */
    public function showWorkCount($module = 'all', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1): int|array
    {
        /* Load pager. */
        $this->app->loadClass('pager', true);
        if($this->app->getViewType() == 'mhtml') $recPerPage = 10;
        $pager = pager::init($recTotal, $recPerPage, $pageID);

        $count = array('task' => 0, 'aitask' => 0, 'story' => 0, 'bug' => 0, 'testcase' => 0, 'testtask' => 0, 'requirement' => 0, 'issue' => 0, 'risk' => 0, 'reviewissue' => 0, 'nc' => 0, 'myMeeting' => 0, 'ticket' => 0, 'feedback' => 0);

        /* Get the number of tasks assigned to me. */
        if($module == 'all' || $module == 'task')
        {
            $this->loadModel('task')->getUserTasks($this->app->user->account, 'assignedTo', 0, $pager);
            $count['task'] = $pager->recTotal;
        }

        /* Get the number of stories assigned to me. */
        if($module == 'all' || $module == 'story')
        {
            $pager->recTotal = 0;
            $this->loadModel('story')->getUserStories($this->app->user->account, 'assignedTo', 'id_desc', $pager, 'story', false, 'all');
            $assignedToStoryCount = $pager->recTotal;

            $pager->recTotal = 0;
            $this->story->getUserStories($this->app->user->account, 'reviewBy', 'id_desc', $pager, 'story', false, 'all');
            $reviewByStoryCount = $pager->recTotal;
            $count['story']     = $assignedToStoryCount + $reviewByStoryCount;
        }

        $isOpenedURAndSR = $this->config->URAndSR ? 1 : 0;
        if($isOpenedURAndSR && ($module == 'all' || $module == 'requirement'))
        {
            /* Get the number of requirements assigned to me. */
            $pager->recTotal = 0;
            $this->loadModel('story')->getUserStories($this->app->user->account, 'assignedTo', 'id_desc', $pager, 'requirement', false, 'all');
            $assignedRequirementCount = $pager->recTotal;

            $pager->recTotal = 0;
            $this->story->getUserStories($this->app->user->account, 'reviewBy', 'id_desc', $pager, 'requirement', false, 'all');
            $reviewByRequirementCount = $pager->recTotal;
            $count['requirement']     = $assignedRequirementCount + $reviewByRequirementCount;
        }

        if($this->config->enableER && ($module == 'all' || $module == 'epic'))
        {
            $pager->recTotal = 0;
            $this->loadModel('story')->getUserStories($this->app->user->account, 'assignedTo', 'id_desc', $pager, 'epic', false, 'all');
            $assignedEpicCount = $pager->recTotal;

            $pager->recTotal = 0;
            $this->story->getUserStories($this->app->user->account, 'reviewBy', 'id_desc', $pager, 'epic', false, 'all');
            $reviewByEpicCount = $pager->recTotal;
            $count['epic']     = $assignedEpicCount + $reviewByEpicCount;
        }

        /* Get the number of bugs assigned to me. */
        if($module == 'all' || $module == 'bug')
        {
            $pager->recTotal = 0;
            $this->loadModel('bug')->getUserBugs($this->app->user->account, 'assignedTo', 'id_desc', 0, $pager);
            $count['bug'] = $pager->recTotal;
        }

        /* Get the number of testcases assigned to me. */
        if($module == 'all' || $module == 'testcase')
        {
            $pager->recTotal = 0;
            $this->loadModel('testcase')->getByAssignedTo($this->app->user->account, 'skip', 'id_desc', $pager);
            $count['testcase'] = $pager->recTotal;
        }

        /* Get the number of testtasks assigned to me. */
        if($module == 'all' || $module == 'testtask')
        {
            $pager->recTotal = 0;
            $this->loadModel('testtask')->getByUser($this->app->user->account, $pager, 'id_desc', 'wait');
            $count['testtask'] = $pager->recTotal;
        }

        $pager->recTotal = 0;
        $count = $this->showWorkCountNotInOpen($module, $count, $pager);

        return $module == 'all' ? $count : zget($count, $module, 0);
    }

    /**
     * 展示非开源版的待处理的数量。
     * Show to-do work count that not in open edition.
     *
     * @param  string $module
     * @param  array  $count
     * @param  object $pager
     * @access public
     * @return array
     */
    protected function showWorkCountNotInOpen(string $module, array $count, object $pager): array
    {
        $isBiz = $this->config->edition == 'biz' ? 1 : 0;
        $isMax = $this->config->edition == 'max' ? 1 : 0;
        $isIPD = $this->config->edition == 'ipd' ? 1 : 0;

        if(!in_array($this->config->edition, array('open', 'gitfox')))
        {
            if(!empty($this->config->enableAITeammate) && ($module == 'all' || $module == 'aitask'))
            {
                $this->loadModel('aitask')->getList(0, 'done', 'id_desc', $pager, $this->app->user->account);
                $count['aitask'] = $pager->recTotal;
            }

            if($module == 'all' || $module == 'feedback')
            {
                $pager->recTotal = 0;
                $this->loadModel('feedback')->getList('assigntome', 'id_desc', $pager);
                $count['feedback'] = $pager->recTotal;
            }

            if($module == 'all' || $module == 'ticket')
            {
                $pager->recTotal = 0;
                $this->session->set('ticketBrowseType', 'assignedtome', 'feedback');
                $this->loadModel('ticket')->getList('assignedtome', 'id_desc', $pager);
                $count['ticket'] = $pager->recTotal;
            }

            $flows = $this->loadModel('my')->getFlowPairs();
            foreach($flows as $flowModule => $name)
            {
                if($module == 'all' || $module == $flowModule) $count[$flowModule] = $this->my->getAssignedFlowCount($flowModule);
            }
        }

        if($isMax || $isIPD)
        {
            if($this->config->vision != 'or')
            {
                /* Get the number of issues assigned to me. */
                if($module == 'all' || $module == 'issue')
                {
                    $pager->recTotal = 0;
                    $this->loadModel('issue')->getUserIssues('assignedTo', 0, $this->app->user->account, 'id_desc', $pager);
                    $count['issue'] = $pager->recTotal;
                }

                /* Get the number of risks assigned to me. */
                if($module == 'all' || $module == 'risk')
                {
                    $pager->recTotal = 0;
                    $this->loadModel('risk')->getUserRisks('assignedTo', $this->app->user->account, 'id_desc', $pager);
                    $count['risk'] = $pager->recTotal;
                }

                /* Get the number of reviewissues assigned to me. */
                if($module == 'all' || $module == 'reviewissue')
                {
                    $pager->recTotal = 0;
                    $this->loadModel('reviewissue')->getUserReviewissues('assignedTo', $this->app->user->account, 'id_desc', $pager);
                    $count['reviewissue'] = $pager->recTotal;
                }

                /* Get the number of nc assigned to me. */
                if($module == 'all' || $module == 'nc' || $module == 'auditplan')
                {
                    $pager->recTotal = 0;
                    $this->my->getNcList('assignedToMe', 'id_desc', $pager, 'active');
                    $ncCount = $pager->recTotal;

                    /* Get the number of nc assigned to me. */
                    $pager->recTotal = 0;
                    $this->loadModel('auditplan')->getList(0, 'project', 'myChecking', '', 'id_desc', $pager);
                    $auditplanCount     = $pager->recTotal;
                    $count['nc']        = $ncCount + $auditplanCount;
                    $count['auditplan'] = $ncCount + $auditplanCount;
                }

                /* Get the number of meetings assigned to me. */
                if($module == 'all' || $module == 'myMeeting')
                {
                    $pager->recTotal = 0;
                    $this->loadModel('meeting')->getListByUser('futureMeeting', 'id_desc', 0, $pager);
                    $count['myMeeting'] = $pager->recTotal;
                }
            }

            if($isIPD && $this->config->vision == 'or' && ($module == 'all' || $module == 'demand'))
            {
                /* Get the number of demands assigned to me. */
                $pager->recTotal = 0;
                $this->loadModel('demand')->getUserDemands($this->app->user->account, 'assignedTo', 'id_desc', $pager);
                $assignedToDemandCount = $pager->recTotal;

                /* Get the number of demands review by me. */
                $pager->recTotal = 0;
                $this->loadModel('demand')->getUserDemands($this->app->user->account, 'reviewBy', 'id_desc', $pager);
                $reviewByDemandCount = $pager->recTotal;

                $count['demand'] = $assignedToDemandCount + $reviewByDemandCount;
            }
        }

        $this->view->isBiz = $isBiz;
        $this->view->isMax = $isMax;
        $this->view->isIPD = $isIPD;

        return $count;
    }

    /**
     * 检查ssh公钥和名称格式是否正确
     * Check ssh public key and name format.
     *
     * @param  object $formData
     * @access public
     * @return bool
     */
    public function checkSSH(object $formData): bool
    {
        if(empty($formData->name) || empty($formData->publicKey)) return false;
        if(!preg_match('/^[a-zA-Z0-9\-_.$]+$/', $formData->name))
        {
            dao::$errors['name'][] = $this->lang->my->nameFormat;
        }

        $checkPrefix = false;
        foreach($this->config->my->publicKeyPrefix as $prefix)
        {
            if(strpos($formData->publicKey, $prefix) === 0) $checkPrefix = true;
        }
        if(!$checkPrefix) dao::$errors['publicKey'][] = $this->lang->my->sshKeyTip;

        return !dao::isError();
    }
}
