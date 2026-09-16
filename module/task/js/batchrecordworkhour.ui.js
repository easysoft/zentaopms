window.confirmBatchRecord = function(event)
{
    const $form = $(event.target);
    let hasZeroLeft = false;

    $form.find('input[name^="left"]').each(function()
    {
        const $left = $(this);
        if(parseFloat($left.val()) !== 0) return;
        hasZeroLeft = true;
    });

    if(!hasZeroLeft) return true;

    return zui.Modal.confirm(confirmRecord);
}
