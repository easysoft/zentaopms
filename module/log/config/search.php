<?php
declare(strict_types=1);
global $config, $lang;
if(!isset($config->log)) $config->log = new stdclass();
if(!isset($lang->log))   $lang->log   = new stdclass();

$config->log->search = array();
$config->log->search['module'] = 'log';
$config->log->search['fields']['level']     = $lang->log->level ?? '';
$config->log->search['fields']['module']    = $lang->log->module ?? '';
$config->log->search['fields']['account']   = $lang->log->account ?? '';
$config->log->search['fields']['requestID'] = $lang->log->requestID ?? '';
$config->log->search['fields']['message']   = $lang->log->message ?? '';

$config->log->search['params']['level']['operator']     = '=';
$config->log->search['params']['level']['control']      = 'select';
$config->log->search['params']['level']['values']       = array();
$config->log->search['params']['module']['operator']     = '=';
$config->log->search['params']['module']['control']      = 'input';
$config->log->search['params']['module']['values']       = '';
$config->log->search['params']['account']['operator']    = '=';
$config->log->search['params']['account']['control']     = 'input';
$config->log->search['params']['account']['values']      = '';
$config->log->search['params']['requestID']['operator']  = 'include';
$config->log->search['params']['requestID']['control']   = 'input';
$config->log->search['params']['requestID']['values']    = '';
$config->log->search['params']['message']['operator']    = 'include';
$config->log->search['params']['message']['control']     = 'input';
$config->log->search['params']['message']['values']      = '';
