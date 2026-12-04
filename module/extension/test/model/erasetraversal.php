#!/usr/bin/env php
<?php

/**

title=测试 extensionModel::erasePackage() 路径穿越防护
timeout=0

- 测试穿越插件代号返回空删除命令 @0
- 测试穿越目标目录未被删除 @1
- 测试穿越插件包路径为空 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
su('admin');

global $tester;
$tester->loadModel('extension');

$originalPkgRoot = $tester->extension->pkgRoot;
$fixtureRoot     = sys_get_temp_dir() . DS . 'v036_erase_' . uniqid();
$fixturePkgRoot  = $fixtureRoot . DS . 'extension' . DS . 'pkg' . DS;
$canaryDir       = $fixtureRoot . DS . 'extension' . DS . 'v036_canary';
$canaryFile      = $canaryDir . DS . 'marker.txt';

mkdir($fixturePkgRoot, 0777, true);
mkdir($canaryDir, 0777, true);
file_put_contents($canaryFile, 'must remain');
$tester->extension->pkgRoot = $fixturePkgRoot;

$removeCommands = $tester->extension->erasePackage('../v036_canary');
$packageFile    = $tester->extension->getPackageFile('../v036_canary');

r(count($removeCommands)) && p() && e('0'); // 测试穿越插件代号返回空删除命令
r(file_exists($canaryFile)) && p() && e('1'); // 测试穿越目标目录未被删除
r($packageFile) && p() && e('0'); // 测试穿越插件包路径为空

$tester->extension->pkgRoot = $originalPkgRoot;
unlink($canaryFile);
rmdir($canaryDir);
rmdir($fixturePkgRoot);
rmdir(dirname($fixturePkgRoot));
rmdir($fixtureRoot);