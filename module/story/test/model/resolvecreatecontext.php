#!/usr/bin/env php
<?php

/**

title=测试 storyModel::resolveCreateContext();
timeout=0
cid=20001

- 项目上下文只解析为项目关联。属性contextID,executionID,projectID @1,0,1
- 只有项目ID时只解析为项目关联。属性contextID,executionID,projectID @1,0,1
- 只有执行ID时解析执行并从执行推导项目。属性contextID,executionID,projectID @2,2,1
- 执行上下文解析执行并从执行推导项目。属性contextID,executionID,projectID @2,2,1
- 项目和执行匹配时同时解析两个关联。属性contextID,executionID,projectID @2,2,1
- 项目ID放在旧执行参数位置时规范化为项目关联。属性contextID,executionID,projectID @1,0,1
- 旧项目参数与页面项目上下文不一致时校验失败。 @1
- 执行不属于项目时校验失败。 @1
- 请求项目与页面项目上下文不一致时校验失败。 @1
- 项目集不能作为需求创建的执行上下文。 @1
- 项目集不能作为需求创建的执行。 @1
- 创建需求时执行不属于项目则不插入需求。 @1
- create 收到无效 context 时返回明确错误。 @1
- createTwins 收到无效 context 时返回明确错误。 @1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';

$project = zenData('project');
$project->id->range('1-5');
$project->project->range('0,1,2,0,0');
$project->type->range('project,sprint,sprint,program,project');
$project->multiple->range('1');
$project->gen(5);

$tester->config->systemMode = 'ALM';
$tester->loadModel('story');

$projectContext   = $tester->story->resolveCreateContext(1);
$projectOnly      = $tester->story->resolveCreateContext(0, 0, 1);
$executionOnly    = $tester->story->resolveCreateContext(0, 2, 0);
$executionContext = $tester->story->resolveCreateContext(2);
$bothMatched      = $tester->story->resolveCreateContext(0, 2, 1);
$legacyProject    = $tester->story->resolveCreateContext(0, 1, 0);
$legacyMismatched = $tester->story->resolveCreateContext(1, 5, 0);
$mismatched       = $tester->story->resolveCreateContext(0, 3, 1);
$projectMismatched = $tester->story->resolveCreateContext(1, 0, 2);
$programContext   = $tester->story->resolveCreateContext(4);
$programExecution = $tester->story->resolveCreateContext(0, 4, 0);

r($projectContext)   && p('contextID,executionID,projectID') && e('1,0,1'); // 项目上下文只解析为项目关联
r($projectOnly)      && p('contextID,executionID,projectID') && e('1,0,1'); // 只有项目ID时只解析为项目关联
r($executionOnly)    && p('contextID,executionID,projectID') && e('2,2,1'); // 只有执行ID时解析执行并从执行推导项目
r($executionContext) && p('contextID,executionID,projectID') && e('2,2,1'); // 执行上下文解析执行并从执行推导项目
r($bothMatched)      && p('contextID,executionID,projectID') && e('2,2,1'); // 项目和执行匹配时同时解析两个关联
r($legacyProject)    && p('contextID,executionID,projectID') && e('1,0,1'); // 项目ID放在旧执行参数位置时规范化为项目关联
r($legacyMismatched === false) && p() && e('1');                           // 旧项目参数与页面项目上下文不一致时校验失败
r($mismatched === false) && p() && e('1');                                 // 执行不属于项目时校验失败
r($projectMismatched === false) && p() && e('1');                          // 请求项目与页面项目上下文不一致时校验失败
r($programContext === false) && p() && e('1');                             // 项目集不能作为需求创建的执行上下文
r($programExecution === false) && p() && e('1');                           // 项目集不能作为需求创建的执行

$storyModel = new storyModel();

dao::$errors = array();
$invalidContext = array('contextID' => 0, 'executionID' => 0);
$invalidCreate  = $storyModel->create((object)array('product' => 1), 0, 0, '', 0, 0, $invalidContext);
r($invalidCreate === false && !empty(dao::getError()['context'])) && p() && e('1'); // create 收到无效 context 时返回明确错误

dao::$errors = array();
$invalidTwins = $storyModel->createTwins((object)array('branches' => array()), 0, 0, '', 0, 0, $invalidContext);
r($invalidTwins === false && !empty(dao::getError()['context'])) && p() && e('1'); // createTwins 收到无效 context 时返回明确错误

dao::$errors = array();
$storyCount = $tester->dao->select('COUNT(1) AS count')->from(TABLE_STORY)->fetch('count');
$created    = $storyModel->create((object)array('product' => 1), 3, 0, '', 0, 1);
$afterCount = $tester->dao->select('COUNT(1) AS count')->from(TABLE_STORY)->fetch('count');
r($created === false && $afterCount == $storyCount) && p() && e('1'); // 创建需求时执行不属于项目则不插入需求
