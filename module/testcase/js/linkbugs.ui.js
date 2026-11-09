$(document).off('click.testcase', '.link-btn').on('click.testcase', '.link-btn', function()
{
    const dtable = zui.DTable.query($(this).target);
    const checkedList = dtable.$.getChecks();

    if(!checkedList.length) return;

    const linkBugBox = document.getElementById('linkBug');
    if(!linkBugBox) return;

    const linkBugGroup = $(linkBugBox).closest('.form-group');

    checkedList.forEach(function(id)
    {
        if(linkBugBox.querySelector(`input[value="${id}"]`)) return;

        const rowData = dtable.$.getRowInfo(id).data;

        const wrapper = document.createElement('div');
        wrapper.className = 'checkbox-primary checked';

        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.id = `linkBug${id}`;
        checkbox.name = 'linkBug[]';
        checkbox.value = id;
        checkbox.checked = true;

        const label = document.createElement('label');
        label.setAttribute('for', checkbox.id);
        label.textContent = `#${id} ${rowData.title}`;

        wrapper.appendChild(checkbox);
        wrapper.appendChild(label);
        linkBugBox.appendChild(wrapper);
    });

    linkBugGroup.removeClass('hidden');

    if(window.syncTestcaseLinkBugs) window.syncTestcaseLinkBugs();

    $(this).closest('.modal').modal('hide');
});
