#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

$story = zenData('story');
$story->id->range('1-30');
$story->product->range('1-5');
$story->type->range('story{20},requirement{5},epic{5}');
$story->vision->range('rnd{30}');
$story->deleted->range('0{29},1');
$story->gen(30);

$product = zenData('product');
$product->id->range('1-5');
$product->deleted->range('0{5}');
$product->gen(5);

$query = zenData('userquery');
$query->id->range('1');
$query->module->range('story');
$query->sql->range("t1.type = 'requirement'");
$query->gen(1);

/**

title=测试 kanbanModel::getStories2Imported();
timeout=0
cid=18194

- 默认获取可导入需求列表，按需求ID倒序排列，第一条的id属性 @20
- 默认获取可导入需求列表，按需求ID倒序排列，最后一条的id属性 @1
- 默认获取可导入需求的总数 @20
- 获取类型为requirement的可导入需求，第一条的id属性 @25
- 获取类型为requirement的可导入需求的总数 @5
- 获取类型为epic的可导入需求，第一条的id属性 @29
- 获取类型为epic的可导入需求的总数 @4
- 获取全部类型可导入需求的总数 @29
- 按需求ID升序获取可导入需求，第一条的id属性 @1
- 排除已导入需求ID后，可导入需求的总数 @18
- 使用保存的搜索条件获取可导入需求，第一条的id属性 @25
- 使用保存的搜索条件获取可导入需求的总数 @5
- 使用不存在的搜索条件时回退为默认查询，第一条的id属性 @29
- 加分页参数后，检查结果条目数 @10
- 检查分页总条目 @20
- 使用会话中的查询条件获取可导入需求，第一条的id属性 @4

*/

$kanban = new kanbanModelTest();

r($kanban->getStories2ImportedTest()) && p('20:id') && e('20'); // 默认获取可导入需求列表，按需求ID倒序排列，第一条的id属性
r($kanban->getStories2ImportedTest()) && p('1:id') && e('1');  // 默认获取可导入需求列表，按需求ID倒序排列，最后一条的id属性
r(count($kanban->getStories2ImportedTest())) && p() && e('20'); // 默认获取可导入需求的总数
r($kanban->getStories2ImportedTest('requirement')) && p('25:id') && e('25'); // 获取类型为requirement的可导入需求，第一条的id属性
r(count($kanban->getStories2ImportedTest('requirement'))) && p() && e('5'); // 获取类型为requirement的可导入需求的总数
r($kanban->getStories2ImportedTest('epic')) && p('29:id') && e('29'); // 获取类型为epic的可导入需求，第一条的id属性
r(count($kanban->getStories2ImportedTest('epic'))) && p() && e('4'); // 获取类型为epic的可导入需求的总数
r(count($kanban->getStories2ImportedTest('all'))) && p() && e('29'); // 获取全部类型可导入需求的总数
r($kanban->getStories2ImportedTest('story', 0, 'id_asc')) && p('1:id') && e('1'); // 按需求ID升序获取可导入需求，第一条的id属性
r(count($kanban->getStories2ImportedTest('story', 0, 'id_desc', null, array(19, 20)))) && p() && e('18'); // 排除已导入需求ID后，可导入需求的总数
r($kanban->getStories2ImportedTest('all', 1)) && p('25:id') && e('25'); // 使用保存的搜索条件获取可导入需求，第一条的id属性
r(count($kanban->getStories2ImportedTest('all', 1))) && p() && e('5'); // 使用保存的搜索条件获取可导入需求的总数
r($kanban->getStories2ImportedTest('all', 1000001)) && p('29:id') && e('29'); // 使用不存在的搜索条件时回退为默认查询，第一条的id属性

global $app;
$app->rawModule = 'kanban';
$app->rawMethod = 'importstory';
$app->loadClass('pager', true);
$pager = new pager(0, 10, 1);
$stories = $kanban->getStories2ImportedTest('story', 0, 'id_desc', $pager);
r(count($stories)) && p() && e('10'); // 加分页参数后，检查结果条目数
r($pager->recTotal) && p() && e('20'); // 检查分页总条目

$_SESSION['workStoryQuery'] = 't1.id < 5';
r($kanban->getStories2ImportedTest()) && p('4:id') && e('4'); // 使用会话中的查询条件获取可导入需求，第一条的id属性
