/**
 * Show the newly created API token.
 *
 * @param  string token
 * @param  string account
 * @param  string expiresDate
 * @access public
 * @return void
 */
window.showApiToken = function(token, account, expiresDate)
{
    const escapeHtml = function(value)
    {
        return String(value || '').replace(/[&<>"']/g, function(char)
        {
            return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[char];
        });
    };

    const content = `
        <div class="space-y-3">
            <div class="alert alert-warning">${escapeHtml(apiTokenCreatedTip)}</div>
            <div>
                <div class="text-gray">${escapeHtml(apiTokenAccountLabel)}</div>
                <div class="font-medium">${escapeHtml(account)}</div>
            </div>
            <div>
                <div class="text-gray">${escapeHtml(apiTokenExpiresLabel)}</div>
                <div class="font-medium">${escapeHtml(expiresDate)}</div>
            </div>
            <div>
                <div class="text-gray mb-1">${escapeHtml(apiTokenLabel)}</div>
                <div class="input-group">
                    <input id="created-api-token" class="form-control" type="text" readonly value="${escapeHtml(token)}">
                    <button class="btn" type="button" onclick="copyCreatedApiToken()">
                        <i class="icon icon-copy"></i> ${escapeHtml(apiTokenCopyLabel)}
                    </button>
                </div>
            </div>
        </div>`;

    zui.Modal.open({
        type: 'custom',
        title: apiTokenCreatedTitle,
        size: 'md',
        content: {html: content},
        onHide: function()
        {
            loadCurrentPage();
        }
    });
};

/**
 * Copy the newly created API token to clipboard.
 *
 * @access public
 * @return void
 */
window.copyCreatedApiToken = function()
{
    const input = document.getElementById('created-api-token');
    if(!input) return;

    const token = input.value;
    const success = function()
    {
        input.focus();
        input.select();
        zui.Messager.show({type: 'success', content: apiTokenCopySuccess, time: 2000});
    };
    const fallback = function()
    {
        input.focus();
        input.select();
        if(document.execCommand('copy')) success();
    };

    if(navigator.clipboard && window.isSecureContext)
    {
        navigator.clipboard.writeText(token).then(success).catch(fallback);
    }
    else
    {
        fallback();
    }
};
