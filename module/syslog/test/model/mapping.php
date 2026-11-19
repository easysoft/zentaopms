#!/usr/bin/env php
<?php

/**

title=测试 syslogModel topic 与级别映射；
timeout=0
cid=0

- Webhook objectType 映射到 webhook topic @webhook
- Entry objectType 映射到 entry_access topic @entry_access
- 报告模板 objectType 映射到 report_generation topic @report_generation
- 未登记 objectType 返回空 topic @0
- 未知 topic 显示名回退为原始值 @unknown_topic
- error 级别使用 danger 展示类型 @danger
- warning 级别使用 warning 展示类型 @warning
- info 级别使用 primary 展示类型 @primary

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');
$log = new syslogModelTest();

r($log->topicForObjectTypeTest('webhook')) && p() && e('webhook');
r($log->topicForObjectTypeTest('entry')) && p() && e('entry_access');
r($log->topicForObjectTypeTest('reporttemplate')) && p() && e('report_generation');
r($log->topicForObjectTypeTest('unknown')) && p() && e('0');
r($log->topicNameTest('unknown_topic')) && p() && e('unknown_topic');
r($log->getLevelTypeTest('error')) && p() && e('danger');
r($log->getLevelTypeTest('warning')) && p() && e('warning');
r($log->getLevelTypeTest('info')) && p() && e('primary');
