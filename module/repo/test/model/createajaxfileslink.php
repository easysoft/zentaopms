#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');
$test = new repoModelTest();

/**

title=测试 repoModel->createAjaxFilesLink();
timeout=0
cid=0

- 执行test模块的createAjaxFilesLinkTest方法，参数是1, 'main', 'src/index.php' 属性branch @main
- 执行test模块的createAjaxFilesLinkTest方法，参数是1, 'main', 'src/index.php' 属性path @src/index.php
- 执行test模块的createAjaxFilesLinkTest方法，参数是1, 'dev/test', 'src/index.php' 属性branch @dev/test
- 执行test模块的createAjaxFilesLinkTest方法，参数是1, 'release+1', '文档/说明.md' 属性path @文档/说明.md
- 执行test模块的createAjaxFilesLinkTest方法，参数是1, 'main', 'src/index.php', 'a+b/c.php' 属性selectFile @a+b/c.php

*/

r($test->createAjaxFilesLinkTest(1, 'main', 'src/index.php')) && p('branch') && e('main');
r($test->createAjaxFilesLinkTest(1, 'main', 'src/index.php')) && p('path') && e('src/index.php');
r($test->createAjaxFilesLinkTest(1, 'dev/test', 'src/index.php')) && p('branch') && e('dev/test');
r($test->createAjaxFilesLinkTest(1, 'release+1', '文档/说明.md')) && p('path') && e('文档/说明.md');
r($test->createAjaxFilesLinkTest(1, 'main', 'src/index.php', 'a+b/c.php')) && p('selectFile') && e('a+b/c.php');
