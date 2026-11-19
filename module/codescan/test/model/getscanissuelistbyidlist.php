#!/usr/bin/env php
<?php
$dbHost = getenv('ZT_MYSQL_HOST') ?: '127.0.0.1';
$pdo    = new PDO("mysql:host={$dbHost};port=3306;dbname=unittest;charset=utf8mb4", 'root', '123456');
$pdo->exec("INSERT INTO zt_company (id, name, phone, fax, address, zipcode, website, backyard, guest, admins, deleted) VALUES (1, 'ZenTao', '', '', '', '', '', '', 0, ',admin,', 0) ON DUPLICATE KEY UPDATE admins = ',admin,'");

include dirname(__FILE__, 5) . '/test/lib/init.php';
include dirname(__FILE__, 3) . '/model.php';

class localScanIssueModel extends codescanModel
{
    public function loadModel($moduleName, $appName = ''): object|bool
    {
        if($moduleName == 'gitfox') throw new RuntimeException('GitFox API should not be called.');
        return parent::loadModel($moduleName, $appName);
    }
}

$dao = $tester->dao;
foreach(array(TABLE_SCANISSUE, TABLE_SCANRULE) as $table) $dao->delete()->from($table)->where('id')->in(array(9901, 9902, 9903, 9904, 9905))->exec();
$dao->delete()->from(TABLE_SCANTASK)->where('id')->in(array(9901, 9902, 9903, 9904, 9905))->exec();

$rule = new stdClass();
$rule->id       = 9901;
$rule->priority = 'high';
$rule->type     = 'defect';
$rule->deleted  = 0;
$dao->insert(TABLE_SCANRULE)->data($rule)->exec();

$task = new stdClass();
$task->id          = 9902;
$task->planID      = 0;
$task->executionID = 0;
$task->triggerID   = 77;
$task->triggerType = 'cron';
$task->deleted     = 0;
$dao->insert(TABLE_SCANTASK)->data($task)->exec();

$manualIssue = new stdClass();
$manualIssue->id              = 9904;
$manualIssue->issueKey        = 'local-manual-issue';
$manualIssue->ruleID          = 0;
$manualIssue->title           = 'Local manual issue';
$manualIssue->content         = 'Local manual content';
$manualIssue->path            = '/src/manual.php';
$manualIssue->startLine       = 10;
$manualIssue->endLine         = 12;
$manualIssue->category        = 'defect';
$manualIssue->severity        = 'medium';
$manualIssue->ppmID           = 9903;
$manualIssue->repoID          = 3;
$manualIssue->status          = 'wait';
$manualIssue->scanMethod      = 'manual';
$manualIssue->payload         = null;
$manualIssue->updatedByTaskID = 9902;
$manualIssue->deleted         = 0;
$dao->insert(TABLE_SCANISSUE)->data($manualIssue)->exec();

$scanIssue = new stdClass();
$scanIssue->id              = 9905;
$scanIssue->issueKey        = 'local-scan-issue';
$scanIssue->ruleID          = 9901;
$scanIssue->title           = 'Local scan issue';
$scanIssue->content         = 'Local scan content';
$scanIssue->path            = '/src/scan.php';
$scanIssue->category        = 'other';
$scanIssue->severity        = 'low';
$scanIssue->repoID          = 3;
$scanIssue->status          = 'wait';
$scanIssue->scanMethod      = 'check';
$scanIssue->payload         = '{"tool":"phpstan"}';
$scanIssue->updatedByTaskID = 9902;
$scanIssue->deleted         = 0;
$dao->insert(TABLE_SCANISSUE)->data($scanIssue)->exec();

$model = new localScanIssueModel();
try
{
    $result = $model->getScanIssueListByIdList(array(9904, 9905));
    $emptyResult  = $model->getScanIssueListByIdList(array());
    $stringResult = $model->getScanIssueListByIdList(array('9904', '9905'));
}
catch(Throwable $exception)
{
    $result       = array();
    $emptyResult  = array();
    $stringResult = array();
}

$manualIssue = empty($result[0]) ? new stdClass() : $result[0];
$scanIssue   = empty($result[1]) ? new stdClass() : $result[1];

/**

title=测试 codescanModel->getScanIssueListByIdList();
timeout=0
cid=0

- 本地人工问题 ID @9904
- 人工问题等级 @medium
- 人工问题类型 @defect
- 人工问题空 payload @null
- 人工问题触发类型 @cron
- 静态问题规则优先级 @high
- 静态问题规则类型 @defect
- 静态问题 payload 工具 @phpstan
- 空问题 ID 列表 @0
- 字符串问题 ID 列表 @9904,9905

*/

r((int)zget($manualIssue, 'id', 0)) && p() && e('9904');                                                     // 本地人工问题 ID
r(zget($manualIssue, 'priority', '')) && p() && e('medium');                                                 // 人工问题等级
r(zget($manualIssue, 'type', '')) && p() && e('defect');                                                     // 人工问题类型
r(property_exists($manualIssue, 'payload') && $manualIssue->payload === null ? 'null' : 'invalid') && p() && e('null'); // 人工问题空 payload
r(zget(zget($manualIssue, 'trigger', new stdClass()), 'triggerType', '')) && p() && e('cron');               // 人工问题触发类型
r(zget($scanIssue, 'rulePriority', '')) && p() && e('high');                                                 // 静态问题规则优先级
r(zget($scanIssue, 'ruleType', '')) && p() && e('defect');                                                   // 静态问题规则类型
r(zget(zget($scanIssue, 'payload', new stdClass()), 'tool', '')) && p() && e('phpstan');                     // 静态问题 payload 工具
r(count($emptyResult)) && p() && e('0');                                                                     // 空问题 ID 列表
r(implode(',', array_column($stringResult, 'id'))) && p() && e('9904,9905');                                 // 字符串问题 ID 列表
