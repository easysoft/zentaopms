#!/usr/bin/env php
<?php

/**

title=测试 customModel::getDefaultConvertFactor();
timeout=0
cid=166173

- 工时(小时)切到工时(天)，每日 8 小时 @0.125
- 工时(天)切到工时(小时)，每日 8 小时 @8
- 工时(小时)切到工时(天)，每日 7 小时 @0.1429
- 工时(天)切到工时(小时)，每日 7 小时 @7
- 工时切到故事点时回落已保存系数 @2.5
- 故事点切到功能点且无已保存系数 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

$customTester = new customModelTest();
r($customTester->getDefaultConvertFactorTest('0', '3', 8)) && p() && e('0.125');           // 工时(小时)切到工时(天)，每日 8 小时
r($customTester->getDefaultConvertFactorTest('3', '0', 8)) && p() && e('8');               // 工时(天)切到工时(小时)，每日 8 小时
r($customTester->getDefaultConvertFactorTest('0', '3', 7)) && p() && e('0.1429');          // 工时(小时)切到工时(天)，每日 7 小时
r($customTester->getDefaultConvertFactorTest('3', '0', 7)) && p() && e('7');               // 工时(天)切到工时(小时)，每日 7 小时
r($customTester->getDefaultConvertFactorTest('0', '1', 8, '2.5')) && p() && e('2.5');      // 工时切到故事点时回落已保存系数
r($customTester->getDefaultConvertFactorTest('1', '2', 8, '')) && p() && e('0');           // 故事点切到功能点且无已保存系数
