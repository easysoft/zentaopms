(function()
{
    if(window.editorHubUrl)
    {
        const state = Object.assign({}, window.history.state || {}, {url: window.editorHubUrl});
        window.history.replaceState(state, '', window.editorHubUrl);
    }

    window.editorHubResolveCommitLink = revision =>
    {
        const url = $.createLink(
            'repo',
            'revision',
            'repoID=' + window.editorHubRepoID
                + '&objectID=' + window.editorHubObjectID
                + '&revision=' + encodeURIComponent(revision)
        );
        return new URL(url, window.location.href).href;
    };

    window.editorHubApi = {
        loadRefs: () => zui.loadRefs(window.editorHubRepoID),
        loadDirectory: (ref, path) => zui.loadDirectory(window.editorHubRepoID, ref, path),
        loadFile: (ref, path) => zui.loadFile(window.editorHubRepoID, ref, path),
        loadBlame: (ref, path) => zui.loadBlame(window.editorHubRepoID, ref, path),
        resolveFileUrl: (ref, path, options) =>
        {
            if(options && options.download)
            {
                const url = $.createLink('repo', 'download', 'repoID=' + window.editorHubRepoID + '&path=' + zui.encodeSafe64(encodeURIComponent(path)) + '&fromRevision=' + zui.encodeSafe64(ref || 'HEAD'));
                window.open(url, '_self');
                return '';
            }

            return $.createLink('repo', 'ajaxGetFilePreview', 'repoID=' + window.editorHubRepoID, null, null, {
                branch: encodeURIComponent(ref || 'HEAD'),
                path: encodeURIComponent(zui.encodeSafe64(path))
            });
        },
        resolveHistoryUrl: (ref, path) => $.createLink(
            'repo',
            'blame',
            'repoID=' + window.editorHubRepoID
                + '&objectID=' + window.editorHubObjectID
                + '&entry=' + zui.encodeSafe64(encodeURIComponent(path))
                + '&revision=' + encodeURIComponent(ref || 'HEAD')
                + '&encoding=' + encodeURIComponent(window.editorHubEncoding || '')
        )
    };
})();
