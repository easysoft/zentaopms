<?php
/**
 * The admin module zh-tw file of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 青島易軟天創網絡科技有限公司(QingDao Nature Easy Soft Network Technology Co,LTD, www.cnezsoft.com)
 * @license     ZPL(http://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Chunsheng Wang <chunsheng@cnezsoft.com>
 * @package     admin
 * @version     $Id: zh-tw.php 4767 2013-05-05 06:10:13Z wwccss $
 * @link        https://www.zentao.net
 */
$lang->admin->index         = '後台管理首頁';
$lang->admin->checkDB       = '檢查資料庫';
$lang->admin->sso           = 'ZDOO整合';
$lang->admin->ssoAction     = 'ZDOO整合';
$lang->admin->safeIndex     = '安全';
$lang->admin->checkWeak     = '弱口令檢查';
$lang->admin->register      = '登記';

$lang->admin->api     = '介面';
$lang->admin->log     = '日誌';
$lang->admin->setting = '設置';
$lang->admin->days    = '日誌保存天數';

$lang->admin->info = new stdclass();
$lang->admin->info->version = '當前系統的版本是%s，';
$lang->admin->info->links   = '您可以訪問以下連結：';
$lang->admin->info->account = "您的禪道社區賬戶為%s。";
$lang->admin->info->log     = '超出存天數的日誌會被刪除，需要開啟計劃任務。';

$lang->admin->notice = new stdclass();
$lang->admin->notice->register = "友情提示：您還未在禪道社區(www.zentao.net)登記，%s進行登記，以及時獲得禪道最新信息。";
$lang->admin->notice->ignore   = "不再提示";
$lang->admin->notice->int      = "『%s』應當是正整數。";

$lang->admin->registerNotice = new stdclass();
$lang->admin->registerNotice->common     = '註冊新帳號綁定';
$lang->admin->registerNotice->caption    = '禪道社區登記';
$lang->admin->registerNotice->click      = '點擊此處';
$lang->admin->registerNotice->lblAccount = '請設置您的用戶名，英文字母和數字的組合，三位以上。';
$lang->admin->registerNotice->lblPasswd  = '請設置您的密碼。數字和字母的組合，六位以上。';
$lang->admin->registerNotice->submit     = '登記';
$lang->admin->registerNotice->bind       = "綁定已有帳號";
$lang->admin->registerNotice->success    = "登記賬戶成功";

$lang->admin->bind = new stdclass();
$lang->admin->bind->caption = '關聯社區帳號';
$lang->admin->bind->success = "關聯賬戶成功";
$lang->admin->bind->submit  = "關聯";

$lang->admin->safe = new stdclass();
$lang->admin->safe->common       = '安全策略';
$lang->admin->safe->set          = '密碼安全設置';
$lang->admin->safe->password     = '密碼安全';
$lang->admin->safe->weak         = '常用弱口令';
$lang->admin->safe->reason       = '類型';
$lang->admin->safe->checkWeak    = '弱口令掃瞄';
$lang->admin->safe->changeWeak   = '修改弱口令密碼';
$lang->admin->safe->loginCaptcha = '登錄使用驗證碼';
$lang->admin->safe->modifyPasswordFirstLogin = '首次登錄修改密碼';

$lang->admin->safe->modeList[0] = '不檢查';
$lang->admin->safe->modeList[1] = '中';
$lang->admin->safe->modeList[2] = '強';

$lang->admin->safe->modeRuleList[1] = '6位以上，包含大小寫字母，數字。';
$lang->admin->safe->modeRuleList[2] = '10位以上，包含字母，數字，特殊字元。';

$lang->admin->safe->reasonList['weak']     = '常用弱口令';
$lang->admin->safe->reasonList['account']  = '與帳號相同';
$lang->admin->safe->reasonList['mobile']   = '與手機相同';
$lang->admin->safe->reasonList['phone']    = '與電話相同';
$lang->admin->safe->reasonList['birthday'] = '與生日相同';

$lang->admin->safe->modifyPasswordList[1] = '必須修改';
$lang->admin->safe->modifyPasswordList[0] = '不強制';

$lang->admin->safe->loginCaptchaList[1] = '是';
$lang->admin->safe->loginCaptchaList[0] = '否';

$lang->admin->safe->noticeMode     = '系統會在創建和修改用戶、修改密碼的時候檢查用戶口令。';
$lang->admin->safe->noticeWeakMode = '系統會在登錄、創建和修改用戶、修改密碼的時候檢查用戶口令。';
$lang->admin->safe->noticeStrong   = '密碼長度越長，含有大寫字母或數字或特殊符號越多，密碼字母越不重複，安全度越強！';
$lang->admin->safe->noticeGd       = '系統檢測到您的伺服器未安裝GD模組，無法使用驗證碼功能，請安裝後使用。';

$lang->admin->metricLib = new stdclass();
$lang->admin->metricLib->common = '度量庫';

$lang->admin->olap = new stdclass();
$lang->admin->olap->common                     = '分析引擎';
$lang->admin->olap->chooseEngine               = '選擇分析引擎';
$lang->admin->olap->engineHint                 = '業務資料庫適合即時查詢，DuckDB 適合大屏、透視表和複雜統計分析。';
$lang->admin->olap->enableQueued               = '已切換到 DuckDB，正在背景安裝觸發器並同步資料。';
$lang->admin->olap->enableQueuedReused         = 'DuckDB 初始化任務正在執行，已沿用目前任務。';
$lang->admin->olap->enableAlreadyActive        = 'DuckDB 已完成初始化。';
$lang->admin->olap->enableQueueFailed          = 'DuckDB 啟用任務建立失敗，目前仍使用業務資料庫。';
$lang->admin->olap->enableWorkerStartFailed    = '同步任務加入背景佇列失敗，DuckDB 已切回業務資料庫。';
$lang->admin->olap->disableQueued              = '查詢已切回業務資料庫，觸發器清理任務已排隊。';
$lang->admin->olap->disableQueueFailed         = '查詢已切回業務資料庫，但觸發器清理任務建立失敗，請稍後重試。';
$lang->admin->olap->disableWorkerStartFailed   = '已切回業務資料庫，但背景清理任務加入佇列失敗，請檢查背景守護進程和 PHP CLI 設定。';
$lang->admin->olap->disableCompleted           = '查詢已切回業務資料庫，觸發器清理完成。';
$lang->admin->olap->disableFailed              = '查詢已切回業務資料庫，但觸發器清理失敗，請查看最後執行結果。';
$lang->admin->olap->workerStartFailed          = '同步任務已建立，但加入背景佇列失敗，請檢查背景守護進程和 PHP CLI 設定。';
$lang->admin->olap->tablePolicy                = '同步表設定';
$lang->admin->olap->enabledPolicy              = '啟用策略';
$lang->admin->olap->triggerState               = '觸發器狀態';
$lang->admin->olap->permissionGuidance         = 'DBA 授權建議';
$lang->admin->olap->invalidTable               = '資料表無效。';
$lang->admin->olap->invalidTablePolicy         = '表啟用策略無效。';
$lang->admin->olap->saveTablePolicyFailed      = '儲存表同步策略失敗。';
$lang->admin->olap->tablePolicyPartial         = '已儲存 %s 張表，%s 張表儲存失敗。';
$lang->admin->olap->tablePolicyTip             = '可同時選擇多張表套用相同策略。';
$lang->admin->olap->enabledPolicyList          = array('core' => '核心表', 'on_demand' => '按需同步', 'disabled' => '停用', 'forbidden' => '禁止同步');
$lang->admin->olap->syncSettings               = '同步設定';
$lang->admin->olap->syncStatus                 = '同步狀態';
$lang->admin->olap->tableSyncStateList         = array('notEnabled' => '未開啟', 'forbidden' => '不可同步', 'failed' => '同步異常', 'syncing' => '同步中', 'pending' => '待同步', 'synced' => '已同步', 'disabling' => '關閉中');
$lang->admin->olap->syncStatusOperationTip     = '勾選表後，可開啟或關閉同步。只有已開啟同步的資料表才能重建資料。';
$lang->admin->olap->enableSyncTrigger          = '開啟同步';
$lang->admin->olap->disableSyncTrigger         = '關閉同步';
$lang->admin->olap->syncEnabled                = '已開啟';
$lang->admin->olap->syncDisabled               = '未開啟';
$lang->admin->olap->syncStatusSaving           = '正在儲存同步狀態，請稍候…';
$lang->admin->olap->syncStatusSaveFailed       = '同步狀態儲存失敗，請稍後重試。';
$lang->admin->olap->syncActionTimeout           = '同步操作處理時間較長，背景可能仍在繼續處理。請稍後查看同步狀態。';
$lang->admin->olap->syncTriggerQueueFailed     = '同步觸發器任務建立失敗，請稍後重試。';
$lang->admin->olap->syncStatusSaved            = '同步設定已儲存。';
$lang->admin->olap->statusRefreshFailed        = '重新整理分析引擎狀態失敗，請稍後重試。';
$lang->admin->olap->triggerStateList           = array('absent' => '未安裝', 'requested' => '待安裝', 'installed' => '已安裝', 'removing' => '待刪除', 'error' => '安裝失敗');
$lang->admin->olap->healthIssues               = '執行巡檢問題';
$lang->admin->olap->estimatedRows              = '估算行數';
$lang->admin->olap->tableSize                  = '表大小';
$lang->admin->olap->retryTriggerQueued         = '觸發器安裝請求已排隊，Provisioner 將重新執行。';
$lang->admin->olap->retryTriggerFailed         = '觸發器安裝請求提交失敗。';
$lang->admin->olap->retry                     = '重試';
$lang->admin->olap->businessDatabase           = '目前業務資料庫';
$lang->admin->olap->businessDesc               = '直接查詢目前業務資料，始終與業務資料保持一致。';
$lang->admin->olap->duckdb                     = 'DuckDB';
$lang->admin->olap->duckdbDesc                 = '週期性同步業務資料到 DuckDB，查詢速度更快。';
$lang->admin->olap->databaseType               = '資料庫類型';
$lang->admin->olap->realtime                   = '即時資料';
$lang->admin->olap->analysisData               = '分析資料';
$lang->admin->olap->ready                      = '已就緒';
$lang->admin->olap->notReady                   = '等待同步';
$lang->admin->olap->runtimeOverview            = '執行狀態';
$lang->admin->olap->duckdbSettings             = 'DuckDB 執行設定';
$lang->admin->olap->duckdbStrictTip            = 'DuckDB 尚未完成同步或 SQL 無法執行時，查詢會直接提示錯誤，不會回退業務資料庫。';
$lang->admin->olap->syncTables                 = '資料同步';
$lang->admin->olap->noRun                      = '暫無同步記錄';
$lang->admin->olap->notRunning                 = '分析引擎未啟動，請檢查禪道後台守護進程或稍後重試。';
$lang->admin->olap->queueNotRunning            = '後台佇列進程未正常運行，請檢查禪道後台守護進程。';
$lang->admin->olap->invalidEngine              = '請選擇有效的分析引擎。';
$lang->admin->olap->enable                     = '啟用 DuckDB 查詢';
$lang->admin->olap->port                       = '連接埠';
$lang->admin->olap->portDesc                   = '資料同步和查詢服務的監聽連接埠';
$lang->admin->olap->dataRoot                   = '資料目錄';
$lang->admin->olap->syncInterval               = '同步間隔';
$lang->admin->olap->syncIntervalList           = array(5 => '5 分鐘', 10 => '10 分鐘', 15 => '15 分鐘', 30 => '30 分鐘', 60 => '1 小時', 120 => '2 小時', 360 => '6 小時', 720 => '12 小時', 1440 => '24 小時');
$lang->admin->olap->duckdbSqlCoverage          = 'SQL 覆蓋';
$lang->admin->olap->chartCoverage              = '圖表';
$lang->admin->olap->pivotCoverage              = '樞紐表';
$lang->admin->olap->dataviewCoverage           = '資料視圖';
$lang->admin->olap->invalidSyncInterval        = '請選擇有效的同步間隔。';
$lang->admin->olap->syncCronUpdateFailed       = '更新分析引擎檢查任務失敗，請稍後重試。';
$lang->admin->olap->generateDuckDBSQLFailed    = '產生 DuckDB SQL 失敗，請檢查後重試。';
$lang->admin->olap->binaryStatus               = '程序狀態';
$lang->admin->olap->runtimeStatus              = 'DuckDB 狀態';
$lang->admin->olap->running                    = '執行中';
$lang->admin->olap->stopped                    = '未執行';
$lang->admin->olap->healthy                    = '健康';
$lang->admin->olap->unhealthy                  = '不可用';
$lang->admin->olap->version                    = '版本';
$lang->admin->olap->manifestCount              = '資料集表數';
$lang->admin->olap->latestRun                  = '最近同步';
$lang->admin->olap->runResult                  = '最後執行結果';
$lang->admin->olap->viewRunResult              = '查看最後執行結果';
$lang->admin->olap->runStatusList              = array('idle' => '空閒', 'queued' => '排隊中', 'running' => '執行中', 'ready' => '就緒', 'success' => '成功', 'skipped' => '跳過', 'failed' => '失敗', 'disabled' => '未開啟');
$lang->admin->olap->runSuccess                 = '執行成功';
$lang->admin->olap->runFailed                  = '執行失敗';
$lang->admin->olap->runRunning                 = '正在執行';
$lang->admin->olap->runQueued                  = '等待執行';
$lang->admin->olap->triggerType                = '觸發方式';
$lang->admin->olap->triggerTypeList            = array('manual' => '手動執行', 'cron' => '定時任務', 'enable' => '啟用 DuckDB', 'disable' => '清理觸發器', 'on_demand' => '開啟同步', 'trigger_disable' => '關閉同步');
$lang->admin->olap->executionTime              = '執行時間';
$lang->admin->olap->duration                   = '耗時';
$lang->admin->olap->node                       = '執行節點';
$lang->admin->olap->runID                      = 'Run ID';
$lang->admin->olap->startedBy                  = '執行人';
$lang->admin->olap->successTables              = '成功表數';
$lang->admin->olap->failedTables               = '失敗表數';
$lang->admin->olap->tableResults               = '分表結果';
$lang->admin->olap->noError                    = '本次執行未發現錯誤。';
$lang->admin->olap->progress                   = '進度';
$lang->admin->olap->currentTable               = '目前表';
$lang->admin->olap->processedRows              = '已處理行數';
$lang->admin->olap->rebuildData                = '重建資料表';
$lang->admin->olap->rebuildTitle               = '選擇要重建的表';
$lang->admin->olap->rebuild                    = '重建選取表';
$lang->admin->olap->selectTable                = '請選擇需要重建的表。';
$lang->admin->olap->selectEnableTable          = '請選擇需要開啟同步的資料表。';
$lang->admin->olap->selectDisableTable         = '請選擇需要關閉同步的資料表。';
$lang->admin->olap->rebuildDisabledTables      = '只能重建已開啟同步的資料表。以下資料表未開啟同步：%s。請先開啟同步或取消勾選這些表。';
$lang->admin->olap->rebuildDisabledCount       = '只能重建已開啟同步的資料表。選取的表中間有 %d 張未開啟同步，請先開啟同步或取消勾選這些表。';
$lang->admin->olap->rebuilding                 = '正在提交重建任務，請稍候…';
$lang->admin->olap->rebuildRequestFailed       = '重建請求失敗，請稍後重試。';
$lang->admin->olap->rebuildStarted             = '重建任務已開始，正在同步資料。';
$lang->admin->olap->rebuildCompleted           = '資料重建完成。';
$lang->admin->olap->rebuildFailed              = '資料重建失敗，請稍後重試。';
$lang->admin->olap->invalidPort                = '連接埠必須是 1-65535 之間的整數。';
$lang->admin->olap->invalidDataRoot            = '資料目錄不能為空。';
$lang->admin->olap->dataRootTip                = 'DuckDB 資料的儲存目錄';
$lang->admin->olap->dataRootMustBeAbsolute     = '資料目錄必須使用絕對路徑。';
$lang->admin->olap->dataRootInvalid            = '資料目錄格式無效，請重新選擇。';
$lang->admin->olap->dataRootInWebRoot          = '資料目錄不能位於 Web 根目錄中，否則分析資料和存取權杖可能被直接下載。請選擇 Web 根目錄外的目錄。';
$lang->admin->olap->syncInProgress             = '分析資料正在同步或切換，請等待目前任務結束後再試。';
$lang->admin->olap->syncLeaseConflict          = '分析引擎切換正在由其他請求處理，請稍後重試。';
$lang->admin->olap->syncLeaseUnavailable       = '無法讀取分析同步狀態，請檢查資料庫連線或稍後重試。';
$lang->admin->olap->syncStateResetFailed       = '新資料目錄已啟動，但同步狀態重設失敗，請稍後重試。';
$lang->admin->olap->engineSwitchResetFailed    = '無法清理先前的同步記錄和設定，已取消切換，請稍後重試。';
$lang->admin->olap->resetIncomplete            = '舊分析清單已廢棄，但切換尚未完成。請重新啟用 DuckDB 以繼續完整重建。';
$lang->admin->olap->dataRootChangedQueued      = '資料目錄已更新，舊目錄未做處理；新目錄的全量重建任務已加入佇列。';
$lang->admin->olap->dataRootChangedQueueFailed = '資料目錄已更新，但全量重建任務建立失敗，請稍後手動重建或等待定時任務重試。';
$lang->admin->olap->binaryMissing              = '找不到可執行的禪道後台守護進程，請檢查 bin/daemon 是否存在且具有執行權限。';
$lang->admin->olap->runtimeStartFailed         = '分析引擎暫時無法啟動。系統已嘗試自動恢復，請稍後重新偵測；如果持續失敗，請查看分析引擎診斷日誌。';
$lang->admin->olap->runtimeStartDiagnosis      = '分析引擎服務啟動失敗。請檢查所選連接埠是否已被其他程式佔用，並確認資料目錄可存取後重試；如仍失敗，請查看分析引擎診斷日誌。';
$lang->admin->olap->recheck                    = '重新偵測';
$lang->admin->olap->table                      = '表';
$lang->admin->olap->sourceType                 = '來源';
$lang->admin->olap->builtinTable               = '內建表';
$lang->admin->olap->workflowTable              = '工作流表';
$lang->admin->olap->workflowTag                = '工作流';
$lang->admin->olap->status                     = '狀態';
$lang->admin->olap->generation                 = 'Generation';
$lang->admin->olap->lastSuccess                = '最近成功';
$lang->admin->olap->lastError                  = '最近錯誤';
$lang->admin->olap->saveSettings               = '儲存設定';
