<?php
declare(strict_types=1);
/**
 * The editspace view file of kanban module of ZenTaoPMS.
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Yuting Wang <wangyuting@easycorp.ltd>
 * @package     kanban
 * @link        https://www.zentao.net
 */
namespace zin;
modalHeader(set::title($lang->kanban->editSpace), set::entityText($space->name), set::entityID($space->id));

formPanel
(
    setStyle(array('--form-horz-label-width' => common::checkNotCN() ? '150px' : '100px')),
    on::change('[name="type"]', 'changeSpaceType'),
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
                set::value($defaultType)
            )
        )
    ),
    formRow
    (
        formGroup
        (
            set::label($lang->kanbanspace->name),
            set::name('name'),
            set::value($space->name)
        )
    ),
    formRow
    (
        set::className('ownerBox ' . ($space->type == 'private' ? 'hidden' : '')),
        formGroup
        (
            set::label($lang->kanbanspace->owner),
            set::required(true),
            picker
            (
                set::name('owner'),
                set::items($users),
                set::value($space->owner)
            )
        )
    ),
    formRow
    (
        set::className('teamBox ' . ($space->type == 'private' ? 'hidden' : '')),
        formGroup
        (
            set::label($lang->kanbanspace->team),
            picker
            (
                set::name('team'),
                set::multiple(true),
                set::items($users),
                set::value($team)
            )
        )
    ),
    formRow
    (
        formGroup
        (
            set::label($lang->kanbanspace->desc),
            editor(set::name('desc'), html($space->desc))
        )
    ),
    formRow
    (
        set::className('whitelistBox ' . ($space->type != 'private' ? 'hidden' : '')),
        formGroup
        (
            set::label($lang->whitelist),
            whitelist(set::items($users), set::value($space->whitelist))
        )
    ),
    formRow
    (
        formGroup
        (
            set::label($lang->kanbanspace->showClosed),
            radioList
            (
                set::name('showClosed'),
                set::items($lang->kanbanspace->showClosedList),
                set::inline(true),
                set::value((int)$space->showClosed)
            ),
            btn
            (
                set::icon('help'),
                toggle::tooltip(array('placement' => 'right', 'title' => $lang->kanbanspace->showClosedTip, 'type' => 'white', 'class-name' => 'text-gray border border-light')),
                set::square(true),
                setClass('ghost h-6 mt-1 ml-0.5 tooltip-btn')
            )
        )
    )
);

render();
