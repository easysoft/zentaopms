<?php
global $app;
$moduleName = $app->tab == 'my' ? 'my' : 'action';
$config->action->actionList = array();
$config->action->actionList['undelete']['icon']      = 'back';
$config->action->actionList['undelete']['text']      = $lang->action->undelete;
$config->action->actionList['undelete']['hint']      = $lang->action->undelete;
$config->action->actionList['undelete']['url']       = array('module' => $moduleName, 'method' => 'undelete', 'params' => 'actionid={id}');
$config->action->actionList['undelete']['className'] = 'ajax-submit';
$config->action->actionList['undelete']['data-app']  = $app->tab;

$config->action->actionList['hideone']['icon']      = 'eye-off';
$config->action->actionList['hideone']['text']      = $lang->action->hideOne;
$config->action->actionList['hideone']['hint']      = $lang->action->hideOne;
$config->action->actionList['hideone']['url']       = array('module' => $moduleName, 'method' => 'hideone', 'params' => 'actionid={id}');
$config->action->actionList['hideone']['className'] = 'ajax-submit';
$config->action->actionList['hideone']['data-app']  = $app->tab;
