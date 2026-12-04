#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';

$table = zenData('bug');
$table->id->range('1-3');
$table->title->range('测试Bug1,测试Bug2,测试Bug3');
$table->product->range('1,0,0');
$table->project->range('0,101,0');
$table->execution->range('0,0,201');
$table->status->range('active');
$table->openedBy->range('admin');
$table->gen(3);

/**

title=测试 bugZen::checkBugAccessPriv();
timeout=0
cid=0

- 产品可见时可以访问 bug @1
- 仅项目可见时可以访问 bug @1
- 仅执行可见时可以访问 bug @1
- 只读模式可以访问已删除 bug @1
- 方法的返回类型声明为 bool @bool

*/

global $tester, $app;
$app->rawModule = 'bug';
$app->rawMethod = 'view';

su('user1');
$tester->app->user->admin = false;
$tester->app->user->view  = (object)array('products' => '1', 'projects' => '101', 'sprints' => '201');

$zen  = initReference('bug');
$func = $zen->getMethod('checkBugAccessPriv');

r($func->invokeArgs($zen->newInstance(), [(object)array('id' => 1, 'product' => 1, 'project' => 0,   'execution' => 0)]))   && p() && e('1');
r($func->invokeArgs($zen->newInstance(), [(object)array('id' => 2, 'product' => 0, 'project' => 101, 'execution' => 0)]))   && p() && e('1');
r($func->invokeArgs($zen->newInstance(), [(object)array('id' => 3, 'product' => 0, 'project' => 0,   'execution' => 201)])) && p() && e('1');
r($func->invokeArgs($zen->newInstance(), [(object)array('id' => 4, 'product' => 1, 'project' => 0,   'execution' => 0, 'deleted' => 1), true])) && p() && e('1');
r((string)$func->getReturnType()) && p() && e('bool');
