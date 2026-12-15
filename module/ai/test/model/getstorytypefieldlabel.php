#!/usr/bin/env php
<?php

/**

title=测试 aiModel::getStoryTypeFieldLabel();
timeout=0
cid=0

- 业务需求对象名称 @业务需求
- 业务需求名称字段 @业务需求名称
- 业务需求提词字段名 @业务需求名称
- 用户需求对象名称 @用户需求
- 用户需求名称字段 @用户需求名称
- 用户需求提词字段名 @用户需求名称
- 研发需求名称保持原字段 @软件需求名称
- 数据源对象键仍是story @story

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');

$aiTest = new aiModelTest();
$epic   = $aiTest->getStoryTypeFieldLabelTest('epic');
$requirement = $aiTest->getStoryTypeFieldLabelTest('requirement');

r($epic['common']) && p() && e('业务需求'); // 业务需求对象名称
r($epic['title']) && p() && e('业务需求名称'); // 业务需求名称字段
r($epic['definitionTitle']) && p() && e('业务需求名称'); // 业务需求提词字段名
r($requirement['common']) && p() && e('用户需求'); // 用户需求对象名称
r($requirement['title']) && p() && e('用户需求名称'); // 用户需求名称字段
r($requirement['definitionTitle']) && p() && e('用户需求名称'); // 用户需求提词字段名
r($epic['storyTitle']) && p() && e('研发需求名称'); // 研发需求名称保持原字段
r($epic['object']) && p() && e('story'); // 数据源对象键仍是story
