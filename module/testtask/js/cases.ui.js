$(document).off('click', '.batch-btn').on('click', '.batch-btn', function()
{
    const dtable = zui.DTable.query();
    const checkedList = dtable.$.getChecks();
    if(!checkedList.length) return;

    const url   = $(this).data('url');
    const form  = new FormData();
    let autoRun = false;
    checkedList.forEach((id) => {
        const caseInfo = dtable.$.getRowInfo(id).data;
        form.append('caseIdList[]', caseInfo.case);
        if(caseInfo.auto == 'auto') autoRun = true;
    });
    if($(this).data('account')) form.append('assignedTo', $(this).data('account'));

    if($(this).hasClass('batch-run') && autoRun)
    {
        zui.Modal.confirm({message: runCaseConfirm, onResult: function(result)
        {
            if(result)
            {
                const ztfURL = $.createLink('zanode', 'ajaxRunZTFScript', 'scriptID=' + automation);
                $.post(ztfURL, form, function(result)
                {
                    if(result.result == 'fail')
                    {
                        zui.Modal.alert(result.message);
                        return false;
                    }

                    if($(this).hasClass('ajax-btn'))
                    {
                        $.ajaxSubmit({url, data: form});
                    }
                    else
                    {
                        postAndLoadPage(url, form);
                    }
                }, 'json');
            }
        }});
    }
    else
    {
        if($(this).hasClass('ajax-btn'))
        {
            $.ajaxSubmit({url, data: form});
        }
        else
        {
            postAndLoadPage(url, form);
        }
    }
});

/**
 * 标题列显示额外的内容。
 * Display extra content in the title column.
 *
 * @param  object result
 * @param  object info
 * @access public
 * @return object
 */
window.onRenderCell = function(result, {row, col})
{
    if(result)
    {
        if(col.name == 'title')
        {
            const data = row.data;
            const module = this.options.customData.modules[data.module];
            if(module) result.unshift({html: '<span class="label gray-pale rounded-full">' + module + '</span>'}); // 添加模块标签
            if(row.data.fromCaseID > 0 && canImportToLib)
            {
                let caseLink = $.createLink('testcase', 'view', `id=${row.data.fromCaseID}`);
                result.push({html: `[<a href=${caseLink} data-app='qa'><i class='icon icon-share'></i> #${row.data.fromCaseID}</a>]`}); // 添加来源用例链接
            }
        }

        if(row.data.status == 'changed' && col.name == 'actions' && typeof result[0] != 'undefined')
        {
            if(result[0]['props']['items']) result[0]['props']['items'][0]['data-confirm'] = caseChangeTip.replace('%s', row.data.caseVersion);
        }
    }

    if((col.name == 'assignedTo' || col.name == 'pri') && row.data.isScene) delete result[0];

    if(row.data.isScene && col.name == 'title' && typeof result[0] == 'object')
    {
        delete result[0].props['href'];
        result[0].type = 'span';
    }

    return result;
}

/*
 * TODO【测试单用例-拖拽排序-提交】
 * 现状：用例列表不能把拖拽结果保存到服务端。
 * 设计（伪代码）：
 *   if(!from || !to) return false
 *   if(from 或 to 是场景) return false       // 场景不参与排序
 *   POST testtask-ajaxUpdateOrder
 *     sourceID = from.data.id                // testrun id
 *     targetID = to.data.id
 *     type     = before | after
 *   return true                              // 交给 ajaxSubmit，成功后 load 刷新
 * 参照：testcase/js/browse.ui.js 的 onSortEnd；测试单不改场景归属。
 *
 * 拖拽用例。
 * Drag case.
 *
 * @param  from   被拿起的元素
 * @param  to     放下时的目标元素
 * @param  type   放在目标元素的上方还是下方
 * @access public
 * @return bool
 */

/*
 * TODO【测试单用例-拖拽排序-可放置】
 * 现状：没有放置限制。
 * 设计（伪代码）：
 *   if(!from || !to) return false
 *   if(任一是场景) return false
 *   if(from.data.parent != to.data.parent) return false   // 只允许同一父级内调整
 *   return true
 * 备注：父级不同时禁止放下，避免把用例拖进另一个场景；后端仍按整单重写 order。
 *
 * 拖拽的用例是否允许放下。
 * Is it allowed to drop the dragged case.
 *
 * @param  from   被拿起的元素
 * @param  to     放下时的目标元素
 * @access public
 * @return bool
 */
