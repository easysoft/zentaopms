#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

su('admin');
$test = new repoZenTest();

$canonicalGet = array(
    'path'   => helper::safe64Encode('src/index.php'),
    'branch' => helper::safe64Encode('main')
);
$specialPathGet = array(
    'path'   => helper::safe64Encode('文档/说明.md'),
    'branch' => helper::safe64Encode('feature/next')
);
$legacyPath = helper::safe64Encode(urlencode('src/index.php'));

/**

title=测试 repoZen->resolveViewParams();
timeout=0
cid=0

- 执行test模块的resolveViewParamsTest方法，参数是$canonicalGet 属性path @src/index.php
- 执行test模块的resolveViewParamsTest方法，参数是$canonicalGet 属性branch @main
- 执行test模块的resolveViewParamsTest方法，参数是$canonicalGet 属性redirect @0
- 执行test模块的resolveViewParamsTest方法，参数是$canonicalGet, $canonicalGet['path'], $canonicalGet['branch'] 属性redirect @0
- 执行test模块的resolveViewParamsTest方法，参数是$canonicalGet, $canonicalGet['path'], $canonicalGet['branch'] 属性path @src/index.php
- 执行test模块的resolveViewParamsTest方法，参数是$canonicalGet, $canonicalGet['path'], $canonicalGet['branch'] 属性branch @main
- 执行test模块的resolveViewParamsTest方法，参数是array 属性redirect @1
- 执行test模块的resolveViewParamsTest方法，参数是array 属性redirectPath @src/index.php
- 执行test模块的resolveViewParamsTest方法，参数是array 属性redirectBranch @main
- 执行test模块的resolveViewParamsTest方法，参数是array 属性path @src/index.php
- 执行test模块的resolveViewParamsTest方法，参数是array 属性branch @release+1
- 执行test模块的resolveViewParamsTest方法，参数是array 属性hasPercent @1
- 执行test模块的filterViewParamsTest方法，参数是$canonicalGet 属性path @src/index.php
- 执行test模块的filterViewParamsTest方法，参数是$canonicalGet 属性branch @main
- 执行test模块的filterViewParamsTest方法，参数是$specialPathGet 属性path @文档/说明.md
- 执行test模块的filterViewParamsTest方法，参数是$specialPathGet 属性branch @feature/next

*/

r($test->resolveViewParamsTest($canonicalGet)) && p('path') && e('src/index.php');
r($test->resolveViewParamsTest($canonicalGet)) && p('branch') && e('main');
r($test->resolveViewParamsTest($canonicalGet)) && p('redirect') && e('0');
r($test->resolveViewParamsTest($canonicalGet, $canonicalGet['path'], $canonicalGet['branch'])) && p('redirect') && e('0');
r($test->resolveViewParamsTest($canonicalGet, $canonicalGet['path'], $canonicalGet['branch'])) && p('path') && e('src/index.php');
r($test->resolveViewParamsTest($canonicalGet, $canonicalGet['path'], $canonicalGet['branch'])) && p('branch') && e('main');
r($test->resolveViewParamsTest(array('repoPath' => $legacyPath), '', helper::safe64Encode('main'))) && p('redirect') && e('1');
r($test->resolveViewParamsTest(array('repoPath' => $legacyPath), '', helper::safe64Encode('main'))) && p('redirectPath') && e('src/index.php');
r($test->resolveViewParamsTest(array('repoPath' => $legacyPath), '', helper::safe64Encode('main'))) && p('redirectBranch') && e('main');
r($test->resolveViewParamsTest(array('path' => helper::safe64Encode('src/index.php#10')))) && p('path') && e('src/index.php');
r($test->resolveViewParamsTest(array('branch' => helper::safe64Encode('release+1')))) && p('branch') && e('release+1');
r($test->resolveViewParamsTest(array('branch' => helper::safe64Encode('release%2F1')))) && p('hasPercent') && e('1');
r($test->filterViewParamsTest($canonicalGet)) && p('path') && e('src/index.php');
r($test->filterViewParamsTest($canonicalGet)) && p('branch') && e('main');
r($test->filterViewParamsTest($specialPathGet)) && p('path') && e('文档/说明.md');
r($test->filterViewParamsTest($specialPathGet)) && p('branch') && e('feature/next');
