<?php
/**
 * The importrelease view file of kanban module of ZenTaoPMS.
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

foreach($releases2Imported as $release)
{
    $builds = '';
    if($release->builds)
    {
        foreach($release->builds as $build)
        {
            $builds .= $build->name . ' ';
        }
    }
    $release->build   = $builds;
    $release->project = $release->projectName;
    $release->desc    = strip_tags($release->desc);
}

featureBar
(
    inputGroup
    (
        setClass('mb-2'),
        span(setClass('input-group-addon'), $lang->kanban->selectedProduct),
        picker(set::name('product'), set::items($products), set::value($selectedProductID), set::style(array('width' => '200px')), set('data-on', 'change'), set('data-call', 'changeProduct'), set::required(true)),
        span(setClass('input-group-addon'), $lang->kanban->selectedLane),
        picker(set::name('lane'), set::items($lanePairs), set::value($laneID), set::style(array('width' => '200px')), set('data-on', 'change'), set('data-call', 'changeLane'), set::required(true))
    )
);

searchForm
(
    set::className('linkSearchForm'),
    set::module('kanbanRelease'),
    set::simple(true),
    set::show(true),
    set::onSearch(jsRaw('window.onSearchReleases'))
);

$config->release->dtable->fieldList['id']['type'] = 'checkID';
unset($config->release->dtable->fieldList['title']['link']);
unset($config->release->dtable->fieldList['branch']);
unset($config->release->dtable->fieldList['actions']);

$config->release->dtable->fieldList['name']['width'] = 120;

$config->release->dtable->fieldList['system']['type']         = 'shortTitle';
$config->release->dtable->fieldList['system']['checkbox']     = false;
$config->release->dtable->fieldList['system']['nestedToggle'] = false;
$config->release->dtable->fieldList['system']['map']          = array(0 => '') + $appList;

foreach($config->release->dtable->fieldList as $id => $field) $config->release->dtable->fieldList[$id]['sortType'] = false;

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
            set::id('linkRelease'),
            set::cols(array_values($config->release->dtable->fieldList)),
            set::data(array_values($releases2Imported)),
            set::footToolbar(array('items' => array(array('text' => $lang->kanban->importAB, 'btnType' => 'primary', 'className' => 'size-sm batch-btn', 'data-url'  => inlink('importrelease', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID"))))),
            set::footPager(usePager())
        )
    )
);
