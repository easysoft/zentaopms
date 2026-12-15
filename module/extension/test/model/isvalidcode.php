#!/usr/bin/env php
<?php

/**

title=测试 extensionModel::isValidCode();
timeout=0
cid=0

- 测试合法插件代号 @1
- 测试带中划线的合法插件代号 @1
- 测试带路径穿越的插件代号 @0
- 测试正斜杠插件代号 @0
- 测试反斜杠插件代号 @0
- 测试带内部点号的插件代号 @1
- 测试接近长度上限且带点号的插件代号 @1
- 测试点号在开头的插件代号 @0
- 测试点号在结尾的插件代号 @0
- 测试连续点号的插件代号 @0
- 测试空插件代号 @0
- 测试超长插件代号 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
su('admin');

global $tester;
$tester->loadModel('extension');

r($tester->extension->isValidCode('code1'))          && p() && e('1'); // 测试合法插件代号
r($tester->extension->isValidCode('test-plugin_01')) && p() && e('1'); // 测试带中划线的合法插件代号
r($tester->extension->isValidCode('../canary'))      && p() && e('0'); // 测试带路径穿越的插件代号
r($tester->extension->isValidCode('path/to/ext'))    && p() && e('0'); // 测试正斜杠插件代号
r($tester->extension->isValidCode('path\\to\\ext'))  && p() && e('0'); // 测试反斜杠插件代号
r($tester->extension->isValidCode('plugin.name'))    && p() && e('1'); // 测试带内部点号的插件代号
r($tester->extension->isValidCode('plugin.name.v1.2.123456789abc')) && p() && e('1'); // 测试接近长度上限且带点号的插件代号
r($tester->extension->isValidCode('.plugin'))        && p() && e('0'); // 测试点号在开头的插件代号
r($tester->extension->isValidCode('plugin.'))        && p() && e('0'); // 测试点号在结尾的插件代号
r($tester->extension->isValidCode('plugin..name'))   && p() && e('0'); // 测试连续点号的插件代号
r($tester->extension->isValidCode(''))               && p() && e('0'); // 测试空插件代号
r($tester->extension->isValidCode(str_repeat('a', 31))) && p() && e('0'); // 测试超长插件代号
