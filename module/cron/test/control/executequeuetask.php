#!/usr/bin/env php
<?php

/**

title=测试 cron::executeQueueTask();
timeout=0
cid=166179

- 文件或方法不存在时按空输出成功处理 @success
- 文件或方法不存在时不返回错误码 @1
- 文件或方法不存在时不返回错误信息 @1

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

r($result['result']) && p() && e('success');
r($result['code'] === '') && p() && e('1');
r($result['message'] === '') && p() && e('1');

$task = (object)array(
    'payload' => json_encode(array('type' => 'zentao', 'command' => 'moduleName=approval&methodName=checkTimeout')),
);
$result = $control->executeQueueTaskTest($task);

r($result['result']) && p() && e('success');
r($result['code'] === '') && p() && e('1');
r($result['message'] === '') && p() && e('1');
