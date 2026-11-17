const LINK_BUG_CHECKBOX_SELECTOR = '#linkBug input[type="checkbox"]';

function loadLibModules()
{
    const libID = $('#lib').zui('picker').$.value;
    const link = $.createLink('tree', 'ajaxGetOptionMenu', 'libID=' + libID + '&viewtype=caselib&branch=0&rootModuleID=0&returnType=items&fieldID=');

    $.get(link, function(data)
    {
        if(data)
        {
            data = JSON.parse(data);
            const $modulePicker = $('#module').zui('picker');
            $modulePicker.render({items: data});
            $modulePicker.$.changeState({value: ''});
        }
    });
}

function loadProductRelated(event)
{
    const productID = $(event.target).val();

    loadProductBranches(productID);
    loadProductModules(productID);
    loadScenes(productID);
    loadProductStories(productID);
}

function loadBranchRelated()
{
    const productID = $('[name=product]').val();

    loadProductModules(productID);
    loadScenes(productID);
    loadProductStories(productID);
}

function loadModuleRelated()
{
    const productID = $('[name=product]').val();
    if(productID === undefined) return false;

    loadScenes(productID);
    if($('#story').length) loadProductStories(productID);
}

function checkScript()
{
    $('.autoScript').closest('.form-row').toggleClass('hidden', !$('#auto').prop('checked'));
}

window.readScriptContent = function(object)
{
    if(object.file == undefined) return false;

    $uploadBtnLabel = $('[name=scriptFile]').siblings().first();
    $uploadBtnLabel.toggle($('[name=scriptFile]').siblings().first().parents('td').find('.file-list').length < 1);
    $uploadBtnLabel.hide();

    var reader = new FileReader();
    reader.readAsText(object.file, 'UTF-8');
    reader.onload = function(evt){$('#script').val(evt.target.result);}
}

window.showUploadScriptBtn = function()
{
    $('[name=scriptFile]').siblings().first().show();
    $('#script').val('');
}

/**
 * 同步相关 Bug 列表
 */
window.syncTestcaseLinkBugs = function()
{
    const hidden = document.querySelector('[name="linkBugData"]');
    if(!hidden) return;

    const items = [];
    document.querySelectorAll(LINK_BUG_CHECKBOX_SELECTOR).forEach(function(checkbox)
    {
        const wrapper = checkbox.closest('.checkbox-primary');
        const label = wrapper ? wrapper.querySelector('label') : null;
        items.push({
            value: checkbox.value,
            label: label ? label.textContent.trim() : checkbox.value,
            checked: checkbox.checked
        });
    });

    hidden.value = JSON.stringify(items);
    hidden.dispatchEvent(new CustomEvent('zui:formAutoSaveChange', {bubbles: true}));
};

/**
 * 创建相关 Bug 列表项
 * @param value - Bug ID
 * @param label - 显示文本
 * @param checked - 是否选中
 */
window.createTestcaseLinkBugItem = function(value, label, checked)
{
    const wrapper = document.createElement('div');
    wrapper.className = 'checkbox-primary';

    const checkbox = document.createElement('input');
    checkbox.type = 'checkbox';
    checkbox.id = `linkBug${value}`;
    checkbox.name = 'linkBug[]';
    checkbox.value = value;
    checkbox.checked = !!checked;

    const inputLabel = document.createElement('label');
    inputLabel.setAttribute('for', checkbox.id);
    inputLabel.textContent = label || '';

    wrapper.appendChild(checkbox);
    wrapper.appendChild(inputLabel);
    $(wrapper).toggleClass('checked', !!checked);
    return wrapper;
};

/**
 * 重建相关 Bug 列表
 * @param formData - 恢复的表单数据
 */
window.restoreTestcaseLinkBugs = function(formData)
{
    if(!formData || typeof formData.linkBugData !== 'string' || !formData.linkBugData) return;

    let items;
    try
    {
        items = JSON.parse(formData.linkBugData);
    }
    catch(e)
    {
        return;
    }
    if(!Array.isArray(items)) return;

    const linkBugBox = document.getElementById('linkBug');
    if(!linkBugBox) return;

    linkBugBox.innerHTML = '';

    items.forEach(function(item)
    {
        linkBugBox.appendChild(window.createTestcaseLinkBugItem(item.value, item.label, item.checked));
    });

    $(linkBugBox).closest('.form-group').removeClass('hidden');

    const hidden = document.querySelector('[name="linkBugData"]');
    if(hidden) hidden.value = JSON.stringify(items);
};

$(document).off('change.testcase', LINK_BUG_CHECKBOX_SELECTOR);
$(document).on('change.testcase', LINK_BUG_CHECKBOX_SELECTOR, function()
{
    $(this).closest('.checkbox-primary').toggleClass('checked', this.checked);
    window.syncTestcaseLinkBugs();
});

/**
 * 自动保存恢复前，禁用表单联动加载并拦截恢复期变更事件
 */
window.beforeFormRestore = function()
{
    const formGrid = $('.form-grid').zui('FormGrid');
    if(formGrid) formGrid.disableAutoLoad();

    const formEl = document.querySelector('[data-zui-zentaoajaxform]');
    if(formEl) formEl.addEventListener('change', blockFormChange, true);
};

/**
 * 拦截恢复过程中程序回填触发的变更事件
 * @param event - 变更事件
 */
function blockFormChange(event)
{
    if(event.isTrusted) return;
    event.stopPropagation();
}

/**
 * 自动保存恢复后启用表单联动
 * @param formData - 恢复的表单数据
 */
window.afterFormRestore = function(formData)
{
    setTimeout(function()
    {
        const formGrid = $('.form-grid').zui('FormGrid');
        if(formGrid) formGrid.enableAutoLoad();

        const formEl = document.querySelector('[data-zui-zentaoajaxform]');
        if(formEl) formEl.removeEventListener('change', blockFormChange, true);
    }, 2000);

    checkScript();
    window.restoreTestcaseLinkBugs(formData);
    window.restoreEditLinkage(formData);
};

/**
 * 按缓存值重载模块、研发需求与所属场景选项
 * @param formData - 恢复的表单数据
 */
window.restoreEditLinkage = function(formData)
{
    if(!formData || (typeof isLibCase !== 'undefined' && isLibCase)) return;

    const productID = formData.product !== undefined ? formData.product : $('[name=product]').val();
    const branchID  = formData.branch !== undefined ? formData.branch : ($('[name=branch]').val() || 0);
    const moduleID  = formData.module !== undefined ? formData.module : ($('[name=module]').val() || 0);
    const storyID   = formData.story !== undefined ? formData.story : '';
    const sceneID   = formData.scene !== undefined ? formData.scene : '';

    const afterOptions = function()
    {
        window.restoreEditLinkageOptions(productID, branchID, moduleID, storyID, sceneID);
    };

    const moduleParams = `rootID=${productID}&branch=${branchID}&rootModuleID=0&returnType=html&fieldID=`;
    const moduleLink   = $.createLink('testcase', 'ajaxGetOptionMenu', moduleParams);
    $.getJSON(moduleLink, function(items)
    {
        const modulePicker = $('[name=module]').zui('picker');
        if(modulePicker) modulePicker.render({items: items});

        window.applyEditFieldValue('module', moduleID);
        afterOptions();
    }).fail(afterOptions);
};

/**
 * 按恢复后的模块加载研发需求与所属场景选项并回填
 * @param productID - 产品 ID
 * @param branchID - 分支 ID
 * @param moduleID - 模块 ID
 * @param storyID - 缓存的需求 ID
 * @param sceneID - 缓存的场景 ID
 */
window.restoreEditLinkageOptions = function(productID, branchID, moduleID, storyID, sceneID)
{
    const objectID = typeof window.objectID === 'undefined' ? 0 : window.objectID;

    const storyParams = [
        `productID=${productID}`,
        `branch=${branchID}`,
        `moduleID=${moduleID}`,
        `storyID=${storyID}`,
        'onlyOption=false',
        'status=active',
        'limit=0',
        'type=',
        'hasParent=0',
        `objectID=${objectID}`
    ].join('&');
    const storyLink = $.createLink('story', 'ajaxGetProductStories', storyParams);
    $.getJSON(storyLink, function(items)
    {
        const picker = $('[name=story]').zui('picker');
        if(picker) picker.render({items: items});

        window.applyEditFieldValue('story', storyID);
    });

    const sceneParams = `productID=${productID}&branch=${branchID}&moduleID=${moduleID}&sceneID=0`;
    const sceneLink   = $.createLink('testcase', 'ajaxGetScenes', sceneParams);
    $.getJSON(sceneLink, function(items)
    {
        const picker = $('[name=scene]').zui('picker');
        if(picker) picker.render({items: items});

        window.applyEditFieldValue('scene', sceneID);
    });
};

/**
 * 等待选项就绪后写回字段值
 * @param name - 字段名称
 * @param value - 缓存值
 */
window.applyEditFieldValue = function(name, value)
{
    if(value === undefined || value === null || value === '') return;

    /*
     * TODO【字段回填改为同步】
     * 改动：移除 100ms 轮询，改为取当前选项直接校验并回填。
     * 逻辑：调用点均在选项请求返回并渲染后，选项已就绪，无需轮询。
     * 设计（伪代码）：
     *   picker = field.zui('picker');
     *   if(!picker || !Array.isArray(picker.$.state.items)) return;
     *   exists = items.some(item => String(item.value) === String(value));
     *   picker.$.setValue(exists ? value : '');
     */
    let retry = 0;
    const check = function()
    {
        const field  = $(`[name="${name}"]`);
        const picker = field.length ? field.zui('picker') : null;
        const items  = picker && picker.$ ? picker.$.state.items : null;

        if(Array.isArray(items) && items.length > 0)
        {
            const exists = items.some(function(item)
            {
                return String(item.value) === String(value);
            });

            if(exists || retry >= 40)
            {
                picker.$.setValue(exists ? value : '');
                return;
            }
        }

        if(retry++ >= 40) return;
        setTimeout(check, 100);
    };

    check();
};
