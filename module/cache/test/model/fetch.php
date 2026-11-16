#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 5) . '/lib/cache/cache.class.php';

$user = zenData('user');
$user->id->range('1-1');
$user->account->range('1-1');
$user->last->range('(M)-(w)')->type('timestamp')->format('YYYY-MM-DD hh:mm:ss');
$user->feedback->range('0');
$user->resetExpired->range('0');
$user->jira->range('0');
$user->deleted->range('0');
$user->gen(1);

su('admin');

global $tester;
$reflection = new ReflectionClass('Zentao\Cache\cache');
$cache      = $reflection->newInstanceWithoutConstructor();

/**

title=测试 cache::fetch();
timeout=0
cid=0

- 空表名直接返回 null @1
- 主键为 0 时直接返回 null @1
- 主键为空字符串时直接返回 null @1

*/

r($cache->fetch('', 1) === null)          && p() && e('1'); // 空表名直接返回 null
r($cache->fetch(TABLE_PROJECT, 0) === null) && p() && e('1'); // 主键为 0 时直接返回 null
r($cache->fetch(TABLE_PROJECT, '') === null) && p() && e('1'); // 主键为空字符串时直接返回 null