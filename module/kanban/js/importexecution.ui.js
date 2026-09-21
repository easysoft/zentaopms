$(document).off('click', '.batch-btn').on('click', '.batch-btn', function()
{
    const dtable = zui.DTable.query($(this).target);
    const checkedList = dtable.$.getChecks();
    if(!checkedList.length) return;

    const url  = $(this).data('url');
    const form = new FormData();
    form.append('targetLane', $('[name=lane]').val())
    checkedList.forEach((id) => form.append('executions[]', id));

    $.ajaxSubmit({url, data:form});
    return false;
});

window.onSearchExecutions = function(result)
{
    loadComponent('#linkExecution', {url: result.load, component: 'dtable', partial: true});
    return false;
};

window.changeProject = function()
{
    const targetID = $('[name=project]').val();
    const url      = $.createLink('kanban', methodName, `kanbanID=${kanbanID}&regionID=${regionID}&groupID=${groupID}&columnID=${columnID}&laneID=${$('[name=lane]').val()}&targetID=${targetID}`);
    loadPartial(url, '#linkForm', {success: function()
    {
        /* Partial render won't remount the React search form, reload it with the project context. */
        const $searchForm = $('.linkSearchForm');
        if($searchForm.length) zui.SearchForm.get($searchForm).$.load(true);
    }});
}

window.changeLane = function()
{
    const laneID = $('[name=lane]').val();
    const url    = $.createLink('kanban', methodName, `kanbanID=${kanbanID}&regionID=${regionID}&groupID=${groupID}&columnID=${columnID}&laneID=${laneID}`);
    loadPartial(url, '#linkForm', {success: function()
    {
        /* Partial render won't remount the React search form, reload it with the lane context. */
        const $searchForm = $('.linkSearchForm');
        if($searchForm.length) zui.SearchForm.get($searchForm).$.load(true);
    }});
}
