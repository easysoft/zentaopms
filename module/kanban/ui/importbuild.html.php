<?php
/**
 * The importbuild view file of kanban module of ZenTaoPMS.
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
    set::module('kanbanBuild'),
    set::simple(true),
    set::show(true),
    set::onSearch(jsRaw('window.onSearchBuilds'))
);

$config->build->dtable->fieldList['id']['type'] = 'checkID';
unset($config->build->dtable->fieldList['branch']);
unset($config->build->dtable->fieldList['path']);
unset($config->build->dtable->fieldList['actions']);
$config->build->dtable->fieldList['system']['map'] = array(0 => '') + $appList;

foreach($config->build->dtable->fieldList as $id => $field) $config->build->dtable->fieldList[$id]['sortType'] = false;

/*
  TODO【通用看板-导入构建-构建详情跳转归属】
  现状：dtable 未设置 onRenderCell，构建名称按 name.link（build::view）直接跳转，集成构建和无迭代型项目下的构建会落到“执行”下。
  设计（伪代码）：
    dtable
    (
        ...原有参数保持不变...,
        set::onRenderCell(jsRaw('window.renderCell')),   // 新增：在 module/kanban/js/importbuild.ui.js 中按行补充 data-app='project'
        ...
    );
  备注：
    - window.renderCell 的设计骨架已写入 module/kanban/js/importbuild.ui.js，按 row.data.isProjectBuild 判断。
    - 切换项目/泳道或搜索导致 dtable 重新加载（loadComponent('#linkBuild')）时会复用同一份列配置和页面 JS，无需额外处理。
*/
div
(
    set::className('mb-2'),
    setStyle('height', 'calc(100vh - 240px)'),
    formBase
    (
        set::id('linkForm'),
        set::actions(''),
        dtable
        (
            set::id('linkBuild'),
            set::fixedLeftWidth('0.33'),
            set::checkable(true),
            set::userMap($users),
            set::cols(array_values($config->build->dtable->fieldList)),
            set::data(array_values($builds2Imported)),
            set::footToolbar(array('items' => array(array('text' => $lang->kanban->importAB, 'btnType' => 'primary', 'className' => 'size-sm batch-btn', 'data-url'  => inlink('importBuild', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID"))))),
            set::footPager(usePager())
        )
    )
);
