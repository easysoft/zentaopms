/*
 * 人天工时输入组件，用于任务、用例、缺陷等模块的预计工时、消耗工时、剩余工时等字段。
 * 当前组件有两种显示模式，一个是只有天(预计字段使用)，一个是天+小时(其他字段使用)。
 * 天可以输入小数，只能输入一位小数. 如1.5天，1.1天。
 * 当天和小时并存的时候，输入1.5天要转成1天4小时（根据后台设置来），小时也可以输入小数，最多两位小数。
*/

window.roundEffort = function(value, decimals)
{
    const factor = Math.pow(10, decimals);
    return Math.round((parseFloat(value) || 0) * factor) / factor;
};

window.sanitizeEffortInput = function(value, decimals)
{
    value = String(value == null ? '' : value);
    if(value === '') return '';
    const regex = new RegExp('^\\d*\\.?\\d{0,' + decimals + '}$');
    return regex.test(value) ? value : null;
};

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

window.formatEffortDays = function(hours, mode, workhours)
{
    hours     = parseFloat(hours);
    workhours = parseFloat(workhours);
    if(isNaN(hours) || hours < 0) hours = 0;
    if(isNaN(workhours) || workhours <= 0) workhours = 8;
    if(!mode) mode = 'hour';
    if(mode == 'hour') return window.roundEffort(hours, 2) + 'h';

    return String(window.roundEffort(hours / workhours, 1)) + 'd';
};

window.getEffortInputRoot = function(target)
{
    const $target = $(target);
    if($target.hasClass('effort-input')) return $target;
    return $target.closest('.effort-input');
};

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

    if(format == 'days')
    {
        const days = workhours > 0 ? window.roundEffort(hours / workhours, 1) : 0;
        $root.find('input.effort-input-value').val(window.roundEffort(hours, 2));
        $root.find('.effort-input-days').val(days).data('lastValid', String(days));
        $root.find('.effort-input-hours').val(0).data('lastValid', '0');
        return;
    }

    const parts = window.normalizeEffortParts(0, hours, workhours, 'split');
    $root.find('input.effort-input-value').val(parts.total);
    $root.find('.effort-input-days').val(parts.days).data('lastValid', String(parts.days));
    $root.find('.effort-input-hours').val(parts.hours).data('lastValid', String(parts.hours));
};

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
        $value.val(window.roundEffort(total, 2));
        $value.trigger('input').trigger('keyup').trigger('change');
        return;
    }

    const parts = window.normalizeEffortParts(daysRaw, hoursRaw, workhours, format);
    $days.val(parts.days).data('lastValid', String(parts.days));
    $hours.val(parts.hours).data('lastValid', String(parts.hours));
    $value.val(parts.total);
    $value.trigger('input').trigger('keyup').trigger('change');
};

$(document).off('input.effortInput blur.effortInput change.effortInput', '.effort-input .effort-input-days, .effort-input .effort-input-hours');
$(document).on('input.effortInput', '.effort-input .effort-input-days, .effort-input .effort-input-hours', function()
{
    const $el      = $(this);
    const decimals = $el.hasClass('effort-input-days') ? 1 : 2;
    const next     = window.sanitizeEffortInput($el.val(), decimals);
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
