#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

zenData('task')->loadYaml('task')->gen(30);

/**

title=taskModel->getDataOfTasksPerConsumed();
timeout=0
cid=18796

- 按消耗时间统计的数量 @3
- 统计消耗工时为3的任务数量
 - 第3条的name属性 @3h
 - 第3条的value属性 @3
- 统计消耗工时为0的任务数量
 - 第0条的name属性 @0h
 - 第0条的value属性 @12
- 统计消耗工时为2的任务数量
 - 第2条的name属性 @2h
 - 第2条的value属性 @14

*/

global $tester;
$taskModule = $tester->loadModel('task');
$result     = $taskModule->getDataOfTasksPerConsumed();

r(count($result)) && p()               && e('3');    // 按消耗时间统计的数量
r($result)        && p('3h:name,value') && e('3h,3');  // 统计消耗工时为3的任务数量
r($result)        && p('0h:name,value') && e('0h,12'); // 统计消耗工时为0的任务数量
r($result)        && p('2h:name,value') && e('2h,14'); // 统计消耗工时为2的任务数量
