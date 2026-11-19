/** 设置模块对应的需求列表 */
function setStories(event)
{
    const moduleInput   = $(event.target);
    const currentRow    = moduleInput.closest('tr');
    const moduleID      = moduleInput.val();
    const zeroTaskStory = $('#zeroTaskStory').hasClass('checked');

    if(currentRow.length == 0) return;

    const renderStories = function(stories)
    {
        const storyPicker = currentRow.find('[name^=story]').zui('picker');
        const storyID     = currentRow.find('[name^=story]').val();

        storyPicker.render({items: stories});
        storyPicker.$.setValue(storyID);
    };

    loadCreateStories(moduleID, zeroTaskStory, renderStories);
}

/**
 * 加载模块对应的需求列表
 * @param moduleID - 模块 ID
 * @param zeroTaskStory - 是否过滤已有任务的需求
 * @param renderStories - 渲染回调
 */
window.loadCreateStories = function(moduleID, zeroTaskStory, renderStories)
{
    if(!window._taskStoryLinkCache) window._taskStoryLinkCache = new Map();

    const cacheKey = `${moduleID}|${zeroTaskStory}`;
    const entry    = window._taskStoryLinkCache.get(cacheKey);
    if(entry !== undefined)
    {
        if(entry.data !== undefined) renderStories(entry.data);
        else entry.pending.push(renderStories);
        return;
    }

    const link     = $.createLink('task', 'ajaxGetStories', `executionID=${executionID}&moduleID=${moduleID}&zeroTaskStory=${zeroTaskStory}`);
    const newEntry = {url: link, data: undefined, pending: [renderStories]};
    window._taskStoryLinkCache.set(cacheKey, newEntry);
    const xhr = $.getJSON(link, function(stories)
    {
        newEntry.data = stories;
        const callbacks = newEntry.pending;
        newEntry.pending = [];
        for(let i = 0; i < callbacks.length; i++) callbacks[i](stories);
    });
    xhr.fail(function() { window._taskStoryLinkCache.delete(cacheKey); });
};

// #region
// 入参：zeroTask（bool，复选框目标状态）、resetStory（bool，是否重置需求）
// 权限：无（页面级状态方法，仅登录态）
// 参照：toggleZeroTaskStory、setStories、loadCachedRequest（module/task/js/common.ui.js）
// 处理流程（伪代码）：
//   更新 #zeroTaskStory 的 checked 类与 checked 属性，写入 zeroTask cookie
//   将所有 autoSaveZeroTaskStory[i] 隐藏字段更新为 1/0
//   遍历需求单元格，按 moduleID + zeroTask 请求需求列表
//   渲染 picker；resetStory 为 true 时 setValue(0)，否则静默保留 storyID
// 边界：无需求行时只更新复选框与隐藏字段；旧缓存无隐藏字段时跳过恢复
// 前端：更新复选框、隐藏字段和需求列表；隐藏字段变化触发自动保存缓存
// #endregion
/**
 * 设置只列零任务研发需求状态
 * @param zeroTask - 是否只列零任务研发需求
 * @param resetStory - 是否重置需求选择
 */
function setZeroTaskStory(zeroTask, resetStory)
{
    // TODO【任务批量创建-筛选状态】实现阶段补全
}

/**
 * Toggle zero task story.
 *
 * @access public
 * @return void
 */
function toggleZeroTaskStory()
{
    /*
     * TODO【任务批量创建-筛选切换到状态设置方法】
     * 改动：将当前内联逻辑改为调用 setZeroTaskStory()，切换时重置需求选择。
     * 逻辑：复选框状态由 setZeroTaskStory() 统一写入隐藏字段并刷新需求列表。
     * 设计（伪代码）：setZeroTaskStory(!$('#zeroTaskStory').hasClass('checked'), true);
     * 影响：仅切换入口；缓存写入由隐藏字段变化触发。
     */
    let $toggle = $('#zeroTaskStory').toggleClass('checked');
    let zeroTask = $toggle.hasClass('checked');
    $.cookie.set('zeroTask', zeroTask, {expires:config.cookieLife, path:config.webRoot});

    $('td[data-name="story"]').each(function()
    {
        const moduleID     = $(this).closest('tr').find('input[name^=module]').val();
        const getStoryLink = $.createLink('task', 'ajaxGetStories', 'executionID=' + executionID + '&moduleID=' + moduleID + '&zeroTaskStory=' + zeroTask);
        const $storyTd     = $(this);
        loadCachedRequest(getStoryLink, function(stories)
        {
            const $storyPicker = $storyTd.find('[name^=story]').zui('picker');
            $storyPicker.render({items: stories});
            $storyPicker.$.setValue(0);
        });
    });
}

/** 设置需求关联的模块与预览信息 */
function setStoryRelated(event)
{
    const storyInput = $(event.target).closest('td').find('input[name^=story]');
    const currentRow = $(event.target).closest('tr');
    const storyID    = storyInput.val();

    const storyEstimate = currentRow.find('.form-batch-input[data-name="storyEstimate"]');
    const storyPri      = currentRow.find('.form-batch-input[data-name="storyPri"]');
    const storyDesc     = currentRow.find('.form-batch-input[data-name="storyDesc"]');
    const moduleInput   = currentRow.find('input[name^="module"]');
    const previewBtn    = currentRow.find('td[data-name="preview"] button');

    if(!(storyID > 0))
    {
        storyEstimate.val('');
        storyPri.val(3);
        storyDesc.val('');

        previewBtn.addClass('disabled');
        previewBtn.prop('disabled', true);
        previewBtn.css('pointer-events', 'none');
        previewBtn.attr('data-url', '#');
        return;
    }

    const renderInfo = function(data)
    {
        const storyInfo = data['storyInfo'];

        moduleInput.zui('picker').$.setValue(parseInt(storyInfo.moduleID), true);
        storyEstimate.val(storyInfo.estimate);
        storyPri.val(storyInfo.pri);
        storyDesc.val(storyInfo.spec);

        previewBtn.removeClass('disabled');
        previewBtn.prop('disabled', false);
        previewBtn.css('pointer-events', 'auto');
        previewBtn.attr('data-url', $.createLink('story', 'view', `storyID=${storyID}`));
    };

    if(!window._taskStoryInfoCache) window._taskStoryInfoCache = new Map();

    const entry = window._taskStoryInfoCache.get(storyID);
    if(entry !== undefined)
    {
        if(entry.data !== undefined) renderInfo(entry.data);
        else entry.pending.push(renderInfo);
        return;
    }

    const link     = $.createLink('story', 'ajaxGetInfo', `storyID=${storyID}&pageType=batch`);
    const newEntry = {url: link, data: undefined, pending: [renderInfo]};
    window._taskStoryInfoCache.set(storyID, newEntry);
    const xhr = $.getJSON(link, function(data)
    {
        newEntry.data = data;
        const callbacks = newEntry.pending;
        newEntry.pending = [];
        for(let i = 0; i < callbacks.length; i++) callbacks[i](data);
    });
    xhr.fail(function() { window._taskStoryInfoCache.delete(storyID); });
}

/**
 * Copy story title as task title.
 *
 * @access public
 * @return void
 */
function copyStoryTitle(event)
{
    const $currentRow    = $(event.target).closest('tr');
    const $story         = $currentRow.find('td[data-name="story"]');
    const $storyEstimate = $currentRow.find('.form-batch-input[data-name="storyEstimate"]');
    const $storyPri      = $currentRow.find('.form-batch-input[data-name="storyPri"]');
    const $storyDesc     = $currentRow.find('.form-batch-input[data-name="storyDesc"]');
    let   storyTitle     = $story.find('.picker-single-selection').text();

    startPosition = storyTitle.indexOf(':') + 1;
    endPosition   = storyTitle.lastIndexOf('[');
    if(endPosition < 0) endPosition = storyTitle.lastIndexOf('(');

    $currentRow.find('.form-batch-input[data-name="name"]').val(storyTitle.substr(startPosition, endPosition - startPosition));
    const $estimateInput = $currentRow.find('[data-name="estimate"] input.effort-input-value');
    if($estimateInput.length && typeof setEffortInputValue === 'function') setEffortInputValue($estimateInput, $storyEstimate.val());
    else $currentRow.find('.form-batch-input[data-name="estimate"]').val($storyEstimate.val());
    $currentRow.find('input[name^="pri"]').zui('pripicker').$.setValue($storyPri.val() ? $storyPri.val() : 0);
    $currentRow.find('.form-batch-input[data-name="desc"]').val(($storyDesc.val()).replace(/<[^>]+>/g,'').replace(/(\n)+\n/g, "\n").replace(/^\n/g, '').replace(/\t/g, ''));
}

/**
 * Load lanes.
 *
 * @access public
 * @return void
 */
function loadLanes(event)
{
    const regionID    = $(event.target).val();
    const $currentRow = $(event.target).closest('tr');
    const laneLink    = $.createLink('kanban', 'ajaxGetLanes', 'regionID=' + regionID + '&type=task&field=lanes&pageType=batch');
    let $row = $currentRow;
    while($row.length)
    {
        const $lanePicker = $row.find('[name^=lane]').zui('picker');
        loadCachedRequest(laneLink, function(lanes)
        {
            $lanePicker.render({items: lanes})
            $lanePicker.$.setValue(lanes[0].value);
        });

        $row = $row.next('tr');
        if(!$row.find('td[data-name="region"][data-ditto="on"]').length) break;
    }
}

$(document).off('change', '#formSettingBtn input[value=story]').on('change', '#formSettingBtn input[value=story]', function()
{
    const checked = $('#formSettingBtn input[value=story]').prop('checked');
    $('#formSettingBtn input[value=preview], #formSettingBtn input[value=copyStory]').prop('checked', checked);
})

function checkBatchEstStartedAndDeadline(event)
{
    if(taskDateLimit != 'limit') return;

    const $currentRow = $(event.target).closest('tr');
    const field       = $(event.target).closest('.form-batch-control').data('name');
    const estStarted  = $currentRow.find('[name^=estStarted]').val();
    const deadline    = $currentRow.find('[name^=deadline]').val();
    const level       = $currentRow.attr('data-level');

    let $nextRow = $currentRow.next();
    while($nextRow.length)
    {
        let nextLevel = $nextRow.attr('data-level');
        if(nextLevel <= level) break;

        if(field == 'estStarted') $nextRow.find('td[data-name=estStarted]').find('[id^=estStarted]').zui('datepicker').render({disabled: estStarted == ''});
        if(field == 'deadline') $nextRow.find('td[data-name=deadline]').find('[id^=deadline]').zui('datepicker').render({disabled: deadline == ''});

        $nextRow = $nextRow.next();
    }

    if($currentRow.find('td[data-name=name]').find('input[name^=name]').val() == '') return;

    const $estStartedTd = $currentRow.find('td[data-name=estStarted]');
    $estStartedTd.find('.date-tip').remove();
    if(field == 'estStarted' && estStarted.length > 0 && parentEstStarted.length > 0 && estStarted < parentEstStarted)
    {
        let $datetip = $('<div class="date-tip"></div>');
        $datetip.append('<div class="form-tip text-danger">' + overParentEstStartedLang + '</div>');
        $datetip.off('click', '.ignore-date').on('click', '.ignore-date', function(e){ignoreTip(e)});
        $estStartedTd.append($datetip);
    }

    const $deadlineTd = $currentRow.find('td[data-name=deadline]');
    $deadlineTd.find('.date-tip').remove();
    if(field == 'deadline' && deadline.length > 0 && parentDeadline.length > 0 && deadline > parentDeadline)
    {
        let $datetip = $('<div class="date-tip"></div>');
        $datetip.append('<div class="form-tip text-danger">' + overParentDeadlineLang + '</div>');
        $datetip.off('click', '.ignore-date').on('click', '.ignore-date', function(e){ignoreTip(e)});
        $deadlineTd.append($datetip);
    }
}

window.handleClickBatchFormAction = function(action, $row, rowIndex)
{
    if(action !== 'addSub' && action !== 'addSibling') return;

    if(!this.nestedLevelMap) this.nestedLevelMap = {};
    const level   = this.nestedLevelMap[$row.attr('data-gid')] || 0;
    const nextGid = this._idSeed++;
    this.nestedLevelMap[nextGid] = action === 'addSub' ? level + 1 : level;
    $row.find('input[data-name="estimate"]').prop('readonly', true); // 如果有子任务，不允许修改预计工时
    $row.find('input[data-name="isParent"]').val('1'); // 如果有子任务，该任务为父任务

    const nextLevel = level + 1;
    while(true)
    {
        $nextRow = $row.next();
        if($nextRow.length == 0 || $nextRow.attr('data-level') < nextLevel)
        {
            rowIndex = $nextRow.length == 0 ? $row.index() : $nextRow.index() - 1;
            break;
        }

        $row = $nextRow;
    }
    this.addRow(rowIndex, nextGid);
};

window.handleRenderRow = function($row, index)
{
    window._taskBatchForm = this;

    /*
     * TODO【任务批量创建-新增行同步筛选状态】
     * 改动：行渲染时把隐藏字段 autoSaveZeroTaskStory 同步为当前复选框状态。
     * 逻辑：新增行默认值为 0，需要继承当前筛选状态，避免缓存行间不一致。
     * 设计（伪代码）：
     *   const zeroTaskStoryState = $('#zeroTaskStory').hasClass('checked') ? '1' : '0';
     *   $row.find('input[name^="autoSaveZeroTaskStory"]').val(zeroTaskStoryState);
     * 影响：新增行、缓存采集、恢复时的行状态一致性。
     */
    if(!this.nestedLevelMap) this.nestedLevelMap = {};

    /* 上一行： */
    const $prevRow = $row.prev();

    /* 添加序号。 */
    const $nameTd = $row.find('td[data-name="name"]');
    if($nameTd.find('.input-group').length == 0)
    {
        $nameTd.find('.input-control').wrap('<div class="input-group"></div>');
        $nameTd.find('.input-group').prepend('<div class="input-group-addon max-w-100px"></div>');
    }

    /* 从行中查找层级文本展示元素： */
    const nestedTextSelector = 'td[data-name="name"] .input-group-addon';

    /* 获取当前行的层级，下面可能会根据上一行层级修改当前行层级： */
    let level = this.nestedLevelMap[$row.attr('data-gid')] || 0;

    /* 当前行层级信息文本： */
    let text  = '1';

    /* 处理有上一行的情况： */
    if($prevRow.length)
    {
        /* 根据上一行层级，重新计算当前行层级：  */
        const prevLevel = +$prevRow.attr('data-level') || 0;
        if(prevLevel < level) level = prevLevel + 1;

        /* 根据上一行的层级文本，生成当前行的层级文本： */
        const prevText = $prevRow.find(nestedTextSelector).text();
        const parts    = prevText.split('.');
        if(prevLevel === level) parts[level] = +parts[level] + 1;
        else if(prevLevel > level)
        {
            parts.length = level + 1;
            parts[level] = +parts[level] + 1;
        }
        else parts[level] = 1;
        text = parts.join('.');
    }
    else
    {
        /* 如果没有上一行，当前行层级为 0： */
        level = 0;
    }

    /* 存储当前行层级信息： */
    this.nestedLevelMap[$row.attr('data-gid')] = level;
    $row.attr('data-level', level);

    /* 创建隐藏表单域用于向服务器提交当前行层级信息。 */
    $row.find(nestedTextSelector).attr('title', text).text(text).append(`<input type="hidden" data-name="level" name="level[${index + 1}]" value="${level}">`);
    $row.find('.form-batch-col-actions').addClass('is-pinned');
    if($prevRow.length && $prevRow.attr('data-level') >= level)
    {
        $prevRow.find('input[data-name="estimate"]').prop('readonly', false); // 如果没有子任务，重置预计字段的可编辑状态。
        $prevRow.find('input[data-name="isParent"]').val('0'); // 如果没有子任务，该任务不是父任务
    }
    if(edition == 'open' && (level > 0 || parentID)) $row.find('button[data-type=addSub]').attr('disabled', 'disabled');

    /* 复制上一行的人员下拉。*/
    $row.find('[data-name=assignedTo]').find('.picker-box').on('inited', function(e, info)
    {
        const $assignedTo    = info[0];
        const $preAssignedTo = $prevRow.find('input[name^=assignedTo]').zui('picker');
        if($preAssignedTo != undefined) $assignedTo.render({items: $preAssignedTo.options.items});
    })

    if(taskDateLimit == 'limit')
    {
        let disabledStarted  = false;
        let disabledDeadline = false;
        if(parentID)
        {
            disabledStarted  = parentEstStarted == '';
            disabledDeadline = parentDeadline == '';
        }
        else if(parentID == 0 && level > 0)
        {
            const $prevLevelRow      = $row.prevAll('tr[data-level="' + (level - 1) + '"]').first();
            const $prevLevelStarted  = $prevLevelRow.find('td[data-name=estStarted]').find('input[name^=estStarted]');
            const $prevLevelDeadline = $prevLevelRow.find('td[data-name=deadline]').find('input[name^=deadline]');
            disabledStarted  = $prevLevelStarted.val() == ''  || $prevLevelStarted.prop('disabled');
            disabledDeadline = $prevLevelDeadline.val() == '' || $prevLevelDeadline.prop('disabled');
        }
        $row.find('td[data-name=estStarted]').find('[id^=estStarted]').on('inited', function(e, info) { info[0].render({disabled: disabledStarted}); })
        $row.find('td[data-name=deadline]').find('[id^=deadline]').on('inited', function(e, info) { info[0].render({disabled: disabledDeadline}); })
    }
};

/**
 * 自动缓存恢复后重建任务层级
 * @param formData - 缓存的表单数据
 */
window.afterFormRestore = function(formData)
{
    const batchForm = window._taskBatchForm;
    if(!batchForm || !Array.isArray(formData)) return;

    if(!batchForm.nestedLevelMap) batchForm.nestedLevelMap = {};

    const rows = batchForm.$element.find('.form-batch-table tbody tr');
    rows.each(function()
    {
        const row   = $(this);
        const level = parseInt(row.find('input[data-name="level"]').val(), 10);
        if(!isNaN(level)) batchForm.nestedLevelMap[row.attr('data-gid')] = level;
    });

    rows.each(function(index)
    {
        window.handleRenderRow.call(batchForm, $(this), index);
    });

    rows.each(function()
    {
        const row       = $(this);
        const level     = +row.attr('data-level') || 0;
        const nextRow   = row.next('tr');
        const nextLevel = nextRow.length ? +nextRow.attr('data-level') || 0 : -1;
        const isParent  = nextLevel > level;

        row.find('input[data-name="estimate"]').prop('readonly', isParent);
        row.find('input[data-name="isParent"]').val(isParent ? '1' : '0');
    });

    /*
     * TODO【任务批量创建-恢复筛选状态】
     * 改动：恢复缓存后读取行数据中的 autoSaveZeroTaskStory，更新复选框并刷新需求列表。
     * 逻辑：仅新缓存包含该字段；旧缓存不处理，保持原恢复行为。
     * 设计（伪代码）：
     *   const firstRow = formData[0];
     *   if(firstRow && firstRow.autoSaveZeroTaskStory !== undefined)
     *   {
     *       setZeroTaskStory(firstRow.autoSaveZeroTaskStory === '1', false);
     *   }
     * 影响：复选框状态、隐藏字段、需求列表请求；需求值按缓存保留。
     */
};

$(function()
{
    if(taskHasConsumed) zui.Modal.alert({message: langAddChildTask, closeBtn: false});
})
