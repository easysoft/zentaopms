<?php
declare(strict_types=1);
/**
 * The flow view file of custom module of ZenTaoPMS.
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Shujie Tian<tianshujie@easycorp.ltd>
 * @package     custom
 * @link        https://www.zentao.net
 */
namespace zin;

/*
  TODO【功能配置-流程设置-去掉单位变量】bug#76925
  现状：页面把 hourPoint、换算文案和每日工时传给前端，供规模单位换算弹窗使用。
  设计（伪代码）：
    // 删除 unit、hourCommonList、hourPointList、defaultWorkhours、lastScaleFactor、convertRelationTitle、convertRelationTips、notempty、isNumber
  备注：
    - 这些 jsVar 改由 storyunit 页面输出。
*/
jsVar('unit', $hourPoint);
jsVar('hourCommonList', $hourCommonList);
jsVar('hourPointList', $lang->custom->conceptOptions->hourPoint);
jsVar('defaultWorkhours', $defaultWorkhours);
jsVar('lastScaleFactor', $scaleFactor);
jsVar('convertRelationTitle', $lang->custom->convertRelationTitle);
jsVar('convertRelationTips', $lang->custom->convertRelationTips);
jsVar('notempty', sprintf($this->lang->error->notempty, $this->lang->custom->convertFactor));
jsVar('isNumber', sprintf($this->lang->error->float, $this->lang->custom->convertFactor));

formPanel
(
    setID('flowForm'),
    set::actions(array('submit')),
    set::actionsClass('w-1/3'),
    span
    (
        setClass('text-md font-bold'),
        $lang->custom->flow
    ),
    formGroup
    (
        set::label('1.'),
        setClass('items-center'),
        span($lang->custom->conceptQuestions['overview'])
    ),
    formGroup
    (
        set::label(''),
        radioList
        (
            set::name('sprintConcept'),
            set::items($lang->custom->sprintConceptList),
            set::value(zget($this->config->custom, 'sprintConcept', '0')),
            set::inline(true)
        )
    ),
    /*
      TODO【功能配置-流程设置-移走规模单位】bug#76925
      现状：第 2 题「规模估算单位」单选和 scaleFactor 隐藏域在流程设置页，和项目流程概念绑在同一次保存。
      设计（伪代码）：
        // 删除 label 为 2. 的 formGroup、name=hourPoint 的 radioList、formHidden('scaleFactor')
        // 第 1 题 sprintConcept 保持不动
      备注：
        - 单选和隐藏域搬到 storyunit.html.php，name 仍用 hourPoint / scaleFactor。
    */
    formGroup
    (
        set::label('2.'),
        setClass('items-center'),
        span($lang->custom->conceptQuestions['storypoint'])
    ),
    formGroup
    (
        set::label(''),
        radioList
        (
            on::change('changeHourPoint'),
            set::name('hourPoint'),
            set::items($lang->custom->conceptOptions->hourPoint),
            set::value($hourPoint),
            set::inline(true)
        )
    ),
    formHidden('scaleFactor', '')
);

/*
  TODO【功能配置-流程设置-移走换算弹窗】bug#76925
  现状：换算系数弹窗 convertRelations 挂在流程设置页，确认只回填系数。
  设计（伪代码）：
    // 删除整个 modal#convertRelations
  备注：
    - 弹窗搬到需求单位页，确认按钮改为提交 storyUnitForm。
*/
modal
(
    set::id('convertRelations'),
    set::title($lang->custom->convertRelationTitle),
    set::size('sm'),
    set::closeBtn(false),
    form
    (
        set::actions(false),
        formGroup
        (
            set::label($lang->custom->oneUnit),
            set::width('full'),
            inputControl
            (
                set::prefix('='),
                set::prefixWidth('25'),
                input
                (
                    set::name('convertFactor'),
                    set::required(true),
                    set::value('')
                ),
                to::suffix('')
            )
        ),
        formGroup
        (
            set::label(''),
            h::div(setID('tips'), setClass('alert secondary-pale'), $lang->custom->convertRelationTips)
        )
    ),
    to::footer
    (
        setClass('justify-center form-actions'),
        btn
        (
            $lang->confirm,
            setClass('primary wide'),
            on::click()->call('setScaleFactor')
        ),
        btn
        (
            $lang->cancel,
            on::click()->call('cancelConvert')
        )
    )
);

/* ====== Render page ====== */
render();
