#!/usr/bin/env php
<?php

/**

title=测试 entryModel::getApiTokenByID();
timeout=0
cid=0

- 执行$active
 - 属性account @apitoken_list_test
 - 属性prefix @at_10000001
 - 属性status @active
- 执行$expired属性status @expired
- 执行$revoked属性status @revoked
- 执行entry模块的getApiTokenByIDTest方法，参数是999999  @0
- 执行entry模块的getApiTokenByIDTest方法  @0
- 执行entry模块的getApiTokenByIDTest方法，参数是-1  @0

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');

$entry = new entryModelTest();
$data  = $entry->initApiTokensTest();

$active  = $entry->getApiTokenByIDTest($data['ids'][0]);
$expired = $entry->getApiTokenByIDTest($data['ids'][2]);
$revoked = $entry->getApiTokenByIDTest($data['ids'][3]);

r($active) && p('account,prefix,status') && e('apitoken_list_test,at_10000001,active');
r($expired) && p('status') && e('expired');
r($revoked) && p('status') && e('revoked');
r($entry->getApiTokenByIDTest(999999)) && p() && e('0');
r($entry->getApiTokenByIDTest(0)) && p() && e('0');
r($entry->getApiTokenByIDTest(-1)) && p() && e('0');