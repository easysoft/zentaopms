#!/usr/bin/env php
<?php
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/zen.class.php';

/**

title=测试 bugZen::checkBugAccessPriv();
timeout=0
cid=0

- 执行bugTest模块的checkBugAccessPrivTest方法，参数是$productBug) === $successResponse  @1
- 执行bugTest模块的checkBugAccessPrivTest方法，参数是$projectBug) === $successResponse  @1
- 执行bugTest模块的checkBugAccessPrivTest方法，参数是$executionBug) === $successResponse  @1
- 执行bugTest模块的checkBugAccessPrivTest方法，参数是$deletedBug, true) === $successResponse  @1
- 执行bugTest模块的checkBugAccessPrivTest方法，参数是$deletedBug)['result'] === 'fail  @1
- 执行bugTest模块的checkBugAccessPrivTest方法，参数是$deniedBug) === $apiResponse  @1
- 执行bugTest模块的checkBugAccessPrivTest方法，参数是$deniedBug) === $currentPageResponse  @1
- 执行bugTest模块的checkBugAccessPrivTest方法，参数是$deniedBug) === $browseResponse  @1
- 执行bugTest模块的checkBugAccessPrivTest方法，参数是$deniedBug) === $modalResponse  @1
- 执行bugTest模块的checkBugAccessPrivTest方法，参数是$deniedBug) === $myResponse  @1
- 执行bugTest模块的checkBugAccessPrivTest方法，参数是$deniedBug) === $backResponse  @1

*/

global $tester, $app;
$app->rawModule = 'bug';
$app->rawMethod = 'view';

su('user1');
$tester->app->user->admin = false;
$tester->app->user->view  = (object)array('products' => '1', 'projects' => '101', 'sprints' => '201');

$bugTest      = new bugZenTest();
$accessDenied = $bugTest->instance->lang->error->accessDenied;

$productBug   = (object)array('id' => 1, 'product' => 1,   'project' => 0,   'execution' => 0);
$projectBug   = (object)array('id' => 2, 'product' => 0,   'project' => 101, 'execution' => 0);
$executionBug = (object)array('id' => 3, 'product' => 0,   'project' => 0,   'execution' => 201);
$deletedBug   = (object)array('id' => 4, 'product' => 1,   'project' => 0,   'execution' => 0, 'deleted' => 1);
$deniedBug    = (object)array('id' => 5, 'product' => 2,   'project' => 0,   'execution' => 0);

$successResponse = array('result' => 'success');
r($bugTest->checkBugAccessPrivTest($productBug) === $successResponse)       && p() && e('1');
r($bugTest->checkBugAccessPrivTest($projectBug) === $successResponse)       && p() && e('1');
r($bugTest->checkBugAccessPrivTest($executionBug) === $successResponse)     && p() && e('1');
r($bugTest->checkBugAccessPrivTest($deletedBug, true) === $successResponse) && p() && e('1');
r($bugTest->checkBugAccessPrivTest($deletedBug)['result'] === 'fail')       && p() && e('1');

$originalApiVersion = $app->apiVersion ?? '';
$originalTab        = $app->tab ?? '';
$originalReferer    = $tester->server->http_referer ?? '';
$hasAjaxHeader      = array_key_exists('HTTP_X_REQUESTED_WITH', $_SERVER);
$hasModalHeader     = array_key_exists('HTTP_X_ZUI_MODAL', $_SERVER);
$originalAjaxHeader = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? null;
$originalModalHeader = $_SERVER['HTTP_X_ZUI_MODAL'] ?? null;
unset($_SERVER['HTTP_X_REQUESTED_WITH'], $_SERVER['HTTP_X_ZUI_MODAL']);

$app->apiVersion = 'v1';
$apiResponse = array('result' => 'fail', 'message' => $accessDenied);
r($bugTest->checkBugAccessPrivTest($deniedBug) === $apiResponse) && p() && e('1');

$app->apiVersion = '';
$app->tab        = 'qa';
$tester->server->http_referer = 'https://example.com/bug-view-5.html';
$currentPageResponse = array(
    'result' => 'fail',
    'load'   => array(
        'alert'  => $accessDenied,
        'locate' => array('load' => true),
    ),
);
r($bugTest->checkBugAccessPrivTest($deniedBug) === $currentPageResponse) && p() && e('1');

$tester->server->http_referer = $bugTest->instance->createLink('user', 'login');
$browseResponse = array(
    'result' => 'fail',
    'load'   => array(
        'alert'  => $accessDenied,
        'locate' => $bugTest->instance->createLink('bug', 'browse'),
    ),
);
r($bugTest->checkBugAccessPrivTest($deniedBug) === $browseResponse) && p() && e('1');

$_SERVER['HTTP_X_REQUESTED_WITH'] = 'XMLHttpRequest';
$_SERVER['HTTP_X_ZUI_MODAL']      = true;
$modalResponse = array(
    'result'  => 'fail',
    'message' => $accessDenied,
    'load'    => $bugTest->instance->createLink('bug', 'index', ''),
);
r($bugTest->checkBugAccessPrivTest($deniedBug) === $modalResponse) && p() && e('1');

unset($_SERVER['HTTP_X_REQUESTED_WITH'], $_SERVER['HTTP_X_ZUI_MODAL']);
$tester->server->http_referer = '';
$app->tab = 'my';
$myResponse = array('result' => 'fail', 'message' => $accessDenied, 'load' => true);
r($bugTest->checkBugAccessPrivTest($deniedBug) === $myResponse) && p() && e('1');

$app->tab = 'qa';
$backResponse = array('result' => 'fail', 'message' => $accessDenied, 'load' => array('back' => true));
r($bugTest->checkBugAccessPrivTest($deniedBug) === $backResponse) && p() && e('1');

$app->apiVersion = $originalApiVersion;
$app->tab        = $originalTab;
$tester->server->http_referer = $originalReferer;

if($hasAjaxHeader) $_SERVER['HTTP_X_REQUESTED_WITH'] = $originalAjaxHeader;
if($hasModalHeader) $_SERVER['HTTP_X_ZUI_MODAL'] = $originalModalHeader;