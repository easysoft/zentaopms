<?php
declare(strict_types=1);
namespace zin;
global $lang, $config;

$fields = defineFieldList('project.create', 'project');

$model       = data('model');
$hasCode     = !empty($config->setCode);
$copyProject = !empty(data('copyProjectID'));
$programID   = $copyProject ? data('copyProject.parent') : data('parentProgram.id');
$isLongTime  = $copyProject && data('copyProject.end') == LONG_TIME;
$showEndTip  = $copyProject && !$isLongTime;

$fields->field('parent')
    ->control('picker', array('className' => $copyProject ? 'has-warning' : '', 'required' => true))
    ->className($copyProject ? 'has-warning' : '')
    ->value($programID);

$fields->field('hasProduct')
    ->disabled($copyProject)
    ->control('checkBtnGroup', array('className' => $copyProject ? 'has-warning' : ''))
    ->value($copyProject ? data('copyProject.hasProduct') : '1');

if(in_array($model, array('scrum', 'kanban'))) $fields->field('name')->checkbox(array('text' => $lang->project->multiple, 'name' => 'multiple', 'checked' => $copyProject ? !empty(data('copyProject.multiple')) : true, 'disabled' => $copyProject));
$fields->field('name')
    ->className($copyProject ? 'has-warning' : '')
    ->tip($copyProject ? $lang->project->copyProject->nameTips : null)
    ->tipClass($copyProject ? 'text-warning' : null)
    ->value($copyProject ? data('copyProject.name') : '');
if($copyProject) $fields->field('multiple')->hidden(true)->value(in_array($model, array('scrum', 'kanban')) ? data('copyProject.multiple') : 'on');

if($hasCode)
{
    $fields->field('code')
        ->control('input', array('className' => $copyProject ? 'has-warning' : ''))
        ->className($copyProject ? 'has-warning' : '')
        ->tip($copyProject ? $lang->project->copyProject->codeTips : null)
        ->tipClass($copyProject ? 'text-warning' : null)
        ->value($copyProject ? data('copyProject.code') : '');
}

$fields->field('begin')
    ->tip($showEndTip ? $lang->project->copyProject->endTips : ' ')
    ->tipClass($showEndTip ? 'text-warning' : ($copyProject ? 'text-warning hidden' : 'text-warning'));
if(!$copyProject || data('copyProject.multiple') != '0') $fields->field('begin')->checkbox(array('text' => $lang->project->longTime, 'name' => 'longTime', 'checked' => $isLongTime));

$fields->field('days')
    ->control('input', array('className' => $copyProject ? 'has-warning' : ''))
    ->className($copyProject ? 'has-warning' : '')
    ->tip($copyProject ? $lang->project->copyProject->daysTips : null)
    ->hidden($isLongTime)
    ->disabled($isLongTime)
    ->value($copyProject ? data('copyProject.days') : '')
    ->tipClass($copyProject ? 'text-warning' : null);

$fields->field('productsBox')->hidden(data('copyProject') && data('copyProject.hasProduct') == 0);

$fields->field('desc')->control(array('control' => 'editor', 'templateType' => 'project'))->value(data('copyProject.desc'));
$fields->field('PM')->value(data('copyProject.PM'));
$fields->field('budget')->value(data('copyProject.budget'));

$fields->field('budget')->foldable();

$fields->field('acl')
       ->foldable()
       ->control(array('control' => 'aclBox', 'aclItems' => !empty($programID) ? $lang->project->subAclList : $lang->project->aclList, 'aclValue' => $copyProject ? data('copyProject.acl') : 'open', 'whitelistLabel' => $lang->project->whitelist, 'userValue' => data('copyProjectID') ? data('copyProject.whitelist') : ''));

$fields->field('auth')->foldable()->value($copyProject ? data('copyProject.auth') : 'extend');

$storyType = in_array($model, array('waterfall', 'waterfallplus', 'ipd')) ? 'story,requirement' : 'story';
if($copyProject) $storyType = data('copyProject.storyType');
$fields->field('taskDateLimit')->width('full')->foldable()->value($copyProject ? data('copyProject.taskDateLimit') : 'auto');
$fields->field('storyType')->width('full')->foldable()->value($storyType);

/* 不启用迭代的项目支持设置团队成员，字段放在项目描述上方。 */
$showTeam     = in_array($model, array('scrum', 'kanban'));       // 仅 scrum/kanban 可以关闭迭代
$isNoMultiple = $copyProject ? (data('copyProject.multiple') == '0') : false;

if($showTeam)
{
    $fields->field('teamName')
        ->label($lang->project->teamName)
        ->name('team')
        ->control('input')
        ->value($copyProject ? data('copyProject.team') : '')
        ->checkbox(array('text' => $lang->project->copyTeam, 'id' => 'copyTeam'))
        ->hidden(!$isNoMultiple);

    $fields->field('teams')
        ->label($lang->project->copyTeam)
        ->name('teams')
        ->items(data('teams'))
        ->hidden(true);

    $fields->field('teamMembers')
        ->width('full')
        ->label($lang->project->teamMembers)
        ->name('teamMembers[]')
        ->items(data('users'))
        ->multiple()
        ->hidden(!$isNoMultiple);

    $fields->moveBefore('teamName,teams,teamMembers', 'desc');
}
