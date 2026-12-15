#!/usr/bin/env php
<?php
declare(strict_types=1);
/**
 * ZAI SDK 离线测试入口：依次执行 test/ 下的用例，任一失败则退出码非 0。
 *
 * 用法：php lib/zaisdk/test/run.php
 *
 * @package zaisdk
 */
$dir   = __DIR__;
$files = array();
foreach((array)glob($dir . '/*.php') as $file)
{
    $name = basename($file);
    if(in_array($name, array('run.php', 'bootstrap.php'), true)) continue;
    $files[] = $file;
}
sort($files);

$failed = 0;
foreach($files as $file)
{
    echo "== " . basename($file) . "\n";
    $command = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($file) . ' 2>&1';
    $output  = array();
    $code    = 0;
    exec($command, $output, $code);
    echo implode("\n", $output) . "\n";
    if($code !== 0) $failed++;
}

if($failed)
{
    echo "✗ ZAI SDK 测试失败：{$failed} 个用例未通过\n";
    exit(1);
}
echo "✓ ZAI SDK 全部用例通过\n";
exit(0);
