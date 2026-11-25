DROP TABLE IF EXISTS `zt_log`;

DROP TABLE IF EXISTS `zt_errorlog`;

DROP TABLE IF EXISTS `zt_errorlogreq`;

CREATE TABLE IF NOT EXISTS `zt_kanbangrouporder` (
  `id` int unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `account` varchar(30) NOT NULL DEFAULT '' COMMENT '用户名',
  `region` int unsigned NOT NULL DEFAULT 0 COMMENT '区域ID',
  `orders` varchar(255) NOT NULL DEFAULT '' COMMENT '泳道组ID顺序',
  `createdBy` varchar(30) NOT NULL DEFAULT '' COMMENT '创建人',
  `createdDate` datetime DEFAULT NULL COMMENT '创建时间',
  `editedBy` varchar(30) NOT NULL DEFAULT '' COMMENT '编辑人',
  `editedDate` datetime NULL COMMENT '编辑时间',
  `deletedBy` varchar(30) NOT NULL DEFAULT '' COMMENT '删除人',
  `deletedDate` datetime DEFAULT NULL COMMENT '删除时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_account_region` (`account`, `region`),
  KEY `idx_region` (`region`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `zt_kanbanlaneorder` (
  `id` int unsigned NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `account` varchar(30) NOT NULL DEFAULT '' COMMENT '用户名',
  `execution` int unsigned NOT NULL DEFAULT 0 COMMENT '执行ID',
  `orders` varchar(255) NOT NULL DEFAULT '' COMMENT '泳道ID顺序',
  `createdBy` varchar(30) NOT NULL DEFAULT '' COMMENT '创建人',
  `createdDate` datetime DEFAULT NULL COMMENT '创建时间',
  `editedBy` varchar(30) NOT NULL DEFAULT '' COMMENT '编辑人',
  `editedDate` datetime NULL COMMENT '编辑时间',
  `deletedBy` varchar(30) NOT NULL DEFAULT '' COMMENT '删除人',
  `deletedDate` datetime DEFAULT NULL COMMENT '删除时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_account_execution` (`account`, `execution`),
  KEY `idx_execution` (`execution`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `zt_olapsync` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '自增主键',
  `sourceTable` varchar(64) NOT NULL DEFAULT '' COMMENT '同步逻辑表名',
  `sourceType` varchar(16) NOT NULL DEFAULT 'builtin' COMMENT '来源类型：builtin|workflow',
  `syncMode` varchar(16) NOT NULL DEFAULT 'snapshot' COMMENT '同步模式：snapshot|append|rewrite',
  `schemaVersion` int NOT NULL DEFAULT 1 COMMENT '同步结构版本',
  `schemaHash` char(64) NOT NULL DEFAULT '' COMMENT '来源表结构哈希',
  `watermarkID` bigint unsigned NOT NULL DEFAULT 0 COMMENT '增量同步 ID 水位',
  `watermarkTime` datetime DEFAULT NULL COMMENT '增量同步时间水位',
  `activeGeneration` bigint unsigned NOT NULL DEFAULT 0 COMMENT '当前已发布 Manifest 版本',
  `status` varchar(16) NOT NULL DEFAULT 'idle' COMMENT '同步状态：idle|queued|running|ready|failed',
  `leaseOwner` varchar(128) DEFAULT NULL COMMENT '当前同步租约持有者',
  `leaseEnd` datetime DEFAULT NULL COMMENT '同步租约到期时间',
  `lastErrorCode` varchar(64) DEFAULT NULL COMMENT '最近失败错误码',
  `lastError` text DEFAULT NULL COMMENT '最近失败错误信息',
  `lastSuccessAt` datetime DEFAULT NULL COMMENT '最近成功同步时间',
  `lastFullAt` datetime DEFAULT NULL COMMENT '最近全量同步时间',
  `version` int NOT NULL DEFAULT 1 COMMENT '乐观锁版本号',
  `createdBy` varchar(30) NOT NULL DEFAULT '' COMMENT '创建人',
  `createdDate` datetime DEFAULT NULL COMMENT '创建时间',
  `editedBy` varchar(30) NOT NULL DEFAULT '' COMMENT '编辑人',
  `editedDate`  datetime DEFAULT NULL COMMENT '编辑时间',
  `deletedBy` varchar(30) NOT NULL DEFAULT '' COMMENT '删除人',
  `deletedDate` datetime DEFAULT NULL COMMENT '删除时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `sourceTable` (`sourceTable`)
) ENGINE=InnoDB;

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
  `version` int NOT NULL DEFAULT 1 COMMENT '乐观锁版本号',
  `createdBy` varchar(30) NOT NULL DEFAULT '' COMMENT '创建人',
  `createdDate` datetime DEFAULT NULL COMMENT '创建时间',
  `editedBy` varchar(30) NOT NULL DEFAULT '' COMMENT '编辑人',
  `editedDate` datetime DEFAULT NULL COMMENT '编辑时间',
  `deletedBy` varchar(30) NOT NULL DEFAULT '' COMMENT '删除人',
  `deletedDate` datetime DEFAULT NULL COMMENT '删除时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `runID` (`runID`),
  KEY `status_createdDate` (`status`, `createdDate`)
) ENGINE=InnoDB;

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
  `createdBy` varchar(30) NOT NULL DEFAULT '' COMMENT '创建人',
  `createdDate` datetime DEFAULT NULL COMMENT '创建时间',
  `editedBy` varchar(30) NOT NULL DEFAULT '' COMMENT '编辑人',
  `editedDate` datetime DEFAULT NULL COMMENT '编辑时间',
  `deletedBy` varchar(30) NOT NULL DEFAULT '' COMMENT '删除人',
  `deletedDate` datetime DEFAULT NULL COMMENT '删除时间',
  PRIMARY KEY (`id`),
  KEY `queueID_attempt` (`queueID`, `attempt`)
) ENGINE=InnoDB COMMENT='任务队列执行记录表';

CREATE TABLE IF NOT EXISTS `zt_relationexternaldata` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL DEFAULT '',
  `content` text DEFAULT NULL COMMENT '外部系统数据内容',
  `createdBy` varchar(30) NOT NULL DEFAULT '' COMMENT '创建人',
  `createdDate` datetime DEFAULT NULL COMMENT '创建时间',
  `editedBy` varchar(30) NOT NULL DEFAULT '' COMMENT '编辑人',
  `editedDate` datetime DEFAULT NULL COMMENT '编辑时间',
  `deletedBy` varchar(30) NOT NULL DEFAULT '' COMMENT '删除人',
  `deletedDate` datetime DEFAULT NULL COMMENT '删除时间',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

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
  `createdBy` varchar(30) NOT NULL DEFAULT '' COMMENT '创建人',
  `createdDate` datetime DEFAULT NULL COMMENT '创建时间',
  `editedBy` varchar(30) NOT NULL DEFAULT '' COMMENT '编辑人',
  `editedDate`  datetime DEFAULT NULL COMMENT '编辑时间',
  `deletedBy` varchar(30) NOT NULL DEFAULT '' COMMENT '删除人',
  `deletedDate` datetime DEFAULT NULL COMMENT '删除时间',
  PRIMARY KEY (`id`),
  UNIQUE KEY `nodeID` (`nodeID`),
  KEY `nodeType_profile` (`nodeType`, `profileTime`)
) ENGINE=InnoDB COMMENT='服务节点与任务租约表';

ALTER TABLE `zt_acl`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_activity`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_ai_agent`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_ai_agentfield`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_ai_agentrole`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_ai_assistant`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_ai_chat`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否已删除' AFTER `deletedDate`;

ALTER TABLE `zt_ai_knowledgeitem`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否已删除' AFTER `deletedDate`;

ALTER TABLE `zt_ai_knowledgelib`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否已删除' AFTER `deletedDate`;

ALTER TABLE `zt_ai_message`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_ai_miniprogram`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_ai_miniprogramfield`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_ai_miniprogramstar`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_ai_model`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_ai_procedure`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否删除（进入回收站）' AFTER `deletedDate`;

ALTER TABLE `zt_ai_procedurerun`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否删除' AFTER `deletedDate`;

ALTER TABLE `zt_ai_procedurestep`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_ai_skill`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否删除' AFTER `deletedDate`;

ALTER TABLE `zt_ai_task`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否已删除' AFTER `deletedDate`;

ALTER TABLE `zt_ai_teammate`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否已删除' AFTER `deletedDate`;

ALTER TABLE `zt_ai_timerlog`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否删除' AFTER `deletedDate`;

ALTER TABLE `zt_ai_timerqueue`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_ai_useragent`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_ai_vectorqueue`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_api`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `addedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `addedDate` `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_api_lib_release`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `addedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `addedDate` `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_apispec`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `addedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `addedDate` `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_apistruct`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `addedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `addedDate` `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_apistruct_spec`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `addedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `addedDate` `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_approval`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_approvalflow`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_approvalflowobject`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_approvalflowspec`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_approvalnode`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  ADD `timeoutReject` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否开启超时自动拒绝',
  ADD `timeout` int unsigned NOT NULL DEFAULT 24 COMMENT '超时时间',
  ADD `timeoutUnit` varchar(10) NOT NULL DEFAULT 'hour' COMMENT '超时单位',
  ADD `startedDate` datetime NULL COMMENT '进入节点时间';

ALTER TABLE `zt_approvalobject`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_approvalrole`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_art`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否删除' AFTER `deletedDate`;

ALTER TABLE `zt_artifactrepo`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_assetlib`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_attend`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_attendstat`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_auditcl`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_auditplan`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否删除' AFTER `deletedDate`;

ALTER TABLE `zt_auditresult`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_automation`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_basicmeas`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_block`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_branch`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_budget`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_bug`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `openedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `openedDate` `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  ADD KEY `editedDate` (`editedDate`),
  ADD KEY `createdDate` (`createdDate`),
  ADD KEY `deletedDate` (`deletedDate`),
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_build`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_burn`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_case`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `openedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `openedDate` `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  ADD KEY `editedDate` (`editedDate`),
  ADD KEY `createdDate` (`createdDate`),
  ADD KEY `deletedDate` (`deletedDate`),
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_casespec`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_casestep`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_cfd`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_chart`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  ADD COLUMN `duckdbSql` mediumtext NULL AFTER `sql`,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_charter`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_charterproduct`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_cmcl`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_company`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_config`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_cron`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_dataset`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_dataview`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  ADD COLUMN `duckdbSql` mediumtext NULL AFTER `sql`,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_decision`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` enum('0','1') NOT NULL DEFAULT '0' AFTER `deletedDate`;

ALTER TABLE `zt_deliverable`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` enum('0','1') NOT NULL DEFAULT '0' AFTER `deletedDate`;

ALTER TABLE `zt_deliverablestage`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_demand`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_demandpool`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_demandreview`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_demandspec`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_deploy`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_deployproduct`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_deploystep`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_dept`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_design`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_designspec`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_dimension`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_doc`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `addedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `addedDate` `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  ADD KEY `editedDate` (`editedDate`),
  ADD KEY `createdDate` (`createdDate`),
  ADD KEY `deletedDate` (`deletedDate`),
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_docaction`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_docblock`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_doccontent`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `addedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `addedDate` `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_doclib`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `addedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `addedDate` `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_durationestimation`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_effort`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_entry`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_expect`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_extension`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_extuser`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_faq`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_feedback`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `openedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `openedDate` `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_feedbackview`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_file`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `addedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `addedDate` `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_gapanalysis`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_group`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_grouppriv`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_holiday`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_host`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_image`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_instance`
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_intervention`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_issue`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_kanban`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  ADD COLUMN `limitWIP` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否限制在制品数量' AFTER `showWIP`,
  ADD `backgroundPattern` int unsigned NOT NULL DEFAULT 0 COMMENT '泳道背景色规则' AFTER `alignment`,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_kanbancard`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_kanbancell`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_kanbancolumn`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  ADD `backgroundColor` char(7) NOT NULL DEFAULT '' COMMENT '列背景色' AFTER `color`,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_kanbangroup`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_kanbanlane`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_kanbanlinks`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_kanbanregion`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_kanbanspace`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_lang`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_leave`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_lieu`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_mark`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_market`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `openedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `openedDate` `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_marketreport`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `openedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `openedDate` `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_measqueue`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_meastemplate`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_meeting`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_meetingroom`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_metric`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_module`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_nc`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_notify`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_oauth`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_object`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_opportunity`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_overtime`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_pi`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否删除' AFTER `deletedDate`;

ALTER TABLE `zt_piexecution`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_pistory`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_pivot`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_pivotdrill`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_pivotspec`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  ADD COLUMN `duckdbSql` mediumtext NULL AFTER `sql`,
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_planstory`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_practice`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_process`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_product`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_productplan`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_programactivity`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_programoutput`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_programprocess`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_programreport`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_project`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `openedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `openedDate` `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  ADD KEY `editedDate` (`editedDate`),
  ADD KEY `createdDate` (`createdDate`),
  ADD KEY `deletedDate` (`deletedDate`),
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_projectadmin`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_projectcase`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_projectchange`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  ADD COLUMN `tasks` text DEFAULT NULL COMMENT '关联验收任务' AFTER `deliverableVersion`,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint(1) NOT NULL DEFAULT 0 COMMENT '是否删除' AFTER `deletedDate`;

ALTER TABLE `zt_projectdeliverable`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_projectproduct`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_projectspec`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_projectstory`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_relation`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  ADD COLUMN `system` tinyint unsigned DEFAULT NULL COMMENT '是否为系统自动创建的关联关系' AFTER `BVersion`;

ALTER TABLE `zt_relationoftasks`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_release`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_releaserelated`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_report`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `addedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `addedDate` `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_researchplan`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_researchreport`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_review`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` enum('0','1') NOT NULL DEFAULT '0' AFTER `deletedDate`;

ALTER TABLE `zt_reviewcl`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_reviewdeliverable`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否删除' AFTER `deletedDate`;

ALTER TABLE `zt_reviewissue`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  DROP COLUMN `opinionDate`,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_reviewlist`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_reviewresult`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_risk`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_riskissue`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_roadmap`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_roadmapstory`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_rule`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_rulequeue`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_scene`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `openedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `openedDate` `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_score`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_screen`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_searchdict`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_searchindex`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `addedDate` `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_serverroom`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_solutions`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `addedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `addedDate` `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_sqlbuilder`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_sqlview`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_stage`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_stakeholder`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_story`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `openedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `openedDate` `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  ADD KEY `editedDate` (`editedDate`),
  ADD KEY `createdDate` (`createdDate`),
  ADD KEY `deletedDate` (`deletedDate`),
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_storyestimate`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `openedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `openedDate` `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_storygrade`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_storyreview`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_storyspec`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_storystage`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_suitecase`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_system`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_task`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `openedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `openedDate` `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  ADD KEY `editedDate` (`editedDate`),
  ADD KEY `createdDate` (`createdDate`),
  ADD KEY `deletedDate` (`deletedDate`),
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_taskestimate`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_taskspec`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_taskteam`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_team`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_teamgroup`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否删除' AFTER `deletedDate`;

ALTER TABLE `zt_testreport`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_testresult`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_testrun`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  ADD `order` int unsigned NOT NULL DEFAULT 0 COMMENT '顺序' AFTER `status`,
  ADD KEY `editedDate` (`editedDate`),
  ADD KEY `createdDate` (`createdDate`),
  ADD KEY `deletedDate` (`deletedDate`);

ALTER TABLE `zt_testsuite`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `addedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `addedDate` `createdDate` datetime DEFAULT NULL,
  CHANGE COLUMN `lastEditedBy` `editedBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `lastEditedDate` `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_testtask`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否删除' AFTER `deletedDate`;

ALTER TABLE `zt_testtaskproduct`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_ticket`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  CHANGE COLUMN `openedBy` `createdBy` varchar(30) NOT NULL DEFAULT '',
  CHANGE COLUMN `openedDate` `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_ticketrelation`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_ticketsource`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_todo`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_traincategory`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_traincontents`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_traincourse`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_trainplan`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_trainrecords`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_trip`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_user`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_usercontact`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_usergroup`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_userquery`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_usertpl`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_userview`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_webhook`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_weeklyreport`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_workestimation`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_workflow`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  ADD `aiSession` varchar(64) NOT NULL DEFAULT '' COMMENT 'AI 会话ID' AFTER `vision`,
  ADD `aiSpecHash` text DEFAULT NULL COMMENT 'AI 规范文件的版本与文件哈希' AFTER `aiSession`,
  ADD `aiModel` varchar(64) NOT NULL DEFAULT '' COMMENT 'AI 会话使用的模型' AFTER `aiSpecHash`,
  ADD `aiDraft` mediumtext DEFAULT NULL COMMENT 'AI 生成的草稿：输入、定义与生成进度' AFTER `aiModel`,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_workflowaction`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  ADD `icon` varchar(30) NOT NULL DEFAULT '' AFTER `name`,
  ADD `showType` varchar(10) NOT NULL DEFAULT 'text' AFTER `icon`,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_workflowdatasource`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_workflowfield`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  ADD `optionColors` text DEFAULT NULL AFTER `options`,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_workflowgroup`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

ALTER TABLE `zt_workflowlabel`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_workflowlayout`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_workflowlinkdata`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_workflowrelation`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_workflowrelationlayout`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_workflowreport`
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL;

ALTER TABLE `zt_workflowrule`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_workflowsql`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_workflowui`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_workflowversion`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `createdDate` datetime DEFAULT NULL,
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL;

ALTER TABLE `zt_zoutput`
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  MODIFY COLUMN `editedDate` datetime DEFAULT NULL,
  MODIFY COLUMN `deleted` tinyint unsigned NOT NULL DEFAULT 0 AFTER `deletedDate`;

UPDATE zt_workflowgroup SET `disabledFeatures` = CONCAT(`disabledFeatures`, ',needChange,needConfirm,') WHERE CONCAT(',', `disabledFeatures`, ',') LIKE '%,change,%' AND `projectModel` = 'ipd';

REPLACE INTO `zt_lang` (`lang`, `module`, `section`, `key`, `value`, `system`, `vision`) VALUES
('zh-cn', 'custom', 'relationList', '3', '{"relation":"重复","relativeRelation":"重复"}', '0', 'all'),
('en', 'custom', 'relationList', '3', '{"relation":"Repetition","relativeRelation":"Repetition"}', '0', 'all'),
('de', 'custom', 'relationList', '3', '{"relation":"Repetition","relativeRelation":"Repetition"}', '0', 'all'),
('fr', 'custom', 'relationList', '3', '{"relation":"Repetition","relativeRelation":"Repetition"}', '0', 'all'),
('zh-tw', 'custom', 'relationList', '3', '{"relation":"重複","relativeRelation":"重複"}', '0', 'all');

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

REPLACE INTO `zt_grouppriv` (`group`, `module`, `method`) SELECT `group`, 'workflow', 'createByAi' FROM `zt_grouppriv` WHERE `module` = 'workflow' AND `method` = 'create';

UPDATE `zt_testrun` SET `order` = `id`;

REPLACE INTO `zt_ai_agent` (`id`, `code`, `type`, `name`, `desc`, `model`, `knowledgeLib`, `skill`, `module`, `displayPosition`, `actionPurpose`, `operation`, `cycleType`, `cycleConfig`, `notifyRule`, `source`, `targetForm`, `purpose`, `elaboration`, `role`, `characterization`, `status`, `createdBy`, `createdDate`, `editedBy`, `editedDate`, `lastRunDate`, `deleted`) VALUES
(120,	'',	'coding',	'Bug修改',	NULL,	'',	'',	'',	'bug',	'detail',	'coding',	'',	'',	NULL,	NULL,	',bug.id,bug.project,bug.product,bug.branch,bug.module,bug.execution,bug.plan,bug.story,bug.task,bug.toTask,bug.toStory,bug.title,bug.keywords,bug.severity,bug.pri,bug.type,bug.os,bug.browser,bug.hardware,bug.found,bug.steps,bug.status,bug.color,bug.confirmed,bug.activatedCount,bug.activatedDate,bug.feedbackBy,bug.notifyEmail,bug.mailto,bug.createdBy,bug.createdDate,bug.openedBuild,bug.assignedTo,bug.assignedDate,bug.deadline,bug.resolvedBy,bug.resolution,bug.resolvedBuild,bug.resolvedDate,bug.closedBy,bug.closedDate,bug.duplicateBug,bug.case,bug.caseVersion,bug.result,bug.repo,bug.mr,bug.entry,bug.lines,bug.v1,bug.v2,bug.repoType,bug.issueKey,bug.testtask,bug.editedBy,bug.editedDate,',	'empty.empty',	'根据Bug信息和Bug修改方案修改Bug修改bug，修改完成后告诉用户。',	NULL,	'你是一个资深开发。',	NULL,	'active',	'admin',	'2026-08-26 18:39:58',	'admin',	'2026-08-26 18:40:46',	NULL,	0),
(121,	'',	'coding',	'Bug自测清单',	NULL,	'',	'',	'',	'bug',	'detail',	'coding',	'',	'',	NULL,	NULL,	',bug.id,bug.project,bug.product,bug.branch,bug.module,bug.execution,bug.plan,bug.story,bug.task,bug.toTask,bug.toStory,bug.title,bug.keywords,bug.severity,bug.pri,bug.type,bug.os,bug.browser,bug.hardware,bug.found,bug.steps,bug.status,bug.color,bug.confirmed,bug.activatedCount,bug.activatedDate,bug.feedbackBy,bug.notifyEmail,bug.mailto,bug.createdBy,bug.createdDate,bug.openedBuild,bug.assignedTo,bug.assignedDate,bug.deadline,bug.resolvedBy,bug.resolution,bug.resolvedBuild,bug.resolvedDate,bug.closedBy,bug.closedDate,bug.duplicateBug,bug.case,bug.caseVersion,bug.result,bug.repo,bug.mr,bug.entry,bug.lines,bug.v1,bug.v2,bug.repoType,bug.issueKey,bug.testtask,bug.editedBy,bug.editedDate,',	'empty.empty',	'你刚刚修复了这个的 Bug，请先回顾你的实际代码改动（包括修改的文件、函数、涉及的数据和权限逻辑），再生成一份《自测验收清单》，供用户在手动测试时逐条勾选确认。\n\n清单要求：\n按四类组织：修复验证（原 Bug 是否真的修好）、回归测试（关联功能不受影响）、边界/异常（空值、极端输入、重复操作、中断操作等）、数据/权限（如适用）。\n每条测试项包含三要素：操作步骤、预期结果、通过/不通过（留空勾选）。步骤要具体到能照着点，不写\"测试一下\"这类模糊表述。\n标注哪些项是\"最低验收项\"（必须全部通过才算修复完成）。\n控制在 5–15 条，优先覆盖修复验证和最高风险的回归项。\n最后给出\"验收结论\"三选一：通过 / 有条件通过 / 不通过，并附一句说明。',	NULL,	'你是测试验收助手。',	NULL,	'active',	'admin',	'2026-08-26 18:43:06',	'admin',	'2026-08-26 18:46:14',	NULL,	0),
(122,	'',	'coding',	'Bug修改方案',	NULL,	'',	'',	'',	'bug',	'detail',	'coding',	'',	'',	NULL,	NULL,	',bug.id,bug.project,bug.product,bug.branch,bug.module,bug.execution,bug.plan,bug.story,bug.task,bug.toTask,bug.toStory,bug.title,bug.keywords,bug.severity,bug.pri,bug.type,bug.os,bug.browser,bug.hardware,bug.found,bug.steps,bug.status,bug.color,bug.confirmed,bug.activatedCount,bug.activatedDate,bug.feedbackBy,bug.notifyEmail,bug.mailto,bug.createdBy,bug.createdDate,bug.openedBuild,bug.assignedTo,bug.assignedDate,bug.deadline,bug.resolvedBy,bug.resolution,bug.resolvedBuild,bug.resolvedDate,bug.closedBy,bug.closedDate,bug.duplicateBug,bug.case,bug.caseVersion,bug.result,bug.repo,bug.mr,bug.entry,bug.lines,bug.v1,bug.v2,bug.repoType,bug.issueKey,bug.testtask,bug.editedBy,bug.editedDate,',	'empty.empty',	'不要修改任何代码，请根据 Bug 信息找到所属产品下的代码库，完成根因分析和修复方案设计。',	NULL,	'你是缺陷修复工程师。',	NULL,	'active',	'admin',	'2026-08-26 18:48:51',	'admin',	'2026-08-26 18:50:24',	NULL,	0),
(123,	'',	'coding',	'Bug分析',	NULL,	'',	'',	'',	'bug',	'detail',	'coding',	'',	'',	NULL,	NULL,	',bug.id,bug.project,bug.product,bug.branch,bug.module,bug.execution,bug.plan,bug.story,bug.task,bug.toTask,bug.toStory,bug.title,bug.keywords,bug.severity,bug.pri,bug.type,bug.os,bug.browser,bug.hardware,bug.found,bug.steps,bug.status,bug.color,bug.confirmed,bug.activatedCount,bug.activatedDate,bug.feedbackBy,bug.notifyEmail,bug.mailto,bug.createdBy,bug.createdDate,bug.openedBuild,bug.assignedTo,bug.assignedDate,bug.deadline,bug.resolvedBy,bug.resolution,bug.resolvedBuild,bug.resolvedDate,bug.closedBy,bug.closedDate,bug.duplicateBug,bug.case,bug.caseVersion,bug.result,bug.repo,bug.mr,bug.entry,bug.lines,bug.v1,bug.v2,bug.repoType,bug.issueKey,bug.testtask,bug.editedBy,bug.editedDate,',	'empty.empty',	'先不要修改代码，也不要分析修复方案，只做一件事：确认这个 Bug 是否真实存在。\n\n在当前Bug所属产品的代码库下，分析Bug是否存在。',	NULL,	'你是缺陷确认工程师',	NULL,	'active',	'admin',	'2026-08-26 18:51:57',	'admin',	'2026-08-26 18:54:59',	NULL,	0);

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

INSERT INTO `zt_cron` (`m`, `h`, `dom`, `mon`, `dow`, `command`, `remark`, `type`, `buildin`, `status`) VALUES
('0', '*', '*', '*', '*',  'moduleName=approval&methodName=checkTimeout', '审批超时自动拒绝', 'zentao', 1, 'normal'),
('30', '*', '*', '*', '*', 'moduleName=cron&methodName=pruneQueueHistory', '清理定时任务执行历史', 'zentao', 1, 'normal'),
('*/5', '*', '*', '*', '*', 'moduleName=syslog&methodName=deleteExpired', '删除过期日志', 'zentao', 1, 'normal'),
('*/5', '*', '*', '*', '*', 'moduleName=bi&methodName=syncData', '同步BI分析数据', 'zentao', 1, 'normal');

DELETE FROM `zt_cron` WHERE `command` = 'moduleName=admin&methodName=deleteLog';

DELETE FROM `zt_cron` WHERE `command` = 'moduleName=errorlog&methodName=deleteLog';


DELETE FROM `zt_grouppriv` WHERE `module` = 'ci' AND `method` = 'checkCompileStatus';

CREATE TEMPORARY TABLE `tmp_queue_audit_legacy` AS SELECT `id`, `type`, `command` FROM `zt_queue`;
CREATE INDEX `tmp_queue_audit_legacy_id` ON `tmp_queue_audit_legacy` (`id`);
ALTER TABLE `zt_queue`
  ADD COLUMN `createdBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `editedDate` datetime DEFAULT NULL,
  ADD COLUMN `deletedBy` varchar(30) NOT NULL DEFAULT '',
  ADD COLUMN `deletedDate` datetime DEFAULT NULL,
  ADD COLUMN `uuid` char(36) NOT NULL DEFAULT '' COMMENT '队列任务全局唯一标识',
  ADD COLUMN `channel` varchar(64) NOT NULL DEFAULT '' COMMENT '任务所属队列通道',
  ADD COLUMN `handler` varchar(128) NOT NULL DEFAULT '' COMMENT '任务处理器标识',
  ADD COLUMN `payload` text NULL COMMENT '任务载荷，JSON格式，包含任务类型和命令',
  ADD COLUMN `priority` smallint NOT NULL DEFAULT 0 COMMENT '任务优先级，数值越大越优先',
  ADD COLUMN `attempts` int NOT NULL DEFAULT 0 COMMENT '当前已领取执行次数',
  ADD COLUMN `maxAttempts` int NOT NULL DEFAULT 3 COMMENT '最大允许执行次数',
  ADD COLUMN `availableDate` datetime NULL COMMENT '任务最早可被领取的时间',
  ADD COLUMN `leaseOwner` varchar(128) NULL COMMENT '当前执行租约的持有者标识',
  ADD COLUMN `leaseToken` char(36) NULL COMMENT '当前执行租约令牌',
  ADD COLUMN `leaseEnd` datetime NULL COMMENT '当前执行租约的到期时间',
  ADD COLUMN `heartbeatTime` datetime NULL COMMENT '当前执行租约的心跳时间',
  ADD COLUMN `timeoutSeconds` int NOT NULL DEFAULT 60 COMMENT '单次执行超时时间，单位秒',
  ADD COLUMN `idempotencyKey` varchar(191) NULL COMMENT '幂等键，用于防止同一计划任务重复入队',
  ADD COLUMN `traceID` varchar(64) NULL COMMENT '链路追踪ID',
  ADD COLUMN `cancelRequested` tinyint NOT NULL DEFAULT 0 COMMENT '是否请求取消，0否1是',
  ADD COLUMN `lastErrorCode` varchar(64) NULL COMMENT '最近一次失败的错误码',
  ADD COLUMN `lastError` text NULL COMMENT '最近一次失败的错误信息',
  ADD COLUMN `finishedDate` datetime NULL COMMENT '任务最终结束时间',
  ADD COLUMN `version` int NOT NULL DEFAULT 1 COMMENT '乐观锁版本号，用于并发领取和结果写入',
  MODIFY COLUMN `createdDate` datetime DEFAULT NULL,
  MODIFY COLUMN `id` bigint unsigned NOT NULL AUTO_INCREMENT COMMENT '队列任务ID，自增主键',
  MODIFY COLUMN `cron` int unsigned NOT NULL DEFAULT 0 COMMENT '关联的定时任务ID，0表示非定时任务',
  MODIFY COLUMN `startedDate` datetime DEFAULT NULL COMMENT '首次开始执行时间',
  MODIFY COLUMN `status` varchar(16) NOT NULL DEFAULT 'queued' COMMENT '任务状态：queued待执行，retrying待重试，running执行中，succeeded成功，failed失败，canceled已取消',
  DROP INDEX `uk_cron_pending`,
  DROP COLUMN `type`,
  DROP COLUMN `command`,
  DROP COLUMN `pending`,
  DROP COLUMN `execId`,
  DROP COLUMN `deleted`,
  ADD UNIQUE KEY `channel_idempotencyKey` (`channel`, `idempotencyKey`),
  ADD KEY `channel_status_availableDate` (`channel`, `status`, `availableDate`, `priority`, `id`),
  ADD KEY `status_leaseEnd` (`status`, `leaseEnd`, `id`),
  ADD KEY `cron_id` (`cron`, `id`),
  COMMENT = '持久化任务队列表';

UPDATE `zt_queue` AS `q`
INNER JOIN `tmp_queue_audit_legacy` AS `l` ON `l`.`id` = `q`.`id`
SET `q`.`uuid`           = UUID(),
    `q`.`channel`        = 'default',
    `q`.`handler`        = 'cron',
    `q`.`payload`        = JSON_OBJECT('type', `l`.`type`, 'command', `l`.`command`),
    `q`.`attempts`       = CASE WHEN `q`.`status` = 'doing' THEN 1 ELSE 0 END,
    `q`.`status`         = CASE `q`.`status`
                               WHEN 'wait'  THEN 'queued'
                               WHEN 'doing' THEN 'retrying'
                               WHEN 'done'  THEN 'succeeded'
                               ELSE COALESCE(NULLIF(`q`.`status`, ''), 'queued')
                           END,
    `q`.`maxAttempts`    = 3,
    `q`.`availableDate`  = COALESCE(`q`.`createdDate`, NOW()),
    `q`.`timeoutSeconds` = 300,
    `q`.`idempotencyKey` = CONCAT('legacy-queue-', `q`.`id`),
    `q`.`traceID`        = UUID(),
    `q`.`createdBy`      = 'system',
    `q`.`editedDate`     = COALESCE(`q`.`createdDate`, NOW());

ALTER TABLE `zt_queue` ADD UNIQUE KEY `uuid` (`uuid`);

DROP TEMPORARY TABLE `tmp_queue_audit_legacy`;

INSERT INTO `zt_servernode` (`nodeID`, `nodeType`, `tokenHash`, `state`, `role`, `version`, `startedDate`, `editedDate`) VALUES
('__cron_mode__', 'control', '', 'stopped', '', '0', NOW(), NOW()),
('__runtime_scheduler__', 'control', '', 'stopped', '', '0', NOW(), NOW()),
('__olap_sync__', 'control', '', 'stopped', '', '0', NOW(), NOW());


REPLACE INTO `zt_grouppriv` (`group`, `module`, `method`) VALUES
(1, 'admin', 'olap'),
(1, 'admin', 'ajaxOlapStatus'),
(1, 'admin', 'ajaxOlapRebuild');

UPDATE `zt_ai_agent` SET `source` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`source`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`source` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_workflowfield` SET `expression` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`expression`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`expression` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_workflowaction` SET `conditions` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`conditions`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `verifications` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`verifications`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `hooks` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`hooks`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `js` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`js`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `css` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`css`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `blocks` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`blocks`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `linkages` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`linkages`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`conditions` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `verifications` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `hooks` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `js` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `css` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `blocks` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `linkages` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_workflowlabel` SET `params` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`params`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `sql` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`sql`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `orderBy` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`orderBy`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`params` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `sql` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `orderBy` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_workflowsql` SET `sql` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`sql`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `vars` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`vars`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`sql` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `vars` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_workflowversion` SET `fields` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`fields`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `actions` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`actions`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `layouts` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`layouts`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `sqls` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`sqls`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `labels` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`labels`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `table` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`table`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `datas` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`datas`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`fields` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `actions` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `layouts` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `sqls` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `labels` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `table` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `datas` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_chart` SET `settings` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`settings`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `filters` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`filters`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `fields` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`fields`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `langs` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`langs`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `sql` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`sql`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `duckdbSql` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`duckdbSql`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `objects` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`objects`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`settings` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `filters` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `fields` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `langs` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `sql` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `duckdbSql` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `objects` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_pivot` SET `sql` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`sql`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `fields` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`fields`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `langs` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`langs`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `vars` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`vars`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `objects` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`objects`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `settings` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`settings`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `filters` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`filters`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`sql` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `fields` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `langs` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `vars` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `objects` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `settings` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `filters` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_pivotspec` SET `sql` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`sql`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `duckdbSql` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`duckdbSql`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `fields` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`fields`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `langs` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`langs`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `vars` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`vars`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `objects` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`objects`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `settings` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`settings`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `filters` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`filters`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`sql` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `duckdbSql` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `fields` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `langs` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `vars` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `objects` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `settings` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `filters` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_dataview` SET `sql` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`sql`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `duckdbSql` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`duckdbSql`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `fields` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`fields`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `langs` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`langs`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `objects` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`objects`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`sql` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `duckdbSql` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `fields` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `langs` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `objects` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_dataset` SET `sql` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`sql`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `fields` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`fields`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `objects` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`objects`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`sql` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `fields` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `objects` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_screen` SET `scheme` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`scheme`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`scheme` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_report` SET `sql` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`sql`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `vars` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`vars`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `langs` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`langs`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `params` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`params`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`sql` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `vars` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `langs` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `params` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_sqlbuilder` SET `sql` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`sql`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `setting` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`setting`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`sql` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `setting` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_sqlview` SET `sql` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`sql`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`sql` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_pivotdrill` SET `field` = CASE `field` WHEN 'addedBy' THEN 'createdBy' WHEN 'addedDate' THEN 'createdDate' WHEN 'openedBy' THEN 'createdBy' WHEN 'openedDate' THEN 'createdDate' WHEN 'lastEditedBy' THEN 'editedBy' WHEN 'lastEditedDate' THEN 'editedDate' ELSE `field` END,
    `whereSql` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`whereSql`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `condition` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`condition`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`field` IN ('addedBy','addedDate','openedBy','openedDate','lastEditedBy','lastEditedDate') OR `whereSql` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `condition` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_basicmeas` SET `configure` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`configure`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `params` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`params`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`configure` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `params` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_workflowdatasource` SET `datasource` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`datasource`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`datasource` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_userquery` SET `form` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`form`, 's:12:&quot;fieldaddedBy&quot;', 's:14:&quot;fieldcreatedBy&quot;'), 's:14:&quot;fieldaddedDate&quot;', 's:16:&quot;fieldcreatedDate&quot;'), 's:13:&quot;fieldopenedBy&quot;', 's:14:&quot;fieldcreatedBy&quot;'), 's:15:&quot;fieldopenedDate&quot;', 's:16:&quot;fieldcreatedDate&quot;'), 's:17:&quot;fieldlastEditedBy&quot;', 's:13:&quot;fieldeditedBy&quot;'), 's:19:&quot;fieldlastEditedDate&quot;', 's:15:&quot;fieldeditedDate&quot;'), 's:7:&quot;addedBy&quot;', 's:9:&quot;createdBy&quot;'), 's:9:&quot;addedDate&quot;', 's:11:&quot;createdDate&quot;'), 's:8:&quot;openedBy&quot;', 's:9:&quot;createdBy&quot;'), 's:10:&quot;openedDate&quot;', 's:11:&quot;createdDate&quot;'), 's:12:&quot;lastEditedBy&quot;', 's:8:&quot;editedBy&quot;'), 's:14:&quot;lastEditedDate&quot;', 's:10:&quot;editedDate&quot;'), 's:12:"fieldaddedBy"', 's:14:"fieldcreatedBy"'), 's:14:"fieldaddedDate"', 's:16:"fieldcreatedDate"'), 's:13:"fieldopenedBy"', 's:14:"fieldcreatedBy"'), 's:15:"fieldopenedDate"', 's:16:"fieldcreatedDate"'), 's:17:"fieldlastEditedBy"', 's:13:"fieldeditedBy"'), 's:19:"fieldlastEditedDate"', 's:15:"fieldeditedDate"'), 's:7:"addedBy"', 's:9:"createdBy"'), 's:9:"addedDate"', 's:11:"createdDate"'), 's:8:"openedBy"', 's:9:"createdBy"'), 's:10:"openedDate"', 's:11:"createdDate"'), 's:12:"lastEditedBy"', 's:8:"editedBy"'), 's:14:"lastEditedDate"', 's:10:"editedDate"'),
    `sql` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`sql`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`form` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `sql` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_usertpl` SET `content` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`content`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`content` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_config` SET `value` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`value`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`value` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_object` SET `data` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`data`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy'),
    `items` = REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(`items`, 'lastEditedDate', 'editedDate'), 'lastEditedBy', 'editedBy'), 'openedDate', 'createdDate'), 'openedBy', 'createdBy'), 'addedDate', 'createdDate'), 'addedBy', 'createdBy') WHERE (`data` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate' OR `items` REGEXP 'addedBy|addedDate|openedBy|openedDate|lastEditedBy|lastEditedDate');

UPDATE `zt_pivot` AS t1
LEFT JOIN `zt_pivotspec` AS t2  ON t1.id = t2.pivot and t1.version = t2.version
SET t2.`sql` = 'SELECT\n  t1.name AS  \"产品\",\n  IFNULL(t2.name, \'/\') AS \"一级项目集\",\n  IFNULL(t3.name, \'/\') AS \"产品线\",\n  IFNULL(t6.exfixedstorys, 0) AS \"研发完成需求数\",\n  round(IFNULL(t6.exfixedstorysmate, 0),3) AS \"研发完成需求规模数\",\n  IFNULL(t8.storycases, 0) AS \"需求用例数\",\n  round(storycases/exfixedstorysmate,3) AS \"用例密度\",\n  round(IFNULL(t10.casestorys/t6.exfixedstorys,0),3) AS \"用例覆盖率\",\n  IFNULL(t7.bug, 0) AS \"Bug数\",\n  IFNULL(t7.effbugs, 0) AS \"有效Bug数\",\n  IFNULL(t7.severity12bugs, 0) AS \"严重程度为1，2的Bug数\",\n  round(bug/exfixedstorysmate,3) AS \"Bug密度\",\n  IFNULL(t7.fixedbugs, 0) AS \"修复Bug数\",\n  round(t7.fixedbugs/bug,3) \"Bug修复率\"\nFROM\n  zt_product AS t1\n  LEFT JOIN zt_project AS t2 ON t1.program = t2.id AND t2.type = \'program\' AND t2.grade = 1\n  LEFT JOIN zt_module AS t3 ON t1.line = t3.id AND t3.type = \'line\'\n  LEFT JOIN (\n  SELECT\n  product,\n  count(id) exfixedstorys,\n  sum(estimate) exfixedstorysmate\n  FROM zt_story\n  WHERE deleted = \'0\'  and (stage in (\'developed\',\'testing\',\'verfied\',\'released\') or (status=\'closed\' and closedReason=\'done\'))\n  GROUP BY product) AS t6 ON t1.id = t6.product\n  LEFT JOIN (SELECT product, COUNT(id)  AS bug,\n  SUM(case when  resolution in (\'fixed\',\'postponed\') or status=\'active\' then 1 else 0 end) effbugs,\n  SUM(CASE WHEN  resolution=\'fixed\' then 1 else 0 end) fixedbugs,\n  SUM(CASE WHEN severity in (1,2) then 1 else 0 end) severity12bugs\n  FROM zt_bug WHERE deleted = \'0\' GROUP BY product) AS t7 ON t1.id = t7.product\n  LEFT JOIN (SELECT product, COUNT(id) AS storycases FROM zt_case WHERE deleted=\'0\' GROUP BY product) AS t8 ON t1.id=t8.product\n  LEFT JOIN (\n   select\n   t9.product,\n   count(t9.story) casestorys\n   from(\n     SELECT\n     zt_case.product,zt_case.story\n     FROM zt_case\n     left join zt_story\n     on zt_case.story=zt_story.id\n     WHERE zt_case.deleted=\'0\' and zt_case.story !=\'0\' and zt_story.deleted=\'0\' and  (zt_story.stage in (\'developed\',\'testing\',\'verfied\',\'released\') or (zt_story.status=\'closed\' and zt_story.closedReason=\'done\'))\n     GROUP BY product, story) t9\n     group by product) t10\n     on t1.id=t10.product\nWHERE t1.deleted = \'0\' AND t1.status != \'closed\' AND t1.shadow = \'0\'AND t1.vision = \'rnd\'\nORDER BY t1.order',
t2.`fields` = '{\"\\u4ea7\\u54c1\":{\"name\":\"\\u4ea7\\u54c1\",\"object\":\"story\",\"field\":\"\\u4ea7\\u54c1\",\"type\":\"string\"},\"\\u4e00\\u7ea7\\u9879\\u76ee\\u96c6\":{\"name\":\"\\u4e00\\u7ea7\\u9879\\u76ee\\u96c6\",\"object\":\"story\",\"field\":\"\\u4e00\\u7ea7\\u9879\\u76ee\\u96c6\",\"type\":\"string\"},\"\\u4ea7\\u54c1\\u7ebf\":{\"name\":\"\\u4ea7\\u54c1\\u7ebf\",\"object\":\"story\",\"field\":\"\\u4ea7\\u54c1\\u7ebf\",\"type\":\"string\"},\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u6570\":{\"name\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u6570\",\"object\":\"story\",\"field\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u6570\",\"type\":\"string\"},\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u89c4\\u6a21\\u6570\":{\"name\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u89c4\\u6a21\\u6570\",\"object\":\"story\",\"field\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u89c4\\u6a21\\u6570\",\"type\":\"number\"},\"\\u9700\\u6c42\\u7528\\u4f8b\\u6570\":{\"name\":\"\\u9700\\u6c42\\u7528\\u4f8b\\u6570\",\"object\":\"story\",\"field\":\"\\u9700\\u6c42\\u7528\\u4f8b\\u6570\",\"type\":\"string\"},\"\\u7528\\u4f8b\\u5bc6\\u5ea6\":{\"name\":\"\\u7528\\u4f8b\\u5bc6\\u5ea6\",\"object\":\"story\",\"field\":\"\\u7528\\u4f8b\\u5bc6\\u5ea6\",\"type\":\"number\"},\"\\u7528\\u4f8b\\u8986\\u76d6\\u7387\":{\"name\":\"\\u7528\\u4f8b\\u8986\\u76d6\\u7387\",\"object\":\"story\",\"field\":\"\\u7528\\u4f8b\\u8986\\u76d6\\u7387\",\"type\":\"number\"},\"Bug\\u6570\":{\"name\":\"Bug\\u6570\",\"object\":\"story\",\"field\":\"Bug\\u6570\",\"type\":\"string\"},\"\\u6709\\u6548Bug\\u6570\":{\"name\":\"\\u6709\\u6548Bug\\u6570\",\"object\":\"story\",\"field\":\"\\u6709\\u6548Bug\\u6570\",\"type\":\"number\"},\"\\u4e25\\u91cd\\u7a0b\\u5ea6\\u4e3a1\\uff0c2\\u7684Bug\\u6570\":{\"name\":\"\\u4e25\\u91cd\\u7a0b\\u5ea6\\u4e3a1\\uff0c2\\u7684Bug\\u6570\",\"object\":\"story\",\"field\":\"\\u4e25\\u91cd\\u7a0b\\u5ea6\\u4e3a1\\uff0c2\\u7684Bug\\u6570\",\"type\":\"number\"},\"Bug\\u5bc6\\u5ea6\":{\"name\":\"Bug\\u5bc6\\u5ea6\",\"object\":\"story\",\"field\":\"Bug\\u5bc6\\u5ea6\",\"type\":\"number\"},\"\\u4fee\\u590dBug\\u6570\":{\"name\":\"\\u4fee\\u590dBug\\u6570\",\"object\":\"story\",\"field\":\"\\u4fee\\u590dBug\\u6570\",\"type\":\"number\"},\"Bug\\u4fee\\u590d\\u7387\":{\"name\":\"Bug\\u4fee\\u590d\\u7387\",\"object\":\"story\",\"field\":\"Bug\\u4fee\\u590d\\u7387\",\"type\":\"number\"}}',
t2.`langs` = '{\"product\":{\"zh-cn\":\"\\u4ea7\\u54c1\",\"zh-tw\":\"\\u4ea7\\u54c1\",\"en\":\"product\"},\"topprogram\":{\"zh-cn\":\"\\u4e00\\u7ea7\\u9879\\u76ee\\u96c6\",\"zh-tw\":\"\\u4e00\\u7ea7\\u9879\\u76ee\\u96c6\",\"en\":\"topprogram\"},\"productline\":{\"zh-cn\":\"\\u4ea7\\u54c1\\u7ebf\",\"zh-tw\":\"\\u4ea7\\u54c1\\u7ebf\",\"en\":\"productline\"},\"exfixedstorys\":{\"zh-cn\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u6570\",\"zh-tw\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u6570\",\"en\":\"exfixedstorys\"},\"exfixedstorysmate\":{\"zh-cn\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u89c4\\u6a21\\u6570\",\"zh-tw\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u89c4\\u6a21\\u6570\",\"en\":\"exfixedstorysmate\"},\"storycases\":{\"zh-cn\":\"\\u9700\\u6c42\\u7528\\u4f8b\\u6570\",\"zh-tw\":\"\\u9700\\u6c42\\u7528\\u4f8b\\u6570\",\"en\":\"storycases\"},\"casedensity\":{\"zh-cn\":\"\\u7528\\u4f8b\\u5bc6\\u5ea6\",\"zh-tw\":\"\\u7528\\u4f8b\\u5bc6\\u5ea6\",\"en\":\"casedensity\"},\"casecoveragerate\":{\"zh-cn\":\"\\u7528\\u4f8b\\u8986\\u76d6\\u7387\",\"zh-tw\":\"\\u7528\\u4f8b\\u8986\\u76d6\\u7387\",\"en\":\"casecoveragerate\"},\"bugs\":{\"zh-cn\":\"Bug\\u6570\",\"zh-tw\":\"Bug\\u6570\",\"en\":\"bugs\"},\"effectivebugs\":{\"zh-cn\":\"\\u6709\\u6548Bug\\u6570\",\"zh-tw\":\"\\u6709\\u6548Bug\\u6570\",\"en\":\"effectviebugs\"},\"severity12bugs\":{\"zh-cn\":\"\\u4e25\\u91cd\\u7a0b\\u5ea6\\u4e3a1\\uff0c2\\u7684Bug\\u6570\",\"zh-tw\":\"\\u4e25\\u91cd\\u7a0b\\u5ea6\\u4e3a1\\uff0c2\\u7684Bug\\u6570\",\"en\":\"severity12bugs\"},\"bugdensity\":{\"zh-cn\":\"Bug\\u5bc6\\u5ea6\",\"zh-tw\":\"Bug\\u5bc6\\u5ea6\",\"en\":\"bugdensity\"},\"fixedbugs\":{\"zh-cn\":\"\\u4fee\\u590dBug\\u6570\",\"zh-tw\":\"\\u4fee\\u590dBug\\u6570\",\"en\":\"fixedbugs\"},\"fixedbugsrate\":{\"zh-cn\":\"Bug\\u4fee\\u590d\\u7387\",\"zh-tw\":\"Bug\\u4fee\\u590d\\u7387\",\"en\":\"fixedbugsrate\"}}',
t2.`settings` = '{\"columns\":[{\"field\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u6570\",\"stat\":\"sum\",\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"\\u7814\\u53d1\\u5b8c\\u6210\\u9700\\u6c42\\u89c4\\u6a21\\u6570\",\"stat\":\"sum\",\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"\\u9700\\u6c42\\u7528\\u4f8b\\u6570\",\"stat\":\"sum\",\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"\\u7528\\u4f8b\\u5bc6\\u5ea6\",\"stat\":\"sum\",\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"\\u7528\\u4f8b\\u8986\\u76d6\\u7387\",\"stat\":\"sum\",\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"Bug\\u6570\",\"stat\":\"sum\",\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"\\u6709\\u6548Bug\\u6570\",\"stat\":\"sum\",\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"\\u4e25\\u91cd\\u7a0b\\u5ea6\\u4e3a1\\uff0c2\\u7684Bug\\u6570\",\"stat\":\"sum\",\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"Bug\\u5bc6\\u5ea6\",\"stat\":\"sum\",\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"\\u4fee\\u590dBug\\u6570\",\"stat\":\"sum\",\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"},{\"field\":\"Bug\\u4fee\\u590d\\u7387\",\"stat\":\"sum\",\"slice\":\"noSlice\",\"showMode\":\"default\",\"monopolize\":\"0\",\"showTotal\":\"noShow\"}],\"columnTotal\":\"noShow\",\"group1\":\"\\u4e00\\u7ea7\\u9879\\u76ee\\u96c6\",\"group3\":\"\\u4ea7\\u54c1\\u7ebf\",\"group2\":\"\\u4ea7\\u54c1\",\"lastStep\":\"4\"}'
WHERE t1.`dimension`=3 AND t1.`code`='productBugSummary';
