<?php
/**
 * The api router file of ZenTaoPMS.
 *
 * All request of entries should be routed by this router.
 *
 * @copyright   Copyright 2009-2017 禅道软件（青岛）有限公司(ZenTao Software (Qingdao) Co., Ltd. www.cnezsoft.com)
 * @license     ZPL(http://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Gang Liu <liugang@cnezsoft.com>
 * @package     ZenTaoPMS
 * @version     $Id: index.php 5036 2013-07-06 05:26:44Z wyd621@gmail.com $
 * @link        http://www.zentao.net
 */
/* Set the error reporting. */
error_reporting(0);
ini_set('zlib.output_compression', 'Off');
$requestStartTime = microtime(true);

/* Start output buffer. */
ob_start();

/* Load the framework. */
include '../framework/api/router.class.php';
include '../framework/api/entry.class.php';
include '../framework/api/helper.class.php';
include '../framework/api/control.class.php';
include '../framework/model.class.php';

/* Instance the app. */
$app = router::createApp('pms', dirname(dirname(__FILE__)), 'api');
$oldRequestType = zget($config, 'requestType', '');

/* 调试模式下记录 API 访问日志和脱敏后的请求体。 */
$apiAccessLog = null;
if(apiAccessLog::enabled($app))
{
    $rawBody = file_get_contents('php://input');
    if($rawBody === false) $rawBody = '';
    $app->setRequestBody($rawBody);

    $requestID    = apiAccessLog::requestID($app);
    $apiAccessLog = new apiAccessLog($app, $requestStartTime, $requestID, array(
        'rawBody'       => $rawBody,
        'contentType'   => (string)($_SERVER['CONTENT_TYPE'] ?? ''),
        'contentLength' => (int)($_SERVER['CONTENT_LENGTH'] ?? 0),
        'method'        => (string)($_SERVER['REQUEST_METHOD'] ?? ''),
        'userAgent'     => (string)($_SERVER['HTTP_USER_AGENT'] ?? ''),
        'remoteAddr'    => (string)($_SERVER['REMOTE_ADDR'] ?? ''),
        'forwardedFor'  => (string)($_SERVER['HTTP_X_FORWARDED_FOR'] ?? ''),
        'post'          => $_POST,
        'files'         => $_FILES,
    ));
    register_shutdown_function(array($apiAccessLog, 'finish'));
}

/* Run the app. */
$common = $app->loadCommon();

/* at_ 长期 Token 认证失败时直接返回 401；其他专用入口可继续处理自己的 Token。 */
$requestApiToken = $app->getRequestApiToken();
if(str_starts_with($requestApiToken, 'at_') && (empty($app->user) || $app->user->account === 'guest')) die(helper::response(array('error' => 'Unauthorized'), 401));

/* Set default params. */
$config->originRequestType = $config->requestType;
$config->requestType       = 'GET';
$config->default->view     = 'json';

/* Mark versioned API requests for request-context checks. */
if($app->apiVersion) define('RUN_MODE', 'api');
try
{
    $app->parseRequest();

    /* APIv1 load entries, not control directly. */
    if(!$app->apiVersion)
    {
        $common->checkEntry();
    }
    elseif($app->apiVersion == 'v2')
    {
        $app->checkPriv();
    }

    $app->loadModule();
}
catch (EndResponseException $endResponseException)
{
    die($endResponseException->getContent());
}

/* Flush the buffer. */
echo $app->formatData(helper::removeUTF8Bom(ob_get_clean()));
