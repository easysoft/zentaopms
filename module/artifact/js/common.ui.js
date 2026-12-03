window.expandNode = function(node, retries)
{
    retries = retries === undefined ? 10 : retries;

    const candidates = [window];
    if(window.parent && window.parent !== window) candidates.push(window.parent);
    if(window.parent && window.parent.parent && window.parent.parent !== window.parent) candidates.push(window.parent.parent);

    const visited = [];
    let treeContext = null;

    candidates.some(function(candidate)
    {
        if(!candidate || visited.indexOf(candidate) !== -1) return false;
        visited.push(candidate);

        let $ = null;
        try
        {
            $ = candidate.jQuery || candidate.$;
        }
        catch(error)
        {
            return false;
        }

        if(!$ || !$.fn || typeof $.fn.zui !== 'function') return false;

        const $tree = $('.filesTree');
        if(!$tree.length) return false;

        treeContext = {window: candidate, $: $, $tree: $tree, tree: $tree.zui('tree')};
        return true;
    });

    if(!treeContext) return;

    const $tree = treeContext.$tree;
    const tree  = treeContext.tree;
    const treeApi = tree && tree.$;
    const viewUrl = $tree.attr('data-refresh-url') || treeContext.window.location.href;
    const loadTarget = treeContext.window.loadTarget;
    const refreshTarget = function(target, selector)
    {
        loadTarget(viewUrl, target, {selector: selector});
    };

    if(!node)
    {
        if(typeof loadTarget !== 'function')
        {
            if(retries > 0) setTimeout(function() { window.expandNode(node, retries - 1); }, 100);
            return;
        }

        refreshTarget('#artifactViewTreeBlock', '#artifactViewTreeBlock>*');
        refreshTarget('#artifactViewPage', '#artifactViewPage>*');
        return;
    }

    if(typeof loadTarget !== 'function' || !treeApi || typeof treeApi.toggle !== 'function')
    {
        if(retries > 0) setTimeout(function() { window.expandNode(node, retries - 1); }, 100);
        return;
    }

    const $node = $tree.find(`[z-key="${node}"]`).first();
    if(!$node.length) return;

    const keyPath = $node.attr('z-key-path') || node;
    const expanded = typeof treeApi.isExpanded === 'function' ? treeApi.isExpanded(keyPath) : $node.hasClass('is-nested-show');

    if(expanded)
    {
        treeApi.toggle(keyPath, false);
        setTimeout(function()
        {
            treeApi.toggle(keyPath, true);
            refreshTarget('#artifactViewPage', '#artifactViewPage>*');
        }, 100);
        return;
    }

    treeApi.toggle(keyPath, true);
    refreshTarget('#artifactViewPage', '#artifactViewPage>*');
}

window.parentPickerRequestToken = 0;

window.toggleArtifactBatchDelete = function()
{
    const checkedList = this && typeof this.getChecks === 'function' ? this.getChecks() : [];
    $('.artifact-batch-delete').toggleClass('hidden', checkedList.length === 0);
};

window.batchDeleteArtifact = function(event)
{
    const dtable = zui.DTable.query(event.target);
    if(!dtable || !dtable.$) return;

    const checkedList = dtable.$.getChecks();
    if(!checkedList.length) return;

    let $button = $(event.target);
    if(!$button.hasClass('batch-btn')) $button = $button.closest('.batch-btn');

    const postData = new FormData();
    checkedList.forEach(function(id) {postData.append('assetIDList[]', id);});

    zui.Modal.confirm({message: $button.data('confirm'), icon: 'icon-exclamation-sign', iconClass: 'warning-pale rounded-full icon-2x'}).then(function(res)
    {
        if(res) $.ajaxSubmit({url: $button.data('url'), data: postData});
    });
};

window.loadParents = function(retries)
{
    retries = retries === undefined ? 10 : retries;

    const $artifactField  = $('[name=artifactID]');
    const $artifactPicker = $artifactField.zui('picker');
    const artifactID      = $artifactPicker && $artifactPicker.$ ? $artifactPicker.$.state.value : $artifactField.val();

    if(!artifactID)
    {
        if(retries > 0) setTimeout(function() { window.loadParents(retries - 1); }, 100);
        return;
    }

    const $parentField      = $('[name=parent]');
    const $parentPicker     = $parentField.zui('picker');
    const $parentLoadingDom = $parentField.closest('.form-group').find('.picker-box').first();
    let defaultParentPath   = artifactID == currentArtifactID ? (currentParentPath || '/') : '/';
    const link              = $.createLink('artifact', 'ajaxGetDirParentItems', 'artifactID=' + artifactID + '&path=');
    const requestToken      = ++window.parentPickerRequestToken;

    if(window.disableRootParent && defaultParentPath === '/') defaultParentPath = '';

    if($parentPicker) $parentPicker.render({disabled: true});
    if($parentLoadingDom.length) toggleLoading($parentLoadingDom, true);

    $.getJSON(link)
        .done(function(items)
        {
            if(requestToken !== window.parentPickerRequestToken || !$parentPicker) return;

            if(window.disableRootParent && items && items.length)
            {
                items.forEach(function(item)
                {
                    if(String(item.value) === '/') item.disabled = true;
                });
            }

            $parentPicker.render({items: items, disabled: false});
            $parentPicker.$.setValue(defaultParentPath);
        })
        .always(function()
        {
            if(requestToken !== window.parentPickerRequestToken) return;

            if($parentPicker) $parentPicker.render({disabled: false});
            if($parentLoadingDom.length) toggleLoading($parentLoadingDom, false);
        });
};

window.showCommand = function(command, title)
{
    const content = `<div class="input-group">
        <input class="form-control docker-url" readonly type="text" value="${command}"> </input>
        <span class="input-group-addon cursor-pointer" onclick="copyCommand()">
        <i class="icon icon-copy"></i>
        </span>`;
    zui.Modal.open({type:'custom', title: title, content: {html: content}});
};

window.copyCommand = function(commandDom)
{
    const $command = typeof commandDom === 'string' ? $(commandDom) : commandDom ? $(commandDom).closest('.flex').find('input') : $('.docker-url');
    const command  = $command.val();
    if(!command) return;

    copyArtifactTextToClipboard(command);
};

window.renderArtifactCell = function(result, {col, row})
{
    if(col.name !== 'name' || row.data.format !== 'file') return result;

    const name = row.data.downloadName || row.data.name || '';
    const url  = row.data.downloadLink || '';
    const canCopy = row.data.canCopyDownload === true && !!url;
    const buttonClass = canCopy ? 'ghost text-primary' : 'ghost text-gray cursor-not-allowed';
    const actionAttrs = canCopy ? 'data-on="click" data-call="copyArtifactDownloadLink" data-params="event"' : 'disabled aria-disabled="true"';

    result.push({
        html: `<span class="inline-flex flex-none" title="${copyArtifactEscapeAttribute(copyDownloadLink)}"><button type="button" class="btn square size-sm ${buttonClass}" title="${copyArtifactEscapeAttribute(copyDownloadLink)}" aria-label="${copyArtifactEscapeAttribute(copyDownloadLink)}" ${actionAttrs} data-artifact-name="${copyArtifactEscapeAttribute(name)}" data-download-url="${copyArtifactEscapeAttribute(url)}"><i class="icon icon-copy"></i></button></span>`,
        className: 'flex-none'
    });

    return result;
};

function copyArtifactEscapeAttribute(value)
{
    return String(value === undefined || value === null ? '' : value).replace(/[&<>"']/g, function(char)
    {
        return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[char];
    });
}

window.copyArtifactDownloadLink = function(event)
{
    const button = event && event.currentTarget ? event.currentTarget : event;
    if(!button || button.disabled) return;

    const name = button.getAttribute('data-artifact-name') || '';
    const link = button.getAttribute('data-download-url') || '';
    if(!name || !link) return;

    let absoluteLink = link;
    try
    {
        absoluteLink = new URL(link, window.location.href).href;
    }
    catch(error)
    {
        console.warn('[artifact] Failed to create absolute download link.', error);
    }

    copyArtifactTextToClipboard(`${copyFileName}: ${name}\n${copyDownloadAddress}: ${absoluteLink}`);
};

function copyArtifactTextToClipboard(command)
{
    if(navigator.clipboard && window.isSecureContext)
    {
        navigator.clipboard.writeText(command).then(function()
        {
            zui.Messager.show({type: 'success', content: copyMessage, time: 2000});
        }).catch(function()
        {
            fallbackCopyTextToClipboard(command);
        });
    }
    else
    {
        fallbackCopyTextToClipboard(command);
    }

    function fallbackCopyTextToClipboard(text)
    {
        const $textArea = $('<textarea>', {
            css: {
                position: 'fixed',
                top: '0',
                left: '0',
                width: '2em',
                height: '2em',
                padding: '0',
                border: 'none',
                outline: 'none',
                boxShadow: 'none',
                background: 'transparent'
            }
        });

        $('body').append($textArea);
        $textArea.val(text);
        $textArea[0].focus();
        $textArea[0].select();

        try
        {
            const successful = document.execCommand('copy');
            if(successful)
            {
                zui.Messager.show({type: 'success', content: copyMessage, time: 2000});
            }
            else
            {
                zui.Messager.show({type: 'danger', content: copyFail, time: 2000});
            }
        }
        catch(error)
        {
            zui.Messager.show({type: 'danger', content: copyFail, time: 2000});
        }
        $textArea.remove();
    }
};
