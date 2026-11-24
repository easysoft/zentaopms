#!/usr/bin/env php
<?php

/**

title=测试 bugZen::getDefaultAssignedTo();
timeout=0
cid=1

- 创建人没有被删除，默认指派给创建人 @user1
- 创建人已经被删除，默认指派给模块负责人 @user2
- 没有模块负责人，默认指派给产品的测试负责人 @user7
- 没有模块负责人和测试负责人，默认指派给产品的产品负责人 @user9
- 没有产品负责人，指派人默认为空 @0

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

global $config, $tester;

zenData('user')->gen(10);

$product = zenData('product');
$product->id->range('1-3');
$product->name->range('产品1,产品2,产品3');
$product->code->range('product1,product2,product3');
$product->type->range('normal');
$product->status->range('normal');
$product->PO->range('user8,user9,user6');
$product->QD->range('user7,user6,user6');
$product->deleted->range('0');
$product->gen(3);

$module = zenData('module');
$module->id->range('1-4');
$module->root->range('1,1,2,3');
$module->name->range('模块1,模块2,模块3,模块4');
$module->type->range('bug');
$module->owner->range('user2,user3,user4,user4');
$module->path->range(',1,,2,,3,,4,');
$module->deleted->range('0');
$module->gen(4);

$bug = zenData('bug');
$bug->id->range('1-5');
$bug->product->range('1,1,1,2,3');
$bug->module->range('1,1,2,3,4');
$bug->createdBy->range('user1,user5,user5,user5,user5');
$bug->title->range('Bug1,Bug2,Bug3,Bug4,Bug5');
$bug->status->range('active');
$bug->deleted->range('0');
$bug->gen(5);

su('admin');

/* 模拟站点开启了“显示已删除用户”，并且 bug 创建人已经被删除。*/
$config->user->showDeleted = '1';
$tester->dao->update(TABLE_USER)->set('deleted')->eq('1')->where('account')->eq('user5')->exec();

/* 模块2、模块3、模块4 没有负责人。*/
$tester->dao->update(TABLE_MODULE)->set('owner')->eq('')->where('id')->in('2,3,4')->exec();

/* 产品2 没有测试负责人，产品3 没有测试负责人和产品负责人。*/
$tester->dao->update(TABLE_PRODUCT)->set('QD')->eq('')->where('id')->eq(2)->exec();
$tester->dao->update(TABLE_PRODUCT)->set('QD')->eq('')->set('PO')->eq('')->where('id')->eq(3)->exec();

$bugList = $tester->dao->select('*')->from(TABLE_BUG)->where('id')->in('1,2,3,4,5')->fetchAll('id');
$bugTest = new bugZenTest();

r($bugTest->getDefaultAssignedToTest($bugList[1])) && p() && e('user1'); // 创建人没有被删除，默认指派给创建人
r($bugTest->getDefaultAssignedToTest($bugList[2])) && p() && e('user2'); // 创建人已经被删除，默认指派给模块负责人
r($bugTest->getDefaultAssignedToTest($bugList[3])) && p() && e('user7'); // 没有模块负责人，默认指派给产品的测试负责人
r($bugTest->getDefaultAssignedToTest($bugList[4])) && p() && e('user9'); // 没有模块负责人和测试负责人，默认指派给产品的产品负责人
r($bugTest->getDefaultAssignedToTest($bugList[5])) && p() && e('0');    // 没有产品负责人，指派人默认为空