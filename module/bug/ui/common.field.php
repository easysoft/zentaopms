<?php
namespace zin;
global $lang;

$fields = defineFieldList('bug');

$bugProductID = data('bug.productID');
$products     = data('products');
$showBranch   = data('product.type') !== 'normal' && $bugProductID && is_array($products) && isset($products[$bugProductID]);

$fields->field('product')
    ->control('inputGroup')
    ->required(true)
    ->items(false)
    ->itemBegin('product')->control('picker')->required(true)->items(data('products'))->value(data('bug.productID'))->itemEnd()
    ->item($showBranch ? field('branch')->control('picker')->required(true)->boxClass('flex-none')->width('100px')->name('branch')->items(data('branches'))->value(data('bug.branch')) : null);

$fields->field('module')
    ->control(array('control' => 'modulePicker', 'required' => true, 'manageLink' => createLink('tree', 'browse', 'rootID=' . data('bug.productID') . '&view=bug&currentModuleID=0&branch=' . data('bug.branch'))))
    ->items(data('moduleOptionMenu'))
    ->value(data('bug.moduleID'));

$fields->field('deadline')
    ->control('datePicker');

$fields->field('project')
    ->control(array('control' => 'picker', 'required' => !empty(data('product.shadow'))))
    ->items(data('projects'))
    ->value(data('projectID'));

$fields->field('execution')
    ->id('executionBox')
    ->control('picker')
    ->items(data('executions'))
    ->value(data('executionID'));

$fields->field('openedBuild')
    ->checkbox(array('text' => $lang->bug->allBugs, 'name' => 'allBuilds', 'id' => 'allBuilds', 'checked' => data('allBuilds') ? true : false))
    ->control('inputGroup')
    ->itemBegin('openedBuild[]')->control('picker')->items(data('builds'))->value(data('bug.buildID'))->multiple()->menu(array('checkbox' => true))->itemEnd();

$fields->field('assignedTo')
    ->checkbox(array('text' => $lang->bug->loadAll, 'name' => 'allUsers', 'checked' => data('allUsers') ? true : false))
    ->control('inputGroup')
    ->itemBegin('assignedTo')->control('picker')->items(data('productMembers'))->value(data('bug.assignedTo'))->itemEnd();

if(data('executionType') && data('executionType') == 'kanban')
{
    $fields->field('region')
        ->label($lang->kanbancard->region)
        ->control('picker')
        ->required(true)
        ->items(data('regionPairs'))
        ->value(data('regionID'));

    $fields->field('lane')
        ->label($lang->kanbancard->lane)
        ->control('picker')
        ->required(true)
        ->items(data('lanePairs'))
        ->value(data('laneID'));
}

$fields->field('title')->control('colorInput', array('colorValue' => data('bug.color')));

$fields->field('type')
    ->width('1/6')
    ->control('picker')
    ->items($lang->bug->typeList);

$fields->field('severity')
    ->width('1/6')
    ->control('severityPicker', array('required' => true))
    ->items($lang->bug->severityList);

$fields->field('pri')
    ->width('1/6')
    ->control('priPicker', array('required' => true))
    ->items($lang->bug->priList);

$fields->field('steps')
    ->width('full')
    ->control('editor');

$fields->field('files')
    ->width('full')
    ->control('fileSelector');

$fields->field('plan')->control('input')->hidden();

$fields->field('case')
    ->label($lang->bug->fromCase)
    ->control('picker')
    ->items(!empty(data('cases')) ? data('cases') : array())
    ->value(data('bug.caseID'));

$fields->field('story')
    ->wrapBefore()
    ->control('picker')
    ->items(!empty(data('bug.stories')) ? data('bug.stories') : array())
    ->value(data('bug.storyID'));

$fields->field('task')
    ->control('picker')
    ->items(!empty(data('bug.tasks')) ? data('bug.tasks') : array())
    ->value(data('bug.taskID'));

$fields->field('feedbackBy')
    ->id('feedbackBy')
    ->control('input');

$fields->field('notifyEmail')
    ->id('notifyEmail')
    ->control('input');

$fields->field('browser')
    ->control('picker', array('menu' => array('checkbox' => true)))
    ->items($lang->bug->browserList)
    ->multiple();

$fields->field('os')
    ->control('picker', array('menu' => array('checkbox' => true)))
    ->items($lang->bug->osList)
    ->multiple();

$fields->field('mailto')
    ->control('mailto')
    ->value(data('bug.mailto'));

$fields->field('keywords')
   ->control('input');

$fields->field('fromCase')->control('hidden')->value(data('bug.caseID'));
$fields->field('caseVersion')->control('hidden')->value(data('bug.version'));
$fields->field('result')->control('hidden')->value(data('bug.runID'));
$fields->field('testtask')->control('hidden')->value(data('bug.testtask'));
