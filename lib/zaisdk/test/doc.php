#!/usr/bin/env php
<?php
declare(strict_types=1);
/**
 * 文档站用例：产物齐全、零外部资源、条目数与 openapi 一致。
 *
 * @package zaisdk
 */
require_once __DIR__ . '/bootstrap.php';

$docDir = __DIR__ . '/../doc';

foreach(array('index.html', 'guide.html', 'api.html', 'assets/style.css', 'assets/app.js') as $file)
{
    zaiTest::assertTrue(is_file($docDir . '/' . $file), "文档站包含 {$file}");
}

foreach(array('index.html', 'guide.html', 'api.html') as $file)
{
    $html = (string)file_get_contents($docDir . '/' . $file);
    zaiTest::assertTrue(stripos($html, '<!doctype html>') === 0, "{$file} 是完整 HTML");
    zaiTest::assertTrue(strpos($html, 'assets/style.css') !== false, "{$file} 引用本地样式");
    zaiTest::assertTrue(strpos($html, 'assets/app.js') !== false, "{$file} 引用本地脚本");
    zaiTest::assertTrue(!preg_match('/<(script|link)[^>]*(src|href)="https?:/i', $html), "{$file} 不引用任何外部资源（可离线打开）");

    /* 主题防闪烁：恢复主题的内联脚本必须在样式表之前 */
    $themeAt = strpos($html, 'zai-doc-theme');
    $cssAt   = strpos($html, 'assets/style.css');
    zaiTest::assertTrue($themeAt !== false && $cssAt !== false && $themeAt < $cssAt, "{$file} 在样式表之前内联恢复主题（避免深色主题闪浅色）");
}

$api = (string)file_get_contents($docDir . '/api.html');
zaiTest::assertSame(72, substr_count($api, 'class="method"'), 'api.html 渲染 72 个方法卡片');
foreach(array_keys(zaiResources::MAP) as $resource)
zaiTest::assertTrue(strpos($api, 'id="' . strtolower($resource) . '"') !== false, "api.html 含资源锚点 {$resource}");

$js = (string)file_get_contents($docDir . '/assets/app.js');
zaiTest::assertSame(72, substr_count($js, '"u":"api.html#'), 'app.js 内联 72 条搜索索引（file:// 可搜索）');
zaiTest::assertTrue(strpos($js, 'ZAI_DOC_INDEX') !== false, 'app.js 内联搜索索引变量');
zaiTest::assertTrue(strpos($js, 'fetch(') === false && strpos($js, 'XMLHttpRequest') === false, 'app.js 不发起网络请求');
zaiTest::assertSame(72, substr_count($js, '"s":"'), 'app.js 每条索引都带中文标题（可中文搜索）');
zaiTest::assertTrue(strpos($js, '"u":"api.html#sessions-uploadfile","s":"上传会话文件","m":"sessions->uploadFile","h":"POST"') !== false, 'app.js 索引字段含标题/方法名/HTTP 方法');
zaiTest::assertTrue(strpos($js, 'firstLink.getAttribute(\'href\')') !== false, 'app.js 支持回车打开首个命中');
zaiTest::assertTrue(strpos($js, "split(/\\s+/)") !== false, 'app.js 支持空格分隔的多关键词（AND 匹配）');
zaiTest::assertTrue(strpos($js, 'function highlightPhp()') !== false && strpos($js, "['comment', 'string', 'var', 'number', 'keyword', 'func', 'punct']") !== false, 'app.js 含 PHP 语法高亮（零依赖内联分词器）');
zaiTest::assertTrue(strpos($js, 'function filterResourceNav(') !== false, 'app.js 搜索时联动过滤资源导航');
foreach(array('index.html', 'guide.html', 'api.html') as $file)
zaiTest::assertTrue(strpos((string)file_get_contents($docDir . '/' . $file), 'id="search-results"') !== false, "{$file} 含搜索候选项容器（三页均可搜索）");
zaiTest::assertTrue(strpos($api, 'data-resource="') !== false, 'api.html 的资源索引带 data-resource（供搜索联动）');

$index = (string)file_get_contents($docDir . '/index.html');
zaiTest::assertTrue(strpos($index, 'zaiSdk::client') !== false, 'index.html 含快速开始示例');
$modelsNote = '本 SDK 统一为 {models}';
zaiTest::assertTrue(strpos($api, $modelsNote) !== false, 'api.html 注明 models 的响应统一方式');
zaiTest::assertTrue(strpos($api, '真实服务返回裸数组') !== false, 'api.html 注明规范与真实服务的形状差异');
zaiTest::assertTrue(strpos($api, 'all 为查询参数') !== false, 'api.html 注明 all 的取值与实现方');

/* 接口说明必须是中文：每个方法标题都含中文字符 */
preg_match_all('#<h3>(.*?)</h3>#s', $api, $matches);
$englishTitles = array();
foreach($matches[1] as $title)
{
    $plain = trim(strip_tags($title));
    if(!preg_match('/[\x{4e00}-\x{9fa5}]/u', $plain)) $englishTitles[] = $plain;
}
zaiTest::assertSame(72, count($matches[1]), 'api.html 含 72 个方法标题');
zaiTest::assertSame(array(), $englishTitles, 'api.html 方法标题均为中文');

/* 字段说明也必须是中文（说明列不允许残留英文） */
$dom = new DOMDocument();
libxml_use_internal_errors(true);
$dom->loadHTML('<?xml encoding="utf-8">' . $api);
libxml_clear_errors();
$englishCells = array();
foreach((new DOMXPath($dom))->query('//tr') as $row)
{
    $cells = $row->getElementsByTagName('td');
    if($cells->length < 4) continue;
    $text = trim($cells->item(3)->textContent);
    if($text === '' || $text === '—') continue;
    if(!preg_match('/[\x{4e00}-\x{9fa5}]/u', $text)) $englishCells[] = mb_substr($text, 0, 60);
}
zaiTest::assertSame(array(), $englishCells, 'api.html 字段说明均为中文');
$guide = (string)file_get_contents($docDir . '/guide.html');
foreach(array('authentication', 'invalid-response', 'text/event-stream', 'fromSetting') as $needle)
zaiTest::assertTrue(strpos($guide, $needle) !== false, "guide.html 覆盖 {$needle}");

exit(zaiTest::summary('doc'));
