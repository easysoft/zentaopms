var itemIndex = 1;

window.loadBranchRelation = function(e)
{
    const $this       = $(e.target);
    const $picker     = $this.zui('picker');
    const branch      = $picker.$.value;
    const branchIndex = $picker.options.index;
    const productID   = $('[name=product]').val();

    loadModuleForTwins(productID, branch, branchIndex)
    loadPlanForTwins(productID, branch, branchIndex)

    disableSelectedBranches()
};

window.addBranchesBox = function(e)
{
    /*
     * TODO【twinsstory-追加行-跳过自动选项加载】
     * 改动：增加可选 skipLoad，恢复补行时跳过模块、计划自动加载
     * 逻辑：当前每次追加行都会按自动选择的分支加载选项，恢复时与缓存分支的加载竞争
     * 设计（伪代码）：
     *   仅当 !skipLoad 时调用 loadModuleForTwins、loadPlanForTwins
     * 影响：仅影响追加行的选项加载；普通点击保持现有行为
     */

    $('[name=parent]').zui('picker').$.changeState({value: ''});
    $('[name=parent]').zui('picker').render({disabled: true});

    const productID     = $('[name=product]').val();
    const $formRow      = $(e.target).closest('.switchBranch,.newLine');
    const $branchPicker = $('.switchBranch #branchBox .picker-box').zui('picker');
    const $modulePicker = $('.switchBranch #moduleIdBox .picker-box').zui('picker');
    const $planPicker   = $('.switchBranch #planIdBox .picker-box').zui('picker');
    $modulePicker.options.defaultValue = '0';

    $('#storyNoticeBranch').removeClass('hidden');
    if($("form [name^='branches']").length == $branchPicker.options.items.length) return false;

    var selectedVal = [];
    $("form [name^='branches']").each(function()
    {
        var selectedProduct = $(this).val();
        if(!selectedVal.includes(selectedProduct)) selectedVal.push(selectedProduct);
    });

    var branch = 0;
    $branchPicker.options.items.forEach(function(item)
    {
        if(!selectedVal.includes(item.value) && branch == 0) branch = item.value;
    });

     var $newLine = $('#addBranchesBox').clone();
     $formRow.after($newLine);

     $newLine.addClass('newLine').removeClass('hidden').addClass('addBranchesBox' + itemIndex).removeAttr('id');
     $newLine.find('#branches').addClass('picker-box').attr('id', 'branches_' + itemIndex).attr('data-on', 'change').attr('data-call', 'loadBranchRelation').attr('data-params', 'event').picker($.extend({}, $branchPicker.options, {name: "branches[" + itemIndex + "]", index: itemIndex, defaultValue: branch, afterRender: function(){disableSelectedBranches()}}));
     $newLine.find('#modules').addClass('picker-box').attr('id', 'modules_' + itemIndex).picker($.extend({}, $modulePicker.options, {name: "modules[" + itemIndex + "]"}));
     $newLine.find('#plans').addClass('picker-box').attr('id', 'plans_' + itemIndex).picker($.extend({}, $planPicker.options, {name: "plans[" + itemIndex + "]"}));
     $newLine.find('.addNewLine').on('click', addBranchesBox);
     $newLine.find('.removeNewLine').on('click', deleteBranchesBox);


     loadModuleForTwins(productID, branch, itemIndex)
     loadPlanForTwins(productID, branch, itemIndex)

    if($(".twinsStoryBox .newLine").length + 1 == $branchPicker.options.items.length)
    {
        $('.addNewLine').css('pointer-events', 'none')
        $('.addNewLine').addClass('disabled')
    }

    itemIndex ++;
};

window.deleteBranchesBox = function(e)
{
     $(e.target).closest('.newLine').remove();

     disableSelectedBranches();

     $('.addNewLine').css('pointer-events', 'auto')
     $('.addNewLine').removeClass('disabled')
     if($('form [name^="branches"]').length < 2)
     {
         $('[name=parent]').zui('picker').render({disabled: false});
         $('#storyNoticeBranch').addClass('hidden');
     }
};

function loadModuleForTwins(productID, branch, branchIndex)
{
    /*
     * TODO【twinsstory-模块选项-完成回调】
     * 改动：增加可选 callback，在选项渲染完成后回调
     * 逻辑：页面恢复需要在选项就绪后写入缓存模块，当前没有完成通知
     * 设计（伪代码）：
     *   picker 不存在或请求失败时 callback(null)；
     *   渲染并清空后 callback(picker)
     * 影响：未传 callback 的现有调用保持原行为
     */

    /* Load module */
    var currentModule = 0;
    var moduleLink    = $.createLink('tree', 'ajaxGetOptionMenu', 'productID=' + productID + '&viewtype=story&branch=' + branch + '&rootModuleID=0&returnType=html&fieldID=' + branchIndex + '&extra=nodeleted&currentModuleID=' + currentModule);
    if(branchIndex > 0)
    {
        var $moduleIdBox = $('.addBranchesBox' + branchIndex + ' #moduleIdBox');
    }
    else
    {
        var $moduleIdBox = $('.switchBranch #moduleIdBox');
    }

    $.get(moduleLink, function(data)
    {
        let $picker = $moduleIdBox.find('.picker-box').zui('picker');
        data = JSON.parse(data);
        $picker.render({items:data.items});
        $picker.$.setValue('');
    });
}

function loadPlanForTwins(productID, branch, branchIndex)
{
    /*
     * TODO【twinsstory-计划选项-完成回调】
     * 改动：增加可选 callback，在选项渲染完成后回调
     * 逻辑：页面恢复需要在选项就绪后写入缓存计划，当前没有完成通知
     * 设计（伪代码）：
     *   picker 不存在或请求失败时 callback(null)；
     *   渲染并清空后 callback(picker)
     * 影响：未传 callback 的现有调用保持原行为
     */

    /* Load plan */
    if(branch == '0') branch = '';
    planLink = $.createLink('product', 'ajaxGetPlans', 'productID=' + productID + '&branch=' + branch + '&params=unexpired,noclosed&skipParent=true');
    if(branchIndex > 0)
    {
        var $planIdBox = $('.addBranchesBox'+ branchIndex +' #planIdBox');
    }
    else
    {
        var $planIdBox = $('.switchBranch #planIdBox');
    }

    $.get(planLink, function(data)
    {
        let $picker = $planIdBox.find('.picker-box').zui('picker');
        $picker.render({items: JSON.parse(data)});
        $picker.$.setValue('');
    });
}

function disableSelectedBranches()
{
    /*
     * TODO【twinsstory-分支互斥-对外调用】
     * 改动：将函数暴露到 window，供恢复流程在所有行写入后调用
     * 逻辑：恢复流程需要统一刷新分支互斥状态
     * 影响：仅新增全局入口，现有调用不变
     */

    let selectedVal = [];
    let $pickers    = [];
    $("form [name^='branches']").each(function()
    {
        let $picker = $(this).zui('picker');
        let value   = $picker.$.value;

        $pickers.push($picker);
        if(!selectedVal.includes(value)) selectedVal.push(value);
    })

    $pickers.forEach(function($picker)
    {
        let value   = $picker.$.value;
        let options = $picker.options;
        let items   = [];
        options.items.forEach(function(item)
        {
            item = $.extend({}, item, {disabled: false});
            if(value !== item.value && selectedVal.includes(item.value)) item = $.extend({}, item, {disabled: true});
            items.push(item);
        })
        options.items = items;
        delete options.afterRender;

        $picker.render(options);
    });
}
