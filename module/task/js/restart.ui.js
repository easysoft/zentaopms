/* If left = 0 or consumed < recordedConsumed, warning. */
window.clickSubmit = function()
{
    let left     = parseFloat($("#left").val());
    let consumed = parseFloat($("#consumed").val());

    /* consumed 字段由 effortInput 渲染，页面中只有 .form-group 祖先，提示需与 ZUI 表单校验一致 append 到 .form-group。 */
    if(consumed < recordedConsumed)
    {
        const $consumed = $('#restartForm #consumed');
        $('#restartForm #consumedTip').remove();
        $consumed.closest('.form-group').append(`<div class='form-tip text-danger' id='consumedTip'>${consumedSmallError}</div>`);
        $consumed.addClass('has-error').trigger('focus');
        return false;
    }
    if(!left && consumed)
    {
        const formUrl    = $('#restartForm form').attr('action');
        const formData   = new FormData($("#restartForm form")[0]);
        const confirmTip = currentTeam ? confirmTeamFinish : confirmFinish;
        zui.Modal.confirm(confirmTip).then((res) => {
            if(res) $.ajaxSubmit({url: formUrl, data: formData})
        });

        return false;
    }
}
