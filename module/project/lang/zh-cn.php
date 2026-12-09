<?php
global $app;
global $config;

/* Actions. */
$lang->project->createGuide         = "选择{$lang->projectCommon}模板";
$lang->project->index               = "{$lang->projectCommon}仪表盘";
$lang->project->home                = "{$lang->projectCommon}主页";
$lang->project->create              = "创建{$lang->projectCommon}";
$lang->project->edit                = "编辑{$lang->projectCommon}";
$lang->project->batchEdit           = "批量编辑{$lang->projectCommon}";
$lang->project->view                = "{$lang->projectCommon}概况";
$lang->project->batchEdit           = '批量编辑';
$lang->project->browse              = "{$lang->projectCommon}列表";

$lang->project->all                 = "所有{$lang->projectCommon}";
$lang->project->involved            = "我参与的{$lang->projectCommon}";
$lang->project->start               = "启动{$lang->projectCommon}";
$lang->project->finish              = "完成{$lang->projectCommon}";
$lang->project->suspend             = "挂起{$lang->projectCommon}";
$lang->project->delete              = "删除{$lang->projectCommon}";
$lang->project->close               = "关闭{$lang->projectCommon}";
$lang->project->activate            = "激活{$lang->projectCommon}";
$lang->project->group               = "{$lang->projectCommon}权限列表";
$lang->project->createGroup         = "{$lang->projectCommon}创建分组";
$lang->project->editGroup           = "{$lang->projectCommon}编辑分组";
$lang->project->copyGroup           = "{$lang->projectCommon}复制分组";
$lang->project->manageView          = "{$lang->projectCommon}维护视野";
$lang->project->managePriv          = "{$lang->projectCommon}维护权限";
$lang->project->manageMembers       = '团队管理';
$lang->project->export              = '导出';
$lang->project->addProduct          = "新建{$lang->productCommon}";
$lang->project->manageGroupMember   = '维护分组用户';
$lang->project->moduleSetting       = '列表设置';
$lang->project->moduleOpen          = '显示项目集名';
$lang->project->moduleOpenAction    = '显示项目集名设置';
$lang->project->dynamic             = '动态';
$lang->project->execution           = '执行列表';
$lang->project->bug                 = 'Bug列表';
$lang->project->testcase            = '用例列表';
$lang->project->testtask            = '测试单列表';
$lang->project->build               = '构建';
$lang->project->updateOrder         = '排序';
$lang->project->sort                = "{$lang->projectCommon}排序";
$lang->project->whitelist           = "{$lang->projectCommon}白名单";
$lang->project->addWhitelist        = "{$lang->projectCommon}添加白名单";
$lang->project->unbindWhitelist     = "{$lang->projectCommon}移除白名单";
$lang->project->manageProducts      = "关联{$lang->productCommon}";
$lang->project->manageOtherProducts = "关联其他{$lang->productCommon}";
$lang->project->manageProductPlan   = "关联{$lang->productCommon}和计划";
$lang->project->managePlans         = '关联计划';
$lang->project->copyTitle           = "请选择要复制的{$lang->projectCommon}";
$lang->project->errorSameProducts   = "{$lang->projectCommon}不能关联多个相同的{$lang->productCommon}。";
$lang->project->errorSameBranches   = "{$lang->projectCommon}不能关联多个相同的分支。";
$lang->project->errorSamePlans      = "{$lang->projectCommon}不能关联多个相同的计划。";
$lang->project->errorNoProducts     = "最少关联一个{$lang->productCommon}";
$lang->project->copyNoProject       = "没有可用的{$lang->projectCommon}来复制";
$lang->project->searchByName        = "输入{$lang->projectCommon}名称进行检索";
$lang->project->emptyProgram        = "无项目集归属项目";
$lang->project->deleted             = '已删除';
$lang->project->linkedProducts      = "已关联{$lang->productCommon}";
$lang->project->unlinkedProducts    = '未关联';
$lang->project->testreport          = '测试报告列表';
$lang->project->selectProgram       = '项目集筛选';
$lang->project->teamMember          = '团队成员';
$lang->project->unlinkMember        = '移除成员';
$lang->project->unlinkMemberAction  = '移除团队成员';
$lang->project->batchUnlinkMember   = '批量移除团队成员';
$lang->project->copyTeamTitle       = "选择一个{$lang->projectCommon}团队来复制";
$lang->project->teamName            = '团队名称';
$lang->project->copyTeam            = '复制团队';
$lang->project->teamMembers         = '团队成员';
$lang->project->daysGreaterProject  = "可用工日不能大于{$lang->projectCommon}的可用工日『%s』";
$lang->project->errorHours          = '可用工时/天不能大于『24』';
$lang->project->workdaysExceed      = '可用工作日不能超过『%s』天';
$lang->project->teamMembersCount    = '，团队成员共%s人。';
$lang->project->allProjects         = "所有{$lang->projectCommon}";
$lang->project->ignore              = '忽略';
$lang->project->disableExecution    = "不启用{$lang->executionCommon}的{$lang->projectCommon}";
$lang->project->selectProduct       = "选择{$lang->productCommon}";
$lang->project->manageRepo          = '关联代码库';
$lang->project->linkedRepo          = '已关联代码库';
$lang->project->unlinkedRepo        = '未关联代码库';
$lang->project->executionCount      = '执行数';
$lang->project->storyType           = '关联需求概念';
$lang->project->storyCount          = '需求条目数';
$lang->project->storyPoints         = '需求规模';
$lang->project->invested            = '已投入';
$lang->project->member              = '成员';
$lang->project->manage              = '管理';
$lang->project->market              = '目标市场';
$lang->project->tips                = '提示';
$lang->project->afterInfo           = "{$lang->projectCommon}添加成功，您现在可以进行以下操作：";
$lang->project->setTeam             = '设置团队';
$lang->project->linkStory           = '关联需求';
$lang->project->createStory         = "提{$lang->SRCommon}";
$lang->project->createTask          = "创建任务";
$lang->project->createExecutionTip  = '添加%s';
$lang->project->setDoc              = '维护文档';
$lang->project->backToTaskList      = '返回任务列表';
$lang->project->backToKanban        = '返回看板';
$lang->project->backToExecutionList = '返回项目%s列表';
$lang->project->backToProjectList   = '返回项目列表';
$lang->project->deletedTip          = "抱歉，您访问的{$lang->projectCommon}已被删除。";
$lang->project->coverExecutionPriv  = "执行权限控制";
$lang->project->executionView       = "{$lang->execution->common}视图";

$lang->project->manDay          = '人天';
$lang->project->day             = '天';
$lang->project->newProduct      = '新产品';
$lang->project->associatePlan   = '关联计划';
$lang->project->tenThousandYuan = '万元';
$lang->project->planDate        = '计划日期';
$lang->project->delayInfo       = '延期 %s 天';

/* Fields. */
$lang->project->common               = "{$lang->projectCommon}";
$lang->project->id                   = "{$lang->projectCommon}ID";
$lang->project->project              = "所属{$lang->projectCommon}";
$lang->project->stage                = '阶段';
$lang->project->model                = "{$lang->projectCommon}管理方式";
$lang->project->PM                   = '负责人';
$lang->project->PO                   = "{$lang->projectCommon}负责人";
$lang->project->QD                   = '测试负责人';
$lang->project->RD                   = '发布负责人';
$lang->project->name                 = "{$lang->projectCommon}名称";
$lang->project->category             = "{$lang->projectCommon}类型";
$lang->project->desc                 = "{$lang->projectCommon}描述";
$lang->project->code                 = "{$lang->projectCommon}代号";
$lang->project->hasProduct           = "是否关联{$lang->productCommon}";
$lang->project->copy                 = "复制{$lang->projectCommon}";
$lang->project->begin                = '计划开始';
$lang->project->end                  = '计划完成';
$lang->project->status               = '状态';
$lang->project->subStatus            = '子状态';
$lang->project->type                 = "{$lang->projectCommon}类型";
$lang->project->lifetime             = "{$lang->projectCommon}周期";
$lang->project->attribute            = '阶段类型';
$lang->project->percent              = '工作量占比';
$lang->project->milestone            = '里程碑';
$lang->project->milestoneReport      = '里程碑报告';
$lang->project->output               = '输出';
$lang->project->path                 = '路径';
$lang->project->grade                = '层级';
$lang->project->version              = '版本';
$lang->project->latestVersion        = '最新计划';
$lang->project->allVersions          = '所有版本';
$lang->project->diffVersion          = '对比';
$lang->project->saveVersion          = '保存为新版本';
$lang->project->program              = '项目集';
$lang->project->parentVersion        = '父版本';
$lang->project->planDuration         = '计划周期天数';
$lang->project->realDuration         = '实际周期天数';
$lang->project->openedVersion        = '创建版本';
$lang->project->pri                  = '优先级';
$lang->project->openedBy             = '由谁创建';
$lang->project->openedDate           = '创建日期';
$lang->project->lastEditedBy         = '最后编辑人';
$lang->project->lastEditedDate       = '最后编辑日期';
$lang->project->closedBy             = '由谁关闭';
$lang->project->closedDate           = '关闭日期';
$lang->project->closedReason         = '关闭原因';
$lang->project->canceledBy           = '由谁取消';
$lang->project->canceledDate         = '取消日期';
$lang->project->team                 = '团队';
$lang->project->teamAction           = '团队列表';
$lang->project->order                = '排序';
$lang->project->budget               = '预算';
$lang->project->budgetUnit           = "（单位：{$lang->project->tenThousandYuan}）";
$lang->project->suspendedDate        = '暂停日期';
$lang->project->vision               = '界面';
$lang->project->displayCards         = '每列最大卡片数';
$lang->project->fluidBoard           = '列宽度';
$lang->project->template             = "{$lang->projectCommon}模板";
$lang->project->estimate             = '预计';
$lang->project->consume              = '消耗';
$lang->project->surplus              = '剩余';
$lang->project->progress             = '进度';
$lang->project->realProgress         = '实际进度';
$lang->project->allProgress          = '总进度';
$lang->project->weekProgress         = '本周进度';
$lang->project->dateRange            = '计划日期';
$lang->project->to                   = '至';
$lang->project->realBeganAB          = '实际开始';
$lang->project->realEndAB            = '实际完成';
$lang->project->realBegan            = '实际开始日期';
$lang->project->realEnd              = '实际完成日期';
$lang->project->stageBy              = '阶段类型';
$lang->project->bygrid               = '看板';
$lang->project->bylist               = '列表';
$lang->project->bycard               = '卡片';
$lang->project->mine                 = '我参与的';
$lang->project->myProject            = '我负责';
$lang->project->other                = '其他';
$lang->project->acl                  = '访问控制';
$lang->project->setPlanduration      = '设置工期';
$lang->project->auth                 = '权限控制';
$lang->project->durationEstimation   = '工作量估算';
$lang->project->left                 = '剩余工时';
$lang->project->consumed             = '消耗工时';
$lang->project->leftStories          = '剩余需求';
$lang->project->leftTasks            = '剩余任务';
$lang->project->leftBugs             = '剩余Bug';
$lang->project->leftHours            = '剩余工时';
$lang->project->children             = "子{$lang->projectCommon}";
$lang->project->parent               = '所属项目集';
$lang->project->allStories           = '总需求';
$lang->project->doneStories          = '已完成';
$lang->project->doneProjects         = '已结束';
$lang->project->allInput             = "{$lang->projectCommon}总投入";
$lang->project->weekly               = "{$lang->projectCommon}周报";
$lang->project->pv                   = 'PV';
$lang->project->ev                   = 'EV';
$lang->project->sv                   = 'SV';
$lang->project->ac                   = 'AC';
$lang->project->cv                   = 'CV';
$lang->project->pvTitle              = '计划完成';
$lang->project->evTitle              = '实际完成';
$lang->project->svTitle              = '进度偏差';
$lang->project->acTitle              = '实际花费';
$lang->project->cvTitle              = '成本偏差';
$lang->project->teamCount            = '人数';
$lang->project->teamSumCount         = '团队共%s人';
$lang->project->longTime             = '长期';
$lang->project->future               = '待定';
$lang->project->moreProject          = "更多{$lang->projectCommon}";
$lang->project->days                 = '可用工作日';
$lang->project->daysUnit             = '（单位：天）';
$lang->project->mailto               = '抄送给';
$lang->project->etc                  = "等";
$lang->project->product              = "所属{$lang->productCommon}";
$lang->project->branch               = '平台/分支';
$lang->project->plan                 = '所属计划';
$lang->project->createKanban         = '添加看板';
$lang->project->kanban               = '项目看板';
$lang->project->moreActions          = '更多操作';
$lang->project->taskDateLimit        = '任务时间限制';
$lang->project->batchChangePlanDate  = '修改计划日期';
$lang->project->planBegin            = '计划开始';
$lang->project->planEnd              = '计划完成';
$lang->project->adjustUnit           = '调整单位';
$lang->project->checkedTaskSummary   = "选中 <strong>%task%</strong> 个任务。";
$lang->project->batchTaskFilteredTip = '该操作只针对阶段/迭代/看板，任务将被过滤。';
$lang->project->planDateTip          = '仅修改本次选中项的计划日期。依赖关系保持不变，也不会根据依赖关系自动顺延上下游任务；如需调整，请手动处理。';
$lang->project->planFrozen           = '项目计划已冻结，不能修改计划日期。';
$lang->project->shiftNoSelection     = '请选择阶段/迭代/看板或任务。';
$lang->project->shiftInvalidDays     = '天数须为大于等于 0 的整数。';
$lang->project->shiftNoChange        = '没有需要调整的计划日期。';
$lang->project->shiftExtendParent    = '%s 超出父任务范围，将同步延长父任务的起止时间。';
$lang->project->shiftPartialSuccess  = '其余对象修改成功';
$lang->project->isTpl                = '是否模板';
$lang->project->tplWhiteList         = '模板白名单';
$lang->project->firstEnd             = '启动时的计划完成日期';
$lang->project->parallel             = '是否允许并行';
$lang->project->enabled              = '是否启用阶段';
$lang->project->linkType             = '关联类型';
$lang->project->colWidth             = '列宽';
$lang->project->minColWidth          = '最小列宽';
$lang->project->maxColWidth          = '最大列宽';

$lang->project->dateShiftDirectionList = array();
$lang->project->dateShiftDirectionList['forward']  = '前移';
$lang->project->dateShiftDirectionList['backward'] = '后移';

$lang->project->dateShiftUnitList = array();
$lang->project->dateShiftUnitList['natural'] = '自然天';
$lang->project->dateShiftUnitList['workday'] = '工作日';

$lang->project->shiftFiltered = array();
$lang->project->shiftFiltered['project']            = '%s 超出项目范围，已过滤。';
$lang->project->shiftFiltered['execution']          = "%s 超出所属{$lang->executionCommon}范围，已过滤。";
$lang->project->shiftFiltered['parentStage']        = '%s 超出父阶段范围，已过滤。';
$lang->project->shiftFiltered['serial']             = '%s 因项目的一级阶段设置串行，需要同步修改后续阶段，已过滤。';
$lang->project->shiftFiltered['parentTask']         = '%s 超出父任务范围，已过滤。';
$lang->project->shiftFiltered['emptyDate']          = '%s 未设置起止日期，已过滤。';
$lang->project->shiftFiltered['closed']             = '%s 状态为已关闭，已过滤。';
$lang->project->shiftFiltered['childStageOverflow'] = '%s 作为父级修改后会导致子阶段越界，已过滤。';
$lang->project->shiftFiltered['childTaskOverflow']  = '%s 作为父级修改后会导致子任务越界，已过滤。';
$lang->project->shiftFiltered['dateOrder']          = '%s 调整后计划开始日期晚于计划完成日期，已过滤。';

/* Project Category. */
$lang->project->projectTypeList = array();
$lang->project->projectTypeList[1] = "{$lang->productCommon}型";
$lang->project->projectTypeList[0] = "{$lang->projectCommon}型";

/* Project Kanban. */
$lang->project->typeList = array();
$lang->project->typeList['my']    = "我负责的{$lang->projectCommon}";
$lang->project->typeList['other'] = "其他{$lang->projectCommon}";

$lang->project->stageByList['project'] = "按{$lang->projectCommon}创建";
$lang->project->stageByList['product'] = "按{$lang->productCommon}创建";

$lang->project->stageBySwitchList['0'] = '关闭';
$lang->project->stageBySwitchList['1'] = "开启";

$lang->project->waitProjects    = "未开始的{$lang->projectCommon}";
$lang->project->doingProjects   = "进行中的{$lang->projectCommon}";
$lang->project->doingExecutions = '进行中的执行(最近1个)';
$lang->project->closedProjects  = "已关闭的{$lang->projectCommon}(最近2个)";
$lang->project->closedProject   = "已关闭的{$lang->projectCommon}";
$lang->project->noProgram       = "无项目集归属{$lang->projectCommon}";

$lang->project->laneColorList = array('#32C5FF', '#006AF1', '#9D28B2', '#FF8F26', '#FFC20E', '#00A78E', '#7FBB00', '#424BAC', '#C0E9FF', '#EC2761');

$lang->project->changeProgram          = '%s > 修改项目集';
$lang->project->changeProgramTip       = "修改项目集后，该{$lang->projectCommon}关联{$lang->productCommon}的项目集也会被修改，请确认是否修改。";
$lang->project->linkedProjectsTip      = "关联的{$lang->projectCommon}如下";
$lang->project->multiLinkedProductsTip = "该{$lang->projectCommon}关联的如下{$lang->productCommon}还关联了其他{$lang->projectCommon}，请取消关联后再操作";
$lang->project->noticeDivsion          = "当前{$lang->projectCommon}为单套阶段，点击[开启]可以变为多套阶段，每套阶段只关联一个{$lang->productCommon}。";
$lang->project->linkStoryByPlanTips    = "此操作会将所选计划下面的{$lang->SRCommon}全部关联到此{$lang->projectCommon}中";
$lang->project->createExecution        = "该{$lang->projectCommon}下没有{$lang->executionCommon}，请先创建{$lang->executionCommon}";
$lang->project->unlinkExecutionMember  = "该用户参与了%s%s%s个{$lang->execution->common}，是否同时将其移除？（该用户所产生的数据不会受影响。）";
$lang->project->unlinkExecutionMembers = "移除的团队成员还参与了{$lang->projectCommon}下的执行，是否同步从执行团队中移除？";
$lang->project->productTip             = "点击新建{$lang->productCommon}后，{$lang->projectCommon}将不会关联已选中的{$lang->productCommon}。";
$lang->project->noDevStage             = "该{$lang->projectCommon}下没有研发类型的阶段，或者您没有权限访问，暂时不支持创建构建。";
$lang->project->budgetOverrun          = "{$lang->projectCommon}的预算超出了项目集的剩余预算：%s。";
$lang->project->disabledInputTip       = '请先取消%s';
$lang->project->linkRepoFailed         = '关联代码库失败';
$lang->project->unLinkProductTip       = "您确认要取消与%s的关联关系吗？（不影响已关联的需求）";
$lang->project->summary                = "本页共 %s 个{$lang->projectCommon}。";
$lang->project->allSummary             = "本页共 %s 个{$lang->projectCommon}，未开始 %s，进行中 %s，已挂起 %s，已关闭 %s 。";
$lang->project->checkedSummary         = "选中 %total% 个{$lang->projectCommon}。";
$lang->project->checkedAllSummary      = "选中 %total% 个{$lang->projectCommon}，未开始 %wait%，进行中 %doing%，已挂起 %suspended%，已关闭 %closed% 。";
$lang->project->selectProductTip       = "未选择{$lang->productCommon}时，系统会自动创建和{$lang->projectCommon}同名{$lang->productCommon}。";
$lang->project->batchEditFiltered      = '“%s”项目关闭后禁止修改，已被过滤。';
$lang->project->closedTip              = '项目关闭后禁止修改';

$lang->project->error = new stdclass();
$lang->project->error->existProductName = "{$lang->productCommon}名称已存在。";
$lang->project->error->budgetGe0        = '『预算』金额必须大于等于0。';
$lang->project->error->budgetNumber     = '『预算』金额必须为数字。';
$lang->project->error->budgetTooLarge   = '『预算』金额不能大于 %s。';
$lang->project->error->productNotEmpty  = "请关联{$lang->productCommon}或创建{$lang->productCommon}。";
$lang->project->error->emptyBranch      = '分支不能为空！';
$lang->project->error->endLessBegin     = '计划结束日期不能小于计划开始日期！';
$lang->project->error->readonly         = '项目关闭后禁止修改，请先激活项目。';

$lang->project->tip = new stdclass();
$lang->project->tip->closed     = '该项目已是关闭状态，无须关闭。';
$lang->project->tip->notSuspend = '该项目已关闭，不可进行挂起操作。';
$lang->project->tip->suspended  = '该项目已是挂起状态，无须挂起。';
$lang->project->tip->actived    = '该项目已是激活状态，无须激活。';
$lang->project->tip->group      = '该项目是看板项目，无法进行项目权限分组。';
$lang->project->tip->whitelist  = '该项目是公开项目，无须维护白名单。';

$lang->project->tenThousand    = '万';
$lang->project->hundredMillion = '亿';

$lang->project->unitList['CNY'] = '人民币';
$lang->project->unitList['USD'] = '美元';
$lang->project->unitList['HKD'] = '港元';
$lang->project->unitList['NTD'] = '台币';
$lang->project->unitList['EUR'] = '欧元';
$lang->project->unitList['DEM'] = '马克';
$lang->project->unitList['CHF'] = '瑞士法郎';
$lang->project->unitList['FRF'] = '法国法郎';
$lang->project->unitList['GBP'] = '英镑';
$lang->project->unitList['NLG'] = '荷兰盾';
$lang->project->unitList['CAD'] = '加拿大元';
$lang->project->unitList['RUR'] = '卢布';
$lang->project->unitList['INR'] = '卢比';
$lang->project->unitList['AUD'] = '澳大利亚元';
$lang->project->unitList['NZD'] = '新西兰元';
$lang->project->unitList['THB'] = '泰国铢';
$lang->project->unitList['SGD'] = '新加坡元';

$lang->project->currencySymbol['CNY'] = '¥';
$lang->project->currencySymbol['USD'] = '$';
$lang->project->currencySymbol['HKD'] = 'HK$';
$lang->project->currencySymbol['NTD'] = 'NT$';
$lang->project->currencySymbol['EUR'] = '€';
$lang->project->currencySymbol['DEM'] = 'DEM';
$lang->project->currencySymbol['CHF'] = '₣';
$lang->project->currencySymbol['FRF'] = '₣';
$lang->project->currencySymbol['GBP'] = '£';
$lang->project->currencySymbol['NLG'] = 'ƒ';
$lang->project->currencySymbol['CAD'] = '$';
$lang->project->currencySymbol['RUR'] = '₽';
$lang->project->currencySymbol['INR'] = '₹';
$lang->project->currencySymbol['AUD'] = 'A$';
$lang->project->currencySymbol['NZD'] = 'NZ$';
$lang->project->currencySymbol['THB'] = '฿';
$lang->project->currencySymbol['SGD'] = 'S$';

$lang->project->modelList['']            = "";
if($config->edition == 'ipd') $lang->project->modelList['ipd'] = "IPD";
$lang->project->modelList['scrum']       = "Scrum";
if(helper::hasFeature('waterfall')) $lang->project->modelList['waterfall'] = "瀑布";
$lang->project->modelList['kanban']      = "看板";
$lang->project->modelList['agileplus']   = "融合敏捷";
if(helper::hasFeature('waterfallplus')) $lang->project->modelList['waterfallplus'] = "融合瀑布";

$lang->project->featureBar['browse']['all']    = '全部';
$lang->project->featureBar['browse']['undone'] = '未完成';
$lang->project->featureBar['browse']['wait']   = '未开始';
$lang->project->featureBar['browse']['doing']  = '进行中';
$lang->project->featureBar['browse']['more']   = '更多';

$lang->project->featureBar['index']['all']       = '全部';
$lang->project->featureBar['index']['undone']    = '未完成';
$lang->project->featureBar['index']['wait']      = '未开始';
$lang->project->featureBar['index']['doing']     = '进行中';
$lang->project->featureBar['index']['suspended'] = '已挂起';
$lang->project->featureBar['index']['closed']    = '已关闭';

$lang->project->featureBar['execution']['all']       = '全部';
$lang->project->featureBar['execution']['undone']    = '未完成';
$lang->project->featureBar['execution']['wait']      = '未开始';
$lang->project->featureBar['execution']['doing']     = '进行中';
$lang->project->featureBar['execution']['suspended'] = '已挂起';
$lang->project->featureBar['execution']['delayed']   = '已延期';
$lang->project->featureBar['execution']['closed']    = '已关闭';

$app->loadLang('bug');
$lang->project->featureBar['bug'] = $lang->bug->featureBar['browse'];

$app->loadLang('testcase');
if(!empty($lang->testcase->featureBar['browse'])) $lang->project->featureBar['testcase'] = $lang->testcase->featureBar['browse'];

$lang->project->featureBar['build']['all'] = '全部构建';

$lang->project->featureBar['group']['all'] = '浏览分组';

$lang->project->aclList['open']    = "公开 (有{$lang->projectCommon}视图权限即可访问)";
$lang->project->aclList['private'] = "私有 (只有{$lang->projectCommon}负责人、团队成员、白名单和干系人可访问)";

$lang->project->taskDateLimitList['limit'] = "限制子任务时间（子任务起止时间必须在父任务的范围内）";
$lang->project->taskDateLimitList['auto']  = "自动延长父任务时间（父任务根据子任务的起止时间自动延长）";

$lang->project->multipleList['1'] = '是';
$lang->project->multipleList['0'] = '否';

$lang->project->acls['private'] = '私有';
$lang->project->acls['open']    = '公开';

$lang->project->shortAclList['open']    = '公开';
$lang->project->shortAclList['private'] = '私有';
$lang->project->shortAclList['program'] = '项目集内公开';

$lang->project->subAclList['open']    = "公开 (有{$lang->projectCommon}视图权限即可访问)";
$lang->project->subAclList['private'] = "私有 (只有{$lang->projectCommon}负责人、团队成员、白名单和干系人可访问)";
$lang->project->subAclList['program'] = "项目集内公开（所有上级项目集负责人和干系人、{$lang->projectCommon}负责人、团队成员、白名单和干系人可访问）";

$lang->project->kanbanAclList['open']    = "公开 (有{$lang->projectCommon}视图权限即可访问)";
$lang->project->kanbanAclList['private'] = "私有 (只有{$lang->projectCommon}负责人、团队成员、白名单可访问)";

$lang->project->kanbanSubAclList['open']    = "公开 (有{$lang->projectCommon}视图权限即可访问)";
$lang->project->kanbanSubAclList['private'] = "私有 (只有{$lang->projectCommon}负责人、团队成员、白名单可访问)";
$lang->project->kanbanSubAclList['program'] = "项目集内公开（所有上级项目集负责人和干系人、{$lang->projectCommon}负责人、团队成员、白名单可访问）";

if($config->systemMode == 'light')
{
    unset($lang->project->subAclList['program']);
    unset($lang->project->kanbanSubAclList['program']);
}

$lang->project->authList['extend'] = "继承 (取系统权限与{$lang->projectCommon}权限的合集)";
$lang->project->authList['reset']  = "重新定义 (只取{$lang->projectCommon}权限)";

$lang->project->sortAuthList['extend'] = '继承';
$lang->project->sortAuthList['reset']  = '重新定义';

$lang->project->statusList['']          = '';
$lang->project->statusList['wait']      = '未开始';
$lang->project->statusList['doing']     = '进行中';
$lang->project->statusList['suspended'] = '已挂起';
$lang->project->statusList['closed']    = '已关闭';
$lang->project->statusList['delay']     = '已延期';

$lang->project->endList[31]  = '一个月';
$lang->project->endList[93]  = '三个月';
$lang->project->endList[186] = '半年';
$lang->project->endList[365] = '一年';
$lang->project->endList[999] = '长期';

$lang->project->ipdTitle           = "集成产品开发";
$lang->project->scrumTitle         = "敏捷开发全流程{$lang->projectCommon}管理";
$lang->project->waterfallTitle     = "瀑布式{$lang->projectCommon}管理";
$lang->project->kanbanTitle        = "专业研发看板{$lang->projectCommon}管理";
$lang->project->agileplusTitle     = "Scrum+看板{$lang->projectCommon}管理";
$lang->project->waterfallplusTitle = "瀑布+Scrum+看板{$lang->projectCommon}管理";
$lang->project->moreModelTitle     = '更多模型敬请期待...';

$lang->project->empty                  = "暂时没有{$lang->projectCommon}";
$lang->project->nextStep               = '下一步';
$lang->project->hoursUnit              = '%s 小时';
$lang->project->workHourUnit           = 'h';
$lang->project->membersUnit            = '%s人';
$lang->project->lastIteration          = "近期{$lang->executionCommon}";
$lang->project->lastKanban             = '近期看板';
$lang->project->ongoingStage           = '进行中的阶段';
$lang->project->ipd                    = 'IPD';
$lang->project->scrum                  = 'Scrum';
$lang->project->waterfall              = '瀑布';
$lang->project->agileplus              = '融合敏捷';
$lang->project->waterfallplus          = '融合瀑布';
$lang->project->cannotCreateChild      = "该{$lang->projectCommon}已经有实际的内容，无法直接添加子{$lang->projectCommon}。您可以为当前{$lang->projectCommon}创建一个父{$lang->projectCommon}，然后在新的父{$lang->projectCommon}下面添加子{$lang->projectCommon}。";
$lang->project->emptyPM                = '暂无';
$lang->project->cannotChangeToCat      = "该{$lang->projectCommon}已经有实际的内容，无法修改为父{$lang->projectCommon}";
$lang->project->cannotCancelCat        = "该{$lang->projectCommon}下已经有子{$lang->projectCommon}，无法取消父{$lang->projectCommon}标记";
$lang->project->parentBeginEnd         = "父{$lang->projectCommon}起止时间：%s ~ %s";
$lang->project->childLongTime          = "子{$lang->projectCommon}中有长期{$lang->projectCommon}，父{$lang->projectCommon}也应该是长期{$lang->projectCommon}";
$lang->project->readjustTime           = "重新调整{$lang->projectCommon}起止时间";
$lang->project->notAllowRemoveProducts = "该{$lang->productCommon}中的需求与{$lang->projectCommon}进行了关联或者{$lang->projectCommon}下的{$lang->execution->common}关联了该{$lang->productCommon}，请取消关联后再操作。";
$lang->project->ge                     = "『%s』应当不小于实际开始时间『%s』。";

$lang->project->programTitle['0']    = '不显示';
$lang->project->programTitle['base'] = '只显示一级项目集';
$lang->project->programTitle['end']  = '只显示最后一级项目集';

$lang->project->accessDenied            = "您无权访问该{$lang->projectCommon}！";
$lang->project->chooseProgramType       = "选择{$lang->projectCommon}管理方式";
$lang->project->cannotCreateChild       = "该{$lang->projectCommon}已经有实际的内容，无法直接添加子{$lang->projectCommon}。您可以为当前{$lang->projectCommon}创建一个父{$lang->projectCommon}，然后在新的父{$lang->projectCommon}下面添加子{$lang->projectCommon}。";
$lang->project->hasChildren             = "该{$lang->projectCommon}有子{$lang->projectCommon}存在，不能删除。";
$lang->project->confirmDelete           = "您确定删除{$lang->projectCommon}“%s”吗？";
$lang->project->confirmDisableStoryType = "取消后会将项目和执行内已经关联的相应概念需求全部移除，操作不可逆。";
$lang->project->cannotChangeToCat       = "该{$lang->projectCommon}已经有实际的内容，无法修改为父{$lang->projectCommon}";
$lang->project->cannotCancelCat         = "该{$lang->projectCommon}下已经有子{$lang->projectCommon}，无法取消父{$lang->projectCommon}标记";
$lang->project->parentBeginEnd          = "父{$lang->projectCommon}起止时间：%s ~ %s";
$lang->project->parentBudget            = "父项目集预算：";
$lang->project->confirmCreateStage      = "因该阶段下已经产生了数据，您确定要拆分吗？如果继续拆分，为保证数据一致性，我们会帮您把已有的数据记录在拆分的第一个{$lang->execution->common}中";

$lang->project->beginLessThanParent     = "{$lang->projectCommon}的开始日期小于了父项目集的开始日期：%s。";
$lang->project->endGreatThanParent      = "{$lang->projectCommon}的完成日期大于了父项目集的完成日期：%s。";
$lang->project->dateExceedParent        = "{$lang->projectCommon}的起止日期已超出父项目集的起止日期：";
$lang->project->beginGreatEqualChild    = "{$lang->projectCommon}的开始日期应大于等于项目集的最小开始日期：%s";
$lang->project->endLessThanChild        = "{$lang->projectCommon}的完成日期应小于等于项目集的最大完成日期：%s";
$lang->project->beginLessEqualExecution = "{$lang->projectCommon}的开始日期应小于等于执行的最小开始日期：%s";
$lang->project->endGreatEqualExecution  = "{$lang->projectCommon}的完成日期应大于等于执行的最大完成日期：%s";

$lang->project->childLongTime            = "子{$lang->projectCommon}中有长期{$lang->projectCommon}，父{$lang->projectCommon}也应该是长期{$lang->projectCommon}";
$lang->project->confirmUnlinkMember      = "您确定从该{$lang->projectCommon}中移除该用户吗？";
$lang->project->stageByTips              = "按{$lang->projectCommon}创建为单套阶段，阶段关联所有{$lang->productCommon}；按{$lang->productCommon}创建为多套阶段，每套阶段关联一个{$lang->productCommon}。";
$lang->project->confirmCloseProject      = "该{$lang->projectCommon}下还有未关闭的{$lang->executionCommon}：%s，您确定要关闭{$lang->projectCommon}吗？";
$lang->project->confirmBatchUnlinkMember = "您确定从该{$lang->projectCommon}中移除 %s 吗？";

$lang->project->action = new stdclass();
$lang->project->action->managed = '$date, 由 <strong>$actor</strong> 维护。$extra' . "\n";

$lang->project->multiple = "启用{$lang->executionCommon}";

$lang->project->copyProject = new stdClass();
$lang->project->copyProject->nameTips           = "『{$lang->projectCommon}名称』不可重复需要修改。";
$lang->project->copyProject->codeTips           = "『{$lang->projectCommon}代号』不可重复需要修改。";
$lang->project->copyProject->endTips            = '『计划完成』不能为空。';
$lang->project->copyProject->daysTips           = '『可用工作日』应当是数字。';

$lang->project->linkBranchStoryByPlanTips = "{$lang->projectCommon}按计划关联需求时，只导入本{$lang->projectCommon}所关联%s的激活状态的需求。";
$lang->project->linkNormalStoryByPlanTips = "{$lang->projectCommon}按计划关联需求时，只导入激活状态的需求。";
$lang->project->cannotManageProducts      = "该{$lang->projectCommon}为{$lang->projectCommon}型{$lang->projectCommon}，不能关联{$lang->productCommon}。";

$lang->project->featureBar['dynamic']['all']       = '全部';
$lang->project->featureBar['dynamic']['today']     = '今天';
$lang->project->featureBar['dynamic']['yesterday'] = '昨天';
$lang->project->featureBar['dynamic']['thisWeek']  = '本周';
$lang->project->featureBar['dynamic']['lastWeek']  = '上周';
$lang->project->featureBar['dynamic']['thisMonth'] = '本月';
$lang->project->featureBar['dynamic']['lastMonth'] = '上月';

$lang->project->moreSelects = array();
$lang->project->moreSelects['browse']['more']['suspended'] = '已挂起';
$lang->project->moreSelects['browse']['more']['delayed']   = '已延期';
$lang->project->moreSelects['browse']['more']['closed']    = '已关闭';
$lang->project->moreSelects['bug']['more']                 = $lang->bug->moreSelects['browse']['more'];

$lang->project->executionList['scrum']         = $lang->projectCommon . '迭代';
$lang->project->executionList['waterfall']     = $lang->projectCommon . '阶段';
$lang->project->executionList['kanban']        = $lang->projectCommon . '看板';
$lang->project->executionList['agileplus']     = $lang->projectCommon . '迭代';
$lang->project->executionList['waterfallplus'] = $lang->projectCommon . '阶段';

$lang->project->featureBar['team']['all'] = '团队成员';

$lang->project->featureBar['managemembers']['all'] = '团队管理';

$lang->project->coverExecutionPrivList = array();
$lang->project->coverExecutionPrivList[1] = '开启 (开启后，您可以在” 项目自定义权限“ 中对执行下功能（如任务、燃尽图、测试等）进行权限管控，此操作不可逆。)';
$lang->project->coverExecutionPrivList[0] = '关闭';

$lang->project->api = new stdclass();
$lang->project->api->error = new stdclass();
$lang->project->api->error->productNotFound = '产品不存在';

$lang->project->disabledHint = new stdclass();
$lang->project->disabledHint->linkedStory             = "{$lang->projectCommon}已经关联了该{$lang->productCommon}中的{$lang->SRCommon}，不能取消关联，您可以取消关联{$lang->SRCommon}后再操作。";
$lang->project->disabledHint->createdStage            = "该{$lang->productCommon}已经创建了阶段，如需解除与{$lang->projectCommon}的关联，请删除已创建的阶段后再操作。";
$lang->project->disabledHint->linkedStoryAndStage     = "该{$lang->productCommon}已经创建了阶段并关联了{$lang->SRCommon}，如需解除与{$lang->projectCommon}的关联，请先解除{$lang->SRCommon}的关联关系，然后删除已创建的阶段后再操作。";
$lang->project->disabledHint->linkedStoryAndExecution = "该{$lang->productCommon}的{$lang->SRCommon}已经关联到了{$lang->projectCommon}和{$lang->execution->common}中，请先解除{$lang->SRCommon}与{$lang->projectCommon}和{$lang->execution->common}的关联后再操作。";
