/**
 * Delete memeber of execution team.
 *
 * @param  int $executionID
 * @param  int $userID
 * @access public
 * @return void
 */
window.deleteMember = function(executionID, userID)
{
    zui.Modal.confirm({message: confirmUnlinkMember, icon:'icon-exclamation-sign', iconClass: 'warning-pale rounded-full icon-2x'}).then((res) =>
    {
        if(res) $.ajaxSubmit({url: $.createLink('execution', 'unlinkMember', 'executionID=' + executionID + '&userID=' + userID)});
    });
}

/**
 * Batch remove team members.
 *
 * @access public
 * @return void
 */
$(document).off('click', '.batch-btn').on('click', '.batch-btn', function()
{
    const dtable      = zui.DTable.query($(this).target);
    const checkedList = dtable.$.getChecks();
    if(!checkedList.length) return;

    const accounts = [], names = [];
    checkedList.forEach((id) =>
    {
        const row = dtable.$.getRowInfo(id);
        if(!row) return;

        accounts.push(row.data.account);
        names.push(row.data.realname);
    });
    if(!accounts.length) return;

    const message = confirmBatchUnlinkMember.replace('%s', names.join(','));
    zui.Modal.confirm({message: message, icon: 'icon-exclamation-sign', iconClass: 'warning-pale rounded-full icon-2x'}).then((res) =>
    {
        if(!res) return;

        const form = new FormData();
        accounts.forEach((account) => form.append('accountList[]', account));
        $.ajaxSubmit({url: $(this).data('url'), data: form});
    });
});

/**
 * Set team summary for table footer.
 *
 * @access public
 * @return object
 */
window.setTeamStatistics = function()
{
    const rows     = this.layout.allRows;
    let totalHours = 0;
    rows.forEach(function(row)
    {
        totalHours += parseFloat(row.data.totalHours);
    });

    return {html: pageSummary.replace('%totalHours%', window.formatEffortNumber(totalHours))};
}

window.renderCell = function(result, {col, row})
{
    if(col.name == 'realname' && !deptUsers[row.data.userID])
    {
        result[0] = {html: "<a href='javascript:checkUserDept();'>" + row.data.realname + '</a>'};
        return result;
    }

    return result;
}

window.checkUserDept = function()
{
    alert(noAccess);
}
