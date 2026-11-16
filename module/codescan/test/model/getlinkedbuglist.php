#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');
zenData('bug')->gen(0);

/**

title=测试 codescanModel->getLinkedBugList();
timeout=0
cid=0

- 执行test模块的getlinkedbuglistTest方法  @0
- 执行test模块的getlinkedbuglistTest方法，参数是array  @0
- 执行test模块的getlinkedbuglistTest方法，参数是array  @0
- 执行test模块的getlinkedbuglistTest方法，参数是1, 'active'  @0
- 执行test模块的getlinkedbuglistTest方法，参数是0, 'resolved'  @0

*/

$test = new codescanModelTest();

r($test->getlinkedbuglistTest()) && p() && e('0');
r($test->getlinkedbuglistTest(array())) && p() && e('0');
r($test->getlinkedbuglistTest(array(1, 2, 3))) && p() && e('0');
r($test->getlinkedbuglistTest(1, 'active')) && p() && e('0');
r($test->getlinkedbuglistTest(0, 'resolved')) && p() && e('0');