<?php
namespace zin;
global $lang, $config;

$fields = defineFieldList('program.create', 'program');

$fields->field('parent')->disabled(false);
$fields->field('desc')->control(array('control' => 'editor', 'templateType' => 'program'));

$fields->field('acl')
    ->items(data('parentProgram') ? $lang->program->subAclList : $lang->program->aclList)
    ->value('open');
