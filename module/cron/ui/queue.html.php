<?php
declare(strict_types=1);
/**
 * The durable queue history view of cron.
 *
 * @copyright 2009-2026 ZenTao Software (Qingdao) Co., Ltd.
 * @license ZPL or AGPL
 * @package cron
 */
namespace zin;

$title = $lang->cron->runHistory;
if($cron) $title .= ' - ' . $cron->remark;

foreach($tasks as $task)
{
    if(empty($task->error)) $task->error = '';
    if($task->finishedDate === '') $task->finishedDate = null;
}

detailHeader
(
    set::backUrl(inlink('index')),
    to::title
    (
        entityLabel
        (
            set::level(1),
            set::text($title)
        )
    )
);

panel
(
    set::bodyClass('p-0'),
    dtable
    (
        set::bordered(true),
        set::cols($config->cron->queueFields),
        set::data(array_values($tasks)),
        set::emptyTip($lang->cron->noQueueRuns),
        set::footPager(usePager())
    )
);

render();
