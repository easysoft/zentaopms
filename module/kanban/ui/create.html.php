<?php
declare(strict_types=1);
/**
 * The create view file of kanban module of ZenTaoPMS.
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Yuting Wang <wangyuting@easycorp.ltd>
 * @package     kanban
 * @link        https://www.zentao.net
 */
namespace zin;
jsVar('spaceID', $spaceID);
jsVar('spaceType', $type);
$isEn = $app->getClientLang() == 'en';

modalHeader(set::title($lang->kanban->create), set::titleClass('text-lg font-bold'));

formPanel
(
    on::change('[name=type]', 'changeKanbanType'),
    on::change('[name=space]', 'changeKanbanSpace'),
    on::change('[name=import]', 'toggleImportObjectBox'),
    on::click('#allUsers', 'loadAllUsers'),
    set::headingClass('headingActions'),
    set::labelWidth($isEn ? '9rem' : '6.5rem'),
    to::headingActions
    (
        btn
        (
            setClass('primary-pale'),
            set::icon('copy'),
            set::url('#copyKanbanModal'),
            setData(array('destroyOnHide' => true, 'toggle' => 'modal')),
            $lang->kanban->copy . $lang->kanban->common
        )
    ),
    formRow
    (
        formGroup
        (
            set::label($lang->kanbanspace->type),
            radioList
            (
                set::name('type'),
                set::items($typeList),
                set::inline(true),
                set::value($type)
            )
        )
    ),
    formRow
    (
        setID('WIPCountBox'),
        formGroup
        (
            set::label($lang->kanban->WIPCount),
            radioList
            (
                set::name('showWIP'),
                set::items($lang->kanban->showWIPList),
                set::inline(true),
                set::value(isset($copyKanban->showWIP) ? $copyKanban->showWIP : 1),
                on::change('toggleLimitWIPBox')
            )
        )
    ),
    formRow
    (
        setID('limitWIPCountBox'),
        formGroup
        (
            set::label($lang->kanban->limitWIPCount),
            radioList
            (
                set::name('limitWIP'),
                set::items($lang->kanban->limitWIPList),
                set::inline(true),
                set::value(isset($copyKanban->limitWIP) ? $copyKanban->limitWIP : 0)
            ),
            btn
            (
                set::icon('help'),
                toggle::tooltip(array('placement' => 'right', 'title' => $lang->kanban->limitWIPTip, 'type' => 'white', 'class-name' => 'text-gray border border-light')),
                set::square(true),
                setClass('ghost text-gray h-6 py-3.5 ml-0.5 tooltip-btn')
            )
        )
    ),
    formRow
    (
        setID('spaceBox'),
        formGroup
        (
            set::width('1/2'),
            set::label($lang->kanban->space),
            set::required(true),
            picker
            (
                set::name('space'),
                set::items($spacePairs),
                set::value(isset($copyKanban->space) ? $copyKanban->space : $spaceID)
            )
        )
    ),
    formRow
    (
        setID('nameBox'),
        formGroup
        (
            set::width('1/2'),
            set::label($lang->kanban->name),
            set::name('name'),
            set::value(isset($copyKanban->name) ? $copyKanban->name : '')
        )
    ),
    formRow
    (
        setID('ownerBox'),
        setClass($type == 'private' ? 'hidden' : ''),
        formGroup
        (
            set::width('1/2'),
            set::label($lang->kanban->owner),
            inputGroup
            (
                picker
                (
                    set::name('owner'),
                    set::items($ownerPairs),
                    set::value(isset($copyKanban->owner) ? $copyKanban->owner : '')
                ),
                span
                (
                    setClass('input-group-addon'),
                    a
                    (
                        setID('allUsers'),
                        set('href', 'javascript:;'),
                        $lang->kanban->allUsers
                    )
                )
            )
        )
    ),
    formRow
    (
        setID('teamBox'),
        setClass($type == 'private' ? 'hidden' : ''),
        formGroup
        (
            set::label($lang->kanban->team),
            picker
            (
                set::name('team'),
                set::items($users),
                set::multiple(true),
                set::value(isset($copyKanban->team) ? $copyKanban->team : $spaceTeam),
                set::menu(array('checkbox' => true)),
                set::toolbar(true)
            )
        )
    ),
    formRow
    (
        setID('fixedColBox'),
        formGroup
        (
            setClass('items-center'),
            set::label($lang->kanban->columnWidth),
            radioList
            (
                set::name('fluidBoard'),
                set::items(array('0' => $lang->kanbancolumn->fluidBoardList[0])),
                set::value(isset($copyKanban->fluidBoard) ? $copyKanban->fluidBoard : 0),
                on::change('handleKanbanWidthAttr')
            ),
            div
            (
                setClass('flex items-center ml-8 py-1'),
                set::style(array('padding-left' => '1px')),
                span($lang->kanban->colWidth),
                input(set::type('number'), set::min($config->colWidth), set::name('colWidth'), setClass('w-16 size-sm mx-1'), set::value(isset($copyKanban->colWidth) ? $copyKanban->colWidth : $config->colWidth)),
                span('px')
            ),
            div
            (
                setClass('fixedTip ml-4 text-primary'),
                $lang->kanbancolumn->fixedTip
            )
        )

    ),
    formRow
    (
        setID('autoColBox'),
        set::style(array('margin-top' => '0px')),
        formGroup
        (
            setClass('items-center'),
            set::label(''),
            radioList
            (
                set::name('fluidBoard'),
                set::items(array(1 => $lang->kanbancolumn->fluidBoardList[1])),
                set::value(isset($copyKanban->fluidBoard) ? $copyKanban->fluidBoard : 1),
                on::change('handleKanbanWidthAttr')
            ),
            div
            (
                setClass('flex items-center ml-5 py-1'),
                span($lang->kanban->colWidth),
                input(set::type('number'), set::min($config->minColWidth), set::name('minColWidth'), setClass('w-16 size-sm mx-1'), set::value(isset($copyKanban->minColWidth) ? $copyKanban->minColWidth : $config->minColWidth)),
                span('px'),
                span('~', setClass('mx-1')),
                input(set::type('number'), set::min($config->maxColWidth), set::name('maxColWidth'), setClass('w-16 size-sm mx-1'), set::value(isset($copyKanban->maxColWidth) ? $copyKanban->maxColWidth : $config->maxColWidth)),
                span('px')
            ),
            div
            (
                setClass('autoTip hidden ml-4 text-primary'),
                $lang->kanbancolumn->autoTip
            )
        )
    ),
    formRow
    (
        formGroup
        (
            set::label($lang->kanban->import),
            radioList
            (
                set::name('import'),
                set::items($lang->kanban->importList),
                set::inline(true),
                set::value($enableImport),
            )
        )
    ),
    formRow
    (
        set::style(array('margin-top' => '0px')),
        setID('objectBox'),
        formGroup
        (
            set::label(''),
            checkList
            (
                set::name('importObjectList[]'),
                set::items($lang->kanban->importObjectList),
                set::inline(true),
                set::value($importObjects)
            )
        )
    ),
    formRow
    (
        setID('archiveBox'),
        formGroup
        (
            set::label($lang->kanban->archive),
            radioList
            (
                set::name('archived'),
                set::items($lang->kanban->archiveList),
                set::inline(true),
                set::value(isset($copyKanban->archived) ? $copyKanban->archived : '1')
            )
        )
    ),
    formRow
    (
        setID('manageProgressBox'),
        formGroup
        (
            set::label($lang->kanban->manageProgress),
            radioList
            (
                set::name('performable'),
                set::items($lang->kanban->enableList),
                set::inline(true),
                set::value(isset($copyKanban->performable) ? $copyKanban->performable : '1')
            )
        )
    ),
    formRow
    (
        setID('alignmentBox'),
        formGroup
        (
            set::label($lang->kanban->alignment),
            radioList
            (
                set::name('alignment'),
                set::items($lang->kanban->alignmentList),
                set::inline(true),
                set::value(isset($copyKanban->alignment) ? $copyKanban->alignment : 'center')
            )
        )
    ),
    formRow
    (
        setID('backgroundPatternBox'),
        formGroup
        (
            set::label($lang->kanban->backgroundPattern),
            radioList
            (
                set::name('backgroundPattern'),
                set::items($lang->kanban->backgroundPatternList),
                set::inline(true),
                set::value(isset($copyKanban->backgroundPattern) ? $copyKanban->backgroundPattern : 0)
            )
        )
    ),
    formRow
    (
        setID('descBox'),
        formGroup
        (
            set::label($lang->kanban->desc),
            editor
            (
                set::name('desc'),
                html(isset($copyKanban->desc) ? $copyKanban->desc : '')
            )
        )
    ),
    formRow
    (
        setID('whitelistBox'),
        setClass($type != 'private' ? 'hidden' : ''),
        formGroup
        (
            set::label($lang->whitelist),
            whitelist(set::items($users), set::value(isset($copyKanban->whitelist) ? $copyKanban->whitelist : ''))
        ),
        input(setClass('hidden'), set::name('copyKanbanID'), set::value($copyKanbanID)),
        input(setClass('hidden'), set::name('copyRegion'), set::value($copyRegion))
    )
);

$kanbanList = array();
if($copyKanbanID != 0)
{
    $kanbanList[] = cell
    (
        set::width('1/3'),
        setClass('p-2'),
        div
        (
            setClass('copy-card p-2 border rounded-md text-danger'),
            icon('cancel', setClass('pr-2')),
            $lang->kanban->cancelCopy
        )
    );
}

if(!empty($kanbans))
{
    foreach ($kanbans as $id => $name)
    {
        $kanbanList[] = cell
            (
                set::width('1/3'),
                setClass('p-2'),
                div
                (
                    setData(array('on' => 'click', 'call' => 'clickCopyCard', 'params' => 'event', 'id' => $id)),
                    setClass('copy-card p-2 border rounded-md'),
                    icon('kanban', setClass('pr-2')),
                    $name
                )
            );
    }
}
else
{
    $kanbanList[] = div
        (
            setClass('inline-flex items-center w-full bg-gray-100 h-12 mt-2 mb-8'),
            icon('exclamation-sign icon-2x pl-2 text-warning'),
            span
            (
                setClass('font-bold ml-2'),
                $lang->kanban->copyNoKanban
            )
        );
}

modalTrigger
(
    modal
    (
        setID('copyKanbanModal'),
        to::header
        (
            span
            (
                setClass('copy-title'),
                $lang->kanban->copyTitle,
            ),
        ),
        div
        (
            setClass('flex items-center'),
            span
            (
                setClass('ml-2.5 mr-2'),
                $lang->kanban->copyContent,
            ),
            checkBox
            (
                set::text($lang->kanban->copyContentList['basicInfo']),
                set::inline(true),
                set::checked(true),
                set::disabled(true)
            ),
            checkBox
            (
                set::name('copyRegionInfo'),
                set::rootClass('ml-2'),
                set::text($lang->kanban->copyContentList['region']),
                set::inline(true)
            )
        ),
        div
        (
            setID('copyKanbans'),
            setClass('flex flex-wrap'),
            $kanbanList
        )
    )
);

render();
