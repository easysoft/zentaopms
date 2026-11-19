#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

/**

title=测试 biModel::getLogFile();
timeout=0
cid=15174

- 步骤1：正常调用getLogFile方法返回字符串 @1
- 步骤2：验证返回值包含日志目录 @1
- 步骤3：验证返回值包含bi_sync前缀 @1
- 步骤4：验证返回值包含.jsonl扩展名 @1
- 步骤5：验证返回值包含当前日期 @1

*/

$biTest = new biModelTest();

r(is_string($biTest->getLogFileTest())) && p() && e('1'); // 步骤1：正常调用getLogFile方法返回字符串
r(strpos($biTest->getLogFileTest(), 'log/') !== false) && p() && e('1'); // 步骤2：验证返回值包含日志目录
r(strpos($biTest->getLogFileTest(), 'bi_sync-') !== false) && p() && e('1'); // 步骤3：验证返回值包含bi_sync前缀
r(str_ends_with($biTest->getLogFileTest(), '.jsonl')) && p() && e('1'); // 步骤4：验证返回值包含.jsonl扩展名
r(strpos($biTest->getLogFileTest(), date('Ymd')) !== false) && p() && e('1'); // 步骤5：验证返回值包含当前日期
