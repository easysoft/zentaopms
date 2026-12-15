<?php
declare(strict_types=1);
/**
 * The setting view file of kanban module of ZenTaoPMS.
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Yuting Wang <wangyuting@easycorp.ltd>
 * @package     kanban
 * @link        https://www.zentao.net
 */
namespace zin;

modalHeader();
formPanel
(
    set::labelWidth('100px'),
    formRow
    (
        set::id('WIPCountBox'),
        formGroup
        (
            set::label($lang->kanban->WIPCount),
            radioList
            (
                set::name('showWIP'),
                set::items($lang->kanban->showWIPList),
                set::inline(true),
                set::value($kanban->showWIP),
                on::change('toggleLimitWIPBox')
            )
        )
    ),
    formRow
    (
        setID('limitWIPCountBox'),
        !$kanban->showWIP ? set::className('hidden') : null,
        formGroup
        (
            set::label($lang->kanban->limitWIPCount),
            radioList
            (
                set::name('limitWIP'),
                set::items($lang->kanban->limitWIPList),
                set::inline(true),
                set::value($kanban->limitWIP)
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
        formGroup
        (
            set::label($lang->kanban->columnWidth),
            div
            (
                setClass('w-full'),
                div
                (
                    setClass('flex'),
                    radioList
                    (
                        set::name('fluidBoard'),
                        set::items(array('0' => $lang->kanbancolumn->fluidBoardList[0])),
                        set::value($kanban->fluidBoard),
                        on::change('handleKanbanWidthAttr')
                    ),
                    div
                    (
                        set::className('flex items-center ml-8 py-1'),
                        set::style(array('padding-left' => '1px')),
                        span($lang->kanban->colWidth),
                        input(set::type('number'), set::min($config->colWidth), set::name('colWidth'), set::className('w-16 size-sm mx-1'), set::value($kanban->colWidth ? $kanban->colWidth : $config->colWidth)),
                        span('px')
                    )
                ),
                div
                (
                    setClass('flex'),
                    radioList
                    (
                        set::name('fluidBoard'),
                        set::items(array(1 => $lang->kanbancolumn->fluidBoardList[1])),
                        set::value($kanban->fluidBoard),
                        on::change('handleKanbanWidthAttr')
                    ),
                    div
                    (
                        set::className('flex items-center ml-5 py-1'),
                        span($lang->kanban->colWidth),
                        input(set::type('number'), set::min($config->minColWidth), set::name('minColWidth'), set::className('w-16 size-sm mx-1'), set::value($kanban->minColWidth ? $kanban->minColWidth : $config->minColWidth)),
                        span('px'),
                        span('~', set::className('mx-1')),
                        input(set::type('number'), set::min($config->maxColWidth), set::name('maxColWidth'), set::className('w-16 size-sm mx-1'), set::value($kanban->maxColWidth ? $kanban->maxColWidth : $config->maxColWidth)),
                        span('px')
                    )
                )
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
                on::change('toggleImportObjectBox')
            )
        )
    ),
    formRow
    (
        set::style(array('margin-top' => '0px', 'display' => $enableImport == 'off' ? 'none' : 'block')),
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
        formGroup
        (
            set::label($lang->kanban->archive),
            radioList
            (
                set::name('archived'),
                set::items($lang->kanban->archiveList),
                set::inline(true),
                set::value($kanban->archived)
            )
        )
    ),
    formRow
    (
        formGroup
        (
            set::label($lang->kanban->manageProgress),
            radioList
            (
                set::name('performable'),
                set::items($lang->kanban->enableList),
                set::inline(true),
                set::value($kanban->performable)
            )
        )
    ),
    formRow
    (
        formGroup
        (
            set::label($lang->kanban->alignment),
            radioList
            (
                set::name('alignment'),
                set::items($lang->kanban->alignmentList),
                set::inline(true),
                set::value($kanban->alignment)
            )
        )
    ),
    formRow
    (
        formGroup
        (
            set::label($lang->kanban->backgroundPattern),
            radioList
            (
                set::name('backgroundPattern'),
                set::items($lang->kanban->backgroundPatternList),
                set::inline(true),
                set::value($kanban->backgroundPattern)
            )
        )
    )
);

render();
