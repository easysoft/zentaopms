<?php
declare(strict_types=1);
/**
 * The fixFirst view file of execution module of ZenTaoPMS.
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Shujie Tian<tianshujie@easycorp.ltd>
 * @package     execution
 * @link        https://www.zentao.net
 */
namespace zin;

$isDay         = helper::isEffortDay();
$estimateHours = !empty($firstBurn->estimate) ? $firstBurn->estimate : (!empty($firstBurn->left) ? $firstBurn->left : 0);
$placeholder   = $isDay ? $lang->execution->placeholder->totalLeftDays : $lang->execution->placeholder->totalLeft;

to::header(
    span
    (
        set::className('text-md font-bold'),
        $isDay ? $lang->execution->fixFirstDays : $lang->execution->fixFirst
    ),
    span
    (
        setClass('flex gap-x-2 mr-3'),
        $lang->execution->totalEstimate,
        span
        (
            setClass('label secondary-pale rounded-full'),
            helper::formatEffort((float)$execution->totalEstimate)
        )
    )
);
formPanel
(
    set::submitBtnText($lang->save),
    set::formClass('border-0'),
    formGroup
    (
        set::label($execution->begin),
        set::placeholder($placeholder),
        inputGroup
        (
            effortInput
            (
                set::name('estimate'),
                set::value((float)$estimateHours),
                set::placeholder($placeholder)
            ),
            checkbox
            (
                set::name('withLeft'),
                set::value(1),
                set::checked(true),
                set::text($isDay ? $lang->execution->fixFirstWithLeftDays : $lang->execution->fixFirstWithLeft),
                set::rootClass('ml-4 w-1/3 items-center')
            )
        )
    )
);
