#!/usr/bin/env php
<?php

/**

title=测试 buildModel->processOrderBy();
timeout=0
cid=0

- 已带t1表别名的排序字段保持不变 @t1.date_desc,t1.id_desc
- 普通字段补充t1表别名 @t1.name_asc
- productName字段映射为产品字段 @t1.product_desc
- executionName字段映射为执行字段 @t1.execution_asc
- system字段补充t1表别名 @t1.system_desc
- builder字段补充t1表别名 @t1.builder_asc
- date字段补充t1表别名 @t1.date_desc
- 多字段排序逐个字段处理 @t1.product_asc,t1.name_desc,t1.id_desc

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/tao.class.php';

zenData('user')->gen(5);
su('admin');

global $tester;
$tester->loadModel('build');

r($tester->build->processOrderBy('t1.date_desc,t1.id_desc'))              && p() && e('t1.date_desc,t1.id_desc');                // 已带t1表别名的排序字段保持不变
r($tester->build->processOrderBy('name_asc'))                             && p() && e('t1.name_asc');                            // 普通字段补充t1表别名
r($tester->build->processOrderBy('productName_desc'))                     && p() && e('t1.product_desc');                        // productName字段映射为产品字段
r($tester->build->processOrderBy('executionName_asc'))                    && p() && e('t1.execution_asc');                       // executionName字段映射为执行字段
r($tester->build->processOrderBy('system_desc'))                          && p() && e('t1.system_desc');                         // system字段补充t1表别名
r($tester->build->processOrderBy('builder_asc'))                          && p() && e('t1.builder_asc');                         // builder字段补充t1表别名
r($tester->build->processOrderBy('date_desc'))                            && p() && e('t1.date_desc');                           // date字段补充t1表别名
r($tester->build->processOrderBy('productName_asc,name_desc,t1.id_desc')) && p() && e('t1.product_asc,t1.name_desc,t1.id_desc'); // 多字段排序逐个字段处理
