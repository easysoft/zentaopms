#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

$bug = zenData('bug');
$bug->id->range('1-30');
$bug->product->range('1-6');
$bug->deleted->range('0{28},1,0');
$bug->gen(30);

$product = zenData('product');
$product->id->range('1-6');
$product->deleted->range('0{5},1');
$product->gen(6);

$query = zenData('userquery');
$query->id->range('1');
$query->module->range('bug');
$query->sql->range("t1.product = '2'");
$query->gen(1);

/**

title=测试 kanbanModel::getBugs2Imported();
timeout=0
cid=18195

- 默认获取可导入Bug列表，按BugID倒序排列，第一条的id属性 @28
- 默认获取可导入Bug列表，按BugID倒序排列，最后一条的id属性 @1
- 默认获取可导入Bug的总数 @24
- 排除已导入BugID后，可导入Bug的总数 @22
- 按BugID升序获取可导入Bug，第一条的id属性 @1
- 使用保存的搜索条件获取可导入Bug，第一条的id属性 @26
- 使用保存的搜索条件获取可导入Bug的总数 @5
- 使用不存在的搜索条件时回退为默认查询，第一条的id属性 @28
- 加分页参数后，检查结果条目数 @10
- 检查分页总条目 @24
- 使用会话中的查询条件获取可导入Bug，第一条的id属性 @4

*/

$kanban = new kanbanModelTest();

r($kanban->getBugs2ImportedTest()) && p('28:id') && e('28'); // 默认获取可导入Bug列表，按BugID倒序排列，第一条的id属性
r($kanban->getBugs2ImportedTest()) && p('1:id') && e('1');  // 默认获取可导入Bug列表，按BugID倒序排列，最后一条的id属性
r(count($kanban->getBugs2ImportedTest())) && p() && e('24'); // 默认获取可导入Bug的总数
r(count($kanban->getBugs2ImportedTest(0, 'id_desc', null, array(27, 28)))) && p() && e('22'); // 排除已导入BugID后，可导入Bug的总数
r($kanban->getBugs2ImportedTest(0, 'id_asc')) && p('1:id') && e('1'); // 按BugID升序获取可导入Bug，第一条的id属性
r($kanban->getBugs2ImportedTest(1)) && p('26:id') && e('26'); // 使用保存的搜索条件获取可导入Bug，第一条的id属性
r(count($kanban->getBugs2ImportedTest(1))) && p() && e('5'); // 使用保存的搜索条件获取可导入Bug的总数
r($kanban->getBugs2ImportedTest(1000001)) && p('28:id') && e('28'); // 使用不存在的搜索条件时回退为默认查询，第一条的id属性

$app->loadClass('pager', true);
$app->rawModule = 'kanban';
$app->rawMethod = 'importBug';
$pager = new pager(0, 10, 1);
$bugs = $kanban->getBugs2ImportedTest(0, 'id_desc', $pager);
r(count($bugs)) && p() && e('10'); // 加分页参数后，检查结果条目数
r($pager->recTotal) && p() && e('24'); // 检查分页总条目

$_SESSION['workBugQuery'] = 't1.id < 5';
r($kanban->getBugs2ImportedTest()) && p('4:id') && e('4'); // 使用会话中的查询条件获取可导入Bug，第一条的id属性
