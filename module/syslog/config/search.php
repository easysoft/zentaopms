<?php
declare(strict_types=1);
global $config, $lang;
if(!isset($config->syslog)) $config->syslog = new stdclass();
if(!isset($lang->syslog))   $lang->syslog   = new stdclass();

$config->syslog->search = array();
$config->syslog->search['module'] = 'syslog';
$config->syslog->search['fields']['level']     = $lang->syslog->level ?? '';
$config->syslog->search['fields']['module']    = $lang->syslog->module ?? '';
$config->syslog->search['fields']['account']   = $lang->syslog->account ?? '';
$config->syslog->search['fields']['requestID'] = $lang->syslog->requestID ?? '';
$config->syslog->search['fields']['message']   = $lang->syslog->message ?? '';

$config->syslog->search['params']['level']['operator']     = '=';
$config->syslog->search['params']['level']['control']      = 'select';
$config->syslog->search['params']['level']['values']       = array();
$config->syslog->search['params']['module']['operator']     = '=';
$config->syslog->search['params']['module']['control']      = 'input';
$config->syslog->search['params']['module']['values']       = '';
$config->syslog->search['params']['account']['operator']    = '=';
$config->syslog->search['params']['account']['control']     = 'input';
$config->syslog->search['params']['account']['values']      = '';
$config->syslog->search['params']['requestID']['operator']  = 'include';
$config->syslog->search['params']['requestID']['control']   = 'input';
$config->syslog->search['params']['requestID']['values']    = '';
$config->syslog->search['params']['message']['operator']    = 'include';
$config->syslog->search['params']['message']['control']     = 'input';
$config->syslog->search['params']['message']['values']      = '';
