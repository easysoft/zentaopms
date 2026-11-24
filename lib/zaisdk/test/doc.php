#!/usr/bin/env php
<?php
declare(strict_types=1);
/**
 * 双协议文档站用例：两份资源计数、离线资源与协议切换。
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
    zaiTest::assertTrue(!preg_match('/<(script|link)[^>]*(src|href)="https?:/i', $html), "{$file} 不引用外部资源");
    zaiTest::assertTrue(strpos($html, 'id="search-results"') !== false, "{$file} 含搜索候选项容器");
    zaiTest::assertTrue(strpos($html, 'id="profile"') !== false, "{$file} 含协议选择器");
}

$api = (string)file_get_contents($docDir . '/api.html');
zaiTest::assertSame(238, substr_count($api, 'class="method"'), 'api.html 渲染 238 个方法卡片');
zaiTest::assertTrue(strpos($api, 'data-profile="1.3"') !== false && strpos($api, 'data-profile="2.0"') !== false, 'api.html 标记两套协议');
zaiTest::assertTrue(strpos($api, 'data-resource="coding.turns"') !== false, 'api.html 含 2.0 嵌套资源锚点');
zaiTest::assertTrue(strpos($api, 'data-resource="settings.models"') !== false, 'api.html 含 settings.models 资源锚点');
zaiTest::assertTrue(strpos($api, 'id=model_id') !== false, 'api.html 说明模型兼容字段');
zaiTest::assertTrue(strpos($api, '响应归一化按各协议自己的 OpenAPI 表处理') !== false, 'api.html 说明分协议响应包装');
zaiTest::assertTrue(strpos($api, 'all') !== false && strpos($api, '服务端实现') !== false, 'api.html 说明 1.3 all 参数');
zaiTest::assertSame(238, substr_count($api, 'class="method-description"'), '每个接口都渲染中文接口描述');
zaiTest::assertSame(238, substr_count($api, '<h4>调用签名</h4>'), '每个方法都渲染调用签名');
zaiTest::assertSame(238, substr_count($api, '<h4>调用示例</h4>'), '每个方法都渲染可执行示例');
zaiTest::assertSame(238, substr_count($api, '<h4>返回结构'), '每个方法都渲染返回结构');
zaiTest::assertTrue(substr_count($api, 'class="table-wrap"') > 500, 'api.html 渲染请求/响应字段表');
zaiTest::assertTrue(strpos($api, '<details><summary>展开</summary>') !== false, '嵌套字段可折叠展开');
zaiTest::assertTrue(strpos($api, '<h4>路径参数</h4>') !== false, '有路径参数的方法渲染参数表');
zaiTest::assertTrue(strpos($api, '<h4>查询参数</h4>') !== false, '有查询参数的方法渲染参数表');

$dom = new DOMDocument();
libxml_use_internal_errors(true);
$dom->loadHTML('<?xml encoding="utf-8">' . $api);
libxml_clear_errors();
$descriptions = (new DOMXPath($dom))->query('//p[contains(@class,"method-description")]');
$nonChineseDescriptions = array();
foreach($descriptions as $description)
{
    if(!preg_match('/\p{Han}/u', $description->textContent)) $nonChineseDescriptions[] = trim($description->textContent);
}
zaiTest::assertSame(238, $descriptions->length, 'DOM 中可读取 238 条接口描述');
zaiTest::assertSame(array(), $nonChineseDescriptions, '接口描述全部含中文');

$js = (string)file_get_contents($docDir . '/assets/app.js');
zaiTest::assertSame(238, substr_count($js, '"u":"api.html#'), 'app.js 内联 238 条搜索索引');
zaiTest::assertSame(238, substr_count($js, '"s":"'), 'app.js 每条索引都带标题');
zaiTest::assertTrue(strpos($js, 'ZAI_DOC_INDEX') !== false, 'app.js 内联搜索索引变量');
zaiTest::assertTrue(strpos($js, 'fetch(') === false && strpos($js, 'XMLHttpRequest') === false, 'app.js 不发起网络请求');
zaiTest::assertTrue(strpos($js, '"u":"api.html#2-0-coding-turns-start"') !== false, 'app.js 含 coding.turns.start 索引');
zaiTest::assertTrue(strpos($js, 'profileSelect.onchange') !== false, 'app.js 支持协议切换');
zaiTest::assertTrue(strpos($js, 'function highlightPhp()') !== false, 'app.js 含 PHP 语法高亮');
zaiTest::assertTrue(strpos($js, 'function filterApi(terms)') !== false, 'app.js 支持按方法搜索过滤');
zaiTest::assertTrue(strpos($js, 'firstLink.getAttribute') !== false, 'app.js 支持回车打开首个命中');

$index = (string)file_get_contents($docDir . '/index.html');
zaiTest::assertTrue(strpos($index, 'zaiSdk::fromSetting') !== false, 'index.html 含快速开始示例');
zaiTest::assertTrue(strpos($index, '29 类逻辑资源') !== false, 'index.html 含双协议能力对照');
zaiTest::assertTrue(strpos($index, 'ZAI 2.0.0') !== false, 'index.html 使用 ZAI 2.0.0 版本名');
$guide = (string)file_get_contents($docDir . '/guide.html');
foreach(array('authentication', 'invalid-response', 'text/event-stream', 'signing_secret', 'invalidate') as $needle)
{
    zaiTest::assertTrue(strpos($guide, $needle) !== false, "guide.html 覆盖 {$needle}");
}

foreach(array('../zairesources13.class.php', '../zairesources20.class.php') as $file)
{
    $source = (string)file_get_contents(__DIR__ . '/' . $file);
    zaiTest::assertTrue(strpos($source, '@spec-sha256') !== false, basename($file) . ' 记录规范哈希');
    zaiTest::assertTrue(strpos($source, 'public const MAP') !== false, basename($file) . ' 含公开资源映射');
    zaiTest::assertTrue(strpos($source, 'public const RESPONSE_NORMALIZE') !== false, basename($file) . ' 含协议响应包装表');
}

exit(zaiTest::summary('doc'));
