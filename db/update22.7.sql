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

ALTER TABLE `zt_relation` ADD COLUMN `system` tinyint unsigned DEFAULT NULL COMMENT '是否为系统自动创建的重复关联关系' AFTER `BVersion`;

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
UPDATE `zt_grouppriv` SET `module` = 'syslog' WHERE `module` = 'errorlog';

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

DELETE FROM `zt_grouppriv` WHERE `module` = 'ci' AND `method` = 'checkCompileStatus';

ALTER TABLE `zt_queue` MODIFY COLUMN `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '队列任务ID，自增主键';
ALTER TABLE `zt_queue` MODIFY COLUMN `cron` int unsigned NOT NULL DEFAULT 0 COMMENT '关联的定时任务ID，0表示非定时任务';
ALTER TABLE `zt_queue` MODIFY COLUMN `startedDate` datetime DEFAULT NULL COMMENT '首次开始执行时间';
ALTER TABLE `zt_queue` ADD COLUMN `uuid` char(36) NULL COMMENT '队列任务全局唯一标识' AFTER `id`;
ALTER TABLE `zt_queue` ADD COLUMN `channel` varchar(64) NOT NULL DEFAULT '' COMMENT '任务所属队列通道' AFTER `uuid`;
ALTER TABLE `zt_queue` ADD COLUMN `handler` varchar(128) NOT NULL DEFAULT '' COMMENT '任务处理器标识' AFTER `cron`;
ALTER TABLE `zt_queue` ADD COLUMN `payload` text NULL COMMENT '任务载荷，JSON格式，包含任务类型和命令' AFTER `handler`;
ALTER TABLE `zt_queue` ADD COLUMN `priority` smallint NOT NULL DEFAULT 0 COMMENT '任务优先级，数值越大越优先' AFTER `status`;
ALTER TABLE `zt_queue` ADD COLUMN `attempts` int NOT NULL DEFAULT 0 COMMENT '当前已领取执行次数' AFTER `priority`;
ALTER TABLE `zt_queue` ADD COLUMN `maxAttempts` int NOT NULL DEFAULT 3 COMMENT '最大允许执行次数' AFTER `attempts`;
ALTER TABLE `zt_queue` ADD COLUMN `availableDate` datetime NULL COMMENT '任务最早可被领取的时间' AFTER `maxAttempts`;
ALTER TABLE `zt_queue` ADD COLUMN `leaseOwner` varchar(128) NULL COMMENT '当前执行租约的持有者标识' AFTER `availableDate`;
ALTER TABLE `zt_queue` ADD COLUMN `leaseToken` char(36) NULL COMMENT '当前执行租约令牌' AFTER `leaseOwner`;
ALTER TABLE `zt_queue` ADD COLUMN `leaseEnd` datetime NULL COMMENT '当前执行租约的到期时间' AFTER `leaseToken`;
ALTER TABLE `zt_queue` ADD COLUMN `heartbeatTime` datetime NULL COMMENT '当前执行租约的心跳时间' AFTER `leaseEnd`;
ALTER TABLE `zt_queue` ADD COLUMN `timeoutSeconds` int NOT NULL DEFAULT 60 COMMENT '单次执行超时时间，单位秒' AFTER `heartbeatTime`;
ALTER TABLE `zt_queue` ADD COLUMN `idempotencyKey` varchar(191) NULL COMMENT '幂等键，用于防止同一计划任务重复入队' AFTER `timeoutSeconds`;
ALTER TABLE `zt_queue` ADD COLUMN `traceID` varchar(64) NULL COMMENT '链路追踪ID' AFTER `idempotencyKey`;
ALTER TABLE `zt_queue` ADD COLUMN `cancelRequested` tinyint NOT NULL DEFAULT 0 COMMENT '是否请求取消，0否1是' AFTER `traceID`;
ALTER TABLE `zt_queue` ADD COLUMN `lastErrorCode` varchar(64) NULL COMMENT '最近一次失败的错误码' AFTER `cancelRequested`;
ALTER TABLE `zt_queue` ADD COLUMN `lastError` text NULL COMMENT '最近一次失败的错误信息' AFTER `lastErrorCode`;
ALTER TABLE `zt_queue` ADD COLUMN `createdBy` varchar(64) NOT NULL DEFAULT '' COMMENT '任务创建者' AFTER `lastError`;
ALTER TABLE `zt_queue` ADD COLUMN `finishedDate` datetime NULL COMMENT '任务最终结束时间' AFTER `startedDate`;
ALTER TABLE `zt_queue` ADD COLUMN `editedDate` datetime NULL COMMENT '任务最后更新时间' AFTER `finishedDate`;
ALTER TABLE `zt_queue` ADD COLUMN `version` int NOT NULL DEFAULT 1 COMMENT '乐观锁版本号，用于并发领取和结果写入' AFTER `editedDate`;

UPDATE `zt_queue`
SET `uuid`           = UUID(),
    `channel`        = 'default',
    `handler`        = 'cron',
    `payload`        = CASE
                           WHEN `payload` IS NULL THEN JSON_OBJECT('type', `type`, 'command', `command`)
                           ELSE `payload`
                       END,
    `attempts`       = CASE WHEN `status` = 'doing' THEN 1 ELSE 0 END,
    `status`         = CASE `status`
                           WHEN 'wait'  THEN 'queued'
                           WHEN 'doing' THEN 'retrying'
                           WHEN 'done'  THEN 'succeeded'
                           ELSE COALESCE(NULLIF(`status`, ''), 'queued')
                       END,
    `maxAttempts`    = 3,
    `availableDate`  = COALESCE(`createdDate`, NOW()),
    `timeoutSeconds` = 300,
    `idempotencyKey` = CONCAT('legacy-queue-', `id`),
    `traceID`        = UUID(),
    `createdBy`      = 'system',
    `editedDate`     = COALESCE(`createdDate`, NOW())
WHERE `uuid` = '' OR `uuid` IS NULL;

UPDATE `zt_queue`
SET `payload` = JSON_OBJECT('type', `type`, 'command', `command`)
WHERE `payload` IS NULL;

UPDATE `zt_queue` SET `createdDate` = COALESCE(`createdDate`, NOW()) WHERE `createdDate` IS NULL;

ALTER TABLE `zt_queue` MODIFY COLUMN `uuid` char(36) NOT NULL DEFAULT '' COMMENT '队列任务全局唯一标识';
ALTER TABLE `zt_queue` MODIFY COLUMN `status` varchar(16) NOT NULL DEFAULT 'queued' COMMENT '任务状态：queued待执行，retrying待重试，running执行中，succeeded成功，failed失败，canceled已取消';
ALTER TABLE `zt_queue` MODIFY COLUMN `createdDate` datetime NOT NULL COMMENT '任务创建时间';
ALTER TABLE `zt_queue` MODIFY COLUMN `editedDate` datetime NOT NULL COMMENT '任务最后更新时间';
ALTER TABLE `zt_queue` DROP INDEX `uk_cron_pending`;
ALTER TABLE `zt_queue` DROP INDEX `status_createdDate`;
ALTER TABLE `zt_queue` DROP INDEX `cron_createdDate`;
ALTER TABLE `zt_queue` DROP COLUMN `type`;
ALTER TABLE `zt_queue` DROP COLUMN `command`;
ALTER TABLE `zt_queue` DROP COLUMN `pending`;
ALTER TABLE `zt_queue` DROP COLUMN `execId`;
ALTER TABLE `zt_queue` DROP COLUMN `deleted`;

CREATE UNIQUE INDEX `uuid` ON `zt_queue`(`uuid`);
CREATE UNIQUE INDEX `channel_idempotencyKey` ON `zt_queue`(`channel`, `idempotencyKey`);
CREATE INDEX `channel_status_availableDate` ON `zt_queue`(`channel`, `status`, `availableDate`, `priority`, `id`);
CREATE INDEX `status_leaseEnd` ON `zt_queue`(`status`, `leaseEnd`, `id`);
CREATE INDEX `cron_id` ON `zt_queue`(`cron`, `id`);
CREATE INDEX `status_createdDate` ON `zt_queue`(`status`, `createdDate`, `id`);
ALTER TABLE `zt_queue` COMMENT = '持久化任务队列表';

CREATE TABLE IF NOT EXISTS `zt_queueexec` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '执行记录ID，自增主键',
  `queueID` bigint unsigned NOT NULL DEFAULT 0 COMMENT '关联的队列任务ID',
  `attempt` int NOT NULL DEFAULT 0 COMMENT '执行尝试次数',
  `leaseToken` char(36) NOT NULL DEFAULT '' COMMENT '本次执行使用的租约令牌',
  `nodeID` varchar(64) DEFAULT NULL COMMENT '执行任务的节点标识',
  `instanceID` varchar(64) DEFAULT NULL COMMENT '执行实例标识',
  `workerID` varchar(64) DEFAULT NULL COMMENT '执行进程标识',
  `startedDate` datetime DEFAULT NULL COMMENT '本次执行开始时间',
  `finishedDate` datetime DEFAULT NULL COMMENT '本次执行结束时间',
  `result` varchar(16) NOT NULL DEFAULT '' COMMENT '本次执行结果',
  `errorCode` varchar(64) DEFAULT NULL COMMENT '本次执行的错误码',
  `errorMessage` text DEFAULT NULL COMMENT '本次执行的错误信息',
  `retryAfterSeconds` int NOT NULL DEFAULT 0 COMMENT '失败后延迟重试的秒数',
  `durationMs` int NOT NULL DEFAULT 0 COMMENT '本次执行耗时，单位毫秒',
  `outputSummary` text DEFAULT NULL COMMENT '本次执行输出摘要',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB COMMENT='任务队列执行记录表';
CREATE INDEX `queueID_attempt` ON `zt_queueexec`(`queueID`, `attempt`);

CREATE TABLE IF NOT EXISTS `zt_servernode` (
  `id` int unsigned NOT NULL AUTO_INCREMENT COMMENT '节点记录ID，自增主键',
  `nodeID` varchar(64) NOT NULL DEFAULT '' COMMENT '节点唯一标识，也用于控制类保留节点',
  `nodeType` varchar(16) NOT NULL DEFAULT 'runtime' COMMENT '节点类型：runtime运行时节点，control控制节点，consumer消费节点',
  `instanceID` varchar(64) NOT NULL DEFAULT '' COMMENT '节点实例标识',
  `bootID` varchar(64) NOT NULL DEFAULT '' COMMENT '节点本次启动标识',
  `tokenHash` char(64) NOT NULL DEFAULT '' COMMENT '租约持有者标识的哈希值',
  `heartbeatTime` datetime DEFAULT NULL COMMENT '节点最近心跳时间',
  `state` varchar(16) NOT NULL DEFAULT 'active' COMMENT '节点状态：active活动，stopped停止',
  `role` varchar(32) NOT NULL DEFAULT '' COMMENT '节点角色：scheduler调度器，consumer消费者，web网页执行，runtime新运行时',
  `leaderEnd` datetime DEFAULT NULL COMMENT '节点租约或领导权到期时间',
  `profileVersion` int NOT NULL DEFAULT 0 COMMENT '节点配置版本号',
  `profileDigest` char(64) NOT NULL DEFAULT '' COMMENT '节点配置摘要',
  `profileData` mediumtext DEFAULT NULL COMMENT '节点配置数据',
  `profileTime` datetime DEFAULT NULL COMMENT '节点配置更新时间',
  `startedDate` datetime DEFAULT NULL COMMENT '节点启动时间',
  `version` varchar(32) NOT NULL DEFAULT '' COMMENT '节点记录乐观锁版本号',
  `editedDate` datetime NOT NULL COMMENT '节点记录最后更新时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB COMMENT='服务节点与任务租约表';
CREATE UNIQUE INDEX `nodeID` ON `zt_servernode`(`nodeID`);
CREATE INDEX `nodeType_profile` ON `zt_servernode`(`nodeType`, `profileTime`);

INSERT INTO `zt_servernode` (`nodeID`, `nodeType`, `tokenHash`, `state`, `role`, `version`, `startedDate`, `editedDate`) VALUES
('__cron_mode__', 'control', '', 'stopped', '', '0', NOW(), NOW()),
('__runtime_scheduler__', 'control', '', 'stopped', '', '0', NOW(), NOW()),
('__olap_sync__', 'control', '', 'stopped', '', '0', NOW(), NOW());

CREATE TABLE IF NOT EXISTS `zt_apitoken` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '主键',
  `account` varchar(30) NOT NULL DEFAULT '' COMMENT 'Token所属用户账号',
  `prefix` varchar(11) NOT NULL DEFAULT '' COMMENT 'Token安全前缀，仅用于识别',
  `hash` char(64) NOT NULL DEFAULT '' COMMENT 'Token SHA-256摘要',
  `expiresDate` datetime DEFAULT NULL COMMENT '过期时间，NULL表示不自动过期',
  `revokedDate` datetime DEFAULT NULL COMMENT '撤销时间',
  `lastUsedDate` datetime DEFAULT NULL COMMENT '最近使用时间',
  `createdBy` varchar(30) NOT NULL DEFAULT '' COMMENT '创建人',
  `createdDate` datetime NOT NULL COMMENT '创建时间',
  `version` int unsigned NOT NULL DEFAULT 1 COMMENT '记录版本',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB COMMENT='长期API Token';
CREATE UNIQUE INDEX `apitoken_hash` ON `zt_apitoken`(`hash`);
CREATE INDEX `apitoken_account_revokedDate` ON `zt_apitoken`(`account`, `revokedDate`);

CREATE TABLE IF NOT EXISTS `zt_olapsync` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '自增主键',
  `sourceTable` varchar(64) NOT NULL DEFAULT '' COMMENT '同步逻辑表名',
  `sourceType` varchar(16) NOT NULL DEFAULT 'builtin' COMMENT '来源类型：builtin|workflow',
  `enabledPolicy` varchar(16) NOT NULL DEFAULT 'disabled' COMMENT '启用策略：core|on_demand|disabled|forbidden',
  `triggerState` varchar(16) NOT NULL DEFAULT 'absent' COMMENT '触发器状态：absent|requested|installed|removing|error',
  `triggerNames` text DEFAULT NULL COMMENT '触发器及函数名称 JSON',
  `schemaVersion` int NOT NULL DEFAULT 1 COMMENT '同步结构版本',
  `schemaHash` char(64) NOT NULL DEFAULT '' COMMENT '来源表结构哈希',
  `watermarkID` bigint unsigned NOT NULL DEFAULT 0 COMMENT '增量同步 ID 水位',
  `activeGeneration` bigint unsigned NOT NULL DEFAULT 0 COMMENT '当前已发布 Manifest 版本',
  `status` varchar(16) NOT NULL DEFAULT 'idle' COMMENT '同步状态：idle|queued|running|ready|failed',
  `leaseOwner` varchar(128) DEFAULT NULL COMMENT '当前同步租约持有者',
  `leaseEnd` datetime DEFAULT NULL COMMENT '同步租约到期时间',
  `lastErrorCode` varchar(64) DEFAULT NULL COMMENT '最近失败错误码',
  `lastError` text DEFAULT NULL COMMENT '最近失败错误信息',
  `lastSuccessAt` datetime DEFAULT NULL COMMENT '最近成功同步时间',
  `lastFullAt` datetime DEFAULT NULL COMMENT '最近全量同步时间',
  `editedDate` datetime NOT NULL COMMENT '更新时间',
  `version` int NOT NULL DEFAULT 1 COMMENT '乐观锁版本号',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;
CREATE UNIQUE INDEX `sourceTable` ON `zt_olapsync`(`sourceTable`);
CREATE TABLE IF NOT EXISTS `zt_olapchange` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '自增主键',
  `captureEpoch` bigint unsigned NOT NULL DEFAULT 0 COMMENT '捕获周期',
  `sourceTable` varchar(64) NOT NULL DEFAULT '' COMMENT '同步逻辑表名',
  `sourceID` bigint unsigned NOT NULL DEFAULT 0 COMMENT '业务行主键',
  `operation` char(1) NOT NULL DEFAULT '' COMMENT '操作：U更新，D删除',
  `createdAt` datetime NOT NULL COMMENT '记录创建时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB COMMENT='OLAP更新删除变更队列';
CREATE INDEX `capture_source_id` ON `zt_olapchange`(`captureEpoch`, `sourceTable`, `id`);

DROP TABLE IF EXISTS `zt_log`;
DROP TABLE IF EXISTS `zt_errorlog`;
DROP TABLE IF EXISTS `zt_errorlogreq`;
DROP TABLE IF EXISTS `zt_duckdbqueue`;

CREATE TABLE IF NOT EXISTS `zt_olapsyncrun` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '自增主键',
  `runID` char(36) NOT NULL DEFAULT '' COMMENT '同步运行唯一标识',
  `triggerType` varchar(16) NOT NULL DEFAULT 'manual' COMMENT '触发方式：manual|cron',
  `status` varchar(16) NOT NULL DEFAULT 'queued' COMMENT '运行状态：queued|running|success|failed',
  `items` text DEFAULT NULL COMMENT '分表执行进度 JSON',
  `totalTables` int NOT NULL DEFAULT 0 COMMENT '总表数',
  `completedTables` int NOT NULL DEFAULT 0 COMMENT '已完成表数',
  `failedTables` int NOT NULL DEFAULT 0 COMMENT '失败表数',
  `currentTable` varchar(64) NOT NULL DEFAULT '' COMMENT '当前处理表',
  `currentPhase` varchar(16) NOT NULL DEFAULT '' COMMENT '当前执行阶段',
  `processedRows` bigint unsigned NOT NULL DEFAULT 0 COMMENT '已处理行数',
  `errorCode` varchar(64) DEFAULT NULL COMMENT '失败错误码',
  `errorMessage` text DEFAULT NULL COMMENT '失败错误信息',
  `startedBy` varchar(30) NOT NULL DEFAULT '' COMMENT '触发人',
  `nodeID` varchar(64) NOT NULL DEFAULT '' COMMENT '执行节点标识',
  `startedDate` datetime DEFAULT NULL COMMENT '开始时间',
  `finishedDate` datetime DEFAULT NULL COMMENT '结束时间',
  `createdDate` datetime NOT NULL COMMENT '创建时间',
  `editedDate` datetime NOT NULL COMMENT '更新时间',
  `version` int NOT NULL DEFAULT 1 COMMENT '乐观锁版本号',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;
CREATE UNIQUE INDEX `runID`       ON `zt_olapsyncrun`(`runID`);
CREATE INDEX `status_createdDate` ON `zt_olapsyncrun`(`status`, `createdDate`);

DELETE FROM `zt_cron` WHERE `command` = 'moduleName=bi&methodName=syncParquetFile';
INSERT INTO `zt_cron` (`m`, `h`, `dom`, `mon`, `dow`, `command`, `remark`, `type`, `buildin`, `status`, `lastTime`, `timeout`)
SELECT '*/5', '*', '*', '*', '*', 'moduleName=bi&methodName=syncData', '同步BI分析数据', 'zentao', 1, 'normal', NULL, 7200
WHERE NOT EXISTS (SELECT 1 FROM `zt_cron` WHERE `command` = 'moduleName=bi&methodName=syncData');
DELETE FROM `zt_cron` WHERE `command` = 'moduleName=bi&methodName=processOlapQueue';
DELETE FROM `zt_grouppriv` WHERE `module` = 'bi' AND `method` = 'processOlapQueue';
REPLACE INTO `zt_grouppriv` (`group`, `module`, `method`) VALUES
(1, 'admin', 'olap'),
(1, 'admin', 'ajaxOlapStatus'),
(1, 'admin', 'ajaxOlapRebuild'),
(1, 'admin', 'ajaxOlapTablePolicy'),
(1, 'admin', 'ajaxOlapTriggerRetry');

ALTER TABLE `zt_chart` ADD COLUMN `duckdbSql` mediumtext NULL AFTER `sql`;
ALTER TABLE `zt_pivotspec` ADD COLUMN `duckdbSql` mediumtext NULL AFTER `sql`;
ALTER TABLE `zt_dataview` ADD COLUMN `duckdbSql` mediumtext NULL AFTER `sql`;

INSERT INTO `zt_cron` (`m`, `h`, `dom`, `mon`, `dow`, `command`, `remark`, `type`, `buildin`, `status`, `lastTime`, `timeout`)
SELECT '30', '*', '*', '*', '*', 'moduleName=cron&methodName=pruneQueueHistory', '清理定时任务执行历史', 'zentao', 1, 'normal', NULL, 300
WHERE NOT EXISTS (SELECT 1 FROM `zt_cron` WHERE `command` = 'moduleName=cron&methodName=pruneQueueHistory');

UPDATE `zt_queueexec`
SET `result` = 'failed',
    `errorCode` = 'framework_error'
WHERE `result` = 'success'
  AND `errorMessage` LIKE '%ERROR:% in % on line %'
  AND `errorMessage` LIKE '%last called by %';

UPDATE `zt_queue` AS `q`
INNER JOIN `zt_queueexec` AS `e` ON `e`.`queueID` = `q`.`id`
SET `q`.`status` = 'failed',
    `q`.`lastErrorCode` = 'framework_error',
    `q`.`lastError` = LEFT(`e`.`errorMessage`, 8000),
    `q`.`finishedDate` = COALESCE(`q`.`finishedDate`, `q`.`editedDate`),
    `q`.`version` = `q`.`version` + 1
WHERE `q`.`status` = 'succeeded'
  AND `e`.`result` = 'failed'
  AND `e`.`errorCode` = 'framework_error';

UPDATE `zt_pivot` AS t1
LEFT JOIN `zt_pivotspec` AS t2  ON t1.id = t2.pivot and t1.version = t2.version
SET t2.`sql` = 'SELECT\n  t1.name AS  \"产品\",\n  IFNULL(t2.name, \'/\') AS \"一级项目集\",\n  IFNULL(t3.name, \'/\') AS \"产品线\",\n  IFNULL(t6.exfixedstorys, 0) AS \"研发完成需求数\",\n  round(IFNULL(t6.exfixedstorysmate, 0),3) AS \"研发完成需求规模数\",\n  IFNULL(t8.storycases, 0) AS \"需求用例数\",\n  round(storycases/exfixedstorysmate,3) AS \"用例密度\",\n  round(IFNULL(t10.casestorys/t6.exfixedstorys,0),3) AS \"用例覆盖率\",\n  IFNULL(t7.bug, 0) AS \"Bug数\",\n  IFNULL(t7.effbugs, 0) AS \"有效Bug数\",\n  IFNULL(t7.severity12bugs, 0) AS \"严重程度为1，2的Bug数\",\n  round(bug/exfixedstorysmate,3) AS \"Bug密度\",\n  IFNULL(t7.fixedbugs, 0) AS \"修复Bug数\",\n  round(t7.fixedbugs/bug,3) \"Bug修复率\"\nFROM\n  zt_product AS t1\n  LEFT JOIN zt_project AS t2 ON t1.program = t2.id AND t2.type = \'program\' AND t2.grade = 1\n  LEFT JOIN zt_module AS t3 ON t1.line = t3.id AND t3.type = \'line\'\n  LEFT JOIN (\n  SELECT\n  product,\n  count(id) exfixedstorys,\n  sum(estimate) exfixedstorysmate\n  FROM zt_story\n  WHERE deleted = \'0\'  and (stage in (\'developed\',\'testing\',\'verfied\',\'released\') or (status=\'closed\' and closedReason=\'done\'))\n  GROUP BY product) AS t6 ON t1.id = t6.product\n  LEFT JOIN (SELECT product, COUNT(id)  AS bug,\n  SUM(case when  resolution in (\'fixed\',\'postponed\') or status=\'active\' then 1 else 0 end) effbugs,\n  SUM(CASE WHEN  resolution=\'fixed\' then 1 else 0 end) fixedbugs,\n  SUM(CASE WHEN severity in (1,2) then 1 else 0 end) severity12bugs\n  FROM zt_bug WHERE deleted = \'0\' GROUP BY product) AS t7 ON t1.id = t7.product\n  LEFT JOIN (SELECT product, COUNT(id) AS storycases FROM zt_case WHERE deleted=\'0\' GROUP BY product) AS t8 ON t1.id=t8.product\n  LEFT JOIN (\n   select\n   t9.product,\n   count(t9.story) casestorys\n   from(\n     SELECT\n     zt_case.product,zt_case.story\n     FROM zt_case\n     left join zt_story\n     on zt_case.story=zt_story.id\n     WHERE zt_case.deleted=\'0\' and zt_case.story !=\'0\' and zt_story.deleted=\'0\' and  (zt_story.stage in (\'developed\',\'testing\',\'verfied\',\'released\') or (zt_story.status=\'closed\' and zt_story.closedReason=\'done\'))\n     GROUP BY product, story) t9\n     group by product) t10\n     on t1.id=t10.product\nWHERE t1.deleted = \'0\' AND t1.status != \'closed\' AND t1.shadow = \'0\'AND t1.vision = \'rnd\'\nORDER BY t1.order',
t2.`fields` = '{\"\\u4ea7\\u54c1\":{\"name\":\"\\u4ea7\\u54c1\",\"object\":\"story\",\"field\":\"\\u4ea7\\u54c1\",\"type\":\"string\"},\"\\u4e00\\u7ea7\\u9879\\u76ee\\u96c6\":{\"name\":\"\\u4e00\\u7ea7\\u9879\\u76ee\\u96c6\",\"object\":\"story\",\"field\":\"\\u4e00\\u7ea7\\u9879\\u76ee\\u96c6\",\"type\":\"string\"},\"\\u4ea7\\u54c1\\u7ebf\":{\"name\":\"\\u4ea7\\u54c1\\u7ebf\",\"object\":\"story\",\"field\":\"\\u4ea7\\u54c1\\u7ebf\",\"type\":\"string\"},\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u6570\":{\"name\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u6570\",\"object\":\"story\",\"field\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u6570\",\"type\":\"string\"},\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u89c4\\u6a21\\u6570\":{\"name\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u89c4\\u6a21\\u6570\",\"object\":\"story\",\"field\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u89c4\\u6a21\\u6570\",\"type\":\"number\"},\"\\u9700\\u6c42\\u7528\\u4f8b\\u6570\":{\"name\":\"\\u9700\\u6c42\\u7528\\u4f8b\\u6570\",\"object\":\"story\",\"field\":\"\\u9700\\u6c42\\u7528\\u4f8b\\u6570\",\"type\":\"string\"},\"\\u7528\\u4f8b\\u5bc6\\u5ea6\":{\"name\":\"\\u7528\\u4f8b\\u5bc6\\u5ea6\",\"object\":\"story\",\"field\":\"\\u7528\\u4f8b\\u5bc6\\u5ea6\",\"type\":\"number\"},\"\\u7528\\u4f8b\\u8986\\u76d6\\u7387\":{\"name\":\"\\u7528\\u4f8b\\u8986\\u76d6\\u7387\",\"object\":\"story\",\"field\":\"\\u7528\\u4f8b\\u8986\\u76d6\\u7387\",\"type\":\"number\"},\"Bug\\u6570\":{\"name\":\"Bug\\u6570\",\"object\":\"story\",\"field\":\"Bug\\u6570\",\"type\":\"string\"},\"\\u6709\\u6548Bug\\u6570\":{\"name\":\"\\u6709\\u6548Bug\\u6570\",\"object\":\"story\",\"field\":\"\\u6709\\u6548Bug\\u6570\",\"type\":\"number\"},\"\\u4e25\\u91cd\\u7a0b\\u5ea6\\u4e3a1\\uff0c2\\u7684Bug\\u6570\":{\"name\":\"\\u4e25\\u91cd\\u7a0b\\u5ea6\\u4e3a1\\uff0c2\\u7684Bug\\u6570\",\"object\":\"story\",\"field\":\"\\u4e25\\u91cd\\u7a0b\\u5ea6\\u4e3a1\\uff0c2\\u7684Bug\\u6570\",\"type\":\"number\"},\"Bug\\u5bc6\\u5ea6\":{\"name\":\"Bug\\u5bc6\\u5ea6\",\"object\":\"story\",\"field\":\"Bug\\u5bc6\\u5ea6\",\"type\":\"number\"},\"\\u4fee\\u590dBug\\u6570\":{\"name\":\"\\u4fee\\u590dBug\\u6570\",\"object\":\"story\",\"field\":\"\\u4fee\\u590dBug\\u6570\",\"type\":\"number\"},\"Bug\\u4fee\\u590d\\u7387\":{\"name\":\"Bug\\u4fee\\u590d\\u7387\",\"object\":\"story\",\"field\":\"Bug\\u4fee\\u590d\\u7387\",\"type\":\"number\"}}',
t2.`langs` = '{\"product\":{\"zh-cn\":\"\\u4ea7\\u54c1\",\"zh-tw\":\"\\u4ea7\\u54c1\",\"en\":\"product\"},\"topprogram\":{\"zh-cn\":\"\\u4e00\\u7ea7\\u9879\\u76ee\\u96c6\",\"zh-tw\":\"\\u4e00\\u7ea7\\u9879\\u76ee\\u96c6\",\"en\":\"topprogram\"},\"productline\":{\"zh-cn\":\"\\u4ea7\\u54c1\\u7ebf\",\"zh-tw\":\"\\u4ea7\\u54c1\\u7ebf\",\"en\":\"productline\"},\"exfixedstorys\":{\"zh-cn\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u6570\",\"zh-tw\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u6570\",\"en\":\"exfixedstorys\"},\"exfixedstorysmate\":{\"zh-cn\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u89c4\\u6a21\\u6570\",\"zh-tw\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u89c4\\u6a21\\u6570\",\"en\":\"exfixedstorysmate\"},\"storycases\":{\"zh-cn\":\"\\u9700\\u6c42\\u7528\\u4f8b\\u6570\",\"zh-tw\":\"\\u9700\\u6c42\\u7528\\u4f8b\\u6570\",\"en\":\"storycases\"},\"casedensity\":{\"zh-cn\":\"\\u7528\\u4f8b\\u5bc6\\u5ea6\",\"zh-tw\":\"\\u7528\\u4f8b\\u5bc6\\u5ea6\",\"en\":\"casedensity\"},\"casecoveragerate\":{\"zh-cn\":\"\\u7528\\u4f8b\\u8986\\u76d6\\u7387\",\"zh-tw\":\"\\u7528\\u4f8b\\u8986\\u76d6\\u7387\",\"en\":\"casecoveragerate\"},\"bugs\":{\"zh-cn\":\"Bug\\u6570\",\"zh-tw\":\"Bug\\u6570\",\"en\":\"bugs\"},\"effectivebugs\":{\"zh-cn\":\"\\u6709\\u6548Bug\\u6570\",\"zh-tw\":\"\\u6709\\u6548Bug\\u6570\",\"en\":\"effectviebugs\"},\"severity12bugs\":{\"zh-cn\":\"\\u4e25\\u91cd\\u7a0b\\u5ea6\\u4e3a1\\uff0c2\\u7684Bug\\u6570\",\"zh-tw\":\"\\u4e25\\u91cd\\u7a0b\\u5ea6\\u4e3a1\\uff0c2\\u7684Bug\\u6570\",\"en\":\"severity12bugs\"},\"bugdensity\":{\"zh-cn\":\"Bug\\u5bc6\\u5ea6\",\"zh-tw\":\"Bug\\u5bc6\\u5ea6\",\"en\":\"bugdensity\"},\"fixedbugs\":{\"zh-cn\":\"\\u4fee\\u590dBug\\u6570\",\"zh-tw\":\"\\u4fee\\u590dBug\\u6570\",\"en\":\"fixedbugs\"},\"fixedbugsrate\":{\"zh-cn\":\"Bug\\u4fee\\u590d\\u7387\",\"zh-tw\":\"Bug\\u4fee\\u590d\\u7387\",\"en\":\"fixedbugsrate\"}}',
t2.`settings` = '{\"columns\":[{\"field\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u6570\",\"stat\":\"sum\",\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u89c4\\u6a21\\u6570\",\"stat\":\"sum\",\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"\\u9700\\u6c42\\u7528\\u4f8b\\u6570\",\"stat\":\"sum\",\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"\\u7528\\u4f8b\\u5bc6\\u5ea6\",\"stat\":\"sum\",\"showStat\":0,\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"\\u7528\\u4f8b\\u8986\\u76d6\\u7387\",\"stat\":\"sum\",\"showStat\":0,\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"Bug\\u6570\",\"stat\":\"sum\",\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"\\u6709\\u6548Bug\\u6570\",\"stat\":\"sum\",\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"\\u4e25\\u91cd\\u7a0b\\u5ea6\\u4e3a1\\uff0c2\\u7684Bug\\u6570\",\"stat\":\"sum\",\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"Bug\\u5bc6\\u5ea6\",\"stat\":\"sum\",\"showStat\":0,\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"\\u4fee\\u590dBug\\u6570\",\"stat\":\"sum\",\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"Bug\\u4fee\\u590d\\u7387\",\"stat\":\"sum\",\"showStat\":0,\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"}],\"columnTotal\":\"noShow\",\"group1\":\"\\u4e00\\u7ea7\\u9879\\u76ee\\u96c6\",\"group3\":\"\\u4ea7\\u54c1\\u7ebf\",\"group2\":\"\\u4ea7\\u54c1\",\"lastStep\":\"4\"}'
WHERE t1.`dimension`=3 AND t1.`code`='productBugSummary';

ALTER TABLE `zt_chart` ADD COLUMN `prompt` text DEFAULT NULL COMMENT '生成SQL的自然语言描述' AFTER `sql`;
ALTER TABLE `zt_pivotspec` ADD COLUMN `prompt` text DEFAULT NULL COMMENT '生成SQL的自然语言描述' AFTER `sql`;
ALTER TABLE `zt_dataview` ADD COLUMN `prompt` text DEFAULT NULL COMMENT '生成SQL的自然语言描述' AFTER `sql`;

UPDATE `zt_chart` SET `sql` = 'SELECT id FROM zt_project WHERE type=\'project\' AND `status`!=\'closed\' AND deleted=\'0\' AND `isTpl` = \'0\' AND (`vision` = \'rnd\' OR `vision` IS NULL)' WHERE `code` = 'macro_countProject_undone';
UPDATE `zt_chart` SET `sql` = 'SELECT t1.id FROM zt_productplan AS t1 LEFT JOIN zt_product AS t2 ON t1.product = t2.id WHERE t1.deleted = \'0\' AND t2.deleted = \'0\' AND (t2.`vision` LIKE \'%rnd%\' OR t2.`vision` IS NULL) AND NOT ((t1.`status` = \'closed\' AND t1.`closedReason` = \'done\') OR t1.`status` = \'done\')' WHERE `code` = 'macro_countPlan_undone';
UPDATE `zt_chart` SET `sql` = 'SELECT t1.id FROM zt_task AS t1 LEFT JOIN zt_project AS t2 ON t1.execution = t2.id LEFT JOIN zt_project AS t3 ON t2.project = t3.id WHERE t2.type IN (\'sprint\', \'kanban\', \'stage\') AND t1.`isTpl` = \'0\' AND t1.deleted = \'0\' AND t2.deleted = \'0\' AND t3.deleted = \'0\' AND (t1.`vision` = \'rnd\' OR t1.`vision` IS NULL) AND t1.`status` NOT IN (\'closed\', \'cancel\', \'done\')' WHERE `code` = 'macro_countTask_undone';

-- 将历史头像附件绑定到上传用户。Bind historical avatar files to their uploader.
UPDATE `zt_file`
SET `objectID` = (
    SELECT `id`
    FROM `zt_user`
    WHERE `account` = `zt_file`.`addedBy`
)
WHERE `objectType` = 'avatar'
  AND `objectID` = 0
  AND `addedBy` <> ''
  AND EXISTS (
      SELECT 1
      FROM `zt_user`
      WHERE `account` = `zt_file`.`addedBy`
  );
