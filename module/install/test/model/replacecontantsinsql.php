#!/usr/bin/env php
<?php

include dirname(__FILE__, 5) . '/test/lib/init.php';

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
$tester->loadModel('install');

/**

title=测试 installModel->replaceContantsInSQL();
timeout=0
cid=0

- 默认前缀替换为自定义前缀并限定数据库 @ok
- 已带自定义前缀的 SQL 不会被重复添加前缀 @ok
- 已限定的自定义前缀 SQL 保持不变 @ok
- 重复处理时结果保持幂等 @ok
- 非 zt 前缀的表名前缀替换 @ok
- 已带非 zt 前缀的 SQL 不会被重复添加前缀 @ok

*/

/* Check SQL constants replacement against expected SQL. */
function checkReplaceContantsInSQL($actual, $expected)
{
    return $actual === $expected ? 'ok' : "Expected: {$expected}; Actual: {$actual}";
}

$rawSQL      = 'ALTER TABLE `zt_project` ADD `color` varchar(7);';
$customSQL   = 'ALTER TABLE `zt_xmgl_project` ADD `color` varchar(7);';
$qualified   = 'ALTER TABLE zentao.`zt_xmgl_project` ADD `color` varchar(7);';
$replaced    = $tester->install->replaceContantsInSQL($rawSQL, 'zentao', 'public', 'mysql', 'zt_', 'zt_xmgl_');
$replaceOnce = $tester->install->replaceContantsInSQL($customSQL, 'zentao', 'public', 'mysql', 'zt_', 'zt_xmgl_');
$replacedTwice = $tester->install->replaceContantsInSQL($replaced, 'zentao', 'public', 'mysql', 'zt_', 'zt_xmgl_');

r(checkReplaceContantsInSQL($replaced, 'ALTER TABLE zentao.`zt_xmgl_project` ADD `color` varchar(7);')) && p() && e('ok'); // 默认前缀替换为自定义前缀并限定数据库
r(checkReplaceContantsInSQL($replaceOnce, $qualified)) && p() && e('ok'); // 已带自定义前缀的 SQL 不会被重复添加前缀
r(checkReplaceContantsInSQL($tester->install->replaceContantsInSQL($qualified, 'zentao', 'public', 'mysql', 'zt_', 'zt_xmgl_'), $qualified)) && p() && e('ok'); // 已限定的自定义前缀 SQL 保持不变
r(checkReplaceContantsInSQL($replacedTwice, $replaced)) && p() && e('ok'); // 重复处理时结果保持幂等
r(checkReplaceContantsInSQL($tester->install->replaceContantsInSQL($rawSQL, 'zentao', 'public', 'mysql', 'zt_', 'dd_'), 'ALTER TABLE zentao.`dd_project` ADD `color` varchar(7);')) && p() && e('ok'); // 非 zt 前缀的表名前缀替换
r(checkReplaceContantsInSQL($tester->install->replaceContantsInSQL('ALTER TABLE `dd_project` ADD `color` varchar(7);', 'zentao', 'public', 'mysql', 'zt_', 'dd_'), 'ALTER TABLE zentao.`dd_project` ADD `color` varchar(7);')) && p() && e('ok'); // 已带非 zt 前缀的 SQL 不会被重复添加前缀