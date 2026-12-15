$(document).off('click.testcase', '.link-btn').on('click.testcase', '.link-btn', function()
{
    const dtable = zui.DTable.query($(this).target);
    const checkedList = dtable.$.getChecks();

    if(!checkedList.length) return;

    const linkBugBox = document.getElementById('linkBug');
    if(!linkBugBox) return;
    if(!window.createTestcaseLinkBugItem) return;

    const linkBugGroup = $(linkBugBox).closest('.form-group');

    checkedList.forEach(function(id)
    {
        const rowData = dtable.$.getRowInfo(id).data;
        const bugTitle = `#${id} ${rowData.title}`;
        const existing = linkBugBox.querySelector(`input[value="${id}"]`);

        if(existing)
        {
            existing.checked = true;
            $(existing).closest('.checkbox-primary').addClass('checked');

            const label = existing.closest('.checkbox-primary').querySelector('label');
            if(label) label.textContent = bugTitle;
            return;
        }

        linkBugBox.appendChild(window.createTestcaseLinkBugItem(id, bugTitle, true));
    });

    linkBugGroup.removeClass('hidden');

    if(window.syncTestcaseLinkBugs) window.syncTestcaseLinkBugs();

    $(this).closest('.modal').modal('hide');
});
