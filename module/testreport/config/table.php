<?php
$config->testreport->dtable = new stdclass();

global $lang, $app;

$config->testreport->actionList['edit']['icon']     = 'edit';
$config->testreport->actionList['edit']['hint']     = $lang->testreport->edit;
$config->testreport->actionList['edit']['text']     = $lang->testreport->edit;
$config->testreport->actionList['edit']['url']      = array('module' => 'testreport', 'method' => 'edit', 'params' => 'reportID={id}');
$config->testreport->actionList['edit']['data-app'] = $app->tab;

$config->testreport->actionList['delete']['icon']         = 'trash';
$config->testreport->actionList['delete']['hint']         = $lang->testreport->delete;
$config->testreport->actionList['delete']['text']         = $lang->testreport->delete;
$config->testreport->actionList['delete']['url']          = array('module' => 'testreport', 'method' => 'delete', 'params' => 'reportID={id}');
$config->testreport->actionList['delete']['className']    = 'ajax-submit';
$config->testreport->actionList['delete']['data-confirm'] = array('message' => $lang->testreport->confirmDelete, 'icon' => 'icon-exclamation-sign', 'iconClass' => 'warning-pale rounded-full icon-2x');

$config->testreport->actionList['create']['icon']     = 'refresh';
$config->testreport->actionList['create']['hint']     = $lang->testreport->recreate;
$config->testreport->actionList['create']['text']     = $lang->testreport->recreate;
$config->testreport->actionList['create']['url']      = array('module' => 'testreport', 'method' => 'create', 'params' => 'reportID={objectID}&objectType={objectType}&extra={tasks}');
$config->testreport->actionList['create']['data-app'] = $app->tab;

$config->testreport->dtable->fieldList['id']['name']     = 'id';
$config->testreport->dtable->fieldList['id']['title']    = $lang->idAB;
$config->testreport->dtable->fieldList['id']['type']     = 'ID';
$config->testreport->dtable->fieldList['id']['align']    = 'left';
$config->testreport->dtable->fieldList['id']['fixed']    = 'left';
$config->testreport->dtable->fieldList['id']['sortType'] = true;
$config->testreport->dtable->fieldList['id']['group']    = 1;

$config->testreport->dtable->fieldList['title']['name']     = 'title';
$config->testreport->dtable->fieldList['title']['title']    = $lang->testreport->title;
$config->testreport->dtable->fieldList['title']['type']     = 'title';
$config->testreport->dtable->fieldList['title']['minWidth'] = '200';
$config->testreport->dtable->fieldList['title']['fixed']    = 'left';
$config->testreport->dtable->fieldList['title']['link']     = array('module' => 'testreport', 'method' => 'view', 'params' => 'testreportID={id}');
$config->testreport->dtable->fieldList['title']['sortType'] = true;
$config->testreport->dtable->fieldList['title']['data-app'] = $app->tab;
$config->testreport->dtable->fieldList['title']['group']    = 2;

$config->testreport->dtable->fieldList['execution']['name']     = 'execution';
$config->testreport->dtable->fieldList['execution']['title']    = $lang->testreport->object;
$config->testreport->dtable->fieldList['execution']['sortType'] = true;
$config->testreport->dtable->fieldList['execution']['hint']     = true;
$config->testreport->dtable->fieldList['execution']['type']     = 'category';
$config->testreport->dtable->fieldList['execution']['width']    = '180px';
$config->testreport->dtable->fieldList['execution']['group']    = 3;

$config->testreport->dtable->fieldList['tasks']['name']  = 'taskName';
$config->testreport->dtable->fieldList['tasks']['title'] = $lang->testreport->testtask;
$config->testreport->dtable->fieldList['tasks']['type']  = 'text';
$config->testreport->dtable->fieldList['tasks']['group'] = 4;

$config->testreport->dtable->fieldList['createdBy']['name']     = 'createdBy';
$config->testreport->dtable->fieldList['createdBy']['title']    = $lang->testreport->createdBy;
$config->testreport->dtable->fieldList['createdBy']['type']     = 'user';
$config->testreport->dtable->fieldList['createdBy']['sortType'] = true;
$config->testreport->dtable->fieldList['createdBy']['align']    = 'left';

$config->testreport->dtable->fieldList['createdDate']['name']     = 'createdDate';
$config->testreport->dtable->fieldList['createdDate']['title']    = $lang->testreport->createdDate;
$config->testreport->dtable->fieldList['createdDate']['type']     = 'datetime';
$config->testreport->dtable->fieldList['createdDate']['sortType'] = true;

$config->testreport->dtable->fieldList['actions']['name']  = 'actions';
$config->testreport->dtable->fieldList['actions']['title'] = $lang->actions;
$config->testreport->dtable->fieldList['actions']['type']  = 'actions';
$config->testreport->dtable->fieldList['actions']['fixed'] = 'right';
$config->testreport->dtable->fieldList['actions']['list']  = $config->testreport->actionList;
$config->testreport->dtable->fieldList['actions']['menu']  = array('create', 'edit', 'delete');

$app->loadLang('story');
$app->loadModuleConfig('story');
$config->testreport->story = new stdclass();
$config->testreport->story->dtable = new stdclass();
$config->testreport->story->dtable->fieldList = array();
$config->testreport->story->dtable->fieldList['id']['name']  = 'id';
$config->testreport->story->dtable->fieldList['id']['title'] = $lang->idAB;
$config->testreport->story->dtable->fieldList['id']['type']  = 'id';
$config->testreport->story->dtable->fieldList['id']['sort']  = false;

$config->testreport->story->dtable->fieldList['title']      = $config->story->dtable->fieldList['title'];
$config->testreport->story->dtable->fieldList['pri']        = $config->story->dtable->fieldList['pri'];
$config->testreport->story->dtable->fieldList['openedBy']   = $config->story->dtable->fieldList['openedBy'];
$config->testreport->story->dtable->fieldList['assignedTo'] = $config->story->dtable->fieldList['assignedTo'];
$config->testreport->story->dtable->fieldList['estimate']   = $config->story->dtable->fieldList['estimate'];
$config->testreport->story->dtable->fieldList['status']     = $config->story->dtable->fieldList['status'];
$config->testreport->story->dtable->fieldList['stage']      = $config->story->dtable->fieldList['stage'];
$config->testreport->story->dtable->fieldList['pri']        = $config->story->dtable->fieldList['pri'];

$config->testreport->story->dtable->fieldList['title']['sort']      = false;
$config->testreport->story->dtable->fieldList['pri']['sort']        = false;
$config->testreport->story->dtable->fieldList['openedBy']['sort']   = false;
$config->testreport->story->dtable->fieldList['assignedTo']['sort'] = false;
$config->testreport->story->dtable->fieldList['estimate']['sort']   = false;
$config->testreport->story->dtable->fieldList['status']['sort']     = false;
$config->testreport->story->dtable->fieldList['stage']['sort']      = false;
$config->testreport->story->dtable->fieldList['pri']['sort']        = false;

$config->testreport->story->dtable->fieldList['title']['nestedToggle'] = false;
$config->testreport->story->dtable->fieldList['assignedTo']['type']    = 'user';
if($app->tab == 'qa') $config->testreport->story->dtable->fieldList['title']['data-app'] = 'product';

$app->loadLang('bug');
$app->loadModuleConfig('bug');
$config->testreport->bug = new stdclass();
$config->testreport->bug->dtable = new stdclass();
$config->testreport->bug->dtable->fieldList = array();
$config->testreport->bug->dtable->fieldList['id']['name']  = 'id';
$config->testreport->bug->dtable->fieldList['id']['title'] = $lang->idAB;
$config->testreport->bug->dtable->fieldList['id']['type']  = 'id';
$config->testreport->bug->dtable->fieldList['id']['sort']  = false;

$config->testreport->bug->dtable->fieldList['title']        = $config->bug->dtable->fieldList['title'];
$config->testreport->bug->dtable->fieldList['severity']     = $config->bug->dtable->fieldList['severity'];
$config->testreport->bug->dtable->fieldList['pri']          = $config->bug->dtable->fieldList['pri'];
$config->testreport->bug->dtable->fieldList['status']       = $config->bug->dtable->fieldList['status'];
$config->testreport->bug->dtable->fieldList['openedBy']     = $config->bug->dtable->fieldList['openedBy'];
$config->testreport->bug->dtable->fieldList['resolvedBy']   = $config->bug->dtable->fieldList['resolvedBy'];
$config->testreport->bug->dtable->fieldList['resolution']   = $config->bug->dtable->fieldList['resolution'];
$config->testreport->bug->dtable->fieldList['resolvedDate'] = $config->bug->dtable->fieldList['resolvedDate'];

$config->testreport->bug->dtable->fieldList['title']['sort']        = false;
$config->testreport->bug->dtable->fieldList['severity']['sort']     = false;
$config->testreport->bug->dtable->fieldList['pri']['sort']          = false;
$config->testreport->bug->dtable->fieldList['status']['sort']       = false;
$config->testreport->bug->dtable->fieldList['openedBy']['sort']     = false;
$config->testreport->bug->dtable->fieldList['resolvedBy']['sort']   = false;
$config->testreport->bug->dtable->fieldList['resolution']['sort']   = false;
$config->testreport->bug->dtable->fieldList['resolvedDate']['sort'] = false;

$app->loadLang('build');
$app->loadModuleConfig('build');
$config->testreport->build = new stdclass();
$config->testreport->build->dtable = new stdclass();
$config->testreport->build->dtable->fieldList = array();
$config->testreport->build->dtable->fieldList['id']['name']  = 'id';
$config->testreport->build->dtable->fieldList['id']['title'] = $lang->idAB;
$config->testreport->build->dtable->fieldList['id']['type']  = 'id';
$config->testreport->build->dtable->fieldList['id']['sort']  = false;

$config->testreport->build->dtable->fieldList['name']    = $config->build->dtable->fieldList['name'];
$config->testreport->build->dtable->fieldList['builder'] = $config->build->dtable->fieldList['builder'];
$config->testreport->build->dtable->fieldList['date']    = $config->build->dtable->fieldList['date'];

$config->testreport->build->dtable->fieldList['name']['sort']    = false;
$config->testreport->build->dtable->fieldList['builder']['sort'] = false;
$config->testreport->build->dtable->fieldList['date']['sort']    = false;

$app->loadLang('testcase');
$app->loadModuleConfig('testcase');
$config->testreport->testcase = new stdclass();
$config->testreport->testcase->dtable = new stdclass();
$config->testreport->testcase->dtable->fieldList = array();
$config->testreport->testcase->dtable->fieldList['id']['name']  = 'id';
$config->testreport->testcase->dtable->fieldList['id']['title'] = $lang->idAB;
$config->testreport->testcase->dtable->fieldList['id']['type']  = 'id';
$config->testreport->testcase->dtable->fieldList['id']['sort']  = false;

$config->testreport->testcase->dtable->fieldList['title']  = $config->testcase->dtable->fieldList['title'];
/*
  TODO【测试报告-用例标题链接-带关联版本】任务#168994
  现状：标题链接 params 只有 caseID，点开是用例最新版。
  设计（伪代码）：
    fieldList['title']['link']['params'] = 'caseID={caseID}&version={version}'; // version 来自 getTaskCases 覆盖后的测试单关联版本
  备注：
    - 必须在上一行复制 fieldList 之后再改 params，避免改到用例模块的原配置。
*/
$config->testreport->testcase->dtable->fieldList['pri']    = $config->testcase->dtable->fieldList['pri'];
$config->testreport->testcase->dtable->fieldList['status'] = $config->testcase->dtable->fieldList['status'];
$config->testreport->testcase->dtable->fieldList['type']   = $config->testcase->dtable->fieldList['type'];

$config->testreport->testcase->dtable->fieldList['title']['sort']  = false;
$config->testreport->testcase->dtable->fieldList['pri']['sort']    = false;
$config->testreport->testcase->dtable->fieldList['status']['sort'] = false;
$config->testreport->testcase->dtable->fieldList['type']['sort']   = false;

$config->testreport->testcase->dtable->fieldList['assignedTo']['title'] = $lang->testcase->assignedTo;
$config->testreport->testcase->dtable->fieldList['assignedTo']['type']  = 'user';
$config->testreport->testcase->dtable->fieldList['assignedTo']['sort']  = false;

$config->testreport->testcase->dtable->fieldList['lastRunner']    = $config->testcase->dtable->fieldList['lastRunner'];
$config->testreport->testcase->dtable->fieldList['lastRunDate']   = $config->testcase->dtable->fieldList['lastRunDate'];
$config->testreport->testcase->dtable->fieldList['lastRunResult'] = $config->testcase->dtable->fieldList['lastRunResult'];

$config->testreport->testcase->dtable->fieldList['lastRunner']['sort']    = false;
$config->testreport->testcase->dtable->fieldList['lastRunDate']['sort']   = false;
$config->testreport->testcase->dtable->fieldList['lastRunResult']['sort'] = false;

$config->testreport->testcase->dtable->fieldList['title']['nestedToggle'] = false;
