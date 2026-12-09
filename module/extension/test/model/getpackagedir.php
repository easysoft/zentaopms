#!/usr/bin/env php
<?php

/**

title=测试 extensionModel::getPackageDir();
timeout=0
cid=0

- 合法插件代号返回包目录 @/apps/zentao/tmp/extension/pkg/code1
- 带中划线和下划线的合法插件代号返回包目录 @/apps/zentao/tmp/extension/pkg/test-plugin_01
- 路径穿越插件代号返回空字符串 @0
- 正斜杠插件代号返回空字符串 @0
- 反斜杠插件代号返回空字符串 @0
- 带内部点号的插件代号返回包目录 @/apps/zentao/tmp/extension/pkg/plugin.name
- 点号在开头的插件代号返回空字符串 @0
- 点号在结尾的插件代号返回空字符串 @0
- 连续点号的插件代号返回空字符串 @0
- 空插件代号返回空字符串 @0
- 超长插件代号返回空字符串 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
su('admin');

global $tester;
$tester->loadModel('extension');
$tester->extension->pkgRoot = '/apps/zentao/tmp/extension/pkg/';

r($tester->extension->getPackageDir('code1'))          && p() && e('/apps/zentao/tmp/extension/pkg/code1');
r($tester->extension->getPackageDir('test-plugin_01')) && p() && e('/apps/zentao/tmp/extension/pkg/test-plugin_01');
r($tester->extension->getPackageDir('../canary'))      && p() && e('0');
r($tester->extension->getPackageDir('path/to/ext'))    && p() && e('0');
r($tester->extension->getPackageDir('path\\to\\ext'))  && p() && e('0');
r($tester->extension->getPackageDir('plugin.name'))    && p() && e('/apps/zentao/tmp/extension/pkg/plugin.name');
r($tester->extension->getPackageDir('.plugin'))        && p() && e('0');
r($tester->extension->getPackageDir('plugin.'))        && p() && e('0');
r($tester->extension->getPackageDir('plugin..name'))   && p() && e('0');
r($tester->extension->getPackageDir(''))               && p() && e('0');
r($tester->extension->getPackageDir(str_repeat('a', 31))) && p() && e('0');
