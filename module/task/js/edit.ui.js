
/**
 * Create the execution change handler.
 *
 * @param  int    $confirmedID
 * @access public
 * @return function
 */
const createLoadAll = function(confirmedID)
{
    const loadExecutionData = function(executionID)
    {
        confirmedID = executionID;
        loadModuleMenu(executionID);
        loadExecutionStories(executionID);
        loadExecutionMembers(executionID);
        loadExecutionParentTasks(executionID);
    };

    const rollbackExecution = function()
    {
        $('[name=execution]').zui('picker').$.setValue(confirmedID);
    };

    return function()
    {
        const executionID = $('[name=execution]').zui('picker').$.state.value;
        if(String(executionID) === String(confirmedID)) return;

        zui.Modal.confirm(confirmChangeExecution).then((res) => {
            if(!res) return rollbackExecution();
            return loadExecutionData(executionID);
        });
    };
};
window.loadAll = createLoadAll(oldExecutionID);

/**
 * Load module of the execution.
 *
 * @param  int    $executionID
 * @access public
 * @return void
 */
function loadModuleMenu(executionID)
{
    const oldModuleID = $('[name=module]').val();
    const extra       = $('#showAllModule').is(':checked') ? 'allModule' : '';
    const link        = $.createLink('tree', 'ajaxGetOptionMenu', 'rootID=' + executionID + '&viewtype=task&branch=0&rootModuleID=0&returnType=items&fieldID=&extra=' + extra);
    $.getJSON(link, function(moduleItems)
    {
        let $modulePicker = $('[name=module]').zui('picker');
        $modulePicker.render({items: moduleItems});
        $modulePicker.$.setValue(oldModuleID);
    });
}

/**
 * 加载执行的父任务候选列表。
 * Load parent tasks of the execution.
 *
 * @param  int    $executionID
 * @access public
 * @return void
 */
function loadExecutionParentTasks(executionID)
{
    const $parent = $('[name=parent]').zui('picker');
    $parent.render({items: []});
    $parent.$.setValue('');
    window.getParentEstStartedAndDeadline();

    const link = $.createLink('task', 'ajaxGetParentTasks', 'executionID=' + executionID + '&taskID=' + taskID);
    $.getJSON(link, function(parentItems)
    {
        if(String(executionID) !== String($('[name=execution]').val())) return;
        if(!Array.isArray(parentItems))
        {
            if(parentItems && parentItems.result === 'fail') zui.Modal.alert(parentItems.message);
            return;
        }
        $parent.render({items: parentItems});
    }).fail(function(error)
    {
        if(String(executionID) !== String($('[name=execution]').val())) return;
        zui.Modal.alert(error.message);
    });
}

/**
 * Load stories of the execution.
 *
 * @param  int    $executionID
 * @access public
 * @return void
 */
function loadExecutionStories(executionID, moduleID)
{
    if(typeof(moduleID) == 'undefined') moduleID = 0;
    const link = $.createLink('story', 'ajaxGetExecutionStories', 'executionID=' + executionID + '&productID=0&branch=0&moduleID=' + moduleID);
    $.getJSON(link, function(storyItems)
    {
        let $storyPicker = $('[name=story]').zui('picker');
        $storyPicker.render({items: storyItems});
        $storyPicker.$.setValue(oldStoryID);
    });
}

// #region
// 入参：executionID（int，执行 ID，来自编辑页 [name=execution] 的当前值）
// 权限：无（仅生成前端链接；是否展示由服务端 hasPriv 计算出的 manageLinkList 是否为空决定）
// 参照：module/task/js/batchedit.ui.js 的 renderRowData() 中拼装 pickerToolbar 的逻辑
// 处理流程（伪代码）：
//   if(!manageLinkList) return ''
//   link = executionMultiple ? manageLinkList.execution.replace('{executionID}', executionID)
//                            : manageLinkList.project.replace('{projectID}', projectID)
//   return link ? [{'className': 'text-primary manageTeamBtn', 'key': 'manageTeam', 'text': manageTeamMemberText, 'icon': 'plus-solid-circle', 'url': link, 'data-toggle': 'modal', 'data-size': 'lg', 'data-dismiss': 'pick'}] : ''
// 边界：manageLinkList 为空、模板为空，或未启用迭代且 projectID 为空 -> 返回 ''（不展示维护团队成员按钮）
// 前端：返回值直接传给 picker.render({toolbar: ...})；空字符串表示清除工具栏
// #endregion
/**
 * 获取指派给下拉中“维护团队成员”工具栏项。
 * Get the manage team toolbar item for the assignedTo picker.
 *
 * @param  int    executionID
 * @access public
 * @return array|string
 */
function getManageTeamToolbar(executionID)
{
    if(!manageLinkList) return '';

    let link = '';
    if(executionMultiple)
    {
        link = manageLinkList.execution.replace('{executionID}', executionID);
    }
    else
    {
        if(!projectID) return '';
        link = manageLinkList.project.replace('{projectID}', projectID);
    }
    if(!link) return '';

    return [{'className': 'text-primary manageTeamBtn', 'key': 'manageTeam', 'text': manageTeamMemberText, 'icon': 'plus-solid-circle', 'url': link, 'data-toggle': 'modal', 'data-size': 'lg', 'data-dismiss': 'pick'}];
}

/**
 * Load team members of the execution.
 *
 * @param  int    $executionID
 * @access public
 * @return void
 */
function loadExecutionMembers(executionID)
{
    /* 如果任务状态是已关闭，不更新指派给字段。 */
    if($('input[name="status"]').val() === 'closed') return false;

    const toolbar = getManageTeamToolbar(executionID);
    const link    = $.createLink('execution', 'ajaxGetMembers', 'executionID=' + executionID);
    $.getJSON(link, function(assignedToItems)
    {
        let $assignedToPicker = $('[name=assignedTo]').zui('picker');
        $assignedToPicker.render({items: assignedToItems, toolbar: toolbar});
        $assignedToPicker.$.setValue(oldAssignedTo);
    });

    $('#teamTable').find('.taskAssignedToBox').each(function()
    {
        const picker = $(this).zui('picker');
        if(picker) picker.render({toolbar: toolbar});
    });
}

window.loadAllModule = function()
{
    const executionID = $('[name=execution]').val();
    const oldModuleID = $('[name=module]').val();
    const extra       = $('#showAllModule').is(':checked') ? 'allModule' : '';
    const link        = $.createLink('tree', 'ajaxGetOptionMenu', 'rootID=' + executionID + '&viewtype=task&branch=0&rootModuleID=0&returnType=items&fieldID=&extra=' + extra);
    $.getJSON(link, function(moduleItems)
    {
        let $modulePicker = $('[name=module]').zui('picker');
        $modulePicker.render({items: moduleItems});
        $modulePicker.$.setValue(oldModuleID);
    });
}

window.changeMode = function()
{
    const mode = $('[name=mode]').val();
    if(mode != 'single')
    {
        if(mode != 'multi')
        {
            $('[name=assignedTo]').picker({disabled: true});
        }
        else
        {
            $('[name=assignedTo]').picker({disabled: false});
        }

        $('.team-group').removeClass('hidden');
        $('[name=estimate]').attr('readonly', 'readonly')
            .closest('.effort-input')
            .find('.effort-input-days, .effort-input-hours')
            .attr('readonly', 'readonly');
        $('[name=left]').attr('readonly', 'readonly')
            .closest('.effort-input')
            .find('.effort-input-days, .effort-input-hours')
            .attr('readonly', 'readonly');
        $('[name=parent]').zui('picker').$.setValue('');
        $('[name=parent]').zui('picker').render({disabled: true});
    }
    else
    {
        $('[name=parent]').zui('picker').render({disabled: false});
        $('[name=assignedTo]').picker({disabled: false});
        $('.team-group').addClass('hidden');
        $('[name=estimate]').removeAttr('readonly')
            .closest('.effort-input')
            .find('.effort-input-days, .effort-input-hours')
            .removeAttr('readonly');
        $('[name=left]').removeAttr('readonly')
            .closest('.effort-input')
            .find('.effort-input-days, .effort-input-hours')
            .removeAttr('readonly');
    }
}


window.saveTeam = function()
{
    let team          = [];
    let totalEstimate = 0;
    let totalConsumed = 0;
    let totalLeft     = 0;
    let error         = false;
    $('#teamTable').find('.picker-box').each(function()
    {
        if(!$(this).find('[name^=team]').val()) return;

        let realname = $(this).find('.picker-single-selection').text();
        let account  = $(this).find('[name^=team]').val();

        if(!team.includes(account)) team.push(account);

        let $tr = $(this).closest('tr');

        let estimate = parseFloat($tr.find('[name^=teamEstimate]').val());
        if(!isNaN(estimate)) totalEstimate += estimate;
        if(isNaN(estimate) || estimate <= 0)
        {
            zui.Modal.alert(realname + ' ' + estimateNotEmpty);
            error = true;
            return false;
        }

        let consumed = parseFloat($tr.find('[name^=teamConsumed]').val());
        if(!isNaN(consumed)) totalConsumed += consumed;

        let $left = $tr.find('[name^=teamLeft]');
        let left  = parseFloat($left.val());
        if(!isNaN(left)) totalLeft += left;
        if($left.length > 0 && !$left.prop('readonly') && (isNaN(left) || left <= 0) && team.length > 0)
        {
              zui.Modal.alert(realname + ' ' + leftNotEmpty);
              error = true;
              return false;
        }

        if(estimate == 0 || isNaN(estimate))
        {
            $(this).val('');
            zui.Modal.alert(estimateNotEmpty);
            error = true;
            return false;
        }
    })

    if(error) return false;

    if(team.length < 2)
    {
        zui.Modal.alert(teamMemberError);
        return false;
    }

    if(totalLeft == 0 && (taskStatus == 'doing' || taskStatus == 'pause'))
    {
        if(confirm(confirmRecord))
        {
            const statusPicker = $('input[name="status"]').closest('.picker').zui('picker');
            statusPicker.$.setValue('done');
        }
        else
        {
            return false;
        }
    }

    const estimateInput = $('[name=estimate]');
    const leftInput     = $('[name=left]');
    const estimateBox   = estimateInput.closest('.effort-input');
    const estimateValue = estimateBox.find('input.effort-input-value');
    if(typeof setEffortInputValue === 'function' && estimateValue.length)
    {
        setEffortInputValue(estimateValue[0], totalEstimate);
        const leftValue = leftInput.closest('.effort-input').find('input.effort-input-value');
        if(leftValue.length) setEffortInputValue(leftValue[0], totalLeft);
        else leftInput.val(totalLeft);

        const effortMode = estimateBox.data('mode');
        const workhours  = estimateBox.data('workhours');
        let consumedText = totalConsumed;
        if(typeof formatEffortSplit === 'function')
        {
            consumedText = formatEffortSplit(totalConsumed, effortMode, workhours);
        }
        $('#consumedSpan').html(consumedText);
    }
    else
    {
        estimateInput.val(totalEstimate);
        leftInput.val(totalLeft);
        $('#consumedSpan').html(totalConsumed);
    }
    updateAssignedTo();

    zui.Modal.hide();
    return false;
}

/**
 * Update assignedTo.
 *
 * @access public
 * @return void
 */
function updateAssignedTo()
{
    var users      = [];
    var mode       = $('[name="mode"]').val();
    var assignedTo = $('[name="assignedTo"]').val();
    if(mode != 'single')
    {
        var isTeamMember = false;
        $('#teamTable').find('.picker-box').each(function()
        {
            let realname = $(this).find('.picker-single-selection').text();

            if(realname == '') return;

            let account = $(this).find('[name^=team]').val();
            if(account == currentUser) isTeamMember = true;

            users.push({'text': realname, 'value': account});
        });
    }
    else
    {
        for(key in members)
        {
            users.push({'text': members[key], 'value': key});
        }
    }

    /* 串行多人任务取第一个人作为指派人. */
    if(mode == 'linear' && $('#teamTable tr.member-doing').length == 0 && $('#teamTable tr.member-wait').length >= 1) assignedTo = $('#teamTable tr.member-wait').first().find('[name^=team]').first().val();

    const disabled = !(mode == 'multi' && isTeamMember);
    let $assignedToPicker = $('[name=assignedTo]').zui('picker');
    if($assignedToPicker)
    {
        $assignedToPicker.render({items: users});
        $assignedToPicker.$.setValue(assignedTo);
        $assignedToPicker.render({disabled: disabled});
    }
    else
    {
        $('[name=assignedTo]').val(assignedTo).prop('disabled', disabled);
    }
}

window.renderRowData = function($row, index, row)
{
    $row.addClass('member member-' + (row ? row.memberStatus : 'wait'));
    $row.attr('data-estimate', row ? row.teamEstimate : 0);
    $row.attr('data-consumed', row ? row.teamConsumed : 0);
    $row.attr('data-left',     row ? row.teamLeft : 0);

    if(['pause', 'cancel', 'closed'].includes(taskStatus))
    {
        $row.find('[data-type=add]').addClass('hidden'); // 已暂停、已取消、已关闭的任务不允许添加成员
        $row.find('[data-type=delete]').addClass('hidden'); // 已暂停、已取消、已关闭的任务不允许删除成员
        $row.find('[data-name=team]').find('.picker-box').on('inited', function(e, info)
        {
            info[0].render({disabled: true});
        })
        $row.find('#teamEstimate').attr('readonly', 'readonly');
        $row.find('#teamLeft').attr('readonly', 'readonly');
    }

    /* 复制上一行的人员下拉。*/
    $row.find('[data-name=team]').find('.picker-box').on('inited', function(e, info)
    {
        const $team = info[0];
        const $preTeam = $row.prev().find('input[name^=team]').zui('picker');
        if($preTeam != undefined) $team.render({items: $preTeam.options.items});

        $team.render({toolbar: getManageTeamToolbar($('[name=execution]').val())});
    })

    if(row && row.memberDisabled)
    {
        $row.find('[data-name=team]').find('.picker-box').on('inited', function(e, info)
        {
            const $team = info[0];
            $team.render({disabled: true});
        })

        $row.find('[data-type=delete]').addClass('hidden'); // 已完成的成员不允许删除
    }
    if(row && row.hourDisabled)
    {
        $row.find('[name^=teamEstimate]').attr('readonly', 'readonly');
        $row.find('[name^=teamLeft]').attr('readonly', 'readonly');
    }

    $row.find('[name^=teamConsumed]').attr('readonly', 'readonly');

    const mode = $('[name=mode]').val();
    $row.find('[data-name=id]').addClass('center').html("<span class='team-number'>" + $row.find('[data-name=id]').text() + "</span><i class='icon-angle-down " + (mode == 'linear' ? '' : 'hidden') + "'><i/>");

    setLineIndex();
}

window.loadStories = function()
{
    const executionID = $('[name=execution]').val();
    const storyID     = $('[name=story]').val();
    const moduleID    = $('[name=module]').val();
    const link        = $.createLink('story', 'ajaxGetExecutionStories', 'executionID=' + executionID + '&productID=0&branch=all&moduleID=' + moduleID + '&storyID=' + storyID + '&pageType=&type=full&status=active');
    $.getJSON(link, function(storyItems)
    {
        let $storyPicker = $('[name=story]').zui('picker');
        $storyPicker.render({items: storyItems});
        $storyPicker.$.setValue(storyID);
    });
}

window.setStoryModule = function()
{
    var storyID = $('input[name=story]').val();
    if(storyID)
    {
        var link = $.createLink('story', 'ajaxGetInfo', 'storyID=' + storyID);
        $.getJSON(link, function(storyInfo)
        {
            if(storyInfo) $('input[name=module]').zui('picker').$.setValue(storyInfo.moduleID);
        });
    }
}

window.clickSubmit = async function(e)
{
    if(confirmSyncTip.length == 0 || $('[name=story]').length == 0 || $('[name=story]').val() == '' || $('[name=story]').val() == '0' || $('[name=story]').val() == taskStory) return true;

    await zui.Modal.confirm(confirmSyncTip).then((res) =>
    {
        const $taskForm = $('[formid=taskEditForm' + taskID + ']');

        $taskForm.find('[name=syncChildren]').remove();
        $taskForm.append('<input type="hidden" name="syncChildren" value="' + (res ? '1' : '0') + '" />');
    });
    return true;
};

window.statusChange = function(target)
{
    const status            = $(target).val();
    const $assignedToPicker = $('[name=assignedTo]').zui('picker');

    let hasClosed       = false;
    let assignedToItems = JSON.parse(JSON.stringify($assignedToPicker.options.items));
    if(status == 'closed')
    {
        for(let i = 0; i < assignedToItems.length; i++)
        {
            if(assignedToItems[i].value == 'closed') hasClosed = true;
        }
        if(!hasClosed) assignedToItems.push({key: "closed", keys: "closed c", text : "Closed", value : 'closed'});
        $assignedToPicker.render({items: assignedToItems, disabled: true});
        $assignedToPicker.$.setValue('closed');
    }
    else
    {
        for(let i = 0; i < assignedToItems.length; i++)
        {
            if(assignedToItems[i].value == 'closed')
            {
                assignedToItems.splice(i, 1);

                $assignedToPicker.render({items: assignedToItems, disabled: false});
                $assignedToPicker.$.setValue('');
            }
        }
    }
}

window.loadStories = function()
{
    const executionID = $('[name=execution]').val();
    const storyID     = $('[name=story]').val();
    const moduleID    = $('[name=module]').val();
    const link        = $.createLink('story', 'ajaxGetExecutionStories', 'executionID=' + executionID + '&productID=0&branch=all&moduleID=' + moduleID + '&storyID=' + storyID + '&pageType=&type=full&status=active');
    $.getJSON(link, function(storyItems)
    {
        let $storyPicker = $('[name=story]').zui('picker');
        $storyPicker.render({items: storyItems});
        $storyPicker.$.setValue(storyID);
    });
}

window.setStoryModule = function()
{
    var storyID = $('input[name=story]').val();
    if(storyID)
    {
        var link = $.createLink('story', 'ajaxGetInfo', 'storyID=' + storyID);
        $.getJSON(link, function(storyInfo)
        {
            if(storyInfo) $('input[name=module]').zui('picker').$.setValue(storyInfo.moduleID);
        });
    }
}

getParentEstStartedAndDeadline = function()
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

        window.checkEstStartedAndDeadline({target: $('[name=estStarted]')});
        window.checkEstStartedAndDeadline({target: $('[name=deadline]')});
    });
}

function checkEstStartedAndDeadline(event)
{
    if(taskDateLimit != 'limit') return;

    const $form       = $(event.target).closest('form');
    const field       = $(event.target).attr('name')
    const $estStarted = $form.find('[name=estStarted]');
    const estStarted  = $estStarted.val();
    const $deadline   = $form.find('[name=deadline]');
    const deadline    = $deadline.val();
    const hasParent   = $('[name=parent]').val() != '';

    const $estStartedDiv = $estStarted.closest('.form-group');
    if(field == 'estStarted' && estStarted.length > 0)
    {
        $estStartedDiv.find('#estStartedTip').remove();
        let $datetip = $('<div class="form-tip text-danger" id="estStartedTip"></div>');
        if(hasParent && parentEstStarted.length > 0 && estStarted < parentEstStarted) $datetip.append('<div>' + overParentEstStartedLang + '</div>');

        if(childDateLimit['estStarted'].length > 0 && estStarted > childDateLimit['estStarted'])
        {
            $datetip.append('<div class="form-tip text-warning">' + overChildEstStartedLang + '<span class="ignore-date ignore-child underline">' + ignoreLang + '</span></div>');
            $datetip.off('click', '.ignore-child').on('click', '.ignore-child', function (e) { ignoreTip(e) });
        }
        $estStartedDiv.append($datetip);
    }

    const $deadlineDiv = $deadline.closest('.form-group');
    if(field == 'deadline' && deadline.length > 0)
    {
        $deadlineDiv.find('#deadlineTip').remove();
        let $datetip = $('<div class="form-tip text-danger" id="deadlineTip"></div>');
        if(hasParent && parentDeadline.length > 0 && deadline > parentDeadline) $datetip.append('<div>' + overParentDeadlineLang + '</div>');

        if(childDateLimit['deadline'].length > 0 && deadline < childDateLimit['deadline'])
        {
            $datetip.append('<div class="form-tip text-warning">' + overChildDeadlineLang + '<span class="ignore-date ignore-child underline">' + ignoreLang + '</span></div>');
            $datetip.off('click', '.ignore-child').on('click', '.ignore-child', function (e) { ignoreTip(e) });
        }
        $deadlineDiv.append($datetip);
    }

    if(hasParent)
    {
        let $estStartedPicker = $estStarted.zui('datePicker');
        let $deadlinePicker   = $deadline.zui('datePicker');
        $estStartedPicker.render({disabled: parentEstStarted == ''});
        $deadlinePicker.render({disabled: parentDeadline == ''});
        if(parentEstStarted == '') $estStartedPicker.$.setValue('');
        if(parentDeadline == '') $deadlinePicker.$.setValue('');
    }
}

/**
 * 自动保存恢复后重新应用页面表单联动
 * @param formData - 缓存的表单数据
 */
window.afterFormRestore = function(formData)
{
    if(!formData) return;

    const assignedTo = formData.assignedTo;
    if(assignedTo)
    {
        const picker = $('[name=assignedTo]').closest('.picker-box').zui('picker');
        if(picker) picker.$.setValue(assignedTo);
    }

    restoreStoriesLinkage(formData);

    const mode = formData.mode;
    if(!mode) return;

    let totalEstimate = 0;
    let totalConsumed = 0;
    let totalLeft     = 0;
    $('#teamTable').find('.picker-box').each(function()
    {
        if(!$(this).find('[name^=team]').val()) return;

        const row = $(this).closest('tr');
        totalEstimate += parseFloat(row.find('[name^=teamEstimate]').val() || 0);
        totalConsumed += parseFloat(row.find('[name^=teamConsumed]').val() || 0);
        totalLeft     += parseFloat(row.find('[name^=teamLeft]').val() || 0);
    });

    if(totalEstimate > 0 && !$('[name=estimate]').val()) $('[name=estimate]').val(totalEstimate);
    if(totalConsumed > 0 && $('#consumedSpan').length)   $('#consumedSpan').html(totalConsumed);
    if(totalLeft > 0 && !$('[name=left]').val())         $('[name=left]').val(totalLeft);
}

/**
 * 自动保存恢复后重新加载研发需求并回填
 * @param formData - 缓存的表单数据
 */
function restoreStoriesLinkage(formData)
{
    const story = formData && formData.story ? formData.story : '';
    if(!story) return;

    const executionID = formData.execution ? formData.execution : $('[name=execution]').val();
    const moduleID    = formData.module ? formData.module : $('[name=module]').val();
    const params      = [
        `executionID=${executionID}`,
        'productID=0',
        'branch=all',
        `moduleID=${moduleID}`,
        `storyID=${story}`,
        'pageType=',
        'type=full',
        'status=active'
    ].join('&');
    const link = $.createLink('story', 'ajaxGetExecutionStories', params);
    $.getJSON(link, function(storyItems)
    {
        const picker = $('[name=story]').closest('.picker-box').zui('picker');
        if(!picker) return;

        picker.render({items: storyItems});
        picker.$.setValue(story);
    });
}
