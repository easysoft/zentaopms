<?php
/* Actions. */
$lang->kanban->noCard              = '暂无卡片';
$lang->kanban->create              = '创建看板';
$lang->kanban->createSpace         = '创建空间';
$lang->kanban->editSpace           = '设置空间';
$lang->kanban->closeSpace          = '关闭空间';
$lang->kanban->deleteSpace         = '删除空间';
$lang->kanban->activateSpace       = '激活空间';
$lang->kanban->edit                = '编辑看板';
$lang->kanban->view                = '查看看板';
$lang->kanban->activate            = '激活看板';
$lang->kanban->close               = '关闭看板';
$lang->kanban->delete              = '删除看板';
$lang->kanban->createRegion        = '新增区域';
$lang->kanban->editRegion          = '编辑区域';
$lang->kanban->sortRegion          = '区域排序';
$lang->kanban->sortGroup           = '泳道组排序';
$lang->kanban->deleteRegion        = '删除区域';
$lang->kanban->createLane          = '创建泳道';
$lang->kanban->editLane            = '泳道设置';
$lang->kanban->sortLane            = '泳道排序';
$lang->kanban->laneHeight          = '泳道高度';
$lang->kanban->setLaneHeight       = '设置泳道高度';
$lang->kanban->columnWidth         = '列宽度';
$lang->kanban->setColumnWidth      = '设置列宽度';
$lang->kanban->deleteLane          = '删除泳道';
$lang->kanban->createColumn        = '创建看板列';
$lang->kanban->emptyDesc           = '暂无描述';
$lang->kanban->editColumn          = '编辑看板列';
$lang->kanban->sortColumn          = '看板列排序';
$lang->kanban->deleteColumn        = '删除看板列';
$lang->kanban->createCard          = '创建卡片';
$lang->kanban->editCard            = '编辑卡片';
$lang->kanban->finished            = '已完成';
$lang->kanban->finishCard          = '完成卡片';
$lang->kanban->activateCard        = '激活卡片';
$lang->kanban->viewCard            = '查看卡片';
$lang->kanban->archiveCard         = '归档卡片';
$lang->kanban->sortCard            = '卡片排序';
$lang->kanban->copyCard            = '复制卡片';
$lang->kanban->moveCard            = '移动卡片';
$lang->kanban->cardColor           = '卡片颜色';
$lang->kanban->setCardColor        = '设置卡片颜色';
$lang->kanban->deleteCard          = '删除卡片';
$lang->kanban->removeCard          = '移除卡片';
$lang->kanban->assigntoCard        = '指派';
$lang->kanban->setting             = '设置';
$lang->kanban->settingSpace        = '设置空间';
$lang->kanban->settingKanban       = '设置看板';
$lang->kanban->activateSpace       = '激活空间';
$lang->kanban->closeSpace          = '关闭空间';
$lang->kanban->deleteSpace         = '删除空间';
$lang->kanban->enableArchived      = '设置归档功能';
$lang->kanban->archive             = '归档功能';
$lang->kanban->performable         = '设置进度管理';
$lang->kanban->manageProgress      = '进度管理';
$lang->kanban->splitColumn         = '新增子看板列';
$lang->kanban->createColumnOnLeft  = '左侧新增看板列';
$lang->kanban->createColumnOnRight = '右侧新增看板列';
$lang->kanban->copyColumn          = '复制看板列';
$lang->kanban->archiveColumn       = '归档看板列';
$lang->kanban->spaceCommon         = '看板空间';
$lang->kanban->styleCommon         = '区域结构和样式';
$lang->kanban->copy                = '复制';
$lang->kanban->custom              = '自定义';
$lang->kanban->archived            = '已归档';
$lang->kanban->viewArchivedCard    = '查看已归档卡片';
$lang->kanban->viewArchivedColumn  = '查看已归档列';
$lang->kanban->archivedColumn      = '已归档的看板列';
$lang->kanban->archivedCard        = '已归档的卡片';
$lang->kanban->restoreColumn       = '还原看板列';
$lang->kanban->restoreCard         = '还原卡片';
$lang->kanban->restore             = '还原';
$lang->kanban->child               = '子';
$lang->kanban->batchCreateCard     = '批量创建卡片';
$lang->kanban->import              = '导入功能';
$lang->kanban->importAB            = '导入';
$lang->kanban->showClosed          = '显示已关闭';
$lang->kanban->importCard          = '转入卡片';
$lang->kanban->importProgram       = '项目集';
$lang->kanban->importProject       = $lang->projectCommon;
$lang->kanban->importTask          = '任务';
$lang->kanban->importStory         = '需求';
$lang->kanban->importBug           = 'Bug';
$lang->kanban->importPlan          = '计划';
$lang->kanban->importRelease       = '发布';
$lang->kanban->importExecution     = $lang->execution->common;
$lang->kanban->importBuild         = '构建';
$lang->kanban->importTicket        = '工单';
$lang->kanban->allKanban           = '所有看板';
$lang->kanban->allProjects         = '所有' . $lang->projectCommon;
$lang->kanban->allProducts         = "所有{$lang->productCommon}";
$lang->kanban->allExecutions       = "所有{$lang->execution->common}";
$lang->kanban->mine                = '我负责';
$lang->kanban->alignment           = '列标题对齐方式';
$lang->kanban->backgroundPattern   = '泳道背景色规则';
$lang->kanban->allUsers            = '加载所有用户';
$lang->kanban->colWidth            = '列宽';
$lang->kanban->minColWidth         = '最小列宽';
$lang->kanban->maxColWidth         = '最大列宽';
$lang->kanban->nearing             = '卡片即将到期提醒';
$lang->kanban->due                 = '卡片到期提醒';

$lang->kanban->noticeText = new stdclass();
$lang->kanban->noticeText->due     = '卡片《{objectTitle}》已到截止日期（{deadline}），请及时推进。';
$lang->kanban->noticeText->nearing = '卡片《{objectTitle}》即将到期（{deadline}），请及时推进。';

$lang->kanban->noticeWebhookText = new stdclass();
$lang->kanban->noticeWebhookText->due     = '卡片《[#%s::%s](%s) 》已到截止日期（%s），请及时推进。';
$lang->kanban->noticeWebhookText->nearing = '卡片《[#%s::%s](%s) 》即将到期（%s），请及时推进。';

/* Fields. */
$lang->kanban->space          = '所属空间';
$lang->kanban->name           = '看板名称';
$lang->kanban->archived       = '归档功能';
$lang->kanban->owner          = '负责人';
$lang->kanban->team           = '团队';
$lang->kanban->desc           = '看板描述';
$lang->kanban->acl            = '访问控制';
$lang->kanban->whitelist      = '白名单';
$lang->kanban->status         = '状态';
$lang->kanban->createdBy      = '由谁创建';
$lang->kanban->createdDate    = '创建日期';
$lang->kanban->lastEditedBy   = '最后修改';
$lang->kanban->lastEditedDate = '最后修改日期';
$lang->kanban->closed         = '已关闭';
$lang->kanban->closedBy       = '由谁关闭';
$lang->kanban->closedDate     = '关闭日期';
$lang->kanban->empty          = '暂时没有看板';
$lang->kanban->teamSumCount   = '共%s人';
$lang->kanban->cardsCount     = '共%s张卡片';
$lang->kanban->cardCount      = '卡片数量';
$lang->kanban->activatedBy    = '由谁激活';
$lang->kanban->activatedDate  = '激活日期';

$lang->kanban->createColumnOnLeft  = '在左侧添加看板列';
$lang->kanban->createColumnOnRight = '在右侧添加看板列';

$lang->kanban->accessDenied        = '您无权访问该看板';
$lang->kanban->confirmDeleteSpace  = '您确认要删除该空间吗？';
$lang->kanban->confirmDeleteKanban = '您确认要删除该看板吗？';
$lang->kanban->cardCountTip        = '请输入卡片数量';
$lang->kanban->limitWIPTip         = '不限制：卡片数量超出设定值时，有警告。限制：卡片数量超出设定值时，禁止拖入新卡片。';
$lang->kanban->limitWIPCountTip    = '可以设置当前列最多可拖入的卡片数量，超出限制后会提醒';

$lang->kanban->selectedKanban    = '请选择看板';
$lang->kanban->selectedProduct   = "请选择{$lang->productCommon}";
$lang->kanban->selectedProject   = '请选择' . $lang->projectCommon;
$lang->kanban->selectedExecution = '请选择' . $lang->execution->common;
$lang->kanban->selectedLane      = '目标泳道';
$lang->kanban->selectedStoryType = '需求类型';

$lang->kanban->aclGroup['open']    = '公开';
$lang->kanban->aclGroup['private'] = '私有';
$lang->kanban->aclGroup['extend']  = '继承空间';

$lang->kanban->aclList['extend']  = '继承空间访问权限（能访问当前空间，即可访问）';
$lang->kanban->aclList['private'] = '私有（看板团队成员、白名单、空间负责人可访问）';

$lang->kanban->archiveList['1'] = '启用';
$lang->kanban->archiveList['0'] = '不启用';

$lang->kanban->enableList['1'] = '启用';
$lang->kanban->enableList['0'] = '不启用';

$lang->kanban->alignmentList['center'] = '居中';
$lang->kanban->alignmentList['left']   = '居左';

$lang->kanban->backgroundPatternList[0] = '纵向保持一致';
$lang->kanban->backgroundPatternList[1] = '横向保持一致';

$lang->kanban->type = array();
$lang->kanban->type['all']         = "综合看板";
$lang->kanban->type['epic']        = "{$lang->ERCommon}看板";
$lang->kanban->type['requirement'] = "{$lang->URCommon}看板";
$lang->kanban->type['parentStory'] = "父{$lang->SRCommon}看板";
$lang->kanban->type['story']       = "{$lang->SRCommon}看板";
$lang->kanban->type['task']        = "任务看板";
$lang->kanban->type['bug']         = "Bug看板";

$lang->kanban->group = new stdclass();

$lang->kanban->group->all = array();
$lang->kanban->group->story = array();
$lang->kanban->group->story['default']    = "默认分组";
$lang->kanban->group->story['pri']        = "需求优先级";
$lang->kanban->group->story['category']   = "需求类别";
$lang->kanban->group->story['module']     = "需求模块";
$lang->kanban->group->story['source']     = "需求来源";
$lang->kanban->group->story['assignedTo'] = "指派人员";

$lang->kanban->group->epic        = $lang->kanban->group->story;
$lang->kanban->group->requirement = $lang->kanban->group->story;
$lang->kanban->group->parentStory = $lang->kanban->group->story;

$lang->kanban->group->task = array();
$lang->kanban->group->task['default']    = "默认分组";
$lang->kanban->group->task['pri']        = "任务优先级";
$lang->kanban->group->task['type']       = "任务类型";
$lang->kanban->group->task['module']     = "任务所属模块";
$lang->kanban->group->task['assignedTo'] = "指派人员";
$lang->kanban->group->task['story']      = "{$lang->SRCommon}";

$lang->kanban->group->bug = array();
$lang->kanban->group->bug['default']    = "默认分组";
$lang->kanban->group->bug['pri']        = "Bug优先级";
$lang->kanban->group->bug['severity']   = "Bug严重程度";
$lang->kanban->group->bug['module']     = "Bug模块";
$lang->kanban->group->bug['type']       = "Bug类型";
$lang->kanban->group->bug['assignedTo'] = "指派人员";

$lang->kanban->WIP                = 'WIP';
$lang->kanban->setWIP             = '在制品设置';
$lang->kanban->WIPStatus          = '在制品状态';
$lang->kanban->WIPStage           = '在制品阶段';
$lang->kanban->WIPType            = '在制品类型';
$lang->kanban->WIPCount           = '在制品数量';
$lang->kanban->limitWIPCount      = '限制在制品数量';
$lang->kanban->noLimit            = '不限制∞';
$lang->kanban->setLane            = '泳道设置';
$lang->kanban->editLaneName       = '修改泳道名';
$lang->kanban->laneName           = '泳道名称';
$lang->kanban->editLaneColor      = '设置背景色';
$lang->kanban->laneColor          = '泳道颜色';
$lang->kanban->setColumn          = '看板列设置';
$lang->kanban->columnName         = '看板列名称';
$lang->kanban->columnColor        = '看板列颜色';
$lang->kanban->moveUp             = '泳道上移';
$lang->kanban->moveDown           = '泳道下移';
$lang->kanban->laneGroup          = '泳道分组';
$lang->kanban->cardsSort          = '卡片排序';
$lang->kanban->more               = '更多';
$lang->kanban->moreAction         = '更多操作';
$lang->kanban->noGroup            = '无';
$lang->kanban->limitExceeded      = '超出在制品限制';
$lang->kanban->limitExceededTip   = '该列的在制品已超出上限，最多%s个';
$lang->kanban->fullScreen         = '全屏';
$lang->kanban->my                 = '我的看板';
$lang->kanban->other              = '其他';
$lang->kanban->showWIP            = '显示在制品限制';
$lang->kanban->copyTitle          = '请选择一个看板来复制';
$lang->kanban->copyNoKanban       = '没有可用的看板来复制';
$lang->kanban->cancelCopy         = '取消复制';
$lang->kanban->copyContent        = '复制内容';

$lang->kanban->error = new stdclass();
$lang->kanban->error->mustBeInt            = '在制品数量必须是正整数。';
$lang->kanban->error->parentLimitNote      = '父列的在制品数量不能小于子列在制品数量之和';
$lang->kanban->error->childLimitNote       = '子列在制品数量之和不能大于父列的在制品数量';
$lang->kanban->error->importObjNotEmpty    = '请至少选择一个导入对象';
$lang->kanban->error->childLimitEmpty      = '请先设置子列的在制品数量后再操作';
$lang->kanban->error->ajustCreateCardCount = '该列在制品上限为 %s 个，最多还可以放入 %s 个卡片。';
$lang->kanban->error->ajustImportCardCount = '该列在制品上限为 %s 个，最多还可以导入 %s 个卡片。';
$lang->kanban->error->limitLtCardCount     = '该列已有 %s 个在制品，在制品数量不能小于 %s。';
$lang->kanban->error->limitRestoreCard     = '该列在制品已达上限 %s 个，请先移出部分卡片，或调整在制品限制后再试。';
$lang->kanban->error->invalidGroupOrder    = '泳道组顺序无效';

$lang->kanban->orderList['id_asc']          = '需求ID正序';
$lang->kanban->orderList['id_desc']         = '需求ID倒序';
$lang->kanban->orderList['pri_asc']         = '需求优先级正序';
$lang->kanban->orderList['pri_desc']        = '需求优先级倒序';
$lang->kanban->orderList['stage_asc']       = '需求阶段正序';
$lang->kanban->orderList['stage_desc']      = '需求阶段倒序';
$lang->kanban->orderList['assignedTo_desc'] = '指派给';

$lang->kanban->importList = array();
$lang->kanban->importList['on']  = '启用导入功能（可以导入自己有权查看的内容作为卡片）';
$lang->kanban->importList['off'] = '不启用导入功能';

$lang->kanban->importObjectList = array();
$lang->kanban->importObjectList['programs']   = '项目集';
$lang->kanban->importObjectList['projects']   = $lang->projectCommon;
$lang->kanban->importObjectList['executions'] = $lang->execution->common;
$lang->kanban->importObjectList['tasks']      = '任务';
$lang->kanban->importObjectList['stories']    = '需求';
$lang->kanban->importObjectList['bugs']       = 'Bug';
$lang->kanban->importObjectList['plans']      = '计划';
$lang->kanban->importObjectList['releases']   = '发布';
$lang->kanban->importObjectList['builds']     = '构建';
if($this->config->edition != 'open') $lang->kanban->importObjectList['tickets'] = '工单';
$lang->kanban->importObjectList['cards']      = '其他看板卡片';

$lang->kanban->showWIPList[1] = '显示';
$lang->kanban->showWIPList[0] = '不显示';

$lang->kanban->limitWIPList[0] = '不限制';
$lang->kanban->limitWIPList[1] = '限制';

$lang->kanban->defaultColumn = array();
$lang->kanban->defaultColumn['wait']   = '未开始';
$lang->kanban->defaultColumn['doing']  = '进行中';
$lang->kanban->defaultColumn['done']   = '已完成';
$lang->kanban->defaultColumn['closed'] = '已关闭';

$lang->kanban->laneTypeList = array();
$lang->kanban->laneTypeList['parentStory'] = "父" . $lang->SRCommon;
$lang->kanban->laneTypeList['story']       = $lang->SRCommon;
$lang->kanban->laneTypeList['bug']         = 'Bug';
$lang->kanban->laneTypeList['task']        = '任务';

$lang->kanban->ERURColumn = array();
$lang->kanban->ERURColumn['wait']       = '未开始';
$lang->kanban->ERURColumn['planned']    = '已计划';
$lang->kanban->ERURColumn['projected']  = '已立项';
$lang->kanban->ERURColumn['developing'] = '研发中';
$lang->kanban->ERURColumn['delivering'] = '交付中';
$lang->kanban->ERURColumn['delivered']  = '已交付';
$lang->kanban->ERURColumn['closed']     = '已关闭';

$lang->kanban->storyColumn = array();
$lang->kanban->storyColumn['backlog']    = 'Backlog';
$lang->kanban->storyColumn['ready']      = '准备好';
$lang->kanban->storyColumn['design']     = '设计';
$lang->kanban->storyColumn['designing']  = '设计中';
$lang->kanban->storyColumn['designed']   = '设计完毕';
$lang->kanban->storyColumn['develop']    = '开发';
$lang->kanban->storyColumn['developing'] = '进行中';
$lang->kanban->storyColumn['developed']  = '完成';
$lang->kanban->storyColumn['test']       = '测试';
$lang->kanban->storyColumn['testing']    = '进行中';
$lang->kanban->storyColumn['tested']     = '完成';
$lang->kanban->storyColumn['verified']   = '已验收';
$lang->kanban->storyColumn['rejected']   = '验收失败';
$lang->kanban->storyColumn['released']   = '已发布';
$lang->kanban->storyColumn['closed']     = '已关闭';

$lang->kanban->bugColumn = array();
$lang->kanban->bugColumn['unconfirmed'] = '待确认';
$lang->kanban->bugColumn['confirmed']   = '已确认';
$lang->kanban->bugColumn['resolving']   = '解决中';
$lang->kanban->bugColumn['fixing']      = '进行中';
$lang->kanban->bugColumn['fixed']       = '完成';
$lang->kanban->bugColumn['test']        = '测试';
$lang->kanban->bugColumn['testing']     = '测试中';
$lang->kanban->bugColumn['tested']      = '测试完毕';
$lang->kanban->bugColumn['closed']      = '已关闭';

$lang->kanban->taskColumn = array();
$lang->kanban->taskColumn['wait']       = '未开始';
$lang->kanban->taskColumn['develop']    = '开发';
$lang->kanban->taskColumn['developing'] = '研发中';
$lang->kanban->taskColumn['developed']  = '研发完毕';
$lang->kanban->taskColumn['pause']      = '已暂停';
$lang->kanban->taskColumn['canceled']   = '已取消';
$lang->kanban->taskColumn['closed']     = '已关闭';

$lang->kanban->copyContentList = array();
$lang->kanban->copyContentList['basicInfo'] = '基本信息';
$lang->kanban->copyContentList['region']    = '列和泳道';

$lang->kanbanspace = new stdclass();
$lang->kanbanspace->common         = '看板空间';
$lang->kanbanspace->name           = '空间名称';
$lang->kanbanspace->owner          = '负责人';
$lang->kanbanspace->team           = '团队';
$lang->kanbanspace->desc           = '空间描述';
$lang->kanbanspace->acl            = '访问控制';
$lang->kanbanspace->whitelist      = '白名单';
$lang->kanbanspace->status         = '状态';
$lang->kanbanspace->createdBy      = '由谁创建';
$lang->kanbanspace->createdDate    = '创建日期';
$lang->kanbanspace->lastEditedBy   = '最后修改';
$lang->kanbanspace->lastEditedDate = '最后修改日期';
$lang->kanbanspace->closedBy       = '由谁关闭';
$lang->kanbanspace->closedDate     = '关闭日期';
$lang->kanbanspace->type           = '空间类型';
$lang->kanbanspace->activatedBy    = '由谁激活';
$lang->kanbanspace->activatedDate  = '激活日期';

$lang->kanbanspace->empty = '暂时没有空间';

$lang->kanbanspace->aclList['open']    = '公开（有看板空间视图权限即可访问）';
$lang->kanbanspace->aclList['private'] = '私有（只有看板空间负责人、团队成员、白名单可访问）';

$lang->kanban->featureBar['space']['involved']    = '我参与的';
$lang->kanban->featureBar['space']['cooperation'] = '协作空间';
$lang->kanban->featureBar['space']['public']      = '公共空间';
$lang->kanban->featureBar['space']['private']     = '私人空间';

$lang->kanbanspace->typeList['cooperation'] = '协作空间';
$lang->kanbanspace->typeList['public']      = '公共空间';
$lang->kanbanspace->typeList['private']     = '私人空间';

$lang->kanbancolumn = new stdclass();
$lang->kanbancolumn->name            = $lang->kanban->columnName;
$lang->kanbancolumn->limit           = $lang->kanban->WIPCount;
$lang->kanbancolumn->color           = '看板列颜色';
$lang->kanbancolumn->backgroundColor = '背景色';
$lang->kanbancolumn->presetColor     = '内置背景色';
$lang->kanbancolumn->customColor     = '自定义背景色';
$lang->kanbancolumn->childName       = '子列名称';
$lang->kanbancolumn->childColor      = '子状态颜色';
$lang->kanbancolumn->empty           = '暂时没有看板列';
$lang->kanbancolumn->common          = '看板列';

$lang->kanbancolumn->confirmArchive     = '您确认归档该列吗？归档列后，该列及列上的卡片将被隐藏，您可以在区域-已归档中查看已归档的列。';
$lang->kanbancolumn->confirmDelete      = '您确认删除该列吗？删除列后不可恢复，列上的卡片也会消失。';
$lang->kanbancolumn->confirmDeleteChild = '您确认删除该列吗？删除列后，该列中所有卡片会被移动到兄弟列或父列。';
$lang->kanbancolumn->confirmRestore     = '您确定要还原该看板列吗？还原后，该看板列将回到之前的位置。';
$lang->kanbancolumn->fixedTip           = '固定列宽不能小于264px。';
$lang->kanbancolumn->autoTip            = '最小列宽不能小于264px。';

$lang->kanbanlane = new stdclass();
$lang->kanbanlane->name         = $lang->kanban->laneName;
$lang->kanbanlane->common       = '泳道';
$lang->kanbanlane->default      = '默认泳道';
$lang->kanbanlane->column       = '泳道看板列';
$lang->kanbanlane->otherlane    = '选择共享看板列的泳道';
$lang->kanbanlane->color        = '泳道颜色';
$lang->kanbanlane->presetColor  = '内置背景色';
$lang->kanbanlane->customColor  = '自定义背景色';
$lang->kanbanlane->WIPType      = '泳道在制品类型';
$lang->kanbanlane->heightByCard = '自适应（根据卡片高度自适应）';

$lang->kanbanlane->confirmDelete    = '您确认删除该泳道吗？删除泳道后，该泳道中所有数据（列、卡片）也会被删除。';
$lang->kanbanlane->confirmDeleteTip = '您确认删除该泳道吗？删除泳道后，该泳道中所有的%s将被隐藏。';

$lang->kanbanlane->modeList['sameAsOther'] = '与其他泳道使用相同看板列';
$lang->kanbanlane->modeList['independent'] = '采用独立的看板列';

$lang->kanbanlane->heightTypeList['auto']   = "自适应<span class='tip'>（根据卡片高度和泳道名称高度自适应）</span>";
$lang->kanbanlane->heightTypeList['custom'] = "自定义<span class='tip'>（根据卡片数量自定义泳道高度）</span>";

$lang->kanbancolumn->fluidBoardList['0'] = "固定列宽";
$lang->kanbancolumn->fluidBoardList['1'] = "自适应列宽";

$lang->kanbanlane->error = new stdclass();
$lang->kanbanlane->error->mustBeInt      = '卡片数量必须是 3~100 的正整数。';
$lang->kanbanlane->error->hasExist       = '该泳道已存在';
$lang->kanbanlane->error->emptyOtherLane = '共享看板列的泳道不能为空！';

$lang->kanbanregion = new stdclass();
$lang->kanbanregion->name    = '区域名称';
$lang->kanbanregion->default = '默认区域';
$lang->kanbanregion->style   = '区域样式';
$lang->kanbanregion->all     = '所有区域';

$lang->kanbanregion->confirmDelete = '您确认删除该区域吗？删除该区域后，该区域中所有数据将会被删除。';

$lang->kanbancard = new stdclass();
$lang->kanbancard->create  = '创建卡片';
$lang->kanbancard->edit    = '编辑卡片';
$lang->kanbancard->view    = '查看卡片';
$lang->kanbancard->archive = '归档';
$lang->kanbancard->assign  = '指派';
$lang->kanbancard->copy    = '复制';
$lang->kanbancard->delete  = '删除';

$lang->kanbancard->name            = '卡片名称';
$lang->kanbancard->legendBasicInfo = '基本信息';
$lang->kanbancard->legendLifeTime  = '卡片的一生';
$lang->kanbancard->legendDesc      = '卡片描述';
$lang->kanbancard->space           = '所属空间';
$lang->kanbancard->region          = '所属区域';
$lang->kanbancard->kanban          = '所属看板';
$lang->kanbancard->lane            = '所属泳道';
$lang->kanbancard->column          = '所属看板列';
$lang->kanbancard->assignedTo      = '指派给';
$lang->kanbancard->beginAndEnd     = '起止日期';
$lang->kanbancard->begin           = '预计开始';
$lang->kanbancard->end             = '截止日期';
$lang->kanbancard->pri             = '优先级';
$lang->kanbancard->status          = '状态';
$lang->kanbancard->progress        = '进度';
$lang->kanbancard->desc            = '描述';
$lang->kanbancard->estimate        = '预计';
$lang->kanbancard->createdBy       = '由谁创建';
$lang->kanbancard->createdDate     = '由谁创建';
$lang->kanbancard->lastEditedBy    = '由谁编辑';
$lang->kanbancard->lastEditedDate  = '最后编辑时间';
$lang->kanbancard->archivedBy      = '由谁归档';
$lang->kanbancard->archivedDate    = '归档时间';
$lang->kanbancard->lblHour         = 'h';
$lang->kanbancard->noAssigned      = '未指派';
$lang->kanbancard->deadlineAB      = '截止';
$lang->kanbancard->delayWarning    = "延期%s天";
$lang->kanbancard->beginAB         = '开始';
$lang->kanbancard->to              = '~';
$lang->kanbancard->archived        = '已归档';
$lang->kanbancard->empty           = '暂时没有卡片';
$lang->kanbancard->ditto           = '同上';

$lang->kanbancard->confirmArchive    = '您确认归档该卡片吗？归档卡片后，该卡片将从列中隐藏，您可以在区域-已归档中查看。';
$lang->kanbancard->confirmDelete     = '您确认删除该卡片吗？删除卡片后，该卡片将从看板中删除，您只能通过系统回收站查看。';
$lang->kanbancard->confirmRestore    = '您确定要还原该卡片吗？';
$lang->kanbancard->confirmRestoreTip = '该卡片所属的看板列已被归档或删除，请先还原“%s”看板列。';
$lang->kanbancard->confirmRemove     = '您确认移除该卡片吗？移除卡片后，源数据不会受到影响，卡片将从看板中移除且无法恢复。';

$lang->kanbancard->priList[1] = 1;
$lang->kanbancard->priList[2] = 2;
$lang->kanbancard->priList[3] = 3;
$lang->kanbancard->priList[4] = 4;

$lang->kanbancard->colorList['#fff']    = '默认';
$lang->kanbancard->colorList['#937c5a'] = '阻塞';
$lang->kanbancard->colorList['#fc5959'] = '警告';
$lang->kanbancard->colorList['#ff9f46'] = '加急';

$lang->kanbancard->error = new stdclass();
$lang->kanbancard->error->recordMinus     = '预计不能为负数!';
$lang->kanbancard->error->endSmall        = '"截止日期"不能小于"预计开始"!';
$lang->kanbancard->error->progressIllegal = '请输入正确的进度';
