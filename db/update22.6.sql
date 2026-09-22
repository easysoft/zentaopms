ALTER TABLE `zt_workflowfield` ADD `optionColors` text DEFAULT NULL AFTER `options`;
ALTER TABLE `zt_workflowaction` ADD `icon` varchar(30) NOT NULL DEFAULT '' AFTER `name`;
ALTER TABLE `zt_workflowaction` ADD `showType` varchar(10) NOT NULL DEFAULT 'text' AFTER `icon`;

ALTER TABLE `zt_workflow` ADD `aiSession` varchar(64) NOT NULL DEFAULT '' COMMENT 'AI 会话ID' AFTER `vision`;
ALTER TABLE `zt_workflow` ADD `aiSpecHash` text DEFAULT NULL COMMENT 'AI 规范文件的版本与文件哈希' AFTER `aiSession`;
ALTER TABLE `zt_workflow` ADD `aiModel` varchar(64) NOT NULL DEFAULT '' COMMENT 'AI 会话使用的模型' AFTER `aiSpecHash`;
ALTER TABLE `zt_workflow` ADD `aiDraft` mediumtext DEFAULT NULL COMMENT 'AI 生成的草稿：输入、定义与生成进度' AFTER `aiModel`;
