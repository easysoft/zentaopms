#!/usr/bin/env php
<?php

/**

title=测试 commonModel::getAutoSaveGlobalSource()
timeout=0
cid=0

- 步骤1：extras 含 from=global @global
- 步骤2：extra 含 from=global @global
- 步骤3：cardPosition 含 from=global @global
- 步骤4：extras 含其他参数 @other
- 步骤5：参数为空 @other

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

error_reporting(E_ERROR);

su('admin');

$commonTest = new commonModelTest();

r($commonTest->getAutoSaveGlobalSourceTest(array('extras' => 'from=global'))) && p() && e('global');
r($commonTest->getAutoSaveGlobalSourceTest(array('extra' => 'from=global'))) && p() && e('global');
r($commonTest->getAutoSaveGlobalSourceTest(array('cardPosition' => 'from=global'))) && p() && e('global');
r($commonTest->getAutoSaveGlobalSourceTest(array('extras' => 'fromType=ticket,fromID=1'))) && p() && e('other');
r($commonTest->getAutoSaveGlobalSourceTest(array())) && p() && e('other');
