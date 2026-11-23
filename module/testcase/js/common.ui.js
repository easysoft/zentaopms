/**
 * 按请求地址缓存并去重批量表单联动请求
 * @param url - 请求地址
 * @param render - 渲染回调
 * @param useGet - 是否用 $.get 获取文本，否则用 $.getJSON
 */
window.loadCachedRequest = function(url, render, useGet)
{
    if(!window._batchRequestCache) window._batchRequestCache = new Map();

    const entry = window._batchRequestCache.get(url);
    if(entry !== undefined)
    {
        if(entry.data !== undefined) render(entry.data);
        else entry.pending.push(render);
        return;
    }

    const newEntry = {url: url, data: undefined, pending: [render]};
    window._batchRequestCache.set(url, newEntry);
    const xhr = (useGet ? $.get : $.getJSON)(url, function(data)
    {
        newEntry.data = data;
        const callbacks = newEntry.pending;
        newEntry.pending = [];
        for(let i = 0; i < callbacks.length; i++) callbacks[i](data);
    });
    xhr.fail(function()
    {
        window._batchRequestCache.delete(url);
    });
};

window.loadProductStories = function(productID)
{
    let branch   = $('[name=branch]').val();
    let moduleID = $('[name=module]').val();
    let storyID  = $('[name=story]').val();

    if(typeof(branch)   == 'undefined') branch   = 0;
    if(typeof(moduleID) == 'undefined') moduleID = 0;
    if(typeof(storyID)  == 'undefined') storyID  = 0;

    const link = $.createLink('story', 'ajaxGetProductStories', 'productID=' + productID + '&branch=' + branch + '&moduleID=' + moduleID + '&storyID=' + storyID + '&onlyOption=false&status=active&limit=0&type=&hasParent=0&objectID=' + objectID);
    $.getJSON(link, function(data)
    {
        let $storyPicker = $('[name=story]').zui('picker');
        $storyPicker.render({items: data});
        $storyPicker.$.setValue(storyID);
    })
}

window.loadProductBranches = function(productID)
{
    const oldBranch = config.currentMethod == 'edit' ? caseBranch : 0;
    let   param     = 'productID=' + productID + '&oldBranch=' + oldBranch + '&param=' + (config.currentMethod == 'create' ? 'active' : 'all');
    if(typeof(tab) != 'undefined' && (tab == 'execution' || tab == 'project')) param += '&projectID=' + objectID;

    $.getJSON($.createLink('branch', 'ajaxGetBranches', param), function(data)
    {
        $('#branch').toggleClass('hidden', data.length <= 0);

        let branch        = $('[name=branch]').val();
        let $branchPicker = $('[name=branch]').zui('picker');
        $branchPicker.render({items: data});
        $branchPicker.$.setValue(branch);
    })
}

window.loadProductModules = function(productID)
{
    let branch = $('[name=branch]').val();
    if(typeof(branch) == 'undefined') branch = 0;

    const getModuleLink = $.createLink('testcase', 'ajaxGetOptionMenu', 'rootID=' + productID + '&branch=' + branch + '&rootModuleID=0&returnType=html&fieldID=');
    $.getJSON(getModuleLink, function(data)
    {
        let oldModule     = $('[name=module]').val();
        let $modulePicker = $('[name=module]').zui('picker');
        $modulePicker.render({items: data});
        $modulePicker.$.setValue(oldModule);

        $('#module').next('.input-group-addon').toggleClass('hidden', data.length > 1);
    })
}

window.loadScenes = function(productID, sceneName = 'scene')
{
    let branchID = $('[name=branch]').val();
    let moduleID = $('[name=module]').val();
    if(typeof(branchID) == 'undefined') branchID = 0;
    if(typeof(moduleID) == 'undefined') moduleID = 0;
    if(typeof(sceneID)  == 'undefined') sceneID  = 0;

    const link = $.createLink('testcase', 'ajaxGetScenes', 'productID=' + productID + '&branch=' + branchID + '&moduleID=' + moduleID + '&sceneID=' + sceneID);
    $.getJSON(link, function(scenes)
    {
        const $picker = $('[name=' + sceneName + ']').zui('picker');
        $picker.render({items: scenes});
        $picker.$.setValue(sceneID);
    });
}

/**
 * 批量切换分支后加载模块、场景和需求
 * @param event - 事件对象
 */
window.onBranchChangedForBatch = function(event)
{
    /*
      TODO【批量编辑-用例选项初始化】
      现状：重开页面命中缓存时，模块、场景或需求 Picker 可能尚未初始化。
      设计：批量更新三类选项前检查对应 Picker 实例，存在时才 render 和 setValue；
            未初始化的行继续按原有同上规则遍历，保留原有请求与缓存逻辑。
      备注：分别覆盖 onBranchChangedForBatch、loadScenesForBatch、loadStoriesForBatch。
    */
    const target     = $(event.target);
    const currentRow = target.closest('tr');
    const branchID   = target.val();
    const moduleID   = currentRow.find('.form-batch-control[data-name="module"] .pick-value').val();
    let   product    = productID;
    if(productID == 0) product = currentRow.find('.form-batch-control[data-name="product"] input').val();

    const moduleParams = `productID=${product}&viewType=case&branch=${branchID}&number=0&currentModuleID=${moduleID}`;
    const moduleLink   = $.createLink('tree', 'ajaxGetModules', moduleParams);
    loadCachedRequest(moduleLink, function(data)
    {
        if(!data || !data.modules) return;

        let row = currentRow;
        while(row.length)
        {
            const modulePicker = row.find('.form-batch-control[data-name="module"] .picker').zui('picker');
            modulePicker.render({items: data.modules});
            modulePicker.$.setValue(data.currentModuleID);

            row = row.next('tr');
            const moduleDitto = row.find('td[data-name="module"][data-ditto="on"]').length;
            const branchDitto = row.find('td[data-name="branch"][data-ditto="on"]').length;
            if(!moduleDitto || !branchDitto) break;
        }
    });

    loadScenesForBatch(product, moduleID, currentRow);
    loadStoriesForBatch(product, moduleID, 0, currentRow);
}

window.onModuleChangedForBatch = function(event)
{
    const target     = $(event.target);
    const currentRow = target.closest('tr');
    const moduleID   = target.val();
    let   product    = productID;
    if(productID == 0) product = currentRow.find('.form-batch-control[data-name="product"] input').val();

    loadScenesForBatch(product, moduleID, currentRow);
    loadStoriesForBatch(product, moduleID, 0, currentRow);
}

window.loadScenesForBatch = function(productID, moduleID, currentRow)
{
    let branchID = currentRow.find('.form-batch-control[data-name="branch"] .pick-value').val();
    if(!branchID) branchID = 0;

    const renderScenes = function(scenes)
    {
        let row = currentRow;
        while(row.length)
        {
            const scenePicker = row.find('.form-batch-control[data-name="scene"] .picker').zui('picker');
            scenePicker.render({items: scenes});
            scenePicker.$.setValue(scenePicker.$.value);

            row = row.next('tr');
            if(!row.find('td[data-name="module"][data-ditto="on"]').length) break;
        }
    };

    const cacheKey = `${productID}_${moduleID}_${branchID}`;
    if(!window._testcaseSceneCache) window._testcaseSceneCache = new Map();
    const entry = window._testcaseSceneCache.get(cacheKey);
    if(entry !== undefined)
    {
        if(entry.data !== undefined) renderScenes(entry.data);
        else entry.pending.push(renderScenes);
        return;
    }

    const sceneParams = `productID=${productID}&branch=${branchID}&moduleID=${moduleID}`;
    const sceneLink   = $.createLink('testcase', 'ajaxGetScenes', sceneParams);
    const newEntry    = {url: sceneLink, data: undefined, pending: [renderScenes]};
    window._testcaseSceneCache.set(cacheKey, newEntry);
    const xhr = $.getJSON(sceneLink, function(scenes)
    {
        newEntry.data = scenes;
        const callbacks = newEntry.pending;
        newEntry.pending = [];
        for(let i = 0; i < callbacks.length; i++) callbacks[i](scenes);
    });
    xhr.fail(function()
    {
        window._testcaseSceneCache.delete(cacheKey);
    });
}

/**
 * 批量加载需求
 * @param productID - 产品 ID
 * @param moduleID - 模块 ID
 * @param num - 数量
 * @param currentRow - 当前行
 */
window.loadStoriesForBatch = function(productID, moduleID, num, currentRow = null)
{
    let branchID = 0;
    const branchBox = currentRow.find('.form-batch-control[data-name="branch"]');
    if(branchBox.length) branchID = branchBox.find('.pick-value').val();
    if(!branchID) branchID = 0;

    let objectID = 0;
    if(typeof(projectID) !== 'undefined') objectID = projectID;
    if(typeof(executionID) !== 'undefined') objectID = executionID;

    const renderStories = function(stories)
    {
        let row = currentRow;
        while(row.length)
        {
            const storyPicker = row.find('.form-batch-control[data-name="story"] .picker').zui('picker');
            storyPicker.render({items: stories});
            storyPicker.$.setValue(storyPicker.$.value);

            row = row.next('tr');

            const branchNotDitto = row.find('td[data-name="branch"]').length
                && !row.find('td[data-name="branch"][data-ditto="on"]').length;
            if(branchNotDitto || !row.find('td[data-name="module"][data-ditto="on"]').length) break;
        }
    };

    const cacheKey = `${productID}_${moduleID}_${branchID}_${objectID}`;
    if(!window._testcaseStoryCache) window._testcaseStoryCache = new Map();
    const entry = window._testcaseStoryCache.get(cacheKey);
    if(entry !== undefined)
    {
        if(entry.data !== undefined) renderStories(entry.data);
        else entry.pending.push(renderStories);
        return;
    }

    const storyParams = [
        `productID=${productID}`,
        `branch=${branchID}`,
        `moduleID=${moduleID}`,
        'storyID=0&onlyOption=false',
        'status=active&limit=0',
        'type=&hasParent=0',
        `objectID=${objectID}`,
        `number=${num}`
    ].join('&');
    const storyLink   = $.createLink('story', 'ajaxGetProductStories', storyParams);
    const newEntry    = {url: storyLink, data: undefined, pending: [renderStories]};
    window._testcaseStoryCache.set(cacheKey, newEntry);
    const xhr = $.getJSON(storyLink, function(stories)
    {
        newEntry.data = stories;
        const callbacks = newEntry.pending;
        newEntry.pending = [];
        for(let i = 0; i < callbacks.length; i++) callbacks[i](stories);
    });
    xhr.fail(function()
    {
        window._testcaseStoryCache.delete(cacheKey);
    });
}
