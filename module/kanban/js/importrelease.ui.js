$(document).off('click', '.batch-btn').on('click', '.batch-btn', function()
{
    const dtable = zui.DTable.query($(this).target);
    const checkedList = dtable.$.getChecks();
    if(!checkedList.length) return;

    const url  = $(this).data('url');
    const form = new FormData();
    form.append('targetLane', $('[name=lane]').val())
    checkedList.forEach((id) => form.append('releases[]', id));

    $.ajaxSubmit({url, data:form});
    return false;
});

window.changeProduct = function()
{
    const targetID = $('[name=product]').val();
    const url      = $.createLink('kanban', methodName, 'kanbanID=' + kanbanID + '&regionID=' + regionID + '&groupID=' + groupID + '&columnID=' + columnID + '&targetID=' + targetID);
    loadModal(url);
}

window.onSearchReleases = function(result)
{
    loadComponent('#linkRelease', {url: result.load, component: 'dtable', partial: true});
    return false;
};
