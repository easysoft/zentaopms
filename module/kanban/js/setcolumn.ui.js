(function()
{
    let presetSyncing = false;

    window.syncColumnPresetColor = function()
    {
        const color = $('[name=presetColor]:checked').val();
        if(!color) return;

        const input = $('#columnCustomColorPicker input[type="color"]')[0];
        if(!input) return;

        presetSyncing = true;
        try
        {
            input.value = color;
            input.dispatchEvent(new Event('input', {bubbles: true}));
        }
        finally
        {
            presetSyncing = false;
        }
    };

    window.clearColumnPresetColor = function()
    {
        if(presetSyncing) return;
        $('[name=presetColor]').prop('checked', false);
    };
}());
