CREATE TABLE IF NOT EXISTS `zt_apitoken` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `account` varchar(30) NOT NULL DEFAULT '',
  `prefix` varchar(11) NOT NULL DEFAULT '',
  `hash` char(64) NOT NULL DEFAULT '',
  `expiresDate` datetime DEFAULT NULL,
  `revokedDate` datetime DEFAULT NULL,
  `lastUsedDate` datetime DEFAULT NULL,
  `createdBy` varchar(30) NOT NULL DEFAULT '',
  `createdDate` datetime NOT NULL,
  `version` int unsigned NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `apitoken_hash` (`hash`),
  KEY `apitoken_account_revokedDate` (`account`,`revokedDate`)
) ENGINE=InnoDB COMMENT='长期API Token';
