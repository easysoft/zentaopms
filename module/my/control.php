<?php
declare(strict_types=1);
/**
 * The control file of dashboard module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.cnezsoft.com)
 * @license     ZPL(http://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Chunsheng Wang <chunsheng@cnezsoft.com>
 * @package     dashboard
 * @version     $Id: control.php 5020 2013-07-05 02:03:26Z wyd621@gmail.com $
 * @link        https://www.zentao.net
 */
class my extends control
{
    /**
     * Construct function.
     *
     * @access public
     * @return void
     */
    public function __construct($module = '', $method = '')
    {
        parent::__construct($module, $method);
        $this->loadModel('user');
        $this->loadModel('dept');
    }

    /**
     * Index page, goto todo.
     *
     * @access public
     * @return void
     */
    public function index()
    {
        $this->view->title = $this->lang->my->common;
        echo $this->fetch('block', 'dashboard', 'dashboard=my');
    }

    /**
     * 积分列表。
     * Get score list
     *
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function score(int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        $this->app->loadClass('pager', true);
        $pager  = new pager($recTotal, $recPerPage, $pageID);
        $scores = $this->loadModel('score')->getListByAccount($this->app->user->account, $pager);

        $this->view->title      = $this->lang->score->common;
        $this->view->user       = $this->user->getById($this->app->user->account);
        $this->view->pager      = $pager;
        $this->view->scores     = $scores;

        $this->display();
    }

    /**
     * 日程列表。
     * My calendar.
     *
     * @access public
     * @return void
     */
    public function calendar()
    {
        $this->locate($this->createLink('my', 'todo', 'browseType=all&status=all'));
    }

    /**
     * 待处理列表。
     * My work view.
     *
     * @param  string $mode
     * @param  string $browseType
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function work(string $mode = 'task', string $browseType = 'assignedTo', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        if(!in_array($this->config->edition, array('open', 'gitfox')))
        {
            $this->my->appendWorkFlowMenu();
            $flows = $this->my->getFlowPairs();
            if(isset($flows[$mode]))
            {
                echo $this->fetch('my', 'flow', "module={$mode}&type={$browseType}&param={$param}&orderBy={$orderBy}&recTotal={$recTotal}&recPerPage={$recPerPage}&pageID={$pageID}");
                return;
            }
        }

        if(in_array($mode, array('testcase', 'feedback')) && $browseType == 'assignedTo') $browseType = 'assigntome';
        if($mode == 'mymeeting' && $browseType == 'assignedTo') $browseType = 'futureMeeting';
        $this->lang->my->featureBar[$this->app->rawMethod] = $this->lang->my->featureBar[$this->app->rawMethod][strtolower($mode)];

        echo $this->fetch('my', $mode, "browseType={$browseType}&param={$param}&orderBy={$orderBy}&recTotal={$recTotal}&recPerPage={$recPerPage}&pageID={$pageID}");
    }

    /**
     * 贡献列表。
     * My contribute view.
     *
     * @param  string $mode
     * @param  string $browseType
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function contribute(string $mode = 'task', string $browseType = 'createdBy', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        if((in_array($mode, array('issue', 'risk', 'reviewissue'))) && $browseType == 'createdBy') $browseType = 'createdBy';
        if($mode == 'testtask' && $browseType == 'createdBy') $browseType = 'done';
        if(($mode == 'doc' || $mode == 'testcase') && $browseType == 'createdBy') $browseType = 'openedbyme';
        $this->lang->my->featureBar[$this->app->rawMethod] = $this->lang->my->featureBar[$this->app->rawMethod][strtolower($mode)];

        echo $this->fetch('my', $mode, "browseType={$browseType}&param={$param}&orderBy={$orderBy}&recTotal={$recTotal}&recPerPage={$recPerPage}&pageID={$pageID}");
    }

    /**
     * 待办列表。
     * My todos.
     *
     * @param  string $browseType
     * @param  string $status
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function todo(string $browseType = 'all', string $status = 'all', string $orderBy = "date_desc,status,begin", int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        /* Save session. */
        $uri = $this->app->getURI(true);
        $this->session->set('todoList',     $uri, 'my');
        $this->session->set('bugList',      $uri, 'my');
        $this->session->set('taskList',     $uri, 'my');
        $this->session->set('storyList',    $uri, 'my');
        $this->session->set('testtaskList', $uri, 'my');

        /* Load pager. */
        $this->app->loadClass('pager', true);
        if($this->app->getViewType() == 'mhtml') $recPerPage = 10;
        $pager = new pager($recTotal, $recPerPage, $pageID);

        /* Append id for second sort, get todos and tasks. */
        $sort = common::appendOrder($orderBy);
        if($browseType == 'before') $status = 'undone';
        if($browseType == 'all')    $status = 'noclosed';
        $todos = $this->loadModel('todo')->getList($browseType, $this->app->user->account, $status, 0, $pager, $sort);
        $tasks = $this->loadModel('task')->getUserSuspendedTasks($this->app->user->account);

        $count = array('wait' => 0, 'doing' => 0);
        foreach($todos as $key => $todo)
        {
            if($todo->type == 'task' && isset($tasks[$todo->objectID])) unset($todos[$key]);
            if($todo->status == 'wait' || $todo->status == 'doing')  $count[$todo->status] ++;
            if($todo->date == '2030-01-01') $todo->date = $this->lang->todo->future;
        }

        /* Assign. */
        $this->view->title        = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->todo;
        $this->view->todos        = $todos;
        $this->view->date         = (int)$browseType == 0 ? date(DT_DATE1) : date(DT_DATE1, strtotime($browseType));
        $this->view->browseType   = $browseType;
        $this->view->status       = $status;
        $this->view->users        = $this->user->getPairs('noletter');
        $this->view->account      = $this->app->user->account;
        $this->view->times        = date::buildTimeList($this->config->todo->times->begin, $this->config->todo->times->end, $this->config->todo->times->delta);
        $this->view->time         = date::now();
        $this->view->waitCount    = $count['wait'];
        $this->view->doingCount   = $count['doing'];
        $this->view->pager        = $pager;
        $this->view->orderBy      = $orderBy;
        $this->display();
    }

    /**
     * 需求列表。
     * My stories.
     *
     * @param  string $browseType
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function story(string $browseType = 'assignedTo', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        /* Save session. */
        if($this->app->viewType != 'json') $this->session->set('storyList', $this->app->getURI(true), 'my');

        /* Load pager. */
        $this->app->loadClass('pager', true);
        if($this->app->getViewType() == 'mhtml') $recPerPage = 10;
        $pager = pager::init($recTotal, $recPerPage, $pageID);

        /* Append id for second sort. */
        $sort = common::appendOrder($orderBy);
        if(strpos($sort, 'planTitle') !== false) $sort = str_replace('planTitle', 'plan', $sort);
        if(strpos($sort, 'pri_') !== false) $sort = str_replace('pri_', 'priOrder_', $sort);
        $queryID = $browseType == 'bysearch' ? (int)$param : 0;

        $this->loadModel('story');
        if($browseType == 'assignedBy')
        {
            $stories = $this->my->getAssignedByMe($this->app->user->account, $pager, $sort, 'story');
        }
        elseif($browseType == 'bysearch')
        {
            $stories = $this->my->getStoriesBySearch($queryID, $this->app->rawMethod, $sort, $pager);
        }
        else
        {
            $stories = $this->story->getUserStories($this->app->user->account, $browseType, $sort, $pager, 'story', false, 'all');
        }
        if(!empty($stories)) $stories = $this->story->mergeReviewer($stories);

        foreach($stories as $story) $story->estimate = helper::formatHours((float)$story->estimate) . $this->config->hourUnit;

        /* 补充TBC、关联对象列数据。 */
        if(!empty($stories))
        {
            $storyIdList = array_keys($stories);
            $storyTasks  = $this->loadModel('task')->getStoryTaskCounts($storyIdList);
            $storyBugs   = $this->loadModel('bug')->getStoryBugCounts($storyIdList);
            $storyCases  = $this->loadModel('testcase')->getStoryCaseCounts($storyIdList);

            $relatedObjectList = array();
            if($this->config->edition != 'open')
            {
                $this->loadModel('custom');
                $relatedObjectList = $this->custom->getRelatedObjectList($storyIdList, 'story', 'byRelation', true);
            }

            foreach($stories as $story)
            {
                $story->taskCount     = zget($storyTasks, $story->id, 0);
                $story->bugCount      = zget($storyBugs,  $story->id, 0);
                $story->caseCount     = zget($storyCases, $story->id, 0);
                $story->relatedObject = zget($relatedObjectList, $story->id, 0);
                $story->productTitle  = htmlspecialchars_decode((string)$story->productTitle, ENT_QUOTES);
            }
        }

         /* Build the search form. */
        $currentMethod = $this->app->rawMethod;
        $actionURL     = $this->createLink('my', $currentMethod, "mode=story&browseType=bysearch&param=myQueryID&orderBy={$orderBy}&recTotal={$recTotal}&recPerPage={$recPerPage}&pageID={$pageID}");
        $this->my->buildStorySearchForm($queryID, $actionURL, $currentMethod);

        $this->myZen->showWorkCount($recTotal, $recPerPage, $pageID);

        /* Assign. */
        $this->view->title      = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->story;
        $this->view->stories    = $stories;
        $this->view->users      = $this->user->getPairs('noletter');
        $this->view->browseType = $browseType;
        $this->view->param      = $param;
        $this->view->mode       = 'story';
        $this->view->pager      = $pager;
        $this->view->orderBy    = $orderBy;
        $this->view->gradeGroup = $this->story->getGradeGroup();
        $this->view->showGrade  = $this->config->edition == 'ipd';
        $this->display();
    }

    /**
     * 业务需求列表。
     * My epics.
     *
     * @param  string $browseType
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function epic(string $browseType = 'assignedTo', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        /* Save session. */
        if($this->app->viewType != 'json') $this->session->set('storyList', $this->app->getURI(true), 'my');

        /* Load pager. */
        $this->app->loadClass('pager', true);
        if($this->app->getViewType() == 'mhtml') $recPerPage = 10;
        $pager = pager::init($recTotal, $recPerPage, $pageID);

        /* Append id for second sort. */
        $sort = common::appendOrder($orderBy);
        if(strpos($sort, 'productTitle') !== false) $sort = str_replace('productTitle', 'product', $sort);
        if(strpos($sort, 'pri_') !== false) $sort = str_replace('pri_', 'priOrder_', $sort);
        $queryID = ($browseType == 'bysearch') ? (int)$param : 0;

        $this->loadModel('story');
        $this->loadModel('epic');
        if($browseType == 'assignedBy')
        {
            $stories = $this->my->getAssignedByMe($this->app->user->account, $pager, $sort, 'epic');
        }
        elseif($browseType == 'bysearch')
        {
            $stories = $this->my->getEpicsBySearch($queryID, $this->app->rawMethod, $sort, $pager);
        }
        else
        {
            $stories = $this->story->getUserStories($this->app->user->account, $browseType, $sort, $pager, 'epic', false, 'all');
        }
        if(!empty($stories)) $stories = $this->story->mergeReviewer($stories);

        foreach($stories as $story) $story->estimate = helper::formatHours((float)$story->estimate) . $this->config->hourUnit;

        /* 补充关联对象列数据。 */
        if(!empty($stories))
        {
            $storyIdList = array_keys($stories);

            $relatedObjectList = array();
            if($this->config->edition != 'open')
            {
                $this->loadModel('custom');
                $relatedObjectList = $this->custom->getRelatedObjectList($storyIdList, 'epic', 'byRelation', true);
            }

            foreach($stories as $story)
            {
                $story->relatedObject = zget($relatedObjectList, $story->id, 0);
            }
        }

         /* Build the search form. */
        $currentMethod = $this->app->rawMethod;
        $actionURL     = $this->createLink('my', $currentMethod, "mode=epic&browseType=bysearch&param=myQueryID&orderBy={$orderBy}&recTotal={$recTotal}&recPerPage={$recPerPage}&pageID={$pageID}");
        $this->my->buildEpicSearchForm($queryID, $actionURL, $currentMethod);

        $this->myZen->showWorkCount($recTotal, $recPerPage, $pageID);

        /* Assign. */
        $this->view->title      = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->story;
        $this->view->stories    = $stories;
        $this->view->users      = $this->user->getPairs('noletter');
        $this->view->browseType = $browseType;
        $this->view->param      = $param;
        $this->view->mode       = 'epic';
        $this->view->pager      = $pager;
        $this->view->orderBy    = $orderBy;
        $this->view->gradeGroup = $this->story->getGradeGroup();
        $this->view->showGrade  = $this->config->edition == 'ipd';
        $this->display();
    }

    /**
     * 用户需求列表。
     * My requirements.
     *
     * @param  string $browseType
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function requirement(string $browseType = 'assignedTo', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        /* Save session. */
        if($this->app->viewType != 'json') $this->session->set('storyList', $this->app->getURI(true), 'my');

        /* Load pager. */
        $this->app->loadClass('pager', true);
        if($this->app->getViewType() == 'mhtml') $recPerPage = 10;
        $pager = pager::init($recTotal, $recPerPage, $pageID);

        /* Append id for second sort. */
        $sort = common::appendOrder($orderBy);
        if(strpos($sort, 'planTitle') !== false) $sort = str_replace('planTitle', 'plan', $sort);
        if(strpos($sort, 'productTitle') !== false) $sort = str_replace('productTitle', 'product', $sort);
        if(strpos($sort, 'pri_') !== false) $sort = str_replace('pri_', 'priOrder_', $sort);
        $queryID = ($browseType == 'bysearch') ? (int)$param : 0;

        $this->loadModel('story');
        $this->loadModel('requirement');
        if($browseType == 'assignedBy')
        {
            $stories = $this->my->getAssignedByMe($this->app->user->account, $pager, $sort, 'requirement');
        }
        elseif($browseType == 'bysearch')
        {
            $stories = $this->my->getRequirementsBySearch($queryID, $this->app->rawMethod, $sort, $pager);
        }
        else
        {
            $stories = $this->story->getUserStories($this->app->user->account, $browseType, $sort, $pager, 'requirement', false, 'all');
        }
        if(!empty($stories)) $stories = $this->story->mergeReviewer($stories);

        foreach($stories as $story) $story->estimate = helper::formatHours((float)$story->estimate) . $this->config->hourUnit;

        /* 补充关联对象列数据。 */
        if(!empty($stories))
        {
            $storyIdList = array_keys($stories);

            $relatedObjectList = array();
            if($this->config->edition != 'open')
            {
                $this->loadModel('custom');
                $relatedObjectList = $this->custom->getRelatedObjectList($storyIdList, 'requirement', 'byRelation', true);
            }

            foreach($stories as $story)
            {
                $story->relatedObject = zget($relatedObjectList, $story->id, 0);
            }
        }

         /* Build the search form. */
        $currentMethod = $this->app->rawMethod;
        $actionURL     = $this->createLink('my', $currentMethod, "mode=requirement&browseType=bysearch&param=myQueryID&orderBy={$orderBy}&recTotal={$recTotal}&recPerPage={$recPerPage}&pageID={$pageID}");
        $this->my->buildRequirementSearchForm($queryID, $actionURL, $currentMethod);

        $this->myZen->showWorkCount($recTotal, $recPerPage, $pageID);

        /* Assign. */
        $this->view->title      = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->story;
        $this->view->stories    = $stories;
        $this->view->users      = $this->user->getPairs('noletter');
        $this->view->browseType = $browseType;
        $this->view->param      = $param;
        $this->view->mode       = 'requirement';
        $this->view->pager      = $pager;
        $this->view->orderBy    = $orderBy;
        $this->view->gradeGroup = $this->story->getGradeGroup();
        $this->view->showGrade  = $this->config->edition == 'ipd';
        $this->display();
    }

    /**
     * 任务列表。
     * My tasks
     *
     * @param  string $type
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function task(string $browseType = 'assignedTo', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        /* Save session. */
        if($browseType != 'bysearch')            $this->session->set('myTaskType', $browseType);
        if($this->app->viewType != 'json') $this->session->set('taskList', $this->app->getURI(true), 'my');

        /* Load pager. */
        $this->app->loadClass('pager', true);
        if($this->app->getViewType() == 'mhtml') $recPerPage = 10;
        $pager = pager::init($recTotal, $recPerPage, $pageID);

        /* append id for second sort. */
        $sort = common::appendOrder($orderBy);
        if(strpos($orderBy, 'estimateLabel') !== false || strpos($orderBy, 'consumedLabel') !== false || strpos($orderBy, 'leftLabel') !== false) $sort = str_replace('Label', '', $sort);

        /* Get tasks. */
        $this->loadModel('task');
        $queryID = $browseType == 'bysearch' ? (int)$param : 0;
        if($browseType == 'assignedBy')
        {
            $tasks = $this->my->getAssignedByMe($this->app->user->account, $pager, $sort, 'task');
        }
        elseif($browseType == 'bysearch')
        {
            $tasks = $this->my->getTasksBySearch($this->app->user->account, 0, $pager, $sort, $queryID);
        }
        else
        {
            $tasks = $this->task->getUserTasks($this->app->user->account, $browseType, 0, $pager, $sort, $queryID);
        }
        $summary = $this->loadModel('execution')->summary($tasks);
        $tasks   = $this->myZen->buildTaskData($tasks);

        $actionURL = $this->createLink('my', $this->app->rawMethod, "mode=task&browseType=bysearch&queryID=myQueryID");
        $this->my->buildTaskSearchForm($queryID, $actionURL, $this->app->rawMethod . 'Task');

        $this->myZen->showWorkCount($recTotal, $recPerPage, $pageID);

        foreach($tasks as $task)
        {
            $task->projectName   = htmlspecialchars_decode((string)$task->projectName, ENT_QUOTES);
            $task->executionName = htmlspecialchars_decode((string)$task->executionName, ENT_QUOTES);
        }

        /* Assign. */
        $this->view->title      = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->task;
        $this->view->tabID      = 'task';
        $this->view->tasks      = $this->app->viewType == 'json' ?  array_values($tasks) : $tasks;
        $this->view->summary    = $summary;
        $this->view->browseType = $browseType;
        $this->view->kanbanList = $this->execution->getPairs(0, 'kanban');
        $this->view->users      = $this->user->getPairs('noletter');
        $this->view->pager      = $pager;
        $this->view->mode       = 'task';
        $this->view->orderBy    = $orderBy;
        $this->view->param      = $param;
        $this->display();
    }

    /**
     * bug 列表。
     * My bugs.
     *
     * @param  string $browseType
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function bug(string $browseType = 'assignedTo', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        /* Save session. load Lang. */
        $this->loadModel('bug');
        $queryID  = $browseType == 'bysearch' ? (int)$param : 0;
        if($browseType != 'bysearch')            $this->session->set('myBugType', $browseType);
        if($this->app->viewType != 'json') $this->session->set('bugList', $this->app->getURI(true), 'qa');

        /* Load pager. */
        $this->app->loadClass('pager', true);
        if($this->app->getViewType() == 'mhtml') $recPerPage = 10;
        $pager = pager::init($recTotal, $recPerPage, $pageID);

        /* Append id for second sort. */
        $sort = common::appendOrder($orderBy);
        if(strpos($sort, 'pri_') !== false) $sort = str_replace('pri_', 'priOrder_', $sort);
        if(strpos($sort, 'severity_') !== false) $sort = str_replace('severity_', 'severityOrder_', $sort);
        if($browseType == 'assignedBy')
        {
            $bugs = $this->my->getAssignedByMe($this->app->user->account, $pager, $sort, 'bug');
        }
        else
        {
            $bugs = $this->bug->getUserBugs($this->app->user->account, $browseType, $sort, 0, $pager, 0, $queryID);
        }
        $this->loadModel('common')->saveQueryCondition($this->dao->get(), 'bug', false);
        $bugs = $this->bug->batchAppendDelayedDays($bugs);
        $bugs = $this->bug->processBuildForBugs($bugs);
        $actionURL = $this->createLink('my', $this->app->rawMethod, "mode=bug&browseType=bysearch&queryID=myQueryID");
        $this->my->buildBugSearchForm($queryID, $actionURL);

        $this->myZen->showWorkCount($recTotal, $recPerPage, $pageID);

        if($browseType == 'resolvedBy')
        {
            $unclosedCount = 0;
            foreach($bugs as $bug)
            {
                if($bug->status != 'closed') $unclosedCount ++;
            }
            $this->view->summary        = sprintf($this->lang->bug->notice->unClosedSummary, count($bugs), $unclosedCount);
            $this->view->checkedSummary = str_replace('{total}', (string)count($bugs), $this->lang->bug->notice->checkedSummary);
        }

        /* 检查是否需要确认撤销/移除。*/
        /* Build confirmeObject. */
        if($this->config->edition == 'ipd') $bugs = $this->loadModel('story')->getAffectObject($bugs, 'bug');

        /* assign. */
        $this->view->title       = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->bug;
        $this->view->bugs        = $bugs;
        $this->view->users       = $this->user->getPairs('noletter');
        $this->view->memberPairs = $this->user->getPairs('noletter|nodeleted|noclosed');
        $this->view->tabID       = 'bug';
        $this->view->browseType  = $browseType;
        $this->view->recTotal    = $recTotal;
        $this->view->recPerPage  = $recPerPage;
        $this->view->pageID      = $pageID;
        $this->view->orderBy     = $orderBy;
        $this->view->pager       = $pager;
        $this->view->mode        = 'bug';
        $this->view->param       = $param;
        $this->display();
    }

    /**
     * 指派给我的问题列表。
     * The issues assigned to me.
     *
     * @param  string $browseType
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function assignedIssue(string $browseType = 'wait', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        if(!in_array($browseType, array('all', 'solved', 'closed'))) $browseType = 'wait';

        $this->app->loadLang('block');
        $this->app->loadLang('codescan');
        $this->app->loadConfig('codescan');

        /* Load pager. */
        $this->app->loadClass('pager', true);
        if($this->app->getViewType() == 'mhtml') $recPerPage = 10;
        $pager = pager::init($recTotal, $recPerPage, $pageID);

        $title = isset($this->lang->my->assignedIssue) ? $this->lang->my->assignedIssue : $this->lang->my->work;

        $this->view->title      = $this->lang->my->work . $this->lang->hyphen . $title;
        $this->view->issues     = $this->my->getAssignedIssueList($pager, $browseType);
        $this->view->browseType = $browseType;
        $this->view->orderBy    = $orderBy;
        $this->view->pager      = $pager;
        $this->view->mode       = 'assignedissue';
        $this->view->param      = $param;
        $this->display();
    }

    /**
     * 测试单列表。
     * My test task.
     *
     * @param  string $browseType wait|done
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function testtask(string $browseType = 'wait', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        /* Load pager. */
        $this->app->loadClass('pager', $static = true);
        $pager    = pager::init($recTotal, $recPerPage, $pageID);
        $queryID  = $browseType == 'bySearch' ? (int)$param : 0;

        /* Save session. */
        if($this->app->viewType != 'json')
        {
            $uri = $this->app->getURI(true);
            $this->session->set('testtaskList', $uri, 'qa');
            $this->session->set('reportList',   $uri, 'qa');
            $this->session->set('buildList',    $uri, 'execution');
        }
        $actionURL = $this->createLink('my', $this->app->rawMethod, "mode=testtask&browseType=bySearch&queryID=myQueryID");
        $this->my->buildTesttaskSearchForm($queryID, $actionURL);

        /* Append id for second sort. */
        $this->app->loadLang('project');
        $sort   = common::appendOrder($orderBy);
        $count  = array('wait' => 0, 'doing' => 0, 'blocked' => 0);
        $users  = $this->loadModel('user')->getPairs('noclosed|noletter');
        $tasks  = $this->loadModel('testtask')->getByUser($this->app->user->account, $pager, $sort, $browseType == 'assignedTo' ? 'wait' : $browseType, $queryID);
        foreach($tasks as $task)
        {
            if($task->status == 'wait' || $task->status == 'doing' || $task->status == 'blocked') $count[$task->status] ++;
            if($task->build == 'trunk' || empty($task->buildName)) $task->buildName = $this->lang->trunk;
            if(!empty($task->execution) && empty($task->executionMultiple)) $task->executionName = $task->projectName . "({$this->lang->project->disableExecution})";

            $task->rawStatus = $task->status;
            $task->status    = $this->processStatus('testtask', $task);

            if(empty($task->members)) continue;

            $members = array();
            foreach(explode(',', $task->members) as $member) $members[] = zget($users, $member);
            $task->members = implode(',', array_unique($members));
        }

        $this->myZen->showWorkCount($recTotal, $recPerPage, $pageID);

        $this->view->title        = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->myTestTask;
        $this->view->users        = $users;
        $this->view->tasks        = $tasks;
        $this->view->browseType   = $browseType;
        $this->view->waitCount    = $count['wait'];
        $this->view->testingCount = $count['doing'];
        $this->view->blockedCount = $count['blocked'];
        $this->view->mode         = 'testtask';
        $this->view->pager        = $pager;
        $this->view->param        = $param;
        $this->view->orderBy      = $orderBy;
        $this->display();
    }

    /**
     * 用例列表。
     * My test case.
     *
     * @param  string $browseType assigntome|openedbyme
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function testcase(string $browseType = 'assigntome', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        /* Save session. */
        $uri = $this->app->getURI(true);
        $this->session->set('caseList', $uri, $this->app->tab);
        $this->session->set('bugList',  $uri . "#app={$this->app->tab}", 'qa');

        /* Load pager. */
        $this->app->loadClass('pager', true);
        $pager = pager::init($recTotal, $recPerPage, $pageID);

        /* Append id for second sort. */
        $sort    = common::appendOrder($orderBy);
        $queryID = $browseType == 'bysearch' ? (int)$param : 0;

        $this->loadModel('testcase');
        $cases = array();
        if($browseType == 'assigntome') $cases = $this->testcase->getByAssignedTo($this->app->user->account, 'skip|run', $sort, $pager);
        if($browseType == 'openedbyme') $cases = $this->testcase->getByOpenedBy($this->app->user->account, 'skip', $sort, $pager);
        if($browseType == 'bysearch' && $this->app->rawMethod == 'contribute') $cases = $this->my->getTestcasesBySearch($queryID, 'contribute', $orderBy, $pager);
        if($browseType == 'bysearch' && $this->app->rawMethod == 'work')       $cases = $this->my->getTestcasesBySearch($queryID, 'work', $orderBy, $pager);
        $this->loadModel('common')->saveQueryCondition($this->dao->get(), 'testcase', false);

        $cases = $this->myZen->buildCaseData($cases, $browseType);

        /* Build the search form. */
        $currentMethod = $this->app->rawMethod;
        $actionURL     = $this->createLink('my', $currentMethod, "mode=testcase&browseType=bysearch&param=myQueryID&orderBy={$orderBy}&recTotal={$recTotal}&recPerPage={$recPerPage}&pageID={$pageID}");
        $this->my->buildTestCaseSearchForm($queryID, $actionURL, $currentMethod);

        $this->myZen->showWorkCount($recTotal, $recPerPage, $pageID);

        /* Assign. */
        $this->view->title      = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->myTestCase;
        $this->view->cases      = $cases;
        $this->view->users      = $this->user->getPairs('noletter');
        $this->view->tabID      = 'test';
        $this->view->browseType = $browseType;
        $this->view->param      = $param;
        $this->view->recTotal   = $recTotal;
        $this->view->recPerPage = $recPerPage;
        $this->view->pageID     = $pageID;
        $this->view->orderBy    = $orderBy;
        $this->view->pager      = $pager;
        $this->view->mode       = 'testcase';

        $this->display();
    }

    /**
     * 文档列表。
     * Doc page of my.
     *
     * @param  string $browseType
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function doc(string $browseType = 'openedbyme', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        /* Save session, load lang. */
        $uri = $this->app->getURI(true);
        $this->session->set('productList',   $uri, 'product');
        $this->session->set('executionList', $uri, 'execution');
        $this->session->set('projectList',   $uri, 'project');
        if($this->app->viewType != 'json') $this->session->set('docList', $uri, 'doc');

        /* Load pager. */
        $this->app->loadClass('pager', true);
        $pager = pager::init($recTotal, $recPerPage, $pageID);

        /* Append id for second sort. */
        $sort    = common::appendOrder($orderBy);
        $queryID = $browseType == 'bysearch' ? (int)$param : 0;
        $docs    = $this->loadModel('doc')->getDocsByBrowseType($browseType, $queryID, 0, $sort, $pager);

        $actionURL = $this->createLink('my', $this->app->rawMethod, "mode=doc&browseType=bysearch&queryID=myQueryID");
        $this->loadModel('doc')->buildSearchForm(0, array(), $queryID, $actionURL, 'contribute');

        /* Assign. */
        $this->view->title      = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->doc;
        $this->view->docs       = $docs;
        $this->view->libs       = $this->doc->getLibs();
        $this->view->users      = $this->user->getPairs('noletter');
        $this->view->browseType = $browseType;
        $this->view->recTotal   = $recTotal;
        $this->view->recPerPage = $recPerPage;
        $this->view->pageID     = $pageID;
        $this->view->orderBy    = $orderBy;
        $this->view->pager      = $pager;
        $this->view->param      = $param;

        $this->display();

    }

    /**
     * 我的项目列表。
     * My projects.
     *
     * @param  string  $browseType doing|wait|suspended|closed|openedbyme
     * @param  int     $recTotal
     * @param  int     $recPerPage
     * @param  int     $pageID
     * @param  string  $orderBy
     * @access public
     * @return void
     */
    public function project(string $browseType = 'doing', string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 15, int $pageID = 1)
    {
        $this->app->loadLang('project');

        $uri = $this->app->getURI(true);
        $this->app->session->set('programList', $uri, 'program');
        $this->app->session->set('projectList', $uri, 'my');

        /* Set the pager. */
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        /* Get PM id list. */
        $accounts = array();
        $projects = $this->user->getProjects($this->app->user->account, $browseType, $orderBy, $pager);
        foreach($projects as $project)
        {
            if(!empty($project->PM) && !in_array($project->PM, $accounts)) $accounts[] = $project->PM;
        }

        $PMList = $this->user->getListByAccounts($accounts, 'account');
        foreach($projects as $project) $project->PMUserID = isset($PMList[$project->PM]) ? (int)$PMList[$project->PM]->id : 0;

        $this->view->title       = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->project;
        $this->view->users       = $this->user->getPairs('noletter');
        $this->view->projects    = $projects;
        $this->view->PMList      = $PMList;
        $this->view->pager       = $pager;
        $this->view->browseType  = $browseType;
        $this->view->recTotal    = $recTotal;
        $this->view->recPerPage  = $recPerPage;
        $this->view->pageID      = $pageID;
        $this->view->orderBy     = $orderBy;
        $this->view->usersAvatar = $this->user->getAvatarPairs('');
        $this->display();
    }

    /**
     * 我的执行列表。
     * My executions.
     *
     * @param  string  $browseType undone|done
     * @param  string  $orderBy
     * @param  int     $recTotal
     * @param  int     $recPerPage
     * @param  int     $pageID
     * @access public
     * @return void
     */
    public function execution(string $browseType = 'undone', string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 15, int $pageID = 1)
    {
        $this->app->loadLang('execution');

        /* Set the pager. */
        $this->app->loadClass('pager', $static = true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $executions = $this->user->getExecutions($this->app->user->account, $browseType, $orderBy, $pager);

        $this->view->title       = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->execution;
        $this->view->tabID       = 'project';
        $this->view->executions  = $executions;
        $this->view->parentGroup = $this->loadModel('execution')->getChildIdGroup(array_keys($executions));
        $this->view->browseType  = $browseType;
        $this->view->pager       = $pager;
        $this->view->orderBy     = $orderBy;
        $this->view->mode        = 'execution';

        $this->display();
    }

    /**
     * 问题列表。
     * My issues.
     *
     * @param  string $browseType
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function issue(string $browseType = 'assignedTo', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        /* Set session. */
        $this->app->session->set('issueList', $this->app->getURI(true), 'project');

        /* Set the pager. */
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        /* Build the search form. */
        $queryID    = $browseType == 'bysearch' ? (int)$param : 0;
        $actionURL  = $this->createLink('my', $this->app->rawMethod, "mode=issue&browseType=bysearch&param=myQueryID");
        $this->loadModel('issue')->buildSearchForm($actionURL, $queryID);

        $this->myZen->showWorkCount($recTotal, $recPerPage, $pageID);

        $this->view->title       = $this->lang->my->issue;
        $this->view->mode        = 'issue';
        $this->view->users       = $this->user->getPairs('noclosed|noletter');
        $this->view->orderBy     = $orderBy;
        $this->view->pager       = $pager;
        $this->view->browseType  = $browseType;
        $this->view->param       = $param;
        $this->view->issues      = $browseType == 'assignedBy' ? $this->my->getAssignedByMe($this->app->user->account, $pager,  $orderBy, 'issue') : $this->loadModel('issue')->getUserIssues($browseType, $queryID, $this->app->user->account, $orderBy, $pager);
        $this->view->projectList = $this->loadModel('project')->getPairsByProgram();
        $this->display();
    }

    /**
     * 风险列表。
     * My risks.
     *
     * @param  string $browseType
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function risk(string $browseType = 'assignedTo', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        $this->loadModel('risk');

        /* Set session. */
        $this->app->session->set('riskList', $this->app->getURI(true), 'project');

        /* Set the pager. */
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        /* Build the search form. */
        $currentMethod = $this->app->rawMethod;
        $queryID       = $browseType == 'bysearch' ? (int)$param : 0;
        $actionURL     = $this->createLink('my', $currentMethod, "mode=risk&browseType=bysearch&param=myQueryID");
        $this->my->buildRiskSearchForm($queryID, $actionURL, $currentMethod);

        /* Get risks by type*/
        if($browseType == 'assignedBy')
        {
            $risks = $this->my->getAssignedByMe($this->app->user->account, $pager, $orderBy, 'risk');
        }
        elseif($browseType == 'bysearch')
        {
            $risks = $this->my->getRisksBySearch($queryID, $currentMethod, $orderBy, $pager);
        }
        else
        {
            $risks = $this->risk->getUserRisks($browseType, $this->app->user->account, $orderBy, $pager);
        }

        $this->myZen->showWorkCount($recTotal, $recPerPage, $pageID);

        $this->view->title       = $this->lang->my->risk;
        $this->view->risks       = $risks;
        $this->view->users       = $this->user->getPairs('noclosed|noletter');
        $this->view->orderBy     = $orderBy;
        $this->view->pager       = $pager;
        $this->view->browseType  = $browseType;
        $this->view->param       = $param;
        $this->view->mode        = 'risk';
        $this->view->projectList = array(0 => '') + $this->loadModel('project')->getPairsByProgram();
        $this->display();
    }

    /**
     * 评审意见列表。
     * My reviewissues.
     *
     * @param  string $browseType
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function reviewissue(string $browseType = 'assignedTo', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        $this->loadModel('reviewissue');

        /* Set the pager. */
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        /* Build the search form. */
        $currentMethod = $this->app->rawMethod;
        $queryID       = $browseType == 'bysearch' ? (int)$param : 0;
        $actionURL     = $this->createLink('my', $currentMethod, "mode=reviewissue&browseType=bysearch&param=myQueryID");
        $this->my->buildReviewissueSearchForm($queryID, $actionURL);

        /* Get reviewissues by type*/
        if($browseType == 'assignedBy')
        {
            $reviewissues = $this->my->getAssignedByMe($this->app->user->account, $pager, $orderBy, 'reviewissue');
        }
        elseif($browseType == 'bysearch')
        {
            $reviewissues = $this->my->getReviewissuesBySearch($queryID, $currentMethod, $orderBy, $pager);
        }
        else
        {
            $reviewissues = $this->reviewissue->getUserReviewissues($browseType, $this->app->user->account, $orderBy, $pager);
        }

        $this->myZen->showWorkCount($recTotal, $recPerPage, $pageID);

        $this->view->title        = $this->lang->my->reviewissue;
        $this->view->reviewissues = $reviewissues;
        $this->view->users        = $this->user->getPairs('noclosed|noletter');
        $this->view->orderBy      = $orderBy;
        $this->view->pager        = $pager;
        $this->view->browseType   = $browseType;
        $this->view->param        = $param;
        $this->view->mode         = 'reviewissue';
        $this->view->projectList  = array(0 => '') + $this->loadModel('project')->getPairsByProgram();
        $this->display();
    }

    /**
     * 评审列表。
     * My audits.
     *
     * @param  string $browseType
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function audit(string $browseType = 'all', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        $this->loadModel('epic');
        $this->loadModel('requirement');
        $this->session->set('storyList', $this->app->getURI(true), 'my');
        $this->session->set('reviewList', $this->app->getURI(true) . "#app={$this->app->tab}", 'project');

        $this->app->loadClass('pager', true);
        $pager = pager::init($recTotal, $recPerPage, $pageID);

        $typeList = array();
        if($this->app->rawMethod == 'contribute')
        {
            $reviewList = $this->my->getReviewedList($browseType, $orderBy, $pager);
        }
        else
        {
            $typeList = $this->my->getReviewingTypeList();
            if(!isset($typeList->$browseType)) $browseType = 'all';

            $this->lang->my->featureBar['audit'] = (array)$typeList;
            $reviewList = $this->my->getReviewingList($browseType, $orderBy, $pager);
        }

        $flows = array();
        if(in_array($this->config->edition, array('max', 'ipd')))
        {
            $this->app->loadLang('approval');
            $flows = $this->my->getFlowPairs();
        }

        $this->view->title       = $this->lang->review->common;
        $this->view->users       = $this->user->getPairs('noclosed|noletter');
        $this->view->reviewList  = $reviewList;
        $this->view->recTotal    = $recTotal;
        $this->view->recPerPage  = $recPerPage;
        $this->view->pageID      = $pageID;
        $this->view->browseType  = $browseType;
        $this->view->orderBy     = $orderBy;
        $this->view->pager       = $pager;
        $this->view->param       = $param;
        $this->view->mode        = 'audit';
        $this->view->flows       = $flows;
        $this->view->products    = $this->loadModel('product')->getPairs('', 0, '', 'all');;
        $this->view->projects    = $this->loadModel('project')->getPairs();
        $this->display();
    }

    /**
     * 质量保证计划列表。
     * My auditplans.
     *
     * @param  string $browseType
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function auditplan(string $browseType = 'myChecking', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        if(!$browseType) $browseType = 'myChecking';
        /* Set session. */
        $this->session->set('auditplanList', $this->app->getURI(true));

        /* Set the pager. */
        $this->app->loadClass('pager', true);
        if($this->app->getViewType() == 'mhtml') $recPerPage = 10;
        $pager  = pager::init($recTotal, $recPerPage, $pageID);

        $auditplans = $this->loadModel('auditplan')->getList(0, 'project', $browseType, $param, $orderBy, $pager);

        $this->myZen->showWorkCount($recTotal, $recPerPage, $pageID);

        $this->view->title        = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->auditplan;
        $this->view->browseType   = $browseType;
        $this->view->param        = $param;
        $this->view->orderBy      = $orderBy;
        $this->view->pager        = $pager;
        $this->view->mode         = 'auditplan';
        $this->view->users        = $this->loadModel('user')->getPairs('noletter|noclosed');
        $this->view->executions   = $this->loadModel('execution')->getPairs();
        $this->view->processList  = $this->loadModel('pssp')->getProcessPairs();
        $this->view->activityList = $this->pssp->getActivityPairs();
        $this->view->outputList   = $this->pssp->getOutputPairs();
        $this->view->auditplans   = $auditplans;
        $this->view->projects     = $this->loadModel('project')->getPairs();
        $this->display();
    }

    /**
     * 不符合项列表。
     * My ncs.
     *
     * @param  string $browseType
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function nc(string $browseType = 'assignedToMe', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        if(!$browseType) $browseType = 'assignedToMe';
        /* Set session. */
        $this->session->set('ncList', $this->app->getURI(true));

        $this->loadModel('nc');

        /* Set the pager. */
        $this->app->loadClass('pager', true);
        if($this->app->getViewType() == 'mhtml') $recPerPage = 10;
        $pager = pager::init($recTotal, $recPerPage, $pageID);

        $status = $this->app->rawMethod == 'contribute' ? '' : 'active';
        $ncList = $browseType == 'assignedBy' ? $this->my->getAssignedByMe($this->app->user->account, $pager, $orderBy, 'nc') : $this->my->getNcList($browseType, $orderBy, $pager, $status);

        foreach($ncList as $nc) $ncIdList[] = $nc->id;
        $this->session->set('ncIdList', isset($ncIdList) ? $ncIdList : '');

        $this->myZen->showWorkCount($recTotal, $recPerPage, $pageID);

        $this->view->title      = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->nc;
        $this->view->browseType = $browseType;
        $this->view->ncs        = $ncList;
        $this->view->users      = $this->user->getPairs('noclosed|noletter');
        $this->view->projects   = $this->loadModel('project')->getPairsByProgram();
        $this->view->pager      = $pager;
        $this->view->orderBy    = $orderBy;
        $this->view->param      = $param;
        $this->view->mode       = 'nc';
        $this->display();
    }

    /**
     * 会议列表。
     * My meeting list.
     *
     * @param  string $browseType
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function myMeeting(string $browseType = 'futureMeeting', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        $this->session->set('meetingList', $this->app->getURI(true), 'my');

        /* Load pager. */
        $this->app->loadClass('pager', $static = true);
        if($this->app->getViewType() == 'mhtml') $recPerPage = 10;
        $pager = pager::init($recTotal, $recPerPage, $pageID);

        /* Build the search form. */
        $queryID   = $browseType == 'bysearch' ? (int)$param : 0;
        $actionURL = $this->createLink('my', 'work', "mode=mymeeting&browseType=bysearch&param=myQueryID");
        $this->loadModel('meeting')->buildSearchForm($queryID, $actionURL);

        $this->myZen->showWorkCount($recTotal, $recPerPage, $pageID);

        $this->view->title      = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->myMeeting;
        $this->view->browseType = $browseType;
        $this->view->meetings   = $this->meeting->getListByUser($browseType, $orderBy, $queryID, $pager);
        $this->view->orderBy    = $orderBy;
        $this->view->pager      = $pager;
        $this->view->depts      = $this->dept->getOptionMenu();
        $this->view->users      = $this->user->getPairs('all,noletter');
        $this->view->queryID    = $queryID;
        $this->view->param      = $param;
        $this->view->mode       = 'myMeeting';
        $this->view->projects   = array(0 => '') + $this->loadModel('project')->getPairsByProgram(0, 'all', true);
        $this->view->executions = array(0 => '') + $this->loadModel('execution')->getPairs(0, 'all', 'nocode');
        $this->view->rooms      = $this->loadModel('meetingroom')->getPairs();
        $this->display();
    }

    /**
     * 反馈列表。
     * Feedback list.
     *
     * @param  string $browseType
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function feedback(string $browseType = 'assigntome', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        $this->session->set('feedbackList', $this->app->getURI(true), 'feedback');

        $queryID = $browseType == 'bysearch' ? (int)$param : 0;
        $this->app->loadClass('pager', true);
        $pager = pager::init($recTotal, $recPerPage, $pageID);

        $this->loadModel('feedback');
        if($browseType == 'assignedby')
        {
            $feedbacks = $this->my->getAssignedByMe($this->app->user->account, $pager, $orderBy, 'feedback');
        }
        elseif($browseType == 'bysearch')
        {
            $feedbacks = $this->my->getFeedbacksBySearch($queryID, $orderBy, $pager);
        }
        else
        {
            $feedbacks = $this->feedback->getList($browseType, $orderBy, $pager);
        }
        $this->loadModel('common')->saveQueryCondition($this->dao->get(), 'feedback', false);

        $this->loadModel('datatable');
        $this->lang->datatable->moduleSetting  = str_replace($this->lang->module, $this->lang->feedback->moduleAB, $this->lang->datatable->moduleSetting);
        $this->lang->datatable->showModule     = str_replace($this->lang->module, $this->lang->feedback->moduleAB, $this->lang->datatable->showModule);
        $this->lang->datatable->showModuleList = str_replace($this->lang->module, $this->lang->feedback->moduleAB, $this->lang->datatable->showModuleList);

        $this->myZen->assignRelatedData($feedbacks);
        $this->myZen->buildSearchFormForFeedback($queryID, $orderBy);
        $this->myZen->showWorkCount($recTotal, $recPerPage, $pageID);

        $this->view->title       = $this->lang->my->feedback;
        $this->view->mode        = 'feedback';
        $this->view->browseType  = $browseType;
        $this->view->feedbacks   = $feedbacks;
        $this->view->orderBy     = $orderBy;
        $this->view->pager       = $pager;
        $this->view->param       = $param;
        $this->view->depts       = $this->dept->getOptionMenu();
        $this->view->users       = $this->user->getPairs('noletter|nodeleted|noclosed');
        $this->view->projects    = $this->loadModel('project')->getPairsByProgram(0, 'noclosed');
        $this->view->allProducts = $this->dao->select('id, name')->from(TABLE_PRODUCT)->where('deleted')->eq('0')->fetchPairs();
        $this->view->modulePairs = $this->loadModel('tree')->getModulePairs(0, 'feedback');
        $this->view->modules     = $this->tree->getOptionMenu(0, 'feedback', 0);
        $this->view->demands     = ($feedbacks and $this->config->vision == 'or') ? $this->loadModel('demand')->getByList(array_keys($feedbacks)) : array();
        $this->display();
    }

    /**
     * 工单列表。
     * My ticket.
     *
     * @param  string $browseType
     * @param  string $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function ticket(string $browseType = 'assignedtome', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        $this->session->set('ticketList', $this->app->getURI(true), 'ticket');
        $this->session->set('ticketBrowseType', $browseType);

        $this->app->loadClass('pager', $static = true);
        $pager   = pager::init($recTotal, $recPerPage, $pageID);
        $queryID = $browseType == 'bysearch' ? (int)$param : 0;
        if($browseType != 'bysearch')
        {
            $tickets = $this->loadModel('ticket')->getList($browseType, $orderBy, $pager);
        }
        else
        {
            $tickets = $this->loadModel('ticket')->getBySearch($queryID, $orderBy, $pager);
        }
        /* Processing tickets consumed hours. */
        $allConsumed = $this->loadModel('ticket')->getConsumedByTicket(array_keys($tickets));
        foreach($tickets as $ticket)
        {
            $ticket->consumed    = isset($allConsumed[$ticket->id]) ? round((float)$allConsumed[$ticket->id], 2) : 0;
            $ticket->feedbackTip = $ticket->feedback != 0 ? '#' . $ticket->feedback : '';
        }

        $actionURL = $this->createLink('my', $this->app->rawMethod, "mode=ticket&browseType=bysearch&param=myQueryID&orderBy={$orderBy}&recTotal={$recTotal}&recPerPage={$recPerPage}&pageID={$pageID}");
        $this->my->buildTicketSearchForm($queryID, $actionURL);

        $this->myZen->showWorkCount($recTotal, $recPerPage, $pageID);

        $this->view->title      = $this->lang->ticket->browse;
        $this->view->products   = $this->loadModel('feedback')->getGrantProducts();
        $this->view->users      = $this->user->getPairs('noclosed|nodeleted|noletter');
        $this->view->tickets    = $tickets;
        $this->view->orderBy    = $orderBy;
        $this->view->pager      = $pager;
        $this->view->param      = $param;
        $this->view->browseType = $browseType;
        $this->view->mode       = 'ticket';
        $this->display();
    }

    /**
     * 待处理中的自定义工作流列表，展示指派给当前用户的数据。
     * Assigned custom workflow list in my work.
     *
     * @param  string $module
     * @param  string $type
     * @param  int    $param
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function flow(string $module, string $type = 'assignedTo', int $param = 0, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        $this->loadModel('flow');
        $this->loadModel('workflow');
        $this->loadModel('approval');

        $this->myZen->showWorkCount($recTotal, $recPerPage, $pageID);

        /* Load flow zen.*/
        if(!class_exists('flow', false))
        {
            $flowControlFile = $this->app->getModulePath('', 'flow') . 'control.php';
            if(is_file($flowControlFile)) helper::import($flowControlFile);
        }
        $this->loadZen('flow');

        $flow = $this->workflow->getByModule($module);

        $mode  = $type == 'bysearch' ? 'bysearch' : 'browse';
        $label = (int)$param;

        $searchURL = $this->createLink('my', 'work', "mode={$module}&type=bysearch&param=myQueryID&orderBy={$orderBy}&recTotal={$recTotal}&recPerPage={$recPerPage}&pageID={$pageID}");
        $this->flow->setSearchParams($flow, null, $searchURL);

        $labels = $this->loadModel('workflowlabel')->getList($module);
        if(!$label && $mode != 'bysearch')
        {
            $currentLabel = reset($labels);
            if(!empty($currentLabel->id)) $label = (int)$currentLabel->id;
        }

        $this->app->loadClass('pager', true);
        $pager = pager::init($recTotal, $recPerPage, $pageID);

        $dataList = $this->flow->getUserDataList($flow, $mode, $orderBy, $pager);

        $fields = $this->loadModel('workflowaction')->getPageFields($flow->module, 'browse', true, null, 0, $flow->group);

        $this->app->rawModule = $flow->module; // 获取数据表格列的自定义项

        $menu        = $this->flowZen->buildDtableMenu($flow->module);
        $actions     = $this->flowZen->buildDtableActions($flow->module, $flow->navigator);
        $cols        = $this->flow->buildDtableCols($fields, $menu, $actions);
        $footToolbar = $this->flow->buildDtableFootToolbar($flow->module);

        $this->app->rawModule = 'my'; // 切换回my模块

        $browseLink = $this->createLink('my', 'work', "mode={$module}&type={$type}&param={$param}&orderBy={$orderBy}&recTotal={$recTotal}&recPerPage={$recPerPage}&pageID={$pageID}");
        $this->session->set($module . 'List', $browseLink, 'my');

        $this->view->title            = $flow->name;
        $this->view->flow             = $flow;
        $this->view->flowModule       = $module;
        $this->view->dataList         = $dataList;
        $this->view->fields           = $fields;
        $this->view->cols             = $cols;
        $this->view->footToolbar      = $footToolbar;
        $this->view->mode             = $module;
        $this->view->browseMode       = $mode;
        $this->view->label            = $label;
        $this->view->type             = $type;
        $this->view->param            = $param;
        $this->view->orderBy          = $orderBy;
        $this->view->pager            = $pager;
        $this->view->pendingReviews   = $flow->approval == 'enabled' ? $this->approval->getPendingReviews($flow->module) : array();
        $this->view->canSearch        = common::hasPriv($module, 'search') && !empty($this->config->{$module}->search['fields']);

        $this->display();
    }

    /**
     * 团队列表。
     * My team.
     *
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function team(string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 15, int $pageID = 1)
    {
        $this->lang->navGroup->my = 'system';

        /* Set the pager. */
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        /* Append id for second sort. */
        $sort = common::appendOrder($orderBy);

        /* Get users by dept. */
        $deptID = $this->app->user->admin ? 0 : $this->app->user->dept;
        $users  = $this->loadModel('company')->getUsers('inside', 'bydept', 0, $deptID, $sort, $pager);
        foreach($users as $user) unset($user->password); // Remove passwd.

        $this->view->title     = $this->lang->dept->common;
        $this->view->users     = $users;
        $this->view->userPairs = $this->loadModel('user')->getPairs('noletter|noclosed');
        $this->view->deptID    = $deptID;
        $this->view->orderBy   = $orderBy;
        $this->view->pager     = $pager;
        $this->display();
    }

    /**
     * 编辑个人信息。
     * Edit profile
     *
     * @access public
     * @return void
     */
    public function editProfile()
    {
        if($this->app->user->account == 'guest') return print(js::alert('guest') . js::locate('back'));

        if(!empty($_POST))
        {
            /* 设置语言项以便 form 类检查必填项时输出正确的字段名。*/
            /* Set language item for form class to check required fields. */
            $this->lang->my->realname       = $this->lang->user->realname;
            $this->lang->my->verifyPassword = $this->lang->user->verifyPassword;

            $user = form::data($this->config->my->form->editProfile)
                ->setIF($this->post->password1 != false, 'password', substr($this->post->password1, 0, 32))
                ->add('group', $this->app->user->groups)
                ->add('id', $this->app->user->id)
                ->get();

            $this->user->update($user);
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            if(isInModal()) return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true));
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => $this->createLink('my', 'profile')));
        }

        $this->view->title = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->editProfile;
        $this->view->user  = $this->user->getById($this->app->user->account);
        $this->view->rand  = updateSessionRandom();
        $this->display();
    }

    /**
     * 修改密码。
     * Change password.
     *
     * @access public
     * @return void
     */
    public function changePassword()
    {
        if($this->app->user->account == 'guest') return print(js::alert('guest') . js::locate('back'));

        $this->app->loadLang('admin');

        $isonlybody = isInModal();
        if(!$isonlybody) unset($this->lang->my->menu);

        if(!empty($_POST))
        {
            /* 确保必填项提示信息能显示正确的字段名。*/
            $this->lang->my->originalPassword = $this->lang->user->originalPassword;
            $this->lang->my->password1        = $this->lang->user->password1;
            $this->lang->my->password2        = $this->lang->user->password2;

            $user = form::data($this->config->my->form->changePassword)
                ->setIF($this->post->password1 != false, 'password', substr($this->post->password1, 0, 32))
                ->get();
            $this->user->updatePassword($user);
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            if($isonlybody) return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true));
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => $this->createLink('index', 'index')));
        }

        $this->view->isonlybody = $isonlybody;
        $this->view->title      = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->changePassword;
        $this->view->user       = $this->user->getById($this->app->user->account);
        $this->view->rand       = updateSessionRandom();
        $this->display();
    }

    /**
     * 管理联系人。
     * Manage contacts.
     *
     * @param  int    $listID
     * @access public
     * @return void
     */
    public function manageContacts(int $listID = 0)
    {
        $list = $listID ? $this->user->getContactListByID($listID) : null;
        if($listID && !$list) return $this->send(array('result' => 'fail', 'message' => $this->lang->error->accessDenied));
        if($list && $list->account != $this->app->user->account && !$list->public) return $this->send(array('result' => 'fail', 'message' => $this->lang->error->accessDenied));

        if($_POST)
        {
            $this->lang->my->listName = $this->lang->user->contacts->listName;
            $this->lang->my->userList = $this->lang->user->contacts->selectedUsers;
            if($listID)
            {
                if($list->account != $this->app->user->account) return $this->send(array('result' => 'fail', 'message' => $this->lang->error->accessDenied));

                $userContact = form::data($this->config->my->form->manageContacts)->add('account', $list->account)->add('id', $listID)->get();
                $this->user->updateContactList($userContact);
            }
            else
            {
                $userContact = form::data($this->config->my->form->manageContacts)->add('account', $this->app->user->account)->get();
                $this->user->createContactList($userContact);
            }
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            if(isonlybody()) return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true));
            if(isInModal()) return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => "renderContactList"));
            if($this->app->tab == 'project') return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true));

            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => inlink('manageContacts', "listID={$listID}")));
        }

        $userList = !empty($list->userList) ? $list->userList : '';

        if($list)
        {
            $mode  = $list->account == $this->app->user->account ? 'edit' : ($this->app->user->admin && $list->public ? 'adminView' : 'view');
            $label = $mode == 'edit' ? $this->lang->my->manageContacts : $this->lang->my->viewContacts;
            $tip   = $mode == 'edit' ? $this->lang->my->manageSelf : ($mode == 'adminView' ? $this->lang->my->adminView : '');
        }
        else
        {
            $mode  = 'create';
            $label = $this->lang->my->createContacts;
            $tip   = '';
        }

        $userParams = empty($this->config->user->showDeleted) ? 'noletter|noempty|noclosed|noclosed|nodeleted' : 'noletter|noempty|noclosed|noclosed';
        $users      = $this->user->getPairs($userParams, $mode == 'new' ? '' : $userList);

        $this->view->title = $this->lang->my->common . $this->lang->hyphen . $label;
        $this->view->lists = $this->user->getContactLists($this->app->user->account, 'list');
        $this->view->users = $users;
        $this->view->mode  = $mode;
        $this->view->label = $label;
        $this->view->tip   = $tip;
        $this->view->list  = $list;
        $this->display();
    }

    /**
     * 删除一个联系人列表。
     * Delete a contact list.
     *
     * @param  int    $listID
     * @access public
     * @return void
     */
    public function deleteContacts(int $listID)
    {
        $list = $this->user->getContactListByID($listID);
        if(!$list) return $this->send(array('result' => 'fail', 'message' => $this->lang->error->accessDenied));

        $canDelete = $list->account == $this->app->user->account || ($this->app->user->admin && $list->public);
        if(!$canDelete) return $this->send(array('result' => 'fail', 'message' => $this->lang->error->accessDenied));

        $this->user->deleteContactList($listID);
        if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));
        return $this->send(array('result' => 'success', 'message' => $this->lang->deleteSuccess, 'load' => inlink('manageContacts')));
    }

    /**
     * 构建联系人列表。
     * Build contact lists.
     *
     * @param  string $dropdownName
     * @param  string $attr
     * @access public
     * @return void
     */
    public function buildContactLists(string $dropdownName = 'mailto', string $attr = '', string $showManage = 'yes')
    {
        $this->view->contactLists = $this->user->getContactLists();
        $this->view->dropdownName = $dropdownName;
        $this->view->attr         = $attr;
        $this->view->showManage   = $showManage;
        $this->display();
    }

    /**
     * 查看我的个人档案。
     * View my profile.
     *
     * @access public
     * @return void
     */
    public function profile()
    {
        $isApiV2 = $this->app->apiVersion == 'v2';
        if($isApiV2)
        {
            if($this->app->action != 'get')
            {
                header('Allow: GET');
                http_response_code(405);
                return $this->sendError($this->lang->error->unsupportedReq);
            }

            /* An implicit route has no profile field selection. */
            if($this->app->responseExtractor == '*')
            {
                http_response_code(404);
                return $this->sendError($this->lang->notFound);
            }
        }
        elseif($this->app->user->account == 'guest') return print(js::alert('guest') . js::locate('back'));

        $user = ($isApiV2 && !$this->user->isLogon()) ? false : $this->user->getById($this->app->user->account);
        if($isApiV2 && (!$user || !empty($user->deleted)))
        {
            http_response_code(401);
            return $this->sendError($this->lang->error->accessDenied);
        }
        unset($user->password);
        $this->view->user = $user;
        if($isApiV2) return $this->display();

        $this->view->title    = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->profile;
        $this->view->groups   = $this->loadModel('group')->getByAccount($this->app->user->account);
        $this->view->deptPath = $this->dept->getParents($user->dept);
        $this->display();
    }

    /**
     * 查看个性化设置。
     * User preference setting.
     *
     * @access public
     * @return void
     */
    public function preference(string $showTip = 'true')
    {
        $this->loadModel('setting');

        if($_POST)
        {
            $keyList = array('URSR', 'programLink', 'productLink', 'projectLink', 'executionLink', 'docLink', 'devopsspaceLink', 'devopsLink');
            foreach($_POST as $key => $value)
            {
                if(!in_array($key, $keyList)) continue;
                if($key != 'URSR' && !isset($this->lang->my->{$key . 'List'}[$value])) continue;
                if($key == 'URSR') $value = (int)$value;
                $this->setting->setItem("{$this->app->user->account}.common.$key", $value);
            }

            $this->setting->setItem("{$this->app->user->account}.common.preferenceSetted", 1);

            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => '$.apps.updateAppsMenu'));
        }

        $this->view->title      = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->preference;
        $this->view->showTip    = $showTip;

        $this->view->URSRList         = $this->loadModel('custom')->getURSRPairs();
        $this->view->URSR             = $this->setting->getURSR();
        $this->view->programLink      = isset($this->config->programLink)      ? $this->config->programLink      : 'program-browse';
        $this->view->productLink      = isset($this->config->productLink)      ? $this->config->productLink      : 'product-all';
        $this->view->projectLink      = isset($this->config->projectLink)      ? $this->config->projectLink      : 'project-browse';
        $this->view->executionLink    = isset($this->config->executionLink)    ? $this->config->executionLink    : 'execution-task';
        $this->view->docLink          = isset($this->config->docLink)          ? $this->config->docLink          : 'doc-lastViewedSpace';
        $this->view->devopsspaceLink  = isset($this->config->devopsspaceLink)  ? $this->config->devopsspaceLink  : 'repo-maintain';
        $this->view->devopsLink       = isset($this->config->devopsLink)       ? $this->config->devopsLink       : 'space-browse';
        $this->view->preferenceSetted = isset($this->config->preferenceSetted) ? true : false;

        $this->display();
    }

    /**
     * 我的动态列表。
     * My dynamic.
     *
     * @param  string $type
     * @param  int    $recTotal
     * @param  string $date
     * @param  string $direction
     * @access public
     * @return void
     */
    public function dynamic(string $type = 'today', int $recTotal = 0, string $date = '', string $direction = 'next')
    {
        /* Append id for second sort. */
        $orderBy    = $direction == 'next' ? 'date_desc' : 'date_asc';
        $date       = empty($date) ? '' : date('Y-m-d', (int)$date);
        $actions    = $this->loadModel('action')->getDynamicByAccount($this->app->user->account, $type, $orderBy, 50, $date, $direction);
        $dateGroups = $this->action->buildDateGroup($actions, $direction);
        if(empty($recTotal) && $dateGroups) $recTotal = $this->action->getDynamicCount($type);

        /* Assign. */
        $this->view->title      = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->dynamic;
        $this->view->type       = $type;
        $this->view->orderBy    = $orderBy;
        $this->view->dateGroups = $dateGroups;
        $this->view->direction  = $direction;
        $this->view->recTotal   = $recTotal;
        $this->view->users      = $this->user->getPairs('noletter|nodeleted');
        $this->display();
    }

    /**
     * 上传头像。
     * Upload avatar.
     *
     * @access public
     * @return void
     */
    public function uploadAvatar()
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST')
        {
            $result = $this->user->uploadAvatar();
            if($result['result'] == 'fail') $this->send($result);
            return $this->send(array('result' => 'success', 'callback' => "loadModal('" . $this->createLink('user', 'cropavatar', "imageID={$result['fileID']}") . "', 'profile');"));
        }
    }

    /**
     * 取消与然之的绑定。
     * Unbind ranzhi.
     *
     * @param  string $confirm
     * @access public
     * @return void
     */
    public function unbind(string $confirm = 'no')
    {
        if($confirm == 'no')
        {
            return print(js::confirm($this->lang->user->confirmUnbind, $this->createLink('my', 'unbind', "confirm=yes")));
        }
        else
        {
            $this->user->unbind($this->app->user->account);
            return print(js::locate($this->createLink('my', 'profile'), 'parent'));
        }
    }

    /**
     * Ajax: 切换界面.
     * Switch vision by ajax.
     *
     * @param  string $vision
     * @param  string $devopsSpace
     * @access public
     * @return void
     */
    public function ajaxSwitchVision(string $vision, string $devopsSpace = '')
    {
        $_SESSION['vision'] = $vision;
        $this->loadModel('setting')->setItem("{$this->app->user->account}.common.global.vision", $vision);
        if(empty($this->config->hideVisionTips)) $this->setting->setItem("{$this->app->user->account}.common.global.hideVisionTips", 1);
        $this->setting->setItem("{$this->app->user->account}.common.global.devopsSpace", $devopsSpace);
        $this->config->vision = $vision;

        $_SESSION['user']->rights = $this->user->authorize($this->app->user->account);

        setcookie('vision', $vision, $this->config->cookieLife, $this->config->webRoot, '', false, false);
        setcookie('devopsSpace', $devopsSpace, $this->config->cookieLife, $this->config->webRoot, '', false, false);

        return $this->send(array('result' => 'success', 'load' => helper::createLink('index', 'index')));
    }

    /**
     * Ajax: 保存界面切换引导.
     * Save hideVisionTips by ajax.
     *
     * @param  string $vision
     * @access public
     * @return void
     */
    public function ajaxSaveVisionTips()
    {
        if(isset($this->app->user->account)) $this->loadModel('setting')->setItem("{$this->app->user->account}.common.global.hideVisionTips", 1);
        return $this->send(array('result' => 'success', 'load' => helper::createLink('index', 'index')));
    }

    #region
    #
    # 地盘二级导航中的「回收站」菜单指向 my|trash，页面整体复用系统回收站 （action|trash），唯一差异是只展示当前登录人员删除的内容。
    #
    # 1. 参数与 action::trash() 完全一致，两个页面共用同一套数据构建逻辑（actionZen::buildTrashData）。
    # 2. 先加载 action 模块的语言与 zen：$this->app->loadLang('action'); $this->loadZen('action');
    #    baseControl::loadZen() 会把 zen 的 view 指向当前控制器，因此 zen 内对 $this->view 的赋值对本页面生效。
    #    注意：zen 内取模型要用 $this->loadModel('action')，不能用 $this->action（跨模块加载时该属性属于当前模块）。
    # 3. 复用系统回收站的 URL 记录：$this->actionZen->saveUrlIntoSession();
    # 4. 搜索表单地址必须落在当前模块（否则搜索会跳到系统回收站）：
    #    $actionURL = $this->createLink('my', 'trash', "browseType={$browseType}&type={$type}&byQuery=true&queryID=myQueryID");
    # 5. 分页对象：$this->app->loadClass('pager', true); $pager = pager::init($recTotal, $recPerPage, $pageID);
    # 6. 数据构建并传入本人账号，实现「只展示本人删除的内容」：
    #    $this->actionZen->buildTrashData($browseType, $type, $byQuery, $queryID, $orderBy, $pager, $actionURL, $this->app->user->account);
    # 7. 渲染复用系统回收站视图：$this->display('action', 'trash');
    #endregion
    /**
     * 个人回收站。
     * My trash.
     *
     * 整体复用系统回收站（action|trash）的数据与页面，差异点是只展示当前登录人员删除的内容。
     * 权限：菜单与页面由权限点 my-trash 控制；列表行内「还原/隐藏」沿用 action-undelete、action-hideOne。
     *
     * @param  string $browseType
     * @param  string $type all|hidden
     * @param  bool   $byQuery
     * @param  int    $queryID
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function trash(string $browseType = 'all', string $type = 'all', bool $byQuery = false, int $queryID = 0, string $orderBy = 'date_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        $this->app->loadLang('action');

        /* actionZen 继承自 action 控制器，跨模块复用前需先加载其控制器类。 */
        /* actionZen extends the action controller, so load its control file before reusing it. */
        helper::import($this->app->getModulePath('', 'action') . 'control.php');
        $this->loadZen('action');

        /* Url存入session。 */
        /* Save url into session. */
        $this->actionZen->saveUrlIntoSession();

        /* 生成表单搜索数据。 */
        /* Build the search form. */
        $actionURL = $this->createLink('my', 'trash', "browseType=$browseType&type=$type&byQuery=true&queryID=myQueryID");

        /* 分页初始化。 */
        /* Load paper. */
        $this->app->loadClass('pager', true);
        $pager = pager::init($recTotal, $recPerPage, $pageID);

        /* 构建回收站页面的数据，传入当前账号，只展示本人删除的内容。 */
        /* Build the data of the trash page, pass the current account to show only the content deleted by the current user. */
        $this->actionZen->buildTrashData($browseType, $type, $byQuery, $queryID, $orderBy, $pager, $actionURL, $this->app->user->account);

        /* 复用系统回收站的页面。 */
        /* Display the trash page of the action module. */
        $this->display('action', 'trash');
    }

    /**
     * 恢复一个回收站对象。
     * Undelete an object.
     *
     * @param  int    $actionID
     * @param  string $browseType
     * @param  string $confirmChange
     * @access public
     * @return void
     */
    public function undelete(int $actionID, string $browseType = 'all', string $confirmChange = 'no')
    {
        return $this->fetch('action', 'undelete', array('actionID' => $actionID, 'browseType' => $browseType, 'confirmChange' => $confirmChange));
    }

    /**
     * 隐藏一个已经被删除的对象。
     * Hide an deleted object.
     *
     * @param  int    $actionID
     * @param  string $browseType
     * @access public
     * @return void
     */
    public function hideOne(int $actionID, string $browseType = 'all')
    {
        return $this->fetch('action', 'hideOne', array('actionID' => $actionID, 'browseType' => $browseType));
    }

    /**
     * 查看ssh密钥列表
     * Get ssh list.
     *
     * @access public
     * @return void
     */
    public function ssh(int $repoID = 0, int $objectID = 0)
    {
        $health = $this->loadModel('gitfox')->checkHealth();
        if(!$health) return $this->sendError($this->lang->gitfox->serverFail);
        if($health == 'upgrade') return $this->locate($this->createLink('gitfox', 'upgradeGitFox'));

        $tab = $this->app->tab;
        if($tab != 'my')
        {
            $this->loadModel('repo');
            $this->repos = $this->repo->getRepoPairs($tab, $objectID);

            if($tab == 'project')
            {
                if(empty($this->repos)) return $this->locate($this->createLink('project', 'index', "projectID=$objectID"));

                $project = $this->loadModel('project')->getByID($objectID);
                if($project && $project->model === 'kanban') return $this->locate($this->createLink('project', 'index', "projectID=$objectID"));

                $this->loadModel('project')->setMenu($objectID);
                $this->view->projectID = $objectID;
            }
            elseif($tab == 'execution')
            {
                if(empty($this->repos)) return $this->locate($this->createLink('execution', 'kanban', "executionID=$objectID"));

                $execution = $this->loadModel('execution')->getByID($objectID);
                if($execution && $execution->type === 'kanban') return $this->locate($this->createLink('execution', 'kanban', "executionID=$objectID"));

                if($execution)
                {
                    $features = $this->execution->getExecutionFeatures($execution);
                    if(!$features['devops']) return print($this->locate($this->createLink('execution', 'task', "executionID=$objectID")));
                }

                $this->loadModel('execution')->setMenu($objectID);
                $this->view->executionID = $objectID;
            }
            else
            {
                $this->repo->setMenu($this->repos, $repoID);
            }
        }

        $this->view->title   = $this->lang->my->common . $this->lang->hyphen . $this->lang->my->ssh;
        $this->view->sshList = $this->my->getSSH();
        $this->display();
    }

    /**
     * 创建ssh密钥.
     * Create ssh.
     *
     * @access public
     * @return void
     */
    public function createSSH()
    {
        if($this->app->apiVersion == 'v2' && $this->app->action != 'post')
        {
            header('Allow: POST');
            http_response_code(405);
            return $this->sendError('Method not allowed.');
        }

        if($_POST)
        {
            $formData = form::data($this->config->my->form->createSSH)->get();
            $this->myZen->checkSSH($formData);
            if(dao::isError()) return $this->sendError(dao::getError());

            $result = $this->my->createSSH($formData);
            if(dao::isError())
            {
                $error = dao::getError();
                if(isset($error['key']))
                {
                    $error['publicKey'] = $error['key'];
                    unset($error['key']);
                }
                return $this->sendError($error);
            }

            if($result === false) return $this->sendError($this->lang->error->httpServerError);
            if($this->app->apiVersion == 'v2') return $this->sendSuccess();
            return $this->sendSuccess(array('load' => true));
        }

        $this->view->title = $this->lang->my->createSSH;
        $this->display();
    }

    /**
     * 编辑ssh密钥.
     * Edit ssh.
     *
     * @param  int $sshID
     * @access public
     * @return void
     */
    public function editSSH(int $sshID)
    {
        $ssh = $this->my->getSSHbyID($sshID);
        if($_POST)
        {
            $formData = form::data($this->config->my->form->createSSH)->get();
            $this->myZen->checkSSH($formData);
            if(dao::isError()) return $this->sendError(dao::getError());

            $this->my->editSSH($sshID, $formData);
            if(dao::isError())
            {
                $error = dao::getError();
                if(isset($error['key']))
                {
                    $error['publicKey'] = $error['key'];
                    unset($error['key']);
                }
                return $this->sendError($error);
            }

            return $this->sendSuccess(array('load' => true));
        }

        $this->view->title = $this->lang->my->editSSH;
        $this->view->ssh   = $ssh ? $ssh : array();
        $this->display();
    }

    /**
     * 删除ssh密钥.
     * Delete ssh.
     *
     * @param  int $sshID
     * @access public
     * @return void
     */
    public function deleteSSH(int $sshID)
    {
        $this->my->deleteSSH($sshID);
        if(dao::isError()) return $this->sendError(dao::getError());
        return $this->sendSuccess(array('message' => $this->lang->deleteSuccess, 'load' => true));
    }

    /* TODO
     *
     * bug#77426  我的地盘待处理二级导航待办数字加载过慢
     * 当客户数据量到达一定程度的时候，地盘待处理获取多个模块的待办事项数量时，速度明显下降。
     * 改成异步加载，默认进来的时候显示数量0，等ajax请求结束后才显示正确的数字。
     * 新增一个函数ajaxGetTodoList来调用原有的zen层函数showWorkCount。
     * 在mainNavbar组件上新增参数badgeMode和badgeMethod，当badgeMode为async的时候，初始化组件时会调用badgeMethod函数，调用ajax方法获取badgeItems。
     * 最终在badgeMethod的函数中根据返回的badgeItems渲染待办事项数量。
     *
     */
}
