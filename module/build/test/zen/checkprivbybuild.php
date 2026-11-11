#!/usr/bin/env php
<?php

/**

title=测试 buildZen::checkPrivByBuild();
timeout=0
cid=166175

- 执行buildTest模块的checkPrivByBuildTest方法，参数是1  @1
- 执行buildTest模块的checkPrivByBuildTest方法，参数是2  @1
- 执行buildTest模块的checkPrivByBuildTest方法，参数是3  @0
- 执行buildTest模块的checkPrivByBuildTest方法，参数是4  @0
- 执行buildTest模块的checkPrivByBuildTest方法，参数是5  @0
- 执行buildTest模块的checkPrivByBuildTest方法，参数是999  @0
- 执行buildTest模块的checkPrivByBuildTest方法，参数是3  @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

$build = zenData('build');
$build->id->range('1-5');
$build->project->range('1,1,2,0,1');
$build->execution->range('11,0,12,0,12');
$build->product->range('1');
$build->name->range('Build{5}');
$build->deleted->range('0');
$build->gen(5);

zenData('product')->gen(2);

global $tester;
su('user1');
$tester->app->user->admin       = false;
$tester->app->user->view        = new stdclass();
$tester->app->user->view->projects = '1';
$tester->app->user->view->sprints  = '11';
$tester->app->user->view->products = '1';

$buildTest = new buildZenTest();

r($buildTest->checkPrivByBuildTest(1)) && p() && e('1');
r($buildTest->checkPrivByBuildTest(2)) && p() && e('1');
r($buildTest->checkPrivByBuildTest(3)) && p() && e('0');
r($buildTest->checkPrivByBuildTest(4)) && p() && e('0');
r($buildTest->checkPrivByBuildTest(5)) && p() && e('0');
r($buildTest->checkPrivByBuildTest(999)) && p() && e('0');

$tester->app->user->admin = true;
r($buildTest->checkPrivByBuildTest(3)) && p() && e('1');