window.refreshOlapStatus = function()
{
    if(!$('#olapRunSummary').length) return;

    $.getJSON(olapStatusURL, function(response)
    {
        if(!response || response.result !== 'success') return;
        var run = response.run || {};
        var coverage = response.coverage || {};
        var status = run.status || '';
        var statusText = olapRunStatusList[status] || status;
        var statusClass = status === 'success' ? 'success-pale' : (status === 'failed' ? 'danger-pale' : (status === 'running' ? 'primary-pale' : (status === 'queued' ? 'warning-pale' : 'gray-pale')));
        var failedTables = Number(run.failedTables || 0);
        var errorMessage = run.errorMessage || '';
        var coverageText = function(item)
        {
            item = item || {};
            return Number(item.ready || 0) + '/' + Number(item.total || 0);
        };

        $('#olapRunStatusLabel, #olapRunModalStatus').removeClass('success-pale danger-pale primary-pale warning-pale gray-pale').addClass(statusClass).text(statusText);
        $('#olapRunProgress').text((run.completedTables || 0) + '/' + (run.totalTables || 0));
        $('#olapRunFailedTables').text(failedTables);
        $('#olapRunRows').text(run.processedRows || 0);
        $('#olapRunError').text(errorMessage || olapRunNoError);
        $('#olapRunErrorBox').toggleClass('hidden', !errorMessage);
        $('#olapChartCoverageValue').text(coverageText(coverage.chart));
        $('#olapPivotCoverageValue').text(coverageText(coverage.pivot));
        $('#olapDataviewCoverageValue').text(coverageText(coverage.dataview));
    });
};

window.openOlapRebuildModal = function()
{
    $('input[name="rebuildTables[]"]').prop('checked', false);
    $('#olapSelectAllTables').prop('checked', false).prop('indeterminate', false);
    zui.Modal.open({id: 'olapRebuildModal'});
};

window.rebuildOlapTables = function()
{
    var tables = $('input[name="rebuildTables[]"]:checked').map(function(){return $(this).val();}).get();
    if(!tables.length)
    {
        zui.Messager.show(olapSelectTable);
        return;
    }

    $.post(olapRebuildURL, {tables: tables}, function(response)
    {
        zui.Messager.show(response.message || (response.result === 'success' ? olapRebuildCompleted : ''));
        if(response.result === 'success')
        {
            zui.Modal.hide('#olapRebuildModal');
            refreshOlapStatus();
        }
    }, 'json');
};

window.openOlapRunModal = function()
{
    zui.Modal.open({id: 'olapLastRunModal'});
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
        $('input[name="rebuildTables[]"]').prop('checked', this.checked);
        $(this).prop('indeterminate', false);
    });
    $('input[name="rebuildTables[]"]').on('change', function()
    {
        var total = $('input[name="rebuildTables[]"]').length;
        var checked = $('input[name="rebuildTables[]"]:checked').length;
        $('#olapSelectAllTables').prop('checked', total > 0 && checked === total).prop('indeterminate', checked > 0 && checked < total);
    });
    toggleOlapEngine();
    refreshOlapStatus();
    window.setInterval(refreshOlapStatus, 3000);
});
