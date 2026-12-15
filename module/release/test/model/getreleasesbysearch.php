#!/usr/bin/env php
<?php
/**

title=测试 releaseModel::getReleasesBySearch();
timeout=0
cid=0

- 无保存查询时返回产品1的全部3条发布 @3
- 无保存查询时返回产品1的发布，按日期倒序含发布1 @发布1
- 无保存查询时返回产品2的发布 @发布6
- 产品不存在时返回空 @0
- 使用保存查询时按条件过滤并将全部分支条件替换为1 @1
- 使用保存查询且无匹配数据时返回空 @0
- 会话中存在检索条件时按条件过滤发布 @发布2
- 使用保存查询时覆盖会话中的检索条件 @发布2

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';

zenData('product')->loadYaml('product')->gen(10);
zenData('build')->loadYaml('build')->gen(10);
zenData('user')->gen(5);
su('admin');

$release = zenData('release')->loadYaml('release');
$release->id->range('1-6');
$release->name->range('发布1,发布2,发布3,发布4,发布5,发布6');
$release->product->range('1,1,1,2,2,2');
$release->branch->range('0{6}');
$release->status->range('normal{6}');
$release->date->range('`2021-01-01`,`2021-02-01`,`2021-03-01`,`2021-04-01`,`2021-05-01`,`2021-06-01`');
$release->gen(6);

$query = zenData('userquery');
$query->id->range('1');
$query->module->range('release');
$query->sql->range("`branch` = 'all' AND `name` LIKE '%2%'");
$query->gen(1);

$query2 = zenData('userquery');
$query2->id->range('2');
$query2->module->range('release');
$query2->sql->range("`name` LIKE '%2%'");
$query2->gen(1);

$releaseTester = new releaseModelTest();

r($releaseTester->getReleasesBySearchTest(1, 1, 0)) && p()         && e('3');     // 无保存查询时返回产品1的全部3条发布
r($releaseTester->getReleasesBySearchTest(0, 1, 0)) && p('1:name') && e('发布1'); // 无保存查询时返回产品1的发布，按日期倒序含发布1
r($releaseTester->getReleasesBySearchTest(0, 2, 0)) && p('6:name') && e('发布6'); // 无保存查询时返回产品2的发布
r($releaseTester->getReleasesBySearchTest(1, 99, 0)) && p()        && e('0');    // 产品不存在时返回空
r($releaseTester->getReleasesBySearchTest(1, 1, 1)) && p()         && e('1');    // 使用保存查询时按条件过滤并将全部分支条件替换为1
r($releaseTester->getReleasesBySearchTest(1, 2, 1)) && p()         && e('0');    // 使用保存查询且无匹配数据时返回空

$_SESSION['releaseQuery'] = "`date` = '2021-02-01'";
r($releaseTester->getReleasesBySearchTest(0, 1, 0)) && p('2:name') && e('发布2'); // 会话中存在检索条件时按条件过滤发布

$_SESSION['releaseQuery'] = "`status` = 'terminate'";
r($releaseTester->getReleasesBySearchTest(0, 1, 1)) && p('2:name') && e('发布2'); // 使用保存查询时覆盖会话中的检索条件
