<?php
declare(strict_types=1);
/**
 * The batchrecordworkhour view file of task module of ZenTaoPMS.
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Sun Guangming<sunguangming@easycorp.ltd>
 * @package     task
 * @link        https://www.zentao.net
 */
namespace zin;

jsVar('confirmRecord', $lang->task->confirmRecord);

modalHeader
(
    set::title($lang->task->batchRecordWorkhour),
    set::titleClass('text-lg font-bold'),
    $filtered ? to::suffix
    (
        span
        (
            setClass('ml-2 text-gray-500'),
            $lang->task->batchRecordWorkhourTip,
        )
    ) : null
);

formBatchPanel
(
    set::mode('edit'),
    set::data(array_values($tasks)),
    set::ajax(array('beforeSubmit' => jsRaw('confirmBatchRecord'))),
    /* Field of id. */
    formBatchItem
    (
        set::name('id'),
        set::label($lang->idAB),
        set::control('hidden'),
        set::hidden(true)
    ),
    /* Field of id index. */
    formBatchItem
    (
        set::name('id'),
        set::label($lang->idAB),
        set::control('index'),
        set::width('64px')
    ),
    formBatchItem
    (
        set::name('name'),
        set::label($lang->task->name),
        set::control('static'),
        set::width('auto')
    ),
    formBatchItem
    (
        set::required(true),
        set::name('date'),
        set::label($lang->task->date),
        set::width('200px'),
        set::control(array('control' => 'date', 'id' => '$GID')),
        set::value(helper::today()),
        set::ditto(true)
    ),
    formBatchItem
    (
        set::name('work'),
        set::label($lang->task->work),
        set::control('textarea'),
        set::width('240px'),
        set::required($config->edition != 'open')
    ),
    formBatchItem
    (
        set::name('consumed'),
        set::label($lang->task->consumedAB),
        set::width('120px'),
        set::control('effortInput'),
        set::required(true)
    ),
    formBatchItem
    (
        set::name('left'),
        set::label($lang->task->leftAB),
        set::width('120px'),
        set::control('effortInput')
    )
);