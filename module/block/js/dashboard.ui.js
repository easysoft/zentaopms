$(function()
{
    if($('#featureNoticeModal').length) zui.Modal.open({id: 'featureNoticeModal'});
    else if($('#expiredModal').length) zui.Modal.open({id: 'expiredModal'});
    else if($('#metriclibModal').length) zui.Modal.open({id: 'metriclibModal'});
});

function deleteBlock(dashboard, data, block)
{
    zui.Modal.confirm(data.confirm).then(result =>
    {
        if(!result) return;
        const url = zui.formatString(data.url, block);
        $.ajaxSubmit({url: url, method: 'GET', onSuccess: () => dashboard.delete(block.id)});
    });
}

function editBlock(dashboard, data, block)
{
    zui.Modal.open({url: zui.formatString(data.url, block), size: data.size});
}

function createBlock(dashboard, data, block)
{
    zui.Modal.open({url: zui.formatString(data.url, block), size: data.size});
}

function resetBlocks(dashboard, data, block)
{
    zui.Modal.confirm(data.confirm).then(result =>
    {
        if(!result) return;
        const url = zui.formatString(data.url, block);
        $.ajaxSubmit({url: url, load: false, method: 'GET', onSuccess: () => loadComponent('#dashboard')});
    });
}

/**
 * Load block from url.
 *
 * @param {string} id  Block ID.
 * @param {string} url Load url.
 */
window.loadBlock = function(id, url)
{
    $('#dashboard').dashboard('load', id, url);
};

/**
 * Handle layout change and save to server.
 *
 * @param {object} layout
 */
window.handleLayoutChange = function(layout)
{
    const form = new FormData();
    Object.keys(layout).forEach(key =>
    {
        const block = layout[key];
        form.append(`block[${key}][left]`, block.left);
        form.append(`block[${key}][top]`, block.top);
    });
    $.ajaxSubmit(
    {
        url:       $.createLink('block', 'layout'),
        data:      form
    });
};

/**
 * Handle block menu click.
 *
 * @param {object} info
 * @param {object} block
 */
window.handleClickBlockMenu = function(info, block)
{
    const data = info.item.data;
    const type = data ? data.type : '';
    if(!type) return;

    if(type === 'delete') return deleteBlock(this, data, block);
    if(type === 'edit')   return editBlock(this, data, block);
    if(type === 'create') return createBlock(this, data, block);
    if(type === 'reset')  return resetBlocks(this, data, block);
};

/**
 * Toggle Page when the next page btn click.
 *
 * @param {string} target
 */
window.togglePage = function(target)
{
    /*
      TODO【区块-功能提示弹窗-翻页交互】
      现状：直接隐藏全部 page-block 后显示目标页，目标不存在时无兜底，也未同步可访问状态或滚动位置。
      设计（伪代码）：
        $modal = $('#featureNoticeModal')
        $target = $modal.find(`.${target}`)
        if(!$target.length) return
        $modal.find('.page-block').addClass('hidden').attr('aria-hidden', 'true')
        $target.removeClass('hidden').attr('aria-hidden', 'false')
        $modal.find('.modal-body')[0].scrollTop = 0
      备注：
        - 保留现有 togglePage(target) 调用方式，HTML 无需改变参数格式。
        - 目标页选择器来自固定 page-N 类名，仍需防止空选择器导致整页隐藏。
    */
    $('#featureNoticeModal .page-block').addClass('hidden');
    $(`#featureNoticeModal .${target}`).removeClass('hidden');
}
