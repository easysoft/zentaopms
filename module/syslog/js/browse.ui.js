window.renderLogCell = function(result, info)
{
    if(!info || !info.col) return result;
    const row = info.row && info.row.data;
    if(!row) return result;
    if(info.col.name === 'level')
    {
        result[0] = {html: '<span class="label ' + (row.levelType || 'primary') + '-pale rounded-full size-sm">' + (row.levelName || '') + '</span>'};
        return result;
    }
    if(info.col.name === 'time' && row.timeLabel)
    {
        result[0] = row.timeLabel;
        return result;
    }
    return result;
};

window.logBrowseLink = function(dedupe)
{
    const fromDate = ($('[name="fromDate"]').val() || '').replace(/-/g, '');
    const toDate   = ($('[name="toDate"]').val() || '').replace(/-/g, '');
    const type     = logBrowseType === 'bysearch' ? 'bysearch' : 'all';
    const queryID  = logBrowseType === 'bysearch' ? logQueryID : '';
    return $.createLink('syslog', 'browse', 'type=' + type + '&queryID=' + queryID + '&topic=' + logTopic + '&fromDate=' + fromDate + '&toDate=' + toDate + '&dedupe=' + dedupe);
};

window.changeLogDate = function()
{
    const fromDate = $('[name="fromDate"]').val();
    const toDate   = $('[name="toDate"]').val();
    if(!fromDate || !toDate) return;
    loadPage(logBrowseLink(logDedupe ? 1 : ''));
};

window.changeLogDedupe = function()
{
    loadPage(logBrowseLink($('[name="dedupe"]').prop('checked') ? 1 : ''));
};

(function()
{
    $('#logCappedNotice').remove();
    if(!logCappedNotice) return;
    const $table = $('#table-log-browse_table');
    if(!$table.length) return;
    $('<div id="logCappedNotice" class="alert with-icon mb-2 text-warning flex items-center"></div>')
        .append($('<i class="icon icon-exclamation-sign"></i>'))
        .append($('<span class="ml-1"></span>').text(logCappedNotice))
        .insertBefore($table);
}());
