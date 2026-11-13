window.toggleReviewer = function(obj)
{
    const $this     = $(obj);
    const isChecked = $this.prop('checked');

    $reviewer = $('[name^=reviewer]').zui('picker');
    options   = $reviewer.options;
    if(isChecked)
    {
        options.disabled = true;
        $reviewer.render(options);
        $('#reviewerBox').addClass('hidden');
        $('#needNotReview').val(1);
        $('input[name=needNotReview]').val(1);
    }
    else
    {
        options.disabled = false;
        $reviewer.render(options);
        $('#reviewerBox').removeClass('hidden');
        $('#needNotReview').val(0);
        $('input[name=needNotReview]').val(0);
    }
}

window.toggleFeedback = function(obj)
{
    const $this  = $(obj);
    const source = $this.val();
    if(!source) return;
    $('.feedbackBox').toggleClass('hidden', !feedbackSource.includes(source));
}
waitDom('[name=source]', function(){toggleFeedback($('[name=source]'));});

window.loadProduct = function(e)
{
    const $this     = $(e.target);
    const productID = $this.val();
    const $modal    = $this.closest('.modal');
    const inModal   = $modal.length > 0;
    if(inModal)  loadModal($.createLink(storyType, 'create', 'productID=' + productID + '&' + createParams), $modal.attr('id'));
    if(!inModal) loadPage($.createLink(storyType, 'create', 'productID=' + productID + '&' + createParams));
};

window.setLane = function(e)
{
    const regionID = $(e.target).val();
    const laneLink = $.createLink('kanban', 'ajaxGetLanes', 'regionID=' + regionID + '&type=story&field=lane');
    $.getJSON(laneLink, function(data)
    {
        const laneID = data.items.length > 0 ? data.items[0].value : '';
        $('[name=lane]').zui('picker').render(data);
        $('[name=lane]').zui('picker').$.setValue(laneID);
    });
};

let formSettingLabelClicked = false;
$(document).on('click', 'form.form-setting-form .row label.state', function()
{
    if(formSettingLabelClicked) return;
    formSettingLabelClicked = true;

    let text = $(this).find('.text-clip').text();
    $('form.form-setting-form .row label.state').each(function()
    {
        if(text == langSource || text == langSourceNote)
        {
            $this = $(this);
            if(text == langSource     && langSourceNote == $this.find('.text-clip').text()) $this[0].click();
            if(text == langSourceNote && langSource     == $this.find('.text-clip').text()) $this[0].click();
        }
    })
    formSettingLabelClicked = false;
});

window.loadGrade = function(e)
{
    $('[id=syncToChild]').prop('checked', false);

    const parent = e.target.value;
    const link   = $.createLink('story', 'ajaxGetGrade', 'parent=' + parent + '&type=' + storyType);
    $.getJSON(link, function(data)
    {
        const $grade = $('[name=grade]').zui('picker');
        $grade.render({items: data.items});
        $grade.$.setValue(data.default);
    })
}

window.saveTmpInfo = function(e, controlName)
{
    $('[name=tmp' + controlName + ']').val($(e.target).val());
}

/**
 * 同步至子需求。
 * Sync to child.
 *
 * @access public
 * @return void
 */
window.syncToChild = function()
{
    const parentStoryID = $('[name=parent]').val();
    if(!parentStoryID || parentStoryID == 0) return;

    if($('[id=syncToChild]').prop('checked'))
    {
        $.getJSON($.createLink('story', 'ajaxGetParentStoryInfo', 'storyID=' + parentStoryID), function(data)
        {
            if(data.module)     $('[name=module]').zui('picker').$.setValue(data.module, true);
            if(data.category)   $('[name=category]').zui('picker').$.setValue(data.category, true);
            if(data.source)     $('[name=source]').zui('picker').$.setValue(data.source, true);
            if(data.mailto)     $('[name="mailto[]"]').zui('picker').$.setValue(data.mailto, true);
            if(data.pri)        $('[name=pri]').zui('priPicker').$.setValue(data.pri, true);
            if(data.title)      $('[name=title]').val(data.title);
            if(data.estimate)   $('[name=estimate]').val(data.estimate);
            if(data.sourceNote) $('[name=sourceNote]').val(data.sourceNote);
            if(data.keywords)   $('[name=keywords]').val(data.keywords);
            if(data.spec)       $('zen-editor[name=spec]')[0].setHTML(data.spec);
            if(data.verify)     $('zen-editor[name=verify]')[0].setHTML(data.verify);
            if(data.files)
            {
                $('[name="files[]"]').closest('[data-zui-fileselector]').zui('fileSelector').$.setFiles(Object.values(data.files));
                $('[name=fileList]').val(JSON.stringify(data.files));
            }
        });
    }
    else
    {
        $('[name=module]').zui('picker').$.setValue($('[name=tmpModule]').val() ? $('[name=tmpModule]').val() : 0);
        $('[name=pri]').zui('priPicker').$.setValue($('[name=tmpPri]').val() ? $('[name=tmpPri]').val() : 3);
        $('[name=category]').zui('picker').$.setValue($('[name=tmpCategory]').val());
        $('[name=source]').zui('picker').$.setValue($('[name=tmpSource]').val());
        $('[name="mailto[]"]').zui('picker').$.setValue($('[name=tmpMailto]').val());
        $('[name=title]').val($('[name=tmpTitle]').val());
        $('[name=estimate]').val($('[name=tmpEstimate]').val());
        $('[name=sourceNote]').val($('[name=tmpSourceNote]').val());
        $('[name=keywords]').val($('[name=tmpKeywords]').val());
        $('zen-editor[name=spec]')[0].setHTML($('[name=tmpSpec]').val());
        $('zen-editor[name=verify]')[0].setHTML($('[name=tmpVerify]').val());
        $('[name="files[]"]').closest('[data-zui-fileselector]').zui('fileSelector').$.setFiles([]);
        $('[name=fileList]').val('');
    }
}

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
 * 拦截恢复过程中程序回填触发的变更事件，避免联动覆盖缓存值
 * @param event - 变更事件
 */
function blockFormChange(event)
{
    if(event.isTrusted) return;
    event.stopPropagation();
}

/**
 * 自动保存恢复后启用联动
 * @param formData - 缓存的表单数据
 */
window.afterFormRestore = function(formData)
{
    let timerDone = false;
    let twinsDone = false;
    let finished  = false;

    const finish = function()
    {
        if(finished || !timerDone || !twinsDone) return;
        finished = true;

        const formGrid = $('.form-grid').zui('FormGrid');
        if(formGrid) formGrid.enableAutoLoad();

        const formEl = document.querySelector('[data-zui-zentaoajaxform]');
        if(formEl) formEl.removeEventListener('change', blockFormChange, true);
    };

    setTimeout(function()
    {
        timerDone = true;
        finish();
    }, 2000);

    const twinsTimeout = setTimeout(function()
    {
        twinsDone = true;
        finish();
    }, 10000);

    window.restoreSourceLinkage(formData);
    window.restoreGradeLinkage(formData);
    window.restoreTwinsStoryRows(formData, function()
    {
        clearTimeout(twinsTimeout);
        twinsDone = true;
        finish();
    });

    if(formData && formData.sourceNote !== undefined) $('[name=sourceNote]').val(formData.sourceNote);
};

// #region
// 入参：formData（缓存表单数据）、callback（恢复完成回调）
// 参照：task/create 的 restoreTestStoryRows
// 处理流程（伪代码）：
//   解析 branches[i]、modules[i]、plans[i]，按索引压缩为连续行；
//   补齐行数；
//   逐行设置分支并加载模块、计划选项；
//   全部写入后调用 callback
// 边界：无数据或行数为 0 时直接回调；行数不足时按实际行数处理
// 前端：无
// #endregion
/**
 * 恢复孪生需求行
 * @param formData - 缓存的表单数据
 * @param callback - 恢复完成后的回调
 */
window.restoreTwinsStoryRows = function(formData, callback)
{
    const finish = function()
    {
        if(callback) callback();
    };

    if(!formData)
    {
        finish();
        return;
    }

    const rowData = [];
    for(const key in formData)
    {
        const match = key.match(/^(branches|modules|plans)\[(\d+)\]$/);
        if(!match) continue;

        const index = parseInt(match[2], 10);
        if(!rowData[index]) rowData[index] = {};
        rowData[index][match[1]] = formData[key];
    }

    const rows = [];
    rowData.forEach(function(row)
    {
        rows.push(row);
    });
    if(rows.length === 0)
    {
        finish();
        return;
    }

    const rowCount = window.ensureTwinsStoryRows(rows.length);
    const count    = Math.min(rows.length, rowCount);
    if(count === 0)
    {
        finish();
        return;
    }

    let pending = count;
    const done = function()
    {
        if(--pending === 0)
        {
            window.disableSelectedBranches();
            finish();
        }
    };

    rows.slice(0, count).forEach(function(row, index)
    {
        window.restoreTwinsStoryRow(index, row, done);
    });
};

// #region
// 入参：count（目标行数）
// 参照：无，新逻辑
// 处理流程（伪代码）：
//   当前行数不足时，取最后一行加号调用 addBranchesBox，传入 skipLoad；
//   行数不再增长时停止，返回实际行数
// 边界：父需求 picker 不存在时返回 0
// 前端：无
// #endregion
/**
 * 补齐孪生需求行
 * @param count - 目标行数
 */
window.ensureTwinsStoryRows = function(count)
{
    const parentPicker = $('[name=parent]').zui('picker');
    if(!parentPicker) return 0;

    const parentValue = parentPicker.$.value;

    const getRows = function()
    {
        return $('.twinsStoryBox .switchBranch, .twinsStoryBox .newLine');
    };

    while(getRows().length < count)
    {
        const before    = getRows().length;
        const addButton = getRows().last().find('.addNewLine')[0];
        if(!addButton) break;

        window.addBranchesBox({target: addButton}, true);
        if(getRows().length === before) break;
    }

    const restoredPicker = $('[name=parent]').zui('picker');
    if(restoredPicker && parentValue !== undefined) restoredPicker.$.changeState({value: parentValue});

    return getRows().length;
};

/**
 * 等待元素出现并在超时后执行回调
 * @param selector - 元素选择器
 * @param callback - 元素出现或超时后的回调
 * @param timeout - 超时时间，单位毫秒，默认 5000
 */
function waitDomOrTimeout(selector, callback, timeout)
{
    let finished = false;
    const done = function()
    {
        if(finished) return;
        finished = true;
        callback();
    };

    const timer = setTimeout(done, timeout || 5000);
    if(typeof window.waitDom !== 'function')
    {
        clearTimeout(timer);
        done();
        return;
    }

    window.waitDom(selector, function()
    {
        clearTimeout(timer);
        done();
    });
}

// #region
// 入参：index（行索引）、rowData（该行数据）、callback（完成回调）
// 参照：task/create 的测试任务行回填
// 处理流程（伪代码）：
//   等待该行模块、计划 picker 渲染；
//   设置分支，按分支加载模块和计划选项；
//   选项完成后写入缓存值并回调
// 边界：分支缺失或 picker 未就绪时直接回调
// 前端：无
// #endregion
/**
 * 恢复孪生需求行数据
 * @param index - 行索引
 * @param rowData - 该行的缓存数据
 * @param callback - 恢复完成后的回调
 */
window.restoreTwinsStoryRow = function(index, rowData, callback)
{
    const finish = function()
    {
        if(callback) callback();
    };

    if(rowData.branches === undefined)
    {
        finish();
        return;
    }

    const restoreValue = function()
    {
        const branchBox    = $(`#branches_${index}`);
        const branchPicker = branchBox.length ? branchBox.zui('picker') : null;
        if(!branchPicker)
        {
            finish();
            return;
        }

        branchPicker.$.setValue(rowData.branches, true);

        const productID = $('[name=product]').val();
        const loads = [
            function(done)
            {
                window.loadModuleForTwins(productID, rowData.branches, index, function(picker)
                {
                    if(picker) picker.$.setValue(rowData.modules === undefined ? '' : rowData.modules, true);
                    done();
                });
            },
            function(done)
            {
                window.loadPlanForTwins(productID, rowData.branches, index, function(picker)
                {
                    if(picker) picker.$.setValue(rowData.plans === undefined ? '' : rowData.plans, true);
                    done();
                });
            }
        ];

        let pending = loads.length;
        const markDone = function()
        {
            if(--pending === 0) finish();
        };

        loads.forEach(function(load)
        {
            load(markDone);
        });
    };

    waitDomOrTimeout(`#modules_${index} .pick-value`, function()
    {
        waitDomOrTimeout(`#plans_${index} .pick-value`, restoreValue);
    });
};

/**
 * 按缓存的来源恢复反馈者、通知邮箱的显隐
 * @param formData - 缓存的表单数据
 */
window.restoreSourceLinkage = function(formData)
{
    if(!formData || formData.source === undefined) return;

    $('.feedbackBox').toggleClass('hidden', !feedbackSource.includes(formData.source));
};
