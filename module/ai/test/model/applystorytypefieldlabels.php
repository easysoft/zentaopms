#!/usr/bin/env php
<?php

/**

title=测试 aiModel::applyStoryTypeFieldLabels();
timeout=0
cid=0

- 步骤1：业务需求对象名称 @业务需求
- 步骤2：业务需求名称字段替换研发需求 @业务需求名称
- 步骤3：不含研发需求的字段保持原样 @状态
- 步骤4：用户需求名称字段替换研发需求 @用户需求名称
- 步骤5：非目标分组不改研发需求文案 @研发需求名称
- 步骤6：需求文案为空时不生成分组文案 @0
- 步骤7：研发需求名称为空时不替换字段名 @研发需求名称
- 步骤8：业务需求名称为空时回退史诗名称 @史诗

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');

$aiTest = new aiModelTest();

r($aiTest->applyStoryTypeFieldLabelsTest('epic', 'common')) && p() && e('业务需求'); // 步骤1：业务需求对象名称
r($aiTest->applyStoryTypeFieldLabelsTest('epic', 'title')) && p() && e('业务需求名称'); // 步骤2：业务需求名称字段替换研发需求
r($aiTest->applyStoryTypeFieldLabelsTest('epic', 'status')) && p() && e('状态'); // 步骤3：不含研发需求的字段保持原样
r($aiTest->applyStoryTypeFieldLabelsTest('requirement', 'title')) && p() && e('用户需求名称'); // 步骤4：用户需求名称字段替换研发需求
r($aiTest->applyStoryTypeFieldLabelsTest('story', 'title')) && p() && e('研发需求名称'); // 步骤5：非目标分组不改研发需求文案
r($aiTest->applyStoryTypeFieldLabelsTest('epic', 'emptyStory')) && p() && e('0'); // 步骤6：需求文案为空时不生成分组文案
r($aiTest->applyStoryTypeFieldLabelsTest('epic', 'emptySR')) && p() && e('研发需求名称'); // 步骤7：研发需求名称为空时不替换字段名
r($aiTest->applyStoryTypeFieldLabelsTest('epic', 'emptyER')) && p() && e('史诗'); // 步骤8：业务需求名称为空时回退史诗名称