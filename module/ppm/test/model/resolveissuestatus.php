#!/usr/bin/env php
<?php

/**

title=测试 ppmModel::resolveIssueStatus();
timeout=0
cid=0

- 缺陷的等待状态映射为激活 @active
- 缺陷的已解决状态映射为已解决 @resolved
- 静态扫描忽略状态直接映射 @ignore
- 全部状态返回空筛选值
- 空状态返回空筛选值
- 缺陷不支持的待办状态返回false
- 未知类型返回false
- 配置列表中登记的状态可以直接透传

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

error_reporting(E_ERROR);

global $config;

zenData('user')->gen(1);
su('admin');

$ppmModel = new ppmModelTest();

r($ppmModel->resolveIssueStatusTest('bug', 'wait'))            && p() && e('active');
r($ppmModel->resolveIssueStatusTest('bug', 'solved'))          && p() && e('resolved');
r($ppmModel->resolveIssueStatusTest('static', 'ignore'))       && p() && e('ignore');
r($ppmModel->resolveIssueStatusTest('bug', 'all') === '' ? 1 : 0)  && p() && e('1');
r($ppmModel->resolveIssueStatusTest('bug', '') === '' ? 1 : 0)     && p() && e('1');
r($ppmModel->resolveIssueStatusTest('bug', 'todo') === false ? 1 : 0) && p() && e('1');
r($ppmModel->resolveIssueStatusTest('unknown', 'wait') === false ? 1 : 0) && p() && e('1');

$config->ppm->issueStatusList['manual'][] = 'converted';
r($ppmModel->resolveIssueStatusTest('manual', 'converted')) && p() && e('converted');
