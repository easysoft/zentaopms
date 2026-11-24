DROP TABLE IF EXISTS `zt_queue`;
DROP TABLE IF EXISTS `zt_queueexec`;
DROP TABLE IF EXISTS `zt_servernode`;

CREATE TABLE `zt_queue` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` char(36) NOT NULL DEFAULT '',
  `channel` varchar(64) NOT NULL DEFAULT '',
  `cron` int unsigned NOT NULL DEFAULT 0,
  `handler` varchar(128) NOT NULL DEFAULT '',
  `payload` text DEFAULT NULL,
  `status` varchar(16) NOT NULL DEFAULT 'queued',
  `priority` smallint NOT NULL DEFAULT 0,
  `attempts` int NOT NULL DEFAULT 0,
  `maxAttempts` int NOT NULL DEFAULT 3,
  `availableDate` datetime DEFAULT NULL,
  `leaseOwner` varchar(128) DEFAULT NULL,
  `leaseToken` char(36) DEFAULT NULL,
  `leaseEnd` datetime DEFAULT NULL,
  `heartbeatTime` datetime DEFAULT NULL,
  `timeoutSeconds` int NOT NULL DEFAULT 60,
  `idempotencyKey` varchar(191) DEFAULT NULL,
  `traceID` varchar(64) DEFAULT NULL,
  `cancelRequested` tinyint NOT NULL DEFAULT 0,
  `lastErrorCode` varchar(64) DEFAULT NULL,
  `lastError` text DEFAULT NULL,
  `createdBy` varchar(64) NOT NULL DEFAULT '',
  `createdDate` datetime NOT NULL,
  `startedDate` datetime DEFAULT NULL,
  `finishedDate` datetime DEFAULT NULL,
  `editedDate` datetime NOT NULL,
  `version` int NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uuid` (`uuid`),
  UNIQUE KEY `channel_idempotencyKey` (`channel`, `idempotencyKey`),
  KEY `channel_status_availableDate` (`channel`, `status`, `availableDate`, `priority`, `id`),
  KEY `status_leaseEnd` (`status`, `leaseEnd`, `id`),
  KEY `cron_id` (`cron`, `id`),
  KEY `status_createdDate` (`status`, `createdDate`, `id`)
) ENGINE=InnoDB COMMENT='持久化任务队列表';

CREATE TABLE `zt_queueexec` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queueID` bigint unsigned NOT NULL DEFAULT 0,
  `attempt` int NOT NULL DEFAULT 0,
  `leaseToken` char(36) NOT NULL DEFAULT '',
  `nodeID` varchar(64) DEFAULT NULL,
  `instanceID` varchar(64) DEFAULT NULL,
  `workerID` varchar(64) DEFAULT NULL,
  `startedDate` datetime DEFAULT NULL,
  `finishedDate` datetime DEFAULT NULL,
  `result` varchar(16) NOT NULL DEFAULT '',
  `errorCode` varchar(64) DEFAULT NULL,
  `errorMessage` text DEFAULT NULL,
  `retryAfterSeconds` int NOT NULL DEFAULT 0,
  `durationMs` int NOT NULL DEFAULT 0,
  `outputSummary` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `queueID_attempt` (`queueID`, `attempt`)
) ENGINE=InnoDB COMMENT='任务队列执行记录表';

CREATE TABLE `zt_servernode` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nodeID` varchar(64) NOT NULL DEFAULT '',
  `nodeType` varchar(16) NOT NULL DEFAULT 'runtime',
  `instanceID` varchar(64) NOT NULL DEFAULT '',
  `bootID` varchar(64) NOT NULL DEFAULT '',
  `tokenHash` char(64) NOT NULL DEFAULT '',
  `heartbeatTime` datetime DEFAULT NULL,
  `state` varchar(16) NOT NULL DEFAULT 'active',
  `role` varchar(32) NOT NULL DEFAULT '',
  `leaderEnd` datetime DEFAULT NULL,
  `profileVersion` int NOT NULL DEFAULT 0,
  `profileDigest` char(64) NOT NULL DEFAULT '',
  `profileData` mediumtext DEFAULT NULL,
  `profileTime` datetime DEFAULT NULL,
  `startedDate` datetime DEFAULT NULL,
  `version` varchar(32) NOT NULL DEFAULT '',
  `editedDate` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nodeID` (`nodeID`),
  KEY `nodeType_profile` (`nodeType`, `profileTime`)
) ENGINE=InnoDB COMMENT='服务节点与任务租约表';

REPLACE INTO `zt_servernode` (`nodeID`, `nodeType`, `tokenHash`, `state`, `role`, `version`, `startedDate`, `editedDate`)
VALUES
('__cron_mode__', 'control', '', 'stopped', '', '0', NOW(), NOW()),
('__runtime_scheduler__', 'control', '', 'stopped', '', '0', NOW(), NOW());
