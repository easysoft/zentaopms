<?php
declare(strict_types=1);
/**
 * The createlane view file of kanban module of ZenTaoPMS.
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Yuting Wang <wangyuting@easycorp.ltd>
 * @package     kanban
 * @link        https://www.zentao.net
 */
namespace zin;
modalHeader(set::title($lang->kanban->createLane), set::titleClass('text-lg font-bold'));

$mode = empty($lanes) ? 'independent' : 'sameAsOther';

jsVar('regionID', $regionID);

$laneTypeValue = 'story';
if($config->vision == 'lite')
{
    unset($lang->kanban->laneTypeList['story']);
    unset($lang->kanban->laneTypeList['bug']);
    $laneTypeValue = 'task';
}

formPanel
(
    on::change('[name=mode]', 'changeMode'),
    set::labelWidth('150px'),
    formRow
    (
        formGroup
        (
            set::label($lang->kanbanlane->name),
            set::name('name')
        )
    ),
    formRow
    (
        formGroup
        (
            set::label($lang->kanbanlane->WIPType),
            radioList
            (
                set::name('laneType'),
                set::items($lang->kanban->laneTypeList),
                set::inline(true),
                set::value($laneTypeValue),
                on::change('changeLaneType')
            )
        )
    ),
    formRow
    (
        formGroup
        (
            set::label($lang->kanbanlane->column),
            radioList
            (
                set::name('mode'),
                set::items($lang->kanbanlane->modeList),
                set::inline(true),
                set::value($mode)
            )
        )
    ),
    formRow
    (
        setID('otherLaneBox'),
        setClass(empty($lanes) ? 'hidden' : ''),
        formGroup
        (
            set::required(true),
            set::label($lang->kanbanlane->otherlane),
            picker
            (
                set::name('otherLane'),
                set::items($lanes),
                set::required(true)
            )
        )
    ),
    /*
     * TODO【执行看板创建泳道颜色控件改用 checkColorGroup】
     * 改动：将泳道颜色表单项的 colorPicker 替换为 checkColorGroup，items 由 $config->kanban->laneColorList 改为 array_flip($config->kanban->laneColorList)。
     * 逻辑：checkColorGroup 以数组键作为单选值与色块背景色、值作为文本，翻转后提交值即十六进制色值，与 form->createLane['color'] 及 createLane 保存逻辑一致，控件表现与独立看板 createlane.html.php 一致。
     * 影响：仅执行看板创建泳道弹窗（kanban-createLane-*-execution）；提交字段 color 不变，后端无需改动；module/execution/css/kanban.ui.css 需补充 #laneBackgroundColor 的选中图标与未选中外环样式，并清理 colorPicker 专用样式。
     */
    formRow
    (
        setID('laneBackgroundColor'),
        formGroup
        (
            set::label($lang->kanbanlane->color),
            colorPicker
            (
                set::name('color'),
                set::items($config->kanban->laneColorList),
                set::value('#e2e3e5')
            )
        )
    )
);

render();
