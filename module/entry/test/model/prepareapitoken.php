#!/usr/bin/env php
<?php

/**

title=测试 entryModel::prepareApiToken();
timeout=0
cid=0

- 执行prepareApiTokenTest($noDate)模块的status方法  @active
- 执行prepareApiTokenTest($future)模块的status方法  @active
- 执行prepareApiTokenTest($past)模块的status方法  @expired
- 执行prepareApiTokenTest($revoked)模块的status方法  @revoked
- 执行prepareApiTokenTest($zeroDate)模块的status方法  @active
- 执行prepareApiTokenTest($both)模块的status方法  @revoked

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');

$entry = new entryModelTest();

$noDate = (object)array('expiresDate' => null, 'revokedDate' => null);
$future = (object)array('expiresDate' => date(DT_DATETIME1, time() + 3600), 'revokedDate' => null);
$past   = (object)array('expiresDate' => date(DT_DATETIME1, time() - 3600), 'revokedDate' => null);
$revoked = (object)array('expiresDate' => null, 'revokedDate' => date(DT_DATETIME1, time() - 60));
$zeroDate = (object)array('expiresDate' => '0000-00-00 00:00:00', 'revokedDate' => '0000-00-00 00:00:00');
$both     = (object)array('expiresDate' => date(DT_DATETIME1, time() - 3600), 'revokedDate' => date(DT_DATETIME1, time() - 60));

r($entry->prepareApiTokenTest($noDate)->status) && p() && e('active');
r($entry->prepareApiTokenTest($future)->status) && p() && e('active');
r($entry->prepareApiTokenTest($past)->status) && p() && e('expired');
r($entry->prepareApiTokenTest($revoked)->status) && p() && e('revoked');
r($entry->prepareApiTokenTest($zeroDate)->status) && p() && e('active');
r($entry->prepareApiTokenTest($both)->status) && p() && e('revoked');