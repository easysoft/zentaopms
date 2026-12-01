#!/usr/bin/env php
<?php

/**

title=测试 aiModel::serializeDataToPrompt();
timeout=0
cid=15063

- 执行aiTest模块的serializeDataToPromptTest方法，参数是'task', '', array  @0
- 执行aiTest模块的serializeDataToPromptTest方法，参数是'bug', array  @0
- 执行aiTest模块的serializeDataToPromptTest方法，参数是'project', array  @0
- 执行aiTest模块的serializeDataToPromptTest方法，参数是'task', ', task.name, ', array  @{"任务":{"任务名称":"测试任务"}}
- 执行aiTest模块的serializeDataToPromptTest方法，参数是'story', array  @0
- 开源版按智能体配置序列化需求标题、描述和空验收标准 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');

$aiTest = new aiModelTest();

r($aiTest->serializeDataToPromptTest('task', '', array()))                                                 && p() && e('0');
r($aiTest->serializeDataToPromptTest('bug', array(array('bug', 'title')), array()))                        && p() && e('0');
r($aiTest->serializeDataToPromptTest('project', array(), array()))                                         && p() && e('0');
r($aiTest->serializeDataToPromptTest('task', ',task.name,', array('task' => array('name' => '测试任务')))) && p() && e('{"任务":{"任务名称":"测试任务"}}');
r($aiTest->serializeDataToPromptTest('story', array(), array()))                                           && p() && e('0');

$config->edition = 'open';
$app->loadLang('story');
$labels   = $lang->ai->moduleList['story'];
$expected = array($labels['common'] => array($lang->story->title => '需求 A', $labels['spec'] => '<p>描述 A</p>', $labels['verify'] => ''));
$story    = array('title' => '需求 A', 'spec' => '<p>描述 A</p>', 'verify' => '', 'status' => 'active', 'deleted' => '0');
$json     = $aiTest->instance->serializeDataToPrompt('story', ',story.title,story.spec,story.verify,story.deleted,', (object)array('story' => $story));
r(json_decode($json, true) === $expected) && p() && e('1'); // 开源版按智能体配置序列化需求标题、描述和空验收标准
