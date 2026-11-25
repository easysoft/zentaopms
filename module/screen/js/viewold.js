location.hash = '#/chart/preview/' + screen.id;
window.location.replace(window.location.href.toString().replace(window.location.hash, '')+'#/chart/preview/' + screen.id)
window.fetchChartApi = createLink('screen', 'ajaxGetChart', 'screenID=' + screen.id + '&year=' + year + '&month=' + month + '&dept=' + dept + '&account=' + account);
window.fetchMetricDataApi = createLink('screen', 'ajaxGetMetricData');
window.fetchScreenSchemeApi = createLink('screen', 'ajaxGetScreenScheme', 'screenID=' + screen.id + '&year=' + year + '&month=' + month + '&dept=' + dept + '&account=' + account);
window.fetchFilterOptionsApi = createLink('screen', 'ajaxGetFilterOptions');
window.drillModalApi = parent.window.drillModalApi;

/* 预取大屏图表数据，避免逐个等待 ajaxGetChart 返回。 */
(function()
{
    if(!window.fetch || !window.fetchChartApi) return;

    var concurrency = 4;
    var nativeFetch = window.fetch.bind(window);
    var chartCache  = null;

    function chartCacheKey(sourceID, component)
    {
        var config  = component && component.chartConfig ? component.chartConfig : {};
        var filters = Array.isArray(config.filters) ? JSON.stringify(config.filters) : '[]';
        return String(sourceID) + ':' + filters;
    }

    function collectCharts(components, charts, seen)
    {
        if(!Array.isArray(components)) return;

        components.forEach(function(component)
        {
            var config   = component && component.chartConfig ? component.chartConfig : {};
            var sourceID = component && component.sourceID ? component.sourceID : config.sourceID;
            if(sourceID)
            {
                var cacheKey = chartCacheKey(sourceID, component);
                if(!seen[cacheKey])
                {
                    seen[cacheKey] = true;
                    charts.push({
                        sourceID: String(sourceID),
                        type: config.category || component.type || '',
                        component: component,
                        cacheKey: cacheKey
                    });
                }
            }
            if(component && Array.isArray(component.groupList)) collectCharts(component.groupList, charts, seen);
        });
    }

    function loadChart(chart, selectFilter)
    {
        var body = new FormData();
        body.append('sourceID', chart.sourceID);
        body.append('type', chart.type);
        body.append('queryType', 'fetch');
        body.append('selectFilter', selectFilter);
        body.append('component', JSON.stringify(chart.component));

        return nativeFetch(window.fetchChartApi, {
            method: 'POST',
            body: body,
            credentials: 'same-origin'
        }).then(function(response)
        {
            if(!response.ok) return null;
            return response.json();
        }).catch(function()
        {
            return null;
        });
    }

    function prefetchCharts(firstBody)
    {
        var chartData = screen.scheme;
        if(typeof chartData === 'string')
        {
            try
            {
                chartData = JSON.parse(chartData);
            }
            catch(error)
            {
                chartData = null;
            }
        }

        chartCache = new Map();
        if(!chartData || !Array.isArray(chartData.componentList)) return;

        var charts = [];
        collectCharts(chartData.componentList, charts, {});
        if(!charts.length) return;

        var selectFilter = firstBody.get('selectFilter') || '[]';
        var cursor = 0;

        function worker()
        {
            if(cursor >= charts.length) return Promise.resolve();
            var chart = charts[cursor++];
            var promise = loadChart(chart, selectFilter);
            chartCache.set(chart.cacheKey, promise);
            return promise.then(worker);
        }

        for(var index = 0; index < Math.min(concurrency, charts.length); index++) worker();
    }

    function isChartFetch(input, init)
    {
        if(!init || String(init.method || '').toUpperCase() !== 'POST' || !(init.body instanceof FormData)) return false;
        if(init.body.get('queryType') !== 'fetch') return false;

        try
        {
            return new URL(input, window.location.href).href === new URL(window.fetchChartApi, window.location.href).href;
        }
        catch(error)
        {
            return false;
        }
    }

    window.fetch = function(input, init)
    {
        if(!isChartFetch(input, init)) return nativeFetch(input, init);

        var component = null;
        try
        {
            component = init.body.get('component') ? JSON.parse(init.body.get('component')) : null;
        }
        catch(error)
        {
            component = null;
        }

        var sourceID = String(init.body.get('sourceID'));
        var cacheKey = chartCacheKey(sourceID, component);
        if(!chartCache) prefetchCharts(init.body);
        if(!chartCache || !chartCache.has(cacheKey)) return nativeFetch(input, init);

        return chartCache.get(cacheKey).then(function(data)
        {
            if(data === null) return nativeFetch(input, init);
            return new Response(JSON.stringify(data), {
                status: 200,
                headers: {'Content-Type': 'application/json; charset=utf-8'}
            });
        });
    };
})();

$('link[href^="/theme/zui/css"]').remove();
$('link[href^="/theme/default/style.css"]').remove();
