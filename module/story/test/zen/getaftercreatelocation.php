#!/usr/bin/env php
<?php

/**

title=测试 storyZen::getAfterCreateLocation();
timeout=0
cid=18677

- 执行storyTest模块的getAfterCreateLocationTest方法，参数是1, '0', 0, 1, 'story', ''  @getaftercreatelocation.php?m=product&f=browse&productID=1&branch=0&browseType=&param=0&storyType=story&orderBy=id_desc
- 执行storyTest模块的getAfterCreateLocationTest方法，参数是1, '0', 0, 1, 'story', ''  @story-browse-1.html
- 执行storyTest模块的getAfterCreateLocationTest方法，参数是1, '0', 6, 1, 'story', ''  @getaftercreatelocation.php?m=execution&f=story&objectID=6
- 执行storyTest模块的getAfterCreateLocationTest方法，参数是1, '0', 6, 1, 'story', ''  @getaftercreatelocation.php?m=execution&f=story&objectID=6
- 执行storyTest模块的getAfterCreateLocationTest方法，参数是1, '0', 0, 1, 'story', ''  @getaftercreatelocation.php?m=story&f=view&storyID=1
- 执行storyTest模块的getAfterCreateLocationTest方法，参数是1, '1', 0, 1, 'story', ''  @getaftercreatelocation.php?m=product&f=browse&productID=1&branch=all&browseType=&param=0&storyType=story
- 执行storyTest模块的getAfterCreateLocationTest方法，参数是1, '0', 11, 1, 'story', ''  @getaftercreatelocation.php?m=execution&f=story&t=&objectID=11
- 执行storyTest模块的getAfterCreateLocationTest方法，参数是1, 'all', 0, 1, 'story', 0  @product-browse-1-all-byModule-8-story.html
- 执行storyTest模块的getAfterCreateLocationTest方法，参数是1, 'all', 0, 1, 'story', 0  @product-browse-1-all-unclosed-8-story.html
- 执行storyTest模块的getAfterCreateLocationTest方法，参数是1, 'all', 0, 1, 'story', 0  @product-browse-1-all-allstory-8-story.html
- 执行storyTest模块的getAfterCreateLocationTest方法，参数是1, 'all', 0, 1, 'story', 0  @getaftercreatelocation.php?m=product&f=browse&productID=1&branch=all&browseType=unclosed&param=8&storyType=story
- 执行storyTest模块的getAfterCreateLocationTest方法，参数是1, 'all', 0, 1, 'story', 0  @product-browse-1-all-bysearch-3-story.html
- 执行storyTest模块的getAfterCreateLocationTest方法，参数是1, 'all', 0, 1, 'story', 0  @getaftercreatelocation.php?m=product&f=browse&productID=1&branch=all&browseType=unclosed&param=0&storyType=story
- 执行storyTest模块的getAfterCreateLocationTest方法，参数是1, 'all', 0, 1, 'story', 0  @getaftercreatelocation.php?m=product&f=browse&productID=1&branch=all&browseType=unclosed&param=0&storyType=story
- 执行storyTest模块的getAfterCreateLocationTest方法，参数是1, 'all', 0, 1, 'story', 0  @product-browse-1-all-unclosed-0-story.html
- 执行storyTest模块的getAfterCreateLocationTest方法，参数是1, 'all', 0, 1, 'story', 0  @getaftercreatelocation.php?m=product&f=browse&productID=1&branch=all&browseType=unclosed&param=0&storyType=story

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/storyzen.unittest.class.php';

su('admin');

$storyTest = new storyZenTest();

$_SESSION['storyList'] = '';
r($storyTest->getAfterCreateLocationTest(1, '0', 0, 1, 'story', 1, '')) && p() && e('getaftercreatelocation.php?m=product&f=browse&productID=1&branch=0&browseType=&param=0&storyType=story&orderBy=id_desc');
$_SESSION['storyList'] = 'story-browse-1.html';
r($storyTest->getAfterCreateLocationTest(1, '0', 0, 1, 'story', 2, '')) && p() && e('story-browse-1.html');
$_SESSION['storyList'] = '';
r($storyTest->getAfterCreateLocationTest(1, '0', 6, 1, 'story', 3, '')) && p() && e('getaftercreatelocation.php?m=execution&f=story&objectID=6');
$_SESSION['storyList'] = 'execution-story-6.html';
r($storyTest->getAfterCreateLocationTest(1, '0', 6, 1, 'story', 4, '')) && p() && e('getaftercreatelocation.php?m=execution&f=story&objectID=6');
global $app;
$app->viewType = 'xhtml';
r($storyTest->getAfterCreateLocationTest(1, '0', 0, 1, 'story', 5, '')) && p() && e('getaftercreatelocation.php?m=story&f=view&storyID=1');
$app->viewType = '';
$_SESSION['storyList'] = 'getaftercreatelocation.php?m=product&f=browse&productID=1&branch=1&browseType=&param=0&storyType=story';
$_POST['branches'] = array(1, 2);
r($storyTest->getAfterCreateLocationTest(1, '1', 0, 1, 'story', 6, '')) && p() && e('getaftercreatelocation.php?m=product&f=browse&productID=1&branch=all&browseType=&param=0&storyType=story');
$_POST['branches'] = array();
$_SESSION['storyList'] = '';
$app->tab = 'project';
r($storyTest->getAfterCreateLocationTest(1, '0', 11, 1, 'story', 7, '')) && p() && e('getaftercreatelocation.php?m=execution&f=story&t=&objectID=11');

/* 产品应用：storyList 属于新建需求的产品时回到原列表，否则进入该产品的未关闭且 param 为 0。*/
zenData('story')->loadYaml('story', false, 2)->gen(10);
$app->tab = 'product';
$app->viewType = '';
$_POST['branches'] = array();
$_SESSION['storyList'] = 'product-browse-1-all-byModule-8-story.html';
r($storyTest->getAfterCreateLocationTest(1, 'all', 0, 1, 'story', 0, '')) && p() && e('product-browse-1-all-byModule-8-story.html');
$_SESSION['storyList'] = 'product-browse-1-all-unclosed-8-story.html';
r($storyTest->getAfterCreateLocationTest(1, 'all', 0, 1, 'story', 0, '')) && p() && e('product-browse-1-all-unclosed-8-story.html');
$_SESSION['storyList'] = 'product-browse-1-all-allstory-8-story.html';
r($storyTest->getAfterCreateLocationTest(1, 'all', 0, 1, 'story', 0, '')) && p() && e('product-browse-1-all-allstory-8-story.html');
$_SESSION['storyList'] = 'getaftercreatelocation.php?m=product&f=browse&productID=1&branch=all&browseType=unclosed&param=8&storyType=story';
r($storyTest->getAfterCreateLocationTest(1, 'all', 0, 1, 'story', 0, '')) && p() && e('getaftercreatelocation.php?m=product&f=browse&productID=1&branch=all&browseType=unclosed&param=8&storyType=story');
$_SESSION['storyList'] = 'product-browse-1-all-bysearch-3-story.html';
r($storyTest->getAfterCreateLocationTest(1, 'all', 0, 1, 'story', 0, '')) && p() && e('product-browse-1-all-bysearch-3-story.html');
$_SESSION['storyList'] = 'product-browse-2-all-unclosed-9-story.html';
r($storyTest->getAfterCreateLocationTest(1, 'all', 0, 1, 'story', 0, '')) && p() && e('getaftercreatelocation.php?m=product&f=browse&productID=1&branch=all&browseType=unclosed&param=0&storyType=story');
$_SESSION['storyList'] = '';
r($storyTest->getAfterCreateLocationTest(1, 'all', 0, 1, 'story', 0, '')) && p() && e('getaftercreatelocation.php?m=product&f=browse&productID=1&branch=all&browseType=unclosed&param=0&storyType=story');
$_POST['branches'] = array(1, 2);
$_SESSION['storyList'] = 'product-browse-1-1-unclosed-0-story.html';
r($storyTest->getAfterCreateLocationTest(1, 'all', 0, 1, 'story', 0, '')) && p() && e('product-browse-1-all-unclosed-0-story.html');
$_SESSION['storyList'] = 'getaftercreatelocation.php?m=product&f=browse&productID=1&branch=1&browseType=unclosed&param=0&storyType=story';
r($storyTest->getAfterCreateLocationTest(1, 'all', 0, 1, 'story', 0, '')) && p() && e('getaftercreatelocation.php?m=product&f=browse&productID=1&branch=all&browseType=unclosed&param=0&storyType=story');
$_POST['branches'] = array();
