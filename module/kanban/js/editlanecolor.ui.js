(function()
{
    window.syncLanePresetColor = function()
    {
        const color = $('[name=presetColor]:checked').val();
        if(!color) return;

        const input = $('#laneCustomColorPicker input[type="color"]')[0];
        if(!input) return;

        input.value = color;
        input.dispatchEvent(new Event('input', {bubbles: true}));
    };

    window.clearLanePresetColor = function()
    {
        $('[name=presetColor]').prop('checked', false);
    };
}());
