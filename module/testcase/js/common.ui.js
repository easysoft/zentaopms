/**
 * 按请求地址缓存并去重批量表单联动请求
 * @param url - 请求地址
 * @param render - 渲染回调
 * @param useGet - 是否使用 $.get 获取文本响应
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
    xhr.fail(function() { window._batchRequestCache.delete(url); });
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
 * Set modules.
 *
 * @param  int     $branchID
 * @param  int     $productID
 * @param  int     $num
 * @access public
 * @return void
 */
window.onBranchChangedForBatch = function(event)
{
    const $target     = $(event.target);
    const $currentRow = $target.closest('tr');
    const branchID    = $target.val();
    const moduleID    = $currentRow.find('.form-batch-control[data-name="module"] .pick-value').val();
    const product     = productID == 0 ? $currentRow.find('.form-batch-control[data-name="product"] input').val() : productID;

    const moduleLink = $.createLink('tree', 'ajaxGetModules', 'productID=' + product + '&viewType=case&branch=' + branchID + '&number=0&currentModuleID=' + moduleID);
    loadCachedRequest(moduleLink, function(data)
    {
        if(!data || !data.modules) return;

        let $row = $currentRow;
        while($row.length)
        {
            const $module = $row.find('.form-batch-control[data-name="module"] .picker').zui('picker');
            $module.render({items: data.modules});
            $module.$.setValue(data.currentModuleID);

            $row = $row.next('tr');
            if(!$row.find('td[data-name="module"][data-ditto="on"]').length || !$row.find('td[data-name="branch"][data-ditto="on"]').length) break;
        }
    });

    loadScenesForBatch(product, moduleID, $currentRow);
    loadStoriesForBatch(product, moduleID, 0, $currentRow);
}

window.onModuleChangedForBatch = function(event)
{
    const $target     = $(event.target);
    const $currentRow = $target.closest('tr');
    const moduleID    = $target.val();
    const product     = productID == 0 ? $currentRow.find('.form-batch-control[data-name="product"] input').val() : productID;

    loadScenesForBatch(product, moduleID, $currentRow);
    loadStoriesForBatch(product, moduleID, 0, $currentRow);
}

window.loadScenesForBatch = function(productID, moduleID, $currentRow)
{
    let branchID = $currentRow.find('.form-batch-control[data-name="branch"] .pick-value').val();
    if(!branchID) branchID = 0;

    const renderScenes = function(scenes)
    {
        let $row = $currentRow;
        while($row.length)
        {
            const $scene = $row.find('.form-batch-control[data-name="scene"] .picker').zui('picker');
            $scene.render({items: scenes});
            $scene.$.setValue($scene.$.value);

            $row = $row.next('tr');
            if(!$row.find('td[data-name="module"][data-ditto="on"]').length) break;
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

    const sceneLink = $.createLink('testcase', 'ajaxGetScenes', 'productID=' + productID + '&branch=' + branchID + '&moduleID=' + moduleID);
    const newEntry = {url: sceneLink, data: undefined, pending: [renderScenes]};
    window._testcaseSceneCache.set(cacheKey, newEntry);
    const xhr = $.getJSON(sceneLink, function(scenes)
    {
        newEntry.data = scenes;
        const callbacks = newEntry.pending;
        newEntry.pending = [];
        for(let i = 0; i < callbacks.length; i++) callbacks[i](scenes);
    });
    xhr.fail(function() { window._testcaseSceneCache.delete(cacheKey); });
}

/**
 * Set stories.
 *
 * @param  int     productID
 * @param  int     moduleID
 * @param  int     num
 * @access public
 * @return void
 */
window.loadStoriesForBatch = function(productID, moduleID, num, $currentRow = null)
{
    let branchID = $currentRow.find('.form-batch-control[data-name="branch"]').length ? $currentRow.find('.form-batch-control[data-name="branch"] .pick-value').val() : 0;
    if(!branchID) branchID = 0;
    if(typeof(projectID) == 'undefined') projectID = 0;

    const renderStories = function(stories)
    {
        let $row = $currentRow;
        while($row.length)
        {
            const $story = $row.find('.form-batch-control[data-name="story"] .picker').zui('picker');
            $story.render({items: stories});
            $story.$.setValue($story.$.value);

            $row = $row.next('tr');

            if(($row.find('td[data-name="branch"]').length && !$row.find('td[data-name="branch"][data-ditto="on"]').length) || !$row.find('td[data-name="module"][data-ditto="on"]').length) break;
        }
    };

    const cacheKey = `${productID}_${moduleID}_${branchID}_${projectID}`;
    if(!window._testcaseStoryCache) window._testcaseStoryCache = new Map();
    const entry = window._testcaseStoryCache.get(cacheKey);
    if(entry !== undefined)
    {
        if(entry.data !== undefined) renderStories(entry.data);
        else entry.pending.push(renderStories);
        return;
    }

    const storyLink = $.createLink('story', 'ajaxGetProductStories', 'productID=' + productID + '&branch=' + branchID + '&moduleID=' + moduleID + '&storyID=0&onlyOption=false&status=active&limit=0&type=&hasParent=0&objectID=' + projectID + '&number=' + num);
    const newEntry = {url: storyLink, data: undefined, pending: [renderStories]};
    window._testcaseStoryCache.set(cacheKey, newEntry);
    const xhr = $.getJSON(storyLink, function(stories)
    {
        newEntry.data = stories;
        const callbacks = newEntry.pending;
        newEntry.pending = [];
        for(let i = 0; i < callbacks.length; i++) callbacks[i](stories);
    });
    xhr.fail(function() { window._testcaseStoryCache.delete(cacheKey); });
}
