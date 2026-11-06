-- 执行器基本信息表增加执行器代号字段。
ALTER TABLE `ops_runner` ADD COLUMN `code` varchar(20) NOT NULL DEFAULT 'gitfox' COMMENT '执行器代号：gitfox、ztf、zencode' AFTER `name`;

ALTER TABLE `ops_scan_issues` ADD COLUMN `commit` varchar(64) NOT NULL DEFAULT '' COMMENT '提交SHA值' AFTER `repoBranch`;
