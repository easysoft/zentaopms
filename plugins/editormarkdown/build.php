<?php
declare(strict_types=1);
/* Run php plugins/editormarkdown/build.php from the repository root. */
if(PHP_SAPI !== 'cli') exit;
if(!class_exists('ZipArchive')) throw new RuntimeException('Enable the PHP zip extension.');

$code   = 'editormarkdown';
$source = __DIR__ . '/src/';
$dir    = dirname(__DIR__, 2) . '/release';
if(!is_dir($dir) && !mkdir($dir, 0755, true)) throw new RuntimeException("Cannot create $dir");
$output = "$dir/$code.zip";
$common = 'extension/custom/common/ext/';

/* Only ship the manifests and the runtime files, even when the build directory is shared. */
$paths = array(
    'doc/en.yaml',
    'doc/zh-cn.yaml',
    $common . "config/$code.php",
    $common . "model/hook/sendheader.$code.php",
    $common . "$code/boot.php",
    $common . "$code/editor.css",
    $common . "$code/editor.js",
    $common . "$code/diagrams.js",
    "extension/custom/story/ext/js/create/$code.ui.js"
);
foreach(array('zh-cn', 'zh-tw', 'en', 'fr', 'de') as $lang) $paths[] = $common . "lang/$lang/$code.php";
foreach($paths as $path)
{
    if(!is_file($source . $path) || is_link($source . $path)) throw new RuntimeException("Invalid source file: $path");
}

$zip = new ZipArchive();
if($zip->open($output, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) throw new RuntimeException("Cannot create $output");

/* The ZenTao installer derives the prefix to remove from the first ZIP entry. */
if(!$zip->addEmptyDir($code)) throw new RuntimeException('Cannot create package root.');
foreach($paths as $path)
{
    if(!$zip->addFile($source . $path, "$code/$path")) throw new RuntimeException("Cannot package $path");
}
if(!$zip->close()) throw new RuntimeException('Cannot close ZIP.');
echo $output . PHP_EOL;
