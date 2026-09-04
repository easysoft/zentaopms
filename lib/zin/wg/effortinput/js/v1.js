window.formatEffortHours = function(hours, mode, workhours)
{
    hours     = parseFloat(hours);
    workhours = parseFloat(workhours);
    if(isNaN(hours)) hours = 0;
    if(isNaN(workhours) || workhours <= 0) workhours = 7;
    if(!mode) mode = 'hour';
    if(mode !== 'day') return (Math.round(hours * 100) / 100) + 'h';

    const days = Math.floor(hours / workhours + 1e-8);
    let rest   = Math.round((hours - days * workhours) * 100) / 100;
    if(rest < 0) rest = 0;

    let display = '';
    if(days > 0) display += days + 'd';
    if(rest > 0 || days === 0) display += rest + 'h';
    return display;
};

window.formatEffortDays = function(hours, mode, workhours)
{
    hours     = parseFloat(hours);
    workhours = parseFloat(workhours);
    if(isNaN(hours) || hours < 0) hours = 0;
    if(isNaN(workhours) || workhours <= 0) workhours = 7;
    if(!mode) mode = 'hour';
    if(mode !== 'day') return (Math.round(hours * 100) / 100) + 'h';

    const days = Math.round(hours / workhours * 100) / 100;
    return String(parseFloat(days.toFixed(2))) + 'd';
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

    const mode      = $root.data('mode') || 'hour';
    const format    = $root.data('format') || 'split';
    const workhours = parseFloat($root.data('workhours')) || 7;
    hours = Math.round(hours * 100) / 100;
    $root.find('input.effort-input-value').val(hours);
    if(mode === 'day')
    {
        if(format === 'days')
        {
            const days = workhours > 0 ? Math.round(hours / workhours * 100) / 100 : 0;
            $root.find('.effort-input-days').val(days);
            $root.find('.effort-input-hours').val(0);
            return;
        }

        const days = Math.floor(hours / workhours + 1e-8);
        const rest = Math.round((hours - days * workhours) * 100) / 100;
        $root.find('.effort-input-days').val(days);
        $root.find('.effort-input-hours').val(rest);
        return;
    }

    $root.find('.effort-input-hours').val(hours);
};

window.syncEffortInput = function($root)
{
    if(!$root || !$root.length) return;

    const workhours = parseFloat($root.data('workhours')) || 7;
    const mode      = $root.data('mode') || 'hour';
    const format    = $root.data('format') || 'split';
    const $days     = $root.find('.effort-input-days');
    const $hours    = $root.find('.effort-input-hours');
    const $value    = $root.find('input.effort-input-value');

    let days  = parseFloat($days.val());
    let hours = parseFloat($hours.val());
    if(isNaN(days))  days  = 0;
    if(isNaN(hours)) hours = 0;
    if(days < 0)  days  = 0;
    if(hours < 0) hours = 0;

    if(mode === 'day' && format === 'days')
    {
        days = Math.round(days * 100) / 100;
        $days.val(days);
        $hours.val(0);
        $value.val(Math.round(days * workhours * 100) / 100);
    }
    else if(mode === 'day')
    {
        days  = Math.floor(days);
        hours = Math.round(hours * 100) / 100;
        if(hours >= workhours && workhours > 0)
        {
            days += Math.floor(hours / workhours);
            hours = Math.round((hours % workhours) * 100) / 100;
        }
        $days.val(days);
        $hours.val(hours);
        $value.val(Math.round((days * workhours + hours) * 100) / 100);
    }
    else
    {
        hours = Math.round(hours * 100) / 100;
        $hours.val(hours);
        $value.val(hours);
    }

    $value.trigger('input').trigger('keyup').trigger('change');
};

$(document).off('input.effortInput change.effortInput', '.effort-input .effort-input-days, .effort-input .effort-input-hours');
$(document).on('input.effortInput change.effortInput', '.effort-input .effort-input-days, .effort-input .effort-input-hours', function()
{
    window.syncEffortInput($(this).closest('.effort-input'));
});
