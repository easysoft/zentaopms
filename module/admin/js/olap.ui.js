window.olapStatusRequest   = null;
window.olapStatusRequestID = 0;
window.olapRunItemsSignature = null;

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
        $row.append($('<td>').text(String(item.mode || '')));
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
    $('#olapRunRows').text(hasRun ? Number(run.processedRows || 0) : 0);
    $('#olapRunError').text(errorMessage || olapRunNoError);
    $('#olapRunErrorBox').toggle(errorMessage !== '');
    renderOlapRunItems(items);
};

window.refreshOlapStatus = function()
{
    if(!$('#olapRunSummary').length) return;

    var requestID = ++olapStatusRequestID;
    if(olapStatusRequest && olapStatusRequest.abort) olapStatusRequest.abort();
    olapStatusRequest = $.getJSON(olapStatusURL, function(response)
    {
        if(requestID !== olapStatusRequestID || !response || response.result !== 'success') return;
        var coverage = response.coverage || {};
        var coverageText = function(item)
        {
            item = item || {};
            return Number(item.ready || 0) + '/' + Number(item.total || 0);
        };

        updateOlapRun(response.run);
        $('#olapChartCoverageValue').text(coverageText(coverage.chart));
        $('#olapPivotCoverageValue').text(coverageText(coverage.pivot));
        $('#olapDataviewCoverageValue').text(coverageText(coverage.dataview));
    }).always(function()
    {
        if(requestID === olapStatusRequestID) olapStatusRequest = null;
    });
};

window.olapRebuildPending = false;

window.olapRebuildCheckboxes = function()
{
    return $('#olapRebuildModal input[name="rebuildTables[]"]');
};

window.setOlapRebuildPending = function(pending)
{
    window.olapRebuildPending = pending;
    $('#olapRebuildSubmit').prop('disabled', pending).toggleClass('loading', pending);
    $('#olapRebuildStatus').toggle(pending);
    if(pending) $('#olapRebuildStatus').text(olapRebuilding);
};

window.openOlapRebuildModal = function()
{
    olapRebuildCheckboxes().prop('checked', false);
    $('#olapSelectAllTables').prop('checked', false).prop('indeterminate', false);
    setOlapRebuildPending(false);
    zui.Modal.open({id: 'olapRebuildModal'});
};

window.rebuildOlapTables = function()
{
    if(olapRebuildPending) return;

    var $checkboxes = olapRebuildCheckboxes();
    var tables = $checkboxes.filter(':checked').map(function(){return $(this).val();}).get();
    if(!tables.length && $('#olapSelectAllTables').prop('checked')) tables = $checkboxes.map(function(){return $(this).val();}).get();
    if(!tables.length)
    {
        zui.Messager.show(olapSelectTable);
        return;
    }

    setOlapRebuildPending(true);
    $.ajax(
    {
        url: olapRebuildURL,
        type: 'POST',
        dataType: 'json',
        data: {tables: JSON.stringify(tables)}
    }).done(function(response)
    {
        zui.Messager.show(response.message || (response.result === 'success' ? olapRebuildCompleted : olapRebuildRequestFailed));
        if(response && response.result === 'success')
        {
            zui.Modal.hide('#olapRebuildModal');
            refreshOlapStatus();
        }
    }).fail(function(xhr)
    {
        var message = olapRebuildRequestFailed;
        if(xhr.responseJSON && xhr.responseJSON.message) message = xhr.responseJSON.message;
        zui.Messager.show({type: 'danger', content: message, time: 3000});
    }).always(function()
    {
        setOlapRebuildPending(false);
    });
};

window.openOlapRunModal = function()
{
    zui.Modal.open({id: 'olapLastRunModal'});
    refreshOlapStatus();
};

window.toggleOlapEngine = function()
{
    var engine = $('input[name="engine"]:checked').val() || 'business';
    $('#olapRunSummary').toggleClass('hidden', engine !== 'duckdb');
    $('.olap-rebuild-action').toggleClass('hidden', engine !== 'duckdb');
    $('.olap-engine-business').toggleClass('hidden', engine !== 'business');
    $('.olap-engine-duckdb').toggleClass('hidden', engine !== 'duckdb');
    $('.olap-duckdb-setting').toggleClass('hidden', engine !== 'duckdb');
};

$(function()
{
    $('#olapSelectAllTables').on('change', function()
    {
        olapRebuildCheckboxes().prop('checked', this.checked);
        $(this).prop('indeterminate', false);
    });
    olapRebuildCheckboxes().on('change', function()
    {
        var total = olapRebuildCheckboxes().length;
        var checked = olapRebuildCheckboxes().filter(':checked').length;
        $('#olapSelectAllTables').prop('checked', total > 0 && checked === total).prop('indeterminate', checked > 0 && checked < total);
    });
    toggleOlapEngine();
    refreshOlapStatus();
    window.setInterval(refreshOlapStatus, 3000);
});
