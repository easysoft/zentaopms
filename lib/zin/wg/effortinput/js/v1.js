/**
 * 按指定小数位四舍五入数值，非法值按 0 处理。
 * Round a number to the given decimal places. Invalid values are treated as 0.
 *
 * @param  number value
 * @param  number decimals
 * @return number
 */
window.roundEffort = function(value, decimals)
{
    const factor = Math.pow(10, decimals);
    return Math.round((parseFloat(value) || 0) * factor) / factor;
};

/**
 * 校验输入是否为合法小数。合法则返回原字符串，非法返回 null，空串原样返回。
 * 天数最多 1 位小数，小时最多 2 位小数，允许中间态如「1.」「.5」。
 * Validate the typed value as a decimal. Return the original string if valid, null if invalid, and keep an empty string.
 * Days allow 1 decimal place and hours allow 2. Intermediate values like "1." and ".5" are accepted.
 *
 * @param  string value
 * @param  number decimals
 * @return string|null
 */
window.checkEffortInput = function(value, decimals)
{
    value = String(value == null ? '' : value);
    if(value === '') return '';
    const regex = new RegExp('^\\d*\\.?\\d{0,' + decimals + '}$');
    return regex.test(value) ? value : null;
};

/**
 * 把人天数和剩余小时规范化，并折算成库内统一存储的小时数。
 * format 为 days 时只保留 1 位小数天，total = 天数 * 每日工时。
 * format 为 split 时：小数天折进小时，小时超过每日工时向天数进位，total = 整天数 * 每日工时 + 剩余小时。
 * Normalize days and remaining hours, then convert them to stored hours.
 * In days format, keep 1 decimal day and total = days * workhours.
 * In split format, convert fractional days into hours, carry hours over daily workhours into days, and total = whole days * workhours + remaining hours.
 *
 * @param  number|string days
 * @param  number|string hours
 * @param  number        workhours
 * @param  string        format     days|split
 * @return object                   {days, hours, total}
 */
window.normalizeEffortParts = function(days, hours, workhours, format)
{
    days      = parseFloat(days);
    hours     = parseFloat(hours);
    workhours = parseFloat(workhours);
    if(isNaN(days)  || days < 0)  days  = 0;
    if(isNaN(hours) || hours < 0) hours = 0;
    if(isNaN(workhours) || workhours <= 0) workhours = 8;

    if(format == 'days')
    {
        days = window.roundEffort(days, 1);
        return {days: days, hours: 0, total: window.roundEffort(days * workhours, 2)};
    }

    const wholeDays = Math.floor(days + 1e-8);
    hours = window.roundEffort(hours + (days - wholeDays) * workhours, 2);
    days  = wholeDays;
    if(workhours > 0 && hours >= workhours)
    {
        const extraDays = Math.floor(hours / workhours + 1e-8);
        days += extraDays;
        hours = window.roundEffort(hours - extraDays * workhours, 2);
    }
    return {days: days, hours: hours, total: window.roundEffort(days * workhours + hours, 2)};
};

/**
 * 把已存小时格式化成带单位的展示文案，供合计等只读区域使用，精度与 helper::formatEffort 一致。
 * mode 为 hour 或为空时返回「Xh」；人天模式按小时 / 每日工时换算，保留两位小数后去尾零，如「0.75d」。
 * Format stored hours into a display string for read-only totals, matching helper::formatEffort.
 * When mode is hour or empty, return "Xh". In day mode, convert hours / workhours and keep 2 decimal places without trailing zeros, e.g. "0.75d".
 *
 * @param  number|string hours
 * @param  string        mode       hour|day
 * @param  number        workhours
 * @return string
 */
window.formatEffortDays = function(hours, mode, workhours)
{
    hours     = parseFloat(hours);
    workhours = parseFloat(workhours);
    if(isNaN(hours) || hours < 0) hours = 0;
    if(isNaN(workhours) || workhours <= 0) workhours = 8;
    if(!mode) mode = 'hour';
    if(mode == 'hour') return window.roundEffort(hours, 2) + 'h';

    return String(window.roundEffort(hours / workhours, 2)) + 'd';
};

/**
 * 把已存小时格式化成拆分展示文案，精度与 helper::formatEffortSplit 一致。
 * mode 为 hour 或为空时返回「Xh」或「X小时」；人天模式拆成整天和剩余小时，如「1d2h」「1天2小时」。
 * 0d 时只展示 h；刚好整除时不带 0h。
 * Format stored hours into a split display string, matching helper::formatEffortSplit.
 * When mode is hour or empty, return "Xh" or long hour text. In day mode, split into whole days and remaining hours.
 * Omit d when days are 0, and omit 0h when hours divide evenly.
 *
 * @param  number|string hours
 * @param  string        mode       hour|day
 * @param  number        workhours
 * @param  string        style      short|long
 * @return string
 */
window.formatEffortSplit = function(hours, mode, workhours, style)
{
    hours     = parseFloat(hours);
    workhours = parseFloat(workhours);
    if(isNaN(hours) || hours < 0) hours = 0;
    if(isNaN(workhours) || workhours <= 0) workhours = 8;
    if(!mode) mode = 'hour';
    style = style || 'short';

    const isLong   = style === 'long';
    const dayUnit  = isLong ? effortDayLong : 'd';
    const hourUnit = isLong ? effortHourLong : 'h';
    const glue     = isLong ? effortSplitGlue : '';

    if(mode == 'hour') return window.roundEffort(hours, 2) + glue + hourUnit;

    const parts = window.normalizeEffortParts(0, hours, workhours, 'split');
    let display = '';
    if(parts.days > 0) display += parts.days + glue + dayUnit;
    if(parts.hours > 0 || parts.days == 0)
    {
        if(display !== '') display += glue;
        display += parts.hours + glue + hourUnit;
    }
    return display;
};

/**
 * 从当前节点向上找到人天输入组件根节点 .effort-input。
 * Find the .effort-input root from the given node or its ancestors.
 *
 * @param  HTMLElement|jQuery target
 * @return jQuery
 */
window.getEffortInputRoot = function(target)
{
    const $target = $(target);
    if($target.hasClass('effort-input')) return $target;
    return $target.closest('.effort-input');
};

/**
 * 按已存小时回填组件。找不到 .effort-input 时直接给目标框赋值（工时模式的普通 input）。
 * 只有天：天数 = 小时 / 每日工时，保留 1 位小数。天+小时：按 helper::hoursToDays 拆成整天和剩余小时。
 * Fill the widget from stored hours. If no .effort-input exists, set the target input directly (hour-only mode).
 * Days-only: days = hours / workhours with 1 decimal. Split: convert hours into whole days and remaining hours like helper::hoursToDays.
 *
 * @param  string|HTMLElement|jQuery target
 * @param  number|string             hours
 * @return void
 */
window.setEffortInputValue = function(target, hours)
{
    hours = parseFloat(hours);
    if(isNaN(hours) || hours < 0) hours = 0;

    const $hidden = $(target).hasClass('effort-input-value') ? $(target) : $(target).closest('.effort-input').find('input.effort-input-value').addBack('input.effort-input-value');
    const $root   = window.getEffortInputRoot($hidden.length ? $hidden : target);
    if(!$root.length)
    {
        $(target).val(hours);
        return;
    }

    const format    = $root.data('format') || 'split';
    const workhours = parseFloat($root.data('workhours')) || 8;

    $root.data('effortSyncing', 1);
    if(format == 'days')
    {
        const days = workhours > 0 ? window.roundEffort(hours / workhours, 1) : 0;
        $root.find('input.effort-input-value').val(window.roundEffort(hours, 2));
        $root.find('.effort-input-days').val(days).data('lastValid', String(days));
        $root.find('.effort-input-hours').val(0).data('lastValid', '0');
        $root.removeData('effortSyncing');
        return;
    }

    const parts = window.normalizeEffortParts(0, hours, workhours, 'split');
    $root.find('input.effort-input-value').val(parts.total);
    $root.find('.effort-input-days').val(parts.days).data('lastValid', String(parts.days));
    $root.find('.effort-input-hours').val(parts.hours).data('lastValid', String(parts.hours));
    $root.removeData('effortSyncing');
};

/**
 * 根据可见的天数/小时框同步隐藏域。normalize 为 false 时只按 daysToHours 公式更新隐藏值，不改可见框，避免输入小数点被冲掉。
 * normalize 为 true（失焦）时先走 normalizeEffortParts 进位和格式化，再回写天数、小时和隐藏域。
 * Sync the hidden stored-hours field from the visible day/hour inputs. When normalize is false, only update the hidden value with the daysToHours formula and do not rewrite the visible fields, so a trailing decimal point is kept while typing.
 * When normalize is true (on blur), run normalizeEffortParts to carry and format, then write back days, hours, and the hidden field.
 *
 * @param  jQuery $root
 * @param  bool   normalize
 * @return void
 */
window.syncEffortInput = function($root, normalize)
{
    if(!$root || !$root.length) return;

    const workhours = parseFloat($root.data('workhours')) || 8;
    const format    = $root.data('format') || 'split';
    const $days     = $root.find('.effort-input-days');
    const $hours    = $root.find('.effort-input-hours');
    const $value    = $root.find('input.effort-input-value');
    const daysRaw   = $days.val();
    const hoursRaw  = $hours.val();

    if(!normalize)
    {
        let days  = parseFloat(daysRaw);
        let hours = parseFloat(hoursRaw);
        if(isNaN(days)  || days < 0)  days  = 0;
        if(isNaN(hours) || hours < 0) hours = 0;

        const total = format == 'days' ? days * workhours : days * workhours + hours;
        $root.data('effortSyncing', 1);
        $value.val(window.roundEffort(total, 2));
        $value.trigger('input').trigger('keyup').trigger('change');
        $root.removeData('effortSyncing');
        return;
    }

    const parts = window.normalizeEffortParts(daysRaw, hoursRaw, workhours, format);
    $root.data('effortSyncing', 1);
    $days.val(parts.days).data('lastValid', String(parts.days));
    $hours.val(parts.hours).data('lastValid', String(parts.hours));
    $value.val(parts.total);
    $value.trigger('input').trigger('keyup').trigger('change');
    $root.removeData('effortSyncing');
};

$(document).off('input.effortInput blur.effortInput change.effortInput', '.effort-input .effort-input-days, .effort-input .effort-input-hours');
$(document).on('input.effortInput', '.effort-input .effort-input-days, .effort-input .effort-input-hours', function()
{
    const $el      = $(this);
    const decimals = $el.hasClass('effort-input-days') ? 1 : 2;
    const next     = window.checkEffortInput($el.val(), decimals);
    if(next === null)
    {
        $el.val($el.data('lastValid') || '');
        return;
    }

    $el.data('lastValid', next);
    window.syncEffortInput($el.closest('.effort-input'), false);
});
$(document).on('blur.effortInput', '.effort-input .effort-input-days, .effort-input .effort-input-hours', function()
{
    window.syncEffortInput($(this).closest('.effort-input'), true);
});

/**
 * form-batch 同上时,把已存小时同步回天数/小时框。
 * When form-batch ditto, sync the visible day/hour inputs.
 */
$(document).off('change.effortInputFill', '.effort-input .effort-input-value');
$(document).on('change.effortInputFill', '.effort-input .effort-input-value', function()
{
    const $root = $(this).closest('.effort-input');
    if($root.data('effortSyncing')) return;
    window.setEffortInputValue(this, $(this).val());
});
