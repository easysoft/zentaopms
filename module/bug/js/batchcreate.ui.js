function loadExecutionBuilds(event)
{
    const $target = $(event.target);
    if($target.closest('.form-batch-ditto').data('ditto') == 'on') return false;
    const $currentRow = $target.closest('tr');
    const executionID = $target.val();
    const projectID   = $currentRow.find('.form-batch-control[data-name="project"] .picker').zui('picker').$.value || '0';
    const branch      = $currentRow.find('.form-batch-control[data-name="branch"] input').val() || '0'; // Branch ID (from same row).
    const productID = $('[name="product"]').val();

    if(executionID != 0)
    {
        var link = $.createLink('build', 'ajaxGetExecutionBuilds', 'executionID=' + executionID + '&productID=' + productID + "&varName=openedBuilds&build=&branch=" + branch);
    }
    else if(projectID != 0)
    {
        var link = $.createLink('build', 'ajaxGetProjectBuilds', 'projectID=' + projectID + '&productID=' + productID + "&varName=openedBuilds&build=&branch=" + branch);
    }
    else
    {
        var link = $.createLink('build', 'ajaxGetProductBuilds', 'productID=' + productID + "&varName=openedBuilds&build=&branch=" + branch);
    }

    setOpenedBuilds(link, $currentRow);
}

function setOpenedBuilds(link, $currentRow)
{
    loadCachedRequest(link, function(builds)
    {
        if(!builds) return;

        let $row = $currentRow;
        while($row.length)
        {
            const $build = $row.find('[data-name="openedBuild"] .picker').zui('picker');
            $build.render({items: builds});
            $build.$.setValue($build.$.value.split(','));

            $row = $row.next('tr');

            if(!$row.find('td[data-name="openedBuild"][data-ditto="on"]').length || !$row.find('td[data-name="branch"][data-ditto="on"]').length) break;
        }
    });
}

function setLane(event)
{
    const $target = $(event.target);
    if($target.closest('.form-batch-ditto').data('ditto') == 'on') return false;
    const $currentRow = $target.closest('tr');
    const regionID    = $target.val();

    const laneLink = $.createLink('kanban', 'ajaxGetLanes', `regionID=${regionID}&type=bug&field&pageType=batch`);
    loadCachedRequest(laneLink, function(lanes)
    {
        if(!lanes) return;

        let $row = $currentRow;
        while($row.length)
        {
            const $lane = $row.find('[data-name="laneID"] .picker').zui('picker');
            $lane.render({items: lanes});
            $lane.$.setValue($lane.options.defaultValue);

            $row = $row.next('tr');

            if(!$row.find('td[data-name="laneID"][data-ditto="on"]').length || !$row.find('td[data-name="branch"][data-ditto="on"]').length) break;
        }
    });
}

/**
 * Load product executions on project change.
 *
 * @param {Event} event Project form control change event.
 */
function loadProductExecutionsByProject(event)
{
    const $target = $(event.target); // Project form control element.
    if($target.closest('.form-batch-ditto').data('ditto') == 'on') return false;
    const $currentRow = $target.closest('tr');        // Currenr batch form row element.
    const projectID   = $target.val();                // Project ID.
    const productID   = $('[name="product"]').val();  // Product ID (from hidden form control).
    const branch      = $currentRow.find('.form-batch-control[data-name="branch"] input').val() || '0'; // Branch ID (from same row).

    /* Get executions with ajax request. */
    const executionLink = $.createLink('product', 'ajaxGetExecutionsByProject', `productID=${productID}&projectID=${projectID}&branch=${branch}`);
    loadCachedRequest(executionLink, function(data)
    {
        /* Return if server do not return any data. */
        if(!data || !data.executions) return;

        /* Update executions form control in current row and all follow ditto rows. */
        let $row = $currentRow;  // Start loop from current row.
        while($row.length)
        {
            /* Find execution form control and clear old options. */
            const $execution = $row.find('[data-name="execution"] .picker').zui('picker');
            $execution.render({items: data.executions});
            $execution.$.setValue($execution.$.value);

            /* Set next row to current row and continue the loop. */
            $row = $row.next('tr');

            /* Break loop if next row is not ditto row. */
            if(!$row.find('td[data-name="execution"][data-ditto="on"]').length) break;
        }
    });

    const executionID = $currentRow.find('.form-batch-control[data-name="execution"] .picker').zui('picker').$.value || '0';
    if(executionID != 0)
    {
        var link = $.createLink('build', 'ajaxGetExecutionBuilds', 'executionID=' + executionID + '&productID=' + productID + "&varName=openedBuilds&build=&branch=" + branch);
    }
    else if(projectID != 0)
    {
        var link = $.createLink('build', 'ajaxGetProjectBuilds', 'projectID=' + projectID + '&productID=' + productID + "&varName=openedBuilds&build=&branch=" + branch);
    }
    else
    {
        var link = $.createLink('build', 'ajaxGetProductBuilds', 'productID=' + productID + "&varName=openedBuilds&build=&branch=" + branch);
    }

    setOpenedBuilds(link, $currentRow);
}

// #region
// 入参：formData（Array，缓存恢复后的批量表单行数据，来源 afterFormRestore 钩子）
// 权限：无（页面级缓存恢复钩子，仅登录态）
// 参照：task/js/batchcreate.ui.js 的 afterFormRestore
//       zui_exts/zentao/lib/form/src/form-helper/form-helper.ts 的 fillBatchFormData
// 处理流程（伪代码）：
//   非数组入参直接返回
//   按 tbody tr 顺序遍历 formData
//   缓存行 project 为空时，取当前行 project picker 并静默 setValue('')
//   缓存行 execution 为空时，取当前行 execution picker 并静默 setValue('')
// 边界：行或 picker 不存在 -> 跳过；缓存字段缺失 -> 保持页面原值；非数组 -> 直接返回
// 前端：项目、执行恢复为空；静默赋值，不额外触发联动请求
// #endregion
/**
 * 恢复缓存后清空未保存的项目与执行
 * @param formData - 缓存的批量表单行数据
 */
window.afterFormRestore = function(formData)
{
    if(!Array.isArray(formData)) return;

    const rows = $('form.form-batch .form-batch-table tbody tr');
    formData.forEach(function(rowData, index)
    {
        if(!rowData || typeof rowData !== 'object') return;

        const row = rows.eq(index);
        if(!row.length) return;

        if(rowData.project === '')
        {
            const projectPicker = row.find('.form-batch-control[data-name="project"] .picker').zui('picker');
            if(projectPicker)
            {
                projectPicker.$.setValue('', true);
            }
        }

        if(rowData.execution === '')
        {
            const executionPicker = row.find('.form-batch-control[data-name="execution"] .picker').zui('picker');
            if(executionPicker)
            {
                executionPicker.$.setValue('', true);
            }
        }
    });
};
