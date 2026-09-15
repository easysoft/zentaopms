-- DROP TABLE IF EXISTS `zt_relationexternaldata`;
CREATE TABLE IF NOT EXISTS `zt_relationexternaldata` (
  `id` int unsigned NOT NULL AUTO_INCREMENT COMMENT '主键ID',
  `name` varchar(255) NOT NULL DEFAULT '' COMMENT '链接名称',
  `content` text NOT NULL COMMENT '外部系统数据内容，当前存储URL地址',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB COMMENT='关联对象的外部系统数据表';
