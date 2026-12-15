#!/usr/bin/env php
<?php

/**

title=测试 projectModel::batchShiftPlanDate();
timeout=0
cid=0

- 步骤1：项目不存在属性result @fail
- 步骤2：任务没有起止日期属性message @任务3 未设置起止日期，已过滤。
- 步骤3：任务已关闭属性message @任务4 状态为已关闭，已过滤。
- 步骤4：执行超出项目范围属性message @迭代6 超出项目范围，已过滤。
- 步骤5：天数都是0属性message @没有需要调整的计划日期。
- 步骤6：任务超出所属迭代范围
 - 属性result @fail
 - 属性message @任务5 超出所属迭代范围，已过滤。
 - 属性task5Begin @2026-04-02
 - 属性task5End @2026-04-10
- 步骤7：后移1个自然日并写库
 - 属性result @success
 - 属性task5Begin @2026-04-03
 - 属性task5End @2026-04-11
- 步骤8：父阶段平移导致未选中子阶段越界
 - 属性result @fail
 - 属性message @阶段2 作为父级修改后会导致子阶段越界，已过滤。
- 步骤9：父阶段平移导致未选中子任务越界
 - 属性result @fail
 - 属性message @阶段3 作为父级修改后会导致子任务越界，已过滤。
- 步骤10：父任务平移导致未选中子任务越界
 - 属性result @fail
 - 属性message @任务1 作为父级修改后会导致子任务越界，已过滤。
- 步骤11：部分任务保存成功时返回父级越界警告及成功提示
 - 属性result @success
 - 属性message @阶段2 作为父级修改后会导致子阶段越界，已过滤。|其余对象修改成功
 - 属性warningMessage @阶段2 作为父级修改后会导致子阶段越界，已过滤。|其余对象修改成功
 - 属性task5Begin @2026-04-13
 - 属性task5End @2026-04-21
- 步骤12：父阶段范围仍包住全部子项时正常保存
 - 属性result @success
 - 属性warningMessage @~~
- 步骤13：只有完成日期时后移完成日期并写库
 - 属性result @success
 - 属性task7Begin @0000-00-00
 - 属性task7End @2026-04-11
- 步骤14：只有完成日期时前移完成日期并写库
 - 属性result @success
 - 属性task7Begin @0000-00-00
 - 属性task7End @2026-04-10
- 步骤15：只有开始日期时后移开始日期并写库
 - 属性result @success
 - 属性task8Begin @2026-04-03
 - 属性task8End @0000-00-00
- 步骤16：limitTaskDate 为 0 时任务可超出所属迭代并写库
 - 属性result @success
 - 属性task5Begin @2026-05-13
 - 属性task5End @2026-05-21

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
include dirname(__FILE__, 2) . '/lib/shiftplan.php';

zenData('user')->gen(5);
zenData('holiday')->gen(0);
initShiftPlanData();
su('admin');

global $config;
$config->execution->weekend = 2;
$config->execution->restDay = 0;
$config->limitTaskDate = 1;

$projectTest = new projectModelTest();

r($projectTest->batchShiftPlanDateTest(0, array(), array(5), 'backward', 1, 'backward', 1, 'natural')) && p('result') && e('fail'); // 步骤1：项目不存在
r($projectTest->batchShiftPlanDateTest(1, array(), array(3), 'backward', 1, 'backward', 1, 'natural')) && p('message') && e('任务3 未设置起止日期，已过滤。'); // 步骤2：任务没有起止日期
r($projectTest->batchShiftPlanDateTest(1, array(), array(4), 'backward', 1, 'backward', 1, 'natural')) && p('message') && e('任务4 状态为已关闭，已过滤。'); // 步骤3：任务已关闭
r($projectTest->batchShiftPlanDateTest(1, array(6), array(), 'forward', 200, 'forward', 200, 'natural')) && p('message') && e('迭代6 超出项目范围，已过滤。'); // 步骤4：执行超出项目范围
r($projectTest->batchShiftPlanDateTest(1, array(), array(1), 'backward', 0, 'backward', 0, 'natural')) && p('message') && e('没有需要调整的计划日期。'); // 步骤5：天数都是0
r($projectTest->batchShiftPlanDateTest(1, array(), array(5), 'backward', 30, 'backward', 30, 'natural')) && p('result,message,task5Begin,task5End') && e('fail,任务5 超出所属迭代范围，已过滤。,2026-04-02,2026-04-10'); // 步骤6：任务超出所属迭代范围
r($projectTest->batchShiftPlanDateTest(1, array(), array(5), 'backward', 1, 'backward', 1, 'natural')) && p('result,task5Begin,task5End') && e('success,2026-04-03,2026-04-11'); // 步骤7：后移1个自然日并写库
r($projectTest->batchShiftPlanDateTest(1, array(2), array(), 'backward', 10, 'backward', 0, 'natural')) && p('result,message') && e('fail,阶段2 作为父级修改后会导致子阶段越界，已过滤。'); // 步骤8：父阶段平移导致未选中子阶段越界
r($projectTest->batchShiftPlanDateTest(1, array(3), array(), 'backward', 5, 'backward', 0, 'natural')) && p('result,message') && e('fail,阶段3 作为父级修改后会导致子任务越界，已过滤。'); // 步骤9：父阶段平移导致未选中子任务越界
r($projectTest->batchShiftPlanDateTest(1, array(), array(1), 'backward', 10, 'backward', 10, 'natural')) && p('result,message') && e('fail,任务1 作为父级修改后会导致子任务越界，已过滤。'); // 步骤10：父任务平移导致未选中子任务越界
$partialResult = $projectTest->batchShiftPlanDateTest(1, array(2), array(5), 'backward', 10, 'backward', 10, 'natural');
$partialResult['message']        = str_replace("\n", '|', $partialResult['message']);
$partialResult['warningMessage'] = str_replace("\n", '|', $partialResult['warningMessage']);
r($partialResult) && p('result,message,warningMessage,task5Begin,task5End') && e('success,阶段2 作为父级修改后会导致子阶段越界，已过滤。|其余对象修改成功,阶段2 作为父级修改后会导致子阶段越界，已过滤。|其余对象修改成功,2026-04-13,2026-04-21'); // 步骤11：部分任务保存成功时返回父级越界警告及成功提示
r($projectTest->batchShiftPlanDateTest(1, array(2), array(), 'forward', 10, 'backward', 10, 'natural')) && p('result,warningMessage') && e('success,~~'); // 步骤12：父阶段范围仍包住全部子项时正常保存
r($projectTest->batchShiftPlanDateTest(1, array(), array(7), 'backward', 0, 'backward', 1, 'natural', 7)) && p('result,task7Begin,task7End') && e('success,0000-00-00,2026-04-11'); // 步骤13：只有完成日期时后移完成日期并写库
r($projectTest->batchShiftPlanDateTest(1, array(), array(7), 'backward', 0, 'forward', 1, 'natural', 7)) && p('result,task7Begin,task7End') && e('success,0000-00-00,2026-04-10'); // 步骤14：只有完成日期时前移完成日期并写库
r($projectTest->batchShiftPlanDateTest(1, array(), array(8), 'backward', 1, 'backward', 0, 'natural', 8)) && p('result,task8Begin,task8End') && e('success,2026-04-03,0000-00-00'); // 步骤15：只有开始日期时后移开始日期并写库

$config->limitTaskDate = 0;
r($projectTest->batchShiftPlanDateTest(1, array(), array(5), 'backward', 30, 'backward', 30, 'natural')) && p('result,task5Begin,task5End') && e('success,2026-05-13,2026-05-21'); // 步骤16：limitTaskDate 为 0 时任务可超出所属迭代并写库