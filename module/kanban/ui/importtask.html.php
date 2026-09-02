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
        picker(set::name('lane'), set::items($lanePairs), set::style(array('width' => '200px')), set::required(true))
    )
);

searchForm
(
    set::module('workTask'),
    set::simple(true),
    set::show(true),
    set::onSearch(jsRaw("window.onSearchTasks"))
);

/* Reuse the workbench task list fields, support advanced table. */
if(empty($config->my->task->dtable->fieldList['name']))
{
    include $app->getModulePath('', 'my') . 'config/dtable/task.php';
}

$config->my->task->dtable->fieldList['name']['nestedToggle'] = false;
unset($config->my->task->dtable->fieldList['actions']);
foreach($config->my->task->dtable->fieldList as $id => $field) $config->my->task->dtable->fieldList[$id]['sortType'] = false;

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
    $task->executionName = !empty($task->executionMultiple) ? $task->executionName : '';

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
$cols  = $this->loadModel('datatable')->getSetting('my', 'task');
unset($cols['actions']);
foreach($cols as $id => $col) $cols[$id]['sortType'] = false;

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
        set::customCols(true),
        set::cols(array_values($cols)),
        set::data($data),
        set::footToolbar(array('items' => array(array('text' => $lang->kanban->importAB, 'btnType' => 'primary', 'className' => 'size-sm batch-btn', 'data-url' => inlink('importTask', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID"))))),
        set::footPager(usePager())
    )
);
