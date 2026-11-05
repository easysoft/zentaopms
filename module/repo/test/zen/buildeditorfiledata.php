#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

su('admin');
$test = new repoZenTest();

/**

title=测试 repoZen->buildEditorFileData();
timeout=0
cid=0

- 执行test模块的buildEditorFileDataTest方法，参数是'plain text', 'php' 属性type @text
- 执行test模块的buildEditorFileDataTest方法，参数是'plain text', 'php' 属性contents @plain text
- 执行test模块的buildEditorFileDataTest方法，参数是'<svg></svg>', 'svg' 属性type @text
- 执行test模块的buildEditorFileDataTest方法，参数是'image', 'png' 属性type @image
- 执行test模块的buildEditorFileDataTest方法，参数是'', 'png' 属性contents @~~
- 执行test模块的buildEditorFileDataTest方法，参数是'audio', 'mp3' 属性type @audio
- 执行test模块的buildEditorFileDataTest方法，参数是'video', 'mp4' 属性type @video
- 执行test模块的buildEditorFileDataTest方法，参数是'binary', 'pdf' 属性type @other

*/

r($test->buildEditorFileDataTest('plain text', 'php')) && p('type') && e('text');
r($test->buildEditorFileDataTest('plain text', 'php')) && p('contents') && e('plain text');
r($test->buildEditorFileDataTest('<svg></svg>', 'svg')) && p('type') && e('text');
r($test->buildEditorFileDataTest('image', 'png')) && p('type') && e('image');
r($test->buildEditorFileDataTest('', 'png')) && p('contents') && e('~~');
r($test->buildEditorFileDataTest('audio', 'mp3')) && p('type') && e('audio');
r($test->buildEditorFileDataTest('video', 'mp4')) && p('type') && e('video');
r($test->buildEditorFileDataTest('binary', 'pdf')) && p('type') && e('other');
