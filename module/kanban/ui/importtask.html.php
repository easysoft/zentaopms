<?php
/**
 * The importtask view file of kanban module of ZenTaoPMS.
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      wangyidong <yidong@cnezsoft.com>
 * @package     kanban
 * @link        https://www.zentao.net
 */
namespace zin;

jsVar('kanbanID', $kanbanID);
jsVar('regionID', $regionID);
jsVar('groupID',  $groupID);
jsVar('columnID', $columnID);
jsVar('laneID',   $laneID);
jsVar('methodName', $this->app->rawMethod);

$app->loadLang('execution');
$app->loadLang('task');

featureBar
(
    inputGroup
    (
        setClass('mb-2'),
        span(set::className('input-group-addon'), $lang->kanban->selectedExecution),
        picker
        (
            set::name('execution'),
            set::tree(true),
            set::items($executionItems),
            set::value($selectedExecutionID),
            set::style(array('width' => '240px')),
            set('data-on', 'change'),
            set('data-call', 'changeExecution'),
            set::required(false)
        ),
        span(set::className('input-group-addon'), $lang->kanban->selectedLane),
        picker(set::name('lane'), set::items($lanePairs), set::value($laneID), set::style(array('width' => '200px')), set('data-on', 'change'), set('data-call', 'changeLane'), set::required(true))
    )
);

searchForm
(
    set::module('workTask'),
    set::simple(true),
    set::show(true),
    set::onSearch(jsRaw("window.onSearchTasks"))
);

/* 复用任务字段定义，弹窗中按固定字段展示。 */
if(empty($config->my->task->dtable->fieldList['name']))
{
    include $app->getModulePath('', 'my') . 'config/dtable/task.php';
}

$config->my->task->dtable->fieldList['name']['nestedToggle'] = false;
unset($config->my->task->dtable->fieldList['actions']);

$tasks = $tasks2Imported;
$parents = array();
foreach($tasks as $task)
{
    if($task->parent <= 0 || isset($tasks[$task->parent]) || isset($parents[$task->parent])) continue;
    $parents[$task->parent] = $task->parent;
}
$parentPairs = !empty($parents) ? $this->loadModel('task')->getPairsByIdList($parents) : array();
foreach($tasks as $task)
{
    $task->estimate = $task->estimate . $this->lang->execution->workHourUnit;
    $task->consumed = $task->consumed . $this->lang->execution->workHourUnit;
    $task->left     = $task->left     . $this->lang->execution->workHourUnit;
    $task->status   = !empty($task->storyStatus) && $task->storyStatus == 'active' && $task->latestStoryVersion > $task->storyVersion && !in_array($task->status, array('cancel', 'closed')) ? 'changed' : $task->status;

    if($task->parent > 0)
    {
        if(isset($tasks[$task->parent]))
        {
            $tasks[$task->parent]->hasChild = true;
        }
        else
        {
            $task->name = zget($parentPairs, $task->parent, '') . ' / ' . $task->name;
            $task->parent = 0;
        }
    }
}

$tasks = initTableData($tasks, $config->my->task->dtable->fieldList, $this->task);

/* 弹窗任务列表固定字段：ID、任务名称、P、状态、指派人、进度、预计、消耗、剩余、所属项目、所属执行、预计开始、截止、实际开始、实际完成、创建者、完成者。 */
$taskColumnList = array('id', 'name', 'pri', 'status', 'assignedTo', 'progress', 'estimate', 'consumed', 'left', 'projectName', 'executionName', 'estStarted', 'deadline', 'realStarted', 'finishedDate', 'createdBy', 'finishedBy');
$cols = array();
foreach($taskColumnList as $field)
{
    if(!isset($config->my->task->dtable->fieldList[$field])) continue;
    $col = $config->my->task->dtable->fieldList[$field];
    $col['show']     = true;
    $col['sortType'] = false;
    $cols[$field]    = $col;
}
if(isset($cols['name'])) $cols['name']['nestedToggle'] = false;

$lang->task->statusList['changed'] = $lang->task->storyChange;
$data = array();
foreach($tasks as $task)
{
    if(!isset($task->rawStatus)) $task->rawStatus = $task->status;
    $task->status = $this->processStatus('task', $task);
    $task->estimate = helper::formatHours($task->estimate);
    $task->consumed = helper::formatHours($task->consumed);
    $task->left     = helper::formatHours($task->left);
    $data[] = $task;
}

div
(
    set::className('mb-2'),
    setStyle('height', 'calc(100vh - 240px)'),
    formBase
    (
        set::id('linkForm'),
        set::actions(''),
        set::className('mt-2'),
        dtable
        (
            set::id('table-kanban-importtask'),
            set::checkable(true),
            set::userMap($users),
            set::cols(array_values($cols)),
            set::data($data),
            set::onRenderCell(jsRaw('window.renderImportTaskCell')),
            set::footToolbar(array('items' => array(array('text' => $lang->kanban->importAB, 'btnType' => 'primary', 'className' => 'size-sm batch-btn', 'data-url' => inlink('importTask', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID"))))),
            set::footPager(usePager())
        )
    )
);
