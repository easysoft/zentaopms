#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');
$test = new repoModelTest();

/**

title=测试 repoModel->isCommitRevision();
timeout=0
cid=0

- 执行test模块的isCommitRevisionTest方法，参数是'6bada47137f46e3b6b3792b397b714e3726e6990'  @1
- 执行test模块的isCommitRevisionTest方法，参数是'6bada47'  @1
- 执行test模块的isCommitRevisionTest方法，参数是'6BADA47137F46E3B6B3792B397B714E3726E6990'  @1
- 执行test模块的isCommitRevisionTest方法，参数是'main'  @0
- 执行test模块的isCommitRevisionTest方法，参数是'cmVsZWFzZS8xLjA='  @0
- 执行test模块的isCommitRevisionTest方法，参数是'HEAD'  @0

*/

r($test->isCommitRevisionTest('6bada47137f46e3b6b3792b397b714e3726e6990')) && p() && e('1');
r($test->isCommitRevisionTest('6bada47')) && p() && e('1');
r($test->isCommitRevisionTest('6BADA47137F46E3B6B3792B397B714E3726E6990')) && p() && e('1');
r($test->isCommitRevisionTest('main')) && p() && e('0');
r($test->isCommitRevisionTest('cmVsZWFzZS8xLjA=')) && p() && e('0');
r($test->isCommitRevisionTest('HEAD')) && p() && e('0');
