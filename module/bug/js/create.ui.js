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
 * 自动保存恢复后按恢复后的上下文重建联动选项
 * @param formData - 缓存的表单数据
 */
window.afterFormRestore = function(formData)
{
    if(!formData) return;

    const formGrid = $('.form-grid').zui('FormGrid');
    if(!formGrid) return;

    window.applyRestoreContext(formData);

    const url = window.getRestoreLoadUrl(formGrid, formData);
    if(!url)
    {
        formGrid.enableAutoLoad();
        return;
    }

    const fallbackTimer = setTimeout(function()
    {
        formGrid.enableAutoLoad();
    }, 8000);

    const oldExecution = $('[name="execution"]')[0];

    window.loadForm({
        url: url,
        target: $('[name="execution"]'),
        items: 'module,project,execution,plan,story,task,assignedTo,openedBuild,case',
        partial: true
    });

    window.waitFormReloaded(oldExecution, function()
    {
        clearTimeout(fallbackTimer);
        window.restoreDependentFields(formData);

        setTimeout(function()
        {
            formGrid.enableAutoLoad();
        }, 1000);
    });
};

/**
 * 等待依赖字段重绘完成
 * @param oldExecution - 重绘前的执行字段元素
 * @param callback - 重绘完成后的回调
 */
window.waitFormReloaded = function(oldExecution, callback)
{
    let retry = 0;
    const check = function()
    {
        const execution = $('[name="execution"]')[0];

        if(execution && execution !== oldExecution)
        {
            callback();
            return;
        }

        /*
         * TODO【等待表单重绘频率调整】
         * 改动：轮询间隔由 100ms 调整为 500ms，最大次数由 50 调整为 10。
         * 逻辑：降低轮询频率，总等待时长保持约 5 秒。
         */
        if(retry++ >= 50)
        {
            callback();
            return;
        }

        setTimeout(check, 100);
    };

    check();
};

/**
 * 将缓存中的驱动字段写回表单
 * @param formData - 缓存的表单数据
 */
window.applyRestoreContext = function(formData)
{
    const fields = ['product', 'branch', 'project', 'execution', 'module'];
    fields.forEach(function(name)
    {
        if(formData[name] === undefined) return;

        const field = $(`[name="${name}"]`);
        if(field.length) field.val(formData[name]);
    });

    const allUsers = $('[name="allUsers"]');
    if(allUsers.length) allUsers.prop('checked', !!formData.allUsers);

    const allBuilds = $('[name="allBuilds"]');
    if(allBuilds.length) allBuilds.prop('checked', !!formData.allBuilds);
};

/**
 * 生成恢复后的重绘地址，替换路由中的产品与分支
 * @param formGrid - 表单表格实例
 * @param formData - 缓存的表单数据
 */
window.getRestoreLoadUrl = function(formGrid, formData)
{
    let url = formGrid.options.loadUrl;
    if(!url) return '';

    if(formData.product !== undefined && formData.product !== '')
    {
        url = url.replace(/([?&]productID=)[^&]*/, `$1${formData.product}`);
    }

    if(formData.branch !== undefined)
    {
        url = url.replace(/([?&]branch=)[^&]*/, `$1${formData.branch}`);
    }

    return url;
};

/**
 * 等待 picker 选项就绪
 * @param name - 字段名称
 * @param callback - 选项就绪后的回调
 */
window.waitPickerItems = function(name, callback)
{
    let retry = 0;
    const check = function()
    {
        const field = $(`[name="${name}"]`);
        const picker = field.length ? field.closest('.picker-box').zui('picker') : null;

        if(picker && picker.$ && Array.isArray(picker.$.state.items) && picker.$.state.items.length > 0)
        {
            callback(picker);
            return;
        }

        /*
         * TODO【等待选项就绪频率调整】
         * 改动：轮询间隔由 100ms 调整为 500ms，最大次数由 40 调整为 20。
         * 逻辑：降低轮询频率，超时后按现有逻辑回填可用选项。
         */
        if(retry++ >= 40)
        {
            if(picker && picker.$ && Array.isArray(picker.$.state.items)) callback(picker);
            return;
        }

        setTimeout(check, 100);
    };

    check();
};

/**
 * 按缓存值回填依赖字段，值不在选项中时清空
 * @param formData - 缓存的表单数据
 */
window.restoreDependentFields = function(formData)
{
    const fields = ['module', 'project', 'execution', 'plan', 'story', 'task', 'assignedTo', 'case'];
    fields.forEach(function(name)
    {
        const value = formData[name];
        if(value === undefined || value === '') return;

        window.waitPickerItems(name, function(picker)
        {
            if(!picker || !picker.$) return;

            const exists = picker.$.state.items.some(function(item)
            {
                return String(item.value) === String(value);
            });

            picker.$.setValue(exists ? value : '');
        });
    });

    const openedBuild = formData['openedBuild[]'];
    if(!openedBuild || (Array.isArray(openedBuild) && !openedBuild.length)) return;

    window.waitPickerItems('openedBuild[]', function(picker)
    {
        if(!picker || !picker.$) return;

        const values = Array.isArray(openedBuild) ? openedBuild : [openedBuild];
        const exists = values.every(function(value)
        {
            return value === '' || picker.$.state.items.some(function(item)
            {
                return String(item.value) === String(value);
            });
        });

        picker.$.setValue(exists ? values : '');
    });
};
