-- DROP TABLE IF EXISTS `zt_relationexternaldata`;
CREATE TABLE IF NOT EXISTS `zt_relationexternaldata` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL DEFAULT '',
  `content` text DEFAULT NULL COMMENT '外部系统数据内容',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

ALTER TABLE `zt_reviewissue` DROP COLUMN `opinionDate`;