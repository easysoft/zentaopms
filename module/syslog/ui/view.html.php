<?php
declare(strict_types=1);
namespace zin;

if(isInModal()) set::size('lg');

$moduleMethod = trim(($log->module ?? '') . (($log->method ?? '') !== '' ? '/' . $log->method : ''));
$fileLine     = ($log->file ?? '') . (($log->line ?? '') !== '' ? ':' . $log->line : '');
$items = array(
    array($lang->syslog->topic, $log->topicName ?? $log->topic ?? ''),
    array($lang->syslog->nodeID, $log->nodeID ?? ''),
    array($lang->syslog->requestID, $log->requestID ?? ''),
    array($lang->syslog->account, $log->account ?? ''),
    array($lang->syslog->moduleMethod, $moduleMethod),
    array($lang->syslog->url, $log->uri ?? ''),
    array($lang->syslog->file, $fileLine),
);
if(isset($log->count))
{
    $items[] = array($lang->syslog->count, (string)$log->count);
    $items[] = array($lang->syslog->firstTime, $log->firstTimeLabel ?? $log->firstTime ?? '');
    $items[] = array($lang->syslog->lastTime, $log->lastTimeLabel ?? $log->lastTime ?? '');
}

$fieldRows = array();
foreach($items as $item)
{
    $fieldRows[] = div
    (
        setClass('flex gap-2'),
        div(setClass('w-28 flex-none text-muted'), $item[0]),
        div(setClass('flex-auto font-mono break-all'), $item[1])
    );
}

modalHeader(set::title($lang->syslog->view));
div
(
    setClass('px-4 pt-3 pb-5'),
    div
    (
        setClass('flex items-center gap-3 pb-3 border-b'),
        span(setClass('label ' . ($log->levelType ?? 'primary') . '-pale rounded-full size-sm'), $log->levelName ?? $log->level),
        span(setClass('font-bold'), $moduleMethod),
        span(setClass('text-muted text-sm flex-auto text-right'), $log->timeLabel ?? $log->time ?? '')
    ),
    div
    (
        setClass('space-y-2 pt-3'),
        $fieldRows,
        div
        (
            setClass('flex gap-2'),
            div(setClass('w-28 flex-none text-muted'), $lang->syslog->message),
            div(setClass('flex-auto break-all whitespace-pre-wrap'), $log->message ?? '')
        ),
        div
        (
            setClass('flex gap-2'),
            div(setClass('w-28 flex-none text-muted'), $lang->syslog->trace),
            div
            (
                setClass('flex-auto'),
                div
                (
                    setClass('font-mono text-sm whitespace-pre overflow-auto rounded border bg-gray-50 p-3'),
                    setStyle(array('max-height' => '60vh')),
                    $log->trace ?? ''
                )
            )
        )
    )
);

render();
