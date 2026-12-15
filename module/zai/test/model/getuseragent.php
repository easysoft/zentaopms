#!/usr/bin/env php
<?php

/**

title=测试 zaiModel::getUserAgent();
timeout=0
cid=0

- 表中没有 Agent 记录时返回空字符串 @1
- 账号只有 runner 时查询默认 Agent 返回空字符串 @1
- 默认查询返回当前账号的默认 Agent @agent-admin-001
- 开源版指定 runner 返回空字符串 @1
- 开源版不删除已有 runner 记录 @agent-admin-runner
- 企业版指定 runner 返回同一账号的 runner Agent @agent-admin-runner
- 切换到没有记录的账号时返回空字符串 @1
- 普通用户查询默认 Agent 时返回自己的 ID @agent-user1-002
- 只有其他账号配置了 runner 时返回空字符串 @1
- 命中记录的 agent 字段为空时返回空字符串 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';

$zai = $tester->loadModel('zai');
$dao = $zai->dao;
$originalAccount = $app->user->account;
$originalEdition = $config->edition;

$dao->begin();
$dao->delete()->from(TABLE_AI_USERAGENT)->exec();
$app->user->account = 'admin';
r($zai->getUserAgent() === '') && p() && e('1'); // 表中没有 Agent 记录时返回空字符串

$dao->insert(TABLE_AI_USERAGENT)->data(array('account' => 'admin', 'type' => 'runner', 'agent' => 'agent-admin-runner'))->exec();
r($zai->getUserAgent() === '') && p() && e('1'); // 账号只有 runner 时查询默认 Agent 返回空字符串

$dao->insert(TABLE_AI_USERAGENT)->data(array('account' => 'admin', 'type' => '', 'agent' => 'agent-admin-001'))->exec();
r($zai->getUserAgent()) && p() && e('agent-admin-001'); // 默认查询返回当前账号的默认 Agent

$config->edition = 'open';
r($zai->getUserAgent('runner') === '') && p() && e('1'); // 开源版指定 runner 返回空字符串
$storedRunner = $dao->select('agent')->from(TABLE_AI_USERAGENT)->where('account')->eq('admin')->andWhere('type')->eq('runner')->fetch('agent');
r($storedRunner) && p() && e('agent-admin-runner'); // 开源版不删除已有 runner 记录

$config->edition = 'biz';
r($zai->getUserAgent('runner')) && p() && e('agent-admin-runner'); // 企业版指定 runner 返回同一账号的 runner Agent
$config->edition = $originalEdition;

$app->user->account = 'user1';
r($zai->getUserAgent() === '') && p() && e('1'); // 切换到没有记录的账号时返回空字符串

$dao->insert(TABLE_AI_USERAGENT)->data(array('account' => 'user1', 'type' => '', 'agent' => 'agent-user1-002'))->exec();
r($zai->getUserAgent()) && p() && e('agent-user1-002'); // 普通用户查询默认 Agent 时返回自己的 ID
r($zai->getUserAgent('runner') === '') && p() && e('1'); // 只有其他账号配置了 runner 时返回空字符串

$dao->update(TABLE_AI_USERAGENT)->set('agent')->eq('')->where('account')->eq('user1')->andWhere('type')->eq('')->exec();
r($zai->getUserAgent() === '') && p() && e('1'); // 命中记录的 agent 字段为空时返回空字符串

$app->user->account = $originalAccount;
$dao->rollBack();
