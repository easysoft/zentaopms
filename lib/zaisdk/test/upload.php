#!/usr/bin/env php
<?php
declare(strict_types=1);
/**
 * 上传用例：multipart 字段组装与「相对路径不被误判为文件」的回归。
 *
 * @package zaisdk
 */
require_once __DIR__ . '/bootstrap.php';

/* 造一个临时工作目录，里面存在同名相对路径文件，复现禅道渲染视图 chdir 后的场景。 */
$workDir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'zaisdk-upload-' . uniqid();
mkdir($workDir . '/spec/v1', 0777, true);
file_put_contents($workDir . '/spec/v1/spec_module.yaml', "fields:\n  name: 客户管理\n");
$specFile = $workDir . '/spec/v1/spec_module.yaml';

$cwd = getcwd();
chdir($workDir);

zaiTest::assertTrue(is_file('spec/v1/spec_module.yaml'), '工作目录下确实存在同名相对路径文件');
zaiTest::assertSame(false, zaiTransport::isUploadFile('spec/v1/spec_module.yaml'), '相对路径的普通字段不会被当成上传文件');
zaiTest::assertSame(true, zaiTransport::isUploadFile($specFile), '绝对路径会被当成上传文件');
zaiTest::assertSame(false, zaiTransport::isUploadFile(''), '空字符串不是上传文件');
zaiTest::assertSame(false, zaiTransport::isUploadFile('/no/such/zaisdk/file.yaml'), '不存在的绝对路径不是上传文件');

chdir($cwd);

/* 上传请求：path 为普通字段，file 为带本地路径与文件名的文件字段。 */
zaiFakeTransport::reset();
$client = zaiTestClient();
$client->sessions->uploadFile('s1', array('path' => 'spec/v1/spec_module.yaml', 'file' => $specFile));

$request  = zaiFakeTransport::last();
$formData = $request['request']['formData'] ?? array();
zaiTest::assertSame(true, !empty($request['request']['multipart']), '上传请求使用 multipart');
zaiTest::assertSame('spec/v1/spec_module.yaml', $formData['path'] ?? '', 'path 以普通字符串字段发送');
zaiTest::assertSame(array('path' => $specFile, 'filename' => 'spec_module.yaml'), $formData['file'] ?? array(), 'file 字段带本地路径与文件名');
zaiTest::assertSame(true, str_contains($request['url'], '/v8/sessions/s1/files/upload'), '上传地址正确');

/* 便捷写法：顶层 content 组装成 file 字段。 */
zaiFakeTransport::reset();
zaiTestClient()->sessions->uploadFile('s2', array('path' => 'output/result.txt', 'content' => 'hello', 'filename' => 'result.txt'));
$formData = zaiFakeTransport::last()['request']['formData'] ?? array();
zaiTest::assertSame('output/result.txt', $formData['path'] ?? '', 'content 写法同样保留 path 字段');
zaiTest::assertSame(array('filename' => 'result.txt', 'mime_type' => 'application/octet-stream', 'content' => 'hello'), $formData['file'] ?? array(), 'content 写法组装 file 字段');

unlink($specFile);
rmdir($workDir . '/spec/v1');
rmdir($workDir . '/spec');
rmdir($workDir);

exit(zaiTest::summary('upload'));
