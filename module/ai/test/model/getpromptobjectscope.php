#!/usr/bin/env php
<?php

/**

title=测试 aiModel::getPromptObjectScope();
timeout=0
cid=0

- 步骤1：任务返回三个直接归属并将数字字符串转为整数 @{"product":11,"project":22,"execution":33}
- 步骤2：已有主对象时不补读 @[]
- 步骤3：解析归属不修改原始对象 @1
- 步骤4：Bug 省略零值和空值归属 @{"product":11}
- 步骤5：产品使用自身 ID @{"product":11}
- 步骤6：项目包含自身 ID 和已有产品归属 @{"product":11,"project":22}
- 步骤7：执行包含自身 ID 和所属项目且不展开产品列表 @{"project":22,"execution":33}
- 步骤8：业务需求兼容 story 原始对象 @{"product":11}
- 步骤9：用户需求兼容 story 原始对象 @{"product":11}
- 步骤10：需求别名已有原始对象时不补读 @1
- 步骤11：同时存在模块对象和 story 时优先使用模块对象 @{"product":12}
- 步骤12：无直接归属时返回空数组 @[]
- 步骤13：无归属的已有对象不触发补读 @[]
- 步骤14：每个归属字段均拒绝空值、非正数、多值和非法类型 @1
- 步骤15：过滤非法归属时保留其他有效归属 @{"project":22}
- 步骤16：正整数上限及其字符串形式保持精确 @1
- 步骤17：仅选择任务列表时补读执行主对象 @{"project":22,"execution":33}
- 步骤18：执行补读使用正确的模块、来源分组和对象 ID @[["execution",{"execution":[]},33]]
- 步骤19：补读不修改原始输入和加载结果 @1
- 步骤20：仅选择需求列表时补读计划的产品归属 @{"product":11}
- 步骤21：计划补读只请求计划主对象 @[["productplan",{"productplan":[]},44]]
- 步骤22：业务需求补读后读取 story 归属 @{"product":11}
- 步骤23：业务需求补读使用 story 来源分组 @[["epic",{"story":[]},55]]
- 步骤24：用户需求补读后读取 story 归属 @{"product":11}
- 步骤25：用户需求补读使用 story 来源分组 @[["requirement",{"story":[]},66]]
- 步骤26：主对象为 null 时补读 @{"project":22,"execution":33}
- 步骤27：补读对象不存在时不凭请求 ID 返回范围 @[]
- 步骤28：补读返回空对象时返回空数组 @[]
- 步骤29：主对象为 false 或其他非对象类型时返回空数组且不补读 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$aiTest = new aiModelTest();

/* Existing objects are sufficient even if the prompt did not select scope fields. */
$taskRaw      = (object)array('task' => (object)array('id' => 101, 'product' => '11', 'project' => 22, 'execution' => '33'));
$taskSnapshot = serialize($taskRaw);
$taskResult   = $aiTest->getPromptObjectScopeTest('task', 101, $taskRaw);
r(json_encode($taskResult['scope'])) && p() && e('{"product":11,"project":22,"execution":33}'); // 步骤1：任务返回三个直接归属并将数字字符串转为整数
r(json_encode($taskResult['loads'])) && p() && e('[]'); // 步骤2：已有主对象时不补读
r(serialize($taskRaw) === $taskSnapshot) && p() && e('1'); // 步骤3：解析归属不修改原始对象

$bugResult = $aiTest->getPromptObjectScopeTest('bug', 102, (object)array('bug' => (object)array('product' => '11', 'project' => 0, 'execution' => null)));
r(json_encode($bugResult['scope'])) && p() && e('{"product":11}'); // 步骤4：Bug 省略零值和空值归属

/* The processed product, project or execution is itself part of the scope. */
$productResult   = $aiTest->getPromptObjectScopeTest('product', 11, (object)array('product' => (object)array('id' => 11)));
$projectResult   = $aiTest->getPromptObjectScopeTest('project', 22, (object)array('project' => (object)array('id' => 22, 'product' => '11', 'project' => 0)));
$executionResult = $aiTest->getPromptObjectScopeTest('execution', 33, (object)array('execution' => (object)array('id' => 33, 'project' => '22', 'products' => array(11, 12))));
r(json_encode($productResult['scope'])) && p() && e('{"product":11}'); // 步骤5：产品使用自身 ID
r(json_encode($projectResult['scope'])) && p() && e('{"product":11,"project":22}'); // 步骤6：项目包含自身 ID 和已有产品归属
r(json_encode($executionResult['scope'])) && p() && e('{"project":22,"execution":33}'); // 步骤7：执行包含自身 ID 和所属项目且不展开产品列表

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
$expectedInvalidResults = array_fill(0, count($invalidValues), array('scope' => array(), 'loads' => array()));
r($invalidResults === $expectedInvalidResults) && p() && e('1'); // 步骤14：每个归属字段均拒绝空值、非正数、多值和非法类型

$partialResult = $aiTest->getPromptObjectScopeTest('doc', 77, (object)array('doc' => (object)array('product' => '11,12', 'project' => '22', 'execution' => array(33, 34))));
$maxIDResult   = $aiTest->getPromptObjectScopeTest('task', 101, (object)array('task' => (object)array('product' => PHP_INT_MAX, 'project' => (string)PHP_INT_MAX)));
r(json_encode($partialResult['scope'])) && p() && e('{"project":22}'); // 步骤15：过滤非法归属时保留其他有效归属
r($maxIDResult['scope'] === array('product' => PHP_INT_MAX, 'project' => PHP_INT_MAX)) && p() && e('1'); // 步骤16：正整数上限及其字符串形式保持精确

/* Reload only the primary object, never infer scope from the related list. */
$listRaw        = (object)array('tasks' => array((object)array('id' => 999, 'product' => 91, 'project' => 92, 'execution' => 93)));
$loadedRaw      = (object)array('execution' => (object)array('id' => 33, 'project' => '22'));
$listSnapshot   = serialize($listRaw);
$loadedSnapshot = serialize($loadedRaw);
$fallbackResult = $aiTest->getPromptObjectScopeTest('execution', 33, $listRaw, $loadedRaw);
r(json_encode($fallbackResult['scope'])) && p() && e('{"project":22,"execution":33}'); // 步骤17：仅选择任务列表时补读执行主对象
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
r(json_encode($nullResult['scope'])) && p() && e('{"project":22,"execution":33}'); // 步骤26：主对象为 null 时补读
r(json_encode($missingResult['scope'])) && p() && e('[]'); // 步骤27：补读对象不存在时不凭请求 ID 返回范围
r(json_encode($unknownResult['scope'])) && p() && e('[]'); // 步骤28：补读返回空对象时返回空数组

$invalidObjects = array(false, 0, '', 'invalid', array('project' => 22));
$invalidObjectResults = array();
foreach($invalidObjects as $object) $invalidObjectResults[] = $aiTest->getPromptObjectScopeTest('execution', 33, (object)array('execution' => $object));
$expectedInvalidObjects = array_fill(0, count($invalidObjects), array('scope' => array(), 'loads' => array()));
r($invalidObjectResults === $expectedInvalidObjects) && p() && e('1'); // 步骤29：主对象为 false 或其他非对象类型时返回空数组且不补读
