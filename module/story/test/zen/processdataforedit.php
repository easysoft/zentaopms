#!/usr/bin/env php
<?php

/**

title=测试 storyZen::processDataForEdit();
timeout=0
cid=0

- 步骤1：手动阶段改为研发中。属性stagedBy @admin
- 步骤2：手动阶段改为测试完毕。属性stagedBy @admin
- 步骤3：手动关闭需求。 @set:
- 步骤4：阶段未发生变化。 @unset
- 步骤5：同时修改计划和阶段。属性stagedBy @admin

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/storyzen.unittest.class.php';
error_reporting(E_ERROR);
su('admin');

$storyTest = new storyZenTest();
$oldStory  = array('type' => 'story', 'status' => 'active', 'stage' => 'planned');

$story = (object)array('stage' => 'developing');
r($storyTest->processDataForEditTest(1, $story, $oldStory)) && p('stagedBy') && e('admin'); // 步骤1：手动阶段改为研发中。

$story = (object)array('stage' => 'tested');
r($storyTest->processDataForEditTest(1, $story, $oldStory)) && p('stagedBy') && e('admin'); // 步骤2：手动阶段改为测试完毕。

$story = (object)array('stage' => 'closed');
$story = $storyTest->processDataForEditTest(1, $story, $oldStory);
r(property_exists($story, 'stagedBy') ? 'set:' . $story->stagedBy : 'unset') && p() && e('set:'); // 步骤3：手动关闭需求。

$story = (object)array('stage' => 'planned');
$story = $storyTest->processDataForEditTest(1, $story, $oldStory);
r(property_exists($story, 'stagedBy') ? 'set:' . $story->stagedBy : 'unset') && p() && e('unset'); // 步骤4：阶段未发生变化。

$_POST['plan'] = array(1, 2);
$story = (object)array('stage' => 'developed');
r($storyTest->processDataForEditTest(1, $story, $oldStory)) && p('stagedBy') && e('admin'); // 步骤5：同时修改计划和阶段。
