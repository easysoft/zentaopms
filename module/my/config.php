<?php
$config->my = new stdclass();
$config->my->editprofile = new stdclass();
$config->my->editprofile->requiredFields = 'account,realname';

$config->my->dynamicCounts = 14;
$config->my->todoCounts    = 10;
$config->my->taskCounts    = 10;
$config->my->bugCounts     = 10;
$config->my->storyCounts   = 10;

$config->my->oaObjectType       = 'attend,leave,makeup,overtime,lieu';
$config->my->noFlowAuditModules = array('story', 'requirement', 'epic', 'testcase', 'feedback', 'oa', 'demand');

$config->mobile = new stdclass();
$config->mobile->todoBar  = array('today', 'yesterday', 'thisWeek', 'lastWeek', 'all');
$config->mobile->taskBar  = array('assignedTo', 'createdBy');
$config->mobile->bugBar   = array('assignedTo', 'createdBy', 'resolvedBy');
$config->mobile->storyBar = array('assignedTo', 'createdBy', 'reviewedBy');

$config->my->notFlowModules = array();

$config->my->openedDateField['product']       = 'createdDate';
$config->my->openedDateField['productplan']   = 'createdDate';
$config->my->openedDateField['release']       = 'createdDate';
$config->my->openedDateField['build']         = 'createdDate';
$config->my->openedDateField['testtask']      = 'createdDate';
$config->my->openedDateField['testsuite']     = 'createdDate';
$config->my->openedDateField['caselib']       = 'createdDate';
$config->my->openedDateField['baseline']      = 'createdDate';
$config->my->openedDateField['projectchange'] = 'createdDate';

$config->my->publicKeyPrefix = array('ssh-rsa', 'ecdsa-sha2-nistp256', 'ecdsa-sha2-nistp384', 'ecdsa-sha2-nistp521', 'ssh-ed25519', 'sk-ecdsa-sha2-nistp256@openssh.com', 'sk-ssh-ed25519@openssh.com');
