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

    const normalizePath = path => String(path || '').replace(/^\/+/, '');
    const normalizeIssue = issue => Object.assign({}, issue, {
        path: normalizePath(issue.path),
        category: issue.category || issue.type || '',
        severity: issue.severity || issue.priority || '',
        user: issue.user || {realname: issue.createdBy || '', avatar: ''}
    });
    const normalizeCommit = commit => String(commit || '').toLowerCase();
    const commitsEqual = (left, right) =>
    {
        left  = normalizeCommit(left);
        right = normalizeCommit(right);
        if(!left || !right) return false;
        return left === right || left.startsWith(right) || right.startsWith(left);
    };
    const getCurrentRef = () =>
    {
        const urlParams = typeof zui.readUrl === 'function' ? zui.readUrl() : {};
        return urlParams.branch || window.editorHubCurrentRef || 'HEAD';
    };
    const encodeEditorRef = ref => zui.encodeSafe64(ref || 'HEAD');

    const blameCache = new Map();
    const loadBlames = (path, ref = getCurrentRef()) =>
    {
        const normalizedPath = normalizePath(path);
        const cacheKey = ref + '|' + normalizedPath;
        if(!blameCache.has(cacheKey))
        {
            blameCache.set(cacheKey, zui.loadBlame(window.editorHubRepoID, encodeEditorRef(ref), normalizedPath).then(response =>
            {
                return response && response.blames ? response.blames : (response || {});
            }).catch(() => ({})));
        }
        return blameCache.get(cacheKey);
    };
    const getLineCommit = (blames, line) =>
    {
        let currentLine = parseInt(line, 10);
        while(currentLine > 0)
        {
            const blame = blames && blames[currentLine];
            if(blame && blame.revision) return blame.revision;
            currentLine--;
        }
        return '';
    };
    const issueMatchesBlame = (issue, blames) =>
    {
        return commitsEqual(issue.commit, getLineCommit(blames, issue.startLine));
    };

    window.editorHubApi = {
        loadRefs: () => zui.loadRefs(window.editorHubRepoID),
        loadDirectory: (ref, path) => zui.loadDirectory(window.editorHubRepoID, encodeEditorRef(ref), path),
        loadFile: (ref, path) => zui.loadFile(window.editorHubRepoID, encodeEditorRef(ref), path),
        loadBlame: (ref, path) => zui.loadBlame(window.editorHubRepoID, encodeEditorRef(ref), path),
        getAnnotations: path =>
        {
            return zui.getAnnotations(window.editorHubRepoID, 0).then(async response =>
            {
                const result = response || {};
                const issues = Array.isArray(result.data) ? result.data : [];
                const matchedIssues = issues.filter(issue => normalizePath(issue.path) === normalizePath(path));
                if(!matchedIssues.length)
                {
                    result.data = [];
                    return result;
                }

                const blames = await loadBlames(path);
                result.data = matchedIssues.filter(issue => issueMatchesBlame(issue, blames)).map(normalizeIssue);
                return result;
            });
        },
        getIssue: (path, issueID) => zui.getIssue(issueID),
        submitAnnotation: async (path, annotation) =>
        {
            return zui.submitAnnotation(
                window.editorHubRepoID,
                Object.assign({
                    path: normalizePath(path),
                    ppmID: 0
                }, annotation)
            );
        },
        resolveFileUrl: (ref, path, options) =>
        {
            if(options && options.download)
            {
                const url = $.createLink('repo', 'download', 'repoID=' + window.editorHubRepoID + '&path=' + zui.encodeSafe64(encodeURIComponent(path)) + '&fromRevision=' + zui.encodeSafe64(ref || 'HEAD'));
                window.open(url, '_self');
                return '';
            }

            return $.createLink('repo', 'ajaxGetFilePreview', 'repoID=' + window.editorHubRepoID, null, null, {
                branch: encodeEditorRef(ref),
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

/**
 * 刷新单条扫描问题数据。
 * Refresh a single scan issue.
 *
 * @param  int issueID
 * @access public
 * @return void
 */
window.refreshScanIssue = function(issueID)
{
    var editorHub = $('[zui-create-editorhub]').zui('editorhub');
    if(!editorHub) return;

    if(typeof editorHub.refreshIssue === 'function') return editorHub.refreshIssue(issueID);
    if(typeof editorHub.reload === 'function') editorHub.reload();
};
