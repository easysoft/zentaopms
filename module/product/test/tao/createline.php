#!/usr/bin/env php
<?php

/**

title=productModel->createLine();
cid=17533

- 执行product模块的createLineTest方法，参数是'1', 'test line1'
 - 属性root @1
 - 属性name @test line1
- 执行product模块的createLineTest方法，参数是'-1', 'test line1'  @0
- 执行product模块的createLineTest方法，参数是'1', ''  @0
- 执行product模块的createLineTest方法，参数是'1', "<script>alert
 - 属性root @1
 - 属性name @<script>alert('test')</script>
- 执行product模块的createLineTest方法，参数是'1', 'deleted line'属性lineName @产品线已经有『deleted line』这条记录了。如果您确定该记录已删除，请到后台-系统设置-回收站还原。

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

$module = zenData('module');
$module->root->range('1');
$module->name->range('deleted line');
$module->type->range('line');
$module->deleted->range('1');
$module->gen(1);

$product = new productTaoTest();

r($product->createLineTest('1',  'test line1')) && p('root,name') && e('1,test line1');
r($product->createLineTest('-1', 'test line1')) && p() && e('0');
r($product->createLineTest('1', '')) && p() && e('0');
r($product->createLineTest('1', "<script>alert('test')</script>")) && p('root,name') && e("1,<script>alert('test')</script>");
r($product->createLineTest('1', 'deleted line')) && p('lineName') && e('产品线已经有『deleted line』这条记录了。如果您确定该记录已删除，请到后台-系统设置-回收站还原。');
