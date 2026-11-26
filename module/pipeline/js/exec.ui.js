window.closeModal = function(e)
{
    let   $modal  = $(e.target).closest('.modal');
    const modalID = $modal.attr('id');
    zui.Modal.hide('#' + modalID);
}

/**
 * 没有运行时变量的流水线在弹窗中打开时自动提交执行表单。
 * Auto submit the exec form when the pipeline has no runtime variables.
 */
$(function()
{
    if(!window.pipelineNoVars) return;

    let tries = 0;
    const autoSubmit = function()
    {
        const $form = $('#pipelineExecForm');
        if(!$form.length || !$form.zui('ajaxForm'))
        {
            if(++tries < 40) return setTimeout(autoSubmit, 50);
            if(window.console) console.warn('pipeline exec form is not ready, auto submit skipped.');
            return;
        }
        $form.trigger('submit');
    };
    autoSubmit();
});
