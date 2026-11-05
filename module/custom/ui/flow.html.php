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
