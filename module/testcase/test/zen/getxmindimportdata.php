#!/usr/bin/env php
<?php

/**

title=测试 testcaseZen::getXmindImportData();
timeout=0
cid=0

- 步骤1：读取JSON文件 @JSON-IMPORT-MARKER
- 步骤2：读取XML文件 @XML-IMPORT-MARKER <tag>
- 步骤3：目录不存在时返回空数组 @1
- 步骤4：JSON格式非法时返回空数组 @1
- 步骤5：XML格式非法时返回空数组 @1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

su('admin');

$testcaseTest = new testcaseZenTest();
$dataPath     = __DIR__ . '/data/getxmindimportdata';

$jsonData = $testcaseTest->getXmindImportDataTest($dataPath . '/json', 'json');
r($jsonData[0]['rootTopic']['title'] ?? '') && p() && e('JSON-IMPORT-MARKER'); // 步骤1：读取JSON文件

$xmlData = $testcaseTest->getXmindImportDataTest($dataPath . '/xml', 'xml');
r($xmlData['xmap-content']['sheet']['topic']['title'] ?? '') && p() && e('XML-IMPORT-MARKER <tag>'); // 步骤2：读取XML文件

$missingData = $testcaseTest->getXmindImportDataTest($dataPath . '/missing', 'json');
r(empty($missingData)) && p() && e('1'); // 步骤3：目录不存在时返回空数组

$invalidData = $testcaseTest->getXmindImportDataTest($dataPath . '/invalid', 'json');
r(empty($invalidData)) && p() && e('1'); // 步骤4：JSON格式非法时返回空数组

$invalidXmlData = $testcaseTest->getXmindImportDataTest($dataPath . '/invalidxml', 'xml');
r(empty($invalidXmlData)) && p() && e('1'); // 步骤5：XML格式非法时返回空数组
