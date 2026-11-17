function changeProduct(event)
{
    const productID = $(event.target).val();

    loadProductBranches(productID);
    loadProductModules(productID);
    loadProductStories(productID);
    loadScenes(productID);
}

function changeBranch()
{
    const productID = $('[name=product]').val();
    loadProductModules(productID);
    loadProductStories(productID);
    loadScenes(productID);
}

function changeModule()
{
    const productID = $('[name=product]').val();
    loadProductStories(productID);
    loadScenes(productID);
}

function clickRefresh()
{
    const productID = $('[name=product]').val();
    loadProductModules(productID);
}

function changeStory(event)
{
    const storyID = parseInt($(event.target).val());
    if(storyID)
    {
        const storyLink = $.createLink('story', 'view', 'storyID=' + storyID);
        $('#preview').removeClass('hidden');
        $('#preview').attr('href', storyLink);
    }
    else
    {
        $('#preview').addClass('hidden');
    }
}

function checkScript()
{
    $('.autoScript').toggleClass('hidden', !$('#auto').prop('checked'));
    if(!$('#auto').prop('checked')) $('[name=script]').val('');
}

/**
 * 自动保存恢复前禁用字段联动自动加载
 */
window.beforeFormRestore = function()
{
    const formGrid = $('.form-grid').zui('FormGrid');
    if(formGrid) formGrid.disableAutoLoad();
};

/**
 * 自动保存恢复后按恢复后的模块重载需求与场景
 * @param formData - 缓存的表单数据
 */
window.afterFormRestore = function(formData)
{
    checkScript();
    window.restoreStoryAndScene(formData);
};

/**
 * 按缓存值重载模块、研发需求与所属场景
 * @param formData - 缓存的表单数据
 */
window.restoreStoryAndScene = function(formData)
{
    if(!formData) return;

    const formGrid  = $('.form-grid').zui('FormGrid');
    const productID = formData.product !== undefined ? formData.product : $('[name=product]').val();
    const moduleID  = formData.module !== undefined ? formData.module : $('[name=module]').val();
    const branchID  = formData.branch !== undefined ? formData.branch : ($('[name=branch]').val() || 0);
    const storyID   = formData.story !== undefined ? formData.story : '';
    const sceneID   = formData.scene !== undefined ? formData.scene : '';

    /*
     * TODO【模块回填时机调整】
     * 改动：模块回填由请求前调用改为模块选项请求返回并渲染后调用。
     * 逻辑：模块选项异步加载，请求前回填时选项未就绪；同时取消 applyFieldValue 内部的轮询等待。
     * 设计（伪代码）：
     *   $.getJSON(moduleLink, function(items)
     *   {
     *       modulePicker.render({items: items});
     *       window.applyFieldValue('module', moduleID);
     *       afterOptions();
     *   }).fail(afterOptions);
     */
    window.applyFieldValue('module', moduleID);

    const afterOptions = function()
    {
        window.restoreStoryAndSceneOptions(productID, branchID, moduleID, storyID, sceneID, function()
        {
            if(formGrid) formGrid.enableAutoLoad();
        });
    };

    const moduleLink = $.createLink('testcase', 'ajaxGetOptionMenu', `rootID=${productID}&branch=${branchID}&rootModuleID=0&returnType=html&fieldID=`);
    $.getJSON(moduleLink, function(items)
    {
        const modulePicker = $('[name=module]').closest('.picker-box').zui('picker');
        if(modulePicker) modulePicker.render({items: items});

        afterOptions();
    }).fail(afterOptions);
};

/**
 * 按恢复后的模块加载需求与场景选项并回填
 * @param productID - 产品 ID
 * @param branchID - 分支 ID
 * @param moduleID - 模块 ID
 * @param storyID - 缓存的需求 ID
 * @param sceneID - 缓存的场景 ID
 * @param callback - 回填完成后的回调
 */
window.restoreStoryAndSceneOptions = function(productID, branchID, moduleID, storyID, sceneID, callback)
{
    const objectID = typeof window.objectID === 'undefined' ? 0 : window.objectID;
    let pending = 2;

    const done = function()
    {
        pending--;
        if(pending === 0 && callback) callback();
    };

    const storyLink = $.createLink('story', 'ajaxGetProductStories', `productID=${productID}&branch=${branchID}&moduleID=${moduleID}&storyID=${storyID}&onlyOption=false&status=active&limit=0&type=&hasParent=0&objectID=${objectID}`);
    $.getJSON(storyLink, function(items)
    {
        const picker = $('[name=story]').closest('.picker-box').zui('picker');
        if(picker) picker.render({items: items});

        window.applyFieldValue('story', storyID, done);
    }).fail(done);

    const sceneLink = $.createLink('testcase', 'ajaxGetScenes', `productID=${productID}&branch=${branchID}&moduleID=${moduleID}&sceneID=0`);
    $.getJSON(sceneLink, function(items)
    {
        const picker = $('[name=scene]').closest('.picker-box').zui('picker');
        if(picker) picker.render({items: items});

        window.applyFieldValue('scene', sceneID, done);
    }).fail(done);
};

/**
 * 等待选项就绪后写回字段值
 * @param name - 字段名称
 * @param value - 缓存值
 * @param callback - 写回后的回调
 */
window.applyFieldValue = function(name, value, callback)
{
    const finish = function()
    {
        if(callback) callback();
    };

    if(value === undefined || value === '')
    {
        finish();
        return;
    }

    /*
     * TODO【字段回填改为同步】
     * 改动：移除 100ms 轮询，改为取当前选项直接校验并回填。
     * 逻辑：调用点均在选项请求返回并渲染后，选项已就绪，无需轮询。
     * 设计（伪代码）：
     *   picker = field.closest('.picker-box').zui('picker');
     *   if(!picker || !Array.isArray(picker.$.state.items)) return finish();
     *   exists = items.some(item => String(item.value) === String(value));
     *   picker.$.setValue(exists ? value : '');
     *   finish();
     */
    let retry = 0;
    const check = function()
    {
        const field  = $(`[name="${name}"]`);
        const picker = field.length ? field.closest('.picker-box').zui('picker') : null;
        const items  = picker && picker.$ ? picker.$.state.items : null;

        if(Array.isArray(items) && items.length > 0)
        {
            const exists = items.some(function(item)
            {
                return String(item.value) === String(value);
            });

            picker.$.setValue(exists ? value : '');
            finish();
            return;
        }

        if(retry++ >= 40)
        {
            finish();
            return;
        }

        setTimeout(check, 100);
    };

    check();
};

window.showUploadScriptBtn = function()
{
    $('[name=scriptFile]').siblings().first().show();
    $('[name=script]').val('');
}

window.readScriptContent = function(object)
{
    $('[name=scriptFile]').siblings().first().hide();

    var reader = new FileReader();
    reader.readAsText(object.file, 'UTF-8');
    reader.onload = function(evt){$('[name=script]').val(evt.target.result);}
}

window.loadProduct = function(e)
{
    const $this     = $(e.target);
    const productID = $this.val();
    const $modal    = $this.closest('.modal');
    const inModal   = $modal.length > 0;
    if(inModal)  loadModal($.createLink('testcase', methodName, 'productID=' + productID + '&' + createParams), $modal.attr('id'));
    if(!inModal) loadPage($.createLink('testcase', methodName, 'productID=' + productID + '&' + createParams));
};
