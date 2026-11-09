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
 * 同步脚本字段与相关 Bug 列表
 * @param formData - 恢复的表单数据
 */
window.afterFormRestore = function(formData)
{
    checkScript();
    window.restoreTestcaseLinkBugs(formData);
};
