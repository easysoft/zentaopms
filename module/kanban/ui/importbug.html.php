<?php
/**
 * The importbug view file of kanban module of ZenTaoPMS.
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

$app->loadLang('bug');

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
    set::module('workBug'),
    set::simple(true),
    set::show(true),
    set::onSearch(jsRaw("window.onSearchBugs"))
);

/* 弹窗 Bug 列表固定字段：ID、Bug标题、优先级、严重程度、所属产品、所属模块、创建者、指派给、状态。 */
$cols = array();
$cols['id'] = array('name' => 'id', 'title' => $lang->idAB, 'type' => 'checkID', 'checkbox' => true, 'fixed' => 'left', 'required' => true, 'show' => true, 'sortType' => false);
$cols['title'] = array('name' => 'title', 'title' => $lang->bug->title, 'type' => 'title', 'fixed' => 'left', 'show' => true, 'sortType' => false);
$cols['pri'] = array('name' => 'pri', 'title' => $lang->bug->pri, 'type' => 'pri', 'priList' => $lang->bug->priList, 'show' => true, 'sortType' => false);
$cols['severity'] = array('name' => 'severity', 'title' => $lang->bug->severity, 'type' => 'severity', 'severityList' => $lang->bug->severityList, 'show' => true, 'sortType' => false);
$cols['productTitle'] = array('name' => 'productTitle', 'title' => $lang->bug->product, 'type' => 'text', 'show' => true, 'sortType' => false);
$cols['moduleTitle'] = array('name' => 'moduleTitle', 'title' => $lang->bug->module, 'type' => 'text', 'show' => true, 'sortType' => false);
$cols['createdBy'] = array('name' => 'createdBy', 'title' => $lang->bug->abbr->createdBy, 'type' => 'user', 'show' => true, 'sortType' => false);
$cols['assignedTo'] = array('name' => 'assignedTo', 'title' => $lang->bug->assignedTo, 'type' => 'user', 'show' => true, 'sortType' => false);
$cols['status'] = array('name' => 'status', 'title' => $lang->bug->abbr->status, 'type' => 'status', 'statusMap' => $lang->bug->statusList, 'show' => true, 'sortType' => false);

if(common::hasPriv('bug', 'view')) $cols['title']['link'] = array('module' => 'bug', 'method' => 'view', 'params' => 'bugID={id}');

$bugs = array_values($bugs2Imported);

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
            set::id('table-kanban-importbug'),
            set::checkable(true),
            set::userMap($users),
            set::cols(array_values($cols)),
            set::data($bugs),
            set::footToolbar(array('items' => array(array('text' => $lang->kanban->importAB, 'btnType' => 'primary', 'className' => 'size-sm batch-btn', 'data-url' => inlink('importBug', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID"))))),
            set::footPager(usePager())
        )
    )
);
