<?php
declare(strict_types=1);
global $config, $lang;
if(!isset($config->log)) $config->log = new stdclass();
if(!isset($lang->log))   $lang->log   = new stdclass();

$config->log->actionList = array();
$config->log->actionList['view']['icon']        = 'eye';
$config->log->actionList['view']['text']        = '';
$config->log->actionList['view']['hint']        = $lang->log->view ?? '';
$config->log->actionList['view']['url']         = array('module' => 'log', 'method' => 'view', 'params' => 'eventID={eventID}');
$config->log->actionList['view']['data-toggle'] = 'modal';
$config->log->actionList['view']['data-size']   = 'lg';

$config->log->dtable = new stdclass();
$config->log->dtable->fieldList = array();

$config->log->dtable->fieldList['time']['name']      = 'time';
$config->log->dtable->fieldList['time']['title']     = $lang->log->createdDate ?? '';
$config->log->dtable->fieldList['time']['type']      = 'text';
$config->log->dtable->fieldList['time']['sortType']  = true;
$config->log->dtable->fieldList['time']['width']     = '160';
$config->log->dtable->fieldList['time']['flex']      = false;
$config->log->dtable->fieldList['time']['cellStyle'] = array('whiteSpace' => 'nowrap');

$config->log->dtable->fieldList['level']['name']     = 'level';
$config->log->dtable->fieldList['level']['title']    = $lang->log->level ?? '';
$config->log->dtable->fieldList['level']['type']     = 'text';
$config->log->dtable->fieldList['level']['sortType'] = true;
$config->log->dtable->fieldList['level']['width']    = '100';
$config->log->dtable->fieldList['level']['flex']     = false;

$config->log->dtable->fieldList['moduleMethod']['name']  = 'moduleMethod';
$config->log->dtable->fieldList['moduleMethod']['title'] = $lang->log->moduleMethod ?? '';
$config->log->dtable->fieldList['moduleMethod']['type']  = 'text';
$config->log->dtable->fieldList['moduleMethod']['width'] = '180';
$config->log->dtable->fieldList['moduleMethod']['flex']  = false;

$config->log->dtable->fieldList['account']['name']     = 'account';
$config->log->dtable->fieldList['account']['title']    = $lang->log->account ?? '';
$config->log->dtable->fieldList['account']['type']     = 'text';
$config->log->dtable->fieldList['account']['sortType'] = true;
$config->log->dtable->fieldList['account']['width']    = '100';
$config->log->dtable->fieldList['account']['flex']     = false;

$config->log->dtable->fieldList['message']['name']      = 'message';
$config->log->dtable->fieldList['message']['title']     = $lang->log->message ?? '';
$config->log->dtable->fieldList['message']['type']      = 'text';
$config->log->dtable->fieldList['message']['flex']      = true;
$config->log->dtable->fieldList['message']['minWidth']  = '200';
$config->log->dtable->fieldList['message']['cellStyle'] = array('whiteSpace' => 'nowrap', 'overflow' => 'hidden', 'textOverflow' => 'ellipsis');

$config->log->dtable->fieldList['count']['name']  = 'count';
$config->log->dtable->fieldList['count']['title'] = $lang->log->count ?? '';
$config->log->dtable->fieldList['count']['type']  = 'number';
$config->log->dtable->fieldList['count']['width'] = '80';
$config->log->dtable->fieldList['count']['flex']  = false;

$config->log->dtable->fieldList['actions']['title'] = $lang->actions ?? '';
$config->log->dtable->fieldList['actions']['type']  = 'actions';
$config->log->dtable->fieldList['actions']['list']  = $config->log->actionList;
$config->log->dtable->fieldList['actions']['menu']  = array_keys($config->log->actionList);
