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
    /*
      TODO【任务-批量记工时-日期列】
      现状：批量记录工时展示静态“所属模块”列，未提供日期输入，日期由模型统一覆盖为当天。
      设计（伪代码）：
        删除 moduleName 列，并在任务名称后新增 date 列；
        control = array('control' => 'date', 'id' => '$GID')；
        value = helper::today(); required = true; ditto = true；
      备注：
        - “同上”复用 formBatchPanel 自带的 ditto 同步机制。
        - 日期字段需同步加入 batchRecordWorkhour 表单配置，否则提交值会被过滤。
    */
    formBatchItem
    (
        set::name('moduleName'),
        set::label($lang->task->module),
        set::control('static'),
        set::width('260px')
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