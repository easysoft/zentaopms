<?php
declare(strict_types=1);

namespace zin;

jsVar('olapStatusURL', inlink('ajaxOlapStatus'));
jsVar('olapRebuildURL', inlink('ajaxOlapRebuild'));
jsVar('olapSelectTable', $lang->admin->olap->selectTable);
jsVar('olapRebuilding', $lang->admin->olap->rebuilding);
jsVar('olapRebuildRequestFailed', $lang->admin->olap->rebuildRequestFailed);
jsVar('olapRebuildCompleted', $lang->admin->olap->rebuildCompleted);
jsVar('olapRunStatusList', $lang->admin->olap->runStatusList);
jsVar('olapTriggerTypeList', $lang->admin->olap->triggerTypeList);
jsVar('olapRunNoError', $lang->admin->olap->noError);
jsVar('olapNoRun', $lang->admin->olap->noRun);
jsVar('olapBuiltinTable', $lang->admin->olap->builtinTable);
jsVar('olapWorkflowTable', $lang->admin->olap->workflowTable);

h::css(<<<'CSS'
.olap-sql-coverage {display: flex; align-items: center; flex-wrap: wrap; gap: 4px 20px; min-height: 32px; color: var(--color-gray-500, #697586); font-size: 13px; line-height: 20px;}
.olap-sql-coverage-item {display: inline-flex; align-items: baseline; gap: 4px; white-space: nowrap;}
.olap-sql-coverage-value {font-weight: 600; color: var(--color-gray-900, #1f2937); font-variant-numeric: tabular-nums; line-height: 20px;}
.olap-rebuild-modal-body {overflow: hidden;}
.olap-rebuild-table-wrap {max-height: calc(100vh - 14rem); overflow: auto;}
.olap-rebuild-table-wrap thead th {position: sticky; top: -1px; z-index: 2; background: var(--table-head-bg); box-shadow: 0 -1px 0 var(--table-head-bg);}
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
@media (max-width: 50rem) {#olapLastRunModal .modal-dialog {width: calc(100vw - 1rem); height: calc(100vh - 1rem); max-height: calc(100vh - 1rem);}}
CSS);

$engine         = $settings->engine ?? 'business';
$isDuckDB       = $engine === 'duckdb';
$hiddenBusiness = $isDuckDB ? ' hidden' : '';
$hiddenDuckDB   = $isDuckDB ? '' : ' hidden';
$duckdbStatus   = $duckdbReady ? $lang->admin->olap->ready : $lang->admin->olap->notReady;
$duckdbClass    = $duckdbReady ? 'success-pale' : 'warning-pale';
$businessName   = "{$lang->admin->olap->businessDatabase} ({$database})";
$runtimeMessage = $lastError ?: (empty($binary['running']) ? $lang->admin->olap->notRunning : '');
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
$runProcessedRows = $latestRun ? (int)($latestRun->processedRows ?? 0) : 0;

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
        h::td((string)($item['mode'] ?? '')),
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

$rebuildRows = array();
foreach($tables as $table)
{
    $tableStatus     = (string)$table['status'];
    $tableStatusText = zget($lang->admin->olap->runStatusList, $tableStatus, $tableStatus);
    $rebuildRows[] = h::tr
    (
        h::td(checkbox(set::name('rebuildTables[]'), set::value($table['name']))),
        h::td($table['name']),
        h::td($table['sourceType'] === 'workflow' ? $lang->admin->olap->workflowTable : $lang->admin->olap->builtinTable),
        h::td($table['mode']),
        h::td($tableStatusText),
        h::td($table['lastSuccess']),
        h::td($table['lastError'])
    );
}

formPanel
(
    set::url(inlink('olap')),
    set::actions(array(
        array(
            'btnType' => 'button',
            'class'   => 'secondary olap-rebuild-action' . ($isDuckDB ? '' : ' hidden'),
            'onclick' => 'openOlapRebuildModal()',
            'text'    => $lang->admin->olap->rebuildData,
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
            set::autocomplete('off'),
            set::hint($lang->admin->olap->dataRootTip)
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
    div
    (
        setID('olapRunSummary'),
        setClass('form-group no-label' . ($isDuckDB ? '' : ' hidden')),
        div
        (
            setClass('flex items-center'),
            span(setClass('text-gray mr-2'), $lang->admin->olap->latestRun),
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
    setID('olapRebuildModal'),
    set::title($lang->admin->olap->rebuildTitle),
    set::size('lg'),
    set::bodyClass('olap-rebuild-modal-body'),
    div
    (
        setID('olapRebuildStatus'),
        setClass('alert info-pale mb-3'),
        setStyle(array('display' => 'none'))
    ),
    div
    (
        setClass('olap-rebuild-table-wrap'),
        h::table
        (
            setClass('table w-full table-hover'),
            h::thead
            (
                h::tr
                (
                    h::th(checkbox(setID('olapSelectAllTables'), $lang->selectAll)),
                    h::th($lang->admin->olap->table),
                    h::th($lang->admin->olap->sourceType),
                    h::th($lang->admin->olap->mode),
                    h::th($lang->admin->olap->status),
                    h::th($lang->admin->olap->lastSuccess),
                    h::th($lang->admin->olap->lastError)
                )
            ),
            h::tbody($rebuildRows)
        )
    ),
    to::footer
    (
        btn(set('data-dismiss', 'modal'), $lang->cancel),
        btn(setID('olapRebuildSubmit'), setClass('primary'), on::click('rebuildOlapTables()'), $lang->admin->olap->rebuild)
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
                span($lang->admin->olap->processedRows),
                strong(setID('olapRunRows'), setClass('olap-run-summary-value'), $runProcessedRows)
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
                            h::th(setClass('c-type'), $lang->admin->olap->mode),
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
