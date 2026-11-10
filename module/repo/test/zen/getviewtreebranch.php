#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

/**

title=测试 repoZen->getviewtreebranch();
timeout=0
cid=0

- 显式分支优先于 cookie 分支 @feature/next
- 第二个显式分支优先于 cookie 分支 @release/4.5
- HEAD 使用 cookie 分支 @main
- 没有 cookie 时 HEAD 保持不变 @HEAD
- 显式提交哈希优先于 cookie 分支 @abc1234

*/

su('admin');
$test = new repoZenTest();

r($test->getViewTreeBranchTest('feature/next', 'main')) && p() && e('feature/next'); // 显式分支优先于 cookie 分支
r($test->getViewTreeBranchTest('release/4.5', 'develop')) && p() && e('release/4.5'); // 第二个显式分支优先于 cookie 分支
r($test->getViewTreeBranchTest('HEAD', 'main')) && p() && e('main'); // HEAD 使用 cookie 分支
r($test->getViewTreeBranchTest('HEAD', '')) && p() && e('HEAD'); // 没有 cookie 时 HEAD 保持不变
r($test->getViewTreeBranchTest('abc1234', 'main')) && p() && e('abc1234'); // 显式提交哈希优先于 cookie 分支
