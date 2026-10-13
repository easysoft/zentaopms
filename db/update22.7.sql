ALTER TABLE `zt_approvalnode` ADD `timeoutReject` tinyint unsigned NOT NULL DEFAULT 0 COMMENT '是否开启超时自动拒绝';
ALTER TABLE `zt_approvalnode` ADD `timeout` int unsigned NOT NULL DEFAULT 24 COMMENT '超时时间';
ALTER TABLE `zt_approvalnode` ADD `timeoutUnit` varchar(10) NOT NULL DEFAULT 'hour' COMMENT '超时单位';
ALTER TABLE `zt_approvalnode` ADD `startedDate` datetime NULL COMMENT '进入节点时间';

INSERT INTO `zt_cron` (`m`, `h`, `dom`, `mon`, `dow`, `command`, `remark`, `type`, `buildin`, `status`) VALUES
('0', '*', '*', '*', '*', 'moduleName=approval&methodName=checkTimeout', '审批超时自动拒绝', 'zentao', 1, 'normal');