<?php
declare(strict_types=1);
/**
 * The editlanecolor view file of kanban module of ZenTaoPMS.
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Yuting Wang <wangyuting@easycorp.ltd>
 * @package     kanban
 * @link        https://www.zentao.net
 */
namespace zin;
modalHeader(set::title($lang->kanban->editLaneColor), set::entityText($lane->name), set::entityID($lane->id));
setClass("size-sm");
formPanel
(
    set::labelWidth('108px'),
    formRow
    (
        formGroup
        (
            set::label($lang->kanbanlane->presetColor),
            checkColorGroup
            (
                setID('lanePresetColor'),
                set::name('presetColor'),
                set::items(array_flip(array_map('strtolower', $config->kanban->laneColorList))),
                set::value(strtolower($lane->color))
            )
        )
    ),
    formRow
    (
        formGroup
        (
            set::label($lang->kanbanlane->customColor),
            div
            (
                setID('laneCustomColorPicker'),
                setClass('form-group-wrapper'),
                zui::colorInput
                (
                    set::name('color'),
                    set::defaultValue($lane->color),
                    set::hint($lang->kanbanlane->customColor),
                    set::onChange(jsRaw('window.clearLanePresetColor'))
                )
            )
        )
    ),
    on::change('[name=presetColor]')->call('syncLanePresetColor')
);

render();
