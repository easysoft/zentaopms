ALTER TABLE `zt_workflowfield` ADD `optionColors` text DEFAULT NULL AFTER `options`;
ALTER TABLE `zt_workflowaction` ADD `icon` varchar(30) NOT NULL DEFAULT '' AFTER `name`;
ALTER TABLE `zt_workflowaction` ADD `showType` varchar(10) NOT NULL DEFAULT 'text' AFTER `icon`;
