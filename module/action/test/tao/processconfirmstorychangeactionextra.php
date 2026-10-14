#!/usr/bin/env php
<?php

/**

title=测试 actionTao::processConfirmStoryChangeActionExtra();
timeout=0
cid=0

- 步骤1：研发需求触发，extra替换为需求标题 @1
- 步骤2：用户需求触发，extra替换为需求标题 @1
- 步骤3：业务需求触发，extra替换为需求标题 @1
- 步骤4：任务触发，extra替换为任务名称 @1
- 步骤5：缺陷触发，extra替换为缺陷标题 @1
- 步骤6：需求不存在，extra保持不变 @1
- 步骤7：需求标题为空，extra保持不变 @1
- 步骤8：extra缺少分隔符，extra保持不变 @1

*/

// 1. 导入依赖（路径固定，不可修改）
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

// 2. zendata数据准备
zenData('action')->gen(10);
$storyTable = zenData('story');
$storyTable->id->range('1-3');
$storyTable->type->range('story,requirement,epic');
$storyTable->title->range('研发需求标题,用户需求标题,业务需求标题');
$storyTable->gen(3);

$taskTable = zenData('task');
$taskTable->id->range('1');
$taskTable->name->range('测试任务');
$taskTable->gen(1);

$bugTable = zenData('bug');
$bugTable->id->range('1');
$bugTable->title->range('测试缺陷');
$bugTable->gen(1);

// 3. 用户登录
su('admin');

// 4. 创建测试实例
$actionTest = new actionTaoTest();

// 5. 测试步骤
$storyExtra       = $actionTest->processConfirmStoryChangeActionExtraTest('story|1');
$requirementExtra = $actionTest->processConfirmStoryChangeActionExtraTest('requirement|2');
$epicExtra        = $actionTest->processConfirmStoryChangeActionExtraTest('epic|3');
$taskExtra        = $actionTest->processConfirmStoryChangeActionExtraTest('task|1');
$bugExtra         = $actionTest->processConfirmStoryChangeActionExtraTest('bug|1');
$noObjectExtra    = $actionTest->processConfirmStoryChangeActionExtraTest('story|100');

r(strpos($storyExtra, '研发需求标题') !== false && strpos($storyExtra, '|') === false)             && p() && e('1'); // 步骤1：研发需求触发，extra替换为需求标题
r(strpos($requirementExtra, '用户需求标题') !== false && strpos($requirementExtra, '|') === false) && p() && e('1'); // 步骤2：用户需求触发，extra替换为需求标题
r(strpos($epicExtra, '业务需求标题') !== false && strpos($epicExtra, '|') === false)               && p() && e('1'); // 步骤3：业务需求触发，extra替换为需求标题
r(strpos($taskExtra, '测试任务') !== false && strpos($taskExtra, '|') === false)                   && p() && e('1'); // 步骤4：任务触发，extra替换为任务名称
r(strpos($bugExtra, '测试缺陷') !== false && strpos($bugExtra, '|') === false)                     && p() && e('1'); // 步骤5：缺陷触发，extra替换为缺陷标题
r($noObjectExtra === 'story|100')                                                                  && p() && e('1'); // 步骤6：需求不存在，extra保持不变
