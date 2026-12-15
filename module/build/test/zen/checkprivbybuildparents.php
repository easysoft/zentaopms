#!/usr/bin/env php
<?php

/**

title=测试 buildZen::checkPrivByBuildParents();
timeout=0
cid=166176

- 执行buildTest模块的checkPrivByBuildParentsTest方法，参数是$parents  @1
- 执行buildTest模块的checkPrivByBuildParentsTest方法，参数是$parents  @0
- 执行buildTest模块的checkPrivByBuildParentsTest方法，参数是$parents  @0
- 执行buildTest模块的checkPrivByBuildParentsTest方法，参数是$parents  @0
- 执行buildTest模块的checkPrivByBuildParentsTest方法，参数是$parents  @1
- 执行buildTest模块的checkPrivByBuildParentsTest方法，参数是$parents  @1
- 执行buildTest模块的checkPrivByBuildParentsTest方法，参数是$parents  @1
- 执行buildTest模块的checkPrivByBuildParentsTest方法，参数是$parents  @0
- 执行buildTest模块的checkPrivByBuildParentsTest方法，参数是$parents  @0
- 执行buildTest模块的checkPrivByBuildParentsTest方法，参数是$parents  @0
- 执行buildTest模块的checkPrivByBuildParentsTest方法，参数是$emptyParents  @1
- 执行buildTest模块的checkPrivByBuildParentsTest方法，参数是$parents  @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

$build = zenData('build');
$build->id->range('1-3');
$build->project->range('1,2,1');
$build->execution->range('11,12,11');
$build->product->range('1');
$build->name->range('Build{3}');
$build->deleted->range('0');
$build->gen(3);

zenData('product')->gen(2);

global $tester;
su('user1');
$tester->app->user->admin          = false;
$tester->app->user->view           = new stdclass();
$tester->app->user->view->projects = '1';
$tester->app->user->view->sprints  = '11';
$tester->app->user->view->products = '1';

$buildTest = new buildZenTest();

$parents = new stdclass();
$parents->project   = 1;
$parents->execution = 11;
$parents->product   = 1;
$parents->builds    = '';
r($buildTest->checkPrivByBuildParentsTest($parents)) && p() && e('1');

$parents->project = 2;
r($buildTest->checkPrivByBuildParentsTest($parents)) && p() && e('0');

$parents->project   = 1;
$parents->execution = 12;
r($buildTest->checkPrivByBuildParentsTest($parents)) && p() && e('0');

$parents->execution = 11;
$parents->product   = 2;
r($buildTest->checkPrivByBuildParentsTest($parents)) && p() && e('0');

$parents->product = 1;
$parents->builds  = '1';
r($buildTest->checkPrivByBuildParentsTest($parents)) && p() && e('1');

$parents->builds = '1,3';
r($buildTest->checkPrivByBuildParentsTest($parents)) && p() && e('1');

$parents->builds = '1,1';
r($buildTest->checkPrivByBuildParentsTest($parents)) && p() && e('1');

$parents->builds = '1,2';
r($buildTest->checkPrivByBuildParentsTest($parents)) && p() && e('0');

$parents->builds = '1,999';
r($buildTest->checkPrivByBuildParentsTest($parents)) && p() && e('0');

$parents->builds = '999';
r($buildTest->checkPrivByBuildParentsTest($parents)) && p() && e('0');

$emptyParents = new stdclass();
$emptyParents->project   = 0;
$emptyParents->execution = 0;
$emptyParents->product   = 0;
$emptyParents->builds    = '';
r($buildTest->checkPrivByBuildParentsTest($emptyParents)) && p() && e('1');

$parents->project = 2;
$parents->builds  = '';
$tester->app->user->admin = true;
r($buildTest->checkPrivByBuildParentsTest($parents)) && p() && e('1');