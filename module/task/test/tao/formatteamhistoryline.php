#!/usr/bin/env php
<?php

/**

title=测试 taskTao::formatTeamHistoryLine();
timeout=0
cid=0

- 执行taskTao模块的formatTeamHistoryLineTest方法，参数是'admin', 8, 2.5, 5.5, $users  @团队成员: 管理员, 预计: 8h, 消耗: 2.5h, 剩余: 5.5h

- 执行taskTao模块的formatTeamHistoryLineTest方法，参数是'user1', 8, 20, 4, $users  @团队成员: 用户一, 预计: 1d, 消耗: 2.5d, 剩余: 0.5d

- 执行taskTao模块的formatTeamHistoryLineTest方法，参数是'developer', 9, 3, 12, $users  @团队成员: 开发者, 预计: 1.5d, 消耗: 0.5d, 剩余: 2d

- 执行taskTao模块的formatTeamHistoryLineTest方法，参数是'missing', 0, 0, 0, $users  @团队成员: missing, 预计: 0h, 消耗: 0h, 剩余: 0h

- 执行taskTao模块的formatTeamHistoryLineTest方法，参数是'tester', '1.25', '2.5', '3.75', $users  @团队成员: 测试员, 预计: 1.25h, 消耗: 2.5h, 剩余: 3.75h

- 执行taskTao模块的formatTeamHistoryLineTest方法，参数是'admin', -1, -2, -3, $users  @团队成员: 管理员, 预计: 0h, 消耗: 0h, 剩余: 0h

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';
su('admin');

global $config;
$taskTao = new taskTaoTest();
if(!isset($config->execution)) $config->execution = new stdclass();

$users = array('admin' => '管理员', 'user1' => '用户一', 'developer' => '开发者', 'tester' => '测试员');
$config->execution->effortUnit       = 'hour';
$config->execution->defaultWorkhours = 8;
r($taskTao->formatTeamHistoryLineTest('admin', 8, 2.5, 5.5, $users)) && p() && e('团队成员: 管理员, 预计: 8h, 消耗: 2.5h, 剩余: 5.5h');

$config->execution->effortUnit = 'day';
r($taskTao->formatTeamHistoryLineTest('user1', 8, 20, 4, $users)) && p() && e('团队成员: 用户一, 预计: 1d, 消耗: 2.5d, 剩余: 0.5d');

$config->execution->defaultWorkhours = 6;
r($taskTao->formatTeamHistoryLineTest('developer', 9, 3, 12, $users)) && p() && e('团队成员: 开发者, 预计: 1.5d, 消耗: 0.5d, 剩余: 2d');

$config->execution->effortUnit = 'hour';
r($taskTao->formatTeamHistoryLineTest('missing', 0, 0, 0, $users)) && p() && e('团队成员: missing, 预计: 0h, 消耗: 0h, 剩余: 0h');
r($taskTao->formatTeamHistoryLineTest('tester', '1.25', '2.5', '3.75', $users)) && p() && e('团队成员: 测试员, 预计: 1.25h, 消耗: 2.5h, 剩余: 3.75h');
r($taskTao->formatTeamHistoryLineTest('admin', -1, -2, -3, $users)) && p() && e('团队成员: 管理员, 预计: 0h, 消耗: 0h, 剩余: 0h');
