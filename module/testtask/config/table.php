<?php
global $lang, $app;
$app->loadLang('testcase');
$app->loadModuleConfig('testcase');

$config->testtask->dtable = new stdclass();
$config->testtask->dtable->fieldList['id']['name']  = 'id';
$config->testtask->dtable->fieldList['id']['title'] = $lang->idAB;
$config->testtask->dtable->fieldList['id']['type']  = 'id';
$config->testtask->dtable->fieldList['id']['show']  = true;

$config->testtask->dtable->fieldList['name']['name']  = 'name';
$config->testtask->dtable->fieldList['name']['title'] = $lang->testtask->name;
$config->testtask->dtable->fieldList['name']['type']  = 'title';
$config->testtask->dtable->fieldList['name']['link']  = array('module' => 'testtask', 'method' => 'cases', 'params' => 'taskID={id}');
$config->testtask->dtable->fieldList['name']['fixed'] = 'left';
$config->testtask->dtable->fieldList['name']['show']  = true;

$config->testtask->dtable->fieldList['pri']['name']  = 'pri';
$config->testtask->dtable->fieldList['pri']['title'] = $lang->priAB;
$config->testtask->dtable->fieldList['pri']['type']  = 'pri';
$config->testtask->dtable->fieldList['pri']['show']  = true;

$config->testtask->dtable->fieldList['type']['name']  = 'type';
$config->testtask->dtable->fieldList['type']['title'] = $lang->testtask->type;
$config->testtask->dtable->fieldList['type']['type']  = 'category';
$config->testtask->dtable->fieldList['type']['map']   = $lang->testtask->typeList;
$config->testtask->dtable->fieldList['type']['show']  = true;

$config->testtask->dtable->fieldList['productName']['name']  = 'productName';
$config->testtask->dtable->fieldList['productName']['title'] = $lang->testtask->product;
$config->testtask->dtable->fieldList['productName']['type']  = 'text';
$config->testtask->dtable->fieldList['productName']['group'] = 'text';
$config->testtask->dtable->fieldList['productName']['show']  = true;

$config->testtask->dtable->fieldList['buildName']['name']     = 'buildName';
$config->testtask->dtable->fieldList['buildName']['title']    = $lang->testtask->build;
$config->testtask->dtable->fieldList['buildName']['type']     = 'text';
$config->testtask->dtable->fieldList['buildName']['link']     = array('module' => 'build', 'method' => 'view', 'params' => 'buildID={build}');
$config->testtask->dtable->fieldList['buildName']['data-app'] = 'project';
$config->testtask->dtable->fieldList['buildName']['group']    = 'text';
$config->testtask->dtable->fieldList['buildName']['show']     = true;

$config->testtask->dtable->fieldList['executionName']['name']  = 'executionName';
$config->testtask->dtable->fieldList['executionName']['title'] = $lang->testtask->execution;
$config->testtask->dtable->fieldList['executionName']['type']  = 'text';
$config->testtask->dtable->fieldList['executionName']['group'] = 'text';
$config->testtask->dtable->fieldList['executionName']['show']  = true;

$config->testtask->dtable->fieldList['owner']['name']    = 'owner';
$config->testtask->dtable->fieldList['owner']['title']   = $lang->testtask->owner;
$config->testtask->dtable->fieldList['owner']['type']    = 'user';
$config->testtask->dtable->fieldList['owner']['group']   = 'user';
$config->testtask->dtable->fieldList['owner']['show']    = true;

$config->testtask->dtable->fieldList['members']['name']  = 'members';
$config->testtask->dtable->fieldList['members']['title'] = $lang->testtask->members;
$config->testtask->dtable->fieldList['members']['type']  = 'text';
$config->testtask->dtable->fieldList['members']['group'] = 'user';
$config->testtask->dtable->fieldList['members']['show']  = true;

$config->testtask->dtable->fieldList['begin']['name']  = 'begin';
$config->testtask->dtable->fieldList['begin']['title'] = $lang->testtask->begin;
$config->testtask->dtable->fieldList['begin']['type']  = 'date';
$config->testtask->dtable->fieldList['begin']['group'] = 'user';
$config->testtask->dtable->fieldList['begin']['show']  = true;

$config->testtask->dtable->fieldList['end']['name']  = 'end';
$config->testtask->dtable->fieldList['end']['title'] = $lang->testtask->end;
$config->testtask->dtable->fieldList['end']['type']  = 'date';
$config->testtask->dtable->fieldList['end']['group'] = 'user';
$config->testtask->dtable->fieldList['end']['show']  = true;

$config->testtask->dtable->fieldList['realBegan']['name']  = 'realBegan';
$config->testtask->dtable->fieldList['realBegan']['title'] = $lang->testtask->realBegan;
$config->testtask->dtable->fieldList['realBegan']['type']  = 'date';
$config->testtask->dtable->fieldList['realBegan']['group'] = 'user';
$config->testtask->dtable->fieldList['realBegan']['show']  = true;

$config->testtask->dtable->fieldList['realFinishedDate']['name']  = 'realFinishedDate';
$config->testtask->dtable->fieldList['realFinishedDate']['title'] = $lang->testtask->realFinishedDate;
$config->testtask->dtable->fieldList['realFinishedDate']['type']  = 'date';
$config->testtask->dtable->fieldList['realFinishedDate']['group'] = 'user';
$config->testtask->dtable->fieldList['realFinishedDate']['show']  = true;

$config->testtask->dtable->fieldList['status']['name']      = 'status';
$config->testtask->dtable->fieldList['status']['title']     = $lang->testtask->status;
$config->testtask->dtable->fieldList['status']['type']      = 'status';
$config->testtask->dtable->fieldList['status']['statusMap'] = $lang->testtask->statusList;
$config->testtask->dtable->fieldList['status']['group']     = 'status';

$config->testtask->dtable->fieldList['actions']['name']     = 'actions';
$config->testtask->dtable->fieldList['actions']['title']    = $lang->actions;
$config->testtask->dtable->fieldList['actions']['type']     = 'actions';
$config->testtask->dtable->fieldList['actions']['sortType'] = false;
$config->testtask->dtable->fieldList['actions']['width']    = '120px';
$config->testtask->dtable->fieldList['actions']['list']     = $config->testtask->actionList;
$config->testtask->dtable->fieldList['actions']['menu']     = array(array('start', 'other' => array('activate', 'close')), 'cases', 'linkCase', 'report', 'view', 'edit', 'delete');

$config->testtask->cases->dtable = new stdclass();

foreach($config->testcase->dtable->fieldList as $field => $setting)
{
    if($field == 'actions') continue;

    $config->testtask->cases->dtable->fieldList[$field] = $setting;

    if($field == 'title') $config->testtask->cases->dtable->fieldList[$field]['nestedToggle'] = false;
    if($field == 'story') $config->testtask->cases->dtable->fieldList[$field]['name']         = 'storyTitle';

    if($field == 'keywords')
    {
        $config->testtask->cases->dtable->fieldList['assignedTo']['title']      = $lang->testcase->assignedTo;
        $config->testtask->cases->dtable->fieldList['assignedTo']['type']       = 'assign';
        $config->testtask->cases->dtable->fieldList['assignedTo']['assignLink'] = array('module' => 'testtask', 'method' => 'assignCase', 'params' => 'runID={id}');
        $config->testtask->cases->dtable->fieldList['assignedTo']['show']       = true;
        $config->testtask->cases->dtable->fieldList['assignedTo']['group']      = 99; // Set a different group between testcase.
    }
}

$config->testtask->cases->dtable->fieldList['actions']['name']  = 'actions';
$config->testtask->cases->dtable->fieldList['actions']['title'] = $lang->actions;
$config->testtask->cases->dtable->fieldList['actions']['type']  = 'actions';
$config->testtask->cases->dtable->fieldList['actions']['width'] = 'auto';
$config->testtask->cases->dtable->fieldList['actions']['list']  = $config->testtask->cases->actionList;
$config->testtask->cases->dtable->fieldList['actions']['menu']  = array(array('confirmChange'), array('createBug', 'runCase', 'results', 'unlinkCase'));

$config->testtask->groupCase = new stdclass();
$config->testtask->groupCase->dtable = new stdclass();
$config->testtask->groupCase->dtable->fieldList = $config->testcase->group->dtable->fieldList;
foreach($config->testtask->groupCase->dtable->fieldList as $field => $setting) $config->testtask->groupCase->dtable->fieldList[$field]['show'] = true;

/* 复用测试单用例列表的列定义，保证分组视图自定义列的可选字段与用例列表一致。*/
/* Reuse the testtask case list columns so the group view offers the same customizable fields. */
$groupActions = $config->testtask->groupCase->dtable->fieldList['actions'];
unset($config->testtask->groupCase->dtable->fieldList['actions']);
foreach($config->testtask->cases->dtable->fieldList as $field => $setting)
{
    if($field == 'story' || isset($config->testtask->groupCase->dtable->fieldList[$field])) continue;

    $setting['show'] = false;
    $config->testtask->groupCase->dtable->fieldList[$field] = $setting;
}
$config->testtask->groupCase->dtable->fieldList['actions'] = $groupActions;

$config->testtask->groupCase->actionList = $config->testcase->actionList;
$config->testtask->groupCase->actionList['runCase']['url']             = array('module' => 'testtask', 'method' => 'runCase', 'params' => 'runID={id}&caseID={case}&version={version}');
$config->testtask->groupCase->actionList['edit']['url']                = array('module' => 'testcase', 'method' => 'edit', 'params' => 'caseID={case}&comment=false&executionID={execution}');
$config->testtask->groupCase->actionList['unlinkCase']['url']          = array('module' => 'testtask', 'method' => 'unlinkCase', 'params' => 'caseID={id}');
$config->testtask->groupCase->actionList['unlinkCase']['class']        = 'ajax-submit';
$config->testtask->groupCase->actionList['unlinkCase']['data-confirm'] = $lang->testtask->confirmUnlinkCase;

$config->testtask->groupCase->dtable->fieldList['actions']['list']         = $config->testtask->groupCase->actionList;
$config->testtask->groupCase->dtable->fieldList['id']['name']              = 'id';
$config->testtask->groupCase->dtable->fieldList['actions']['menu']         = array('runCase', 'edit', 'unlinkCase');
$config->testtask->groupCase->dtable->fieldList['title']['link']['params'] = 'caseID={case}';
$config->testtask->groupCase->dtable->fieldList['bugs']['link']['params']  = 'runID={id}&caseID={case}';

$config->testtask->linkcase = new stdclass();
$config->testtask->linkcase->dtable = new stdclass();
$config->testtask->linkcase->dtable->fieldList['id']         = $config->testcase->dtable->fieldList['id'];
$config->testtask->linkcase->dtable->fieldList['id']['name'] = 'id';

$config->testtask->linkcase->dtable->fieldList['title']  = $config->testcase->dtable->fieldList['title'];
$config->testtask->linkcase->dtable->fieldList['title']['link'] = array('module' => 'testcase', 'method' => 'view', 'params' => "caseID={id}");

$config->testtask->linkcase->dtable->fieldList['pri'] = $config->testcase->dtable->fieldList['pri'];
$config->testtask->linkcase->dtable->fieldList['pri']['priList'] = $lang->testcase->priList;

$config->testtask->linkcase->dtable->fieldList['type']   = $config->testcase->dtable->fieldList['type'];
$config->testtask->linkcase->dtable->fieldList['status'] = $config->testcase->dtable->fieldList['status'];

$config->testtask->linkcase->dtable->fieldList['version']['name']    = 'version';
$config->testtask->linkcase->dtable->fieldList['version']['title']   = $lang->testcase->version;
$config->testtask->linkcase->dtable->fieldList['version']['type']    = 'control';
$config->testtask->linkcase->dtable->fieldList['version']['control'] = 'picker';
$config->testtask->linkcase->dtable->fieldList['version']['group']   = 'version';

$config->testtask->linkcase->dtable->fieldList['createdBy']      = $config->testcase->dtable->fieldList['createdBy'];
$config->testtask->linkcase->dtable->fieldList['lastRunner']    = $config->testcase->dtable->fieldList['lastRunner'];
$config->testtask->linkcase->dtable->fieldList['lastRunDate']   = $config->testcase->dtable->fieldList['lastRunDate'];
$config->testtask->linkcase->dtable->fieldList['lastRunResult'] = $config->testcase->dtable->fieldList['lastRunResult'];
unset($config->testtask->linkcase->dtable->fieldList['title']['nestedToggle']);

$config->testtask->browseUnits = new stdclass();
$config->testtask->browseUnits->dtable = new stdclass();
$config->testtask->browseUnits->dtable->fieldList['id']    = $config->testtask->dtable->fieldList['id'];

$config->testtask->browseUnits->dtable->fieldList['name'] = $config->testtask->dtable->fieldList['name'];
$config->testtask->browseUnits->dtable->fieldList['name']['title'] = $lang->testtask->unitName;
$config->testtask->browseUnits->dtable->fieldList['name']['link']  = array('module' => 'testtask', 'method' => 'unitCases', 'params' => 'taskID={id}');

$config->testtask->browseUnits->dtable->fieldList['executionName'] = $config->testtask->dtable->fieldList['executionName'];
$config->testtask->browseUnits->dtable->fieldList['buildName']     = $config->testtask->dtable->fieldList['buildName'];

$config->testtask->browseUnits->dtable->fieldList['owner'] = $config->testtask->dtable->fieldList['owner'];
$config->testtask->browseUnits->dtable->fieldList['begin']['name']  = 'begin';
$config->testtask->browseUnits->dtable->fieldList['begin']['title'] = $lang->testtask->execTime;
$config->testtask->browseUnits->dtable->fieldList['begin']['type']  = 'datetime';
$config->testtask->browseUnits->dtable->fieldList['begin']['group'] = 'user';

$config->testtask->browseUnits->dtable->fieldList['caseCount']['name']     = 'caseCount';
$config->testtask->browseUnits->dtable->fieldList['caseCount']['title']    = $lang->testtask->caseCount;
$config->testtask->browseUnits->dtable->fieldList['caseCount']['type']     = 'number';
$config->testtask->browseUnits->dtable->fieldList['caseCount']['group']    = 'number';
$config->testtask->browseUnits->dtable->fieldList['caseCount']['sortType'] = false;

$config->testtask->browseUnits->dtable->fieldList['passCount']['name']     = 'passCount';
$config->testtask->browseUnits->dtable->fieldList['passCount']['title']    = $lang->testtask->passCount;
$config->testtask->browseUnits->dtable->fieldList['passCount']['type']     = 'number';
$config->testtask->browseUnits->dtable->fieldList['passCount']['group']    = 'number';
$config->testtask->browseUnits->dtable->fieldList['passCount']['sortType'] = false;

$config->testtask->browseUnits->dtable->fieldList['failCount']['name']     = 'failCount';
$config->testtask->browseUnits->dtable->fieldList['failCount']['title']    = $lang->testtask->failCount;
$config->testtask->browseUnits->dtable->fieldList['failCount']['type']     = 'number';
$config->testtask->browseUnits->dtable->fieldList['failCount']['group']    = 'number';
$config->testtask->browseUnits->dtable->fieldList['failCount']['sortType'] = false;

$config->testtask->browseUnits->dtable->fieldList['actions']['name']     = 'actions';
$config->testtask->browseUnits->dtable->fieldList['actions']['title']    = $lang->actions;
$config->testtask->browseUnits->dtable->fieldList['actions']['type']     = 'actions';
$config->testtask->browseUnits->dtable->fieldList['actions']['sortType'] = false;
$config->testtask->browseUnits->dtable->fieldList['actions']['list']     = $config->testtask->actionList;
$config->testtask->browseUnits->dtable->fieldList['actions']['menu']     = array('unitCases', 'edit', 'delete');

$config->testtask->unitgroup = new stdclass();
$config->testtask->unitgroup->dtable = new stdclass();
$config->testtask->unitgroup->dtable->fieldList['suiteTitle']['title']    = $lang->testcase->suite;
$config->testtask->unitgroup->dtable->fieldList['suiteTitle']['width']    = 'auto';
$config->testtask->unitgroup->dtable->fieldList['suiteTitle']['type']     = 'title';
$config->testtask->unitgroup->dtable->fieldList['suiteTitle']['fixed']    = false;
$config->testtask->unitgroup->dtable->fieldList['suiteTitle']['sortType'] = true;
$config->testtask->unitgroup->dtable->fieldList['suiteTitle']['group']    = 'story';

$config->testtask->unitgroup->dtable->fieldList['id'] = $config->testcase->dtable->fieldList['id'];
$config->testtask->unitgroup->dtable->fieldList['id']['type']  = 'id';
$config->testtask->unitgroup->dtable->fieldList['id']['fixed'] = false;

$config->testtask->unitgroup->dtable->fieldList['title']  = $config->testcase->dtable->fieldList['title'];
$config->testtask->unitgroup->dtable->fieldList['title']['width']        = 'auto';
$config->testtask->unitgroup->dtable->fieldList['title']['nestedToggle'] = false;
$config->testtask->unitgroup->dtable->fieldList['title']['fixed']        = false;

$config->testtask->unitgroup->dtable->fieldList['pri']           = $config->testcase->dtable->fieldList['pri'];
$config->testtask->unitgroup->dtable->fieldList['lastRunResult'] = $config->testcase->dtable->fieldList['lastRunResult'];
$config->testtask->unitgroup->dtable->fieldList['type']          = $config->testcase->dtable->fieldList['type'];
$config->testtask->unitgroup->dtable->fieldList['bugs']          = $config->testcase->dtable->fieldList['bugs'];
$config->testtask->unitgroup->dtable->fieldList['results']       = $config->testcase->dtable->fieldList['results'];
$config->testtask->unitgroup->dtable->fieldList['stepNumber']    = $config->testcase->dtable->fieldList['stepNumber'];
$config->testtask->unitgroup->dtable->fieldList['lastRunner']    = $config->testcase->dtable->fieldList['lastRunner'];
$config->testtask->unitgroup->dtable->fieldList['lastRunDate']   = $config->testcase->dtable->fieldList['lastRunDate'];
$config->testtask->unitgroup->dtable->fieldList['actions']       = $config->testcase->dtable->fieldList['actions'];
$config->testtask->unitgroup->dtable->fieldList['actions']['fixed'] = false;
$config->testtask->unitgroup->dtable->fieldList['actions']['menu']  = array('runResult');
