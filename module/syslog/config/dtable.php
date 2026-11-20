<?php
declare(strict_types=1);
global $config, $lang;
if(!isset($config->syslog)) $config->syslog = new stdclass();
if(!isset($lang->syslog))   $lang->syslog   = new stdclass();

$config->syslog->actionList = array();
$config->syslog->actionList['view']['icon']        = 'eye';
$config->syslog->actionList['view']['text']        = '';
$config->syslog->actionList['view']['hint']        = $lang->syslog->view ?? '';
$config->syslog->actionList['view']['url']         = array('module' => 'syslog', 'method' => 'view', 'params' => 'eventID={eventID}');
$config->syslog->actionList['view']['data-toggle'] = 'modal';
$config->syslog->actionList['view']['data-size']   = 'lg';

$config->syslog->dtable = new stdclass();
$config->syslog->dtable->fieldList = array();

$config->syslog->dtable->fieldList['time']['name']      = 'time';
$config->syslog->dtable->fieldList['time']['title']     = $lang->syslog->createdDate ?? '';
$config->syslog->dtable->fieldList['time']['type']      = 'text';
$config->syslog->dtable->fieldList['time']['sortType']  = true;
$config->syslog->dtable->fieldList['time']['width']     = '160';
$config->syslog->dtable->fieldList['time']['flex']      = false;
$config->syslog->dtable->fieldList['time']['cellStyle'] = array('whiteSpace' => 'nowrap');

$config->syslog->dtable->fieldList['level']['name']     = 'level';
$config->syslog->dtable->fieldList['level']['title']    = $lang->syslog->level ?? '';
$config->syslog->dtable->fieldList['level']['type']     = 'text';
$config->syslog->dtable->fieldList['level']['sortType'] = true;
$config->syslog->dtable->fieldList['level']['width']    = '100';
$config->syslog->dtable->fieldList['level']['flex']     = false;

$config->syslog->dtable->fieldList['moduleMethod']['name']  = 'moduleMethod';
$config->syslog->dtable->fieldList['moduleMethod']['title'] = $lang->syslog->moduleMethod ?? '';
$config->syslog->dtable->fieldList['moduleMethod']['type']  = 'text';
$config->syslog->dtable->fieldList['moduleMethod']['width'] = '180';
$config->syslog->dtable->fieldList['moduleMethod']['flex']  = false;

$config->syslog->dtable->fieldList['account']['name']     = 'account';
$config->syslog->dtable->fieldList['account']['title']    = $lang->syslog->account ?? '';
$config->syslog->dtable->fieldList['account']['type']     = 'text';
$config->syslog->dtable->fieldList['account']['sortType'] = true;
$config->syslog->dtable->fieldList['account']['width']    = '100';
$config->syslog->dtable->fieldList['account']['flex']     = false;

$config->syslog->dtable->fieldList['message']['name']      = 'message';
$config->syslog->dtable->fieldList['message']['title']     = $lang->syslog->message ?? '';
$config->syslog->dtable->fieldList['message']['type']      = 'text';
$config->syslog->dtable->fieldList['message']['flex']      = true;
$config->syslog->dtable->fieldList['message']['minWidth']  = '200';
$config->syslog->dtable->fieldList['message']['cellStyle'] = array('whiteSpace' => 'nowrap', 'overflow' => 'hidden', 'textOverflow' => 'ellipsis');

$config->syslog->dtable->fieldList['count']['name']  = 'count';
$config->syslog->dtable->fieldList['count']['title'] = $lang->syslog->count ?? '';
$config->syslog->dtable->fieldList['count']['type']  = 'number';
$config->syslog->dtable->fieldList['count']['width'] = '80';
$config->syslog->dtable->fieldList['count']['flex']  = false;

$config->syslog->dtable->fieldList['actions']['title'] = $lang->actions ?? '';
$config->syslog->dtable->fieldList['actions']['type']  = 'actions';
$config->syslog->dtable->fieldList['actions']['list']  = $config->syslog->actionList;
$config->syslog->dtable->fieldList['actions']['menu']  = array_keys($config->syslog->actionList);
