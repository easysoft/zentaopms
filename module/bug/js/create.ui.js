/**
 * 自动保存恢复前后，禁用/启用表单字段联动加载。
 */
window.beforeFormRestore = function()
{
    const formGrid = $('.form-grid').zui('FormGrid');
    if(formGrid) formGrid.disableAutoLoad();
};

window.afterFormRestore = function(formData)
{
    setTimeout(function()
    {
        const formGrid = $('.form-grid').zui('FormGrid');
        if(formGrid) formGrid.enableAutoLoad();
    }, 2000);

    window.restoreOpenedBuildLinkage(formData);
};

/**
 * 恢复影响版本与「所有」的联动
 * @param formData - 缓存的表单数据
 */
window.restoreOpenedBuildLinkage = function(formData)
{
    if($('[name=allBuilds]').prop('checked'))
    {
        loadProductBuilds($('[name=product]').val(), 'all', 'openedBuild');
    }
    else
    {
        loadBuilds();
    }

    const openedBuild = formData && formData['openedBuild[]'] ? formData['openedBuild[]'] : '';
    const applyValue  = function()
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
};
