window.olapStatusRequest   = null;
window.olapStatusRequestID = 0;
window.olapRunItemsSignature = null;
window.olapHealthRequestAt = 0;
window.olapStatusFailureShown = false;

window.retryOlapTrigger = function(table)
{
    $.ajax(
    {
        url: olapTriggerRetryURL,
        type: 'POST',
        data: {table: table},
        dataType: 'json',
        success: function(response)
        {
            if(response.result === 'success') return loadCurrentPage();
            zui.Messager.danger(response.message || '');
        },
        error: function(xhr)
        {
            var message = xhr && xhr.responseJSON && xhr.responseJSON.message;
            zui.Messager.danger(message || olapSyncStatusSaveFailed);
        }
    });
};

window.showOlapStatusFailure = function(message)
{
    if(olapStatusFailureShown) return;
    olapStatusFailureShown = true;
    zui.Messager.show({type: 'warning', content: message || olapStatusRefreshFailed, time: 5000});
};

window.olapRunStatusClass = function(status)
{
    if(status === 'success') return 'success-pale';
    if(status === 'failed') return 'danger-pale';
    if(status === 'running') return 'primary-pale';
    if(status === 'queued') return 'warning-pale';
    return 'gray-pale';
};

window.olapParseRunItems = function(items)
{
    if(Array.isArray(items)) return items;
    if(typeof items !== 'string' || items === '') return [];
    try
    {
        var decoded = JSON.parse(items);
        return Array.isArray(decoded) ? decoded : [];
    }
    catch(error)
    {
        return [];
    }
};

window.olapFormatRunDuration = function(startedDate, finishedDate)
{
    if(!startedDate) return '-';
    var start = Date.parse(String(startedDate).replace(' ', 'T'));
    var end   = finishedDate ? Date.parse(String(finishedDate).replace(' ', 'T')) : Date.now();
    if(isNaN(start) || isNaN(end)) return '-';

    var seconds = Math.max(0, Math.floor((end - start) / 1000));
    var pad = function(value)
    {
        return value < 10 ? '0' + value : String(value);
    };
    return pad(Math.floor(seconds / 3600)) + ':' + pad(Math.floor(seconds % 3600 / 60)) + ':' + pad(seconds % 60);
};

window.renderOlapRunItems = function(items)
{
    items = items || [];
    var $section = $('#olapRunTableSection');
    var $empty   = $('#olapRunEmpty');
    $section.toggle(items.length > 0);
    $empty.toggle(items.length === 0);
    if(!items.length)
    {
        $('#olapRunTableBody').empty();
        window.olapRunItemsSignature = null;
        return;
    }

    var signature = JSON.stringify(items);
    if(signature === olapRunItemsSignature) return;
    window.olapRunItemsSignature = signature;

    var wrap = $('#olapRunTableSection .olap-run-table-wrap').get(0);
    var scrollTop = wrap ? wrap.scrollTop : 0;
    var $tbody = $('#olapRunTableBody').empty();
    $.each(items, function(index, item)
    {
        item = item || {};
        var status = String(item.status || 'queued');
        var sourceType = String(item.sourceType || 'builtin');
        var errorMessage = String(item.errorMessage || item.errorCode || '').trim();
        if(!errorMessage) errorMessage = '-';

        var $row = $('<tr>').toggleClass('is-failed', status === 'failed');
        $row.append($('<td>').append($('<strong>').text(String(item.table || ''))));
        $row.append($('<td>').text(sourceType === 'workflow' ? olapWorkflowTable : olapBuiltinTable));
        var $label = $('<span>')
            .addClass('label ' + olapRunStatusClass(status) + ' rounded-full')
            .text(olapRunStatusList[status] || status);
        $row.append($('<td>').append($label));
        $row.append
        (
            $('<td>')
                .addClass(errorMessage === '-' ? 'text-muted' : 'text-danger')
                .addClass('text-ellipsis')
                .attr('title', errorMessage)
                .text(errorMessage)
        );
        $tbody.append($row);
    });
    if(wrap) wrap.scrollTop = scrollTop;
};

window.updateOlapRun = function(run)
{
    run = run || {};
    var hasRun = !!(run.runID || run.id);
    var status = String(run.status || '');
    var statusText = hasRun ? (olapRunStatusList[status] || status) : olapNoRun;
    var statusClass = olapRunStatusClass(status);
    var errorMessage = String(run.errorMessage || '');
    var items = olapParseRunItems(run.items);
    var startedDate = run.startedDate || run.createdDate || '';
    var finishedDate = run.finishedDate || '';

    $('#olapRunStatusLabel, #olapRunModalStatus').removeClass('success-pale danger-pale primary-pale warning-pale gray-pale').addClass(statusClass).text(statusText);
    $('#olapRunModalID').text(run.runID || '-');
    $('#olapRunExecutionTime').text(startedDate || '-');
    $('#olapRunDuration').text(olapFormatRunDuration(startedDate, finishedDate));
    $('#olapRunTriggerType').text(hasRun ? (olapTriggerTypeList[run.triggerType] || run.triggerType || '-') : '-');
    $('#olapRunProgress').text(hasRun ? Number(run.completedTables || 0) + '/' + Number(run.totalTables || 0) : '-');
    $('#olapRunFailedTables').text(hasRun ? Number(run.failedTables || 0) : 0);
    $('#olapRunError').text(errorMessage || olapRunNoError);
    $('#olapRunErrorBox').toggle(errorMessage !== '');
    renderOlapRunItems(items);
};

window.refreshOlapStatus = function()
{
    if(!$('#olapRunSummary').length) return;
    if(olapStatusRequest) return;

    var requestID = ++olapStatusRequestID;
    var refreshHealth = Date.now() - olapHealthRequestAt >= 30000;
    if(refreshHealth) olapHealthRequestAt = Date.now();
    var statusURL = olapStatusURL + (olapStatusURL.indexOf('?') >= 0 ? '&' : '?') + 'health=' + (refreshHealth ? '1' : '0') + '&_=' + Date.now();
    olapStatusRequest = $.ajax(
    {
        url: statusURL,
        dataType: 'json',
        timeout: 15000
    }).done(function(response)
    {
        if(requestID !== olapStatusRequestID) return;
        if(!response || response.result !== 'success')
        {
            showOlapStatusFailure(response && response.message);
            return;
        }
        olapStatusFailureShown = false;
        var coverage = response.coverage || {};
        var coverageText = function(item)
        {
            item = item || {};
            return Number(item.ready || 0) + '/' + Number(item.total || 0);
        };

        updateOlapRun(response.run);
        updateOlapSyncRows(response.tables);
        if(response.summary) updateOlapHealth(response.summary);
        $('#olapChartCoverageValue').text(coverageText(coverage.chart));
        $('#olapPivotCoverageValue').text(coverageText(coverage.pivot));
        $('#olapDataviewCoverageValue').text(coverageText(coverage.dataview));
    }).fail(function(xhr)
    {
        if(requestID !== olapStatusRequestID) return;
        var message = xhr && xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : '';
        showOlapStatusFailure(message);
    }).always(function()
    {
        if(requestID === olapStatusRequestID) olapStatusRequest = null;
    });
};

window.olapTableSyncStateClasses =
{
    notEnabled: 'gray-pale',
    forbidden: 'gray-pale',
    failed: 'danger-pale',
    syncing: 'primary-pale',
    pending: 'warning-pale',
    synced: 'success-pale',
    disabling: 'warning-pale'
};

window.olapResolveTableSyncState = function(data)
{
    data = data || {};
    var enabledPolicy = String(data.enabledPolicy || 'disabled');
    var triggerState  = String(data.triggerState || 'absent');
    var tableStatus   = String(data.status || 'idle');
    var enabled       = enabledPolicy === 'core' || enabledPolicy === 'on_demand';
    var state         = 'pending';

    if(triggerState === 'error' || tableStatus === 'failed') state = 'failed';
    else if(triggerState === 'removing') state = 'disabling';
    else if(!enabled) state = enabledPolicy === 'forbidden' ? 'forbidden' : 'notEnabled';
    else if(triggerState === 'requested' || tableStatus === 'queued' || tableStatus === 'running') state = 'syncing';
    else if(triggerState === 'installed' && (tableStatus === 'ready' || tableStatus === 'success')) state = 'synced';

    return {
        state: state,
        label: olapTableSyncStateList[state] || state,
        className: olapTableSyncStateClasses[state] || 'gray-pale'
    };
};

window.updateOlapSyncRows = function(tables)
{
    if(!tables) return;

    $('#olapSyncStatusModal tbody tr[data-table]').each(function()
    {
        var $row = $(this);
        var data = tables[$row.data('table')];
        if(!data) return;

        var active = data.enabledPolicy === 'core' || data.enabledPolicy === 'on_demand';
        var syncState = olapResolveTableSyncState(data);
        var $syncState = $row.find('[data-field="tableSyncState"]');
        $syncState.removeClass('gray-pale danger-pale primary-pale warning-pale success-pale').addClass(syncState.className).text(syncState.label);
        $syncState.closest('td').attr('title', [
            olapSyncStatusLabel + ': ' + (active ? olapSyncEnabled : olapSyncDisabled),
            olapTriggerStateLabel + ': ' + (olapTriggerStateList[data.triggerState] || data.triggerState || ''),
            olapStatusLabel + ': ' + (olapRunStatusList[data.status] || data.status || '')
        ].join(' | '));
        $row.find('[data-field="lastSuccess"]').text(data.lastSuccessAt || '');
    });
};

window.olapSyncStatusPending = false;

window.olapSyncStatusCheckboxes = function()
{
    return $('#olapSyncStatusModal input[name="syncTables[]"]');
};

window.setOlapSyncStatusPending = function(pending, message)
{
    window.olapSyncStatusPending = pending;
    $('#olapSyncStatusSubmit').prop('disabled', pending).toggleClass('loading', pending);
    $('#olapDisableSyncTriggers').prop('disabled', pending).toggleClass('loading', pending);
    $('#olapRebuildSelected').prop('disabled', pending).toggleClass('loading', pending);
    $('#olapSyncStatusMessage').toggle(pending);
    if(pending) $('#olapSyncStatusMessage').text(message || olapSyncStatusSaving);
};

window.syncOlapSelectAllState = function()
{
    var $checkboxes = olapSyncStatusCheckboxes();
    var total = $checkboxes.length;
    var checked = $checkboxes.filter(':checked').length;
    $('#olapSelectAllSyncTables').prop('checked', total > 0 && checked === total).prop('indeterminate', checked > 0 && checked < total);
};

window.openOlapSyncStatusModal = function()
{
    olapSyncStatusCheckboxes().prop('checked', false);
    $('#olapSelectAllSyncTables').prop('checked', false).prop('indeterminate', false);
    setOlapSyncStatusPending(false);
    syncOlapSelectAllState();
    zui.Modal.open({id: 'olapSyncStatusModal'});
    refreshOlapStatus();
};

window.olapSelectedSyncTables = function()
{
    return olapSyncStatusCheckboxes().filter(':checked').map(function(){return $(this).val();}).get();
};

window.parseOlapSyncResponse = function(response)
{
    if(typeof response !== 'string') return response;
    try
    {
        return JSON.parse(response);
    }
    catch(error)
    {
        return null;
    }
};

window.submitOlapSyncAction = function(options)
{
    if(olapSyncStatusPending) return;

    var tables = olapSelectedSyncTables();
    if(!tables.length)
    {
        zui.Messager.show(options.emptyMessage || olapSelectTable);
        return;
    }

    setOlapSyncStatusPending(true, options.loading);
    $.ajax(
    {
        url: options.url,
        type: 'POST',
        dataType: 'json',
        timeout: 60000,
        data: options.data(tables)
    }).done(function(response)
    {
        response = parseOlapSyncResponse(response);
        if(!response || response.result !== 'success')
        {
            var type = response && response.type === 'warning' ? 'warning' : 'danger';
            zui.Messager.show({type: type, content: response && response.message || options.error, time: 3000});
            return;
        }
        zui.Modal.hide('#olapSyncStatusModal');
        zui.Messager.show(response.message || options.success);
        loadCurrentPage();
    }).fail(function(xhr, textStatus)
    {
        if(textStatus === 'timeout' || xhr.status === 408 || xhr.status === 504)
        {
            zui.Messager.show({type: 'warning', content: olapSyncActionTimeout, time: 8000});
            setTimeout(refreshOlapStatus, 2000);
            return;
        }
        var message = options.error;
        var response = parseOlapSyncResponse(xhr.responseJSON || xhr.responseText);
        if(response && response.message) message = response.message;
        zui.Messager.show({type: 'danger', content: message, time: 3000});
    }).always(function()
    {
        setOlapSyncStatusPending(false);
    });
};

window.rebuildOlapSelectedTables = function()
{
    submitOlapSyncAction(
    {
        url: olapRebuildURL,
        loading: olapRebuilding,
        error: olapRebuildRequestFailed,
        success: olapRebuildStarted,
        data: function(tables){return {tables: JSON.stringify(tables)};}
    });
};

window.enableOlapSyncTriggers = function()
{
    submitOlapSyncAction(
    {
        url: olapSyncStatusURL,
        emptyMessage: olapSelectEnableTable,
        loading: olapSyncStatusSaving,
        error: olapSyncStatusSaveFailed,
        success: olapSyncStatusSaved,
        data: function(tables){return {enabledTables: JSON.stringify(tables)};}
    });
};

window.disableOlapSyncTriggers = function()
{
    submitOlapSyncAction(
    {
        url: olapTriggerDisableURL,
        emptyMessage: olapSelectDisableTable,
        loading: olapSyncStatusSaving,
        error: olapSyncStatusSaveFailed,
        success: olapSyncStatusSaved,
        data: function(tables){return {tables: JSON.stringify(tables)};}
    });
};

window.openOlapRunModal = function()
{
    zui.Modal.open({id: 'olapLastRunModal'});
    refreshOlapStatus();
};

window.toggleOlapEngine = function()
{
    const engine = $('input[name="engine"]:checked').val() || 'business';
    const persistedEngine = olapPersistedEngine || 'business';
    const duckdbSelected = engine === 'duckdb';
    /* Runtime actions exist only after DuckDB is persisted; before saving, show the action but keep it disabled. */
    const runtimeActionsEnabled = duckdbSelected && persistedEngine === 'duckdb';
    $('#olapRunSummary').toggleClass('hidden', !duckdbSelected);
    $('.olap-sync-status-action').toggleClass('hidden', !duckdbSelected).prop('disabled', !runtimeActionsEnabled).toggleClass('disabled', !runtimeActionsEnabled);
    $('.olap-engine-business').toggleClass('hidden', engine !== 'business');
    $('.olap-engine-duckdb').toggleClass('hidden', engine !== 'duckdb');
    $('.olap-duckdb-setting').toggleClass('hidden', engine !== 'duckdb');
    $('.olap-duckdb-setting :input').prop('disabled', engine !== 'duckdb');
};

$(function()
{
    $('#olapSelectAllSyncTables').on('change', function()
    {
        olapSyncStatusCheckboxes().prop('checked', this.checked);
        $(this).prop('indeterminate', false);
    });
    olapSyncStatusCheckboxes().on('change', function()
    {
        syncOlapSelectAllState();
    });
    syncOlapSelectAllState();
    toggleOlapEngine();
    refreshOlapStatus();
    window.setInterval(refreshOlapStatus, 3000);
});
