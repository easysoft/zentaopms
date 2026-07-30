/**
 * 自动保存恢复前后，禁用/启用表单字段联动加载。
 * 防止恢复时字段 change 事件触发 autoLoad 导致数据丢失。
 */
window.beforeFormRestore = function()
{
    const formGrid = $('.form-grid').zui('FormGrid');
    if(formGrid) {
        formGrid.disableAutoLoad();
        console.log('disabled');
    }
};

window.afterFormRestore = function(formData)
{
    setTimeout(function()
    {
        const formGrid = $('.form-grid').zui('FormGrid');
        if(formGrid) {
            formGrid.enableAutoLoad();
            console.log('enabled');
        }
    }, 2000);
};
