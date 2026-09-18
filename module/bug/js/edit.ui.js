$(function()
{
    changeProductConfirmed = false;
    resolution             = $('[name=resolution]').val();
});

function changeResolvedBuild(event)
{
    if($(event.target).val() != bug.resolvedBuild && bug.resolvedBuild != '')
    {
        zui.Modal.confirm({message: confirmUnlinkBuild, onResult: function(result)
        {
            if(!result) $(event.target).val(bug.resolvedBuild);
        }});
    }
}

function changeResolution(event)
{
    const resolution = $(event.target).val();
    if(resolution == 'duplicate')
    {
        $('[name=duplicateBug]').closest('tr').removeClass('hidden');
    }
    else
    {
        $('[name=duplicateBug]').closest('tr').addClass('hidden');
    }
}

function linkBug()
{
    const relatedBugs = $('[name^=relatedBug]').val();
    var   linkedBugs  = '';
    $.each(relatedBugs, function(index, bug)
    {
        linkedBugs += ',' + bug;
    });
    const link = $.createLink('bug', 'linkBugs', 'bugID=' + bug.id + '&browseType=false&excludeBugs=' + linkedBugs, '', true);

    openUrl(link, {load: 'modal', size: 'lg'});
}

/**
 * 自动保存恢复后加载全部构建并回填影响版本
 * @param formData - 缓存的表单数据
 */
window.afterFormRestore = function(formData)
{
    const productID   = $('[name="product"]').val();
    const openedBuild = formData && formData['openedBuild[]'] ? formData['openedBuild[]'] : '';

    loadProductBuilds(productID, 'all', 'openedBuild');

    const applyValue = function()
    {
        const picker = $('[name^="openedBuild"]').zui('picker');
        if(!picker || !picker.$) return;

        const items  = picker.$.props.items || [];
        const values = Array.isArray(openedBuild) ? openedBuild : [openedBuild];
        const ready  = values.every(function(value)
        {
            return value === '' || items.some(function(item){return String(item.value) === String(value);});
        });
        if(!ready) return setTimeout(applyValue, 100);

        picker.$.setValue(openedBuild);
    };
    setTimeout(applyValue, 100);

    window.restoreAssignedToLinkage(formData);
};

/**
 * 恢复指派给并加载全部用户
 * @param formData - 缓存的表单数据
 */
window.restoreAssignedToLinkage = function(formData)
{
    const assignedTo = formData && formData.assignedTo ? formData.assignedTo : '';
    if(!assignedTo) return;

    loadAllUsers(null, function()
    {
        const picker = $('[name^="assignedTo"]').zui('picker');
        if(picker) picker.$.setValue(assignedTo);
    });
};
