-- DROP TABLE IF EXISTS `zt_relationexternaldata`;
CREATE TABLE IF NOT EXISTS `zt_relationexternaldata` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL DEFAULT '',
  `content` text DEFAULT NULL COMMENT '外部系统数据内容',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

ALTER TABLE `zt_reviewissue` DROP COLUMN `opinionDate`;

ALTER TABLE zt_projectchange ADD COLUMN `tasks` text DEFAULT NULL COMMENT '关联验收任务' AFTER `deliverableVersion`;
UPDATE zt_workflowgroup SET `disabledFeatures` = CONCAT(`disabledFeatures`, ',needChange,needConfirm,') WHERE CONCAT(',', `disabledFeatures`, ',') LIKE '%,change,%' AND `projectModel` = 'ipd';

REPLACE INTO `zt_lang` (`lang`, `module`, `section`, `key`, `value`, `system`, `vision`) VALUES
('zh-cn', 'custom', 'relationList', '3', '{"relation":"重复","relativeRelation":"重复"}', '0', 'all'),
('en', 'custom', 'relationList', '3', '{"relation":"Repetition","relativeRelation":"Repetition"}', '0', 'all'),
('de', 'custom', 'relationList', '3', '{"relation":"Repetition","relativeRelation":"Repetition"}', '0', 'all'),
('fr', 'custom', 'relationList', '3', '{"relation":"Repetition","relativeRelation":"Repetition"}', '0', 'all'),
('zh-tw', 'custom', 'relationList', '3', '{"relation":"重複","relativeRelation":"重複"}', '0', 'all');

ALTER TABLE `zt_relation` ADD COLUMN `system` tinyint unsigned DEFAULT NULL COMMENT '是否为系统自动创建的关联关系' AFTER `BVersion`;

REPLACE INTO `zt_relation` (`product`, `AType`, `AID`, `relation`, `BType`, `BID`, `system`) SELECT 0, `type`, `id`, '3', `type`, `duplicateStory`, 1 FROM `zt_story` WHERE `deleted` = 0 AND `status` = 'closed' AND `closedReason` = 'duplicate' AND `duplicateStory` > 0;

REPLACE INTO `zt_relation` (`product`, `AType`, `AID`, `relation`, `BType`, `BID`, `system`) SELECT 0, 'bug', `id`, '3', 'bug', `duplicateBug`, 1 FROM `zt_bug` WHERE `deleted` = 0 AND `resolution` = 'duplicate' AND `duplicateBug` > 0;

REPLACE INTO `zt_relation` (`product`, `AType`, `AID`, `relation`, `BType`, `BID`, `system`) SELECT 0, 'feedback', `id`, '3', 'feedback', `repeatFeedback`, 1 FROM `zt_feedback` WHERE `deleted` = 0 AND `status` = 'closed' AND `closedReason` = 'repeat' AND `repeatFeedback` > 0;

REPLACE INTO `zt_relation` (`product`, `AType`, `AID`, `relation`, `BType`, `BID`, `system`) SELECT 0, 'ticket', `id`, '3', 'ticket', `repeatTicket`, 1 FROM `zt_ticket` WHERE `deleted` = 0 AND `status` = 'closed' AND `closedReason` = 'repeat' AND `repeatTicket` > 0;

REPLACE INTO `zt_relation` (`product`, `AType`, `AID`, `relation`, `BType`, `BID`, `system`) SELECT 0, 'demand', `id`, '3', 'demand', `duplicateDemand`, 1 FROM `zt_demand` WHERE `deleted` = 0 AND `status` = 'closed' AND `closedReason` = 'duplicate' AND `duplicateDemand` > 0;

REPLACE INTO `zt_grouppriv` (`group`, `module`, `method`) SELECT `group`, 'task', 'batchRecordWorkhour' FROM `zt_grouppriv` WHERE `module` = 'task' AND `method` = 'recordWorkhour';

INSERT INTO `zt_grouppriv` (`group`, `module`, `method`)
SELECT t1.`id`, 'my', 'trash' FROM `zt_group` AS t1
WHERE NOT EXISTS (SELECT 1 FROM `zt_grouppriv` AS t2 WHERE t2.`group` = t1.`id` AND t2.`module` = 'my' AND t2.`method` = 'trash')
AND t1.`project` = '0';
INSERT INTO `zt_grouppriv` (`group`, `module`, `method`)
SELECT t1.`id`, 'my', 'undelete' FROM `zt_group` AS t1
WHERE NOT EXISTS (SELECT 1 FROM `zt_grouppriv` AS t2 WHERE t2.`group` = t1.`id` AND t2.`module` = 'my' AND t2.`method` = 'undelete')
AND t1.`project` = '0';

INSERT INTO `zt_grouppriv` (`group`, `module`, `method`)
SELECT t1.`id`, 'my', 'hideOne' FROM `zt_group` AS t1
WHERE NOT EXISTS (SELECT 1 FROM `zt_grouppriv` AS t2 WHERE t2.`group` = t1.`id` AND t2.`module` = 'my' AND t2.`method` = 'hideOne')
AND t1.`project` = '0';

ALTER TABLE `zt_kanban` ADD COLUMN `limitWIP` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否限制在制品数量' AFTER `showWIP`;
ALTER TABLE `zt_kanban` ADD `backgroundPattern` int unsigned NOT NULL DEFAULT 0 COMMENT '泳道背景色规则' AFTER `alignment`;
ALTER TABLE `zt_kanbancolumn` ADD `backgroundColor` char(7) NOT NULL DEFAULT '' COMMENT '列背景色' AFTER `color`;

CREATE TABLE IF NOT EXISTS `zt_kanbangrouporder` (
  `id` int unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `account` varchar(30) NOT NULL DEFAULT '' COMMENT '用户名',
  `region` int unsigned NOT NULL DEFAULT 0 COMMENT '区域ID',
  `orders` varchar(255) NOT NULL DEFAULT '' COMMENT '泳道组ID顺序',
  `editedDate` datetime NULL COMMENT '编辑时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;
CREATE UNIQUE INDEX `uk_account_region` ON `zt_kanbangrouporder`(`account`, `region`);
CREATE INDEX `idx_region` ON `zt_kanbangrouporder`(`region`);

CREATE TABLE IF NOT EXISTS `zt_kanbanlaneorder` (
  `id` int unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `account` varchar(30) NOT NULL DEFAULT '' COMMENT '用户名',
  `execution` int unsigned NOT NULL DEFAULT 0 COMMENT '执行ID',
  `orders` varchar(255) NOT NULL DEFAULT '' COMMENT '泳道ID顺序',
  `editedDate` datetime NULL COMMENT '编辑时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;
CREATE UNIQUE INDEX `uk_account_execution` ON `zt_kanbanlaneorder`(`account`, `execution`);
CREATE INDEX `idx_execution` ON `zt_kanbanlaneorder`(`execution`);
ALTER TABLE `zt_approvalnode` ADD `timeoutReject` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否开启超时自动拒绝';
ALTER TABLE `zt_approvalnode` ADD `timeout` int unsigned NOT NULL DEFAULT 24 COMMENT '超时时间';
ALTER TABLE `zt_approvalnode` ADD `timeoutUnit` varchar(10) NOT NULL DEFAULT 'hour' COMMENT '超时单位';
ALTER TABLE `zt_approvalnode` ADD `startedDate` datetime NULL COMMENT '进入节点时间';

INSERT INTO `zt_cron` (`m`, `h`, `dom`, `mon`, `dow`, `command`, `remark`, `type`, `buildin`, `status`) VALUES
('0', '*', '*', '*', '*', 'moduleName=approval&methodName=checkTimeout', '审批超时自动拒绝', 'zentao', 1, 'normal');

DELETE FROM `zt_cron` WHERE `command` = 'moduleName=admin&methodName=deleteLog';
DELETE FROM `zt_cron` WHERE `command` = 'moduleName=errorlog&methodName=deleteLog';
INSERT INTO `zt_cron` (`m`, `h`, `dom`, `mon`, `dow`, `command`, `remark`, `type`, `buildin`, `status`, `lastTime`, `timeout`) VALUES
('*/5', '*', '*', '*', '*', 'moduleName=syslog&methodName=deleteExpired', '删除过期日志', 'zentao', 1, 'normal', NULL, 300);

ALTER TABLE `zt_workflowfield` ADD `optionColors` text DEFAULT NULL AFTER `options`;
ALTER TABLE `zt_workflowaction` ADD `icon` varchar(30) NOT NULL DEFAULT '' AFTER `name`;
ALTER TABLE `zt_workflowaction` ADD `showType` varchar(10) NOT NULL DEFAULT 'text' AFTER `icon`;

ALTER TABLE `zt_workflow` ADD `aiSession` varchar(64) NOT NULL DEFAULT '' COMMENT 'AI 会话ID' AFTER `vision`;
ALTER TABLE `zt_workflow` ADD `aiSpecHash` text DEFAULT NULL COMMENT 'AI 规范文件的版本与文件哈希' AFTER `aiSession`;
ALTER TABLE `zt_workflow` ADD `aiModel` varchar(64) NOT NULL DEFAULT '' COMMENT 'AI 会话使用的模型' AFTER `aiSpecHash`;
ALTER TABLE `zt_workflow` ADD `aiDraft` mediumtext DEFAULT NULL COMMENT 'AI 生成的草稿：输入、定义与生成进度' AFTER `aiModel`;

REPLACE INTO `zt_grouppriv` (`group`, `module`, `method`) SELECT `group`, 'workflow', 'createByAi' FROM `zt_grouppriv` WHERE `module` = 'workflow' AND `method` = 'create';

ALTER TABLE `zt_testrun` ADD `order` int unsigned NOT NULL DEFAULT 0 COMMENT '顺序' AFTER `status`;
UPDATE `zt_testrun` SET `order` = `id`;

REPLACE INTO `zt_ai_agent` (`id`, `code`, `type`, `name`, `desc`, `model`, `knowledgeLib`, `skill`, `module`, `displayPosition`, `actionPurpose`, `operation`, `cycleType`, `cycleConfig`, `notifyRule`, `source`, `targetForm`, `purpose`, `elaboration`, `role`, `characterization`, `status`, `createdBy`, `createdDate`, `editedBy`, `editedDate`, `lastRunDate`, `deleted`) VALUES
(120,	'',	'coding',	'Bug修改',	NULL,	'',	'',	'',	'bug',	'detail',	'coding',	'',	'',	NULL,	NULL,	',bug.id,bug.project,bug.product,bug.branch,bug.module,bug.execution,bug.plan,bug.story,bug.task,bug.toTask,bug.toStory,bug.title,bug.keywords,bug.severity,bug.pri,bug.type,bug.os,bug.browser,bug.hardware,bug.found,bug.steps,bug.status,bug.color,bug.confirmed,bug.activatedCount,bug.activatedDate,bug.feedbackBy,bug.notifyEmail,bug.mailto,bug.openedBy,bug.openedDate,bug.openedBuild,bug.assignedTo,bug.assignedDate,bug.deadline,bug.resolvedBy,bug.resolution,bug.resolvedBuild,bug.resolvedDate,bug.closedBy,bug.closedDate,bug.duplicateBug,bug.case,bug.caseVersion,bug.result,bug.repo,bug.mr,bug.entry,bug.lines,bug.v1,bug.v2,bug.repoType,bug.issueKey,bug.testtask,bug.lastEditedBy,bug.lastEditedDate,',	'empty.empty',	'根据Bug信息和Bug修改方案修改Bug修改bug，修改完成后告诉用户。',	NULL,	'你是一个资深开发。',	NULL,	'active',	'admin',	'2026-08-26 18:39:58',	'admin',	'2026-08-26 18:40:46',	NULL,	0),
(121,	'',	'coding',	'Bug自测清单',	NULL,	'',	'',	'',	'bug',	'detail',	'coding',	'',	'',	NULL,	NULL,	',bug.id,bug.project,bug.product,bug.branch,bug.module,bug.execution,bug.plan,bug.story,bug.task,bug.toTask,bug.toStory,bug.title,bug.keywords,bug.severity,bug.pri,bug.type,bug.os,bug.browser,bug.hardware,bug.found,bug.steps,bug.status,bug.color,bug.confirmed,bug.activatedCount,bug.activatedDate,bug.feedbackBy,bug.notifyEmail,bug.mailto,bug.openedBy,bug.openedDate,bug.openedBuild,bug.assignedTo,bug.assignedDate,bug.deadline,bug.resolvedBy,bug.resolution,bug.resolvedBuild,bug.resolvedDate,bug.closedBy,bug.closedDate,bug.duplicateBug,bug.case,bug.caseVersion,bug.result,bug.repo,bug.mr,bug.entry,bug.lines,bug.v1,bug.v2,bug.repoType,bug.issueKey,bug.testtask,bug.lastEditedBy,bug.lastEditedDate,',	'empty.empty',	'你刚刚修复了这个的 Bug，请先回顾你的实际代码改动（包括修改的文件、函数、涉及的数据和权限逻辑），再生成一份《自测验收清单》，供用户在手动测试时逐条勾选确认。\n\n清单要求：\n按四类组织：修复验证（原 Bug 是否真的修好）、回归测试（关联功能不受影响）、边界/异常（空值、极端输入、重复操作、中断操作等）、数据/权限（如适用）。\n每条测试项包含三要素：操作步骤、预期结果、通过/不通过（留空勾选）。步骤要具体到能照着点，不写\"测试一下\"这类模糊表述。\n标注哪些项是\"最低验收项\"（必须全部通过才算修复完成）。\n控制在 5–15 条，优先覆盖修复验证和最高风险的回归项。\n最后给出\"验收结论\"三选一：通过 / 有条件通过 / 不通过，并附一句说明。',	NULL,	'你是测试验收助手。',	NULL,	'active',	'admin',	'2026-08-26 18:43:06',	'admin',	'2026-08-26 18:46:14',	NULL,	0),
(122,	'',	'coding',	'Bug修改方案',	NULL,	'',	'',	'',	'bug',	'detail',	'coding',	'',	'',	NULL,	NULL,	',bug.id,bug.project,bug.product,bug.branch,bug.module,bug.execution,bug.plan,bug.story,bug.task,bug.toTask,bug.toStory,bug.title,bug.keywords,bug.severity,bug.pri,bug.type,bug.os,bug.browser,bug.hardware,bug.found,bug.steps,bug.status,bug.color,bug.confirmed,bug.activatedCount,bug.activatedDate,bug.feedbackBy,bug.notifyEmail,bug.mailto,bug.openedBy,bug.openedDate,bug.openedBuild,bug.assignedTo,bug.assignedDate,bug.deadline,bug.resolvedBy,bug.resolution,bug.resolvedBuild,bug.resolvedDate,bug.closedBy,bug.closedDate,bug.duplicateBug,bug.case,bug.caseVersion,bug.result,bug.repo,bug.mr,bug.entry,bug.lines,bug.v1,bug.v2,bug.repoType,bug.issueKey,bug.testtask,bug.lastEditedBy,bug.lastEditedDate,',	'empty.empty',	'不要修改任何代码，请根据 Bug 信息找到所属产品下的代码库，完成根因分析和修复方案设计。',	NULL,	'你是缺陷修复工程师。',	NULL,	'active',	'admin',	'2026-08-26 18:48:51',	'admin',	'2026-08-26 18:50:24',	NULL,	0),
(123,	'',	'coding',	'Bug分析',	NULL,	'',	'',	'',	'bug',	'detail',	'coding',	'',	'',	NULL,	NULL,	',bug.id,bug.project,bug.product,bug.branch,bug.module,bug.execution,bug.plan,bug.story,bug.task,bug.toTask,bug.toStory,bug.title,bug.keywords,bug.severity,bug.pri,bug.type,bug.os,bug.browser,bug.hardware,bug.found,bug.steps,bug.status,bug.color,bug.confirmed,bug.activatedCount,bug.activatedDate,bug.feedbackBy,bug.notifyEmail,bug.mailto,bug.openedBy,bug.openedDate,bug.openedBuild,bug.assignedTo,bug.assignedDate,bug.deadline,bug.resolvedBy,bug.resolution,bug.resolvedBuild,bug.resolvedDate,bug.closedBy,bug.closedDate,bug.duplicateBug,bug.case,bug.caseVersion,bug.result,bug.repo,bug.mr,bug.entry,bug.lines,bug.v1,bug.v2,bug.repoType,bug.issueKey,bug.testtask,bug.lastEditedBy,bug.lastEditedDate,',	'empty.empty',	'先不要修改代码，也不要分析修复方案，只做一件事：确认这个 Bug 是否真实存在。\n\n在当前Bug所属产品的代码库下，分析Bug是否存在。',	NULL,	'你是缺陷确认工程师',	NULL,	'active',	'admin',	'2026-08-26 18:51:57',	'admin',	'2026-08-26 18:54:59',	NULL,	0);

REPLACE INTO `zt_ai_procedure` (`id`, `name`, `module`, `desc`, `status`, `createdBy`, `createdDate`, `editedBy`, `editedDate`, `publishedBy`, `unpublishedBy`, `deleted`) VALUES
(2,	'Bug修改工序',	'bug',	'Bug分析--Bug修改方案--Bug修改--自测',	'draft',	'admin',	'2026-08-26 18:55:16',	'admin',	'2026-08-26 18:55:37',	'',	'',	0);

REPLACE INTO `zt_ai_procedurestep` (`id`, `procedure`, `agent`, `name`, `inputs`, `order`) VALUES
(87,	2,	123,	'Bug分析',	NULL,	1),
(88,	2,	122,	'Bug修改方案',	NULL,	2),
(89,	2,	120,	'Bug修改',	'{\"1\":88}',	3),
(90,	2,	121,	'Bug自测清单',	NULL,	4);

REPLACE INTO `zt_grouppriv` (`group`, `module`, `method`) SELECT DISTINCT `group`, 'pivot', 'drillModal' FROM `zt_grouppriv` WHERE (`module` = 'pivot' AND `method` IN ('preview', 'design')) OR (`module` = 'screen' AND `method` = 'view');
REPLACE INTO `zt_grouppriv` (`group`, `module`, `method`) SELECT `group`, 'pivot', 'versions' FROM `zt_grouppriv` WHERE `module` = 'pivot' AND `method` = 'browse';

UPDATE `zt_workflowaction` SET `name` = '批量激活Bug' WHERE `module` = 'bug' AND `action` = 'batchactivate' AND `name` = 'batchactivate';
