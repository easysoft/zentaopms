<?php
/* 表单自动保存启用页面配置。The form auto-save config file. */
$config->formAutoSave = new stdclass();
$config->formAutoSave->pages = array(
    'demand'      => array('create', 'batchcreate', 'edit', 'change'),
    'epic'        => array('create', 'batchcreate', 'edit', 'batchedit', 'change'),
    'requirement' => array('create', 'batchcreate', 'edit', 'batchedit', 'change'),
    'story'       => array('create', 'copy', 'batchcreate', 'edit', 'batchedit', 'change'),
    'task'        => array('create', 'batchcreate', 'edit', 'batchedit'),
    'bug'         => array('create', 'copy', 'batchcreate', 'edit', 'batchedit'),
    'testcase'    => array('create', 'copy', 'batchcreate', 'edit', 'batchedit'),
    'ticket'      => array('create', 'batchcreate', 'edit', 'batchedit'),
    'feedback'    => array('create', 'batchcreate', 'edit', 'batchedit'),
);
