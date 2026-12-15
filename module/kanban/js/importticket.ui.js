$(document).off('click', '.batch-btn').on('click', '.batch-btn', function()
{
    const dtable = zui.DTable.query($(this).target);
    const checkedList = dtable.$.getChecks();
    if(!checkedList.length) return;

    const url  = $(this).data('url');
    const form = new FormData();
    form.append('targetLane', $('[name=lane]').val())
    checkedList.forEach((id) => form.append('tickets[]', id));

    $.ajaxSubmit({url, data: form});
    return false;
});

window.changeProduct = function()
{
    const productID = $('[name=product]').val();
    const url       = $.createLink('kanban', methodName, `kanbanID=${kanbanID}&regionID=${regionID}&groupID=${groupID}&columnID=${columnID}&laneID=${$('[name=lane]').val()}&targetID=${productID}`);
    loadModal(url);
}

window.changeLane = function()
{
    const laneID    = $('[name=lane]').val();
    const productID = $('[name=product]').val();
    const url       = $.createLink('kanban', methodName, `kanbanID=${kanbanID}&regionID=${regionID}&groupID=${groupID}&columnID=${columnID}&laneID=${laneID}&targetID=${productID}`);
    loadModal(url);
}

window.onSearchTickets = function(result)
{
    loadComponent('#linkTicket', {url: result.load, component: 'dtable', partial: true});
    return false;
};
