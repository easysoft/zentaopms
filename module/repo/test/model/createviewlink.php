#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');
$test = new repoModelTest();

/**

title=测试 repoModel->createViewLink();
timeout=0
cid=0

- 执行test模块的createViewLinkTest方法，参数是1, '', 'main' 属性branch @main
- 执行test模块的createViewLinkTest方法，参数是1, 'src/index.php', 'main' 属性path @src/index.php
- 执行test模块的createViewLinkTest方法，参数是1, 'src/index.php', 'release/1.0' 属性branch @release/1.0
- 执行test模块的createViewLinkTest方法，参数是1, '', 'main' 属性path @~~
- 执行test模块的createViewLinkTest方法，参数是1, '文档/说明.md', 'main' 属性path @文档/说明.md
- 执行test模块的createViewLinkTest方法，参数是1, 'src/index.php', 'main', 0, array 属性showBug @1
- 执行test模块的createViewLinkTest方法，参数是1, 'src/index.php', 'main' 属性legacy @0
- 执行test模块的createViewLinkTidTest方法  @1
- 执行test模块的createViewLinkApiTest方法  @html

*/

r($test->createViewLinkTest(1, '', 'main')) && p('branch') && e('main');
r($test->createViewLinkTest(1, 'src/index.php', 'main')) && p('path') && e('src/index.php');
r($test->createViewLinkTest(1, 'src/index.php', 'release/1.0')) && p('branch') && e('release/1.0');
r($test->createViewLinkTest(1, '', 'main')) && p('path') && e('~~');
r($test->createViewLinkTest(1, '文档/说明.md', 'main')) && p('path') && e('文档/说明.md');
r($test->createViewLinkTest(1, 'src/index.php', 'main', 0, array('showBug' => 1))) && p('showBug') && e('1');
r($test->createViewLinkTest(1, 'src/index.php', 'main')) && p('legacy') && e('0');
r($test->createViewLinkTidTest()) && p() && e('1');
r($test->createViewLinkApiTest()) && p() && e('html');
