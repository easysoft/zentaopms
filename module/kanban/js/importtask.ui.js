$(document).off('click', '.batch-btn').on('click', '.batch-btn', function()
{
    const dtable = zui.DTable.query($(this).target);
    const checkedList = dtable.$.getChecks();
    if(!checkedList.length) return;

    const url  = $(this).data('url');
    const form = new FormData();
    form.append('targetLane', $('[name=lane]').val())
    checkedList.forEach((id) => form.append('tasks[]', id));

    $.ajaxSubmit({url, data:form});
    return false;
});

window.changeExecution = function()
{
    const executionID = $('[name=execution]').val();
    const url = $.createLink('kanban', methodName, `kanbanID=${kanbanID}&regionID=${regionID}&groupID=${groupID}&columnID=${columnID}&laneID=${$('[name=lane]').val()}&selectedExecutionID=${executionID}`);
    loadModal(url);
}

window.changeLane = function()
{
    const laneID      = $('[name=lane]').val();
    const executionID = $('[name=execution]').val();
    const url = $.createLink('kanban', methodName, `kanbanID=${kanbanID}&regionID=${regionID}&groupID=${groupID}&columnID=${columnID}&laneID=${laneID}&selectedExecutionID=${executionID}`);
    loadModal(url);
}

window.renderImportTaskCell = function(result, info)
{
    if(info.col.name == 'status' && result)
    {
        result[0] = {html: `<span class='status-${info.row.data.rawStatus}'>` + info.row.data.status + '</span>'};
    }

    return result;
};

window.onSearchTasks = function(result)
{
    loadComponent('#table-kanban-importtask', {url: result.load, component: 'dtable', partial: true});
    return false;
};
