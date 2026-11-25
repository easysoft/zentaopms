#!/usr/bin/env php
<?php

/**

title=测试 programZen::prepareStartExtras();
timeout=0
cid=17733

- 执行programTest模块的prepareStartExtrasTest方法，参数是array
 - 属性status @doing
 - 属性editedBy @admin
- 执行programTest模块的prepareStartExtrasTest方法，参数是array
 - 属性id @1
 - 属性status @doing
 - 属性editedBy @admin
- 执行programTest模块的prepareStartExtrasTest方法，参数是array
 - 属性id @2
 - 属性name @Test Program
 - 属性type @program
 - 属性status @doing
 - 属性editedBy @admin
- 执行programTest模块的prepareStartExtrasTest方法，参数是array 属性status @doing
- 执行programTest模块的prepareStartExtrasTest方法，参数是array 属性editedBy @admin
- 执行editedDate) && preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $result模块的editedDate方法  @1
- 执行programTest模块的prepareStartExtrasTest方法，参数是array 属性status @doing

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/programzen.unittest.class.php';

zenData('user')->gen(5);

su('admin');

$programTest = new programTest();

r($programTest->prepareStartExtrasTest(array())) && p('status,editedBy') && e('doing,admin');
r($programTest->prepareStartExtrasTest(array('id' => 1))) && p('id,status,editedBy') && e('1,doing,admin');
r($programTest->prepareStartExtrasTest(array('id' => 2, 'name' => 'Test Program', 'type' => 'program'))) && p('id,name,type,status,editedBy') && e('2,Test Program,program,doing,admin');
r($programTest->prepareStartExtrasTest(array('name' => 'Status Test'))) && p('status') && e('doing');
r($programTest->prepareStartExtrasTest(array('name' => 'User Test'))) && p('editedBy') && e('admin');
$result = $programTest->prepareStartExtrasTest(array('name' => 'Date Test'));
r(!empty($result->editedDate) && preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $result->editedDate)) && p() && e('1');
r($programTest->prepareStartExtrasTest(array('name' => 'Override Test', 'status' => 'wait'))) && p('status') && e('doing');