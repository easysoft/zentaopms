#!/usr/bin/env php
<?php

/**

title=测试 userTao->fetchProjectStoryCountAndEstimate();
timeout=0
cid=19671

- 传入空数组，返回空数组。 @0
- 研发综合界面下有 3 个项目。 @3
- 项目 1 的需求数为 5。属性count @5
- 项目 1 的需求规模总和为 15。属性estimate @15.00
- 项目 2 的需求数为 5。属性count @5
- 项目 2 的需求规模总和为 31。属性estimate @31.00
- 项目 5 关联的 5 条需求均为父需求，需求数仍计入。属性count @5
- 项目 5 的需求规模不计入父需求，为 0。属性estimate @0.00
- 运营管理界面下有 3 个项目。 @3
- 项目 3 的需求数为 5。属性count @5
- 项目 3 的需求规模总和为 20。属性estimate @20.00
- 项目 4 的需求数为 5。属性count @5
- 项目 4 的需求规模总和为 27。属性estimate @27.00
- 项目 6 的 5 条需求中有 2 条已删除，需求数为 3。属性count @3
- 项目 6 的需求规模不计入已删除需求，为 6。属性estimate @6.00

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

$projectTable = zenData('project');
$projectTable->type->range('project');
$projectTable->multiple->range('1{6}');
$projectTable->vision->range('rnd{2},lite{2},rnd{1},lite{1}');
$projectTable->deleted->range('0{7},1');
$projectTable->gen(6);

$projectStory = zenData('projectstory');
$projectStory->project->range('1-20{5}');
$projectStory->story->range('1-100');
$projectStory->gen(100);

$storyTable = zenData('story');
$storyTable->estimate->range('1-9');
$storyTable->isParent->range('0{20},1{5},0{75}');
$storyTable->deleted->range('0{25},1{2},0{73}');
$storyTable->gen(100);

global $config;

$userTest = new userTaoTest();

$projectIdList = array(1, 2, 3, 4, 5, 6);

$stories = $userTest->fetchProjectStoryCountAndEstimateTest(array());
r(count($stories)) && p()  && e(0); // 传入空数组，返回空数组。

$config->vision = 'rnd';
$stories = $userTest->fetchProjectStoryCountAndEstimateTest($projectIdList);
r(count($stories)) && p()           && e(3);  // 研发综合界面下有 3 个项目。
r($stories[1])     && p('count')    && e(5);  // 项目 1 的需求数为 5。
r($stories[1])     && p('estimate') && e(15.00); // 项目 1 的需求规模总和为 15。
r($stories[2])     && p('count')    && e(5);  // 项目 2 的需求数为 5。
r($stories[2])     && p('estimate') && e(31.00); // 项目 2 的需求规模总和为 31。
r($stories[5])     && p('count')    && e(5);  // 项目 5 关联的 5 条需求均为父需求，需求数仍计入。
r($stories[5])     && p('estimate') && e(0.00); // 项目 5 的需求规模不计入父需求，为 0。

$config->vision = 'lite';
$stories = $userTest->fetchProjectStoryCountAndEstimateTest($projectIdList);
r(count($stories)) && p()           && e(3);  // 运营管理界面下有 3 个项目。
r($stories[3])     && p('count')    && e(5);  // 项目 3 的需求数为 5。
r($stories[3])     && p('estimate') && e(20.00); // 项目 3 的需求规模总和为 20。
r($stories[4])     && p('count')    && e(5);  // 项目 4 的需求数为 5。
r($stories[4])     && p('estimate') && e(27.00); // 项目 4 的需求规模总和为 27。
r($stories[6])     && p('count')    && e(3);  // 项目 6 的 5 条需求中有 2 条已删除，需求数为 3。
r($stories[6])     && p('estimate') && e(6.00); // 项目 6 的需求规模不计入已删除需求，为 6。