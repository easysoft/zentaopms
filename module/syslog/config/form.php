<?php
$config->syslog->form = new stdclass();
$config->syslog->form->setting = array();
$config->syslog->form->setting['days'] = array('type' => 'int', 'required' => true, 'default' => 30);
