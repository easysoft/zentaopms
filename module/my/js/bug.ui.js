$(document).off('click', '.batch-btn').on('click', '.batch-btn', function()
{
    const dtable = zui.DTable.query($(this).target);
    const checkedList = dtable.$.getChecks();
    if(!checkedList.length) return;

    const url  = $(this).data('url');
    const form = new FormData();
    checkedList.forEach((id) => form.append('bugIdList[]', id));

    if($(this).hasClass('ajax-btn'))
    {
        $.ajaxSubmit({url, data: form});
    }
    else
    {
        postAndLoadPage(url, form);
    }
});

window.onRenderBugNameCell = function(result, info)
{
    if(info.col.name === 'title' && info.row.data.case && info.row.data.case != '0')
    {
        result[result.length] = {html: '<a href=\'' + testcaseLink.replace('{case}', info.row.data.case).replace('{caseVersion}', info.row.data.caseVersion) + '\' title=\'' + info.row.data.case + '\'>' + testcaseTitle.replace('{case}', info.row.data.case) + '</a>'};
    }
    if(info.col.name == 'deadline' && result[0])
    {
        const bug = info.row.data;
        if(['resolved', 'closed'].includes(bug.status)) return result;

        const yesterday = zui.formatDate(zui.createDate() - 24 * 60 * 60 * 1000, 'yyyy-MM-dd');
        if(result[0] <= yesterday) result[0] = {html: '<span class="label danger-pale rounded-full size-sm">' + result[0] + '</span>'};
    }

    return result;
}

/**
 * 计算表格Bug信息的统计。
 * Set bug summary for table footer.
 *
 * @param  object element
 * @param  array  checkedIdList
 * @access public
 * @return object
 */
window.setBugStatistics = function(element, checkedIdList)
{
    if(!checkedIdList.length) return {html: element.options.defaultSummary.html};

    const summary = element.options.checkedSummary.replace('{checked}', checkedIdList.length).replace('{total}', element.layout.allRows.length);
    return {html: summary};
}
