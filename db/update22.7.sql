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

INSERT INTO `zt_grouppriv` (`group`, `module`, `method`) SELECT `group`, 'task', 'batchRecordWorkhour' FROM `zt_grouppriv` WHERE `module` = 'task' AND `method` = 'recordWorkhour';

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
