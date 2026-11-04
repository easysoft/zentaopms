#!/usr/bin/env php
<?php

/**

title=测试 aiModel::getPromptObjectScopeName();
timeout=0
cid=0

- 步骤1：复用产品、项目和执行主对象的名称且不重复读取 @1
- 步骤2：读取名称不修改原始对象 @1
- 步骤3：按产品 ID 补读产品名称 @{"scopeName":"产品 A","loads":[[11,"product"]]}
- 步骤4：按项目 ID 补读项目名称 @{"scopeName":"项目 A","loads":[[22,"project"]]}
- 步骤5：按执行 ID 补读执行名称 @{"scopeName":"迭代 A","loads":[[33,"execution"]]}
- 步骤6：已加载对象的 ID 不匹配时补读正确对象 @{"scopeName":"产品 A","loads":[[11,"product"]]}
- 步骤7：已加载对象缺少名称时补读 @{"scopeName":"产品 A","loads":[[11,"product"]]}
- 步骤8：无归属时返回空名称且不读取对象 @1
- 步骤9：归属对象不存在时返回空名称 @1
- 步骤10：已加载对象为非对象类型时补读正确对象 @1
- 步骤11：任务通过需求补齐产品后返回产品名称 @产品 A
- 步骤12：执行选择项目归属时返回项目名称 @项目 A
- 步骤13：仅选择关联列表时按补读得到的范围读取名称 @项目 A
- 步骤14：需求别名返回所属产品名称 @产品 A

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$aiTest = new aiModelTest();
$objects = array
(
    'product'   => array(11 => (object)array('id' => 11, 'name' => '产品 A')),
    'project'   => array(22 => (object)array('id' => 22, 'name' => '项目 A')),
    'execution' => array(33 => (object)array('id' => 33, 'name' => '迭代 A', 'project' => 22))
);

/* Reuse only an object that matches the selected scope type and ID. */
$rawObject = (object)array('product' => $objects['product'][11], 'project' => $objects['project'][22], 'execution' => $objects['execution'][33]);
$snapshot  = serialize($rawObject);
$reused    = array();
foreach(array('product' => 11, 'project' => 22, 'execution' => 33) as $type => $id) $reused[] = $aiTest->getPromptObjectScopeNameTest(array($type => $id), $rawObject);
$expectedReused = array
(
    array('scopeName' => '产品 A', 'loads' => array()),
    array('scopeName' => '项目 A', 'loads' => array()),
    array('scopeName' => '迭代 A', 'loads' => array())
);
r($reused === $expectedReused) && p() && e('1'); // 步骤1：复用产品、项目和执行主对象的名称且不重复读取
r(serialize($rawObject) === $snapshot) && p() && e('1'); // 步骤2：读取名称不修改原始对象

$productName   = $aiTest->getPromptObjectScopeNameTest(array('product' => 11), new stdclass(), $objects);
$projectName   = $aiTest->getPromptObjectScopeNameTest(array('project' => 22), new stdclass(), $objects);
$executionName = $aiTest->getPromptObjectScopeNameTest(array('execution' => 33), new stdclass(), $objects);
r(json_encode($productName, JSON_UNESCAPED_UNICODE)) && p() && e('{"scopeName":"产品 A","loads":[[11,"product"]]}'); // 步骤3：按产品 ID 补读产品名称
r(json_encode($projectName, JSON_UNESCAPED_UNICODE)) && p() && e('{"scopeName":"项目 A","loads":[[22,"project"]]}'); // 步骤4：按项目 ID 补读项目名称
r(json_encode($executionName, JSON_UNESCAPED_UNICODE)) && p() && e('{"scopeName":"迭代 A","loads":[[33,"execution"]]}'); // 步骤5：按执行 ID 补读执行名称

$mismatched = $aiTest->getPromptObjectScopeNameTest(array('product' => 11), (object)array('product' => (object)array('id' => 99, 'name' => '其他产品')), $objects);
$noName     = $aiTest->getPromptObjectScopeNameTest(array('product' => 11), (object)array('product' => (object)array('id' => 11)), $objects);
r(json_encode($mismatched, JSON_UNESCAPED_UNICODE)) && p() && e('{"scopeName":"产品 A","loads":[[11,"product"]]}'); // 步骤6：已加载对象的 ID 不匹配时补读正确对象
r(json_encode($noName, JSON_UNESCAPED_UNICODE)) && p() && e('{"scopeName":"产品 A","loads":[[11,"product"]]}'); // 步骤7：已加载对象缺少名称时补读

$emptyScope = $aiTest->getPromptObjectScopeNameTest(array(), $rawObject, $objects);
$missing    = $aiTest->getPromptObjectScopeNameTest(array('product' => 404), new stdclass(), $objects);
r($emptyScope === array('scopeName' => '', 'loads' => array())) && p() && e('1'); // 步骤8：无归属时返回空名称且不读取对象
r($missing === array('scopeName' => '', 'loads' => array(array(404, 'product')))) && p() && e('1'); // 步骤9：归属对象不存在时返回空名称

$invalidObjects = array(null, false, 11, '11', array('id' => 11, 'name' => '其他产品'));
$invalidResults = array();
foreach($invalidObjects as $object) $invalidResults[] = $aiTest->getPromptObjectScopeNameTest(array('product' => 11), (object)array('product' => $object), $objects);
r($invalidResults === array_fill(0, count($invalidObjects), $productName)) && p() && e('1'); // 步骤10：已加载对象为非对象类型时补读正确对象

/* The name follows the resolved scope, including linked stories and reloaded objects. */
$taskRaw   = (object)array('task' => (object)array('id' => 101, 'name' => '开发任务', 'story' => 55, 'project' => 22, 'execution' => 33));
$taskScope = $aiTest->getPromptObjectScopeTest('task', 101, $taskRaw, null, array(55 => (object)array('id' => 55, 'product' => 11)));
$taskName  = $aiTest->getPromptObjectScopeNameTest($taskScope['scope'], $taskRaw, $objects);
r($taskName['scopeName']) && p() && e('产品 A'); // 步骤11：任务通过需求补齐产品后返回产品名称

$executionRaw   = (object)array('execution' => $objects['execution'][33]);
$executionScope = $aiTest->getPromptObjectScopeTest('execution', 33, $executionRaw);
$selectedName   = $aiTest->getPromptObjectScopeNameTest($executionScope['scope'], $executionRaw, $objects);
r($selectedName['scopeName']) && p() && e('项目 A'); // 步骤12：执行选择项目归属时返回项目名称

$listRaw       = (object)array('tasks' => array((object)array('id' => 101, 'name' => '开发任务')));
$reloadedScope = $aiTest->getPromptObjectScopeTest('execution', 33, $listRaw, $executionRaw);
$reloadedName  = $aiTest->getPromptObjectScopeNameTest($reloadedScope['scope'], $listRaw, $objects);
r($reloadedName['scopeName']) && p() && e('项目 A'); // 步骤13：仅选择关联列表时按补读得到的范围读取名称

$storyRaw  = (object)array('story' => (object)array('id' => 55, 'title' => '用户需求', 'product' => 11));
$epicScope = $aiTest->getPromptObjectScopeTest('epic', 55, $storyRaw);
$epicName  = $aiTest->getPromptObjectScopeNameTest($epicScope['scope'], $storyRaw, $objects);
r($epicName['scopeName']) && p() && e('产品 A'); // 步骤14：需求别名返回所属产品名称
