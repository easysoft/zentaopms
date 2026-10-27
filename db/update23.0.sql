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
