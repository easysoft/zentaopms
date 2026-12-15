#!/usr/bin/env php
<?php

/**

title=productTao->fetchLineByName();
cid=17561

- 使用负数项目集 ID 查询产品线 @0
- 使用空产品线名称查询产品线 @0
- 查询不存在的产品线 @0
- 查询同时存在已删除和未删除记录的同名产品线
 - 属性id @3
 - 属性deleted @0
- 查询只有已删除记录的同名产品线
 - 属性id @2
 - 属性deleted @1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';

zenData('module')->gen(3);

global $tester;
$tester->dao->update(TABLE_MODULE)->set('root')->eq(1)->set('type')->eq('line')->set('name')->eq('same line')->set('deleted')->eq('1')->where('id')->eq(1)->exec();
$tester->dao->update(TABLE_MODULE)->set('root')->eq(1)->set('type')->eq('line')->set('name')->eq('deleted line')->set('deleted')->eq('1')->where('id')->eq(2)->exec();
$tester->dao->update(TABLE_MODULE)->set('root')->eq(1)->set('type')->eq('line')->set('name')->eq('same line')->set('deleted')->eq('0')->where('id')->eq(3)->exec();

$productTao = $tester->loadModel('product');

r($productTao->fetchLineByName(-1, 'same line'))     && p()             && e('0');
r($productTao->fetchLineByName(1, ''))               && p()             && e('0');
r($productTao->fetchLineByName(1, 'not found'))      && p()             && e('0');
r($productTao->fetchLineByName(1, 'same line'))      && p('id,deleted') && e('3,0');
r($productTao->fetchLineByName(1, 'deleted line'))   && p('id,deleted') && e('2,1');
