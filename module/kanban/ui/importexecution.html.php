<?php
/**
 * The importexecution view file of kanban module of ZenTaoPMS.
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

featureBar
(
    inputGroup
    (
        setClass('mb-2'),
        span(setClass('input-group-addon'), $lang->kanban->selectedProject),
        picker(set::name('project'), set::items($projects), set::value($selectedProjectID), set::style(array('width' => '200px')), set('data-on', 'change'), set('data-call', 'changeProject'), set::required(true)),
        span(setClass('input-group-addon'), $lang->kanban->selectedLane),
        picker(set::name('lane'), set::items($lanePairs), set::value($laneID), set::style(array('width' => '200px')), set('data-on', 'change'), set('data-call', 'changeLane'), set::required(true))
    )
);

searchForm
(
    set::className('linkSearchForm'),
    set::module('execution'),
    set::simple(true),
    set::show(true),
    set::onSearch(jsRaw('window.onSearchExecutions'))
);

$config->execution->dtable->fieldList['rawID']['name'] = 'id';
$config->execution->dtable->fieldList['nameCol']['name'] = 'name';
$config->execution->dtable->fieldList['nameCol']['type'] = 'title';
$config->execution->dtable->fieldList['PM']['type']   = 'user';
unset($config->execution->dtable->fieldList['nameCol']['link']);
unset($config->execution->dtable->fieldList['nameCol']['nestedToggle']);
unset($config->execution->dtable->fieldList['project']);
unset($config->execution->dtable->fieldList['createdDate']);
unset($config->execution->dtable->fieldList['begin']);
unset($config->execution->dtable->fieldList['realBegan']);
unset($config->execution->dtable->fieldList['realEnd']);
unset($config->execution->dtable->fieldList['progress']);
unset($config->execution->dtable->fieldList['burn']);
unset($config->execution->dtable->fieldList['actions']);

foreach($config->execution->dtable->fieldList as $id => $field) $config->execution->dtable->fieldList[$id]['sortType'] = false;

$cols = array_values($config->execution->dtable->fieldList);
foreach($cols as $key => $col)
{
    if($cols[$key]['name'] == 'name') $cols[$key]['title'] = $lang->kanban->importExecution;
    if($cols[$key]['name'] == 'PM')   $cols[$key]['title'] = $lang->execution->execPM;

    if($cols[$key]['name'] == 'deliverable') unset($cols[$key]);
}

div
(
    set::className('mb-2'),
    setStyle('height', 'calc(100vh - 240px)'),
    formBase
    (
        setID('linkForm'),
        set::actions(''),
        dtable
        (
            set::id('linkExecution'),
            set::checkable(true),
            set::userMap($users),
            set::cols(array_values($cols)),
            set::data(array_values($executions2Imported)),
            set::footToolbar(array('items' => array(array('text' => $lang->kanban->importAB, 'btnType' => 'primary', 'className' => 'size-sm batch-btn', 'data-url'  => inlink('importExecution', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID"))))),
            set::footPager(usePager())
        )
    )
);
