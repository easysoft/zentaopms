<?php
$lang->cron->common       = '定時任務';
$lang->cron->id           = '編號';
$lang->cron->buildin      = '內置';
$lang->cron->index        = '首頁';
$lang->cron->list         = '任務列表';
$lang->cron->create       = '添加';
$lang->cron->createAction = '添加任務';
$lang->cron->edit         = '編輯任務';
$lang->cron->delete       = '刪除任務';
$lang->cron->toggle       = '激活/禁用';
$lang->cron->turnon       = '打開/關閉';
$lang->cron->openProcess  = '重啟';
$lang->cron->restart      = '重啟計劃任務';

$lang->cron->m        = '分';
$lang->cron->h        = '小時';
$lang->cron->dom      = '天';
$lang->cron->mon      = '月';
$lang->cron->dow      = '周';
$lang->cron->command  = '命令';
$lang->cron->status   = '狀態';
$lang->cron->type     = '任務類型';
$lang->cron->remark   = '備註';
$lang->cron->lastTime = '最後執行';
$lang->cron->runHistory    = '執行記錄';
$lang->cron->queueStatus   = '執行狀態';
$lang->cron->attempts      = '嘗試次數';
$lang->cron->createdAt     = '建立時間';
$lang->cron->finishedAt    = '完成時間';
$lang->cron->duration      = '耗時';
$lang->cron->error         = '錯誤資訊';
$lang->cron->noQueueRuns   = '暫無執行記錄';

$lang->cron->turnonList['1'] = '打開';
$lang->cron->turnonList['0'] = '關閉';

$lang->cron->statusList['normal']  = '正常';
$lang->cron->statusList['running'] = '運行中';
$lang->cron->statusList['stop']    = '停止';

$lang->cron->queueStatusList['queued']    = '排隊中';
$lang->cron->queueStatusList['running']   = '執行中';
$lang->cron->queueStatusList['retrying']  = '等待重試';
$lang->cron->queueStatusList['succeeded'] = '成功';
$lang->cron->queueStatusList['failed']    = '失敗';
$lang->cron->queueStatusList['skipped']   = '跳過';
$lang->cron->queueStatusList['canceled']  = '已取消';

$lang->cron->typeList['zentao'] = '禪道自調用';
global $config;
if($config->features->cronSystemCall) $lang->cron->typeList['system'] = '操作系統命令';

$lang->cron->toggleList['start'] = '激活';
$lang->cron->toggleList['stop']  = '禁用';

$lang->cron->confirmDelete = '是否刪除該計劃任務？';
$lang->cron->confirmTurnon = '是否關閉計劃任務？';
$lang->cron->introduction  = <<<EOD
<p>計劃任務功能可以定時執行諸如更新燃盡圖、備份等操作，免除自己佈置計劃任務。</p>
<p>該功能還有待完善，所以預設關閉該功能。</p>
EOD;
$lang->cron->confirmOpen = <<<EOD
<p>是否開啟該功能？<a href="%s" target='hiddenwin'><strong>打開計劃任務</strong></a></p>
EOD;

$lang->cron->notice = new stdclass();
$lang->cron->notice->m    = '取值範圍:0-59，"*"代表取值範圍內的數字，"/"代表"每"， "-"代表數字範圍。';
$lang->cron->notice->h    = '取值範圍:0-23';
$lang->cron->notice->dom  = '取值範圍:1-31';
$lang->cron->notice->mon  = '取值範圍:1-12';
$lang->cron->notice->dow  = '取值範圍:0-6';
$lang->cron->notice->executionMode = array();
$lang->cron->notice->executionMode['daemon']  = '目前定時任務由獨立後台服務執行。點擊【重啟】會重新啟動後台定時任務服務。';
$lang->cron->notice->executionMode['web']     = '目前定時任務由網站服務執行。點擊【重啟】會重新啟動網站定時調度。';
$lang->cron->notice->executionMode['stopped'] = '目前未偵測到正在執行的定時任務服務。點擊【重啟】會啟動網站定時調度。';
$lang->cron->notice->restartDaemonSuccess = '獨立後台定時任務服務已重啟。';
$lang->cron->notice->restartDaemonFail    = '獨立後台定時任務服務重啟失敗：%s';
$lang->cron->notice->restartWebSuccess    = '網站定時調度已重啟。';
$lang->cron->notice->errorRule = '"%s" 填寫的不是合法的值';
$lang->cron->notice->errorType = '不能創建操作系統命令類型的計劃任務';
