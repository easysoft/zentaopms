<?php
/**
 * The importproject view file of kanban module of ZenTaoPMS.
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Yuting Wang <wangyuting@easycorp.ltd>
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

$app->loadLang('project');
$app->loadLang('program');

jsVar('langManDay', $lang->project->manDay);

featureBar
(
    inputGroup
    (
        setClass('mb-2'),
        span(set::className('input-group-addon'), $lang->kanban->selectedLane),
        picker(set::name('lane'), set::items($lanePairs), set::value($laneID), set::style(array('width' => '200px')), set('data-on', 'change'), set('data-call', 'changeLane'), set::required(true))
    )
);

searchForm
(
    set::module('project'),
    set::simple(true),
    set::show(true),
    set::onSearch(jsRaw("window.onSearchProjects"))
);

/* Prepare project data. */
$currencySymbol = isset($lang->project->currencySymbol) ? $lang->project->currencySymbol : array();
$projectModel   = $this->loadModel('project');
$projectList    = array();
foreach($projects2Imported as $project)
{
    $budget          = $projectModel->getBudgetWithUnit($project->budget);
    $project->budget = !empty($project->budget) ? (isset($currencySymbol[$project->budgetUnit]) ? $currencySymbol[$project->budgetUnit] : '') . ' ' . $budget : '';
    if(!is_null($project->end) && str_contains($project->end, LONG_TIME)) $project->end = $lang->project->longTime;
    $projectList[]   = $project;
}

/* Reuse the project list dtable fields. */
$config->project->dtable->fieldList['PM']['type'] = 'user';
unset($config->project->dtable->fieldList['PM']['link']);
unset($config->project->dtable->fieldList['PM']['data-toggle']);
unset($config->project->dtable->fieldList['PM']['data-size']);

/* 弹窗项目列表固定字段：ID、项目名称、项目代号、计划开始、状态、负责人、预计、消耗、进度、执行数、预算、人数、已投入、计划完成、实际开始、实际完成。 */
$projectColumnList = array('id', 'name', 'code', 'begin', 'status', 'PM', 'estimate', 'consume', 'progress', 'executionCount', 'budget', 'teamCount', 'invested', 'end', 'realBegan', 'realEnd');
$cols = array();
foreach($projectColumnList as $field)
{
    if(!isset($config->project->dtable->fieldList[$field])) continue;
    $col = $config->project->dtable->fieldList[$field];
    $col['name']     = $field;
    $col['show']     = true;
    $col['sortType'] = false;
    $cols[$field]    = $col;
}
$cols = array_values($cols);

div
(
    set::className('mb-2'),
    setStyle('height', 'calc(100vh - 240px)'),
    formBase
    (
        setID('linkForm'),
        set::actions(''),
        setClass('mt-2'),
        dtable
        (
            set::id('table-kanban-importproject'),
            set::fixedLeftWidth('0.33'),
            set::checkable(true),
            set::userMap($users),
            set::cols($cols),
            set::data($projectList),
            set::onRenderCell(jsRaw('window.renderImportProjectCell')),
            set::footToolbar(array('items' => array(array('text' => $lang->kanban->importAB, 'btnType' => 'primary', 'className' => 'size-sm batch-btn', 'data-url' => inlink('importProject', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID"))))),
            set::footPager(usePager())
        )
    )
);
