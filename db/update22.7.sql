ALTER TABLE `zt_approvalnode` ADD `timeoutReject` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否开启超时自动拒绝';
ALTER TABLE `zt_approvalnode` ADD `timeout` int unsigned NOT NULL DEFAULT 24 COMMENT '超时时间';
ALTER TABLE `zt_approvalnode` ADD `timeoutUnit` varchar(10) NOT NULL DEFAULT 'hour' COMMENT '超时单位';
ALTER TABLE `zt_approvalnode` ADD `startedDate` datetime NULL COMMENT '进入节点时间';

INSERT INTO `zt_cron` (`m`, `h`, `dom`, `mon`, `dow`, `command`, `remark`, `type`, `buildin`, `status`) VALUES
('0', '*', '*', '*', '*', 'moduleName=approval&methodName=checkTimeout', '审批超时自动拒绝', 'zentao', 1, 'normal');

ALTER TABLE `zt_workflowfield` ADD `optionColors` text DEFAULT NULL AFTER `options`;
ALTER TABLE `zt_workflowaction` ADD `icon` varchar(30) NOT NULL DEFAULT '' AFTER `name`;
ALTER TABLE `zt_workflowaction` ADD `showType` varchar(10) NOT NULL DEFAULT 'text' AFTER `icon`;

ALTER TABLE `zt_workflow` ADD `aiSession` varchar(64) NOT NULL DEFAULT '' COMMENT 'AI 会话ID' AFTER `vision`;
ALTER TABLE `zt_workflow` ADD `aiSpecHash` text DEFAULT NULL COMMENT 'AI 规范文件的版本与文件哈希' AFTER `aiSession`;
ALTER TABLE `zt_workflow` ADD `aiModel` varchar(64) NOT NULL DEFAULT '' COMMENT 'AI 会话使用的模型' AFTER `aiSpecHash`;
ALTER TABLE `zt_workflow` ADD `aiDraft` mediumtext DEFAULT NULL COMMENT 'AI 生成的草稿：输入、定义与生成进度' AFTER `aiModel`;

INSERT INTO `zt_grouppriv` (`group`, `module`, `method`) SELECT `group`, 'workflow', 'createByAi' FROM `zt_grouppriv` WHERE `module` = 'workflow' AND `method` = 'create';
