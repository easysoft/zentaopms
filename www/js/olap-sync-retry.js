(function(window, document)
{
    if(window.__olapSyncRetryInstalled) return;
    window.__olapSyncRetryInstalled = true;

    var maxAttempts = 40;
    var notified = {};

    function message()
    {
        var language = String((document.documentElement && document.documentElement.lang) || '').toLowerCase();
        if(language.indexOf('zh') === 0) return '数据表正在同步到分析引擎，请稍后重试。';
        return 'Analysis data is synchronizing. Please wait.';
    }

    function notify(key)
    {
        if(notified[key]) return;
        notified[key] = true;
        if(window.zui && window.zui.Messager) window.zui.Messager.show(message());
    }

    function isDataViewRequest(url)
    {
        url = String(url || '').toLowerCase();
        return url.indexOf('dataview') !== -1 && url.indexOf('ajaxquery') !== -1;
    }

    function header(xhr, name)
    {
        if(!xhr || typeof xhr.getResponseHeader !== 'function') return '';
        return xhr.getResponseHeader(name) || '';
    }

    function delayOf(value)
    {
        return Math.max(1, Number(value || 15));
    }

    function notifyFromHeaders(xhr, runID)
    {
        var key = runID || header(xhr, 'X-OLAP-Sync-Tables') || 'default';
        notify(key);
    }

    if(window.jQuery)
    {
        window.jQuery(document).ajaxError(function(event, xhr, settings)
        {
            if(header(xhr, 'X-OLAP-Sync-Code') !== 'olap_table_syncing') return;
            if(isDataViewRequest(settings && settings.url)) return;

            var attempt = Number(settings.olapRetryAttempt || 0);
            if(attempt >= maxAttempts) return;
            settings.olapRetryAttempt = attempt + 1;
            notifyFromHeaders(xhr, header(xhr, 'X-OLAP-Sync-Run-ID'));

            window.setTimeout(function()
            {
                window.jQuery.ajax(settings);
            }, delayOf(header(xhr, 'X-OLAP-Sync-Retry-After')) * 1000);
        });
    }

    if(typeof window.fetch !== 'function') return;
    var nativeFetch = window.fetch.bind(window);

    function cloneInput(input)
    {
        if(window.Request && input instanceof window.Request) return input.clone();
        return input;
    }

    function fetchWithRetry(input, init, attempt)
    {
        return nativeFetch(cloneInput(input), init).then(function(response)
        {
            if(!response || response.status !== 409 || response.headers.get('X-OLAP-Sync-Code') !== 'olap_table_syncing') return response;

            notify(response.headers.get('X-OLAP-Sync-Run-ID') || response.headers.get('X-OLAP-Sync-Tables') || 'fetch');
            if(attempt >= maxAttempts) return response;

            var delay = delayOf(response.headers.get('X-OLAP-Sync-Retry-After'));
            return new Promise(function(resolve)
            {
                window.setTimeout(resolve, delay * 1000);
            }).then(function()
            {
                return fetchWithRetry(input, init, attempt + 1);
            });
        });
    }

    window.fetch = function(input, init)
    {
        return fetchWithRetry(input, init, 0);
    };
})(window, document);
