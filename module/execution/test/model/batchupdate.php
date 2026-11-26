#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
zenData('user')->gen(5);
su('admin');

$execution = zenData('project');
$execution->id->range('1-7');
$execution->project->range('1');
$execution->name->range('项目集1,项目1,迭代1,阶段1,看板1,事务执行A,事务执行B');
$execution->type->range('program,project,sprint,stage,kanban,sprint{2}');
$execution->model->range('{1},scrum,{5}');
$execution->parent->range('0,1,2{5}');
$execution->status->range('wait{3},suspended,closed,doing{2}');
$execution->openedBy->range('admin,user1');
$execution->gen(7);

/**

title=测试executionModel->batchUpdate();
timeout=0
cid=0

- 测试批量修改任务
 - 第0条的field属性 @name
 - 第0条的old属性 @迭代1
 - 第0条的new属性 @批量修改执行一
- 测试批量修改任务
 - 第1条的field属性 @PM
 - 第1条的old属性 @~~
 - 第1条的new属性 @outside100
- 测试批量修改任务
 - 第4条的field属性 @lifetime
 - 第4条的old属性 @~~
 - 第4条的new属性 @short
- 测试批量修改任务
 - 第5条的field属性 @days
 - 第5条的old属性 @0
 - 第5条的new属性 @5
- 测试批量修改任务
 - 第6条的field属性 @code
 - 第6条的old属性 @program3
 - 第6条的new属性 @批量修改执行一code
- 测试name为空第name条的0属性 @~f:名称』不能为空。$~
- 测试第二条执行名称冲突时批量更新返回失败 @1
- 测试批量更新失败时第一条执行回滚 @事务执行A

*/

$executionID = '3';
$name        = array($executionID => '批量修改执行一');
$code        = array($executionID => '批量修改执行一code');
$pms         = array($executionID => 'outside100');
$lifetimes   = array($executionID => 'short');
$statuses    = array($executionID => 'doing');
$days        = array($executionID => '5');

$normal  = array('name' => $name, 'status'=> $statuses, 'code' => $code, 'PM' => $pms, 'lifetime' => $lifetimes, 'days' => $days);
$noName  = array('status'=> $statuses, 'code' => $code, 'PM' => $pms, 'lifetime' => $lifetimes, 'days' => $days);

$execution = new executionModelTest();
$result = $execution->batchUpdateObject($normal, $executionID);
r($result)                                               && p('0:field,old,new') && e('name,迭代1,批量修改执行一');         // 测试批量修改任务
r($result)                                               && p('1:field,old,new') && e('PM,~~,outside100');                  // 测试批量修改任务
r($result)                                               && p('4:field,old,new') && e('lifetime,~~,short');                          // 测试批量修改任务
r($result)                                               && p('5:field,old,new') && e('days,0,5');                          // 测试批量修改任务
r($result)                                               && p('6:field,old,new') && e('code,program3,批量修改执行一code');  // 测试批量修改任务
r($execution->batchUpdateObject($noName, $executionID))  && p('name:0')          && e('~f:名称』不能为空。$~');             // 测试name为空

dao::$errors = array();
$rollbackData = array(
    6 => (object)array('id' => 6, 'name' => '事务回滚已提交'),
    7 => (object)array('id' => 7, 'name' => '看板1')
);
$rollbackResult = $execution->batchUpdateDataTest($rollbackData);
r($rollbackResult === false) && p() && e('1'); // 测试第二条执行名称冲突时批量更新返回失败
r($tester->dbh->query("SELECT name FROM zt_project WHERE id = 6")->fetch()) && p('name') && e('事务执行A'); // 测试批量更新失败时第一条执行回滚
