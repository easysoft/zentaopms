#!/usr/bin/env php
<?php

/**

title=测试 entryModel::buildApiTokenSearchForm();
timeout=0
cid=0

- 执行$form属性actionURL @/entry-apitoken.html?queryID=myQueryID
- 执行$form属性queryID @9
- 执行$form属性onMenuBar @no
- 执行$form['fields'] @account,createdBy

- 执行$form['params']['account']['values']['admin'] @1
- 执行$form['params']['createdBy']['values']['admin'] @1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->gen(3);
su('admin');

$entry = new entryModelTest();
$form  = $entry->buildApiTokenSearchFormTest(9, '/entry-apitoken.html?queryID=myQueryID');

r($form) && p('actionURL') && e('/entry-apitoken.html?queryID=myQueryID');
r($form) && p('queryID') && e('9');
r($form) && p('onMenuBar') && e('no');
r(implode(',', array_keys($form['fields']))) && p() && e('account,createdBy');
r(isset($form['params']['account']['values']['admin'])) && p() && e('1');
r(isset($form['params']['createdBy']['values']['admin'])) && p() && e('1');