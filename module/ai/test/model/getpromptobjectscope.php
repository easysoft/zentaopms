#!/usr/bin/env php
<?php

/**

title=测试 aiModel::getPromptObjectScope();
timeout=0
cid=0

- 步骤1：任务优先返回产品并将数字字符串转为整数 @{"product":11}
- 步骤2：已有主对象时不补读 @[]
- 步骤3：解析归属不修改原始对象 @1
- 步骤4：Bug 省略零值和空值归属 @{"product":11}
- 步骤5：产品使用自身 ID @{"product":11}
- 步骤6：项目已有产品时只返回产品归属 @{"product":11}
- 步骤7：执行优先返回所属项目且不展开产品列表 @{"project":22}
- 步骤8：业务需求兼容 story 原始对象 @{"product":11}
- 步骤9：用户需求兼容 story 原始对象 @{"product":11}
- 步骤10：需求别名已有原始对象时不补读 @1
- 步骤11：同时存在模块对象和 story 时优先使用模块对象 @{"product":12}
- 步骤12：无直接归属时返回空数组 @[]
- 步骤13：无归属的已有对象不触发补读 @[]
- 步骤14：每个归属字段均拒绝空值、非正数、多值和非法类型 @1
- 步骤15：产品无效时优先返回项目而非执行 @{"project":22}
- 步骤16：正整数上限及其字符串形式保持精确 @1
- 步骤17：仅选择任务列表时补读执行主对象并返回项目 @{"project":22}
- 步骤18：执行补读使用正确的模块、来源分组和对象 ID @[["execution",{"execution":[]},33]]
- 步骤19：补读不修改原始输入和加载结果 @1
- 步骤20：仅选择需求列表时补读计划的产品归属 @{"product":11}
- 步骤21：计划补读只请求计划主对象 @[["productplan",{"productplan":[]},44]]
- 步骤22：业务需求补读后读取 story 归属 @{"product":11}
- 步骤23：业务需求补读使用 story 来源分组 @[["epic",{"story":[]},55]]
- 步骤24：用户需求补读后读取 story 归属 @{"product":11}
- 步骤25：用户需求补读使用 story 来源分组 @[["requirement",{"story":[]},66]]
- 步骤26：主对象为 null 时补读并返回项目 @{"project":22}
- 步骤27：补读对象不存在时不凭请求 ID 返回范围 @[]
- 步骤28：补读返回空对象时返回空数组 @[]
- 步骤29：主对象为 false 或其他非对象类型时返回空数组且不补读 @1
- 步骤30：任务通过关联需求补齐产品后只返回产品 @{"product":11}
- 步骤31：只读取任务关联的需求一次 @[55]
- 步骤32：补齐产品不修改任务和需求原始数据 @1
- 步骤33：任务已有产品时优先使用直接归属 @{"product":12}
- 步骤34：任务已有产品时不查询关联需求 @[]
- 步骤35：任务产品为零或空值时也通过需求补齐 @1
- 步骤36：任务无关联需求时只返回项目且不查询需求 @1
- 步骤37：关联需求不存在时回退到项目 @{"project":22}
- 步骤38：关联需求没有产品字段时回退到项目 @{"project":22}
- 步骤39：关联需求的非法产品值不会进入归属范围 @1
- 步骤40：补读任务主对象后仍能通过关联需求获取产品 @{"product":11}
- 步骤41：补读任务主对象和关联需求的参数正确 @1
- 步骤42：其他对象不通过关联需求补齐产品 @1
- 步骤43：项目无产品时优先返回自身 ID @{"project":22}
- 步骤44：执行无产品和项目时返回自身 ID @{"execution":33}
- 步骤45：产品和项目均无效时返回有效执行 @1
- 步骤46：任务的需求无产品且任务无项目时返回执行 @{"execution":33}

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$aiTest = new aiModelTest();

/* Existing objects are sufficient even if the prompt did not select scope fields. */
$taskRaw      = (object)array('task' => (object)array('id' => 101, 'product' => '11', 'project' => 22, 'execution' => '33'));
$taskSnapshot = serialize($taskRaw);
$taskResult   = $aiTest->getPromptObjectScopeTest('task', 101, $taskRaw);
r(json_encode($taskResult['scope'])) && p() && e('{"product":11}'); // 步骤1：任务优先返回产品并将数字字符串转为整数
r(json_encode($taskResult['loads'])) && p() && e('[]'); // 步骤2：已有主对象时不补读
r(serialize($taskRaw) === $taskSnapshot) && p() && e('1'); // 步骤3：解析归属不修改原始对象

$bugResult = $aiTest->getPromptObjectScopeTest('bug', 102, (object)array('bug' => (object)array('product' => '11', 'project' => 0, 'execution' => null)));
r(json_encode($bugResult['scope'])) && p() && e('{"product":11}'); // 步骤4：Bug 省略零值和空值归属

/* Prefer a higher-priority scope over the processed object's own ID. */
$productResult   = $aiTest->getPromptObjectScopeTest('product', 11, (object)array('product' => (object)array('id' => 11)));
$projectResult   = $aiTest->getPromptObjectScopeTest('project', 22, (object)array('project' => (object)array('id' => 22, 'product' => '11', 'project' => 0)));
$executionResult = $aiTest->getPromptObjectScopeTest('execution', 33, (object)array('execution' => (object)array('id' => 33, 'project' => '22', 'products' => array(11, 12))));
r(json_encode($productResult['scope'])) && p() && e('{"product":11}'); // 步骤5：产品使用自身 ID
r(json_encode($projectResult['scope'])) && p() && e('{"product":11}'); // 步骤6：项目已有产品时只返回产品归属
r(json_encode($executionResult['scope'])) && p() && e('{"project":22}'); // 步骤7：执行优先返回所属项目且不展开产品列表

$storyRaw          = (object)array('story' => (object)array('id' => 55, 'product' => '11', 'executions' => array(33, 34)));
$epicResult        = $aiTest->getPromptObjectScopeTest('epic', 55, $storyRaw);
$requirementResult = $aiTest->getPromptObjectScopeTest('requirement', 55, $storyRaw);
$preferredResult   = $aiTest->getPromptObjectScopeTest('epic', 55, (object)array('epic' => (object)array('product' => 12), 'story' => $storyRaw->story));
r(json_encode($epicResult['scope'])) && p() && e('{"product":11}'); // 步骤8：业务需求兼容 story 原始对象
r(json_encode($requirementResult['scope'])) && p() && e('{"product":11}'); // 步骤9：用户需求兼容 story 原始对象
r($epicResult['loads'] === array() && $requirementResult['loads'] === array()) && p() && e('1'); // 步骤10：需求别名已有原始对象时不补读
r(json_encode($preferredResult['scope'])) && p() && e('{"product":12}'); // 步骤11：同时存在模块对象和 story 时优先使用模块对象

$emptyResult = $aiTest->getPromptObjectScopeTest('doc', 77, (object)array('doc' => (object)array('id' => 77, 'title' => 'Personal document')));
r(json_encode($emptyResult['scope'])) && p() && e('[]'); // 步骤12：无直接归属时返回空数组
r(json_encode($emptyResult['loads'])) && p() && e('[]'); // 步骤13：无归属的已有对象不触发补读

/* Validate each field independently; partial casts must not produce a scope ID. */
$invalidValues = array(null, '', 0, '0', -1, '-1', '11,12', '[11,12]', 'invalid', array(11, 12), (object)array('id' => 11), true, false, 11.0, 11.5, '11.5', (string)PHP_INT_MAX . '0');
$invalidResults = array();
foreach($invalidValues as $value)
{
    $rawObject = (object)array('doc' => (object)array('product' => $value, 'project' => $value, 'execution' => $value));
    $invalidResults[] = $aiTest->getPromptObjectScopeTest('doc', 77, $rawObject);
}
$expectedInvalidResults = array_fill(0, count($invalidValues), array('scope' => array(), 'loads' => array(), 'storyLoads' => array()));
r($invalidResults === $expectedInvalidResults) && p() && e('1'); // 步骤14：每个归属字段均拒绝空值、非正数、多值和非法类型

$partialResult     = $aiTest->getPromptObjectScopeTest('doc', 77, (object)array('doc' => (object)array('product' => '11,12', 'project' => '22', 'execution' => 33)));
$maxIDResult       = $aiTest->getPromptObjectScopeTest('task', 101, (object)array('task' => (object)array('product' => PHP_INT_MAX, 'project' => (string)PHP_INT_MAX)));
$maxIDStringResult = $aiTest->getPromptObjectScopeTest('doc', 77, (object)array('doc' => (object)array('project' => (string)PHP_INT_MAX, 'execution' => 33)));
r(json_encode($partialResult['scope'])) && p() && e('{"project":22}'); // 步骤15：产品无效时优先返回项目而非执行
r($maxIDResult['scope'] === array('product' => PHP_INT_MAX) && $maxIDStringResult['scope'] === array('project' => PHP_INT_MAX)) && p() && e('1'); // 步骤16：正整数上限及其字符串形式保持精确

/* Reload only the primary object, never infer scope from the related list. */
$listRaw        = (object)array('tasks' => array((object)array('id' => 999, 'product' => 91, 'project' => 92, 'execution' => 93)));
$loadedRaw      = (object)array('execution' => (object)array('id' => 33, 'project' => '22'));
$listSnapshot   = serialize($listRaw);
$loadedSnapshot = serialize($loadedRaw);
$fallbackResult = $aiTest->getPromptObjectScopeTest('execution', 33, $listRaw, $loadedRaw);
r(json_encode($fallbackResult['scope'])) && p() && e('{"project":22}'); // 步骤17：仅选择任务列表时补读执行主对象并返回项目
r(json_encode($fallbackResult['loads'])) && p() && e('[["execution",{"execution":[]},33]]'); // 步骤18：执行补读使用正确的模块、来源分组和对象 ID
r(serialize($listRaw) === $listSnapshot && serialize($loadedRaw) === $loadedSnapshot) && p() && e('1'); // 步骤19：补读不修改原始输入和加载结果

$planResult = $aiTest->getPromptObjectScopeTest('productplan', 44, (object)array('stories' => array((object)array('product' => 99))), (object)array('productplan' => (object)array('id' => 44, 'product' => '11')));
r(json_encode($planResult['scope'])) && p() && e('{"product":11}'); // 步骤20：仅选择需求列表时补读计划的产品归属
r(json_encode($planResult['loads'])) && p() && e('[["productplan",{"productplan":[]},44]]'); // 步骤21：计划补读只请求计划主对象

$epicFallback        = $aiTest->getPromptObjectScopeTest('epic', 55, new stdclass(), $storyRaw);
$requirementFallback = $aiTest->getPromptObjectScopeTest('requirement', 66, new stdclass(), (object)array('story' => (object)array('id' => 66, 'product' => '11')));
r(json_encode($epicFallback['scope'])) && p() && e('{"product":11}'); // 步骤22：业务需求补读后读取 story 归属
r(json_encode($epicFallback['loads'])) && p() && e('[["epic",{"story":[]},55]]'); // 步骤23：业务需求补读使用 story 来源分组
r(json_encode($requirementFallback['scope'])) && p() && e('{"product":11}'); // 步骤24：用户需求补读后读取 story 归属
r(json_encode($requirementFallback['loads'])) && p() && e('[["requirement",{"story":[]},66]]'); // 步骤25：用户需求补读使用 story 来源分组

$nullResult    = $aiTest->getPromptObjectScopeTest('execution', 33, (object)array('execution' => null), $loadedRaw);
$missingResult = $aiTest->getPromptObjectScopeTest('execution', 33, $listRaw, (object)array('execution' => false));
$unknownResult = $aiTest->getPromptObjectScopeTest('unknown', 88, new stdclass());
r(json_encode($nullResult['scope'])) && p() && e('{"project":22}'); // 步骤26：主对象为 null 时补读并返回项目
r(json_encode($missingResult['scope'])) && p() && e('[]'); // 步骤27：补读对象不存在时不凭请求 ID 返回范围
r(json_encode($unknownResult['scope'])) && p() && e('[]'); // 步骤28：补读返回空对象时返回空数组

$invalidObjects = array(false, 0, '', 'invalid', array('project' => 22));
$invalidObjectResults = array();
foreach($invalidObjects as $object) $invalidObjectResults[] = $aiTest->getPromptObjectScopeTest('execution', 33, (object)array('execution' => $object));
$expectedInvalidObjects = array_fill(0, count($invalidObjects), array('scope' => array(), 'loads' => array(), 'storyLoads' => array()));
r($invalidObjectResults === $expectedInvalidObjects) && p() && e('1'); // 步骤29：主对象为 false 或其他非对象类型时返回空数组且不补读

/* A task inherits its missing product from its linked story only. */
$linkedTaskRaw  = (object)array('task' => (object)array('id' => 101, 'story' => '55', 'project' => '22', 'execution' => 33));
$linkedStories = array(55 => (object)array('id' => 55, 'product' => '11', 'project' => 92, 'execution' => 93));
$taskBefore    = serialize($linkedTaskRaw);
$storiesBefore = serialize($linkedStories);
$linkedResult  = $aiTest->getPromptObjectScopeTest('task', 101, $linkedTaskRaw, null, $linkedStories);
r(json_encode($linkedResult['scope'])) && p() && e('{"product":11}'); // 步骤30：任务通过关联需求补齐产品后只返回产品
r(json_encode($linkedResult['storyLoads'])) && p() && e('[55]'); // 步骤31：只读取任务关联的需求一次
r(serialize($linkedTaskRaw) === $taskBefore && serialize($linkedStories) === $storiesBefore) && p() && e('1'); // 步骤32：补齐产品不修改任务和需求原始数据

$directTask = clone $linkedTaskRaw->task;
$directTask->product = 12;
$directResult = $aiTest->getPromptObjectScopeTest('task', 101, (object)array('task' => $directTask), null, $linkedStories);
r(json_encode($directResult['scope'])) && p() && e('{"product":12}'); // 步骤33：任务已有产品时优先使用直接归属
r(json_encode($directResult['storyLoads'])) && p() && e('[]'); // 步骤34：任务已有产品时不查询关联需求

$emptyProducts = array(0, '0', '', null);
$emptyProductResults = array();
foreach($emptyProducts as $product)
{
    $task = clone $linkedTaskRaw->task;
    $task->product = $product;
    $emptyProductResults[] = $aiTest->getPromptObjectScopeTest('task', 101, (object)array('task' => $task), null, $linkedStories);
}
$expectedLinkedResult = array('scope' => array('product' => 11), 'loads' => array(), 'storyLoads' => array(55));
r($emptyProductResults === array_fill(0, count($emptyProducts), $expectedLinkedResult)) && p() && e('1'); // 步骤35：任务产品为零或空值时也通过需求补齐

$unlinkedTasks = array
(
    (object)array('project' => 22, 'execution' => 33),
    (object)array('project' => 22, 'execution' => 33, 'story' => 0),
    (object)array('project' => 22, 'execution' => 33, 'story' => '0'),
    (object)array('project' => 22, 'execution' => 33, 'story' => null)
);
$unlinkedResults = array();
foreach($unlinkedTasks as $task) $unlinkedResults[] = $aiTest->getPromptObjectScopeTest('task', 101, (object)array('task' => $task), null, $linkedStories);
$expectedUnlinkedResult = array('scope' => array('project' => 22), 'loads' => array(), 'storyLoads' => array());
r($unlinkedResults === array_fill(0, count($unlinkedTasks), $expectedUnlinkedResult)) && p() && e('1'); // 步骤36：任务无关联需求时只返回项目且不查询需求

$missingStory = $aiTest->getPromptObjectScopeTest('task', 101, $linkedTaskRaw, null, array(56 => (object)array('id' => 56, 'product' => 99)));
$noProduct    = $aiTest->getPromptObjectScopeTest('task', 101, $linkedTaskRaw, null, array(55 => (object)array('id' => 55)));
r(json_encode($missingStory['scope'])) && p() && e('{"project":22}'); // 步骤37：关联需求不存在时回退到项目
r(json_encode($noProduct['scope'])) && p() && e('{"project":22}'); // 步骤38：关联需求没有产品字段时回退到项目

$invalidStoryProducts = array();
foreach($invalidValues as $product)
{
    $stories = array(55 => (object)array('id' => 55, 'product' => $product));
    $invalidStoryProducts[] = $aiTest->getPromptObjectScopeTest('task', 101, $linkedTaskRaw, null, $stories);
}
$expectedMissingProduct = array('scope' => array('project' => 22), 'loads' => array(), 'storyLoads' => array(55));
r($invalidStoryProducts === array_fill(0, count($invalidValues), $expectedMissingProduct)) && p() && e('1'); // 步骤39：关联需求的非法产品值不会进入归属范围

$reloadedTask = $aiTest->getPromptObjectScopeTest('task', 101, new stdclass(), $linkedTaskRaw, $linkedStories);
r(json_encode($reloadedTask['scope'])) && p() && e('{"product":11}'); // 步骤40：补读任务主对象后仍能通过关联需求获取产品
r($reloadedTask['loads'] === array(array('task', array('task' => array()), 101)) && $reloadedTask['storyLoads'] === array(55)) && p() && e('1'); // 步骤41：补读任务主对象和关联需求的参数正确

$otherObject = $aiTest->getPromptObjectScopeTest('bug', 102, (object)array('bug' => clone $linkedTaskRaw->task), null, $linkedStories);
r($otherObject === $expectedUnlinkedResult) && p() && e('1'); // 步骤42：其他对象不通过关联需求补齐产品

/* Use the object's own ID or execution only when higher-priority scopes are absent. */
$projectOnly   = $aiTest->getPromptObjectScopeTest('project', 22, (object)array('project' => (object)array('id' => 22, 'product' => 0, 'execution' => 33)));
$executionOnly = $aiTest->getPromptObjectScopeTest('execution', 33, (object)array('execution' => (object)array('id' => 33, 'product' => 0, 'project' => 0)));
r(json_encode($projectOnly['scope'])) && p() && e('{"project":22}'); // 步骤43：项目无产品时优先返回自身 ID
r(json_encode($executionOnly['scope'])) && p() && e('{"execution":33}'); // 步骤44：执行无产品和项目时返回自身 ID

$executionResults = array();
foreach($invalidValues as $value)
{
    $rawObject = (object)array('doc' => (object)array('product' => $value, 'project' => $value, 'execution' => '33'));
    $executionResults[] = $aiTest->getPromptObjectScopeTest('doc', 77, $rawObject);
}
$expectedExecutionResult = array('scope' => array('execution' => 33), 'loads' => array(), 'storyLoads' => array());
r($executionResults === array_fill(0, count($invalidValues), $expectedExecutionResult)) && p() && e('1'); // 步骤45：产品和项目均无效时返回有效执行

$executionTask = clone $linkedTaskRaw->task;
$executionTask->project = 0;
$executionTaskResult = $aiTest->getPromptObjectScopeTest('task', 101, (object)array('task' => $executionTask), null, array(55 => (object)array('id' => 55, 'product' => 0)));
r(json_encode($executionTaskResult['scope'])) && p() && e('{"execution":33}'); // 步骤46：任务的需求无产品且任务无项目时返回执行
