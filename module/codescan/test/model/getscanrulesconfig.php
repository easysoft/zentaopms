#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('entry')->loadYaml('entry', false, 2)->gen(1, true, false);
zenData('ops_scan_rules')->loadYaml('ops_scan_rules', false, 2)->gen(3);
su('admin');

/**

title=测试 codescanModel->getScanRulesConfig();
timeout=0
cid=0

- 查询语言配置返回独立规则语言 >> java|javascript|php
- 查询标签配置返回独立规则标签 >> convention|performance|security
- 查询插件配置返回独立规则插件 >> eslint|semgrep|sonar
- 查询类型配置返回独立规则类型 >> defect|optimize|security
- 非法配置类型返回空数组 >> array,0
- 空配置类型返回空数组 >> array,0

*/

$test = new codescanModelTest();

r($test->getScanRulesConfigSummaryTest('langs')) && p('values') && e('java|javascript|php');
r($test->getScanRulesConfigSummaryTest('tags')) && p('values') && e('convention|performance|security');
r($test->getScanRulesConfigSummaryTest('plugins')) && p('values') && e('eslint|semgrep|sonar');
r($test->getScanRulesConfigSummaryTest('types')) && p('values') && e('defect|optimize|security');
r($test->getScanRulesConfigSummaryTest('unknown')) && p('type,count') && e('array,0');
r($test->getScanRulesConfigSummaryTest('')) && p('type,count') && e('array,0');
