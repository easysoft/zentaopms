#!/usr/bin/env php
<?php

/**

title=测试 entryModel::getApiTokenList();
timeout=0
cid=0

- 执行$all @5
- 执行$active @3
- 执行$expired[0]->status @expired
- 执行$revoked[0]->status @revoked
- 执行$all[0]->id === $data['ids'][0] @1
- 执行$fallback[0]->id === $data['ids'][4] @1
- 执行$empty @0

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');

$entry = new entryModelTest();
$data  = $entry->initApiTokensTest();

$accountQuery = "`account` = '{$data['account']}'";
$all          = $entry->getApiTokenListTest('all', 'id_asc', $accountQuery);
$active       = $entry->getApiTokenListTest('active', 'id_asc', $accountQuery);
$expired      = $entry->getApiTokenListTest('expired', 'id_desc', $accountQuery);
$revoked      = $entry->getApiTokenListTest('revoked', 'id_desc', $accountQuery);
$fallback     = $entry->getApiTokenListTest('all', 'unknown_desc', $accountQuery);
$empty        = $entry->getApiTokenListTest('all', 'id_desc', "`account` = 'missing_api_token'");

r(count($all)) && p() && e('5');
r(count($active)) && p() && e('3');
r($expired[0]->status) && p() && e('expired');
r($revoked[0]->status) && p() && e('revoked');
r($all[0]->id === $data['ids'][0]) && p() && e('1');
r($fallback[0]->id === $data['ids'][4]) && p() && e('1');
r(count($empty)) && p() && e('0');