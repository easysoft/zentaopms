<?php
global $config;
$config->log = new stdclass();
$config->log->browseTabs = array('error', 'cron', 'metric');
$config->log->browseHiddenTopics = array('debug', 'upgrade');
