#!/usr/bin/env php
<?php

/**

title=测试 syslogZen::getLogSearchFilters();
timeout=0
cid=0

- 单选级别字符串过滤 @warning
- 多选级别数组过滤 @warning,error
- 逗号分隔级别过滤 @warning,error
- 非法级别被忽略 @0
- 其他查询条件保留 @warning,error,cron,admin,failed

*/

include dirname(__FILE__, 5) . '/test/lib/init.php';

su('admin');

global $tester;
helper::import($tester->app->getModulePath('', 'syslog') . 'control.php');

$setForm = function(array $form)
{
    global $app;
    $app->session->set('syslogForm', $form);
};

$getLevels = function(array $filters): string
{
    return isset($filters['levels']) ? implode(',', $filters['levels']) : '';
};

$setForm(array(array('field' => 'level', 'operator' => '=', 'value' => 'warning')));
$filters = callZenMethod('syslog', 'getLogSearchFilters', array(0));
r($getLevels($filters)) && p() && e('warning');

$setForm(array(array('field' => 'level', 'operator' => '=', 'value' => array('warning', 'error'))));
$filters = callZenMethod('syslog', 'getLogSearchFilters', array(0));
r($getLevels($filters)) && p() && e('warning,error');

$setForm(array(array('field' => 'level', 'operator' => '=', 'value' => 'warning,error')));
$filters = callZenMethod('syslog', 'getLogSearchFilters', array(0));
r($getLevels($filters)) && p() && e('warning,error');

$setForm(array(array('field' => 'level', 'operator' => '=', 'value' => array('invalid', ''))));
$filters = callZenMethod('syslog', 'getLogSearchFilters', array(0));
r(array_key_exists('levels', $filters)) && p() && e('0');

$setForm(array(
    array('field' => 'level',   'operator' => '=',       'value' => array('warning', 'error')),
    array('field' => 'module',  'operator' => '=',       'value' => 'cron'),
    array('field' => 'account', 'operator' => '=',       'value' => '$@me'),
    array('field' => 'message', 'operator' => 'include', 'value' => 'failed'),
));
$filters = callZenMethod('syslog', 'getLogSearchFilters', array(0));
r($getLevels($filters) . ',' . $filters['module'] . ',' . $filters['account'] . ',' . $filters['message']) && p() && e('warning,error,cron,admin,failed');
