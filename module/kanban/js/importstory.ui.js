$(document).off('click', '.batch-btn').on('click', '.batch-btn', function()
{
    const dtable = zui.DTable.query($(this).target);
    const checkedList = dtable.$.getChecks();
    if(!checkedList.length) return;

    const url  = $(this).data('url');
    const form = new FormData();
    form.append('targetLane', $('[name=lane]').val())
    checkedList.forEach((id) => form.append('stories[]', id));

    $.ajaxSubmit({url, data:form});
    return false;
});

window.changeStoryType = function()
{
    const storyType = $('[name=storyType]').val();
    const url = $.createLink('kanban', methodName, `kanbanID=${kanbanID}&regionID=${regionID}&groupID=${groupID}&columnID=${columnID}&laneID=${$('[name=lane]').val()}&storyType=${storyType}`);
    loadModal(url);
}

window.changeLane = function()
{
    const laneID    = $('[name=lane]').val();
    const storyType = $('[name=storyType]').val();
    const url = $.createLink('kanban', methodName, `kanbanID=${kanbanID}&regionID=${regionID}&groupID=${groupID}&columnID=${columnID}&laneID=${laneID}&storyType=${storyType}`);
    loadModal(url);
}

window.onSearchStories = function(result)
{
    loadComponent('#table-kanban-importstory', {url: result.load, component: 'dtable', partial: true});
    return false;
};
