ALTER TABLE `zt_kanban` ADD `backgroundPattern` int unsigned NOT NULL DEFAULT 0 COMMENT '泳道背景色规则' AFTER `alignment`;
ALTER TABLE `zt_kanbancolumn` ADD `backgroundColor` char(7) NOT NULL DEFAULT '' COMMENT '列背景色' AFTER `color`;
