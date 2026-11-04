<?php
namespace zin;
global $lang, $config;

$fields = defineFieldList('task');

$fields->field('execution')
    ->hidden((data('execution.type') == 'kanban' && $config->vision != 'lite') || empty(data('execution.multiple')))
    ->control('picker')
    ->required(true)
    ->items(data('executions'))
    ->value(data('execution.id'));

$fields->field('type')
    ->control('picker')
    ->required(true)
    ->items($lang->task->typeList)
    ->value(data('task.type'));

$fields->field('name')
    ->control('colorInput', array('colorValue' => data('task.color')))
    ->width('full')
    ->required(true)
    ->value(data('task.name'));

$fields->field('datePlan')
    ->lable($lang->task->datePlan)
    ->required(strpos($config->task->create->requiredFields, 'estStarted') !== false || strpos($config->task->create->requiredFields, 'deadline') !== false)
    ->data(['composite' => 'datePlan'])
    ->control('inputGroup')
    ->itemBegin('estStarted')->control('datePicker')->placeholder($lang->task->estStarted)->value(data('task.estStarted'))->itemEnd()
    ->item(array('control' => 'span', 'text' => '-'))
    ->itemBegin('deadline')->control('datePicker')->placeholder($lang->task->deadline)->value(data('task.deadline'))->itemEnd();

$fields->field('pri')
    ->label($lang->task->pri)
    ->width('1/4')
    ->control('priPicker')
    ->items($lang->task->priList)
    ->value(data('task.pri'));

$fields->field('estimate')
    ->control('effortInput')
    ->label($lang->task->estimateAB)
    ->width('1/4');

$fields->field('desc')
    ->width('full')
    ->control('editor');

$fields->field('files')
    ->width('full')
    ->value('')
    ->control('fileSelector');

$fields->field('mailto')
    ->control('mailto')
    ->multiple(true)
    ->items(data('users'));

$fields->field('keywords')
    ->control('input');
