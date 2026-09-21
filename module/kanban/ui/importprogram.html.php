<?php
/**
 * The importprogram view file of kanban module of ZenTaoPMS.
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

$app->loadLang('program');
$app->loadLang('project');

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
    set::module('program'),
    set::simple(true),
    set::show(true),
    set::onSearch(jsRaw("window.onSearchPrograms"))
);

/* Prepare program data. */
$currencySymbol = isset($lang->project->currencySymbol) ? $lang->project->currencySymbol : array();
$projectModel   = $this->loadModel('project');
$programList    = array();
foreach($programs2Imported as $program)
{
    $budget         = $projectModel->getBudgetWithUnit($program->budget);
    $program->budget = !empty($program->budget) ? (isset($currencySymbol[$program->budgetUnit]) ? $currencySymbol[$program->budgetUnit] : '') . ' ' . $budget : '';
    if(!is_null($program->end) && str_contains($program->end, LONG_TIME)) $program->end = $lang->program->longTime;
    $programList[]  = $program;
}

$programCols = array();
$programCols['id']     = array('name' => 'id',     'title' => $lang->idAB,             'type' => 'checkID', 'sortType' => false);
$programCols['name']   = array('name' => 'name',   'title' => $lang->program->name,    'type' => 'title',   'flex' => 1, 'sortType' => false);
$programCols['status'] = array('name' => 'status', 'title' => $lang->program->status,  'type' => 'status',  'sortType' => false, 'statusMap' => $lang->program->statusList);
$programCols['PM']     = array('name' => 'PM',     'title' => $lang->program->PM,      'type' => 'user',    'sortType' => false);
$programCols['budget'] = array('name' => 'budget', 'title' => $lang->program->budget,  'sortType' => false);
$programCols['begin']  = array('name' => 'begin',  'title' => $lang->program->begin,   'type' => 'date',    'sortType' => false);
$programCols['end']    = array('name' => 'end',    'title' => $lang->program->end,     'type' => 'date',    'sortType' => false);

if(common::hasPriv('program', 'view')) $programCols['name']['link'] = array('module' => 'program', 'method' => 'view', 'params' => 'programID={id}');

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
            set::id('table-kanban-importprogram'),
            set::fixedLeftWidth('0.33'),
            set::checkable(true),
            set::userMap($users),
            set::cols(array_values($programCols)),
            set::data($programList),
            set::footToolbar(array('items' => array(array('text' => $lang->kanban->importAB, 'btnType' => 'primary', 'className' => 'size-sm batch-btn', 'data-url' => inlink('importProgram', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID"))))),
            set::footPager(usePager())
        )
    )
);
