<?php
global $lang, $app;
$app->loadLang('doc');

$config->block->doc = new stdclass();
$config->block->doc->dtable = new stdclass();
$config->block->doc->dtable->fieldList = array();
$config->block->doc->dtable->fieldList['title']['name']  = 'title';
$config->block->doc->dtable->fieldList['title']['title'] = $lang->doc->title;
$config->block->doc->dtable->fieldList['title']['link']  = array('module' => 'doc', 'method' => 'view', 'params' => 'docID={id}');
$config->block->doc->dtable->fieldList['title']['type']  = 'title';
$config->block->doc->dtable->fieldList['title']['sort']  = true;

$config->block->doc->dtable->fieldList['createdBy']['name']  = 'createdBy';
$config->block->doc->dtable->fieldList['createdBy']['title'] = $lang->doc->createdBy;
$config->block->doc->dtable->fieldList['createdBy']['type']  = 'user';
$config->block->doc->dtable->fieldList['createdBy']['sort']  = true;

$config->block->doc->dtable->fieldList['createdDate']['name']  = 'createdDate';
$config->block->doc->dtable->fieldList['createdDate']['title'] = $lang->doc->createdDate;
$config->block->doc->dtable->fieldList['createdDate']['type']  = 'date';
$config->block->doc->dtable->fieldList['createdDate']['sort']  = 'date';

$config->block->doc->dtable->fieldList['editedDate']['name']  = 'editedDate';
$config->block->doc->dtable->fieldList['editedDate']['title'] = $lang->doc->editedDate;
$config->block->doc->dtable->fieldList['editedDate']['type']  = 'date';
$config->block->doc->dtable->fieldList['editedDate']['sort']  = 'date';
