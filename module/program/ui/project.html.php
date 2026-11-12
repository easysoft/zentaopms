<?php
namespace zin;

jsVar('confirmDeleteTip', $lang->project->confirmDelete);

dropmenu();

featureBar
(
    set::current($browseType),
    set::linkParams("programID={$programID}&browseType={key}&orderBy=$orderBy&recTotal={$pager->recTotal}&recPerPage={$pager->recPerPage}"),
    checkbox
    (
        setID('involved'),
        set::name('involved'),
        set::checked($this->cookie->involved),
        set::text($lang->project->mine)
    )
);

toolbar
(
    hasPriv('project', 'create') ? item(set
    (array(
        'text' => $lang->project->create,
        'icon' => 'plus',
        'class'=> 'btn primary',
        'url'  => $this->createLink('project', 'createGuide', "programID={$programID}"),
        'data-toggle' => 'modal'
    ))) : null,
);

$cols = $this->config->project->dtable->fieldList;
$cols['progress']['sortType'] = false;

$projectStats = initTableData($projectStats, $cols, $this->project);

$waitCount      = 0;
$doingCount     = 0;
$suspendedCount = 0;
$closedCount    = 0;
$isEffortDay    = helper::isEffortDay();
$projectIdList  = array_column($projectStats, 'id');
$storyGroup     = $this->loadModel('story')->fetchStoriesByProjectIdList($projectIdList);
$executionGroup = $this->loadModel('execution')->fetchExecutionsByProjectIdList($projectIdList);
foreach($projectStats as $project)
{
    if($browseType == 'all')
    {
        if($project->status == 'wait')      $waitCount ++;
        if($project->status == 'doing')     $doingCount ++;
        if($project->status == 'suspended') $suspendedCount ++;
        if($project->status == 'closed')    $closedCount ++;
    }

    $projectStories = zget($storyGroup, $project->id, array());
    $project->storyCount  = count($projectStories);
    $project->storyPoints = round(array_sum(array_column($projectStories, 'estimate')), 2) . ' ' . $this->config->hourUnit;

    $executions = zget($executionGroup, $project->id, array());
    $project->executionCount = count($executions);

    if(!empty($project->delay) && $project->delay > 0)
    {
        $project->postponed = true;
        $project->delayInfo = sprintf($lang->project->delayInfo, $project->delay);
    }

    $project = $this->project->formatDataForList($project, $PMList);
    /*
      TODO【项目列表-预计工时-单位去重】
      现状：这里仅在人天模式下重新格式化工时；模型移除固定单位拼接后，小时模式将缺少单位。
      设计（伪代码）：
        将 if($isEffortDay) 条件分支改为始终执行，对原始 estimate、consumed、left 调用 helper::formatEffort()。
        删除不再使用的 $isEffortDay 变量，其余项目列表数据保持不变。
      备注：
        - consumed 必须使用原始小时字段，不能使用已展示化的 consume。
        - helper::formatEffort() 同时负责小时与人天换算，调用一次即可得到 h 或 d。
    */
    if($isEffortDay)
    {
        $project->estimate = helper::formatEffort((float)$project->estimate);
        $project->consume  = helper::formatEffort((float)$project->consumed);
        $project->left     = helper::formatEffort((float)$project->left);
    }
}

$canBatchEdit = hasPriv('project', 'batchEdit');
$summary      = $browseType == 'all' ? sprintf($lang->project->allSummary, count($projectStats), $waitCount, $doingCount, $suspendedCount, $closedCount) : sprintf($lang->project->summary, count($projectStats));
$footToolbar  = $canBatchEdit ? array('items' => array(array('text' => $lang->edit, 'class' => 'btn batch-btn size-sm secondary', 'data-url' => $this->createLink('project', 'batchEdit', "from=pgmproject&programID={$programID}")))) : null;

dtable
(
    set::userMap($users),
    set::cols($cols),
    set::data(array_values($projectStats)),
    set::checkable($canBatchEdit),
    set::nested(false),
    set::onRenderCell(jsRaw('window.renderCell')),
    set::orderBy($orderBy),
    set::sortLink(createLink('program', 'project', "programID={$programID}&&browseType={$browseType}&orderBy={name}_{sortType}&recTotal={$pager->recTotal}&recPerPage={$pager->recPerPage}&pageID={$pager->pageID}")),
    set::footToolbar($footToolbar),
    set::footPager(usePager()),
    !$canBatchEdit ? set::footer([jsRaw("function(){return {html: '{$summary}'};}"), 'flex', 'pager']) : null,
    set::checkInfo(jsRaw("function(checkedIDList){ return window.footerSummary(checkedIDList, '{$summary}');}"))
);

render();
