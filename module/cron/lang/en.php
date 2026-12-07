<?php
$lang->cron->common       = 'Scheduled Task';
$lang->cron->id           = 'ID';
$lang->cron->buildin      = 'Built-in';
$lang->cron->index        = 'Scheduled Task List';
$lang->cron->list         = ' Task List';
$lang->cron->create       = 'Create';
$lang->cron->createAction = 'Create Task';
$lang->cron->edit         = 'Edit Task';
$lang->cron->delete       = 'Delete Task';
$lang->cron->toggle       = 'Activate/Deactivate';
$lang->cron->turnon       = 'On/Off';
$lang->cron->openProcess  = 'Restart';
$lang->cron->restart      = 'Restart Scheduled Task';
$lang->cron->m            = 'Minute';
$lang->cron->h            = 'Hour';
$lang->cron->dom          = 'Day';
$lang->cron->mon          = 'Month';
$lang->cron->dow          = 'Week';
$lang->cron->command      = 'Command';
$lang->cron->status       = 'Status';
$lang->cron->type         = 'Task Type';
$lang->cron->remark       = 'Comment';
$lang->cron->lastTime     = 'Last Run';
$lang->cron->runHistory   = 'Run History';
$lang->cron->queueStatus  = 'Run Status';
$lang->cron->attempts     = 'Attempts';
$lang->cron->createdAt    = 'Created';
$lang->cron->finishedAt   = 'Finished';
$lang->cron->duration     = 'Duration';
$lang->cron->error        = 'Error';
$lang->cron->noQueueRuns  = 'No run history.';

$lang->cron->turnonList['1'] = 'On';
$lang->cron->turnonList['0'] = 'Off';

$lang->cron->statusList['normal']  = 'Active';
$lang->cron->statusList['running'] = 'Running';
$lang->cron->statusList['stop']    = 'Stopped';

$lang->cron->queueStatusList['queued']    = 'Queued';
$lang->cron->queueStatusList['running']   = 'Running';
$lang->cron->queueStatusList['retrying']  = 'Retrying';
$lang->cron->queueStatusList['succeeded'] = 'Succeeded';
$lang->cron->queueStatusList['failed']    = 'Failed';
$lang->cron->queueStatusList['skipped']   = 'Skipped';
$lang->cron->queueStatusList['canceled']  = 'Canceled';

$lang->cron->typeList['zentao'] = 'ZenTao Self Call';
global $config;
if($config->features->cronSystemCall) $lang->cron->typeList['system'] = 'System Command';

$lang->cron->toggleList['start'] = 'Enable';
$lang->cron->toggleList['stop']  = 'Disable';

$lang->cron->confirmDelete = 'Are you sure you want to delete the scheduled task?';
$lang->cron->confirmTurnon = 'Are you sure you want to turn off the scheduled task?';
$lang->cron->introduction  = <<<EOD
<p>Scheduled Task is set to do scheduled actions such as update burndown chart, backup, etc.</p>
EOD;
$lang->cron->confirmOpen = <<<EOD
<p>Do you want to turn it on?<a href="%s"><strong>Turn On Scheduled Task<strong></a></p>
EOD;

$lang->cron->notice = new stdclass();
$lang->cron->notice->m    = 'Range:0-59，"*" means the numbers within the range, "/" means "per", "-" means the range.';
$lang->cron->notice->h    = 'Range:0-23';
$lang->cron->notice->dom  = 'Range:1-31';
$lang->cron->notice->mon  = 'Range:1-12';
$lang->cron->notice->dow  = 'Range:0-6';
$lang->cron->notice->executionMode = array();
$lang->cron->notice->executionMode['daemon']  = 'Cron is running under the standalone daemon process. Click Restart to restart its scheduler and consumers.';
$lang->cron->notice->executionMode['web']     = 'Cron is running under the PHP-FPM Web fallback for up to 300 seconds per run. Click Restart to restart the fallback scheduler.';
$lang->cron->notice->executionMode['stopped'] = 'No daemon or Web fallback scheduler is currently detected. Click Restart to start the PHP-FPM Web fallback.';
$lang->cron->notice->restartDaemonSuccess = 'The daemon scheduler and consumers have been restarted.';
$lang->cron->notice->restartDaemonFail    = 'Failed to restart daemon: %s';
$lang->cron->notice->restartWebSuccess    = 'The PHP-FPM Web fallback scheduler has been restarted.';
$lang->cron->notice->errorRule = '"%s" is not a valid value.';
$lang->cron->notice->errorType = 'Cannot create a scheduled task of the “Operating System Command” type.';
