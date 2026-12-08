#!/usr/bin/env php
<?php
include dirname(__FILE__, 4) . '/test/lib/init.php';

/**

title=测试 super::__isset();
timeout=0
cid=0

- 测试全部 scope 的缺失值、null、空字符串、零值、false、空数组和普通值 @PASS
- 测试 SERVER.ajax、原始键和大写键 @PASS
- 测试 SESSION tab 优先、全局回退和嵌套对象访问 @PASS
- 测试 POST 嵌套数组、GLOBAL、未知 scope 和对象实际属性 @PASS

*/

$failures = array();

function checkSuper($condition, $message)
{
    global $failures;
    if(!$condition) $failures[] = $message;
}

function resetSuperGlobals()
{
    $_POST    = array();
    $_GET     = array();
    $_COOKIE  = array();
    $_ENV     = array();
    $_SESSION = array();
}

function reportSuperChecks()
{
    global $failures;
    $message = $failures ? implode("\n", $failures) : 'PASS';
    $failures = array();
    return $message;
}

$scopes = array(
    'post'   => &$_POST,
    'get'    => &$_GET,
    'cookie' => &$_COOKIE,
    'env'    => &$_ENV,
    'server' => &$_SERVER,
    'session' => &$_SESSION,
);

$values = array(
    'superNull'       => array(null, false, true),
    'superEmpty'      => array('', true, true),
    'superZeroString' => array('0', true, true),
    'superZero'       => array(0, true, true),
    'superFalse'      => array(false, true, true),
    'superArray'      => array(array(), true, true),
    'superValue'      => array('value', true, false),
);

resetSuperGlobals();
foreach($scopes as $scope => &$source)
{
    $super = new super($scope);
    checkSuper(!isset($super->missing), "$scope missing key should not be set");
    checkSuper(empty($super->missing), "$scope missing key should be empty");

    foreach($values as $name => $expected)
    {
        list($value, $isSet, $isEmpty) = $expected;
        $source[$name] = $value;
        checkSuper(isset($super->$name) === $isSet, "$scope $name isset result is incorrect");
        checkSuper(empty($super->$name) === $isEmpty, "$scope $name empty result is incorrect");
    }
}
unset($source);

$global = new super('global');
checkSuper(!isset($global->superMissing), 'global missing key should not be set');
foreach($values as $name => $expected)
{
    list($value, $isSet, $isEmpty) = $expected;
    $GLOBALS[$name] = $value;
    checkSuper(isset($global->$name) === $isSet, "global $name isset result is incorrect");
    checkSuper(empty($global->$name) === $isEmpty, "global $name empty result is incorrect");
    unset($GLOBALS[$name]);
}
r(reportSuperChecks()) && p() && e('PASS'); // 测试全部 scope 的缺失值、null、空字符串、零值、false、空数组和普通值

resetSuperGlobals();
$_SERVER['HTTP_X_REQUESTED_WITH'] = 'XMLHttpRequest';
$_SERVER['mixedCase'] = 'raw';
$_SERVER['UPPERCASE'] = 'upper';
$server = new super('server');
checkSuper(isset($server->ajax), 'server ajax should be set');
checkSuper(isset($server->mixedCase), 'server raw key should be set');
checkSuper(isset($server->uppercase), 'server uppercase key should be set');
unset($_SERVER['HTTP_X_REQUESTED_WITH']);
unset($_SERVER['mixedCase']);
unset($_SERVER['UPPERCASE']);
checkSuper(!isset($server->ajax), 'server ajax should not be set when the header is missing');
checkSuper(!isset($server->mixedCase), 'missing server key should not be set');
r(reportSuperChecks()) && p() && e('PASS'); // 测试 SERVER.ajax、原始键和大写键

resetSuperGlobals();
$_SESSION['app-admin']['mailConfig'] = (object)array('fromAddress' => 'admin@example.com');
$_SESSION['mailConfig'] = (object)array('fromAddress' => 'global@example.com');
$_SESSION['fallback'] = 'global';
$session = new super('session', 'admin');
checkSuper(isset($session->mailConfig->fromAddress), 'nested session value should be set');
checkSuper($session->mailConfig->fromAddress === 'admin@example.com', 'session tab value should take precedence');
checkSuper(isset($session->fallback), 'session should fall back to the global value');
checkSuper($session->fallback === 'global', 'session global value is incorrect');
$sessionWithoutTab = new super('session');
checkSuper($sessionWithoutTab->mailConfig->fromAddress === 'global@example.com', 'session without tab should use the global value');
r(reportSuperChecks()) && p() && e('PASS'); // 测试 SESSION tab 优先、全局回退和嵌套对象访问

$_POST['revision'] = array('first', 'second');
$post = new super('post');
checkSuper(isset($post->revision[1]), 'nested post array value should be set');
checkSuper(!isset($post->revision[2]), 'missing nested post array value should not be set');

resetSuperGlobals();
$GLOBALS['superTestValue'] = 'global';
checkSuper(isset($global->superTestValue), 'global value should be set');
checkSuper($global->superTestValue === 'global', 'global value is incorrect');
unset($GLOBALS['superTestValue']);
checkSuper(!isset($global->superTestValue), 'missing global value should not be set');

$unknown = new super('unknown');
checkSuper(!isset($unknown->anything), 'unknown scope should not be set');
checkSuper(isset($unknown->scope), 'scope should remain a regular object property');
checkSuper($unknown->scope === 'unknown', 'scope should remain a regular object property');
checkSuper(isset($unknown->tab), 'tab should remain a regular object property');
r(reportSuperChecks()) && p() && e('PASS'); // 测试 POST 嵌套数组、GLOBAL、未知 scope 和对象实际属性