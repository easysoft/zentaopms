window.formatEffort = function(hours, style)
{
    hours = parseFloat(hours);
    if(isNaN(hours) || hours < 0) hours = 0;

    const unit     = typeof effortUnit != 'undefined' ? effortUnit : 'hour';
    const dayHours = typeof effortWorkhours != 'undefined' ? parseFloat(effortWorkhours) : 8;
    let value      = hours;
    if(unit === 'day' && dayHours > 0) value = hours / dayHours;

    const text     = String(parseFloat(value.toFixed(2)));
    const unitText = style === 'long' ? effortUnitLong : effortUnitShort;
    return text + unitText;
};

window.formatEffortNumber = function(hours)
{
    hours = parseFloat(hours);
    if(isNaN(hours) || hours < 0) hours = 0;

    const unit     = typeof effortUnit != 'undefined' ? effortUnit : 'hour';
    const dayHours = typeof effortWorkhours != 'undefined' ? parseFloat(effortWorkhours) : 8;
    let value      = hours;
    if(unit === 'day' && dayHours > 0) value = hours / dayHours;
    return String(parseFloat(value.toFixed(2)));
};
