#!/usr/bin/env php
<?php

/**

title=测试 actionModel::renderAction();
timeout=0
cid=14928

- 执行$result1) && is_string($result1) && strpos($result1, '创建') !== false @1
- 执行$result2) && is_string($result2) && strpos($result2, '编辑') !== false @1
- 执行$result3) && is_string($result3) && strpos($result3, '关闭') !== false @1
- 执行$result4 === false @1
- 执行$result5 === false @1
- 执行$result6) && is_string($result6) && strpos($result6, '评审') !== false @1
- 执行$result7) && is_string($result7) && (strpos($result7, '测试') !== false || strpos($result7, '执行') !== false @1
- 主动关联关系描述正确 @1
- 被动关联关系描述正确 @1
- 主动取消关联关系描述正确 @1
- 被动取消关联关系描述正确 @1
- 关系名称中的 HTML 被转义 @1
- 原始关联 JSON 在渲染时被解析 @1
- 非法关联 JSON 不暴露关系名称占位符 @1
- 缺少对象 ID 时不暴露关系名称占位符 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('action')->loadYaml('renderaction', false, 2)->gen(20);
zenData('story')->gen(10);
zenData('task')->gen(10);
zenData('bug')->gen(10);
zenData('case')->gen(10);
zenData('testtask')->gen(5);
zenData('user')->gen(10);

su('admin');

$actionTest = new actionModelTest();

$action1 = new stdClass();
$action1->objectType = 'story';
$action1->objectID = 1;
$action1->action = 'created';
$action1->actor = 'admin';
$action1->date = '2025-01-01 10:00:00';
$action1->extra = '';
$result1 = $actionTest->renderActionTest($action1);
r(!empty($result1) && is_string($result1) && strpos($result1, '创建') !== false) && p() && e('1');

$action2 = new stdClass();
$action2->objectType = 'task';
$action2->objectID = 1;
$action2->action = 'edited';
$action2->actor = 'user1';
$action2->date = '2025-01-02 11:00:00';
$action2->extra = '';
$result2 = $actionTest->renderActionTest($action2);
r(!empty($result2) && is_string($result2) && strpos($result2, '编辑') !== false) && p() && e('1');

$action3 = new stdClass();
$action3->objectType = 'bug';
$action3->objectID = 1;
$action3->action = 'closed';
$action3->actor = 'admin';
$action3->date = '2025-01-03 12:00:00';
$action3->extra = '';
$result3 = $actionTest->renderActionTest($action3);
r(!empty($result3) && is_string($result3) && strpos($result3, '关闭') !== false) && p() && e('1');

$action4 = new stdClass();
$action4->action = 'created';
$action4->actor = 'admin';
$action4->date = '2025-01-04 13:00:00';
$result4 = $actionTest->renderActionTest($action4);
r($result4 === false) && p() && e('1');

$action5 = new stdClass();
$action5->objectType = 'story';
$action5->actor = 'admin';
$action5->date = '2025-01-05 14:00:00';
$result5 = $actionTest->renderActionTest($action5);
r($result5 === false) && p() && e('1');

$action6 = new stdClass();
$action6->objectType = 'story';
$action6->objectID = 1;
$action6->action = 'reviewed';
$action6->actor = 'admin';
$action6->date = '2025-01-06 15:00:00';
$action6->extra = 'pass';
$result6 = $actionTest->renderActionTest($action6);
r(!empty($result6) && is_string($result6) && strpos($result6, '评审') !== false) && p() && e('1');

$action7 = new stdClass();
$action7->objectType = 'case';
$action7->objectID = 1;
$action7->action = 'run';
$action7->actor = 'admin';
$action7->date = '2025-01-07 16:00:00';
$action7->extra = '1,pass';
$result7 = $actionTest->renderActionTest($action7);
r(!empty($result7) && is_string($result7) && (strpos($result7, '测试') !== false || strpos($result7, '执行') !== false)) && p() && e('1');

$action8 = new stdClass();
$action8->objectType   = 'task';
$action8->objectID     = 1;
$action8->action       = 'linkedrelation';
$action8->actor        = 'admin';
$action8->date         = '2025-01-08 17:00:00';
$action8->extra        = '#2 Bug标题';
$action8->relationName = '相关任务';
$result8 = $actionTest->renderActionTest($action8);
r(strpos($result8, '由 <strong>admin</strong> 关联了相关任务 #2 Bug标题') !== false) && p() && e('1');

$action9 = clone $action8;
$action9->action = 'linkedrelationby';
$result9 = $actionTest->renderActionTest($action9);
r(strpos($result9, '被 <strong>admin</strong> 关联至相关任务 #2 Bug标题') !== false) && p() && e('1');

$action10 = clone $action8;
$action10->action = 'unlinkedrelation';
$result10 = $actionTest->renderActionTest($action10);
r(strpos($result10, '由 <strong>admin</strong> 取消了关联相关任务 #2 Bug标题') !== false) && p() && e('1');

$action11 = clone $action8;
$action11->action = 'unlinkedrelationby';
$result11 = $actionTest->renderActionTest($action11);
r(strpos($result11, '被 <strong>admin</strong> 取消了关联相关任务 #2 Bug标题') !== false) && p() && e('1');

$action12 = clone $action8;
$action12->relationName = '<依赖>';
$result12 = $actionTest->renderActionTest($action12);
r(strpos($result12, '&lt;依赖&gt;') !== false && strpos($result12, '<依赖>') === false) && p() && e('1');

$action13 = clone $action8;
unset($action13->relationName);
$action13->extra = json_encode(array
(
    'relationName' => '相关',
    'objectType'   => 'task',
    'objectID'     => 2,
    'objectTitle'  => '开发任务',
    'objectURL'    => '/task-view-2.html'
), JSON_UNESCAPED_UNICODE);
$result13 = $actionTest->renderActionTest($action13);
r(strpos($result13, '关联了相关任务') !== false && strpos($result13, '#2 开发任务') !== false && strpos($result13, '$relationName') === false) && p() && e('1');

$action14 = clone $action8;
unset($action14->relationName);
$action14->extra = 'invalid';
$result14 = $actionTest->renderActionTest($action14);
r(strpos($result14, '$relationName') === false && strpos($result14, 'invalid') !== false) && p() && e('1');

$action15 = clone $action8;
unset($action15->relationName);
$action15->extra = '{"relationName":"依赖"}';
$result15 = $actionTest->renderActionTest($action15);
r(strpos($result15, '$relationName') === false && strpos($result15, '{"relationName":"依赖"}') !== false) && p() && e('1');
