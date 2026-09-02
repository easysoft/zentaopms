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
jsVar('methodName', $this->app->rawMethod);

$app->loadLang('project');
$app->loadLang('program');

featureBar
(
    inputGroup
    (
        setClass('mb-2'),
        span(set::className('input-group-addon'), $lang->kanban->selectedLane),
        picker(set::name('lane'), set::items($lanePairs), set::value(key($lanePairs)), set::style(array('width' => '200px')), set::required(true))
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
    $projectList[]   = $project;
}

/* Reuse the project list dtable fields. */
$config->project->dtable->fieldList['PM']['type'] = 'user';
unset($config->project->dtable->fieldList['PM']['link']);
unset($config->project->dtable->fieldList['PM']['data-toggle']);
unset($config->project->dtable->fieldList['PM']['data-size']);
unset($config->project->dtable->fieldList['name']['link']);
unset($config->project->dtable->fieldList['deliverable']);
unset($config->project->dtable->fieldList['workflowGroup']);
unset($config->project->dtable->fieldList['actions']);

foreach($config->project->dtable->fieldList as $id => $field) $config->project->dtable->fieldList[$id]['sortType'] = false;

$cols = array_values($config->project->dtable->fieldList);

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
        set::footToolbar(array('items' => array(array('text' => $lang->kanban->importAB, 'btnType' => 'primary', 'className' => 'size-sm batch-btn', 'data-url' => inlink('importProject', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID"))))),
        set::footPager(usePager())
    )
);
