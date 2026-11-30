#!/usr/bin/env php
<?php

/**

title=测试 entryModel::revokeApiToken();
timeout=0
cid=0

- 执行entry模块的revokeApiTokenTest方法，参数是$data['ids'][0]  @1
- 执行getApiTokenByIDTest($data['ids'][0])模块的status方法  @revoked
- 执行entry模块的revokeApiTokenTest方法，参数是$data['ids'][0]  @0
- 执行entry模块的revokeApiTokenTest方法，参数是$data['ids'][2]  @0
- 执行entry模块的revokeApiTokenTest方法，参数是$data['ids'][3]  @0
- 执行entry模块的revokeApiTokenTest方法，参数是999999  @0

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');

$entry = new entryModelTest();
$data  = $entry->initApiTokensTest();

r($entry->revokeApiTokenTest($data['ids'][0])) && p() && e('1');
r($entry->getApiTokenByIDTest($data['ids'][0])->status) && p() && e('revoked');
r($entry->revokeApiTokenTest($data['ids'][0])) && p() && e('0');
r($entry->revokeApiTokenTest($data['ids'][2])) && p() && e('0');
r($entry->revokeApiTokenTest($data['ids'][3])) && p() && e('0');
r($entry->revokeApiTokenTest(999999)) && p() && e('0');