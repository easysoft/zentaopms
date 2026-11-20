#!/usr/bin/env php
<?php

/**

title=projectModel->computeSchedule();
timeout=0
cid=1

- 测试开始日期和结束日期为 2025-01-01 和 2025-12-31
 - 属性begin @2025-01-01
 - 属性end @2025-12-31
 - 属性minWorkHours @8.0
 - 属性maxWorkHours @9.0
 - 属性workDays @~~
- 测试开始日期和结束日期为 2025-01-01 和 2026-12-31
 - 属性begin @2025-01-01
 - 属性end @2026-12-31
 - 属性minWorkHours @8.0
 - 属性maxWorkHours @9.0
 - 属性workDays @~~
- 没有旧排期时按工作日生成，周末不上班
 - 属性workDays @~~
 - 第calendar条的2025-03-01属性 @~~
 - 第calendar条的2025-03-03属性 @2025-03-03
 - 第calendar条的2025-03-07属性 @2025-03-07
 - 第calendar条的2025-03-08属性 @~~
- 旧范围日历为空且周六上班时，只补周六
 - 属性workDays @1
 - 第calendar条的2025-03-01属性 @2025-03-01
 - 第calendar条的2025-03-03属性 @~~
 - 第calendar条的2025-03-08属性 @2025-03-08
 - 第calendar条的2025-03-02属性 @~~
- 旧范围日历为空且周日上班时，只补周日
 - 属性workDays @2
 - 第calendar条的2025-03-02属性 @2025-03-02
 - 第calendar条的2025-03-09属性 @2025-03-09
 - 第calendar条的2025-03-01属性 @~~
 - 第calendar条的2025-03-03属性 @~~
- 周六和周日都上班
 - 属性workDays @1,2
 - 第calendar条的2025-03-01属性 @2025-03-01
 - 第calendar条的2025-03-02属性 @2025-03-02
 - 第calendar条的2025-03-08属性 @2025-03-08
 - 第calendar条的2025-03-09属性 @2025-03-09
- 旧范围内已勾选的周六保持，未勾选的不补，新范围按工作日补齐
 - 属性minWorkHours @6.5
 - 属性maxWorkHours @7.5
 - 属性workDays @~~
 - 第calendar条的2025-03-01属性 @2025-03-01
 - 第calendar条的2025-03-08属性 @~~
 - 第calendar条的2025-03-10属性 @2025-03-10
 - 第calendar条的2025-03-15属性 @~~
- 勾选周六上班后，旧范围未勾选的周六和新范围的周六都会补上
 - 属性workDays @1
 - 第calendar条的2025-03-08属性 @2025-03-08
 - 第calendar条的2025-03-15属性 @2025-03-15
 - 第calendar条的2025-03-09属性 @~~
 - 第calendar条的2025-03-03属性 @2025-03-03
- 执行没有排期时回退到项目日历，超出项目范围的日期按工作日补齐
 - 属性workDays @~~
 - 第calendar条的2025-03-02属性 @2025-03-02
 - 第calendar条的2025-03-03属性 @2025-03-03
 - 第calendar条的2025-03-01属性 @~~
 - 第calendar条的2025-03-10属性 @2025-03-10
 - 第calendar条的2025-03-15属性 @~~

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('holiday')->gen(0);
zenData('user')->gen(5);
su('admin');

global $config;
$config->execution->defaultWorkhours = '8.0';
$config->execution->weekend           = '2';
$config->execution->restDay           = '0';

$begins = array('', '2025-01-01');
$ends   = array('', '2025-12-31', '2026-12-31');

$project = new stdclass();
$project->schedule = json_encode(array('calendar' => array(), 'begin' => '2025-01-01', 'end' => '2026-12-31'));

$schedule = array('calendar' => array(), 'begin' => '2025-03-01', 'end' => '2026-10-31');

$projectTest = new projectModelTest();
r($projectTest->computeScheduleTest($begins[1], $ends[1], $schedule, $project)) && p('begin,end,minWorkHours,maxWorkHours,workDays') && e('2025-01-01,2025-12-31,8.0,9.0,~~'); // 测试开始日期和结束日期为 2025-01-01 和 2025-12-31
r($projectTest->computeScheduleTest($begins[1], $ends[2], $schedule, $project)) && p('begin,end,minWorkHours,maxWorkHours,workDays') && e('2025-01-01,2026-12-31,8.0,9.0,~~'); // 测试开始日期和结束日期为 2025-01-01 和 2026-12-31

$shortBegin = '2025-03-01';
$shortEnd   = '2025-03-09';
r($projectTest->computeScheduleTest($shortBegin, $shortEnd, array())) && p('workDays;calendar:2025-03-01,2025-03-03,2025-03-07,2025-03-08') && e('~~;~~,2025-03-03,2025-03-07,~~'); // 没有旧排期时按工作日生成，周末不上班

$emptyCalendar = array('calendar' => array(), 'begin' => $shortBegin, 'end' => $shortEnd);
r($projectTest->computeScheduleTest($shortBegin, $shortEnd, $emptyCalendar + array('workDays' => '1'))) && p('workDays;calendar:2025-03-01,2025-03-03,2025-03-08,2025-03-02') && e('1;2025-03-01,~~,2025-03-08,~~'); // 旧范围日历为空且周六上班时，只补周六
r($projectTest->computeScheduleTest($shortBegin, $shortEnd, $emptyCalendar + array('workDays' => '2'))) && p('workDays;calendar:2025-03-02,2025-03-09,2025-03-01,2025-03-03') && e('2;2025-03-02,2025-03-09,~~,~~'); // 旧范围日历为空且周日上班时，只补周日
r($projectTest->computeScheduleTest($shortBegin, $shortEnd, $emptyCalendar + array('workDays' => '1,2,'))) && p('workDays;calendar:2025-03-01|2025-03-02|2025-03-08|2025-03-09', '|') && e('1,2;2025-03-01|2025-03-02|2025-03-08|2025-03-09'); // 周六和周日都上班

$oldCalendar = array(
    '2025-03-01' => '2025-03-01',
    '2025-03-03' => '2025-03-03',
    '2025-03-04' => '2025-03-04',
    '2025-03-05' => '2025-03-05',
    '2025-03-06' => '2025-03-06',
    '2025-03-07' => '2025-03-07',
);
$keptSchedule = array('workDays' => '', 'begin' => $shortBegin, 'end' => $shortEnd, 'calendar' => $oldCalendar, 'minWorkHours' => '6.5', 'maxWorkHours' => '7.5');
r($projectTest->computeScheduleTest($shortBegin, '2025-03-16', $keptSchedule)) && p('minWorkHours,maxWorkHours,workDays;calendar:2025-03-01,2025-03-08,2025-03-10,2025-03-15') && e('6.5,7.5,~~;2025-03-01,~~,2025-03-10,~~'); // 旧范围内已勾选的周六保持，未勾选的不补，新范围按工作日补齐

$saturdaySchedule = array('workDays' => '1', 'begin' => $shortBegin, 'end' => $shortEnd, 'calendar' => $oldCalendar);
r($projectTest->computeScheduleTest($shortBegin, '2025-03-16', $saturdaySchedule)) && p('workDays;calendar:2025-03-08,2025-03-15,2025-03-09,2025-03-03') && e('1;2025-03-08,2025-03-15,~~,2025-03-03'); // 勾选周六上班后，旧范围未勾选的周六和新范围的周六都会补上

$projectSchedule = new stdclass();
$projectSchedule->schedule = json_encode(array(
    'begin'    => $shortBegin,
    'end'      => $shortEnd,
    'calendar' => array('2025-03-02' => '2025-03-02', '2025-03-03' => '2025-03-03'),
));
r($projectTest->computeScheduleTest($shortBegin, '2025-03-16', array(), $projectSchedule)) && p('workDays;calendar:2025-03-02,2025-03-03,2025-03-01,2025-03-10,2025-03-15') && e('~~;2025-03-02,2025-03-03,~~,2025-03-10,~~'); // 执行没有排期时回退到项目日历，超出项目范围的日期按工作日补齐