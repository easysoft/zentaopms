#!/usr/bin/env php
<?php

/**

title=测试 programplanZen::shiftCopyDate();
timeout=0
cid=0

- 正数偏移按天数向后顺延日期 @2026-01-15
- 负数偏移按天数向前顺延日期 @2026-03-01
- 偏移天数为零时保持原日期 @2026-01-05
- 跨月偏移时正确计算月末日期 @2026-03-01
- 闰年二月偏移时正确进入三月 @2024-03-01
- 跨年偏移时正确切换年份 @2027-01-01
- 带时间日期偏移后仅保留日期部分 @2026-01-06
- 无法解析的日期保持原值 @not-a-date

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';

su('admin');

$zen = initReference('programplan', 'zen');
$func = $zen->getMethod('shiftCopyDate');
$func->setAccessible(true);

$instance = $zen->newInstance();

r($func->invokeArgs($instance, array('2026-01-05', 10))) && p() && e('2026-01-15'); // 正数偏移按天数向后顺延日期
r($func->invokeArgs($instance, array('2026-03-11', -10))) && p() && e('2026-03-01'); // 负数偏移按天数向前顺延日期
r($func->invokeArgs($instance, array('2026-01-05', 0))) && p() && e('2026-01-05'); // 偏移天数为零时保持原日期
r($func->invokeArgs($instance, array('2026-02-28', 1))) && p() && e('2026-03-01'); // 跨月偏移时正确计算月末日期
r($func->invokeArgs($instance, array('2024-02-28', 2))) && p() && e('2024-03-01'); // 闰年二月偏移时正确进入三月
r($func->invokeArgs($instance, array('2026-12-31', 1))) && p() && e('2027-01-01'); // 跨年偏移时正确切换年份
r($func->invokeArgs($instance, array('2026-01-05 18:30:00', 1))) && p() && e('2026-01-06'); // 带时间日期偏移后仅保留日期部分
r($func->invokeArgs($instance, array('not-a-date', 5))) && p() && e('not-a-date'); // 无法解析的日期保持原值
