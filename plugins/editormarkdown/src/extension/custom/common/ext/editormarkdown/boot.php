<?php
/* Executed from commonModel::sendHeader() before the controller handles the request. */
if(!isset($this->app) || !is_callable(array('baseFixer', 'stripDataTags'))) return;

/* HTMLPurifier locks its definition on the first field. Register the source attribute
 * through the standard fixer API before that happens, even when a rich field comes first. */
if(!empty($this->config->framework->purifier) && (!empty($_POST) || PHP_SAPI === 'frankenphp'))
{
    baseFixer::stripDataTags('1', '', array('div|data-zt-markdown|Text'));
}

if(defined('RUN_MODE') && RUN_MODE === 'api') return;
$this->app->loadClass('zin', true);
if(!function_exists('zin\context') || !function_exists('zin\onBeforeBuildNode')) return;

$editorMarkdownContext = \zin\context();
if(isset($editorMarkdownContext->pageJS['editorMarkdownDiagrams'])) return;
foreach(array('addJS', 'addCSS', 'addJSVar') as $method)
{
    if(!is_callable(array($editorMarkdownContext, $method))) return;
}
$editorMarkdownContext->addJS(file_get_contents(__DIR__ . '/diagrams.js'), 'editorMarkdownDiagrams');

\zin\onBeforeBuildNode(static function($node)
{
    if(!($node instanceof \zin\editor)) return;
    $context = \zin\context();
    if(isset($context->pageJS['editorMarkdown'])) return;

    global $lang;
    $labels = $lang->editorMarkdown ?? array(
        'rich'    => 'Rich text',
        'preview' => 'Preview',
        'diagram' => 'Insert Mermaid diagram',
        'error'   => 'Unable to load Markdown.'
    );
    $context->addJSVar('editorMarkdownLabels', $labels);
    $context->addCSS(file_get_contents(__DIR__ . '/editor.css'), 'editorMarkdown');
    $context->addJS(file_get_contents(__DIR__ . '/editor.js'), 'editorMarkdown');
});
