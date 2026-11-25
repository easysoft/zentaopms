#!/usr/bin/env php
<?php
/**

title=测试 projectModel::getToAndCcList();
timeout=0
cid=0

- 测试步骤1：创建人和项目负责人均存在 @ dev1,pm1
- 测试步骤2：仅项目负责人 @ pm1
- 测试步骤3：仅创建人 @ dev1
- 测试步骤4：创建人和项目负责人相同 @ pm1
- 测试步骤5：创建人和项目负责人均为空 @

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
su('admin');

$projectTest = new projectModelTest();

$normalProject = new stdclass();
$normalProject->createdBy = 'dev1';
$normalProject->PM       = 'pm1';

$pmOnlyProject = new stdclass();
$pmOnlyProject->createdBy = '';
$pmOnlyProject->PM       = 'pm1';

$creatorOnlyProject = new stdclass();
$creatorOnlyProject->createdBy = 'dev1';
$creatorOnlyProject->PM       = '';

$sameUserProject = new stdclass();
$sameUserProject->createdBy = 'pm1';
$sameUserProject->PM       = 'pm1';

$emptyProject = new stdclass();
$emptyProject->createdBy = '';
$emptyProject->PM       = '';

r($projectTest->getToAndCcListTest($normalProject))      && p('0') && e('dev1,pm1'); // 测试步骤1：创建人和项目负责人均存在
r($projectTest->getToAndCcListTest($pmOnlyProject))      && p('0') && e('pm1');      // 测试步骤2：仅项目负责人
r($projectTest->getToAndCcListTest($creatorOnlyProject)) && p('0') && e('dev1');     // 测试步骤3：仅创建人
r($projectTest->getToAndCcListTest($sameUserProject))    && p('0') && e('pm1');      // 测试步骤4：创建人和项目负责人相同
r($projectTest->getToAndCcListTest($emptyProject))       && p()    && e('0');        // 测试步骤5：均为空返回false
