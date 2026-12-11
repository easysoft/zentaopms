#!/usr/bin/env php
<?php

/**

title=测试 storyModel->linkToExecutionForCreate();
timeout=0
cid=18652

- 不传入执行，也不传入需求。 @0
- 传入执行，不传入需求。 @0
- 不传入执行，传入需求。 @0
- 传入项目，传入需求。属性action @linked2project
- 传入看板执行，传入需求。属性action @linked2kanban
- 传入迭代执行，传入需求。属性action @linked2execution
- 传入不启用迭代的执行，传入需求。属性action @linked2project
- 传入看板执行，传入需求，再传入额外信息。属性action @linked2kanban
- 同时传入项目和执行时，需求和两个对象都建立关联。 @1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

zenData('story')->gen(5);
$project = zenData('project');
$project->id->range('11-20');
$project->project->range('0,1{3},11');
$project->type->range('project,kanban,sprint,sprint,sprint');
$project->multiple->range('1{3},0,0');
$project->gen(5);

$storyTest = new storyTaoTest();

r($storyTest->linkToExecutionForCreateTest(0,  0)) && p() && e('0'); //不传入执行，也不传入需求。
r($storyTest->linkToExecutionForCreateTest(11, 0)) && p() && e('0'); //传入执行，不传入需求。
r($storyTest->linkToExecutionForCreateTest(0,  1)) && p() && e('0'); //不传入执行，传入需求。

r($storyTest->linkToExecutionForCreateTest(11, 1)) && p('action') && e('linked2project');   //传入项目，传入需求。
r($storyTest->linkToExecutionForCreateTest(12, 1)) && p('action') && e('linked2kanban');    //传入看板执行，传入需求。
r($storyTest->linkToExecutionForCreateTest(13, 1)) && p('action') && e('linked2execution'); //传入迭代执行，传入需求。
r($storyTest->linkToExecutionForCreateTest(14, 1, '', 1)) && p('action') && e('linked2project'); //传入不启用迭代的执行、项目，传入需求。

r($storyTest->linkToExecutionForCreateTest(12, 1, 'laneID=1&columnID=2')) && p('action') && e('linked2kanban'); //传入看板执行，传入需求，再传入额外信息。
$bothLinked = $storyTest->linkToExecutionForCreateTest(15, 1, '', 11);
r($bothLinked['linkedProjects'] === '11,15') && p() && e('1'); // 同时传入项目和执行时建立两个关联。
