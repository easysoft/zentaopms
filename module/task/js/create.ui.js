window.waitDom('#form-task-create [name=story]', function(){setPreview();})
window.waitDom('#form-task-create [name=story]', function(){setStoryRelated();})

/**
 * 自动保存恢复前后，禁用/启用表单字段联动加载。
 */
window.beforeFormRestore = function()
{
    const formGrid = $('.form-grid').zui('FormGrid');
    if(formGrid) formGrid.disableAutoLoad();

    const form = document.getElementById('form-task-create');
    if(form) form.addEventListener('change', blockFormChange, true);
};

/**
 * 表单缓存恢复期间拦截变更事件
 * @param event - 变更事件
 */
function blockFormChange(event)
{
    if(event.isTrusted) return;
    event.stopPropagation();
}

/**
 * 自动保存恢复表单数据后，检查多人任务 UI 状态。
 * Check team UI after form data restore.
 */
window.afterFormRestore = function(formData)
{
    setTimeout(function()
    {
        const formGrid = $('.form-grid').zui('FormGrid');
        if(formGrid) formGrid.enableAutoLoad();

        const form = document.getElementById('form-task-create');
        if(form) form.removeEventListener('change', blockFormChange, true);
    }, 2000);

    /* 恢复任务名称颜色 */
    const color       = formData && formData.color ? formData.color : '';
    const colorPicker = $('[name=color]').closest('[z-use]').zui();
    if(colorPicker && colorPicker.$)
    {
        colorPicker.$.setValue(color);
    }
    $('[name=name]').css('color', color);

    restoreAfterLinkage(formData);
    restoreTypeLinkage(formData);
    restoreTestStoryLinkage(formData);

    if(!formData || formData.multiple !== 'on') return;

    toggleTeam();

    /* 从 picker 配置构建账号→显示名映射 */
    const nameMap = {};
    const pickerData = $('.taskAssignedToBox[zui-create-picker]').first();
    if(pickerData.length)
    {
        try
        {
            const config = JSON.parse(pickerData.attr('zui-create-picker'));
            if(config && config.items)
            {
                config.items.forEach(function(item)
                {
                    if(item.value) nameMap[item.value] = item.text || item.value;
                });
            }
        } catch(e) {}
    }

    /* 从缓存数据收集团队成员，按序号排序 */
    const teamEntries = [];
    let totalEstimate = 0;
    const mode = formData.mode || 'linear';

    for(const key in formData)
    {
        const match = key.match(/^team\[(\d+)\]$/);
        if(match && formData[key])
        {
            teamEntries.push({rowIdx: parseInt(match[1], 10) - 1, account: formData[key]});
        }
    }
    teamEntries.sort(function(a, b){return a.rowIdx - b.rowIdx;});

    if(teamEntries.length < 2) return;

    /* 重建成员标签 */
    let tags = '';
    teamEntries.forEach(function(item)
    {
        const displayName = nameMap[item.account] || item.account;
        tags += '<div class="picker-multi-selection" data-index="' + item.rowIdx + '" data-account="' + item.account + '">'
              + '<span class="text">' + displayName + '</span>'
              + '<div class="picker-deselect-btn btn size-xs ghost"><span class="close"></span></div></div>';

        const estKey = 'teamEstimate[' + (item.rowIdx + 1) + ']';
        const estVal = parseFloat(formData[estKey]);
        if(!isNaN(estVal) && estVal > 0) totalEstimate += estVal;

        if(mode === 'linear') tags += '<i class="icon icon-arrow-right"></i>';
    });
    tags = tags.replace(/<i class="icon icon-arrow-right"><\/i>$/, '');

    $('div.assignedToList').html(tags);
    $('[data-name=estimate] input').val(totalEstimate);
};

/**
 * 恢复「添加之后」的缓存选项
 * @param formData - 缓存的表单数据
 */
function restoreAfterLinkage(formData)
{
    setAfter();

    const after = formData && formData.after ? formData.after : '';
    if(!after) return;

    const afterInput = $(`input[name=after][value="${after}"]`);
    if(!afterInput.length) return;

    afterInput.prop('checked', true);
}

/**
 * 恢复任务类型与指派给的联动
 * @param formData - 缓存的表单数据
 */
function restoreTypeLinkage(formData)
{
    const type = formData && formData.type ? formData.type : '';
    if(type != 'affair') return;

    typeChange();

    const assignedTo = formData && formData['assignedTo[]'] ? formData['assignedTo[]'] : '';
    if(!assignedTo) return;

    const picker = $('#form-task-create [name^=assignedTo]').zui('picker');
    if(picker) picker.$.setValue(assignedTo);
}

/**
 * 恢复「任务类型=测试」时的选择研发需求联动与内嵌批量表单
 * @param formData - 缓存的表单数据
 */
function restoreTestStoryLinkage(formData)
{
    const type = formData && formData.type ? formData.type : '';
    if(type != 'test') return;

    typeChange();

    if(!formData.selectTestStory || formData.selectTestStory != 'on') return;

    const selectTestStory = $('#form-task-create [name=selectTestStory]');
    selectTestStory.prop('checked', true);
    toggleSelectTestStory();

    restoreTestStoryRows(formData);
}

/**
 * 恢复内嵌批量表单中的测试任务行数据
 * @param formData - 缓存的表单数据
 */
function restoreTestStoryRows(formData)
{
    const fieldNames = ['testStory', 'testPri', 'testEstStarted', 'testDeadline', 'testAssignedTo', 'testEstimate'];
    const rowData    = {};

    for(const key in formData)
    {
        const match = key.match(/^(\w+)\[(\d+)\]$/);
        if(!match || fieldNames.indexOf(match[1]) < 0) continue;

        const index = parseInt(match[2], 10);
        if(!rowData[index]) rowData[index] = {};
        rowData[index][match[1]] = formData[key];
    }

    const rows = [];
    for(const index in rowData)
    {
        rows[index - 1] = rowData[index];
    }
    if(rows.length == 0) return;

    window.waitDom('#testStoryBox .form-batch-table .pick', function()
    {
        const batchElement = document.querySelector('#testStoryBox .form-batch');
        const formHelper   = window.zui ? window.zui.zentaoFormHelper : null;
        if(!batchElement || !formHelper) return;

        formHelper(batchElement).fillBatchFormData(rows);
        clearEmptyTestStoryFields(rows);
    });
}

/**
 * 清空内嵌测试任务行中缓存为空的字段
 * @param rows - 测试任务行数据
 */
function clearEmptyTestStoryFields(rows)
{
    rows.forEach(function(row, rowIndex)
    {
        if(!row) return;

        const index = rowIndex + 1;
        if(!row.testStory) clearTestStoryField('testStory', index, 'picker');
        if(!row.testPri) clearTestStoryField('testPri', index, 'priPicker');
        if(!row.testEstStarted) clearTestStoryField('testEstStarted', index, 'datePicker');
        if(!row.testDeadline) clearTestStoryField('testDeadline', index, 'datePicker');
        if(!row.testAssignedTo) clearTestStoryField('testAssignedTo', index, 'picker');
        if(!row.testEstimate) clearTestStoryField('testEstimate', index, 'input');
    });
}

/**
 * 清空内嵌测试任务行中指定的字段
 * @param name - 字段名
 * @param index - 行号
 * @param control - 控件类型
 */
function clearTestStoryField(name, index, control)
{
    const field = document.querySelector(`#testStoryBox [name="${name}[${index}]"]`);
    if(!field) return;

    if(control == 'input')
    {
        $(field).val('');
        return;
    }

    const picker = $(field).zui(control);
    if(picker) picker.$.setValue('');
}

/**
 * 根据多人任务是否勾选展示团队。
 * Show team menu box.
 *
 * @access public
 * @return void
 */
function toggleTeam()
{
    $assignedTo = $('.assignedTo');
    if($('[name^=multiple]').prop('checked'))
    {
        $assignedTo.find('.add-team').removeClass('hidden');
        $assignedTo.find('.picker-box').addClass('hidden');
        $assignedTo.find('.assignedToList').removeClass('hidden');
        $('input[name=estimate]').attr('disabled', true)
            .closest('.effort-input, .effort-input-plain')
            .addClass('disabled')
            .find('.effort-input-days, .effort-input-hours')
            .attr('disabled', true);
        $('[name=parent]').zui('picker').$.setValue('');
        $('[name=parent]').zui('picker').render({disabled: true});
    }
    else
    {
        $assignedTo.find('.add-team').addClass('hidden');
        $assignedTo.find('.picker-box').removeClass('hidden');
        $assignedTo.find('.assignedToList').addClass('hidden');
        $('input[name=estimate]').removeAttr('disabled')
            .closest('.effort-input, .effort-input-plain')
            .removeClass('disabled')
            .find('.effort-input-days, .effort-input-hours')
            .removeAttr('disabled');
        $('[name=parent]').zui('picker').render({disabled: false});
    }
}

/**
 * 根据任务类型设置任务相关字段。
 * Set task-related fields based on the task type.
 *
 * @param  object e
 * @access public
 * @return void
 */
function typeChange()
{
    const result = $('#form-task-create [name=type]').val();

    /* Change assigned person to multiple selection, and hide multiple team box. */
    const $assignedToPicker = $('#form-task-create [name^=assignedTo]').zui('picker');
    if(result == 'affair')
    {
        $('.assignedTo .assignedToList').addClass('hidden');
        $('.assignedTo .add-team').addClass('hidden');
        $('[name=multiple]').prop("checked", false);
        toggleTeam();

        $assignedToPicker.render(assignedToOptions.multiple);

    }
    /* If assigned selection is multiple, remove multiple and hide the selection of select all members. */
    else if($assignedToPicker.options.multiple)
    {
        $assignedToPicker.render(assignedToOptions.single);
        $assignedToPicker.$.setValue('');
    }

    $('#form-task-create [name=multiple]').closest('.checkbox-primary').toggleClass('hidden', result == 'affair');

    /* If the execution has story list, toggle between hiding and displaying the selection of select test story box. */
    const $selectTestStory = $('#form-task-create [name=selectTestStory]');
    const $testStoryBox    = $selectTestStory.closest('.checkbox-primary');
    $selectTestStory.prop('checked', false);
    $testStoryBox.addClass('hidden');
    if(lifetime != 'ops' && attribute != 'review')
    {
        $testStoryBox.toggleClass('hidden', result != 'test');
        toggleSelectTestStory();
    }
}

/**
 * 根据选择研发需求是否勾选切换相关字段的展示与隐藏。
 * Dynamically control whether task fields are hidden based on selection status of selectTestStory.
 *
 * @param  int    executionID
 * @access public
 * @return void
 */
function toggleSelectTestStory()
{
    if(!$('#form-task-create [name=selectTestStory]').hasClass('hidden') && $('#form-task-create [name=selectTestStory]').prop('checked'))
    {
        $('#form-task-create [data-name=module]').addClass('hidden');
        $('#form-task-create [data-name=story]').addClass('hidden');
        $('#form-task-create [data-name=datePlan]').addClass('hidden');
        $('#form-task-create [data-name=estimate]').addClass('hidden');
        $('#form-task-create [data-name=parent]').addClass('hidden');
        $('.panel-actions .btn').attr('disabled', 'disabled');
        if($('[name=parent]').length) $('[name=parent]').zui('picker').$.setValue('');
        $('#form-task-create [data-name=assignedTo]').insertAfter('#form-task-create [data-name=name]');
        $('#form-task-create [name=multiple]').closest('.checkbox-primary').addClass('hidden');
        $('#form-task-create [data-name=name]').removeClass('w-full').addClass('w-1/2');
        $('#form-task-create [data-name=testStoryBox]').removeClass('hidden');

        const currentExecutionID = $('#form-task-create [name=execution]').val();
        loadTarget($.createLink('task', 'ajaxGetTestStories', 'executionID=' + currentExecutionID + '&taskID=' + taskID), '#testStoryBox');

        if($('[data-name=execution]').hasClass('hidden'))
        {
            $('#form-task-create [data-name=name]').removeClass('lite:w-full');
            $('#form-task-create [data-name=pri]').removeClass('w-1/4').addClass('w-1/2 full:w-1/4');
            $('#form-task-create [data-name=assignedTo]').addClass('full:w-1/4');
        }
        else
        {
            $('#form-task-create [data-name=assignedTo]').removeClass('w-1/2').addClass('w-1/4');
        }

        $('#form-task-create [name^=multiple]').prop('checked', false);
        toggleTeam();
    }
    else
    {
        $('.panel-actions .btn').removeAttr('disabled');
        $('#form-task-create [data-name=name]').removeClass('w-1/2').addClass('w-full');
        $('#form-task-create [data-name=module]').removeClass('hidden');
        $('#form-task-create [data-name=story]').removeClass('hidden');
        $('#form-task-create [data-name=datePlan]').removeClass('hidden');
        $('#form-task-create [data-name=estimate]').removeClass('hidden');
        $('#form-task-create [data-name=parent]').removeClass('hidden');
        $('#form-task-create [data-name=assignedTo]').insertBefore('#form-task-create [data-name=name]');
        $('#form-task-create [data-name=testStoryBox]').addClass('hidden');
        if($('#form-task-create [name=type]').val() != 'affair') $('#form-task-create [name=multiple]').closest('.checkbox-primary').removeClass('hidden');

        if($('#form-task-create [data-name=execution]').hasClass('hidden'))
        {
            $('#form-task-create [data-name=name]').addClass('lite:w-full');
            $('#form-task-create [data-name=pri]').addClass('w-1/4').removeClass('w-1/2 full:w-1/4');
            $('#form-task-create [data-name=assignedTo]').removeClass('full:w-1/4');
        }
        else
        {
            $('#form-task-create [data-name=assignedTo]').removeClass('w-1/4').addClass('w-1/2');
        }
    }
}

/**
 * 根据执行ID加载模块、需求和团队成员。
 * Load module, stories and members base on the execution id.
 *
 * @access public
 * @return void
 */
function loadAll()
{
    const executionID = $('input[name=execution]').val();
    const fieldList   = showFields + ',';
    lifetime          = lifetimeList[executionID];
    attribute         = attributeList[executionID];
    /* If the execution doesn't have story list, hide the related fields.*/
    if(lifetime == 'ops' || attribute == 'request' || attribute == 'review')
    {
        $('[data-name=story]').addClass('hidden');

        $("input[name='after'][value='toStoryList']").parent().hide();
        $("input[name='after'][value='continueAdding']").parent().hide();
        $("input[name='after'][value='toTaskList']").prop('checked', true);
    }
    /* If story field is showed, show the story field. */
    else if(fieldList.indexOf('story') >= 0)
    {
        $('[data-name=story]').removeClass('hidden');
        if($('#selectTestStory').prop('checked')) $('#selectTestStory').removeClass('hidden');

        $("input[name='after'][value='toStoryList']").parent().show();
        $("input[name='after'][value='continueAdding']").parent().show();
    }

    /* Load modules, stories and members of the execution. */
    loadModules(executionID);
    loadExecutionStories();
    loadExecutionMembers(executionID);

    $('#selectTestStory').prop('checked', false);
    toggleSelectTestStory(executionID);
}

/**
 * 加载执行的模块。
 * Load modules of the execution.
 *
 * @param  int    $executionID
 * @access public
 * @return void
 */
function loadModules(executionID)
{
    const extra         = $('input[name=isShowAllModule]') ? 'allModule' : '';
    const getModuleLink = $.createLink('tree', 'ajaxGetOptionMenu', 'rootID=' + executionID + '&viewtype=task&branch=0&rootModuleID=0&returnType=items&fieldID=&extra=' + extra);
    $.get(getModuleLink, function(modules)
    {
        if(modules)
        {
            modules = JSON.parse(modules);
            const $modulePicker = $('input[name=module]').zui('picker');
            $modulePicker.render({items: modules});
        }
    });
}

/**
 * 加载执行的需求。
 * Load stories of the execution
 *
 * @access public
 * @return void
 */
window.loadExecutionStories = function()
{
    const storyID      = $('input[name="story"]').val();
    const executionID  = $('input[name="execution"]').length == 0 ? window.executionID : $('input[name="execution"]').val();
    const moduleID     = $('input[name="module"]').val();
    const getStoryLink = $.createLink('story', 'ajaxGetExecutionStories', 'executionID=' + executionID + '&productID=0&branch=all&moduleID=' + moduleID + '&storyID=' + storyID + '&pageType=&type=full&status=active');
    $.get(getStoryLink, function(stories)
    {
        stories = JSON.parse(stories);
        const $storyPicker = $('input[name=story]').zui('picker');
        $storyPicker.render({items: stories});
        $storyPicker.$.setValue(storyID);

        setPreview();

        /* If there is no story option, select will be hidden and text will be displayed; otherwise, the opposite is true */
        if(stories.length)
        {
            $('.setStoryBox').removeClass('hidden');
            $('.empty-story-tip').addClass('hidden');
        }
        else
        {
            $('.setStoryBox').addClass('hidden');
            $('.empty-story-tip').removeClass('hidden');
        }

    });
}

/**
 * 加载执行的团队成员。
 * Load team members of the execution.
 *
 * @param executionID $executionID
 * @access public
 * @return void
 */
function loadExecutionMembers(executionID)
{
    $('#multipleBox').removeAttr('checked');
    $('.team-group,.modeBox').addClass('hidden');

    const getAssignedToLink = $.createLink('execution', 'ajaxGetMembers', 'executionID=' + executionID + '&assignedTo=' + $('#assignedTo').val());
    $.get(getAssignedToLink, function(data)
    {
        if(data)
        {
            data = JSON.parse(data);
            const $assignedToPicker = $('input[name=assignedTo]').zui('picker');
            $assignedToPicker.render({items: data});
        }
    });
}

/**
 * 加载区域对应泳道。
 * Load lanes of the region.
 *
 * @access public
 * @return void
 */
function loadLanes()
{
    const regionID    = $('input[name=region]').val();
    const getLaneLink = $.createLink('kanban', 'ajaxGetLanes', 'regionID=' + regionID + '&type=task&field=lane');
    $.getJSON(getLaneLink, function(data)
    {
        const laneID      = data.items.length > 0 ? data.items[0].value : '';
        const $lanePicker = $('input[name=lane]').zui('picker');
        $lanePicker.$.setValue(laneID);
        $lanePicker.render({items: data.items});
    });
}

/**
 * 根据选择需求设置查看链接和所属模块。
 * Set preview and module of story.
 *
 * @access public
 * @return void
 */
function setStoryRelated()
{
    $('[name=copyButton]').prop('checked', false);
    setPreview();
    setStoryModule();
}

/**
 * 设置需求的查看链接。
 * Set the story priview link.
 *
 * @access public
 * @return void
 */
function setPreview()
{
    let storyID = $("input[name='story']").val() ? $("input[name='story']").val() : 0;
    if(parseFloat(storyID) == 0 || !canViewStory)
    {
        $('#preview').addClass('hidden');
    }
    else
    {
        let storyLink = $.createLink('execution', 'storyView', "storyID=" + storyID);
        let concat    = storyLink.indexOf('?') < 0 ? '?' : '&';

        if(storyLink.indexOf("onlybody=yes") < 0) storyLink = storyLink + concat + 'onlybody=yes';

        $('#preview').removeClass('hidden');
        $('#preview').attr('data-url', storyLink);
        $('#preview').attr('data-size', 'lg');
    }

    setAfter();
}

/**
 * 根据需求设置任务的所属模块。
 * Set the story module.
 *
 * @access public
 * @return void
 */
function setStoryModule()
{
    var storyID = $('input[name=story]').val();
    if(storyID)
    {
        var link = $.createLink('story', 'ajaxGetInfo', 'storyID=' + storyID);
        $.getJSON(link, function(storyInfo)
        {
            if(storyInfo)
            {
                $('input[name=module]').zui('picker').$.setValue(storyInfo.moduleID);

                $('input[name=storyEstimate]').val(storyInfo.estimate);
                $('input[name=storyPri]').val(storyInfo.pri);
                $('input[name=storyDesc]').val(storyInfo.spec);
            }
        });
    }
}

/**
 * 设置保存任务之后的选项。
 * Set after locate.
 *
 * @access public
 * @return void
 */
function setAfter()
{
    if($("input[name=story]").length == 0 || !$("input[name=story]").val() || $("input[name=story]").val() == 0)
    {
        /* If the exeuction doesn't have stories, hide the selections of story. */
        if($('input[value="continueAdding"]').prop('checked'))
        {
            $('input[value="toTaskList"]').prop('checked', true);
        }
        $('input[value="continueAdding"]').attr('disabled', 'disabled');
        $('input[value="toStoryList"]').attr('disabled', 'disabled');
    }
    else
    {
        /* If the exeuction has stories, show the selections of story. */
        if(!toTaskList) $('input[value="continueAdding"]').prop('checked', true);
        $('input[value="continueAdding"]').removeAttr('disabled');
        $('input[value="toStoryList"]').removeAttr('disabled');
    }
}

/**
 * Add a row.
 *
 * @param  object $obj
 * @access public
 * @return void
 */
window.addItem = function(obj)
{
    let $newLine = $(obj).closest('tr').clone();

    /* 将已有需求下拉的最大name属性的值加1赋值给新行. */
    let index = 0;
    $("#testTaskTable [name^='testStory']").each(function()
    {
        let id = $(this).attr('name').replace(/[^\d]/g, '');

        id = parseInt(id);
        id ++;

        index = id > index ? id : index;
    });

    /* 重新初始化新一行的下拉控件. */
    $newLine.find('.c-testStory .form-group-wrapper').attr('id', `testStory${index}`).removeAttr('data-zui-picker').empty();
    $newLine.find('.c-testPri .form-group-wrapper').attr('id', `testPri${index}`).removeAttr('data-zui-picker').empty();
    $newLine.find('.c-testEstStarted .form-group-wrapper').attr('id', `testEstStarted${index}`).removeAttr('data-zui-picker').empty();
    $newLine.find('.c-testDeadline .form-group-wrapper').attr('id', `testDeadline${index}`).removeAttr('data-zui-picker').empty();
    $newLine.find('.c-testAssignedTo .form-group-wrapper').attr('id', `testAssignedTo${index}`).removeAttr('data-zui-picker').empty();
    $newLine.find('.c-estimate input').attr('id', `testEstimate${index}`).attr('name', `testEstimate[${index}]`).val('');

    $(obj).closest('tr').after($newLine);

    let storyOptions  = $(obj).closest('tr').find("[name^='testStory']").zui('picker').options;
    storyOptions.name = `testStory[${index}]`;
    new zui.Picker(`#testStory${index}`, storyOptions);

    let priOptions  = $(obj).closest('tr').find("[name^='testPri']").zui('priPicker').options;
    priOptions.name = `testPri[${index}]`;
    priOptions.defaultValue = '3';
    new zui.PriPicker(`#testPri${index}`, priOptions);

    let estStartedOptions  = $(obj).closest('tr').find("[name^='testEstStarted']").zui('datePicker').options;
    estStartedOptions.name = `testEstStarted[${index}]`;
    estStartedOptions.defaultValue = '';
    new zui.DatePicker(`#testEstStarted${index}`, estStartedOptions);

    let deadlineOptions  = $(obj).closest('tr').find("[name^='testDeadline']").zui('datePicker').options;
    deadlineOptions.name = `testDeadline[${index}]`;
    deadlineOptions.defaultValue = '';
    new zui.DatePicker(`#testDeadline${index}`, deadlineOptions);

    let assignedToOptions  = $(obj).closest('tr').find("[name^='testAssignedTo']").zui('picker').options;
    assignedToOptions.name = `testAssignedTo[${index}]`;
    assignedToOptions.defaultValue = '';
    new zui.Picker(`#testAssignedTo${index}`, assignedToOptions);
}

/**
 * Remove a row.
 *
 * @param  object $obj
 * @access public
 * @return void
 */
window.removeItem = function(obj)
{
    if($('#testStoryBox').find('tbody tr').length == 1) return false;
    $(obj).closest('tr').remove();
}

window.checkTeamMember = function()
{
    $('div.assignedToList').html('');

    let team            = [];
    let totalEstimate   = 0;
    let error           = false;
    let mode            = $('[name="mode"]').val();
    let assignedToList  = '';

    $(this).closest('#teamTable').find('.picker-box').each(function(index)
    {
        if(!$(this).find('[name^=team]').val()) return;

        let realname = $(this).find('.picker-single-selection').text();
        let account  = $(this).find('[name^=team]').val();
        if(!team.includes(realname)) team.push(realname);

        let estimate = parseFloat($(this).closest('tr').find('[name^=teamEstimate]').val());
        if(!isNaN(estimate) && estimate > 0) totalEstimate += estimate;

        if(realname != '' && (isNaN(estimate) || estimate <= 0))
        {
            zui.Modal.alert(realname + ' ' + estimateNotEmpty);
            error = true;
            return false;
        }

        assignedToList += `<div class='picker-multi-selection' data-index=${index} data-account=${account}><span class='text'>${realname}</span><div class="picker-deselect-btn btn size-xs ghost"><span class="close"></span></div></div>`;
        if(mode == 'linear') assignedToList += '<i class="icon icon-arrow-right"></i>';
    })

    if(error) return false;

    if(team.length < 2)
    {
        zui.Modal.alert(teamMemberError);
        return false;
    }
    else
    {
        if(typeof setEffortInputValue === 'function') setEffortInputValue('[name=estimate]', totalEstimate);
        else $('[name=estimate]').val(totalEstimate);
    }

    /* 将选中的团队成员展示在指派给后面. */
    const regex = /<i class="icon icon-arrow-right"><\/i>(?!.*<i class="icon icon-arrow-right"><\/i>)/;
    assignedToList = assignedToList.replace(regex, '');
    $('div.assignedToList').prepend(assignedToList);

    zui.Modal.hide('#modalTeam');
    return false;
};

window.removeTeamMember = function()
{
    /* 团队成员必须大于1人. */
    if($(this).closest('.assignedToList').find('.picker-multi-selection').length == 2)
    {
        zui.Modal.alert(teamMemberError);
        return false;
    }

    /* 去重后查看人数. */
    let accounts = [];
    $(this).closest('.assignedToList').find('.picker-multi-selection').not(this).each(function()
    {
        const account = $(this).data('account');
        if(account) accounts.push(account);
    })

    let uniqueAccounts = [...new Set(accounts)];
    if(uniqueAccounts && uniqueAccounts.length == 1)
    {
        zui.Modal.alert(teamMemberError);
        return false;
    }

    /* 删除人员前后的箭头. */
    if($(this).next('.icon').length)
    {
        $(this).next('.icon').remove();
    }
    else if($(this).prev('.icon').length)
    {
        $(this).prev('.icon').remove();
    }

    $(this).remove();

    /* 删除团队中，已经选中的人. */
    let index = $(this).data('index');
    $('#teamTable tbody').find('tr').eq(index).remove();

    let totalEstimate = 0;

    $('#teamTable').find('[name^=teamEstimate]').each(function(index)
    {
        let estimate = parseFloat($(this).val());
        if(!isNaN(estimate) && estimate > 0) totalEstimate += estimate;
    })

    if(typeof setEffortInputValue === 'function') setEffortInputValue("[name='estimate']", totalEstimate);
    else $("[name='estimate']").val(totalEstimate);

    setLineIndex();
}

window.copyStoryTitle = function(e)
{
    if(!$('[name=story]').val() || $('[name=story]').val() == 0) return;

    let storyTitle = $('[data-name=story] .setStoryBox span.picker-single-selection').text();
    let startPosition = storyTitle.indexOf(':') + 1;
    if (startPosition > 0) {
        let endPosition   = storyTitle.lastIndexOf('(');
        storyTitle = storyTitle.substr(startPosition, endPosition - startPosition);
    }

    if($(e.target).prop('checked'))
    {
        $('[name=name]').val(storyTitle);
        if(typeof setEffortInputValue === 'function') setEffortInputValue('[name=estimate]', $('input[name=storyEstimate]').val());
        else $('[name=estimate]').val($('input[name=storyEstimate]').val());
        $('zen-editor[name=desc]')[0].setHTML($('input[name=storyDesc]').val());
        $('input[name=pri]').zui('pripicker').$.setValue($('input[name=storyPri]').val());
    }
    else
    {
        $('[name=name]').val($('[name=taskName]').val());
        if(typeof setEffortInputValue === 'function') setEffortInputValue('[name=estimate]', $('[name=taskEstimate]').val());
        else $('[name=estimate]').val($('[name=taskEstimate]').val());
        $('input[name=pri]').zui('pripicker').$.setValue(3);
    }
}

window.showAllModule = function(e)
{
    const extra         = $(e.target).prop('checked') ? 'allModule' : '';
    const getModuleLink = $.createLink('tree', 'ajaxGetOptionMenu', "rootID=" + executionID + '&viewType=task&branch=0&rootModuleID=0&returnType=items&fieldID=&extra=' + extra);
    $.getJSON(getModuleLink, function(modules)
    {
        const moduleID      = $('input[name=module]').val();
        const $modulePicker = $('input[name=module]').zui('picker');
        $modulePicker.render({items: modules});
        $modulePicker.$.setValue(moduleID);
    });
}

window.closeModal = function(e)
{
    const $modal = $(e.target).closest('.modal');
    if($modal.length == 0) return;

    const modalID = $modal.attr('id');
    zui.Modal.hide('#' + modalID);
}

window.saveTaskName = function(e)
{
    $('[name=taskName]').val($(e.target).val());
}

window.saveTaskEstimate = function(e)
{
    $('[name=taskEstimate]').val($(e.target).val());
}

window.changeTeamMember = function(e)
{
    $(e.target).closest('td').next().toggleClass('required', $(e.target).val() != '');
}

window.renderRowData = function($row, index, row)
{
    const mode = $('[name=mode]').val();
    $row.find('[data-name=id]').addClass('center').html("<span class='team-number'>" + $row.find('[data-name=id]').text() + "</span><i class='icon-angle-down " + (mode == 'linear' ? '' : 'hidden') + "'><i/>");

    /* 复制上一行的人员下拉。*/
    $row.find('[data-name=team]').find('.picker-box').on('inited', function(e, info)
    {
        const $team = info[0];
        const $preTeam = $row.prev().find('input[name^=team]').zui('picker');
        if($preTeam != undefined) $team.render({items: $preTeam.options.items});
    })
}

parentEstStarted         = '';
parentDeadline           = '';
overParentEstStartedLang = '';
overParentDeadlineLang   = '';
window.getParentEstStartedAndDeadline = function()
{
    const $parent = $('[name=parent]');
    const parent  = $parent.val();
    if(!parent)
    {
        if(taskDateLimit != 'limit') return;

        const $form = $parent.closest('form');
        $form.find('[name=estStarted]').zui('datePicker').render({disabled: false});
        $form.find('[name=deadline]').zui('datePicker').render({disabled: false});
        return;
    }

    const link = $.createLink('task', 'ajaxGetTaskEstStartedAndDeadline', 'taskID=' + parent);
    $.getJSON(link, function(data)
    {
        parentEstStarted         = data.estStarted;
        parentDeadline           = data.deadline;
        overParentEstStartedLang = data.overParentEstStartedLang;
        overParentDeadlineLang   = data.overParentDeadlineLang;

        /* 父任务设置了起止日期时，自动带入父任务的开始时间和截止时间。*/
        const $form = $parent.closest('form');
        if(parentEstStarted.length > 0) $form.find('[name=estStarted]').zui('datePicker').$.setValue(parentEstStarted);
        if(parentDeadline.length > 0)   $form.find('[name=deadline]').zui('datePicker').$.setValue(parentDeadline);

        window.checkEstStartedAndDeadline({target: $('[name=estStarted]')});
        window.checkEstStartedAndDeadline({target: $('[name=deadline]')});
    });
}

window.checkEstStartedAndDeadline = function(event)
{
    if(taskDateLimit != 'limit') return;

    const parent = $('[name=parent]').val();
    if(!parent) return;

    const $form       = $(event.target).closest('form');
    const field       = $(event.target).attr('name')
    const $estStarted = $form.find('[name=estStarted]');
    const estStarted  = $estStarted.val();
    const $deadline   = $form.find('[name=deadline]');
    const deadline    = $deadline.val();

    const $estStartedDiv = $estStarted.closest('.form-group-wrapper');
    if(field == 'estStarted') $estStartedDiv.find('#estStartedTip').remove();
    if(field == 'estStarted' && estStarted.length > 0 && parentEstStarted.length > 0 && estStarted < parentEstStarted)
    {
        let $datetip = $('<div class="form-tip text-danger" id="estStartedTip"></div>');
        $datetip.append('<div>' + overParentEstStartedLang + '</div>');
        $estStartedDiv.append($datetip);
    }

    const $deadlineDiv = $deadline.closest('.form-group-wrapper');
    if(field == 'deadline') $deadlineDiv.find('#deadlineTip').remove();
    if(field == 'deadline' && deadline.length > 0 && parentDeadline.length > 0 && deadline > parentDeadline)
    {
        let $datetip = $('<div class="form-tip text-danger" id="deadlineTip"></div>');
        $datetip.append('<div>' + overParentDeadlineLang + '</div>');
        $deadlineDiv.append($datetip);
    }

    let $estStartedPicker = $estStarted.zui('datePicker');
    let $deadlinePicker   = $deadline.zui('datePicker');
    $estStartedPicker.render({disabled: parentEstStarted == ''});
    $deadlinePicker.render({disabled: parentDeadline == ''});
    if(parentEstStarted == '') $estStartedPicker.$.setValue('');
    if(parentDeadline == '') $deadlinePicker.$.setValue('');
}

window.setFormGridOptions = function(_, options)
{
    const fixFieldOrders = function()
    {
        const afterIndex = this._fields.indexOf('after');
        if(afterIndex < 0) return;
        this._fields = [...this._fields.filter(x => x !== 'after'), 'after'];

        this.sortFields();
        if(this.mode === 'full') this.toggleMode('full', true, true);
    };
    return $.extend(options, {afterInit: fixFieldOrders});
};
