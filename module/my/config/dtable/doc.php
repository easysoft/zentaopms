<?php
$config->my->doc = new stdclass();
$config->my->doc->actionList = array();
$config->my->doc->actionList['edit']['icon'] = 'edit';
$config->my->doc->actionList['edit']['text'] = $lang->edit;
$config->my->doc->actionList['edit']['hint'] = $lang->edit;
$config->my->doc->actionList['edit']['url']  = array('module' => 'doc', 'method' => 'edit', 'params' => "docID={id}");

$config->my->doc->actionList['delete']['icon']         = 'trash';
$config->my->doc->actionList['delete']['text']         = $lang->delete;
$config->my->doc->actionList['delete']['hint']         = $lang->delete;
$config->my->doc->actionList['delete']['url']          = array('module' => 'doc', 'method' => 'delete', 'params' => "docID={id}");
$config->my->doc->actionList['delete']['className']    = 'ajax-submit';
$config->my->doc->actionList['delete']['data-confirm'] = array('message' => $lang->doc->confirmDelete);

$config->my->doc->dtable = new stdclass();
$config->my->doc->dtable->fieldList['id']['name']  = 'id';
$config->my->doc->dtable->fieldList['id']['title'] = $lang->idAB;
$config->my->doc->dtable->fieldList['id']['type']  = 'id';

$config->my->doc->dtable->fieldList['title']['name']  = 'title';
$config->my->doc->dtable->fieldList['title']['title'] = $lang->doc->title;
$config->my->doc->dtable->fieldList['title']['type']  = 'title';
$config->my->doc->dtable->fieldList['title']['link']  = array('module' => 'doc', 'method' => 'view', 'params' => 'docID={id}');

$config->my->doc->dtable->fieldList['views']['name']  = 'views';
$config->my->doc->dtable->fieldList['views']['title'] = $lang->doc->views;
$config->my->doc->dtable->fieldList['views']['type']  = 'count';
$config->my->doc->dtable->fieldList['views']['group'] = 'views';
$config->my->doc->dtable->fieldList['views']['width'] = 120;

$config->my->doc->dtable->fieldList['objectName']['name']  = 'objectName';
$config->my->doc->dtable->fieldList['objectName']['title'] = $lang->doc->object;
$config->my->doc->dtable->fieldList['objectName']['type']  = 'desc';
$config->my->doc->dtable->fieldList['objectName']['group'] = 'objectName';
$config->my->doc->dtable->fieldList['objectName']['show']  = true;

$config->my->doc->dtable->fieldList['lib']['name']  = 'lib';
$config->my->doc->dtable->fieldList['lib']['title'] = $lang->doc->lib;
$config->my->doc->dtable->fieldList['lib']['type']  = 'category';
$config->my->doc->dtable->fieldList['lib']['group'] = 'lib';
$config->my->doc->dtable->fieldList['lib']['map']   = array();

$config->my->doc->dtable->fieldList['createdBy']['name']  = 'createdBy';
$config->my->doc->dtable->fieldList['createdBy']['title'] = $lang->doc->createdBy;
$config->my->doc->dtable->fieldList['createdBy']['type']  = 'user';
$config->my->doc->dtable->fieldList['createdBy']['group'] = 'createdBy';
$config->my->doc->dtable->fieldList['createdBy']['show']  = true;

$config->my->doc->dtable->fieldList['createdDate']['name']  = 'createdDate';
$config->my->doc->dtable->fieldList['createdDate']['title'] = $lang->doc->createdDate;
$config->my->doc->dtable->fieldList['createdDate']['type']  = 'date';
$config->my->doc->dtable->fieldList['createdDate']['group'] = 'createdBy';
$config->my->doc->dtable->fieldList['createdDate']['show']  = true;

$config->my->doc->dtable->fieldList['editedBy']['name']  = 'editedBy';
$config->my->doc->dtable->fieldList['editedBy']['title'] = $lang->doc->editedBy;
$config->my->doc->dtable->fieldList['editedBy']['type']  = 'user';
$config->my->doc->dtable->fieldList['editedBy']['group'] = 'createdBy';
$config->my->doc->dtable->fieldList['editedBy']['show']  = true;

$config->my->doc->dtable->fieldList['editedDate']['name']  = 'editedDate';
$config->my->doc->dtable->fieldList['editedDate']['title'] = $lang->doc->editedDate;
$config->my->doc->dtable->fieldList['editedDate']['type']  = 'date';
$config->my->doc->dtable->fieldList['editedDate']['group'] = 'createdBy';
$config->my->doc->dtable->fieldList['editedDate']['show']  = true;

$config->my->doc->dtable->fieldList['actions']['name']     = 'actions';
$config->my->doc->dtable->fieldList['actions']['title']    = $lang->actions;
$config->my->doc->dtable->fieldList['actions']['type']     = 'actions';
$config->my->doc->dtable->fieldList['actions']['sortType'] = false;
$config->my->doc->dtable->fieldList['actions']['width']    = '120px';
$config->my->doc->dtable->fieldList['actions']['list']     = $config->my->doc->actionList;
$config->my->doc->dtable->fieldList['actions']['menu']     = array('edit', 'delete');
