#!/usr/bin/env php
<?php

/**

title=测试 zaiModel::checkConnection();
timeout=0
cid=0

- 新版 ZAI 返回实际版本 @1
- 新版只接收一次匿名 GET @1
- 旧版 ZAI 返回实际版本 @1
- 跳转后仅探测旧版接口且不携带凭据 @1
- 非 200 响应和无效版本均不能通过 @1
- 无效版本最多探测两个固定接口 @1
- 主机和端口无效时返回配置错误且不发起请求 @1
- 连接失败时返回服务端检测失败 @1

*/
include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 2) . '/lib/model.class.php';
include dirname(__FILE__, 2) . '/lib/apiserver.class.php';

$zai = (new zaiModelTest())->instance;
$server = new zaiTestAPIServer();
$setting = $server->setting();
$originalServer = $_SERVER;
unset($_SERVER['HTTPS'], $_SERVER['HTTP_X_FORWARDED_PROTO'], $_SERVER['SERVER_PORT']);

$server->respond(array('version' => '2.0.0'));
$result = $zai->checkConnection($setting);
r($result === array('result' => 'success', 'message' => sprintf($lang->zai->serverConnectionSuccess, '2.0.0'))) && p() && e('1'); // 新版 ZAI 返回实际版本
$requests = $server->requests();
r(count($requests) === 1 && $requests[0]['uri'] === '/_info' && $requests[0]['method'] === 'GET' && $requests[0]['authorization'] === '' && $requests[0]['body'] === '') && p() && e('1'); // 新版只接收一次匿名 GET

$server->reset();
$server->respond(null, 302, '/login');
$server->respond(array('version' => '1.3.8'));
$result = $zai->checkConnection($setting);
r($result === array('result' => 'success', 'message' => sprintf($lang->zai->serverConnectionSuccess, '1.3.8'))) && p() && e('1'); // 旧版 ZAI 返回实际版本
$requests = $server->requests();
r(array_column($requests, 'uri') === array('/_info', '/v8/_info') && array_column($requests, 'method') === array('GET', 'GET') && array_column($requests, 'authorization') === array('', '')) && p() && e('1'); // 跳转后仅探测旧版接口且不携带凭据

$server->reset();
$server->respond(array('version' => '2.0.0'), 503);
$server->respond(array('version' => '  '));
$failure = array('result' => 'fail', 'message' => $lang->zai->serverConnectionFailed);
r($zai->checkConnection($setting) === $failure) && p() && e('1'); // 非 200 响应和无效版本均不能通过
r(array_column($server->requests(), 'uri') === array('/_info', '/v8/_info')) && p() && e('1'); // 无效版本最多探测两个固定接口

$server->reset();
$invalid = array('result' => 'fail', 'message' => $lang->zai->invalidServerAddress);
$validations = array();
foreach(array(array(), array('host' => array()), array('host' => '127.0.0.1/path'), array('host' => '127.0.0.1', 'port' => '65536'), array('host' => '127.0.0.1', 'port' => array())) as $input)
{
    $validations[] = $zai->checkConnection((object)$input) === $invalid;
}
r(!in_array(false, $validations, true) && $server->requests() === array()) && p() && e('1'); // 主机和端口无效时返回配置错误且不发起请求

$server->stop();
r($zai->checkConnection($setting) === $failure) && p() && e('1'); // 连接失败时返回服务端检测失败
$_SERVER = $originalServer;