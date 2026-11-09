#!/usr/bin/env php
<?php

/**

title=测试 todoZen::batchEditFromMyTodo();
timeout=0
cid=19288

- 执行todoTest模块的batchEditFromMyTodoTest方法
 - 属性editedTodosCount @5
 - 属性type @today
 - 属性status @all
- 执行todoTest模块的batchEditFromMyTodoTest方法，参数是array
 - 属性editedTodosCount @3
 - 属性objectIdListCount @1
- 执行todoTest模块的batchEditFromMyTodoTest方法，参数是array
 - 属性type @thisweek
 - 属性status @wait
- 执行todoTest模块的batchEditFromMyTodoTest方法，参数是array
 - 属性type @all
 - 属性status @done
 - 属性bugsCount @2
 - 属性tasksCount @2
- 执行todoTest模块的batchEditFromMyTodoTest方法，参数是array
 - 属性showSuhosinInfo @0
 - 属性countInputVars @35

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/todozen.unittest.class.php';

zenData('user')->gen(5);
zenData('todo')->gen(10);

su('admin');

$todoTest = new todoTest();

r($todoTest->batchEditFromMyTodoTest()) && p('editedTodosCount,type,status') && e('5,today,all');
r($todoTest->batchEditFromMyTodoTest(array(1, 2, 3))) && p('editedTodosCount,objectIdListCount') && e('3,1');
r($todoTest->batchEditFromMyTodoTest(array(), 'thisweek', 'wait')) && p('type,status') && e('thisweek,wait');
r($todoTest->batchEditFromMyTodoTest(array(), 'all', 'done')) && p('type,status,bugsCount,tasksCount') && e('all,done,2,2');
r($todoTest->batchEditFromMyTodoTest(array(), 'today', 'all')) && p('showSuhosinInfo,countInputVars') && e('0,35');
