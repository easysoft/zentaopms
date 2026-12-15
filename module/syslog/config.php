<?php
global $config;
$config->syslog = new stdclass();
$config->syslog->browseTabs         = array('error', 'cron', 'metric', 'api_access');
$config->syslog->browseHiddenTopics = array('debug', 'upgrade', 'report_generation');
