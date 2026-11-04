<?php
declare(strict_types=1);
/**
 * The view file of kanban module of ZenTaoPMS.
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Sun Guangming <sunguangming@easycorp.ltd>
 * @package     kanban
 * @link        https://www.zentao.net
 */
namespace zin;

$canModify = !empty($this->config->CRKanban) || $kanban->status != 'closed';

$laneCount = 0;
$groupCols = array(); // 卡片可以移动到的同一group下的列。
foreach($kanbanList as $current => $region)
{
    foreach($region['items'] as $index => $group)
    {
        $groupID = $group['id'];

        foreach($group['data']['cols'] as $colIndex => $col)
        {
            if($col['parent'] != '-1') $groupCols[$groupID][$col['id']] = $col['title'];
        }

        $kanbanList[$current]['items'][$index] = $group;
        $kanbanList[$current]['kanbanProps']['getLane']           = jsRaw('window.getLane');
        $kanbanList[$current]['kanbanProps']['getCol']            = jsRaw('window.getCol');
        $kanbanList[$current]['kanbanProps']['getItem']           = jsRaw('window.getItem');
        $kanbanList[$current]['kanbanProps']['colWidth']          = 'auto';
        $kanbanList[$current]['kanbanProps']['laneHeight']        = 'auto';
        $kanbanList[$current]['kanbanProps']['minColWidth']       = $kanban->fluidBoard == '0' ? $kanban->colWidth : $kanban->minColWidth;
        $kanbanList[$current]['kanbanProps']['maxColWidth']       = $kanban->fluidBoard == '0' ? $kanban->colWidth : $kanban->maxColWidth;
        $kanbanList[$current]['kanbanProps']['maxLaneHeight']     = '500';
        $kanbanList[$current]['kanbanProps']['colProps']          = array('actions' => jsRaw('window.getColActions'), 'titleAlign' => $kanban->alignment, 'showWIP' => $kanban->showWIP, 'limitWIP' => $kanban->limitWIP);
        $kanbanList[$current]['kanbanProps']['laneProps']         = array('actions' => jsRaw('window.getLaneActions'));
        $kanbanList[$current]['kanbanProps']['itemProps']         = array('actions' => jsRaw('window.getItemActions'));
        $kanbanList[$current]['kanbanProps']['backgroundPattern'] = (int)$kanban->backgroundPattern === 1 ? 'horizontal' : 'vertical';

        if($canModify)
        {
            $kanbanList[$current]['kanbanProps']['canDrop'] = jsRaw('window.canDrop');
            $kanbanList[$current]['kanbanProps']['onDrop']  = jsRaw('window.onDrop');
        }
    }

    $laneCount += $region['laneCount'];
}

$regionMenu   = array();
$regionMenu[] = li(set::className($regionID == 'all' ? 'active' : ''), a(set::href('javascript:;'), span(set::title($lang->kanbanregion->all), $lang->kanbanregion->all)), set('data-on', 'click'), set('data-call', 'clickRegionMenu'), set('data-params', 'event'), set('data-region', 'all'));
foreach($regions as $currentRegionID => $regionName) $regionMenu[] = li(set::className($regionID == $currentRegionID ? 'active' : ''), a(set::href('javascript:;'), span(set::title($regionName), $regionName)), set('data-on', 'click'), set('data-call', 'clickRegionMenu'), set('data-params', 'event'), set('data-region', $currentRegionID));

$privs = array();
$privs['canCreateCard']      = common::hasPriv('kanban', 'createCard');
$privs['canBatchCreateCard'] = common::hasPriv('kanban', 'batchCreateCard');
$privs['canMoveCard']        = common::hasPriv('kanban', 'moveCard');
$privs['canModify']          = (!empty($this->config->CRKanban) || $kanban->status != 'closed');
$privs['canViewPlan']        = common::hasPriv('productplan', 'view');
$privs['canViewRelease']     = common::hasPriv('release', 'view');
$privs['canViewExecution']   = common::hasPriv('execution', 'task');
$privs['canViewBuild']       = common::hasPriv('build', 'view');
$privs['canViewTicket']      = common::hasPriv('ticket', 'view');
$privs['canViewProgram']     = common::hasPriv('program', 'project');
$privs['canViewProject']     = common::hasPriv('project', 'view');
$privs['canViewTask']        = common::hasPriv('task', 'view');
$privs['canViewEpic']        = common::hasPriv('epic', 'view');
$privs['canViewRequirement'] = common::hasPriv('requirement', 'view');
$privs['canViewStory']       = common::hasPriv('story', 'view');
$privs['canViewBug']         = common::hasPriv('bug', 'view');

$app->loadLang('release');
$app->loadLang('execution');
$app->loadLang('program');
$app->loadLang('project');
$app->loadLang('task');
$app->loadLang('story');
$app->loadLang('requirement');
$app->loadLang('bug');
$this->loadModel('productplan');
$expireDays = isset($config->kanban->reminder->expireDays) ? $config->kanban->reminder->expireDays : 1;
jsVar('laneCount',  $laneCount);
jsVar('kanbanLang', $lang->kanban);
jsVar('columnLang', $lang->kanbancolumn);
jsVar('laneLang', $lang->kanbanlane);
jsVar('cardLang', $lang->kanbancard);
jsVar('executionLang', $lang->execution);
jsVar('releaseLang', $lang->release);
jsVar('productplanLang', $lang->productplan);
jsVar('ticketLang', isset($lang->ticket) ? $lang->ticket : '');
jsVar('programLang', $lang->program);
jsVar('projectLang', $lang->project);
jsVar('taskLang', $lang->task);
$storyLang = clone $lang->story;
if(isset($lang->requirement->stageList)) $storyLang->stageList = $lang->story->stageList + $lang->requirement->stageList;
jsVar('storyLang', $storyLang);
jsVar('bugLang', $lang->bug);
jsVar('kanbanID', $kanban->id);
jsVar('kanban', $kanban);
jsVar('groupCols', $groupCols);
jsVar('vision', $config->vision);
jsVar('colorList', $config->kanban->cardColorList);
jsVar('futureDate', $config->productplan->future);
jsVar('LONG_TIME', LONG_TIME);
jsVar('userList', $userList);
jsVar('expireDays', $expireDays);
jsVar('today', helper::today());
jsVar('privs', $privs);

dropmenu(set::tab('kanban'), set::objectID($kanban->id));

ul
(
    set::className('regionMenu'),
    $regionMenu
);

div
(
    set::id('kanbanList'),
    zui::kanbanList
    (
        set::key('kanban'),
        set('$replace', false),
        set::items($kanbanList),
        set::height('calc(100vh - 120px)')
    )
);

div(set::id('archivedCards'));
div(set::id('archivedColumns'));
