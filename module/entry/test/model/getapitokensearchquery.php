#!/usr/bin/env php
<?php

/**

title=测试 entryModel::getApiTokenSearchQuery();
timeout=0
cid=0

- 执行entry模块的getApiTokenSearchQueryTest方法，参数是'all', $queryID) ===   @1
- 执行entry模块的getApiTokenSearchQueryTest方法，参数是'bysearch', 0  @ 1 = 1
- 执行entry模块的getApiTokenSearchQueryTest方法，参数是'bysearch', 0  @`account` = 'admin'
- 执行entry模块的getApiTokenSearchQueryTest方法，参数是'bysearch', $queryID  @`account` = 'admin'
- 执行$_SESSION['entryApiTokenForm'][0]['field'] ??  @account
- 执行entry模块的getApiTokenSearchQueryTest方法，参数是'bysearch', 999999  @ 1 = 1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');

$entry = new entryModelTest();
$dao   = $tester->loadModel('entry')->dao;
$dao->delete()->from(TABLE_USERQUERY)->where('module')->eq('entryApiToken')->exec();

$form = serialize(array('field1' => 'account', 'operator1' => '=', 'value1' => 'admin'));
$query = new stdclass();
$query->account  = 'admin';
$query->module   = 'entryApiToken';
$query->title    = 'API Token 查询';
$query->form     = $form;
$query->sql      = "`account` = 'admin'";
$query->shortcut = 0;
$query->common   = 0;
$dao->insert(TABLE_USERQUERY)->data($query)->exec();
$queryID = (int)$dao->lastInsertID();

unset($_SESSION['entryApiTokenQuery'], $_SESSION['entryApiTokenForm']);

r($entry->getApiTokenSearchQueryTest('all', $queryID) === '') && p() && e('1');
r($entry->getApiTokenSearchQueryTest('bysearch', 0)) && p() && e(' 1 = 1');

$_SESSION['entryApiTokenQuery'] = "`account` = 'admin'";
r($entry->getApiTokenSearchQueryTest('bysearch', 0)) && p() && e("`account` = 'admin'");

r($entry->getApiTokenSearchQueryTest('bysearch', $queryID)) && p() && e("`account` = 'admin'");
r($_SESSION['entryApiTokenForm'][0]['field'] ?? '') && p() && e('account');
r($entry->getApiTokenSearchQueryTest('bysearch', 999999)) && p() && e(' 1 = 1');