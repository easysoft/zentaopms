#!/usr/bin/env php
<?php

/**

title=测试 aiModel::getFunctionCallSchema();
timeout=0
cid=15031

- 步骤1：有效的表单路径story.create属性title @需求
- 步骤2：有效的表单路径task.edit属性title @任务
- 步骤3：工单创建表单schema @工单
- 步骤4：问题创建表单schema @问题
- 步骤5：风险创建表单schema @风险
- 步骤6：空字符串输入 @0
- 步骤7：无效格式（不包含点） @0
- 步骤8：不存在的配置路径 @0
- 步骤9：客户需求编辑复用需求表单结构 @1
- 步骤10：用户需求编辑复用需求表单结构 @1
- 步骤11：客户需求编辑保留原页面路由 @epic
- 步骤12：用户需求编辑保留原页面路由 @requirement
- 步骤13：优先使用客户需求专属表单结构属性title @自定义客户需求
- 步骤14：批量动作指向用例模块 @testcase
- 步骤15：批量动作指向批量创建 @batchcreate
- 步骤16：批量动作适用于研发需求 @story
- 步骤17：批量用例为数组 @array
- 步骤18：批量步骤为文本 @string
- 步骤19：批量预期为文本 @string
- 步骤20：单条建用例步骤保持数组 @array
- 步骤21：批量用例数组必填 @1
- 步骤22：批量用例不支持单元测试类型 @0
- 步骤23：单条用例仍支持单元测试类型 @1
- 步骤24：批量用例保留其他类型 @1

*/

// 1. 导入依赖（路径固定，不可修改）
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

// 2. 用户登录（选择合适角色）
su('admin');

// 3. 创建测试实例（变量名与模块名一致）
$aiTest = new aiModelTest();

// 4. 强制要求：必须包含至少6个测试步骤
r($aiTest->getFunctionCallSchemaTest('story.create')) && p('title') && e('需求');             // 步骤1：有效的表单路径story.create
r($aiTest->getFunctionCallSchemaTest('task.edit')) && p('title') && e('任务');                // 步骤2：有效的表单路径task.edit
r($aiTest->getFunctionCallSchemaTest('ticket.create')) && p('title') && e('工单');            // 步骤3：工单创建表单schema
r($aiTest->getFunctionCallSchemaTest('issue.create')) && p('title') && e('问题');             // 步骤4：问题创建表单schema
r($aiTest->getFunctionCallSchemaTest('risk.create')) && p('title') && e('风险');              // 步骤5：风险创建表单schema
r($aiTest->getFunctionCallSchemaTest('')) && p() && e('0');                                  // 步骤6：空字符串输入
r($aiTest->getFunctionCallSchemaTest('invalidform')) && p() && e('0');                      // 步骤7：无效格式（不包含点）
r($aiTest->getFunctionCallSchemaTest('nonexistent.form')) && p() && e('0');                 // 步骤8：不存在的配置路径

$storySchema = $aiTest->getFunctionCallSchemaTest('story.edit');
r(is_object($storySchema) && $aiTest->getFunctionCallSchemaTest('epic.edit') == $storySchema) && p() && e('1');        // 步骤9：客户需求编辑复用需求表单结构
r(is_object($storySchema) && $aiTest->getFunctionCallSchemaTest('requirement.edit') == $storySchema) && p() && e('1'); // 步骤10：用户需求编辑复用需求表单结构
r($config->ai->targetForm['epic']['edit']->m) && p() && e('epic');                          // 步骤11：客户需求编辑保留原页面路由
r($config->ai->targetForm['requirement']['edit']->m) && p() && e('requirement');            // 步骤12：用户需求编辑保留原页面路由

$originalEpicSchema = $lang->ai->formSchema['epic']['edit'] ?? null;
$lang->ai->formSchema['epic']['edit'] = (object)array('title' => '自定义客户需求', 'type' => 'object');
r($aiTest->getFunctionCallSchemaTest('epic.edit')) && p('title') && e('自定义客户需求');     // 步骤13：优先使用客户需求专属表单结构
if($originalEpicSchema === null) unset($lang->ai->formSchema['epic']['edit']);
else $lang->ai->formSchema['epic']['edit'] = $originalEpicSchema;

$batchSchema = $aiTest->getFunctionCallSchemaTest('story.testcasebatchcreate');
$caseSchema  = $batchSchema->properties->cases->items;
$createSchema = $aiTest->getFunctionCallSchemaTest('story.testcasecreate');
r($config->ai->targetForm['story']['testcasebatchcreate']->m) && p() && e('testcase');              // 步骤14：批量动作指向用例模块
r($config->ai->targetForm['story']['testcasebatchcreate']->f) && p() && e('batchcreate');           // 步骤15：批量动作指向批量创建
r($config->ai->targetForm['story']['testcasebatchcreate']->for) && p() && e('story');               // 步骤16：批量动作适用于研发需求
r($batchSchema->properties->cases->type) && p() && e('array');                                      // 步骤17：批量用例为数组
r($caseSchema->properties->steps->type) && p() && e('string');                                     // 步骤18：批量步骤为文本
r($caseSchema->properties->expects->type) && p() && e('string');                                   // 步骤19：批量预期为文本
r($createSchema->properties->steps->type) && p() && e('array');                                    // 步骤20：单条建用例步骤保持数组
r(in_array('cases', $batchSchema->required)) && p() && e('1');                                     // 步骤21：批量用例数组必填
r(in_array('unit', $caseSchema->properties->type->enum)) && p() && e('0');                           // 步骤22：批量用例不支持单元测试类型
r(in_array('unit', $createSchema->properties->type->enum)) && p() && e('1');                         // 步骤23：单条用例仍支持单元测试类型
r(in_array('feature', $caseSchema->properties->type->enum)) && p() && e('1');                        // 步骤24：批量用例保留其他类型
