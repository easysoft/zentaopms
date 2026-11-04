<?php
declare(strict_types=1);
/**
 * The isolated browser fixture for natural-language query of ZenTaoPMS.
 *
 * @copyright Copyright 2009-2026 禅道软件（青岛）有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license   ZPL(https://zpl.pub/page/zplv12.html)
 * @package   dataview
 */
/* 仅供 CLI 生成测试页面，避免成为可访问的 Web 测试接口。 */
/* Render through CLI only, without exposing a web test endpoint. */
if(PHP_SAPI !== 'cli') exit;
set_error_handler(function(int $severity, string $message, string $file, int $line): never
{
    throw new ErrorException($message, 0, $severity, $file, $line);
});

$case = $argv[1] ?? 'current';
if(!in_array($case, array('legacy', 'current', 'external', 'disabled', 'missing'), true)) throw new InvalidArgumentException('Unknown browser case.');

class js
{
    public static function set(string $name, mixed $value): void
    {
        echo '<script>var ' . $name . '=' . json_encode($value, JSON_HEX_TAG) . ';</script>';
    }
}

class html
{
    public static function textarea(string $name, string $value, string $attributes): string
    {
        return '<textarea id="' . $name . '" name="' . $name . '" ' . $attributes . '>' . htmlspecialchars($value, ENT_QUOTES) . '</textarea>';
    }
    public static function input(...$args): string {return '';}
    public static function select(...$args): string {return '';}
}

class naturalLanguageQueryFixtureApp
{
    public string $rawModule = 'chart';
    public object $cookie;
    public function __construct(public string $moduleRoot) {$this->cookie = (object)array('theme' => 'default');}
    public function getClientLang(): string {return 'zh-cn';}
    public function loadLang(string $module): void {}
    public function getModuleRoot(): string {return $this->moduleRoot;}
    public function getModuleName(): string {return 'chart';}
}

class naturalLanguageQueryFixture
{
    public object $app;
    public object $config;

    public function __construct(string $moduleRoot)
    {
        $this->app = new naturalLanguageQueryFixtureApp($moduleRoot);
        $this->config = (object)array('edition' => 'biz');
    }

    public function loadModel(string $module): object
    {
        return new class {public function getTableFields(): array {return array();}};
    }

    /**
     * 渲染生产查询模板，替换框架及业务数据依赖。
     * Render the production query template with framework and data doubles.
     */
    public function render(string $case, string $moduleRoot): void
    {
        $lang = new stdclass();
        foreach(array('dataview', 'product', 'story', 'build', 'release', 'bug', 'project', 'task', 'execution', 'doc') as $module) $lang->$module = (object)array('common' => $module);
        $lang->dataview->error = new stdclass();
        $lang->productCommon = 'product';
        $lang->executionCommon = 'execution';
        $lang->close = '关闭';
        include $moduleRoot . 'dataview/lang/zh-cn.php';
        $config = (object)array('langs' => array());
        $naturalLanguageConfig = array('enabled' => $case !== 'disabled', 'mode' => 'builder', 'contextType' => 'chart', 'contextID' => 'fixture', 'applyCallback' => 'applyFixtureSQL', 'queryCallback' => 'query', 'maxLength' => 1000);
        include $moduleRoot . 'dataview/view/querybase.html.php';
    }
}

$repoRoot   = dirname(__DIR__, 4) . '/';
$moduleRoot = $repoRoot . 'module/';
$assetRoot  = $case === 'missing' ? sys_get_temp_dir() . '/bi-missing-' . bin2hex(random_bytes(8)) . '/' : $moduleRoot;
?>
<!doctype html>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Natural-language query browser regression</title>
<style><?php include $repoRoot . 'www/theme/zui/css/min.css';?></style>
<script><?php include $repoRoot . 'www/js/jquery/lib.js';?></script>
<script>
const fixtureCase = <?php echo json_encode($case);?>;
window.DataStorage = {mode: 'builder', fieldSettings: {}, langs: {}, driver: 'mysql', pageID: 1};
</script>
<?php (new naturalLanguageQueryFixture($assetRoot))->render($case, $moduleRoot);?>
<iframe id="sqlbuilder" title="SQL builder fixture" style="width: 100%;" srcdoc="SQL builder"></iframe>
<button id="changeMode" type="button">切换模式</button>
<button id="runTests" type="button">运行浏览器回归</button>
<ol id="testResults" data-status="ready"></ol>
<script><?php include $moduleRoot . 'dataview/js/querybase.js';?></script>
<script>
/* AI 和查询边界使用替身；被测模板、样式、异步与模式状态机均为生产代码。 */
/* Double only AI and query boundaries; exercise production markup, styles and state. */
const pendingGenerations = [];
const chats = new Map();
let queryCount = 0;
let generationCount = 0;
window.checkZAIPanel = () => ({store: {
    reactions: {getAgent: () => ({getPrompt: () => 'Fixture', getTools: () => [{name: 'getZentaoDatabaseTables'}, {name: 'getZentaoDatabaseTable'}]})},
    createChat: async options => {const id = String(++generationCount); chats.set(id, options); return id;},
    getChat: id => chats.get(id),
    postMessage: message => new Promise((resolve, reject) => pendingGenerations.push({id: message.chat, resolve, reject})),
    stopGenerating: () => {},
    deleteChat: async id => chats.delete(id)
}});
window.query = function() {queryCount++; return $.Deferred().resolve().promise();};
window.applyFixtureSQL = function(sql) {$('#sql').val(sql).trigger('input').trigger('change');};

function switchFixtureMode()
{
    DataStorage.mode = DataStorage.mode === 'builder' ? 'text' : 'builder';
    if(fixtureCase !== 'legacy' && window.biNaturalLanguageQuery) biNaturalLanguageQuery.setMode($('#queryPanel'), DataStorage.mode);
    $('#queryPanel').attr('data-mode', DataStorage.mode);
    $('#sql').toggleClass('hidden', DataStorage.mode !== 'text');
    $('#sqlbuilder').toggleClass('hidden', DataStorage.mode === 'text');
}

function checkBrowser(name, passed)
{
    if(!passed) throw new Error(name);
    $('<li>').text('PASS: ' + name).appendTo('#testResults');
}

function visible(selector) {return document.querySelector(selector).getClientRects().length > 0;}
function clickBrowser(selector) {document.querySelector(selector).click();}
function waitForBrowser(condition)
{
    return new Promise((resolve, reject) =>
    {
        const deadline = Date.now() + 3000;
        const poll = () => condition() ? resolve() : (Date.now() >= deadline ? reject(new Error('Browser state timed out')) : setTimeout(poll, 10));
        poll();
    });
}

function completeGeneration(failed)
{
    const request = pendingGenerations.shift();
    if(failed) return request.reject(new Error('Fixture failure'));
    chats.get(request.id).tools.find(tool => tool.name === 'generateSql').fn({sql: 'SELECT ' + request.id + ' AS fixture_result'});
    request.resolve();
}

async function checkAsyncModeChanges()
{
    $('#naturalLanguagePrompt').val('统计 Bug').trigger('input');
    clickBrowser('.natural-language-query-button');
    await waitForBrowser(() => pendingGenerations.length === 1);
    clickBrowser('#changeMode');
    clickBrowser('#changeMode');
    clickBrowser('.natural-language-query-button');
    await waitForBrowser(() => pendingGenerations.length === 2);
    completeGeneration(false);
    await waitForBrowser(() => !chats.has('1'));
    checkBrowser('Old generation cannot fill SQL or query', $('#sql').val() === '' && queryCount === 0);
    completeGeneration(false);
    await waitForBrowser(() => queryCount === 1 && $('#queryPanel').attr('data-natural-language-phase') === 'idle');
    checkBrowser('New generation fills SQL and queries', $('#sql').val() === 'SELECT 2 AS fixture_result');
    clickBrowser('.natural-language-query-button');
    await waitForBrowser(() => pendingGenerations.length === 1);
    completeGeneration(true);
    await waitForBrowser(() => !$('.query-error').hasClass('hidden'));
    checkBrowser('Failure restores the query button', !$('.natural-language-query-button').prop('disabled'));
    $('#naturalLanguagePrompt').val('重新统计').trigger('input');
    checkBrowser('Input clears the old error', $('.query-error').hasClass('hidden'));
}

async function runBrowserTests()
{
    $('#testResults').empty().attr('data-status', 'running');
    $('#runTests').prop('disabled', true);
    try
    {
        checkBrowser('Builder iframe is visible', visible('#sqlbuilder'));
        if(fixtureCase === 'external') checkBrowser('Inactive editor leaves no blank space', document.querySelector('.natural-language-editor-layout').getBoundingClientRect().height === 0);
        clickBrowser('#changeMode');
        checkBrowser('Text mode exposes SQL', visible('#sql') && !visible('#sqlbuilder'));
        if(fixtureCase === 'disabled' || fixtureCase === 'missing')
        {
            checkBrowser('Unavailable AI degrades to SQL', $('.natural-language-input').length === 0);
            clickBrowser('.query');
            checkBrowser('Ordinary query still works', queryCount === 1);
        }
        else
        {
            /* 尊重小屏默认折叠及已有偏好，先通过真实控件展开。 */
            /* Expand through the control when responsive defaults or preferences collapse it. */
            if($('.natural-language-toggle').attr('aria-expanded') === 'false') clickBrowser('.natural-language-toggle');
            checkBrowser('Text mode exposes natural language', visible('#naturalLanguagePrompt'));
            clickBrowser('.natural-language-toggle');
            checkBrowser('Collapsed input exits layout', !visible('#naturalLanguagePrompt'));
            clickBrowser('.natural-language-toggle');
            clickBrowser('#changeMode');
            checkBrowser('Builder hides AI but keeps iframe', !visible('#naturalLanguagePrompt') && visible('#sqlbuilder'));
            clickBrowser('#changeMode');
            if(fixtureCase !== 'legacy') await checkAsyncModeChanges();
        }
        $('#testResults').attr('data-status', 'passed');
    }
    catch(error)
    {
        $('<li>').text('FAIL: ' + error.message).appendTo('#testResults');
        $('#testResults').attr('data-status', 'failed');
    }
}

$(function()
{
    const $layout = $('.natural-language-editor-layout');
    (fixtureCase === 'external' && $layout.length ? $layout : $('#sql')).after($('#sqlbuilder'));
    $('#sql').addClass('hidden');
    $('#changeMode').on('click', switchFixtureMode);
    $('#runTests').on('click', runBrowserTests);
});
</script>
