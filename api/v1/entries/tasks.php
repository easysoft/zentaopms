<?php
/**
 * The tasks entry point of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）有限公司(ZenTao Software (Qingdao) Co., Ltd. www.cnezsoft.com)
 * @license     ZPL(http://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Chunsheng Wang <chunsheng@cnezsoft.com>
 * @package     entries
 * @version     1
 * @link        https://www.zentao.net
 */
class tasksEntry extends entry
{
    /**
     * GET method.
     *
     * @param  int    $executionID
     * @access public
     * @return string
     */
    public function get($executionID = 0)
    {
        /* Get tasks by search, search arguments available: pri, assignedTo, status, id, name. Pager arguments will be utilized as well. */
        if($this->param('search', 0) == 1) // TODO: document this api.
        {
            $this->loadModel('task');
            $searchParams = array();
            foreach(array('pri' => 'priList', 'assignedTo' => 'assignedToList', 'status' => 'statusList', 'id' => 'idList', 'name' => 'taskName') as $field => $condName)
            {
                if($this->param($field, false))
                {
                    $searchParams[$condName] = $this->param($field);
                    continue;
                }
                if($this->param($condName, false)) $searchParams[$condName] = $this->param($condName);
            }

            foreach(array('priList', 'idList') as $condName)
            {
                if(!isset($searchParams[$condName])) continue;
                $values = is_array($searchParams[$condName]) ? $searchParams[$condName] : explode(',', (string)$searchParams[$condName]);
                $searchParams[$condName] = array_map('intval', $values);
            }
            if(isset($searchParams['statusList']) && !$this->isValidTaskStatus($searchParams['statusList'])) return $this->sendError(400, 'Invalid status.');

            $this->app->loadClass('pager', $static = true);
            $pager = pager::init($this->param('total', 0), $this->param('limit', 20), $this->param('page', 1));
            $tasks = $this->task->getListByCondition((object)$searchParams, $this->param('order', 'id_desc'), $pager);

            $data = new stdclass();
            $data->status = 'success';
            $data->data   = new stdclass();
            $data->data->tasks = array_values($tasks);
            $data->data->pager = (object)$pager;
        }
        elseif(!$executionID)
        {
            /* Get my tasks defaultly. */
            $control = $this->loadController('my', 'task');
            $control->task($this->param('type', 'assignedTo'), $this->param('order', 'id_desc'), (int)$this->param('total', 0), (int)$this->param('limit', 20), (int)$this->param('page', 1));
            $data = $this->getData();
        }
        else
        {
            /* If $executionID is a project that have no execution, get real executionID. */
            $project = $this->loadModel('project')->getByID($executionID);
            if($project and $project->type == 'project' and !$project->multiple)
            {
                $executions = $this->loadModel('execution')->getList($project->id);
                foreach($executions as $execution)
                {
                    if(!$execution->multiple)
                    {
                        $executionID = $execution->id;
                        break;
                    }
                }
            }

            /* Get tasks by execution. */
            $status = $this->param('status', 'all');
            if(!is_string($status)) return $this->sendError(400, 'Invalid status.');

            $status      = strtolower(str_replace(' ', '', $status));
            $browseTypes = array('all', 'unclosed', 'byexecution', 'undone', 'needconfirm', 'assignedtome', 'delayed', 'finishedbyme', 'myinvolved', 'assignedbyme', 'review', 'reviewedby');
            if(!in_array($status, $browseTypes) && !$this->isValidTaskStatus($status)) return $this->sendError(400, 'Invalid status.');

            $control = $this->loadController('execution', 'task');
            $control->task((int)$executionID, $status, 0, $this->param('order', 'id_desc'), 0, (int)$this->param('limit', 100), (int)$this->param('page', 1));
            $data = $this->getData();
        }

        if(isset($data->status) and $data->status == 'success')
        {
            $tasks  = $data->data->tasks;
            $pager  = $data->data->pager;
            $mergeChildren = $this->param('mergeChildren', 0);

            $result = array();
            $tasksMap = array();

            if($mergeChildren)
            {
                /* Build tasks map. */
                foreach($tasks as $task)
                {
                    $tasksMap[$task->id] = $task;
                }

                /* Merge children tasks into parent tasks. */
                foreach($tasksMap as $task)
                {
                    if(!empty($task->parent) && $task->parent != 0 && $task->parent != '0' && isset($tasksMap[$task->parent]))
                    {
                        $parentTask = $tasksMap[$task->parent];
                        if(!isset($parentTask->children)) $parentTask->children = array();
                        $parentTask->children[] = $task;
                    }
                }

                /* Only return parent tasks (tasks with no parent or parent not in the map). */
                foreach($tasksMap as $task)
                {
                    if(empty($task->parent) || $task->parent == 0 || $task->parent == '0' || !isset($tasksMap[$task->parent]))
                    {
                        if(isset($task->children)) $task->children = array_values((array)$task->children);
                        $result[] = $this->format($task, 'deadline:date,openedBy:user,openedDate:time,assignedTo:user,assignedDate:time,realStarted:time,finishedBy:user,finishedDate:time,closedBy:user,closedDate:time,canceledBy:user,canceledDate:time,lastEditedBy:user,lastEditedDate:time,deleted:bool,mailto:userList');
                    }
                }

                /* Adjust pager total when mergeChildren is enabled. */
                $pager->recTotal = count($result);
            }
            else
            {
                foreach($tasks as $task)
                {
                    if(isset($task->children)) $task->children = array_values((array)$task->children);
                    $result[] = $this->format($task, 'deadline:date,openedBy:user,openedDate:time,assignedTo:user,assignedDate:time,realStarted:time,finishedBy:user,finishedDate:time,closedBy:user,closedDate:time,canceledBy:user,canceledDate:time,lastEditedBy:user,lastEditedDate:time,deleted:bool,mailto:userList');
                }
            }

            return $this->send(200, array('page' => $pager->pageID, 'total' => $pager->recTotal, 'limit' => $pager->recPerPage, 'tasks' => $result));
        }

        if(isset($data->status) and $data->status == 'fail') return $this->sendError(zget($data, 'code', 400), $data->message);
        return $this->sendError(400, 'error');
    }

    /**
     * POST method.
     *
     * @param  int    $executionID
     * @access public
     * @return string
     */
    public function post($executionID)
    {
        $control = $this->loadController('task', 'create');

        $fields = 'name,type,mode,assignedTo,estimate,story,execution,project,module,pri,desc,estStarted,deadline,mailto,team,teamEstimate,multiple,uid';
        $this->batchSetPost($fields);

        $this->setPost('execution',  $executionID);
        $this->setPost('assignedTo', $this->request('assignedTo', ''));
        $this->setPost('module',     $this->request('module', 0));
        $this->setPost('story',      $this->request('story', 0));

        if($this->request('multiple'))
        {
            if(count($this->request('team')) != count($this->request('teamEstimate'))) return $this->sendError(400, 'Arrays team and teamEstimate should be the same length');

            /* Check if team estimate is greater than 0. */
            $team         = $this->request('team', array());
            $teamEstimate = $this->request('teamEstimate', array());
            $users        = $this->loadModel('user')->getPairs('noletter');

            if(count($team) < 2) return $this->sendError(400, $this->lang->task->error->teamMember);

            foreach($teamEstimate as $index => $estimate)
            {
                if(empty($team[$index])) continue;

                $estimateValue = (float)$estimate;
                if(!is_numeric($estimate) || $estimateValue <= 0)
                {
                    $account  = $team[$index];
                    $realname = zget($users, $account);
                    $errorMsg = sprintf($this->lang->error->gt, $this->lang->task->estimateAB, '0');
                    if($realname) $errorMsg = $realname . ' ' . $errorMsg;
                    return $this->sendError(400, $errorMsg);
                }
            }

            $this->setPost('mode', $this->request('mode', 'linear'));
            $this->setPost('teamSource', array_fill(0, count($this->request('team')), ''));
        }

        $this->requireFields('name,assignedTo,type,estStarted,deadline');

        $control->create((int)$executionID, (int)$this->request('storyID', 0), (int)$this->request('moduleID', 0), (int)$this->request('copyTaskID', 0), (int)$this->request('copyTodoID', 0));

        $data = $this->getData();
        if(!isset($data->id)) return $this->sendError(400, $data->message);

        $task = $this->loadModel('task')->getByID($data->id);

        return $this->send(201, $this->format($task, 'deadline:date,openedBy:user,openedDate:time,assignedTo:user,assignedDate:time,realStarted:time,finishedBy:user,finishedDate:time,closedBy:user,closedDate:time,canceledBy:user,canceledDate:time,lastEditedBy:user,lastEditedDate:time,deleted:bool,mailto:userList'));
    }

    /**
     * 检查任务状态是否合法，支持数组或逗号分隔的多个状态。
     * Check whether the task statuses are valid, an array or comma separated statuses are supported.
     *
     * @param  mixed  $statusList
     * @access private
     * @return bool
     */
    private function isValidTaskStatus($statusList): bool
    {
        if(!is_array($statusList)) $statusList = explode(',', str_replace(' ', '', strtolower((string)$statusList)));
        if(empty($statusList)) return false;

        $this->app->loadLang('task');
        $taskStatuses = array_filter(array_keys($this->lang->task->statusList));
        foreach($statusList as $status)
        {
            if(!is_string($status) || !in_array(strtolower($status), $taskStatuses, true)) return false;
        }
        return true;
    }
}
