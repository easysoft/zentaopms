<?php
declare(strict_types=1);
/**
 * The create view file of task module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Tian Shujie<tianshujie@easycorp.ltd>
 * @package     task
 * @link        https://www.zentao.net
 */

namespace zin;

jsVar('window.executionID', $execution->id);
jsVar('vision', $config->vision);
jsVar('window.lifetime', $execution->lifetime);
jsVar('window.attribute', $execution->attribute);
jsVar('window.lifetimeList', $lifetimeList);
jsVar('window.attributeList', $attributeList);
jsVar('teamMemberError', $lang->task->error->teamMember);
jsVar('requiredFields', $config->task->create->requiredFields);
jsVar('estimateNotEmpty', sprintf($lang->error->gt, $lang->task->estimateAB, '0'));
jsVar('taskID', $taskID ?? 0);
jsVar('toTaskList', !empty($task->id));
jsVar('showFields', $showFields);
jsVar('canViewStory', common::hasPriv('execution', 'storyView'));
jsVar('ignoreLang', $lang->project->ignore);
jsVar('assignedToOptions', $assignedToOptions);
jsVar('taskDateLimit', $project->taskDateLimit);

if(!empty($task->team))
{
    foreach($task->team as $member)
    {
        $member->team         = $member->account;
        $member->teamEstimate = (float)$member->estimate;
    }
}

$isEn = $app->getClientLang() == 'en';

$fields = useFields('task.create');
$fields->autoLoad('execution', 'execution,type,name,parent,assignedTo,region,lane,module,story,datePlan,pri,estimate,desc,files,mailto,keywords,after,testStoryBox');

$fields->orders('type,testStoryBox', 'type,testStoryBox,parent,assignedTo', 'desc,module,story');
$fields->fullModeOrders('type,module,story,testStoryBox', 'desc,files,mailto,keywords');
if($execution->type == 'kanban' || empty(data('execution.multiple')))
{
    $fields->orders('desc,module,story', 'type,parent,assignedTo,testStoryBox,region,lane');
    $fields->fullModeOrders('name,assignedTo', 'type,module,story,testStoryBox', 'desc,files,mailto,keywords');
    if(empty($features['story'])) $fields->fullModeOrders('type,module,story', 'name,assignedTo', 'desc,files,mailto,keywords');
}

if(empty($features['story']) && $execution->type != 'kanban' && !empty(data('execution.multiple')))
{
    $fields->fullModeOrders('type,module,story,testStoryBox,parent,assignedTo', 'desc,files,mailto,keywords');
}
if($execution->lifetime == 'ops') $fields->fullModeOrders('type,module,story,testStoryBox,parent,name,assignedTo', 'desc,files,mailto,keywords');

formGridPanel
(
    set::title($lang->task->create),
    set::fields($fields),
    set::loadUrl($loadUrl),
    set::formGrid(['$options' => jsRaw('window.setFormGridOptions')]),
    /*
     * TODO【创建表单缓存来源-任务创建页声明】
     * 改动：仅在 rawMethod 为 create 时给 autoSave 增加 sourceBinding=true。
     * 逻辑：嵌套团队表单保持 autoSave(false)，复制页继续使用 objectID。
     * 影响：任务创建页与复制页；批量创建页不涉及。
     */
    set::autoSave
    (
        array
        (
            'extraFields' => array
            (
                'team',
                'teamEstimate',
                'testStory',
                'testPri',
                'testEstStarted',
                'testDeadline',
                'testAssignedTo',
                'testEstimate'
            )
        )
    ),
    on::change('[name=module]', 'loadExecutionStories'),
    on::change('[name=story]', 'setStoryRelated'),
    on::change('[name=type]', 'typeChange'),
    on::change('[name=region]', 'loadLanes'),
    on::change('[name=multiple]', 'toggleTeam'),
    on::change('[name=parent]', 'getParentEstStartedAndDeadline'),
    on::change('[name=selectTestStory]', 'toggleSelectTestStory'),
    on::change('.team-member [name^=team]', 'changeTeamMember'),
    on::change('[name=execution]', 'loadAll'),
    on::change('[name=estStarted]', 'checkEstStartedAndDeadline'),
    on::change('[name=deadline]', 'checkEstStartedAndDeadline'),
    on::click('[name=isShowAllModule]', 'showAllModule'),
    on::click('[name=copyButton]', 'copyStoryTitle'),
    on::click('.assignedToList .picker-multi-selection', 'removeTeamMember'),
    on::click('#teamTable .team-saveBtn', 'checkTeamMember'),
    on::keyup('[name=name]', 'saveTaskName'),
    on::keyup('[name=estimate]', 'saveTaskEstimate'),
    modal
    (
        setID('modalTeam'),
        set::title($lang->task->addMember),
        div
        (
            setClass('flex items-center w-96 mb-4'),
            span(setClass('mr-4 ' . ($isEn ? 'w-20' : 'w-16')), $lang->task->mode),
            picker
            (
                set::name("mode"),
                !empty($task->mode) ? set::value($task->mode) : set::value("linear"),
                set::items($lang->task->modeList),
                set::required(true)
            )
        ),
        formBatch
        (
            set::autoSave(false),
            set::tagName('div'),
            setID('teamTable'),
            set::mode(!empty($task->team) ? 'edit' : 'add'),
            !empty($task->team) ? set::data(array_values($task->team)) : null,
            set::sortable(true),
            set::size('sm'),
            set::minRows(3),
            set::onRenderRow(jsRaw('renderRowData')),
            formBatchItem
            (
                set::name('id'),
                set::width('32px'),
                set::control('index')
            ),
            formBatchItem
            (
                set::name('team'),
                set::label($lang->task->teamMember),
                set::width('240px'),
                set::control(array('control' => 'taskAssignedTo', 'manageLink' => ($manageLink ? $manageLink : ''))),
                set::items($members)
            ),
            formBatchItem
            (
                set::name('estimateBox'),
                set::label($lang->task->estimateAB),
                set::width('135px'),
                set::control('inputGroup'),
                set::required(true),
                effortInput(set::name("teamEstimate"))
            ),
            set::actions(array(array('text' => $lang->save, 'class' => 'primary team-saveBtn')))
        )
    )
);
