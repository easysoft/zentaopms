#!/usr/bin/env php
<?php

/**

title=测试 cron::executeQueueTask();
timeout=0
cid=166179

- 框架致命错误按重试处理 @retry
- 框架致命错误标记为 framework_error @framework_error
- 错误内容保留在返回结果中 @1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 3) . '/control.php';

class cronControlHarness extends cron
{
    public function executeQueueTaskTest(object $task): array
    {
        return $this->executeQueueTask($task);
    }
}

su('admin');

$control = new cronControlHarness('cron', 'ajaxexec');
$control->loadModel('common');
$task    = (object)array(
    'payload' => json_encode(array('type' => 'zentao', 'command' => 'moduleName=ci&methodName=checkCompileStatus')),
);
$result = $control->executeQueueTaskTest($task);

r($result['result']) && p() && e('retry');
r($result['code']) && p() && e('framework_error');
r(strpos($result['message'], 'ERROR:') !== false) && p() && e('1');
