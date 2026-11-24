<?php
namespace zin;

global $lang, $config;

$fields = defineFieldList('story.change');

/*
 * TODO【用户需求变更-评审流程-复选框初始化】
 * 现状：缺陷版本将“不需要评审”复选框的 checked 直接绑定 needReview。当 forceReview 与 needReview 同时为 true 时，
 *       隐藏的复选框仍会默认勾选；common.ui.js 的 clickSubmit 会把提交状态计算为 active，
 *       buildStoryForChange 随后清空已选择的评审人，导致变更后需求仍处于激活状态。
 * 设计（伪代码）：
 *   $fields->field('reviewer')
 *       ->width('full')
 *       ->required(true)
 *       ->control('inputGroup')
 *       ->itemBegin('reviewer')
 *       ->control(array('control' => 'picker', 'disabled' => !data('forceReview') && data('needReview'), 'multiple' => true, 'items' => data('fields.reviewer.options'), 'value' => data('fields.reviewer.default'))) //checked 必须显式排除 forceReview
 *       ->itemEnd()
 *       ->itemBegin('needNotReview')
 *       ->control(array('control' => 'checkbox', 'id' => 'needNotReview', 'checked' => !data('forceReview') && data('needReview'), 'rootClass' => 'w-32 ml-2 items-center ' . (data('forceReview') ? 'hidden' : ''), 'text' => $lang->story->needNotReview, 'value' => '1'))
 *       ->itemEnd();
 * 备注：
 *   - hidden 只隐藏控件，不会阻止复选框提交，因此强制评审时 checked 必须显式排除 forceReview。
 *   - 本次仅修正前端初始状态，不需要调整表结构、接口协议或评审状态机。
 *   - 状态计算由 module/story/js/common.ui.js 的 clickSubmit 完成，后端由 storyZen::buildStoryForChange 负责保存。
 */
$fields->field('reviewer')
    ->width('full')
    ->required(true)
    ->control('inputGroup')
    ->itemBegin('reviewer')
    ->control(array('control' => 'picker', 'disabled' => !data('forceReview') && data('needReview'), 'multiple' => true, 'items' => data('fields.reviewer.options'), 'value' => data('fields.reviewer.default')))
    ->itemEnd()
    ->itemBegin('needNotReview')
    ->control(array('control' => 'checkbox', 'id' => 'needNotReview', 'checked' => data('needReview'), 'rootClass' => 'w-32 ml-2 items-center ' . (data('forceReview') ? 'hidden' : ''), 'text' => $lang->story->needNotReview, 'value' => '1'))
    ->itemEnd();

$fields->field('title')
    ->width('full')
    ->required(data('fields.title.required'))
    ->control(function()
    {
        global $lang;
        return inputGroup
        (
            inputControl
            (
                input
                (
                    set::name('title'),
                    set::value(data('fields.title.default'))
                ),
                set::suffixWidth('40'),
                to::suffix
                (
                    colorPicker
                    (
                        set::name('color'),
                        set::type('color'),
                        set::value(data('fields.color.default')),
                        set::syncColor('#title, #storyTitle')
                    )
                )
            ),
            data('story.twins') ? span
            (
                setClass('input-group-addon'),
                checkbox
                (
                    setID('relievedTwins'),
                    set::name('relievedTwins'),
                    set::value(1),
                    $lang->story->relievedTwinsRelation
                )
            ) : null,
            input(set::name('status'), setClass('hidden'), set::value(data('fields.status.default')))
        );
    });

$storyType = data('story.type') ? data('story.type') : 'story';

$fields->field('lastEditedDate')->width('1/3')->control('hidden')->value(data('story.lastEditedDate'))->skipCustomUI();
$fields->field('spec')->required(strpos(",{$config->{$storyType}->change->requiredFields},", ",spec,") !== false)->width('full')->control(array('control' => 'editor', 'value' => data('fields.spec.default')));

$pageFields = data('fields') ? data('fields') : $config->story->form->change;
unset($pageFields['reviewer'], $pageFields['title'], $pageFields['color'], $pageFields['status'], $pageFields['lastEditedDate'], $pageFields['spec']);

foreach($pageFields as $field => $attr)
{
    $fieldName = zget($attr, 'name', $field);
    $control   = array();
    $control['type'] = !empty($attr['control']) ? $attr['control'] : 'input';
    if(!empty($attr['options'])) $control['items'] = $attr['options'];

    $fields->field($fieldName)->label(!empty($attr['title']) ? $attr['title'] : null)->required($attr['required'])->width('full')->control($control)->value($attr['default']);
}

$fields->field('comment')->label($lang->comment)->width('full')->control('editor');

$files = data('story.files') ?: null;
if(!empty($files))
{
    foreach($files as $fileInfo) $fileInfo->extra = data('story.version');
}
$fields->field('files')->width('full')->control(array('control' => 'fileSelector', 'defaultFiles' => $files, 'extra' => data('story.version')));

$fields->field('checkAffection')->width('full');
