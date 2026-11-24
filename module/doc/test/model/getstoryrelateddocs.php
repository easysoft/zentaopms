#!/usr/bin/env php
<?php

/**

title=测试 docModel->getStoryRelatedDocs();
timeout=0
cid=1

- 获取产品需求的关联文档顺序 @1,3,2,5,4
- 获取项目需求的关联文档顺序 @3,2,1,5,4
- 过滤已经关联的文档 @3,2,5,4
- 未指定产品时保持默认顺序 @5,4,3,2,1
- 产品未关联项目时优先显示产品文档 @4,5,3,2,1

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('user')->gen(5);

$product = zenData('product');
$product->id->range('1,2');
$product->name->range('产品1,产品2');
$product->status->range('normal');
$product->shadow->range('0');
$product->vision->range('rnd');
$product->deleted->range('0');
$product->gen(2);

$project = zenData('project');
$project->id->range('11,101');
$project->type->range('project,sprint');
$project->project->range('0,11');
$project->deleted->range('0');
$project->gen(2)->fixPath();

$projectProduct = zenData('projectproduct');
$projectProduct->id->range('1');
$projectProduct->project->range('11');
$projectProduct->product->range('1');
$projectProduct->branch->range('0');
$projectProduct->gen(1);

$docLib = zenData('doclib');
$docLib->id->range('1-5');
$docLib->name->range('产品文档库,项目文档库,执行文档库,其他产品文档库,团队文档库');
$docLib->type->range('product,project,execution,product,custom');
$docLib->parent->range('0');
$docLib->product->range('1,0,0,2,0');
$docLib->project->range('0,11,0,0,0');
$docLib->execution->range('0,0,101,0,0');
$docLib->acl->range('open');
$docLib->createdBy->range('admin');
$docLib->vision->range('rnd');
$docLib->deleted->range('0');
$docLib->gen(5);

$doc = zenData('doc');
$doc->id->range('1-5');
$doc->title->range('产品文档,项目文档,执行文档,其他产品文档,团队文档');
$doc->type->range('text');
$doc->lib->range('1-5');
$doc->status->range('normal');
$doc->acl->range('open');
$doc->createdBy->range('admin');
$doc->vision->range('rnd');
$doc->deleted->range('0');
$doc->gen(5);

su('admin');

$docTester = new docModelTest();

$productDocs = $docTester->getStoryRelatedDocsTest(1);
$projectDocs = $docTester->getStoryRelatedDocsTest(1, true);
$filteredDocs = $docTester->getStoryRelatedDocsTest(1, false, '1');
$defaultDocs = $docTester->getStoryRelatedDocsTest(0);
$unlinkedDocs = $docTester->getStoryRelatedDocsTest(2);

r(implode(',', array_keys($productDocs)))  && p() && e('1,3,2,5,4'); // 产品文档、关联项目文档、其他文档。
r(implode(',', array_keys($projectDocs)))  && p() && e('3,2,1,5,4'); // 关联项目文档、产品文档、其他文档。
r(implode(',', array_keys($filteredDocs))) && p() && e('3,2,5,4');   // 过滤已经关联的文档。
r(implode(',', array_keys($defaultDocs)))  && p() && e('5,4,3,2,1'); // 保持默认 ID 倒序。
r(implode(',', array_keys($unlinkedDocs))) && p() && e('4,5,3,2,1'); // 产品没有关联项目时优先显示产品文档。
