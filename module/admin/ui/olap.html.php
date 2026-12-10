<?php
declare(strict_types=1);

namespace zin;

jsVar('olapStatusURL', inlink('ajaxOlapStatus'));
jsVar('olapSyncStatusURL', inlink('ajaxOlapSyncStatus'));
jsVar('olapTriggerDisableURL', inlink('ajaxOlapTriggerDisable'));
jsVar('olapRebuildURL', inlink('ajaxOlapRebuild'));
jsVar('olapTriggerRetryURL', inlink('ajaxOlapTriggerRetry'));
jsVar('olapSelectTable', $lang->admin->olap->selectTable);
jsVar('olapSelectEnableTable', $lang->admin->olap->selectEnableTable);
jsVar('olapSelectDisableTable', $lang->admin->olap->selectDisableTable);
jsVar('olapRebuilding', $lang->admin->olap->rebuilding);
jsVar('olapRebuildRequestFailed', $lang->admin->olap->rebuildRequestFailed);
jsVar('olapRebuildStarted', $lang->admin->olap->rebuildStarted);
jsVar('olapSyncStatusSaving', $lang->admin->olap->syncStatusSaving);
jsVar('olapSyncStatusSaveFailed', $lang->admin->olap->syncStatusSaveFailed);
jsVar('olapSyncActionTimeout', $lang->admin->olap->syncActionTimeout);
jsVar('olapSyncStatusSaved', $lang->admin->olap->syncStatusSaved);
jsVar('olapStatusRefreshFailed', $lang->admin->olap->statusRefreshFailed);
jsVar('olapRunStatusList', $lang->admin->olap->runStatusList);
jsVar('olapTriggerTypeList', $lang->admin->olap->triggerTypeList);
jsVar('olapTableSyncStateList', $lang->admin->olap->tableSyncStateList);
jsVar('olapRunNoError', $lang->admin->olap->noError);
jsVar('olapNoRun', $lang->admin->olap->noRun);
jsVar('olapBuiltinTable', $lang->admin->olap->builtinTable);
jsVar('olapWorkflowTable', $lang->admin->olap->workflowTable);
jsVar('olapTriggerStateList', $lang->admin->olap->triggerStateList);
jsVar('olapSyncEnabled', $lang->admin->olap->syncEnabled);
jsVar('olapSyncDisabled', $lang->admin->olap->syncDisabled);
jsVar('olapSyncStatusLabel', $lang->admin->olap->syncStatus);
jsVar('olapTriggerStateLabel', $lang->admin->olap->triggerState);
jsVar('olapStatusLabel', $lang->admin->olap->status);

h::js(<<<'JS'
window.updateOlapHealth = function(summary)
{
    if(!summary) return;
    var issues = summary.issues || [];
    var $issues = $('#olapHealthIssueList').empty();
    $('#olapHealthIssues').toggleClass('hidden', issues.length === 0);
    $.each(issues, function(index, issue)
    {
        $issues.append($('<div>').text((issue.severity === 'error' ? '[Error] ' : '[Warning] ') + (issue.message || issue.code || '')));
    });
};
JS);

h::css(<<<'CSS'
.olap-sql-coverage {display: flex; align-items: center; flex-wrap: wrap; gap: 4px 20px; min-height: 32px; color: var(--color-gray-500, #697586); font-size: 13px; line-height: 20px;}
.olap-sql-coverage-item {display: inline-flex; align-items: baseline; gap: 4px; white-space: nowrap;}
.olap-sql-coverage-value {font-weight: 600; color: var(--color-gray-900, #1f2937); font-variant-numeric: tabular-nums; line-height: 20px;}
.olap-health-issues {max-width: var(--zt-panel-form-max-width, 1000px); margin: 0 auto 1rem; padding: 8px 12px; color: var(--color-danger-700, #b42318); font-size: 13px; line-height: 20px; border: 1px solid var(--color-danger-200, #fecdca); border-radius: 8px; background: #fff7f7;}
#olapSyncStatusModal .modal-dialog {width: min(80rem, calc(100vw - 2rem)); height: min(46rem, calc(100vh - 4rem)); max-height: calc(100vh - 4rem);}
#olapSyncStatusModal .modal-content {height: 100%; overflow: hidden;}
#olapSyncStatusModal .modal-content,
#olapSyncStatusModal .modal-body {background: #fff;}
.olap-sync-status-modal-body {display: flex; flex: 1 1 auto; flex-direction: column; min-height: 0; overflow: hidden;}
.olap-sync-status-modal-body > .alert {flex: none;}
.olap-sync-status-table-wrap {flex: 1 1 auto; min-height: 0; overflow: auto;}
.olap-sync-status-table-wrap thead th {position: sticky; top: -1px; z-index: 2; background: var(--table-head-bg); box-shadow: 0 -1px 0 var(--table-head-bg);}
.olap-sync-status-table {min-width: 68rem;}
.olap-sync-status-col-check {width: 2.5rem;}
.olap-sync-status-col-table {width: 11rem;}
.olap-sync-status-col-state {width: 6.5rem;}
.olap-sync-status-col-rows,
.olap-sync-status-col-size {width: 5.5rem;}
.olap-sync-status-col-success {width: 9rem;}
.olap-sync-status-col-error {width: 28rem;}
.olap-sync-status-error {overflow-wrap: anywhere; word-break: break-word;}
.olap-sync-error-text {display: -webkit-box; overflow: hidden; overflow-wrap: anywhere; word-break: break-word; -webkit-box-orient: vertical; -webkit-line-clamp: 2;}
.olap-sync-error-guidance {overflow-wrap: anywhere; word-break: break-word;}
.olap-sync-status-error pre {max-height: 8rem; overflow: auto; white-space: pre-wrap; overflow-wrap: anywhere;}
.olap-run-modal .modal-content {overflow: hidden; border-radius: 14px;}
.olap-run-modal .modal-header {padding-bottom: 8px;}
.olap-run-modal .modal-content {height: 100%;}
.olap-run-modal .modal-body {display: flex; flex: 1 1 auto; flex-direction: column; min-height: 0; padding: 0; overflow: hidden; background: var(--color-gray-50, #f8fafc);}
.olap-run-shell {display: flex; flex: 1 1 auto; flex-direction: column; min-height: 0; padding: 8px 16px 16px;}
.olap-run-id {display: flex; align-items: baseline; gap: 6px; margin-bottom: 8px; color: var(--color-gray-500, #697586); font-size: 12px;}
.olap-run-id-value {color: var(--color-gray-700, #4b5563); font-family: ui-monospace, SFMono-Regular, Menlo, monospace; overflow-wrap: anywhere;}
.olap-run-summary {display: flex; align-items: center; flex-wrap: wrap; gap: 8px 20px; min-width: 0; min-height: 40px; padding: 10px 12px; overflow: visible; white-space: nowrap; border: 1px solid var(--color-gray-200, #e2e6ee); border-radius: 8px; background: #fff;}
.olap-run-summary > .label {flex: none;}
.olap-run-summary-item {display: inline-flex; align-items: baseline; gap: 4px; flex: none; color: var(--color-gray-500, #697586); font-size: 13px; line-height: 20px;}
.olap-run-summary-item + .olap-run-summary-item {padding-left: 12px; border-left: 1px solid var(--color-gray-200, #e2e6ee);}
.olap-run-summary-value {font-weight: 600; color: var(--color-gray-900, #1f2937);}
.olap-run-error {margin-top: 8px;}
.olap-run-section {display: flex; flex: 1 1 auto; flex-direction: column; min-height: 0; margin-top: 12px;}
.olap-run-section-title {margin: 0 0 6px; font-size: 14px; font-weight: 700;}
.olap-run-table-wrap {flex: 1 1 auto; min-height: 0; overflow: auto;}
.olap-run-table-wrap thead th {position: sticky; top: -1px; z-index: 2; background: var(--table-head-bg); box-shadow: 0 -1px 0 var(--table-head-bg);}
.olap-run-table-wrap tr.is-failed {background: #fff7f7;}
#olapLastRunModal .modal-dialog {width: min(75rem, calc(100vw - 2rem)); height: calc(100vh - 4rem); max-height: calc(100vh - 4rem);}
@media (max-width: 50rem) {#olapSyncStatusModal .modal-dialog {width: calc(100vw - 1rem); height: calc(100vh - 1rem); max-height: calc(100vh - 1rem);}}
@media (max-width: 50rem) {#olapLastRunModal .modal-dialog {width: calc(100vw - 1rem); height: calc(100vh - 1rem); max-height: calc(100vh - 1rem);}}
CSS);

$engine = $settings->engine ?? 'business';
jsVar('olapPersistedEngine', $engine);

$isDuckDB       = $engine === 'duckdb';
$hiddenBusiness = $isDuckDB ? ' hidden' : '';
$hiddenDuckDB   = $isDuckDB ? '' : ' hidden';
$duckdbStatus   = $duckdbReady ? $lang->admin->olap->ready : $lang->admin->olap->notReady;
$duckdbClass    = $duckdbReady ? 'success-pale' : 'warning-pale';
$businessName   = "{$lang->admin->olap->businessDatabase} ({$database})";
$queueStatus    = is_array($binary['queue'] ?? null) ? $binary['queue'] : array();
$runtimeMessage = $lastError ?: (empty($binary['running']) ? $lang->admin->olap->notRunning : (!empty($queueStatus['enabled']) && empty($queueStatus['healthy']) ? $lang->admin->olap->queueNotRunning : ''));
$hasOlapRun     = !empty($latestRun);
$runStatus      = (string)($latestRun->status ?? '');
$runStatusText  = $hasOlapRun ? zget($lang->admin->olap->runStatusList, $runStatus, $runStatus) : $lang->admin->olap->noRun;
$runStatusClass = zget(array('queued' => 'warning-pale', 'running' => 'primary-pale', 'success' => 'success-pale', 'failed' => 'danger-pale'), $runStatus, 'gray-pale');
$runItems       = array();
if($latestRun && !empty($latestRun->items))
{
    $decodedItems = json_decode((string)$latestRun->items, true);
    if(is_array($decodedItems)) $runItems = $decodedItems;
}
$runStartedAt = $latestRun ? (string)($latestRun->startedDate ?? ($latestRun->createdDate ?? '')) : '';
$runFinishedAt = $latestRun ? (string)($latestRun->finishedDate ?? '') : '';
$runDurationSeconds = 0;
if($runStartedAt !== '')
{
    $durationStart = strtotime($runStartedAt);
    $durationEnd   = $runFinishedAt !== '' ? strtotime($runFinishedAt) : time();
    if($durationStart !== false && $durationEnd !== false) $runDurationSeconds = max(0, $durationEnd - $durationStart);
}
$runDurationText = $runStartedAt === '' ? '-' : sprintf('%02d:%02d:%02d', intdiv($runDurationSeconds, 3600), intdiv($runDurationSeconds % 3600, 60), $runDurationSeconds % 60);
$runTriggerType  = $latestRun ? (string)($latestRun->triggerType ?? '') : '';
$triggerTypeText = zget($lang->admin->olap->triggerTypeList, $runTriggerType, $runTriggerType);
$runID           = $latestRun ? (string)($latestRun->runID ?? '') : '';
$runErrorMessage = $latestRun ? trim((string)($latestRun->errorMessage ?? '')) : '';
$runProgressText = $latestRun ? (int)($latestRun->completedTables ?? 0) . '/' . (int)($latestRun->totalTables ?? 0) : '-';
$runFailedTables = $latestRun ? (int)($latestRun->failedTables ?? 0) : 0;
$healthIssues = (array)($olapSummary['issues'] ?? array());

$runRows = array();
foreach($runItems as $item)
{
    $itemStatus     = (string)($item['status'] ?? 'queued');
    $itemSource     = (string)($item['sourceType'] ?? 'builtin');
    $itemError      = trim((string)($item['errorMessage'] ?? ''));
    $itemStatusText = zget($lang->admin->olap->runStatusList, $itemStatus, $itemStatus);
    if($itemError === '') $itemError = (string)($item['errorCode'] ?? '');
    $runRows[] = h::tr
    (
        setClass($itemStatus === 'failed' ? 'is-failed' : ''),
        h::td(strong((string)($item['table'] ?? ''))),
        h::td($itemSource === 'workflow' ? $lang->admin->olap->workflowTable : $lang->admin->olap->builtinTable),
        h::td(label(setClass('label ' . zget(array('queued' => 'warning-pale', 'running' => 'primary-pale', 'success' => 'success-pale', 'failed' => 'danger-pale'), $itemStatus, 'gray-pale') . ' rounded-full'), $itemStatusText)),
        h::td
        (
            setClass(($itemError === '' ? 'text-muted' : 'text-danger') . ' text-ellipsis'),
            set::title($itemError === '' ? '-' : $itemError),
            $itemError === '' ? '-' : $itemError
        )
    );
}

if($runtimeMessage)
{
    div
    (
        setClass('alert warning-pale mb-4'),
        icon('exclamation-sign text-warning mr-2'),
        $runtimeMessage,
        a
        (
            setClass('text-primary ml-3'),
            set::href(inlink('olap')),
            $lang->admin->olap->recheck
        )
    );
}

div
(
    setID('olapHealthIssues'),
    setClass('olap-health-issues' . (empty($healthIssues) ? ' hidden' : '')),
    h::div(setClass('font-bold mb-1'), $lang->admin->olap->healthIssues),
    h::div
    (
        setID('olapHealthIssueList'),
        ...array_map(
            static fn(array $issue): object => h::div(
                (($issue['severity'] ?? '') === 'error' ? '[Error] ' : '[Warning] ') . (string)($issue['message'] ?? $issue['code'] ?? '')
            ),
            $healthIssues
        ),
    )
);

$formatRowCount = static function(int $rows): string
{
    if($rows >= 1000000000) return round($rows / 1000000000, 1) . 'B';
    if($rows >= 1000000) return round($rows / 1000000, 1) . 'M';
    if($rows >= 1000) return round($rows / 1000, 1) . 'K';
    return (string)$rows;
};
$formatBytes = static function(int $bytes): string
{
    if($bytes >= 1073741824) return round($bytes / 1073741824, 1) . ' GB';
    if($bytes >= 1048576) return round($bytes / 1048576, 1) . ' MB';
    if($bytes >= 1024) return round($bytes / 1024, 1) . ' KB';
    return $bytes . ' B';
};
$resolveSyncState = static function(array $item): string
{
    $enabledPolicy = (string)($item['enabledPolicy'] ?? 'disabled');
    $triggerState  = (string)($item['triggerState'] ?? 'absent');
    $tableStatus   = (string)($item['status'] ?? 'idle');
    $enabled       = in_array($enabledPolicy, array('core', 'on_demand'), true);

    if($triggerState === 'error' || $tableStatus === 'failed') return 'failed';
    if($triggerState === 'removing') return 'disabling';
    if(!$enabled) return $enabledPolicy === 'forbidden' ? 'forbidden' : 'notEnabled';
    if($triggerState === 'requested' || in_array($tableStatus, array('queued', 'running'), true)) return 'syncing';
    if($triggerState === 'installed' && in_array($tableStatus, array('ready', 'success'), true)) return 'synced';
    return 'pending';
};
$syncStateClasses = array(
    'notEnabled' => 'gray-pale',
    'forbidden'  => 'gray-pale',
    'failed'     => 'danger-pale',
    'syncing'    => 'primary-pale',
    'pending'    => 'warning-pale',
    'synced'     => 'success-pale',
    'disabling'  => 'warning-pale',
);

$syncRows = array();
foreach($candidateTables as $table => $item)
{
    $tableName       = (string)($item['name'] ?? $table);
    $tableStatus     = (string)($item['status'] ?? 'idle');
    $tableStatusText = zget($lang->admin->olap->runStatusList, $tableStatus, $tableStatus);
    $guidance        = $item['permissionGuidance'] ?? array();
    $lastError       = trim((string)($item['lastError'] ?? ''));
    if($lastError === '')
    {
        $errorContent = '-';
    }
    elseif(!empty($guidance['summary']))
    {
        $errorContent = div
        (
            div(setClass('olap-sync-error-text text-danger'), set::title($lastError), $lastError),
            div(setClass('olap-sync-error-guidance mt-1'), (string)$guidance['summary']),
            !empty($guidance['sql']) ? h::pre(setClass('olap-sync-error-guidance mt-1 text-xs'), h::code(implode("\n", (array)$guidance['sql']))) : null,
            btn(setClass('secondary size-sm mt-1'), set('data-table', $tableName), on::click('retryOlapTrigger($(this).data("table"))'), $lang->admin->olap->retry)
        );
    }
    elseif(($item['triggerState'] ?? 'absent') === 'error')
    {
        $errorContent = div
        (
            div(setClass('olap-sync-error-text text-danger'), set::title($lastError), $lastError),
            btn(setClass('secondary size-sm mt-1'), set('data-table', $tableName), on::click('retryOlapTrigger($(this).data("table"))'), $lang->admin->olap->retry)
        );
    }
    else
    {
        $errorContent = div(setClass('olap-sync-error-text'), set::title($lastError), $lastError);
    }
    $statistics = $item['statistics'] ?? array();
    $rowsText   = isset($statistics['rows']) ? $formatRowCount((int)$statistics['rows']) : '-';
    $sizeText   = isset($statistics['bytes']) ? $formatBytes((int)$statistics['bytes']) : '-';
    $enabledPolicy  = (string)($item['enabledPolicy'] ?? 'disabled');
    $triggerState   = (string)($item['triggerState'] ?? 'absent');
    $syncEnabled    = in_array($enabledPolicy, array('core', 'on_demand'), true);
    $workflowTag    = ($item['sourceType'] ?? 'builtin') === 'workflow' ? label(setClass('label gray-pale rounded-full ml-2'), $lang->admin->olap->workflowTag) : null;
    $syncState      = $resolveSyncState($item);
    $syncStateText  = zget($lang->admin->olap->tableSyncStateList, $syncState, $syncState);
    $syncStateClass = zget($syncStateClasses, $syncState, 'gray-pale');
    $syncStateTip   = implode(' | ', array(
        $lang->admin->olap->syncStatus . ': ' . ($syncEnabled ? $lang->admin->olap->syncEnabled : $lang->admin->olap->syncDisabled),
        $lang->admin->olap->triggerState . ': ' . zget($lang->admin->olap->triggerStateList, $triggerState, $triggerState),
        $lang->admin->olap->status . ': ' . $tableStatusText,
    ));
    $syncRows[] = h::tr
    (
        setData('table', $tableName),
        h::td(checkbox(set::name('syncTables[]'), set::value($tableName))),
        h::td($tableName, $workflowTag),
        h::td(
            set::title($syncStateTip),
            label(setData('field', 'tableSyncState'), setClass("label {$syncStateClass} rounded-full"), $syncStateText)
        ),
        h::td($rowsText),
        h::td($sizeText),
        h::td(setData('field', 'lastSuccess'), (string)($item['lastSuccess'] ?? '')),
        h::td(setClass('olap-sync-status-error'), $errorContent)
    );
}

formPanel
(
    set::url(inlink('olap')),
    set::actions(array(
        array(
            'btnType' => 'button',
            'class'   => 'secondary olap-sync-status-action' . ($isDuckDB ? '' : ' hidden'),
            'onclick' => 'openOlapSyncStatusModal()',
            'text'    => $lang->admin->olap->syncSettings,
        ),
        'submit',
    )),
    on::change('input[name=engine]', 'toggleOlapEngine'),
    formGroup
    (
        set::label($lang->admin->olap->chooseEngine),
        set::required(),
        radioList
        (
            setClass('w-1/3'),
            set::name('engine'),
            set::items(array('business' => $businessName, 'duckdb' => $lang->admin->olap->duckdb)),
            set::value($engine),
            set::inline(true)
        ),
        span
        (
            setClass('olap-engine-business ml-4 mt-1.5' . $hiddenBusiness),
            icon('info text-warning mr-2'),
            $lang->admin->olap->businessDesc
        ),
        span
        (
            setClass('olap-engine-duckdb ml-4 mt-1.5' . $hiddenDuckDB),
            icon('info text-warning mr-2'),
            !$duckdbReady ? $lang->admin->olap->duckdbStrictTip : $lang->admin->olap->duckdbDesc
        )
    ),
    formGroup
    (
        setClass('olap-duckdb-setting' . $hiddenDuckDB),
        set::label($lang->admin->olap->port),
        set::required(),
        input
        (
            setClass('w-1/3'),
            set::type('number'),
            set::min(1),
            set::max(65535),
            set::name('port'),
            set::value($settings->port),
            set::autocomplete('off')
        ),
        span
        (
            setClass('ml-4 mt-1.5'),
            icon('info text-warning mr-2'),
            $lang->admin->olap->portDesc
        )
    ),
    formGroup
    (
        setClass('olap-duckdb-setting' . $hiddenDuckDB),
        set::label($lang->admin->olap->dataRoot),
        set::required(),
        input
        (
            setClass('w-1/3'),
            set::name('dataRoot'),
            set::value($settings->dataRoot),
            set::autocomplete('off')
        ),
        span
        (
            setClass('ml-4 mt-1.5'),
            icon('info text-warning mr-2'),
            $lang->admin->olap->dataRootTip
        )
    ),
    formGroup
    (
        setClass('olap-duckdb-setting' . $hiddenDuckDB),
        set::label($lang->admin->olap->syncInterval),
        set::required(),
        picker
        (
            setStyle(array('width' => '200px')),
            set::name('syncInterval'),
            set::items($lang->admin->olap->syncIntervalList),
            set::value((int)($settings->syncInterval ?? 15))
        )
    ),
    formGroup
    (
        setClass('olap-duckdb-setting' . $hiddenDuckDB),
        set::label($lang->admin->olap->duckdbSqlCoverage),
        div
        (
            setClass('olap-sql-coverage'),
            span
            (
                setClass('olap-sql-coverage-item'),
                span($lang->admin->olap->chartCoverage),
                strong(setID('olapChartCoverageValue'), setClass('olap-sql-coverage-value'), $duckdbCoverage['chart']['ready'] . '/' . $duckdbCoverage['chart']['total'])
            ),
            span
            (
                setClass('olap-sql-coverage-item'),
                span($lang->admin->olap->pivotCoverage),
                strong(setID('olapPivotCoverageValue'), setClass('olap-sql-coverage-value'), $duckdbCoverage['pivot']['ready'] . '/' . $duckdbCoverage['pivot']['total'])
            ),
            span
            (
                setClass('olap-sql-coverage-item'),
                span($lang->admin->olap->dataviewCoverage),
                strong(setID('olapDataviewCoverageValue'), setClass('olap-sql-coverage-value'), $duckdbCoverage['dataview']['ready'] . '/' . $duckdbCoverage['dataview']['total'])
            )
        )
    ),
    formGroup
    (
        setID('olapRunSummary'),
        setClass($isDuckDB ? '' : 'hidden'),
        set::label($lang->admin->olap->latestRun),
        div
        (
            setClass('form-group-wrapper flex items-center h-8 leading-8'),
            label(setID('olapRunStatusLabel'), setClass("label {$runStatusClass} rounded-full"), $runStatusText),
            a
            (
                setClass('ml-4 text-primary cursor-pointer'),
                on::click('openOlapRunModal()'),
                $lang->admin->olap->viewRunResult
            )
        )
    )
);

modal
(
    setID('olapSyncStatusModal'),
    set::title($lang->admin->olap->syncSettings),
    set::size('lg'),
    set::bodyClass('olap-sync-status-modal-body'),
    div
    (
        setClass('alert info-pale mb-3'),
        $lang->admin->olap->syncStatusOperationTip
    ),
    div
    (
        setID('olapSyncStatusMessage'),
        setClass('alert info-pale mb-3'),
        setStyle(array('display' => 'none'))
    ),
    div
    (
        setClass('olap-sync-status-table-wrap'),
        h::table
        (
            setClass('table w-full table-hover table-fixed olap-sync-status-table'),
            h::thead
            (
                h::tr
                (
                    h::th(setClass('olap-sync-status-col-check'), checkbox(setID('olapSelectAllSyncTables'), $lang->selectAll)),
                    h::th(setClass('olap-sync-status-col-table'), $lang->admin->olap->table),
                    h::th(setClass('olap-sync-status-col-state'), $lang->admin->olap->syncStatus),
                    h::th(setClass('olap-sync-status-col-rows'), $lang->admin->olap->estimatedRows),
                    h::th(setClass('olap-sync-status-col-size'), $lang->admin->olap->tableSize),
                    h::th(setClass('olap-sync-status-col-success'), $lang->admin->olap->lastSuccess),
                    h::th(setClass('olap-sync-status-col-error'), $lang->admin->olap->lastError)
                )
            ),
            h::tbody($syncRows)
        )
    ),
    to::footer
    (
        btn(set::type('button'), setID('olapRebuildSelected'), setClass('secondary'), on::click('rebuildOlapSelectedTables()'), $lang->admin->olap->rebuildData),
        btn(set::type('button'), setID('olapSyncStatusSubmit'), setClass('primary'), on::click('enableOlapSyncTriggers()'), $lang->admin->olap->enableSyncTrigger),
        btn(set::type('button'), setID('olapDisableSyncTriggers'), setClass('bg-white'), on::click('disableOlapSyncTriggers()'), $lang->admin->olap->disableSyncTrigger)
    )
);

modal
(
    setID('olapLastRunModal'),
    setClass('olap-run-modal'),
    set::title($lang->admin->olap->runResult),
    set::size('lg'),
    set::bodyClass('olap-run-modal-body'),
    div
    (
        setClass('olap-run-shell'),
        div
        (
            setClass('olap-run-id'),
            span($lang->admin->olap->runID . '：'),
            span(setID('olapRunModalID'), setClass('olap-run-id-value'), $runID === '' ? '-' : $runID)
        ),
        div
        (
            setClass('olap-run-summary'),
            label(setID('olapRunModalStatus'), setClass("label {$runStatusClass} rounded-full"), $runStatusText),
            span
            (
                setClass('olap-run-summary-item'),
                span($lang->admin->olap->executionTime),
                strong(setID('olapRunExecutionTime'), setClass('olap-run-summary-value'), $runStartedAt ?: '-')
            ),
            span
            (
                setClass('olap-run-summary-item'),
                span($lang->admin->olap->duration),
                strong(setID('olapRunDuration'), setClass('olap-run-summary-value'), $runDurationText)
            ),
            span
            (
                setClass('olap-run-summary-item'),
                span($lang->admin->olap->progress),
                strong(setID('olapRunProgress'), setClass('olap-run-summary-value'), $runProgressText)
            ),
            span
            (
                setClass('olap-run-summary-item'),
                span($lang->admin->olap->failedTables),
                strong(setID('olapRunFailedTables'), setClass('olap-run-summary-value text-danger'), $runFailedTables)
            ),
            span
            (
                setClass('olap-run-summary-item'),
                span($lang->admin->olap->triggerType),
                strong(setID('olapRunTriggerType'), setClass('olap-run-summary-value'), $triggerTypeText ?: '-')
            )
        ),
        div
        (
            setID('olapRunErrorBox'),
            setClass('olap-run-error alert danger-pale'),
            $runErrorMessage === '' ? setStyle(array('display' => 'none')) : null,
            icon('exclamation-sign', setClass('mr-2')),
            span(setID('olapRunError'), $runErrorMessage === '' ? $lang->admin->olap->noError : $runErrorMessage)
        ),
        div
        (
            setID('olapRunEmpty'),
            setClass('olap-run-empty text-gray'),
            empty($runRows) ? setStyle(array('display' => '')) : setStyle(array('display' => 'none')),
            $lang->admin->olap->noRun
        ),
        div
        (
            setID('olapRunTableSection'),
            setClass('olap-run-section'),
            empty($runRows) ? setStyle(array('display' => 'none')) : null,
            h4(setClass('olap-run-section-title'), $lang->admin->olap->tableResults),
            div
            (
                setClass('olap-run-table-wrap'),
                h::table
                (
                    setClass('table table-fixed condensed bordered mb-0'),
                    h::thead
                    (
                        h::tr
                        (
                            h::th(setClass('c-object'), $lang->admin->olap->table),
                            h::th(setClass('c-type'), $lang->admin->olap->sourceType),
                            h::th(setClass('c-status'), $lang->admin->olap->status),
                            h::th(setClass('w-2/5'), $lang->admin->olap->lastError)
                        )
                    ),
                    h::tbody(setID('olapRunTableBody'), $runRows)
                )
            )
        )
    )
);

render();
