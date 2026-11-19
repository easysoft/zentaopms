#!/usr/bin/env php
<?php

/**

title=测试 syslogModel 排序参数兼容；
timeout=0
cid=0

- id_asc 归一化为 time_asc @time_asc
- date_asc 归一化为 time_asc @time_asc
- time_asc 保持升序 @time_asc
- id_desc 归一化为 time_desc @time_desc
- 非法排序名回退为 time_desc @time_desc

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

su('admin');
$log = new syslogModelTest();

r($log->normalizeOrderByTest('id_asc')) && p() && e('time_asc');
r($log->normalizeOrderByTest('date_asc')) && p() && e('time_asc');
r($log->normalizeOrderByTest('time_asc')) && p() && e('time_asc');
r($log->normalizeOrderByTest('id_desc')) && p() && e('time_desc');
r($log->normalizeOrderByTest('unsupported')) && p() && e('time_desc');
