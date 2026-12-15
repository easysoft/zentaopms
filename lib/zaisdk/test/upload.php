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

/* 技能压缩包使用 bundle 字段，不能被序列化为普通 JSON 文本。 */
foreach(array('v8' => zaiTestClient(), 'v1/zai' => zaiTestV1Client()) as $profile => $skillClient)
{
    $bundle = new CURLFile($specFile, 'application/zip', 'skill.zip');
    foreach(array('validateBundle', 'publishRevision') as $method)
    {
        zaiFakeTransport::reset();
        $body = array('bundle' => $bundle, 'changelog' => '变更说明');
        if($method === 'validateBundle') $skillClient->skills->validateBundle($body);
        else $skillClient->skills->publishRevision('skill-1', $body);

        $request  = zaiFakeTransport::last()['request'];
        $formData = $request['formData'];
        zaiTest::assertTrue(!empty($request['multipart']), "{$profile} {$method} 使用 multipart");
        zaiTest::assertSame($bundle, $formData['bundle'], "{$profile} {$method} 保留 CURLFile 文件对象");
        zaiTest::assertSame('变更说明', $formData['changelog'], "{$profile} {$method} 保留普通表单字段");
    }

    $skillClient->skills->validateBundle(array('bundle' => $specFile));
    $formData = zaiFakeTransport::last()['request']['formData'];
    zaiTest::assertSame(array('path' => $specFile, 'filename' => 'spec_module.yaml'), $formData['bundle'], "{$profile} bundle 支持本地文件路径");

    $inlineBundle = array('filename' => 'skill.zip', 'mime_type' => 'application/zip', 'content' => "PK\0\xff");
    $skillClient->skills->publishRevision('skill-1', array('bundle' => $inlineBundle));
    $formData = zaiFakeTransport::last()['request']['formData'];
    zaiTest::assertSame($inlineBundle, $formData['bundle'], "{$profile} bundle 保留二进制内容及文件元数据");

    zaiTest::assertThrows(zaiClientError::INVALID_INPUT, function() use ($skillClient) {
        $skillClient->skills->validateBundle(array('bundle' => false));
    }, "{$profile} bundle 拒绝不支持的文件类型");
}

unlink($specFile);
rmdir($workDir . '/spec/v1');
rmdir($workDir . '/spec');
rmdir($workDir);

exit(zaiTest::summary('upload'));
