<?php
/**
 * The admin module zh-cn file of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.cnezsoft.com)
 * @license     ZPL(http://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Chunsheng Wang <chunsheng@cnezsoft.com>
 * @package     admin
 * @version     $Id: zh-cn.php 4767 2013-05-05 06:10:13Z wwccss $
 * @link        https://www.zentao.net
 */
$lang->admin->index           = '后台管理首页';
$lang->admin->sso             = 'ZDOO集成';
$lang->admin->ssoAction       = 'ZDOO集成';
$lang->admin->safeIndex       = '密码安全设置';
$lang->admin->checkWeak       = '弱口令检查';
$lang->admin->register        = '登记';
$lang->admin->resetPWDSetting = '重置密码设置';
$lang->admin->setModuleIndex  = '系统功能配置';

/* 数据处理公共。Common data processing. */
$lang->admin->database     = '数据处理';
$lang->admin->startUpdate  = '开始更新';
$lang->admin->noNeedUpdate = '没有数据表需要更新。';

/* 表引擎。Table engine. */
$lang->admin->tableEngine     = '表引擎';
$lang->admin->tableEngineTips = '检测到 %s 个数据表需要更新。';
$lang->admin->tableEngineFail = '数据表 %s 的引擎更新失败。';
$lang->admin->changingTable   = '正在更新数据表 %s ...';
$lang->admin->changeSuccess   = '数据表 %s 的引擎已更新为 InnoDB。';
$lang->admin->changeFail      = "更新数据表 %s 的引擎失败，原因：<span class='text-red'>%s</span>。";
$lang->admin->changeFinished  = "数据库引擎更新完成，成功 %s 个，共 %s 个。";
$lang->admin->errorInnodb     = '您当前的数据库不支持使用 InnoDB 数据表引擎。';
$lang->admin->engineSummary   = "有 %s 个数据表不是 InnoDB 引擎";

/* DuckDB / OLAP。 */
$lang->admin->olap = new stdclass();
$lang->admin->olap->common                     = '分析引擎';
$lang->admin->olap->chooseEngine               = '选择分析引擎';
$lang->admin->olap->engineHint                 = '业务数据库适合实时查询，DuckDB 适合大屏、透视表和复杂统计分析。';
$lang->admin->olap->businessDatabase           = '当前业务数据库';
$lang->admin->olap->businessDesc               = '直接查询当前业务数据，始终与业务数据保持一致。';
$lang->admin->olap->duckdb                     = 'DuckDB';
$lang->admin->olap->duckdbDesc                 = '周期性同步业务数据到 DuckDB，查询速度更快。';
$lang->admin->olap->databaseType               = '数据库类型';
$lang->admin->olap->realtime                   = '实时数据';
$lang->admin->olap->analysisData               = '分析数据';
$lang->admin->olap->ready                      = '已就绪';
$lang->admin->olap->notReady                   = '等待同步';
$lang->admin->olap->runtimeOverview            = '运行状态';
$lang->admin->olap->duckdbSettings             = 'DuckDB 运行设置';
$lang->admin->olap->duckdbStrictTip            = 'DuckDB 尚未完成同步或 SQL 无法执行时，查询会直接提示错误，不会回退业务数据库。';
$lang->admin->olap->syncTables                 = '数据同步';
$lang->admin->olap->noRun                      = '暂无同步记录';
$lang->admin->olap->notRunning                 = '分析引擎未启动，请检查禅道后台守护进程或稍后重试。';
$lang->admin->olap->queueNotRunning            = '后台队列进程未正常运行，请检查禅道后台守护进程。';
$lang->admin->olap->invalidEngine              = '请选择有效的分析引擎。';
$lang->admin->olap->enable                     = '启用 DuckDB 查询';
$lang->admin->olap->port                       = '端口';
$lang->admin->olap->portDesc                   = '数据同步和查询服务的监听端口';
$lang->admin->olap->dataRoot                   = '数据目录';
$lang->admin->olap->syncInterval               = '同步间隔';
$lang->admin->olap->syncIntervalList           = array(5 => '5 分钟', 10 => '10 分钟', 15 => '15 分钟', 30 => '30 分钟', 60 => '1 小时', 120 => '2 小时', 360 => '6 小时', 720 => '12 小时', 1440 => '24 小时');
$lang->admin->olap->duckdbSqlCoverage          = 'SQL 覆盖';
$lang->admin->olap->chartCoverage              = '图表';
$lang->admin->olap->pivotCoverage              = '透视表';
$lang->admin->olap->dataviewCoverage           = '数据视图';
$lang->admin->olap->invalidSyncInterval        = '请选择有效的同步间隔。';
$lang->admin->olap->syncCronUpdateFailed       = '更新分析引擎检查任务失败，请稍后重试。';
$lang->admin->olap->generateDuckDBSQLFailed    = '生成 DuckDB SQL 失败，请检查后重试。';
$lang->admin->olap->binaryStatus               = '进程状态';
$lang->admin->olap->runtimeStatus              = 'DuckDB 状态';
$lang->admin->olap->running                    = '运行中';
$lang->admin->olap->stopped                    = '未运行';
$lang->admin->olap->healthy                    = '健康';
$lang->admin->olap->unhealthy                  = '不可用';
$lang->admin->olap->version                    = '版本';
$lang->admin->olap->manifestCount              = '数据集表数';
$lang->admin->olap->latestRun                  = '最近同步';
$lang->admin->olap->runResult                  = '最后执行结果';
$lang->admin->olap->viewRunResult              = '查看最后执行结果';
$lang->admin->olap->runStatusList              = array('idle' => '空闲', 'queued' => '排队中', 'running' => '运行中', 'ready' => '就绪', 'success' => '成功', 'skipped' => '跳过', 'failed' => '失败', 'disabled' => '未开启');
$lang->admin->olap->runSuccess                 = '执行成功';
$lang->admin->olap->runFailed                  = '执行失败';
$lang->admin->olap->runRunning                 = '正在执行';
$lang->admin->olap->runQueued                  = '等待执行';
$lang->admin->olap->triggerType                = '触发方式';
$lang->admin->olap->triggerTypeList            = array('manual' => '手动执行', 'cron' => '定时任务', 'enable' => '启用 DuckDB', 'disable' => '清理触发器', 'on_demand' => '开启同步', 'trigger_disable' => '关闭同步');
$lang->admin->olap->executionTime              = '执行时间';
$lang->admin->olap->duration                   = '耗时';
$lang->admin->olap->node                       = '执行节点';
$lang->admin->olap->runID                      = 'Run ID';
$lang->admin->olap->startedBy                  = '执行人';
$lang->admin->olap->successTables              = '成功表数';
$lang->admin->olap->failedTables               = '失败表数';
$lang->admin->olap->tableResults               = '分表结果';
$lang->admin->olap->noError                    = '本次执行未发现错误。';
$lang->admin->olap->progress                   = '进度';
$lang->admin->olap->currentTable               = '当前表';
$lang->admin->olap->processedRows              = '已处理行数';
$lang->admin->olap->rebuildData                = '重建表数据';
$lang->admin->olap->rebuildTitle               = '选择要重建的表';
$lang->admin->olap->rebuild                    = '重建选中表';
$lang->admin->olap->selectTable                = '请选择需要重建的表。';
$lang->admin->olap->selectEnableTable          = '请选择需要开启同步的表。';
$lang->admin->olap->selectDisableTable         = '请选择需要关闭同步的表。';
$lang->admin->olap->rebuildDisabledTables      = '只能重建已开启同步的数据表。以下数据表未开启同步：%s。请先开启同步或取消勾选这些表。';
$lang->admin->olap->rebuildDisabledCount       = '只能重建已开启同步的数据表。选中的表中有 %d 张未开启同步，请先开启同步或取消勾选这些表。';
$lang->admin->olap->rebuilding                 = '正在提交重建任务，请稍候…';
$lang->admin->olap->rebuildRequestFailed       = '重建请求失败，请稍后重试。';
$lang->admin->olap->rebuildStarted             = '重建任务已开始，正在同步数据。';
$lang->admin->olap->rebuildCompleted           = '数据重建完成。';
$lang->admin->olap->rebuildFailed              = '数据重建失败，请稍后重试。';
$lang->admin->olap->invalidPort                = '端口必须是 1-65535 之间的整数。';
$lang->admin->olap->invalidDataRoot            = '数据目录不能为空。';
$lang->admin->olap->dataRootTip                = 'DuckDB 数据的存储目录';
$lang->admin->olap->dataRootMustBeAbsolute     = '数据目录必须使用绝对路径。';
$lang->admin->olap->dataRootInvalid            = '数据目录格式无效，请重新选择。';
$lang->admin->olap->dataRootInWebRoot          = '数据目录不能位于 Web 根目录中，否则分析数据和访问令牌可能被直接下载。请选择 Web 根目录外的目录。';
$lang->admin->olap->syncInProgress             = '分析数据正在同步或切换，请等待当前任务结束后再试。';
$lang->admin->olap->syncLeaseConflict          = '分析引擎切换正在被其他请求处理，请稍后重试。';
$lang->admin->olap->syncLeaseUnavailable       = '无法读取分析同步状态，请检查数据库连接或稍后重试。';
$lang->admin->olap->syncStateResetFailed       = '新数据目录已启动，但同步状态重置失败，请稍后重试。';
$lang->admin->olap->engineSwitchResetFailed    = '无法清理之前的同步记录和配置，已取消切换，请稍后重试。';
$lang->admin->olap->resetIncomplete            = '旧分析清单已废弃，但切换尚未完成。请重新启用 DuckDB 以继续完整重建。';
$lang->admin->olap->dataRootChangedQueued      = '数据目录已更新，旧目录未做处理；新目录的全量重建任务已加入队列。';
$lang->admin->olap->dataRootChangedQueueFailed = '数据目录已更新，但全量重建任务创建失败，请稍后手动重建或等待定时任务重试。';
$lang->admin->olap->enableQueued               = '已切换到 DuckDB，正在后台安装触发器并同步数据。';
$lang->admin->olap->enableQueuedReused         = 'DuckDB 初始化任务正在执行，已复用当前任务。';
$lang->admin->olap->enableAlreadyActive        = 'DuckDB 已完成初始化。';
$lang->admin->olap->enableQueueFailed          = 'DuckDB 启用任务创建失败，当前仍使用业务数据库。';
$lang->admin->olap->enableWorkerStartFailed    = '同步任务加入后台队列失败，DuckDB 已切回业务数据库。';
$lang->admin->olap->disableQueued              = '查询已切回业务数据库，触发器清理任务已排队。';
$lang->admin->olap->disableQueueFailed         = '查询已切回业务数据库，但触发器清理任务创建失败，请稍后重试。';
$lang->admin->olap->disableWorkerStartFailed   = '已切回业务数据库，但后台清理任务加入队列失败，请检查后台守护进程和 PHP CLI 配置。';
$lang->admin->olap->disableCompleted           = '查询已切回业务数据库，触发器清理完成。';
$lang->admin->olap->disableFailed              = '查询已切回业务数据库，但触发器清理失败，请查看最后执行结果。';
$lang->admin->olap->workerStartFailed          = '同步任务已创建，但加入后台队列失败，请检查后台守护进程和 PHP CLI 配置。';
$lang->admin->olap->tablePolicy                = '同步表配置';
$lang->admin->olap->enabledPolicy              = '启用策略';
$lang->admin->olap->triggerState               = '触发器状态';
$lang->admin->olap->permissionGuidance         = 'DBA 授权建议';
$lang->admin->olap->invalidTable               = '数据表无效。';
$lang->admin->olap->invalidTablePolicy         = '表启用策略无效。';
$lang->admin->olap->saveTablePolicyFailed      = '保存表同步策略失败。';
$lang->admin->olap->tablePolicyPartial         = '已保存 %s 张表，%s 张表保存失败。';
$lang->admin->olap->tablePolicyTip             = '可同时选择多张表应用相同策略。';
$lang->admin->olap->enabledPolicyList          = array('core' => '核心表', 'on_demand' => '按需同步', 'disabled' => '禁用', 'forbidden' => '禁止同步');
$lang->admin->olap->syncSettings               = '同步设置';
$lang->admin->olap->syncStatus                 = '同步状态';
$lang->admin->olap->tableSyncStateList         = array('notEnabled' => '未开启', 'forbidden' => '不可同步', 'failed' => '同步异常', 'syncing' => '同步中', 'pending' => '待同步', 'synced' => '已同步', 'disabling' => '关闭中');
$lang->admin->olap->syncStatusOperationTip     = '勾选表后，可开启或关闭同步。只有已开启同步的表才能重建数据。';
$lang->admin->olap->enableSyncTrigger          = '开启同步';
$lang->admin->olap->disableSyncTrigger         = '关闭同步';
$lang->admin->olap->syncEnabled                = '已开启';
$lang->admin->olap->syncDisabled               = '未开启';
$lang->admin->olap->syncStatusSaving           = '正在保存同步状态，请稍候…';
$lang->admin->olap->syncStatusSaveFailed       = '同步状态保存失败，请稍后重试。';
$lang->admin->olap->syncActionTimeout           = '同步操作处理时间较长，后台可能仍在继续处理。请稍后查看同步状态。';
$lang->admin->olap->syncTriggerQueueFailed     = '同步触发器任务创建失败，请稍后重试。';
$lang->admin->olap->syncStatusSaved            = '同步设置已保存。';
$lang->admin->olap->statusRefreshFailed        = '刷新分析引擎状态失败，请稍后重试。';
$lang->admin->olap->triggerStateList           = array('absent' => '未安装', 'requested' => '待安装', 'installed' => '已安装', 'removing' => '待删除', 'error' => '安装失败');
$lang->admin->olap->healthIssues               = '运行巡检问题';
$lang->admin->olap->estimatedRows              = '估算行数';
$lang->admin->olap->tableSize                  = '表大小';
$lang->admin->olap->retryTriggerQueued         = '触发器安装请求已排队，Provisioner 将重新执行。';
$lang->admin->olap->retryTriggerFailed         = '触发器安装请求提交失败。';
$lang->admin->olap->retry                     = '重试';
$lang->admin->olap->binaryMissing              = '未找到可执行的禅道后台守护进程，请检查 bin/daemon 是否存在且具有执行权限。';
$lang->admin->olap->runtimeStartFailed         = '分析引擎暂时无法启动。系统已尝试自动恢复，请稍后重新检测；如果持续失败，请查看分析引擎诊断日志。';
$lang->admin->olap->runtimeStartDiagnosis      = '分析引擎服务启动失败。请检查所选端口是否已被其他程序占用，并确认数据目录可访问后重试；如仍失败，请查看分析引擎诊断日志。';
$lang->admin->olap->recheck                    = '重新检测';
$lang->admin->olap->table                      = '表';
$lang->admin->olap->sourceType                 = '来源';
$lang->admin->olap->builtinTable               = '内置表';
$lang->admin->olap->workflowTable              = '工作流表';
$lang->admin->olap->workflowTag                = '工作流';
$lang->admin->olap->status                     = '状态';
$lang->admin->olap->generation                 = 'Generation';
$lang->admin->olap->lastSuccess                = '最近成功';
$lang->admin->olap->lastError                  = '最近错误';
$lang->admin->olap->saveSettings               = '保存设置';

/* 字符集。Charset. */
$lang->admin->charset         = '字符集';
$lang->admin->charsetHasDiff  = '检测到 %s 个数据表需要更新。';
$lang->admin->charsetChanging = '正在更新数据表 %s ...';
$lang->admin->charsetSuccess  = '数据表 %s 的字符集已更新。';
$lang->admin->charsetFail     = '数据表 %s 字符集更新失败，原因：%s。';
$lang->admin->charsetFailed   = '更新失败';
$lang->admin->charsetFinished = '字符集更新完成，成功 %s 个，共 %s 个。';

/* 数据库视图。Database views. */
$lang->admin->dbView           = '数据库视图';
$lang->admin->dbViewTips       = '检测到 %s 个数据库视图可以更新。';
$lang->admin->dbViewRegenerate = '正在更新数据库视图 %s ...';
$lang->admin->dbViewSuccess    = '数据库视图 %s 已更新。';
$lang->admin->dbViewFail       = '数据库视图 %s 更新失败。';
$lang->admin->dbViewResult     = '数据库视图更新完成，成功 %s 个，共 %s 个。';
$lang->admin->dbViewFailed     = '部分数据库视图更新失败，请稍后重试。';

$lang->admin->mon              = '月';
$lang->admin->day              = '天';
$lang->admin->updateDynamics   = '更新动态';
$lang->admin->updatePatch      = '补丁更新';
$lang->admin->upgradeRecommend = '推荐升级';
$lang->admin->zentaoUsed       = '您已使用禅道';

$lang->admin->api                  = '接口';
$lang->admin->log                  = '日志';
$lang->admin->setting              = '设置';
$lang->admin->setFlow              = '流程配置';
$lang->admin->pluginRecommendation = '插件推荐';
$lang->admin->zentaoInfo           = '禅道信息';
$lang->admin->officialAccount      = '官方公众号';
$lang->admin->publicClass          = '公开课';
$lang->admin->days                 = '日志保存天数';
$lang->admin->resetPWDByMail       = '通过邮箱重置密码';
$lang->admin->followUs             = '扫码关注公众号';
$lang->admin->followUsContent      = '随时查看禅道动态、活动信息、也可获取帮助支持';

$lang->admin->info = new stdclass();
$lang->admin->info->version = '当前系统的版本是%s，';
$lang->admin->info->links   = '您可以访问以下链接：';
$lang->admin->info->account = "您的禅道社区账户为%s。";
$lang->admin->info->log     = '超出存天数的日志会被删除，需要开启计划任务。';

$lang->admin->notice = new stdclass();
$lang->admin->notice->register                = "可%s禅道社区 www.zentao.net，及时获得禅道最新信息。";
$lang->admin->notice->ignore                  = "不再提示";
$lang->admin->notice->int                     = "『%s』应当是正整数。";
$lang->admin->notice->confirmDisableStoryType = "‘{type}’功能关闭后，系统会将项目和执行内已经关联的相应‘{type}’全部移除, 操作不可逆";
$lang->admin->notice->openDependFeature       = '使用“{source}”功能时需要同步开启“{target}”功能。';
$lang->admin->notice->closeDependFeature      = '关闭“{source}”功能时需要同步关闭“{target}”功能。';

$lang->admin->registerNotice = new stdclass();
$lang->admin->registerNotice->common     = '注册新帐号';
$lang->admin->registerNotice->caption    = '禅道社区登记';
$lang->admin->registerNotice->click      = '点击此处';
$lang->admin->registerNotice->lblAccount = '请设置您的用户名，英文字母和数字的组合，三位以上。';
$lang->admin->registerNotice->lblPasswd  = '请设置您的密码。数字和字母的组合，六位以上。';
$lang->admin->registerNotice->submit     = '登记';
$lang->admin->registerNotice->submitHere = '在此登记';
$lang->admin->registerNotice->bind       = "绑定已有帐号";
$lang->admin->registerNotice->success    = "登记账户成功";

$lang->admin->bind = new stdclass();
$lang->admin->bind->caption = '关联社区帐号';
$lang->admin->bind->success = "关联账户成功";
$lang->admin->bind->submit  = "绑定";

$lang->admin->setModule = new stdclass();
$lang->admin->setModule->module   = '功能点';
$lang->admin->setModule->optional = '可选功能';
$lang->admin->setModule->opened   = '已开启';
$lang->admin->setModule->closed   = '已关闭';

$lang->admin->setModule->my       = '地盘';
$lang->admin->setModule->product  = $lang->productCommon;
$lang->admin->setModule->project  = $lang->projectCommon;
$lang->admin->setModule->qa       = '测试';
$lang->admin->setModule->assetlib = '资产库';
$lang->admin->setModule->other    = '其他功能';

$lang->admin->setModule->program        = '项目集';
$lang->admin->setModule->testsuite      = '套件';
$lang->admin->setModule->automated      = '自动化';
$lang->admin->setModule->AI             = 'AI';
$lang->admin->setModule->BI             = 'BI';
$lang->admin->setModule->workestimation = '估算';
$lang->admin->setModule->score          = '积分';
$lang->admin->setModule->repo           = '代码';
$lang->admin->setModule->issue          = '问题';
$lang->admin->setModule->risk           = '风险';
$lang->admin->setModule->opportunity    = '机会';
$lang->admin->setModule->process        = '过程';
$lang->admin->setModule->auditplan      = '质量保证';
$lang->admin->setModule->meeting        = '会议';
$lang->admin->setModule->roadmap        = '路线图';
$lang->admin->setModule->track          = '矩阵';
$lang->admin->setModule->ER             = $lang->ERCommon;
$lang->admin->setModule->UR             = $lang->URCommon;
$lang->admin->setModule->deliverable    = '交付物';
$lang->admin->setModule->cm             = '基线';
$lang->admin->setModule->change         = '项目变更';
$lang->admin->setModule->researchplan   = '调研';
$lang->admin->setModule->gapanalysis    = '培训';
$lang->admin->setModule->storylib       = '需求库';
$lang->admin->setModule->caselib        = '用例库';
$lang->admin->setModule->issuelib       = '问题库';
$lang->admin->setModule->risklib        = '风险库';
$lang->admin->setModule->opportunitylib = '机会库';
$lang->admin->setModule->practicelib    = '最佳实践库';
$lang->admin->setModule->componentlib   = '组件库';
$lang->admin->setModule->devops         = 'DevOps';
$lang->admin->setModule->deliverable    = '交付物';
$lang->admin->setModule->kanban         = '通用看板';
$lang->admin->setModule->OA             = '办公';
$lang->admin->setModule->deploy         = '运维';
$lang->admin->setModule->traincourse    = '学堂';
$lang->admin->setModule->setCode        = '代号';
$lang->admin->setModule->measrecord     = '度量';

$lang->admin->safe = new stdclass();
$lang->admin->safe->common                   = '安全策略';
$lang->admin->safe->set                      = '密码安全设置';
$lang->admin->safe->password                 = '密码安全';
$lang->admin->safe->weak                     = '常用弱口令';
$lang->admin->safe->reason                   = '类型';
$lang->admin->safe->checkWeak                = '弱口令扫描';
$lang->admin->safe->changeWeak               = '修改弱口令密码';
$lang->admin->safe->loginCaptcha             = '登录使用验证码';
$lang->admin->safe->modifyPasswordFirstLogin = '首次登录修改密码';
$lang->admin->safe->passwordStrengthWeak     = '密码强度小于系统设置';

$lang->admin->safe->modeList[0] = '不检查';
$lang->admin->safe->modeList[1] = '中';
$lang->admin->safe->modeList[2] = '强';

$lang->admin->safe->modeRuleList[1] = '6位及以上，包含大小写字母，数字。';
$lang->admin->safe->modeRuleList[2] = '10位及以上，包含大小写字母，数字，特殊字符。';

$lang->admin->safe->reasonList['weak']     = '常用弱口令';
$lang->admin->safe->reasonList['account']  = '与帐号相同';
$lang->admin->safe->reasonList['mobile']   = '与手机相同';
$lang->admin->safe->reasonList['phone']    = '与电话相同';
$lang->admin->safe->reasonList['birthday'] = '与生日相同';

$lang->admin->safe->modifyPasswordList[1] = '必须修改';
$lang->admin->safe->modifyPasswordList[0] = '不强制';

$lang->admin->safe->loginCaptchaList[1] = '是';
$lang->admin->safe->loginCaptchaList[0] = '否';

$lang->admin->safe->resetPWDList[1] = '开启';
$lang->admin->safe->resetPWDList[0] = '关闭';

$lang->admin->safe->noticeMode     = '系统会在创建和修改用户、修改密码的时候检查用户口令。';
$lang->admin->safe->noticeWeakMode = '系统会在登录、创建和修改用户、修改密码的时候检查用户口令。';
$lang->admin->safe->noticeStrong   = '密码长度越长，含有大写字母或数字或特殊符号越多，密码字母越不重复，安全度越强！';
$lang->admin->safe->noticeGd       = '系统检测到您的服务器未安装GD模块或未启用FreeType支持，无法使用验证码功能，请安装后使用。';

$lang->admin->menuSetting['system']['name']        = '系统设置';
$lang->admin->menuSetting['system']['desc']        = '备份、聊天、安全等系统各要素配置。';
$lang->admin->menuSetting['user']['name']          = '人员管理';
$lang->admin->menuSetting['user']['desc']          = '维护部门、添加人员、分组配置权限。';
$lang->admin->menuSetting['switch']['name']        = '功能开关';
$lang->admin->menuSetting['switch']['desc']        = '打开、关闭系统部分功能。';
$lang->admin->menuSetting['feature']['name']       = '功能配置';
$lang->admin->menuSetting['feature']['desc']       = '按照功能菜单进行系统的要素配置。';
$lang->admin->menuSetting['template']['name']      = '文档模板';
$lang->admin->menuSetting['template']['desc']      = '配置文档的模板类型和模板内容。';
$lang->admin->menuSetting['message']['name']       = '通知设置';
$lang->admin->menuSetting['message']['desc']       = '配置通知路径，自定义需要通知的动作。';
$lang->admin->menuSetting['extension']['name']     = '插件管理';
$lang->admin->menuSetting['extension']['desc']     = '浏览、安装插件。';
$lang->admin->menuSetting['dev']['name']           = '二次开发';
$lang->admin->menuSetting['dev']['desc']           = '支持对系统进行二次开发。';
$lang->admin->menuSetting['convert']['name']       = '数据导入';
$lang->admin->menuSetting['convert']['desc']       = '第三方系统的数据导入。';
$lang->admin->menuSetting['adminregister']['name'] = '加入禅道社区';
$lang->admin->menuSetting['adminregister']['desc'] = '获取项目管理大礼包、技术支持服务、体验各版本Demo。';

$lang->admin->updateDynamics   = '更新动态';
$lang->admin->updatePatch      = '补丁更新';
$lang->admin->upgradeRecommend = '推荐升级';
$lang->admin->zentaoUsed       = '您已使用禅道';
$lang->admin->noPriv           = '您没有访问该区块的权限。';

$lang->admin->openTag = '禅道';
$lang->admin->bizTag  = '禅道企业版';
$lang->admin->maxTag  = '禅道旗舰版';
$lang->admin->ipdTag  = '禅道IPD版';

$lang->admin->bizInfoURL    = 'https://www.zentao.net/page/enterprise.html';
$lang->admin->maxInfoURL    = 'https://www.zentao.net/page/max.html';
$lang->admin->productDetail = '查看详情';
$lang->admin->productFeature['biz'][] = '工时管理、甘特图、导入导出';
$lang->admin->productFeature['biz'][] = '40+内置统计报表、自定义报表功能';
$lang->admin->productFeature['biz'][] = '强大的自定义工作流、反馈管理功能';
$lang->admin->productFeature['biz'][] = '价格厚道，专属技术支持服务';
$lang->admin->productFeature['max'][] = '120+概念，全面覆盖瀑布管理模型';
$lang->admin->productFeature['max'][] = '项目管理可视化，精准掌控项目进度';
$lang->admin->productFeature['max'][] = '资产库管理，为项目提供数据支撑';
$lang->admin->productFeature['max'][] = '严格权限控制，方式灵活安全';
$lang->admin->productFeature['ipd'][] = '内置需求池管理，用于需求收集分发';
$lang->admin->productFeature['ipd'][] = '完整支持产品路标规划和立项流程';
$lang->admin->productFeature['ipd'][] = '提供完整的市场管理、调研管理和报告管理';
$lang->admin->productFeature['ipd'][] = '提供完整的IPD研发流程，内置TR和DCP评审';

$lang->admin->community = new stdclass();
$lang->admin->community->registerTitle       = '加入禅道社区';
$lang->admin->community->skip                = '跳过';
$lang->admin->community->uxPlanTitle         = '禅道用户体验改进计划';
$lang->admin->community->loginFailed         = '登录失败';
$lang->admin->community->loginFailedMobile   = '请填写手机号';
$lang->admin->community->loginFailedCode     = '请填写验证码';
$lang->admin->community->officialWebsite     = '禅道官网 ';
$lang->admin->community->uxPlanWithBookTitle = '《禅道用户体验改进计划》';
$lang->admin->community->uxPlanStatusTitle   = '帮助我们了解产品使用情况。';
$lang->admin->community->mobile              = '手机号';
$lang->admin->community->smsCode             = '验证码';
$lang->admin->community->sendCode            = '获取验证码';
$lang->admin->community->join                = '加入';
$lang->admin->community->joinDesc            = '帮助我们了解产品使用情况。';
$lang->admin->community->captchaTip          = '请输入验证码';
$lang->admin->community->sure                = '<span style="font-size: 15px;">&nbsp;&nbsp;确定</span>';
$lang->admin->community->unBindText          = '解绑';
$lang->admin->community->welcome             = '加入禅道社区';
$lang->admin->community->welcomeForBound     = '您已加入禅道社区，您的账号为：';
$lang->admin->community->advantage1          = '项目管理大礼包';
$lang->admin->community->advantage2          = '技术支持服务';
$lang->admin->community->advantage3          = '体验各版本Demo';
$lang->admin->community->advantage4          = '禅道软件手册';
$lang->admin->community->goCommunity         = '前往社区';
$lang->admin->community->giftPackage         = '填信息领礼包';
$lang->admin->community->enterMobile         = '请输入手机号';
$lang->admin->community->enterCode           = '请输入验证码';
$lang->admin->community->goBack              = '返回';
$lang->admin->community->reSend              = '重新发送';
$lang->admin->community->unbindTitle         = '确认与禅道解绑吗';
$lang->admin->community->unbindContent       = '解绑后将无法通过禅道软件直接跳转禅道官网';
$lang->admin->community->cancelButton        = '取消';
$lang->admin->community->unbindButton        = '解绑';
$lang->admin->community->joinSuccess         = '加入禅道社区成功';
$lang->admin->community->receiveGiftPackage  = '领取项目礼包';
$lang->admin->community->giftPackageSuccess  = '提交成功';

$lang->admin->community->positionList['项目经理']    = '项目经理';
$lang->admin->community->positionList['研发主管']    = '研发主管';
$lang->admin->community->positionList['运营']       = '运营';
$lang->admin->community->positionList['采购']       = '采购';
$lang->admin->community->positionList['产品经理']    = '产品经理';
$lang->admin->community->positionList['UI/UX设计师'] = 'UI/UX设计师';
$lang->admin->community->positionList['前端开发']    = '前端开发';
$lang->admin->community->positionList['后端开发']    = '后端开发';
$lang->admin->community->positionList['全栈开发']    = '全栈开发';
$lang->admin->community->positionList['测试 / QA']  = '测试 / QA';
$lang->admin->community->positionList['架构师']      = '架构师';

$lang->admin->community->solvedProblems['产品管理']   = '产品管理';
$lang->admin->community->solvedProblems['项目管理']   = '项目管理';
$lang->admin->community->solvedProblems['BUG管理']   = 'BUG管理';
$lang->admin->community->solvedProblems['工作流管理'] = '工作流管理';
$lang->admin->community->solvedProblems['效能管理']   = '效能管理';
$lang->admin->community->solvedProblems['文档管理']   = '文档管理';
$lang->admin->community->solvedProblems['反馈管理']   = '反馈管理';
$lang->admin->community->solvedProblems['其他']      = '其他';

$lang->admin->community->giftPackageFormNickname = '如何称呼您';
$lang->admin->community->giftPackageFormPosition = '您的职位';
$lang->admin->community->giftPackageFormCompany  = '公司名称';
$lang->admin->community->giftPackageFormQuestion = '您想使用禅道解决哪些项目管理问题';

$lang->admin->community->giftPackageFailed         = '提交失败';
$lang->admin->community->giftPackageFailedNickname = '请填写称呼';
$lang->admin->community->giftPackageFailedPosition = '请填写职位';
$lang->admin->community->giftPackageFailedCompany  = '请填写公司名称';

$lang->admin->community->uxPlan = new stdclass();
$lang->admin->community->uxPlan->agree  = '已同意';
$lang->admin->community->uxPlan->cancel = '已取消';

$lang->admin->community->unBind = new stdclass();
$lang->admin->community->unBind->success = '已解绑';

$lang->admin->nickname       = '称呼';
$lang->admin->position       = '职位';
$lang->admin->company        = '公司名称';
$lang->admin->solvedProblems = '项目管理问题';

$lang->admin->mobile  = '手机号';
$lang->admin->code    = '短信验证码';
$lang->admin->agreeUX = '用户体验计划';

$lang->admin->metricLib = new stdclass();
$lang->admin->metricLib->common      = '度量库';
$lang->admin->metricLib->startUpdate = '开始更新';
$lang->admin->metricLib->updating    = '正在更新';
$lang->admin->metricLib->updated     = '更新完成';
$lang->admin->metricLib->tips        = "由于度量库表数据量较大，更新索引可能需要较长时间，请在业务低峰期操作。在此期间您可以进行其他操作，但请勿关闭当前页面或浏览器。";

include dirname(__FILE__) . '/menu.php';
