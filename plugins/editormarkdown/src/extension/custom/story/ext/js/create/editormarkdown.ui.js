;/* Keep the create form's original values when the parent story changes. */
(function()
{
    for(const field of document.querySelectorAll('zen-editor[name="spec"], zen-editor[name="verify"]'))
    {
        const key = field.getAttribute('name') === 'spec' ? 'Spec' : 'Verify';
        const input = field.closest('form')?.querySelector('[name="tmp' + key + '"]');
        if(!input || field.dataset.editorMarkdownTmp) continue;
        field.dataset.editorMarkdownTmp = 'true';
        field.addEventListener('change', () => {input.value = field.value;});
    }
})();
