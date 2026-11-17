window.handleRenderRow = function($row, index, row)
{
    /* Set the branches for the row. */
    if(branchProduct)
    {
        $row.find('.form-batch-control[data-name="branch"] .picker-box').on('inited', function(e, info)
        {
            const branchLink = $.createLink('branch', 'ajaxGetBranches', 'productID=' + row.product);
            loadCachedRequest(branchLink, function(branches)
            {
                if(!branches.length)
                {
                    info[0].render({disabled: 'disabled'});
                }
                else
                {
                    let $branch = info[0];
                    $branch.render({items: branches});
                    $branch.$.setValue(row.branch);
                }
            });
        });
    }
    /* Set the modules for the row. */
    $row.find('.form-batch-control[data-name="module"] .picker-box').on('inited', function(e, info)
    {
        let $module = info[0];
        $module.render({items: modulePairs[row.id]});
        $module.$.setValue(row.module);
    });

    $row.find('.form-batch-control[data-name="story"] .picker-box').on('inited', function(e, info)
    {
        if(typeof(projectID) == 'undefined') projectID = 0;
        const storyLink = $.createLink('story', 'ajaxGetProductStories', 'productID=' + row.product + '&branch=' + row.branch + '&moduleID=' + row.module + '&storyID=' + row.story + '&onlyOption=false&status=active&limit=0&type=&hasParent=0&objectID=' + projectID);
        loadCachedRequest(storyLink, function(stories)
        {
            let $story = info[0];
            $story.render({items: stories, limitValueInList: false});
            $story.$.setValue(row.story);
        });
    });

    /* Set the scenes for the row. */
    $row.find('.form-batch-control[data-name="scene"] .picker-box').on('inited', function(e, info)
    {
        let $scene = info[0];
        $scene.render({items: scenePairs[row.id]});
        $scene.$.setValue(row.scene);
    });
}

// #region
// 入参：无
// 权限：无（页面级全局钩子）
// 参照：testcase/js/create.ui.js 的 beforeFormRestore
// 处理流程（伪代码）：
//   取得 FormGrid 实例；
//   存在时禁用自动加载。
// 边界：页面无 FormGrid 时直接返回。
// 前端：无（配合 afterFormRestore 使用）
// #endregion
/**
 * 自动保存恢复前处理
 */
window.beforeFormRestore = function()
{
    const formGrid = $('.form-grid').zui('FormGrid');
    if(formGrid) formGrid.disableAutoLoad();
};

// #region
// 入参：formData（缓存的表单行数据数组）
// 权限：无（页面级全局钩子）
// 参照：testcase/js/create.ui.js 的 afterFormRestore
// 处理流程（伪代码）：
//   取得 FormGrid 实例；
//   缓存数据不是数组或为空时启用自动加载并返回；
//   pending 记录待完成行数；
//   遍历缓存行调用 restoreBatchEditScene，全部完成后启用自动加载。
// 边界：缓存数据不是数组或为空时只启用自动加载。
// 前端：无（恢复后更新字段显示）
// #endregion
/**
 * 自动保存恢复后恢复批量编辑行的场景
 * @param formData - 缓存的表单数据
 */
window.afterFormRestore = function(formData)
{
    const formGrid = $('.form-grid').zui('FormGrid');
    if(!Array.isArray(formData) || !formData.length)
    {
        if(formGrid) formGrid.enableAutoLoad();
        return;
    }

    let pending = formData.length;
    const done = function()
    {
        pending--;
        if(pending > 0) return;
        if(formGrid) formGrid.enableAutoLoad();
    };

    formData.forEach(function(row)
    {
        if(!row || row.id === undefined)
        {
            done();
            return;
        }

        window.restoreBatchEditScene(row, done);
    });
};

// #region
// 入参：row（缓存的表单行数据）、callback（回填完成后的回调）
// 权限：无（页面级全局钩子）
// 参照：testcase/js/create.ui.js 的 restoreStoryAndSceneOptions
// 处理流程（伪代码）：
//   从 row 取 product、branch、module、scene；
//   请求 ajaxGetScenes（sceneID=0）获取完整场景选项；
//   渲染该行 scene picker；
//   选项包含缓存 scene 时回填，否则置空；
//   成功或失败均执行 callback。
// 边界：行 id 缺失由调用方跳过；请求失败时保持原选项并执行 callback。
// 前端：无（picker 选项与选中值更新）
// #endregion
/**
 * 恢复批量编辑行的所属场景
 * @param row - 缓存的表单行数据
 * @param callback - 回填完成后的回调
 */
window.restoreBatchEditScene = function(row, callback)
{
    const rowID     = row.id;
    const productID = row.product !== undefined ? row.product : $(`[name="product[${rowID}]"]`).val();
    const branchID  = row.branch !== undefined ? row.branch : ($(`[name="branch[${rowID}]"]`).val() || 0);
    const moduleID  = row.module !== undefined ? row.module : ($(`[name="module[${rowID}]"]`).val() || 0);
    const sceneID   = row.scene !== undefined ? row.scene : '';

    const sceneParams = `productID=${productID}&branch=${branchID}&moduleID=${moduleID}&sceneID=0`;
    const sceneLink   = $.createLink('testcase', 'ajaxGetScenes', sceneParams);
    $.getJSON(sceneLink, function(items)
    {
        const picker = $(`[name="scene[${rowID}]"]`).closest('.picker-box').zui('picker');
        if(picker)
        {
            picker.render({items: items});

            const sceneExists = items.some(function(item)
            {
                return String(item.value) === String(sceneID);
            });
            picker.$.setValue(sceneExists ? sceneID : '');
        }

        if(callback) callback();
    }).fail(function()
    {
        if(callback) callback();
    });
};
