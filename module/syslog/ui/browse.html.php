<?php
declare(strict_types=1);
namespace zin;

$dedupe = $dedupeSupported && !empty($filters['dedupe']);
if(!$dedupe) unset($this->config->syslog->dtable->fieldList['count']);
if(empty($canSort))
{
    foreach($this->config->syslog->dtable->fieldList as &$field) unset($field['sortType']);
    unset($field);
}

jsVar('logTopic', $topic);
jsVar('logBrowseType', $type);
jsVar('logQueryID', $queryID);
jsVar('logDedupe', $dedupe ? 1 : 0);

$cappedNotice = '';
if(!empty($capped))
{
    $cappedLimit = (int)($cappedInfo['limit'] ?? 0);
    $cappedTotal = (int)($cappedInfo['total'] ?? 0);
    $cappedNotice = ($cappedLimit > 0 && $cappedTotal > $cappedLimit)
        ? sprintf($lang->syslog->truncatedNotice, number_format($cappedTotal), number_format($cappedLimit), number_format($cappedLimit))
        : sprintf($lang->syslog->truncatedNoticePartial, number_format($cappedLimit));
}
jsVar('logCappedNotice', $cappedNotice);

$dedupeValue = $dedupe ? 1 : '';
$fromParam   = str_replace('-', '', $fromDate);
$toParam     = str_replace('-', '', $toDate);
$queryMenuLink = createLink('syslog', 'browse', array(
    'type'     => 'bysearch',
    'queryID'  => '{queryID}',
    'topic'    => $topic,
    'fromDate' => $fromParam,
    'toDate'   => $toParam,
    'dedupe'   => $dedupeValue,
    'orderBy'  => $orderBy,
));

featureBar
(
    set::current($topic),
    set::linkParams("type=all&queryID=&topic={key}&fromDate={$fromParam}&toDate={$toParam}&dedupe="),
    set::queryMenuLinkCallback(array(fn($key) => str_replace('{queryID}', (string)$key, $queryMenuLink))),
    li
    (
        setClass('ml-4 flex items-center gap-1'),
        datePicker
        (
            setClass('w-28'),
            set::name('fromDate'),
            set::value($fromDate),
            set::minDate($minDate),
            set::maxDate($maxDate),
            on::change('changeLogDate')
        ),
        span(setClass('text-muted'), '~'),
        datePicker
        (
            setClass('w-28'),
            set::name('toDate'),
            set::value($toDate),
            set::minDate($minDate),
            set::maxDate($maxDate),
            on::change('changeLogDate')
        )
    ),
    li(setClass('ml-4'), searchToggle(set::module('syslog'), set::open($type === 'bysearch')))
);

$showDedupe = $dedupeSupported;
toolbar
(
    $showDedupe ? checkbox
    (
        set::name('dedupe'),
        set::value(1),
        set::text($lang->syslog->dedupe),
        set::title($lang->syslog->dedupeHint ?? ''),
        set::checked((bool)$dedupe),
        set::rootClass('mr-4'),
        on::change('changeLogDedupe')
    ) : null,
    common::hasPriv('syslog', 'setting') ? btn
    (
        setClass('primary'),
        set::icon('cog'),
        set::url(helper::createLink('syslog', 'setting')),
        set('data-toggle', 'modal'),
        set('data-size', 'sm'),
        $lang->syslog->setting
    ) : null,
    btn
    (
        set::icon('refresh'),
        set::url(helper::createLink('syslog', 'browse', $queryVars + array('orderBy' => $orderBy))),
        $lang->syslog->refresh
    )
);

$sortParams = $queryVars + array(
    'orderBy'    => '{name}_{sortType}',
    'recTotal'   => $pager->recTotal,
    'recPerPage' => $pager->recPerPage,
    'pageID'     => $pager->pageID,
);
$tableData = initTableData($logList, $this->config->syslog->dtable->fieldList, $this->syslog);
dtable
(
    set::id('table-log-browse'),
    set::cols($this->config->syslog->dtable->fieldList),
    set::data($tableData),
    set::orderBy($orderBy),
    set::sortLink(createLink('syslog', 'browse', $sortParams)),
    set::onRenderCell(jsRaw('window.renderLogCell')),
    set::emptyTip($lang->syslog->empty),
    set::footPager(usePager())
);

render();
