location.hash = '#/chart/preview/' + screen.id;
window.fetchChartApi = createLink('screen', 'ajaxGetChart', 'screenID=' + screen.id + '&year=' + year + '&month=' + month + '&dept=' + dept + '&account=' + account);
window.fetchMetricDataApi = createLink('screen', 'ajaxGetMetricData');
window.fetchScreenSchemeApi = createLink('screen', 'ajaxGetScreenScheme', 'screenID=' + screen.id + '&year=' + year + '&month=' + month + '&dept=' + dept + '&account=' + account);
window.fetchFilterOptionsApi = createLink('screen', 'ajaxGetFilterOptions');
window.drillModalApi = parent.window.drillModalApi;

/* 预取大屏图表数据，避免逐个等待 ajaxGetChart 返回。 */
(function()
{
    if(!window.fetch || !window.fetchChartApi) return;

    var concurrency = 8;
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

    /*
      TODO【大屏-图表预取-按大屏下拉生成selectFilter】
      现状：预取把第一次 ajaxGetChart 请求体里的 selectFilter 套给所有图表。第一张图没有绑定下拉时，取到的是 []，后面需要筛选的图表也不会带上年份、月份、部门或用户条件。
      设计（伪代码）：
        scheme = 解析 screen.scheme
        screenFilters = {}
        遍历 scheme 的组件（含分组里的 groupList）：
          遇到 key 为 Select、且带 filterCharts 的下拉：
            该 type 尚未记录时，保存为这张大屏的该种下拉   // 年份、月份、部门、用户等，每种只取遍历到的第一个
        预取每张图时：
          selectFilter = []
          对 screenFilters 中的每个下拉：
            该图的 sourceID 写在这个下拉的 filterCharts 里：
              selectFilter 追加 {type, field}             // field 用该图自己的那一项，如 t1.`year`
            否则：
              不追加                                       // 没绑定这个下拉的图不套用
          用这份 selectFilter 请求 ajaxGetChart
        缓存键仍为 sourceID + 图表 filters                 // 保持现有行为
      备注：
        选中的年、月、部门、用户来自页面参数和 fetchChartApi 地址，selectFilter 只提供要比对的列。
        预取时不调用 getSelectValueByChart，前端状态此时未必已经填好。
        同一种下拉出现多个时，用方案遍历顺序中的第一个。
    */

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
