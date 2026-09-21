<?php
/**
 * The importplan view file of kanban module of ZenTaoPMS.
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
        span(set::className('input-group-addon'), $lang->kanban->selectedProduct),
        picker(set::name('product'), set::items($products), set::value($selectedProductID), set::style(array('width' => '200px')), set('data-on', 'change'), set('data-call', 'changeProduct'), set::required(true)),
        span(set::className('input-group-addon'), $lang->kanban->selectedLane),
        picker(set::name('lane'), set::items($lanePairs), set::value($laneID), set::style(array('width' => '200px')), set('data-on', 'change'), set('data-call', 'changeLane'), set::required(true))
    )
);

searchForm
(
    set::className('linkSearchForm'),
    set::module('productplan'),
    set::simple(true),
    set::show(true),
    set::onSearch(jsRaw('window.onSearchPlans'))
);

unset($config->productplan->dtable->fieldList['title']['link']);
unset($config->productplan->dtable->fieldList['title']['nestedToggle']);
unset($config->productplan->dtable->fieldList['branchName']);
unset($config->productplan->dtable->fieldList['execution']);
unset($config->productplan->dtable->fieldList['actions']);

foreach($config->productplan->dtable->fieldList as $id => $field) $config->productplan->dtable->fieldList[$id]['sortType'] = false;

foreach($plans2Imported as $plan)
{
    $plan->desc  = strip_tags($plan->desc);
    if($plan->begin == $this->config->productplan->future) $plan->begin = $this->lang->productplan->future;
    if($plan->end   == $this->config->productplan->future) $plan->end   = $this->lang->productplan->future;
    $plan->desc     = strip_tags($plan->desc);
}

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
            set::id('linkPlan'),
            set::checkable(true),
            set::sortType(false),
            set::cols(array_values($config->productplan->dtable->fieldList)),
            set::data(array_values($plans2Imported)),
            set::footToolbar(array('items' => array(array('text' => $lang->kanban->importAB, 'btnType' => 'primary', 'className' => 'size-sm batch-btn', 'data-url'  => inlink('importplan', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID"))))),
            set::footPager(usePager())
        )
    )
);
