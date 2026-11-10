#!/usr/bin/env php
<?php

/**

title=测试 testtaskModel->updateOrder();
timeout=0
cid=19245

- 步骤1：被拖动的执行记录不存在 @0|1:1-2-3-4,2:5
- 步骤2：目标执行记录不存在 @0|1:1-2-3-4,2:5
- 步骤3：两条记录不属于同一个测试单 @0|1:1-2-3-4,2:5
- 步骤4：把执行记录 4 拖到执行记录 1 前面 @1|1:4-1-2-3,2:5
- 步骤5：把执行记录 1 拖到执行记录 3 后面 @1|1:2-3-1-4,2:5
- 步骤6：把一条记录拖到自己身上 @0|1:1-2-3-4,2:5
- 步骤7：type 不是 before 时按放到目标后面处理 @1|1:2-3-4-1,2:5

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('testrun')->loadYaml('testrun')->gen(5);

su('admin');

$testtaskTest = new testtaskModelTest();

r($testtaskTest->updateOrderTest(0, 1, 'before')) && p() && e('0|1:1-2-3-4,2:5'); // 步骤1：被拖动的执行记录不存在
r($testtaskTest->updateOrderTest(1, 9, 'after'))  && p() && e('0|1:1-2-3-4,2:5'); // 步骤2：目标执行记录不存在
r($testtaskTest->updateOrderTest(1, 5, 'before')) && p() && e('0|1:1-2-3-4,2:5'); // 步骤3：两条记录不属于同一个测试单
r($testtaskTest->updateOrderTest(4, 1, 'before')) && p() && e('1|1:4-1-2-3,2:5'); // 步骤4：把执行记录 4 拖到执行记录 1 前面
r($testtaskTest->updateOrderTest(1, 3, 'after'))  && p() && e('1|1:2-3-1-4,2:5'); // 步骤5：把执行记录 1 拖到执行记录 3 后面
r($testtaskTest->updateOrderTest(2, 2, 'before')) && p() && e('0|1:1-2-3-4,2:5'); // 步骤6：把一条记录拖到自己身上
r($testtaskTest->updateOrderTest(1, 4, 'behind')) && p() && e('1|1:2-3-4-1,2:5'); // 步骤7：type 不是 before 时按放到目标后面处理
