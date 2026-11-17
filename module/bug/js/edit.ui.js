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
    const $target = $(event.target);
    const resolution = $target.val();
    $target.closest('form').find('.form-row[data-name="duplicateBug"]').toggleClass('hidden', resolution != 'duplicate');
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
        /*
         * TODO【影响版本回填重试频率调整】
         * 改动：轮询间隔由 100ms 调整为 500ms，新增最多 10 次上限；超时后按当前选项回填。
         * 逻辑：降低轮询频率并避免无上限重试。
         */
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
