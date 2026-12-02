<?php
$config->cron = new stdclass();
$config->cron->create = new stdclass();
$config->cron->edit   = new stdclass();
$config->cron->create->requiredFields = 'm,h,dom,mon,dow,command';
$config->cron->edit->requiredFields   = 'm,h,dom,mon,dow,command';

$config->cron->maxRunDays  = 8;
$config->cron->maxRunTime  = 65;
$config->cron->maxConsumer = 4;
$config->cron->leaseTime   = 90;
$config->cron->maxAttempts = 3;
$config->cron->retryDelay  = 30;
$config->cron->defaultTimeout = 300;
$config->cron->olapTaskLeaseTime = 300; // Seconds. OLAP tasks renew this lease from export progress.
$config->cron->olapTaskStallTime = 300; // Seconds without progress before an OLAP task is interrupted.
$config->cron->olapTaskTimeout   = 86400; // Seconds. Display timeout for one-off OLAP queue tasks.
$config->cron->queueHandlers     = array('cron', 'olap');
$config->cron->runnerSleep = 5;
$config->cron->webRunMaxTime = 300; // Seconds. 0 means no time limit for the PHP-FPM fallback runner.
$config->cron->queueChannel = 'default';
$config->cron->historyRetentionDays = 14;
$config->cron->historyPruneBatch = 5000;

$config->cron->groupPrivs = array();
$config->cron->groupPrivs['queue'] = 'index';

global $lang;
$config->cron->actionList = array();
$config->cron->actionList['history']['icon'] = 'history';
$config->cron->actionList['history']['hint'] = $lang->cron->runHistory;
$config->cron->actionList['history']['url']  = helper::createLink('cron', 'queue', 'cronID={id}');

$config->cron->actionList['activate']['icon']  = 'play';
$config->cron->actionList['activate']['hint']  = $lang->cron->toggleList['start'];
$config->cron->actionList['activate']['url']   = helper::createLink('cron', 'toggle', 'id={id}&status=normal');
$config->cron->actionList['activate']['class'] = 'ajax-submit';

$config->cron->actionList['pause']['icon']  = 'pause';
$config->cron->actionList['pause']['hint']  = $lang->cron->toggleList['stop'];
$config->cron->actionList['pause']['url']   = helper::createLink('cron', 'toggle', 'id={id}&status=stop');
$config->cron->actionList['pause']['class'] = 'ajax-submit';

$config->cron->actionList['edit']['icon']        = 'edit';
$config->cron->actionList['edit']['hint']        = $lang->edit;
$config->cron->actionList['edit']['url']         = helper::createLink('cron', 'edit', 'id={id}');
$config->cron->actionList['edit']['data-toggle'] = 'modal';

$config->cron->actionList['delete']['icon']         = 'trash';
$config->cron->actionList['delete']['hint']         = $lang->delete;
$config->cron->actionList['delete']['url']          = helper::createLink('cron', 'delete', 'id={id}');
$config->cron->actionList['delete']['class']        = 'ajax-submit';
$config->cron->actionList['delete']['data-confirm'] = $lang->cron->confirmDelete;

$config->cron->showCommands = array();
$config->cron->showCommands['gitfox'] = array();
$config->cron->showCommands['gitfox'][] = 'moduleName=metric&methodName=updateDashboardMetricLib';
$config->cron->showCommands['gitfox'][] = 'moduleName=mail&methodName=asyncSend';
$config->cron->showCommands['gitfox'][] = 'moduleName=webhook&methodName=asyncSend';
$config->cron->showCommands['gitfox'][] = 'moduleName=syslog&methodName=deleteExpired';
$config->cron->showCommands['gitfox'][] = 'moduleName=backup&methodName=backup';
$config->cron->showCommands['gitfox'][] = 'moduleName=cron&methodName=pruneQueueHistory';

$config->cron->hideCommands = array();
$config->cron->hideCommands['open'][] = 'moduleName=aitask&methodName=exec';
$config->cron->hideCommands['open'][] = 'moduleName=ai&methodName=runTimerAgents';

$config->cron->dtable = new stdclass();
$config->cron->dtable->fieldList = array();
$config->cron->dtable->fieldList['m']        = array('sortType' => false, 'type' => 'number',   'title' => $lang->cron->m);
$config->cron->dtable->fieldList['h']        = array('sortType' => false, 'type' => 'number',   'title' => $lang->cron->h);
$config->cron->dtable->fieldList['dom']      = array('sortType' => false, 'type' => 'number',   'title' => $lang->cron->dom);
$config->cron->dtable->fieldList['mon']      = array('sortType' => false, 'type' => 'number',   'title' => $lang->cron->mon);
$config->cron->dtable->fieldList['dow']      = array('sortType' => false, 'type' => 'number',   'title' => $lang->cron->dow);
$config->cron->dtable->fieldList['command']  = array('sortType' => false, 'type' => 'text',     'title' => $lang->cron->command);
$config->cron->dtable->fieldList['status']   = array('sortType' => false, 'type' => 'status',   'title' => $lang->cron->status, 'statusMap' => $lang->cron->statusList);
$config->cron->dtable->fieldList['remark']   = array('sortType' => false, 'type' => 'text',     'title' => $lang->cron->remark);
$config->cron->dtable->fieldList['lastTime'] = array('sortType' => false, 'type' => 'datetime', 'title' => $lang->cron->lastTime);
$config->cron->dtable->fieldList['actions']  = array('sortType' => false, 'width' => '120', 'minWidth' => '120', 'fixed' => 'right', 'title' => $lang->actions, 'type' => 'actions', 'actionsMap' => $config->cron->actionList);

$config->cron->queueFields = array
(
    'id'          => array('sortType' => false, 'type' => 'number',   'title' => $lang->cron->id),
    'status'      => array('sortType' => false, 'type' => 'status',   'title' => $lang->cron->queueStatus, 'statusMap' => $lang->cron->queueStatusList),
    'attemptInfo' => array('sortType' => false, 'type' => 'text',     'title' => $lang->cron->attempts),
    'createdDate' => array('sortType' => false, 'type' => 'datetime', 'title' => $lang->cron->createdAt),
    'finishedDate'=> array('sortType' => false, 'type' => 'datetime', 'title' => $lang->cron->finishedAt),
    'duration'    => array('sortType' => false, 'type' => 'text',     'title' => $lang->cron->duration),
    'error'       => array('sortType' => false, 'type' => 'text',     'title' => $lang->cron->error),
);

$config->cron->taskEditions['weekly-createcyclereport']           = ['max', 'ipd'];
$config->cron->taskEditions['effort-remindnotrecord']             = ['biz', 'max', 'ipd'];
$config->cron->taskEditions['execution-computetaskeffort']        = ['biz', 'max', 'ipd'];
$config->cron->taskEditions['auditplan-ajaxcreatecycleauditplan'] = ['max', 'ipd'];
$config->cron->taskEditions['ai-runtimeragents']                  = ['biz', 'max', 'ipd'];
$config->cron->taskEditions['aitask-exec']                        = ['biz', 'max', 'ipd'];
