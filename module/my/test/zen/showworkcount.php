#!/usr/bin/env php
<?php
/**

title=测试 myZen::showWorkCount();
timeout=0
cid=17316

- 测试指派给admin的task数量 @0
- 测试指派给admin的story数量 @0
- 测试指派给admin的bug数量 @10
- 测试指派给admin的testcase数量 @2
- 测试指派给admin的testtask数量 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

zenData('task')->gen(10);
zenData('story')->gen(10);
zenData('bug')->gen(10);
zenData('case')->gen(10);
zenData('testrun')->gen(10);
zenData('testtask')->gen(10);
zenData('user')->gen(10);
zenData('product')->gen(5);
zenData('project')->gen(5);

su('admin');

global $tester;
$tester->app->rawModule  = 'my';
$tester->app->rawMethod  = 'work';
$tester->app->tab        = 'my';
$tester->app->moduleName = 'my';
$tester->app->methodName = 'work';

$myTest = new myZenTest();

r($myTest->showWorkCountTest('all', 0, 20, 1)) && p('task')     && e('0');  // 测试指派给admin的task数量
r($myTest->showWorkCountTest('all', 0, 20, 1)) && p('story')    && e('0');  // 测试指派给admin的story数量
r($myTest->showWorkCountTest('all', 0, 20, 1)) && p('bug')      && e('10'); // 测试指派给admin的bug数量
r($myTest->showWorkCountTest('all', 0, 20, 1)) && p('testcase') && e('2');  // 测试指派给admin的testcase数量
r($myTest->showWorkCountTest('all', 0, 20, 1)) && p('testtask') && e('0');  // 测试指派给admin的testtask数量
