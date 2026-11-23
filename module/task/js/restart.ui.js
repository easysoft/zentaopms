/* If left = 0 or consumed < recordedConsumed, warning. */
window.clickSubmit = function()
{
    let left     = parseFloat($("#left").val());
    let consumed = parseFloat($("#consumed").val());

    /*
     * TODO【task-继续任务-消耗过小提示】
     * 现状：输入的总计消耗小于已记录消耗时，用 closest('.input-control') 定位提示插入位置；但 consumed 字段在
     *   restart.field.php 中由自定义闭包渲染（effortInput 的 div.effort-input-plain.form-control），页面里只有
     *   .form-group 祖先、没有 .input-control，.after() 作用在空集合上不会插入任何节点；随后 return false
     *   又阻止了提交，表现为“没有提示信息，也没有保存成功”。
     * 设计（伪代码）：
     *   if(consumed < recordedConsumed)
     *   {
     *       const $consumed = $('#restartForm #consumed');
     *       $('#restartForm #consumedTip').remove();
     *       $consumed.closest('.form-group').append(`<div class='form-tip text-danger' id='consumedTip'>${consumedSmallError}</div>`);
     *       $consumed.addClass('has-error').trigger('focus');
     *       return false;
     *   }
     *   // 保持现有行为：left 为 0 时的完成确认弹窗
     * 备注：
     *   - ZUI 表单自身的错误提示（zui.zentao.js 的 _showValidateMessage）也是 append 到 .form-group，保持一致；
     *   - 提示 id 必须保持 consumedTip，ZUI 表单 onInput 靠 #consumedTip 清除 has-error 提示，UI 测试也按该 id 断言。
     */
    if(consumed < recordedConsumed)
    {
        const $consumed = $('#restartForm #consumed');
        $('#restartForm #consumedTip').remove();
        $consumed.closest('.input-control').after(`<div class='form-tip text-danger' id='consumedTip'>${consumedSmallError}</div>`);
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
