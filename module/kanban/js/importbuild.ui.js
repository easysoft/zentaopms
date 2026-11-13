$(document).off('click', '.batch-btn').on('click', '.batch-btn', function()
{
    const dtable = zui.DTable.query($(this).target);
    const checkedList = dtable.$.getChecks();
    if(!checkedList.length) return;

    const url  = $(this).data('url');
    const form = new FormData();
    form.append('targetLane', $('[name=lane]').val())
    checkedList.forEach((id) => form.append('builds[]', id));

    $.ajaxSubmit({url, data:form});
    return false;
});

window.changeProject = function()
{
    const targetID = $('[name=project]').val();
    const url      = $.createLink('kanban', methodName, `kanbanID=${kanbanID}&regionID=${regionID}&groupID=${groupID}&columnID=${columnID}&laneID=${$('[name=lane]').val()}&targetID=${targetID}`);
    loadModal(url);
}

window.changeLane = function()
{
    const laneID   = $('[name=lane]').val();
    const targetID = $('[name=project]').val();
    const url      = $.createLink('kanban', methodName, `kanbanID=${kanbanID}&regionID=${regionID}&groupID=${groupID}&columnID=${columnID}&laneID=${laneID}&targetID=${targetID}`);
    loadModal(url);
}

window.onSearchBuilds = function(result)
{
    loadComponent('#linkBuild', {url: result.load, component: 'dtable', partial: true});
    return false;
};

// #region
// # 入参：result（当前单元格的渲染结果数组）、{col, row}（当前列信息与行数据）
// # 权限：无（纯前端渲染；链接本身的查看权限仍由服务端 name.link 的 hasPriv('build', 'view') 校验）
// # 参照：module/kanban/js/view.ui.js 的 renderBuildItem（构建卡片标题已通过 data-app='project' 跳到“项目”下）
// # 处理流程（伪代码）：
// #   if(col.name == 'name' && row.data.isProjectBuild)
// #   {
// #       // result[0] 为构建名称链接元素，仅当存在 props 时才处理（无查看权限时不是链接）
// #       if(result[0] && result[0].props) result[0].props['data-app'] = 'project';
// #   }
// #   return result;
// # 边界：
// #   - row.data.isProjectBuild 未定义或为 false -> 保持现有渲染，点击仍按 build-view 解析到“执行”应用
// #   - result[0] 不是链接元素（无 build 查看权限）-> 直接跳过，不补充 data-app
// # 前端：仅影响点击构建名称后打开详情页所属的应用（项目/执行），不改变表格数据、排序与分页
// #endregion
/**
 * 渲染导入构建列表的单元格。
 * Render the cell of the import build list.
 *
 * @param  array  result
 * @param  object col
 * @param  object row
 * @access public
 * @return array
 */
window.renderCell = function(result, {col, row})
{
    /* 集成构建和无迭代型项目下的构建，详情页在“项目”应用下打开。Builds of integrated or no-multiple project should be opened in project app. */
    if(col.name == 'name' && row.data.isProjectBuild && result[0] && result[0].props)
    {
        result[0].props['data-app'] = 'project';
    }
    return result;
};
