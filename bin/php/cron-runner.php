#!/usr/bin/env php
<?php
/**
 * Durable cron scheduler/consumer runner for PHP-FPM deployments.
 *
 * Run this script under systemd, Supervisor, or another process manager.
 * Multiple runner processes may share the same database; leases and
 * compare-and-set updates coordinate them.
 */
error_reporting(E_ALL ^ E_NOTICE ^ E_STRICT);
define('IN_SHELL', true);

$roles = 'all';
$sleep = 5;
foreach(array_slice($argv, 1) as $argument)
{
    if(strpos($argument, '--roles=') === 0) $roles = substr($argument, 8);
    if(strpos($argument, '--sleep=') === 0) $sleep = (int)substr($argument, 8);
    if($argument === '--help')
    {
        echo "Usage: php bin/php/cron-runner.php [--roles=all|scheduler|consumer] [--sleep=5]\n";
        exit(0);
    }
}
if(!in_array($roles, array('all', 'scheduler', 'consumer'), true)) $roles = 'all';

$basePath = dirname(__DIR__, 2);
chdir($basePath);

include './framework/router.class.php';
include './framework/control.class.php';
include './framework/model.class.php';
include './framework/helper.class.php';

$_SERVER['HTTP_HOST']   = 'localhost';
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['REQUEST_URI'] = '/index.php';

$app = router::createApp('pms', $basePath, 'router');
$app->setStartTime(microtime(true));
$app->loadCommon();

$app->moduleName = 'cron';
$app->methodName = 'runQueue';
$app->params     = array($roles, max(1, $sleep));
$app->setControlFile();
$app->getDefaultParams();

fwrite(STDERR, "cron-runner started: roles={$roles}, sleep={$sleep}\n");

try
{
    $app->loadModule();
    echo "cron-runner stopped\n";
}
catch(EndResponseException $e)
{
    echo $e->getContent();
}
