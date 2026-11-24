<?php
$config->search = new stdclass();
$config->search->groupItems = 3;

$config->search->dynamic['$lastMonth'] = '$lastMonth';
$config->search->dynamic['$thisMonth'] = '$thisMonth';
$config->search->dynamic['$lastWeek']  = '$lastWeek';
$config->search->dynamic['$thisWeek']  = '$thisWeek';
$config->search->dynamic['$yesterday'] = '$yesterday';
$config->search->dynamic['$today']     = '$today';

$config->search->buildAction = ',created,opened,changed,edited,deleted,undeleted,erased,';

$config->search->fields = new stdclass();
$config->search->fields->bug = new stdclass();
$config->search->fields->bug->id         = 'id';
$config->search->fields->bug->title      = 'title';
$config->search->fields->bug->content    = 'steps,keywords,resolvedBuild';
$config->search->fields->bug->createdDate  = 'createdDate';
$config->search->fields->bug->editedDate = 'editedDate';

$config->search->fields->build = new stdclass();
$config->search->fields->build->id         = 'id';
$config->search->fields->build->title      = 'name';
$config->search->fields->build->content    = 'desc,filePath,scmPath';
$config->search->fields->build->createdDate  = 'date';
$config->search->fields->build->editedDate = 'date';

$config->search->fields->case = new stdclass();
$config->search->fields->case->id         = 'id';
$config->search->fields->case->title      = 'title';
$config->search->fields->case->content    = 'precondition,desc,expect';
$config->search->fields->case->createdDate  = 'createdDate';
$config->search->fields->case->editedDate = 'editedDate';

$config->search->fields->doc = new stdclass();
$config->search->fields->doc->id         = 'id';
$config->search->fields->doc->title      = 'title';
$config->search->fields->doc->content    = 'digest,keywords,content';
$config->search->fields->doc->createdDate  = 'createdDate';
$config->search->fields->doc->editedDate = 'editedDate';

$config->search->fields->product = new stdclass();
$config->search->fields->product->id         = 'id';
$config->search->fields->product->title      = 'name';
$config->search->fields->product->content    = 'code,desc';
$config->search->fields->product->createdDate  = 'createdDate';
$config->search->fields->product->editedDate = 'editedDate';

$config->search->fields->productplan = new stdclass();
$config->search->fields->productplan->id         = 'id';
$config->search->fields->productplan->title      = 'title';
$config->search->fields->productplan->content    = 'desc';
$config->search->fields->productplan->createdDate  = 'createdDate';
$config->search->fields->productplan->editedDate = 'editedDate';

$config->search->fields->project = new stdclass();
$config->search->fields->project->id         = 'id';
$config->search->fields->project->title      = 'name';
$config->search->fields->project->content    = 'code,desc';
$config->search->fields->project->createdDate  = 'createdDate';
$config->search->fields->project->editedDate = 'editedDate';

$config->search->fields->release = new stdclass();
$config->search->fields->release->id         = 'id';
$config->search->fields->release->title      = 'name';
$config->search->fields->release->content    = 'desc';
$config->search->fields->release->createdDate  = 'createdDate';
$config->search->fields->release->editedDate = 'editedDate';

$config->search->fields->story = new stdclass();
$config->search->fields->story->id         = 'id';
$config->search->fields->story->title      = 'title';
$config->search->fields->story->content    = 'keywords,spec,verify';
$config->search->fields->story->createdDate  = 'createdDate';
$config->search->fields->story->editedDate = 'editedDate';

$config->search->fields->requirement = new stdclass();
$config->search->fields->requirement->id         = 'id';
$config->search->fields->requirement->title      = 'title';
$config->search->fields->requirement->content    = 'keywords,spec,verify';
$config->search->fields->requirement->createdDate  = 'createdDate';
$config->search->fields->requirement->editedDate = 'editedDate';

$config->search->fields->epic = new stdclass();
$config->search->fields->epic->id         = 'id';
$config->search->fields->epic->title      = 'title';
$config->search->fields->epic->content    = 'keywords,spec,verify';
$config->search->fields->epic->createdDate  = 'createdDate';
$config->search->fields->epic->editedDate = 'editedDate';

$config->search->fields->task = new stdclass();
$config->search->fields->task->id         = 'id';
$config->search->fields->task->title      = 'name';
$config->search->fields->task->content    = 'desc';
$config->search->fields->task->createdDate  = 'createdDate';
$config->search->fields->task->editedDate = 'editedDate';

$config->search->fields->testtask = new stdclass();
$config->search->fields->testtask->id         = 'id';
$config->search->fields->testtask->title      = 'name';
$config->search->fields->testtask->content    = 'desc,report';
$config->search->fields->testtask->createdDate  = 'createdDate';
$config->search->fields->testtask->editedDate = 'editedDate';

$config->search->fields->todo = new stdclass();
$config->search->fields->todo->id         = 'id';
$config->search->fields->todo->title      = 'name';
$config->search->fields->todo->content    = 'desc';
$config->search->fields->todo->createdDate  = 'date';
$config->search->fields->todo->editedDate = 'editedDate';

if($config->edition != 'open')
{
    $config->search->fields->effort = new stdclass();
    $config->search->fields->effort->id         = 'id';
    $config->search->fields->effort->title      = 'work';
    $config->search->fields->effort->content    = '';
    $config->search->fields->effort->createdDate  = 'date';
    $config->search->fields->effort->editedDate = 'date';
}

$config->search->fields->testsuite = new stdclass();
$config->search->fields->testsuite->id         = 'id';
$config->search->fields->testsuite->title      = 'name';
$config->search->fields->testsuite->content    = 'desc';
$config->search->fields->testsuite->createdDate  = 'createdDate';
$config->search->fields->testsuite->editedDate = 'editedDate';

$config->search->fields->caselib = new stdclass();
$config->search->fields->caselib->id         = 'id';
$config->search->fields->caselib->title      = 'name';
$config->search->fields->caselib->content    = 'desc';
$config->search->fields->caselib->createdDate  = 'createdDate';
$config->search->fields->caselib->editedDate = 'editedDate';

$config->search->fields->testreport = new stdclass();
$config->search->fields->testreport->id         = 'id';
$config->search->fields->testreport->title      = 'title';
$config->search->fields->testreport->content    = 'report';
$config->search->fields->testreport->createdDate  = 'createdDate';
$config->search->fields->testreport->editedDate = 'createdDate';

$config->search->fields->program = new stdclass();
$config->search->fields->program->id         = 'id';
$config->search->fields->program->title      = 'name';
$config->search->fields->program->content    = 'code,desc';
$config->search->fields->program->createdDate  = 'createdDate';
$config->search->fields->program->editedDate = 'editedDate';

$config->search->fields->execution = new stdclass();
$config->search->fields->execution->id         = 'id';
$config->search->fields->execution->title      = 'name';
$config->search->fields->execution->content    = 'code,desc';
$config->search->fields->execution->createdDate  = 'createdDate';
$config->search->fields->execution->editedDate = 'editedDate';

$config->search->fields->aiapp = new stdclass();
$config->search->fields->aiapp->id         = 'id';
$config->search->fields->aiapp->title      = 'name';
$config->search->fields->aiapp->content    = 'desc';
$config->search->fields->aiapp->createdDate  = 'createdDate';
$config->search->fields->aiapp->editedDate = 'editedDate';

$config->search->fields->board = new stdclass();
$config->search->fields->board->id         = 'id';
$config->search->fields->board->title      = 'name';
$config->search->fields->board->content    = 'lib,status,createdBy,owner,collaborator,players';
$config->search->fields->board->createdDate  = 'createdDate';
$config->search->fields->board->editedDate = 'editedDate';

$config->search->fields->file = new stdclass();
$config->search->fields->file->id         = 'id';
$config->search->fields->file->title      = 'title';
$config->search->fields->file->content    = '';
$config->search->fields->file->createdDate  = 'createdDate';
$config->search->fields->file->editedDate = 'createdDate';

/* Set the recPerPage of search. */
$config->search->recPerPage = 10;

/* Set the length of summary of search results. */
$config->search->summaryLength = 120;
$config->search->maxFileSize   = 1024;

$config->search->oldQuery = array('workFeedback', 'workTicket', 'traincourse', 'trainplan', 'domain', 'demandpool', 'demand', 'charter');

if($config->vision == 'rnd')
{
    $config->search->searchObject = array('trash', 'productlibDoc', 'productapiDoc', 'projectlibDoc', 'projectapiDoc');
}
else
{
    $config->search->searchObject = array('trash');
}

if(!helper::hasFeature('program'))   unset($config->search->fields->program);
if(!helper::hasFeature('AI'))        unset($config->search->fields->aiapp);
if(!helper::hasFeature('testsuite')) unset($config->search->fields->testsuite);
if(!helper::hasFeature('caselib'))   unset($config->search->fields->caselib);

$config->search->controlProps = array();
$config->search->controlProps['executionCase']['lastRunResult'] = (object)array('emptyValue' => '');
$config->search->controlProps['testtask']['lastRunResult']      = (object)array('emptyValue' => '');
$config->search->controlProps['testcase']['lastRunResult']      = (object)array('emptyValue' => '');
