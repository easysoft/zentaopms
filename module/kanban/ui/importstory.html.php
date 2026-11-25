<?php
/**
 * The importstory view file of kanban module of ZenTaoPMS.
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

$app->loadLang('story');
$app->loadLang('requirement');

featureBar
(
    inputGroup
    (
        setClass('mb-2'),
        span(set::className('input-group-addon'), $lang->kanban->selectedStoryType),
        picker
        (
            set::name('storyType'),
            set::items($storyTypeList),
            set::value($storyType),
            set::style(array('width' => '160px')),
            set('data-on', 'change'),
            set('data-call', 'changeStoryType'),
            set::required(false)
        ),
        span(set::className('input-group-addon'), $lang->kanban->selectedLane),
        picker(set::name('lane'), set::items($lanePairs), set::value($laneID), set::style(array('width' => '200px')), set('data-on', 'change'), set('data-call', 'changeLane'), set::required(true))
    )
);

searchForm
(
    set::module($searchModule),
    set::simple(true),
    set::show(true),
    set::onSearch(jsRaw("window.onSearchStories"))
);

/* Reuse the workbench story list dtable fields. */
if(empty($config->my->story->dtable->fieldList['title']))
{
    $isEn = $app->getClientLang() == 'en';
    include $app->getModulePath('', 'my') . 'config/dtable/story.php';
}

/* 表头名称列需随需求类型切换，展示为研发需求名称/业务需求名称/用户需求名称。 */
$config->my->story->dtable->fieldList['title']['title'] = $lang->story->title;

$config->my->story->dtable->fieldList['id']['type']           = 'checkID';
$config->my->story->dtable->fieldList['id']['checkbox']       = true;
$config->my->story->dtable->fieldList['title']['nestedToggle'] = false;

$config->my->story->dtable->fieldList['moduleTitle']['name']     = 'moduleTitle';
$config->my->story->dtable->fieldList['moduleTitle']['title']    = $lang->story->module;
$config->my->story->dtable->fieldList['moduleTitle']['type']     = 'text';
$config->my->story->dtable->fieldList['moduleTitle']['sortType'] = false;
$config->my->story->dtable->fieldList['moduleTitle']['group']    = 3;

/* 弹窗需求列表固定字段：ID、需求名称、所属产品、所属模块、创建者、指派给、预计、状态、阶段。 */
$storyColumnList = array('id', 'title', 'productTitle', 'moduleTitle', 'createdBy', 'assignedTo', 'estimate', 'status', 'stage');
$cols = array();
foreach($storyColumnList as $field)
{
    if(!isset($config->my->story->dtable->fieldList[$field])) continue;
    $col = $config->my->story->dtable->fieldList[$field];
    $col['show']     = true;
    $col['sortType'] = false;
    $cols[$field]    = $col;
}

$cols['stage']['statusMap']      = $lang->story->stageList + $lang->requirement->stageList;
$cols['title']['link']['module'] = $storyType;

$stories = array_values($stories2Imported);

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
            set::id('table-kanban-importstory'),
            set::checkable(true),
            set::userMap($users),
            set::cols(array_values($cols)),
            set::data($stories),
            set::footToolbar(array('items' => array(array('text' => $lang->kanban->importAB, 'btnType' => 'primary', 'className' => 'size-sm batch-btn', 'data-url' => inlink('importStory', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID&laneID=$laneID&storyType=$storyType"))))),
            set::footPager(usePager())
        )
    )
);
