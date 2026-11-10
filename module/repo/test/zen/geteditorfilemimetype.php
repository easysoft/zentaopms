#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

su('admin');
$test = new repoZenTest();

/**

title=测试 repoZen->getEditorFileMimeType();
timeout=0
cid=0

- 执行test模块的getEditorFileMimeTypeTest方法，参数是'png'  @image/png
- 执行test模块的getEditorFileMimeTypeTest方法，参数是'jpg'  @image/jpeg
- 执行test模块的getEditorFileMimeTypeTest方法，参数是'gif'  @image/gif
- 执行test模块的getEditorFileMimeTypeTest方法，参数是'ico'  @image/x-icon
- 执行test模块的getEditorFileMimeTypeTest方法，参数是'bmp'  @image/bmp
- 执行test模块的getEditorFileMimeTypeTest方法，参数是'pdf'  @application/octet-stream

*/

r($test->getEditorFileMimeTypeTest('png')) && p() && e('image/png');
r($test->getEditorFileMimeTypeTest('jpg')) && p() && e('image/jpeg');
r($test->getEditorFileMimeTypeTest('gif')) && p() && e('image/gif');
r($test->getEditorFileMimeTypeTest('ico')) && p() && e('image/x-icon');
r($test->getEditorFileMimeTypeTest('bmp')) && p() && e('image/bmp');
r($test->getEditorFileMimeTypeTest('pdf')) && p() && e('application/octet-stream');
