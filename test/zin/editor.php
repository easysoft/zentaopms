<?php
/**
 * Offline editor regression test. Run php test/zin/editor.php > /tmp/zentao-editor.html
 * and open the resulting file in a browser. No ZenTao installation or database required.
 */
if(PHP_SAPI !== 'cli') exit;
define('DS', DIRECTORY_SEPARATOR);
$root = dirname(__DIR__, 2);

class html {}
class helper
{
    public static function getBrowser() {return array('name' => 'chrome');}
    public static function createLink() {return '#';}
    public static function import($file) {require_once $file; return true;}
    public static function isRunMode($mode) {return false;}
}

$app = new class
{
    public function getExtensionRoot() {return dirname(__DIR__, 2) . '/plugins/editormarkdown/src/extension/';}
    public function getWebRoot() {return 'www/';}
    public function getClientLang() {return 'zh-cn';}
    public function getModuleName() {return 'story';}
    public function getMethodName() {return 'create';}
    public function loadLang($name) {}
    public function loadClass($name, $static) {require_once dirname(__DIR__, 2) . "/lib/$name/$name.class.php";}
};
$config = (object)array('edition' => 'open', 'vision' => 'rnd', 'clientCache' => false, 'debug' => 0, 'webRoot' => 'www/', 'framework' => (object)array('purifier' => true));
$lang = (object)array('noticePasteImg' => '');
$lang->user = (object)array('saveTemplate' => '保存为模板', 'applyTemplate' => '应用模板', 'tplContentNotEmpty' => '', 'confirmDeleteTemplate' => '');

require $root . '/lib/base/filter/filter.class.php';
require $root . '/lib/zin/zin.class.php';
zin\loadConfig();
zin\contextBegin('editor-test');

/* Submit both fields together. The purifier shares one definition per request. */
$source = "## 验收\n\n**通过** ✅\n\n```mermaid\nflowchart LR\n    A --> B\n```";
$marker = 'data-zt-markdown="' . base64_encode($source) . '"';
$config->allowedTags = '';
$_POST['spec']   = '<p><strong>原文</strong></p>';
$_POST['verify'] = "<div $marker><h2>验收</h2><p><strong>通过</strong> ✅</p><pre><code class=\"language-mermaid\">flowchart LR\n    A --&gt; B\n</code></pre></div>";
$pluginRoot = $app->getExtensionRoot() . 'custom/common/ext/';
require $pluginRoot . 'lang/zh-cn/editormarkdown.php';
require $pluginRoot . 'config/editormarkdown.php';
$common = new class($app, $config)
{
    public function __construct(public $app, public $config) {}
    public function boot()
    {
        include $this->app->getExtensionRoot() . 'custom/common/ext/model/hook/sendheader.editormarkdown.php';
    }
};
$common->boot();
$fixer = new class('post') extends baseFixer
{
    protected $rawconfig = array('spec' => array('control' => 'editor'), 'verify' => array('control' => 'editor'));
};
$story = $fixer->get();
$saved = $story->verify;
if(!str_contains($saved, $marker) || !str_contains($saved, 'class="language-mermaid"')) throw new RuntimeException('Markdown metadata was lost during filtering.');

function field(array $props): string
{
    return zin\editor(zin\set($props))->render();
}
?>
<!doctype html>
<meta charset="utf-8">
<title>ZenTao editor tests</title>
<base href="file://<?= htmlspecialchars(str_replace(DS, '/', $root)) ?>/">
<link rel="stylesheet" href="www/js/zui3/zui.zentao.css">
<link rel="stylesheet" href="lib/zin/wg/editor/css/v1.css">
<style>body {padding: 1rem; overflow: auto;} #result {font-size: 18px; font-weight: bold;}</style>
<script>var config = {skipRedirect: true};</script>
<script src="www/js/zui3/zui.zentao.js"></script>
<script src="www/js/zui3/markdown/marked/marked.min.js"></script>
<script src="www/js/zui3/turndown/turndown.js"></script>
<script src="www/js/zui3/mermaid/mermaid.min.js"></script>
<script src="www/js/zui3/zin.js"></script>
<body>
<div id="result">Running…</div>
<form>
    <input type="hidden" name="tmpSpec">
    <input type="hidden" name="tmpVerify">
    描述 <?= field(array('name' => 'spec', 'value' => $story->spec, 'templateType' => 'story')) ?>
    验收标准 <?= field(array('name' => 'verify')) ?>
    评论 <?= field(array('name' => 'comment', 'value' => $saved)) ?>
</form>
只读 <?= field(array('readonly' => true, 'value' => $saved)) ?>
原生 Markdown <?= field(array('name' => 'nativeMarkdown', 'markdown' => true, 'value' => $source)) ?>
<div id="detail" class="article"></div>
<pre id="plain"><code class="language-mermaid">flowchart LR
    A --&gt; B</code></pre>
<script src="lib/zin/wg/editor/js/v1.js"></script>
<?php
$ctx = zin\context();
if(empty($ctx->pageCSS['editorMarkdown']) || empty($ctx->pageJS['editorMarkdown']) || empty($ctx->pageJS['editorMarkdownDiagrams'])) throw new RuntimeException('Zin resources not registered.');
?>
<style><?= $ctx->pageCSS['editorMarkdown'] ?></style>
<script><?= $ctx->pageJS['editorMarkdownDiagrams'] ?></script>
<script>
<?= zin\js::defineVar('editorMarkdownLabels', $ctx->jsVars['editorMarkdownLabels']) ?>
<?= $ctx->pageJS['editorMarkdown'] ?>
</script>
<script src="plugins/editormarkdown/src/extension/custom/story/ext/js/create/editormarkdown.ui.js"></script>
<script src="www/js/zui3/zen-editor/zeneditor.js"></script>
<script>
document.body.dataset.loadedEditor = true;
const result = document.getElementById('result');
const form   = document.querySelector('form');
const source = <?= json_encode($source) ?>;
const saved  = <?= json_encode($saved) ?>;

function check(ok, message)
{
    if(!ok) throw new Error(message);
}

async function waitFor(test, message)
{
    const deadline = Date.now() + 8000;
    while(!test())
    {
        check(Date.now() < deadline, message);
        await new Promise(resolve => setTimeout(resolve, 30));
    }
}

async function selectMode(field, mode)
{
    field.querySelector('[data-format="' + mode + '"]').click();
    await waitFor(() => field.dataset.editorMode === mode && !field.querySelector('[aria-busy="true"]'), mode);
}

async function run()
{
    const [spec, verify, comment, view, native] = document.querySelectorAll('.editor-container');
    const input = verify.querySelector('textarea');
    const editor = verify.querySelector('zen-editor');
    await waitFor(() => view.querySelector('img.zt-mermaid') && comment.dataset.editorMode === 'markdown', 'Read-only Mermaid');
    await waitFor(() => native.dataset.editorMode === 'markdown', 'Native Markdown initialization');
    check(await native.querySelector('zen-editor').getHTML() === source, 'Native Markdown must remain plain text');
    check(spec.querySelector('[data-format="rich"]').textContent === '富文本', 'Localized toolbar');
    check(!view.querySelector('button') && comment.querySelector('textarea').value === source, 'Source restoration');
    check(new FormData(form).get('comment') === saved, 'Resubmitting an unchanged Markdown field');
    check(spec.dataset.editorMode === 'rich' && verify.dataset.editorMode === 'rich', 'Rich text default');
    const rich = new FormData(form).get('spec');
    await selectMode(spec, 'markdown');
    check(spec.querySelector('textarea').value === '**原文**', 'HTML conversion');
    await selectMode(spec, 'rich');
    check(new FormData(form).get('spec') === rich, 'Unchanged rich text round trip');

    await selectMode(verify, 'markdown');
    verify.querySelector('[data-format="diagram"]').click();
    await waitFor(() => input.value.includes('```mermaid') && !verify.querySelector('[aria-busy="true"]'), 'Insert a Mermaid diagram');
    input.value = source;
    input.dispatchEvent(new Event('input', {bubbles: true}));
    await selectMode(verify, 'preview');
    await waitFor(() => verify.querySelector('img.zt-mermaid'), 'Mermaid preview');
    check(verify.querySelector('.editor-preview strong').textContent === '通过', 'Markdown preview');
    const data = new FormData(form);
    const value = data.get('verify');
    check(data.get('spec') === rich && data.getAll('verify').length === 1, 'Independent form fields');
    check(value === await editor.getHTML() && value.includes('data-zt-markdown=') && !value.includes('data:image/svg'), 'Saved HTML');
    input.dispatchEvent(new Event('change', {bubbles: true}));
    check(form.elements.tmpVerify.value === value, 'Parent story field restoration');
    check(spec.querySelector('.editor-formats .btn-group'), 'Retain story templates');
    const detail = document.getElementById('detail');
    detail.innerHTML = value;
    await waitFor(() => detail.querySelector('img.zt-mermaid'), 'Dynamic detail page');

    check(document.querySelector('#plain code.language-mermaid'), 'Keep unrelated code blocks');
    await editor.setHTML('<p>Rich</p>');
    check(verify.dataset.editorMode === 'rich', 'Apply rich text template');
    await editor.setHTML(value);
    check(input.value === source && verify.dataset.editorMode === 'markdown', 'Apply Markdown template');
    input.value = '<b>text</b>\n\n```mermaid\ninvalid diagram\n```';
    input.dispatchEvent(new Event('input'));
    await selectMode(verify, 'preview');
    await waitFor(() => verify.querySelector('pre[title] code.language-mermaid'), 'Invalid diagram fallback');
    check(!verify.querySelector('.editor-preview b'), 'Escape raw HTML');
    await selectMode(verify, 'markdown');
    input.value = '  ';
    input.dispatchEvent(new Event('input'));
    check(new FormData(form).get('verify') === '', 'Empty Markdown field');
}
run().then(() => result.textContent = 'PASS').catch(error => {result.textContent = 'FAIL ' + error.message; throw error;});
</script>
