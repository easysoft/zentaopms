window.changeExecutionBuilds = function(event)
{
    const executionID = $(event.target).val();
    if(executionID) return loadExecutionBuilds(executionID);

    const projectID = $('[name="project"]').val();
    if(projectID) return loadProjectBuilds(projectID);

    return loadProductBuilds($('[name="product"]').val());
};

/**
 * 自动保存恢复前禁用字段联动自动加载
 */
window.beforeFormRestore = function()
{
    const formGrid = $('.form-grid').zui('FormGrid');
    if(formGrid) formGrid.disableAutoLoad();
};

/**
 * 自动保存恢复后重新应用页面联动
 * @param formData - 缓存的表单数据
 */
window.afterFormRestore = function(formData)
{
    setTimeout(function()
    {
        const formGrid = $('.form-grid').zui('FormGrid');
        if(formGrid) formGrid.enableAutoLoad();
    }, 2000);

    window.restoreExecutionLinkage(formData);
    window.restoreTaskLinkage(formData);
    setTimeout(function()
    {
        window.restoreOpenedBuildLinkage(formData);
    }, 2500);
    window.restoreAllUsersLinkage(formData);
};

/**
 * 恢复所属执行下拉的选项文本
 * @param formData - 缓存的表单数据
 */
window.restoreExecutionLinkage = function(formData)
{
    if(!formData || !formData.execution) return;

    const productID = $('[name="product"]').val();
    loadExecutions(productID);
};

/**
 * 恢复相关任务下拉的选项和值
 * @param formData - 缓存的表单数据
 */
window.restoreTaskLinkage = function(formData)
{
    if(!formData || !formData.task) return;

    const execution = $('[name="execution"]');
    if(!execution.length || !execution.val()) return;

    const formGrid = $('.form-grid').zui('FormGrid');
    if(!formGrid) return;

    let retry = 0;
    const applyTask = function()
    {
        if(retry++ > 30) return;

        const picker = $('[name="task"]').closest('.picker-box').zui('picker');
        if(!picker || !picker.$) return setTimeout(applyTask, 100);

        const items = picker.$.props.items || [];
        const hasTask = items.some(function(item)
        {
            return String(item.value) === String(formData.task);
        });
        if(!hasTask) return setTimeout(applyTask, 100);

        picker.$.setValue(formData.task);
    };

    window.loadForm({
        url: formGrid.options.loadUrl,
        target: execution,
        items: 'task',
        partial: true
    });

    setTimeout(applyTask, 500);
};

/**
 * 恢复「加载所有」与指派给的联动
 * @param formData - 缓存的表单数据
 */
window.restoreAllUsersLinkage = function(formData)
{
    if(!formData || !formData.allUsers) return;

    const assignedTo = formData.assignedTo ? formData.assignedTo : '';
    if(!assignedTo) return;

    loadAllUsers(null, function()
    {
        const picker = $('[name^="assignedTo"]').zui('picker');
        if(picker) picker.$.setValue(assignedTo);
    });
};

/**
 * 恢复影响版本与「所有」的联动
 * @param formData - 缓存的表单数据
 */
window.restoreOpenedBuildLinkage = function(formData)
{
    const picker = $('[name^="openedBuild"]').closest('.picker-box').zui('picker');
    const items  = picker && picker.$ ? picker.$.props.items || [] : [];
    if(!items.length)
    {
        if($('[name=allBuilds]').prop('checked'))
        {
            loadProductBuilds($('[name=product]').val(), 'all', 'openedBuild');
        }
        else
        {
            loadBuilds();
        }
    }

    const openedBuild = formData && formData['openedBuild[]'] ? formData['openedBuild[]'] : '';
    const applyValue  = function()
    {
        const buildPicker = $('[name^="openedBuild"]').closest('.picker-box').zui('picker');
        if(!buildPicker || !buildPicker.$) return setTimeout(applyValue, 100);

        const buildItems = buildPicker.$.props.items || [];
        const values     = Array.isArray(openedBuild) ? openedBuild : [openedBuild];
        const ready      = values.every(function(value)
        {
            return value === '' || buildItems.some(function(item){return String(item.value) === String(value);});
        });
        if(!ready) return setTimeout(applyValue, 100);

        buildPicker.$.setValue(openedBuild);
    };
    setTimeout(applyValue, 100);
};
