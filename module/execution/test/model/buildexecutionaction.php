#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');

/**

title=测试 executionModel->buildExecutionAction();
timeout=0
cid=0

- 敏捷执行获取甘特图操作按钮
 - 属性name @gantt
 - 属性disabled @~~
- 敏捷执行未开始时获取开始操作按钮
 - 属性name @start
 - 属性disabled @~~
- 敏捷执行获取建任务操作按钮
 - 属性name @createTask
 - 属性disabled @~~
- 敏捷执行获取编辑操作按钮
 - 属性name @edit
 - 属性disabled @~~
- 敏捷执行获取团队操作按钮
 - 属性name @team
 - 属性disabled @~~
- 敏捷执行未开始时获取挂起操作按钮
 - 属性name @suspend
 - 属性disabled @~~
- 敏捷执行未开始时获取延期操作按钮
 - 属性name @putoff
 - 属性disabled @~~
- 敏捷执行未开始时获取关闭操作按钮
 - 属性name @close
 - 属性disabled @~~
- 敏捷执行获取删除操作按钮
 - 属性name @delete
 - 属性disabled @~~
- 敏捷执行进行中时开始操作按钮置灰
 - 属性name @start
 - 属性disabled @1
- 敏捷执行进行中时获取挂起操作按钮
 - 属性name @suspend
 - 属性disabled @~~
- 敏捷执行已关闭时获取激活操作按钮
 - 属性name @activate
 - 属性disabled @~~
- 敏捷执行已关闭时挂起操作按钮置灰
 - 属性name @suspend
 - 属性disabled @1
- 看板执行甘特图操作按钮置灰
 - 属性name @gantt
 - 属性disabled @1
- 瀑布阶段获取细分操作按钮
 - 属性name @createChildStage
 - 属性disabled @~~
- 瀑布阶段获取甘特图操作按钮
 - 属性name @gantt
 - 属性disabled @~~
- 瀑布非阶段细分操作按钮置灰
 - 属性name @createChildStage
 - 属性disabled @1
- 执行冻结时延期操作按钮置灰
 - 属性name @putoff
 - 属性disabled @1
- 执行冻结时编辑操作按钮置灰
 - 属性name @edit
 - 属性disabled @1
- 无修改权限时不展示团队操作按钮
 - 属性name @0
 - 属性disabled @0
- 无修改权限时不展示开始操作按钮
 - 属性name @0
 - 属性disabled @0
- 无修改权限时仍展示甘特图操作按钮
 - 属性name @gantt
 - 属性disabled @~~
- 无修改权限时仍展示删除操作按钮
 - 属性name @delete
 - 属性disabled @~~
- 父执行删除操作按钮置灰
 - 属性name @delete
 - 属性disabled @1
- 父执行甘特图操作按钮置灰
 - 属性name @gantt
 - 属性disabled @1

*/

$executionTester = new executionModelTest();
$executionTester->instance->app->user->admin = true;

$makeExecution = function($projectModel, $type, $status, $isParent = 0, $frozen = 0)
{
    $execution                = new stdclass();
    $execution->projectModel  = $projectModel;
    $execution->type          = $type;
    $execution->status        = $status;
    $execution->isParent      = $isParent;
    $execution->frozen        = $frozen;
    $execution->workflowGroup = 0;
    return $execution;
};

$sprint       = $makeExecution('scrum', 'sprint', 'wait');
$doingSprint  = $makeExecution('scrum', 'sprint', 'doing');
$closedSprint = $makeExecution('scrum', 'sprint', 'closed');
$kanban       = $makeExecution('kanban', 'kanban', 'doing');
$stage        = $makeExecution('waterfall', 'stage', 'wait');
$notStage     = $makeExecution('waterfall', 'sprint', 'wait');
$frozenSprint = $makeExecution('scrum', 'sprint', 'wait', 0, 1);
$parentStage  = $makeExecution('waterfall', 'stage', 'wait', 1);

r($executionTester->buildExecutionActionTest($sprint, 'gantt', array(), true))                && p('name,disabled') && e('gantt,~~');            // 敏捷执行获取甘特图操作按钮
r($executionTester->buildExecutionActionTest($sprint, 'start', array(), true))                && p('name,disabled') && e('start,~~');            // 敏捷执行未开始时获取开始操作按钮
r($executionTester->buildExecutionActionTest($sprint, 'createTask', array(), true))           && p('name,disabled') && e('createTask,~~');       // 敏捷执行获取建任务操作按钮
r($executionTester->buildExecutionActionTest($sprint, 'edit', array(), true))                 && p('name,disabled') && e('edit,~~');             // 敏捷执行获取编辑操作按钮
r($executionTester->buildExecutionActionTest($sprint, 'team', array(), true))                 && p('name,disabled') && e('team,~~');             // 敏捷执行获取团队操作按钮
r($executionTester->buildExecutionActionTest($sprint, 'suspend', array(), true))              && p('name,disabled') && e('suspend,~~');          // 敏捷执行未开始时获取挂起操作按钮
r($executionTester->buildExecutionActionTest($sprint, 'putoff', array(), true))               && p('name,disabled') && e('putoff,~~');           // 敏捷执行未开始时获取延期操作按钮
r($executionTester->buildExecutionActionTest($sprint, 'close|activate', array(), true))       && p('name,disabled') && e('close,~~');            // 敏捷执行未开始时获取关闭操作按钮
r($executionTester->buildExecutionActionTest($sprint, 'delete', array(), true))               && p('name,disabled') && e('delete,~~');           // 敏捷执行获取删除操作按钮
r($executionTester->buildExecutionActionTest($doingSprint, 'start', array(), true))           && p('name,disabled') && e('start,1');             // 敏捷执行进行中时开始操作按钮置灰
r($executionTester->buildExecutionActionTest($doingSprint, 'suspend', array(), true))         && p('name,disabled') && e('suspend,~~');          // 敏捷执行进行中时获取挂起操作按钮
r($executionTester->buildExecutionActionTest($closedSprint, 'close|activate', array(), true)) && p('name,disabled') && e('activate,~~');         // 敏捷执行已关闭时获取激活操作按钮
r($executionTester->buildExecutionActionTest($closedSprint, 'suspend', array(), true))        && p('name,disabled') && e('suspend,1');           // 敏捷执行已关闭时挂起操作按钮置灰
r($executionTester->buildExecutionActionTest($kanban, 'gantt', array(), true))                && p('name,disabled') && e('gantt,1');             // 看板执行甘特图操作按钮置灰
r($executionTester->buildExecutionActionTest($stage, 'createChildStage', array(), true))      && p('name,disabled') && e('createChildStage,~~'); // 瀑布阶段获取细分操作按钮
r($executionTester->buildExecutionActionTest($stage, 'gantt', array(), true))                 && p('name,disabled') && e('gantt,~~');            // 瀑布阶段获取甘特图操作按钮
r($executionTester->buildExecutionActionTest($notStage, 'createChildStage', array(), true))   && p('name,disabled') && e('createChildStage,1');  // 瀑布非阶段细分操作按钮置灰
r($executionTester->buildExecutionActionTest($frozenSprint, 'putoff', array(), true))         && p('name,disabled') && e('putoff,1');            // 执行冻结时延期操作按钮置灰
r($executionTester->buildExecutionActionTest($frozenSprint, 'edit', array(), true))           && p('name,disabled') && e('edit,1');              // 执行冻结时编辑操作按钮置灰
r($executionTester->buildExecutionActionTest($sprint, 'team'))                                && p('name,disabled') && e('0,0');                 // 无修改权限时不展示团队操作按钮
r($executionTester->buildExecutionActionTest($sprint, 'start'))                               && p('name,disabled') && e('0,0');                 // 无修改权限时不展示开始操作按钮
r($executionTester->buildExecutionActionTest($sprint, 'gantt'))                               && p('name,disabled') && e('gantt,~~');            // 无修改权限时仍展示甘特图操作按钮
r($executionTester->buildExecutionActionTest($sprint, 'delete'))                              && p('name,disabled') && e('delete,~~');           // 无修改权限时仍展示删除操作按钮
r($executionTester->buildExecutionActionTest($parentStage, 'delete', array(), true))          && p('name,disabled') && e('delete,1');            // 父执行删除操作按钮置灰
r($executionTester->buildExecutionActionTest($parentStage, 'gantt', array(), true))           && p('name,disabled') && e('gantt,1');             // 父执行甘特图操作按钮置灰
