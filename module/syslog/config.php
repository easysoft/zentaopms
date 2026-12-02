<?php
global $config;
$config->syslog = new stdclass();
$config->syslog->browseTabs         = array('error', 'cron', 'metric');
$config->syslog->browseHiddenTopics = array('debug', 'upgrade', 'report_generation');
