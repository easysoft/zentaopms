/**
 * 计算需求规模单位切换的默认换算系数。
 * 工时(小时) <-> 工时(天) 按每日工时换算；其他切换回落上次保存的系数。
 *
 * @param  {string} from
 * @param  {string} to
 * @access public
 * @return {string}
 */
window.getDefaultConvertFactor = function(from, to)
{
    const workhours = parseFloat(defaultWorkhours) > 0 ? parseFloat(defaultWorkhours) : 8;
    from = String(from);
    to   = String(to);

    if(from === '0' && to === '3') return formatConvertFactor(1 / workhours);
    if(from === '3' && to === '0') return formatConvertFactor(workhours);

    return lastScaleFactor || '';
};

/**
 * 去掉换算系数尾部多余的 0，与 helper::formatHours(..., 4) 对齐。
 *
 * @param  {number} value
 * @access public
 * @return {string}
 */
window.formatConvertFactor = function(value)
{
    return String(parseFloat(Number(value).toFixed(4)));
};

/**
 * 切换需求规模估算单位时弹出换算窗，并预填默认系数。
 *
 * @param  {Event} e
 * @access public
 * @return {void}
 */
window.changeHourPoint = function(e)
{
    if(e.target.value == undefined) return;

    const changed = String(e.target.value);
    if(changed === String(unit))
    {
        $('[name=scaleFactor]').val('');
        return;
    }

    const hourPoint    = (hourCommonList && (hourCommonList[changed] || hourCommonList[Number(changed)])) || (hourPointList && hourPointList[changed]) || '';
    const convertTitle = convertRelationTitle.replace('%s', hourPoint);
    const convertTips  = convertRelationTips.replace(/%s/g, hourPoint);

    $('#convertRelations .modal-title').text(convertTitle);
    $('#convertRelations #tips').text(convertTips);
    $('#convertFactor ~ .input-control-suffix').text(hourPoint);
    $('#convertFactor').val(window.getDefaultConvertFactor(unit, changed));

    zui.Modal.open({id: 'convertRelations'});
};

/**
 * 确认换算系数并提交需求单位表单。
 * Confirm the convert factor and submit the story unit form.
 *
 * @access public
 * @return void
 */
window.setScaleFactor = function()
{
    const scaleFactor = $('#convertFactor').val();
    if(!scaleFactor) return zui.Modal.alert(notempty);
    if(isNaN(scaleFactor) || Number(scaleFactor) <= 0) return zui.Modal.alert(isNumber);

    $('[name=scaleFactor]').val(scaleFactor);
    zui.Modal.hide();
    $('#storyUnitForm').submit();
};

/**
 * 取消换算时恢复原来的估算单位。
 *
 * @access public
 * @return {void}
 */
window.cancelConvert = function()
{
    $('[name=hourPoint][value="' + unit + '"]').prop('checked', true);
    $('[name=scaleFactor]').val('');
    zui.Modal.hide();
};
