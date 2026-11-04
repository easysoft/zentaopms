<?php
declare(strict_types=1);
class actionZen extends action
{
    /**
     * 检查是否可以获取对象的操作历史。
     * Check whether the action history of an object can be viewed.
     *
     * @param  string $objectType
     * @param  int    $objectID
     * @access public
     * @return bool
     */
    public function checkPrivForGetList(string $objectType, int $objectID): bool
    {
        $objectType = strtolower(trim($objectType));
        $objectID   = (int)$objectID;
        if(empty($objectType) || empty($objectID) || !preg_match('/^[a-z][a-z0-9_]*$/', $objectType)) return false;
        if(!empty($this->app->user->admin)) return true;

        if($objectType == 'user')
        {
            $user = $this->loadModel('user')->getById($objectID, 'id');
            if(empty($user) || !empty($user->deleted)) return false;
            return $user->account == $this->app->user->account;
        }

        if($objectType == 'doc' || $objectType == 'doctemplate')
        {
            $doc = $this->loadModel('doc')->getByID($objectID);
            return !empty($doc) && empty($doc->deleted) && $this->doc->checkPrivDoc($doc);
        }

        if($objectType == 'doclib' || $objectType == 'docspace')
        {
            $lib = $this->loadModel('doc')->getLibByID($objectID);
            return !empty($lib) && empty($lib->deleted) && $this->doc->checkPrivLib($lib);
        }

        if($objectType == 'product')
        {
            $product = $this->loadModel('product')->getByID($objectID);
            return !empty($product) && empty($product->deleted) && $this->product->checkPriv($objectID);
        }

        if($objectType == 'program')
        {
            $program = $this->loadModel('program')->getByID($objectID);
            return !empty($program) && empty($program->deleted) && $this->program->checkPriv($objectID);
        }

        if($objectType == 'project')
        {
            $project = $this->loadModel('project')->getByID($objectID);
            return !empty($project) && empty($project->deleted) && $this->project->checkPriv($objectID);
        }

        if($objectType == 'execution')
        {
            $execution = $this->loadModel('execution')->getByID($objectID);
            return !empty($execution) && empty($execution->deleted) && $this->execution->checkPriv($objectID);
        }

        if($objectType == 'task')
        {
            $task = $this->loadModel('task')->getByID($objectID);
            if(empty($task) || !empty($task->deleted)) return false;
            if(!empty($task->execution) && !$this->loadModel('execution')->checkPriv((int)$task->execution)) return false;
            return common::hasPriv('task', 'view', $task);
        }

        if($objectType == 'bug')
        {
            $bug = $this->loadModel('bug')->getByID($objectID);
            if(empty($bug) || !empty($bug->deleted)) return false;
            if(!empty($bug->product) && !$this->loadModel('product')->checkPriv((int)$bug->product)) return false;
            return common::hasPriv('bug', 'view', $bug);
        }

        if(in_array($objectType, array('story', 'requirement', 'epic'), true))
        {
            $story = $this->loadModel('story')->getByID($objectID);
            if(empty($story) || !empty($story->deleted)) return false;
            if(!empty($story->product) && !$this->loadModel('product')->checkPriv((int)$story->product)) return false;
            if(!empty($story->project) && !$this->loadModel('project')->checkPriv((int)$story->project)) return false;
            return common::hasPriv($objectType, 'view', $story);
        }

        if($objectType == 'case' || $objectType == 'testcase')
        {
            $case = $this->dao->select('*')->from(TABLE_CASE)->where('id')->eq($objectID)->fetch();
            if(empty($case) || !empty($case->deleted)) return false;
            if(!empty($case->product) && !$this->loadModel('product')->checkPriv((int)$case->product)) return false;
            return common::hasPriv('testcase', 'view', $case);
        }

        if($objectType == 'kanbancard')
        {
            $card = $this->dao->select('*')->from(TABLE_KANBANCARD)->where('id')->eq($objectID)->fetch();
            if(empty($card) || !empty($card->deleted)) return false;
            $kanban = $this->loadModel('kanban')->getByID((int)zget($card, 'kanban', 0));
            return !empty($kanban) && common::hasPriv('kanban', 'view', $kanban) && common::hasPriv('kanban', 'viewCard', $card);
        }

        if($objectType == 'module')
        {
            $product = $this->loadModel('product')->getByID($objectID);
            return !empty($product) && empty($product->deleted) && $this->product->checkPriv($objectID) && common::hasPriv('tree', 'viewHistory');
        }

        /*
         * 通用对象兜底：未配置专用适配器时，依据历史页面的动作对象映射和对象表映射判断。
         * Fallback for objects without a dedicated adapter, using the action object mapping
         * maintained by history pages and the object table mapping.
         *
         * 页面动作映射中的类型直接放行，没有对象表时可正常返回历史或空列表；有对象表时，
         * 已有历史可直接放行，否则校验目标记录存在且未删除。两张映射都未命中的类型拒绝。
         * Types in the page action mapping are allowed directly. If no object table exists,
         * history or an empty list can be returned normally. With an object table, existing
         * history is sufficient; otherwise the target must exist and not be deleted. Types
         * absent from both mappings are rejected.
         */
        $table = '';
        foreach($this->config->objectTables as $type => $objectTable)
        {
            if(strtolower($type) != $objectType) continue;
            $table = $objectTable;
            break;
        }
        $knownObject = isset($this->lang->action->objectTypes[$objectType]) || isset($this->config->action->objectNameFields[$objectType]);
        if(!$knownObject && empty($table)) return false;
        if(empty($table)) return true;

        $hasHistory = (bool)$this->dao->select('id')->from(TABLE_ACTION)
            ->where('objectType')->eq($objectType)
            ->andWhere('objectID')->eq($objectID)
            ->limit(1)
            ->fetch();
        if($hasHistory) return true;

        $object = $this->dao->select('*')->from($table)->where('id')->eq($objectID)->fetch();
        return !empty($object) && empty($object->deleted);
    }

    /**
     * 获取回收站的导航栏。
     * Get the navigation bar of the trashes.
     *
     * @param  array $objectTypeList
     * @access public
     * @return array
     */
    public function getTrashesHeaderNavigation(array $objectTypeList): array
    {
        $preferredType       = array();
        $moreType            = array();
        $preferredTypeConfig = $this->config->action->preferredType->ALM;
        $preferredTypeConfig = $this->config->systemMode == 'light' ? $this->config->action->preferredType->light : $this->config->action->preferredType->ALM;
        $hiddenTypeConfig    = explode(',', $this->config->action->hiddenTrashObjects);
        foreach($objectTypeList as $objectType)
        {
            if(!isset($this->config->objectTables[$objectType]) && !in_array($objectType, array('artifactasset', 'artifactdir'))) continue;
            if(in_array($objectType, $hiddenTypeConfig)) continue;
            in_array($objectType, $preferredTypeConfig) ? $preferredType[$objectType] = $objectType : $moreType[$objectType] = $objectType;
        }
        if(count($preferredType) < $this->config->action->preferredTypeNum)
        {
            $toPreferredType = array_splice($moreType, 0, $this->config->action->preferredTypeNum - count($preferredType));
            $preferredType   = $preferredType + $toPreferredType; //填充至设定的展示数量。
        }

        $this->view->moreType            = $moreType;
        $this->view->preferredTypeConfig = $preferredTypeConfig;

        return $preferredType;
    }

    /**
     * 保存当前页面的URL到Session中。
     * Save the current page URL to the session.
     *
     * @access public
     * @return void
     */
    public function saveUrlIntoSession()
    {
        $uri = $this->app->getURI(true);
        $this->session->set('productList',        $uri, 'product');
        $this->session->set('productPlanList',    $uri, 'product');
        $this->session->set('releaseList',        $uri, 'product');
        $this->session->set('programList',        $uri, 'program');
        $this->session->set('projectList',        $uri, 'project');
        $this->session->set('executionList',      $uri, 'execution');
        $this->session->set('taskList',           $uri, 'execution');
        $this->session->set('buildList',          $uri, 'execution');
        $this->session->set('bugList',            $uri, 'qa');
        $this->session->set('caseList',           $uri, 'qa');
        $this->session->set('testtaskList',       $uri, 'qa');
        $this->session->set('docList',            $uri, 'doc');
        $this->session->set('opportunityList',    $uri, 'project');
        $this->session->set('riskList',           $uri, 'project');
        $this->session->set('trainplanList',      $uri, 'project');
        $this->session->set('roomList',           $uri, 'admin');
        $this->session->set('researchplanList',   $uri, 'project');
        $this->session->set('researchreportList', $uri, 'project');
        $this->session->set('meetingList',        $uri, 'project');
        $this->session->set('designList',         $uri, 'project');
        $this->session->set('storyLibList',       $uri, 'assetlib');
        $this->session->set('issueLibList',       $uri, 'assetlib');
        $this->session->set('riskLibList',        $uri, 'assetlib');
        $this->session->set('opportunityLibList', $uri, 'assetlib');
        $this->session->set('practiceLibList',    $uri, 'assetlib');
        $this->session->set('componentLibList',   $uri, 'assetlib');
    }

    #region
    # 把 action::trash() 中「取数 + 赋值视图」的逻辑平移到本方法，系统回收站行为不变，
    # 新增 $actor 参数用于个人回收站「只展示当前人员删除的内容」。
    #
    # 1. $action = $this->loadModel('action');（跨模块调用时不要依赖 $this->action 属性）
    # 2. $this->session->set('objectName', zget($this->lang->action->objectTypes, $browseType, ''), 'admin');
    # 3. $action->buildTrashSearchForm($queryID, $actionURL);
    # 4. $sort = common::appendOrder($orderBy);
    #    $trashes = $byQuery ? $action->getTrashesBySearch($browseType, $type, $queryID, $sort, $pager, $actor)
    #                        : $action->getTrashes($browseType, $type, $sort, $pager, $actor);
    # 5. $objectTypeList = array_keys($action->getTrashObjectTypes($type, $actor));  // featureBar 只列本人有数据的类型
    # 6. $preferredType = $this->getTrashesHeaderNavigation($objectTypeList);       // 同时写入 view->moreType / view->preferredTypeConfig
    # 7. 项目/产品/执行名称（保持原实现的分支与赋值方式不变）：
    # 8. foreach($trashes as $trash) $this->processTrash($trash, $projectList, $productList, $executionList);
    # 9. 视图变量（两个页面完全一致）：
    #endregion
    /**
     * 构建回收站页面的数据。
     * Build the data of the trash page.
     *
     * @param  string $browseType
     * @param  string $type all|hidden
     * @param  bool   $byQuery
     * @param  int    $queryID
     * @param  string $orderBy
     * @param  object $pager
     * @param  string $actionURL
     * @param  string $actor 为空时展示全部（系统回收站）；传入账号时只展示该账号删除的记录（个人回收站）
     * @access public
     * @return void
     */
    public function buildTrashData(string $browseType, string $type, bool $byQuery, int $queryID, string $orderBy, ?object $pager = null, string $actionURL = '', string $actor = ''): void
    {
        $action = $this->loadModel('action');

        /* 保存用于替换搜索语言项的对象名称。 */
        /* Save the object name used to replace the search language item. */
        $this->session->set('objectName', zget($this->lang->action->objectTypes, $browseType, ''), 'admin');

        /* 生成表单搜索数据。 */
        /* Build the search form. */
        $action->buildTrashSearchForm($queryID, $actionURL);

        /* 生成排序规则。 */
        /* Generate the sort rules.  */
        $sort = common::appendOrder($orderBy);

        $trashes = $byQuery ? $action->getTrashesBySearch($browseType, $type, $queryID, $sort, $pager, $actor) : $action->getTrashes($browseType, $type, $sort, $pager, $actor);

        $objectTypeList = array_keys($action->getTrashObjectTypes($type, $actor));

        /* 获取头部模块标题导航。 */
        /* Build the header navigation title. */
        $preferredType = $this->getTrashesHeaderNavigation($objectTypeList);

        /* 初始化项目、产品、执行列表。 */
        /* Initialize the project, product, execution list. */
        $projectList   = array();
        $productList   = array();
        $executionList = array();

        /* 获取执行所属的项目名称。 */
        /* Get the projects name of executions. */
        if($browseType == 'execution') $this->view->projectList = $projectList = $this->loadModel('project')->getByIdList(array_column($trashes, 'project'), 'all');

        /* 获取用户故事所属的产品名称。 */
        /* Get the products name of story. */
        if(in_array($browseType, array('story', 'requirement')))
        {
            $storyIdList = array();
            foreach($trashes as $trash) $storyIdList[] = $trash->objectID;
            $this->view->productList = $this->loadModel('story')->getByList($storyIdList, 'all');
        }

        /* 获取任务的执行名称。 */
        /* Get the executions name of task. */
        $executionIdList = array();
        if($browseType == 'task' || $browseType == 'all')
        {
            foreach($trashes as $trash)
            {
                if($trash->objectType != 'task' || isset($executionIdList[$trash->execution])) continue;
                $executionIdList[$trash->execution] = $trash->execution;
            }
        }
        if($browseType == 'task' || $browseType == 'all') $this->view->executionList = $executionList = $this->loadModel('execution')->getByIdList($executionIdList, 'all');

        /* 补充操作记录的信息。 */
        /* Supplement the information recorded by the operation. */
        foreach($trashes as $trash) $this->processTrash($trash, $projectList, $productList, $executionList);

        $this->view->title             = $this->lang->action->trash;
        $this->view->trashes           = $trashes;
        $this->view->type              = $type;
        $this->view->currentObjectType = $browseType;
        $this->view->orderBy           = $orderBy;
        $this->view->pager             = $pager;
        $this->view->users             = $this->loadModel('user')->getPairs('noletter');
        $this->view->preferredType     = $preferredType;
        $this->view->byQuery           = $byQuery;
        $this->view->queryID           = $queryID;
    }

    /*
     * 构建回收站内容的属性。
     * Build the attributes of the trashes.
     *
     * @param  object $trash
     * @param  array  $projectList
     * @param  array  $productList
     * @param  array  $executionList
     * @access public
     * @return void
     */
    public function processTrash(object $trash, array $projectList, array $productList, array $executionList)
    {
        if($trash->objectType == 'pivot')
        {
            $pivotNames = json_decode($trash->objectName, true);
            $pivotNames = empty($pivotNames) ? array() : $pivotNames;
            $trash->objectName = zget($pivotNames, $this->app->getClientLang(), '') ? : reset(array_filter($pivotNames));
        }
        else
        {
            $module     = $trash->objectType == 'case'         ? 'testcase'                     : $trash->objectType;
            $module     = $trash->objectType == 'doctemplate'  ? 'doc'                          : $module;
            $params     = $trash->objectType == 'user'         ? "account={$trash->objectName}" : "id={$trash->objectID}";
            $methodName = 'view';
            if($module == 'basicmeas')
            {
                $module     = 'measurement';
                $methodName = 'setSQL';
                $params     = "id={$trash->objectID}";
            }
            if($module == 'deploystep')
            {
                $module     = 'deploy';
                $methodName = 'viewStep';
            }
            if($trash->objectType == 'api')
            {
                $params     = "libID=0&moduelID=0&apiID={$trash->objectID}";
                $methodName = 'index';
            }
            if(in_array($module, array('traincourse','traincontents')))
            {
                $methodName = $module == 'traincourse' ? 'viewcourse' : 'viewchapter';
                $module     = 'traincourse';
            }
            if(isset($this->config->action->customFlows[$trash->objectType]))
            {
                $flow   = $this->config->action->customFlows[$trash->objectType];
                $module = $flow->module;
            }
            if(strpos($this->config->action->noLinkModules, ",{$module},") === false)
            {
                $tab     = '';
                $canView = common::hasPriv($module, $methodName);
                if($trash->objectType == 'meeting') $tab = $trash->project ? "data-app='project'" : "data-app='my'";
                if($trash->objectType == 'task')
                {
                    $execution = zget($executionList, $trash->execution, '');
                    $tab       = $execution && empty($execution->multiple) ? " data-app='project'" : " data-app='execution'";
                }
                if($module == 'risk' && empty($trash->project) && empty($trash->execution))
                {
                    $tab     = "data-app='safe'";
                    $params .= '&from=pi';
                }
                $trash->objectName = $canView ? html::a($this->createLink($module, $methodName, $params), $trash->objectName, '_self', "title='{$trash->objectName}' $tab") : "<span title='$trash->objectName'>$trash->objectName</span>";
            }
        }

        if(!empty($projectList[$trash->project]))     $trash->project   = $projectList[$trash->project]->name          . ($projectList[$trash->project]->deleted         ? "<span class='label danger ml-2'>{$this->lang->project->deleted}</span>" : '');
        if(!empty($productList[$trash->objectID]))    $trash->product   = $productList[$trash->objectID]->productTitle . ($productList[$trash->objectID]->productDeleted ? "<span class='label danger ml-2'>{$this->lang->story->deleted}</span>" : '');
        if(!empty($executionList[$trash->execution])) $trash->execution = $executionList[$trash->execution]->name      . ($executionList[$trash->execution]->deleted     ? "<span class='label danger ml-2'>{$this->lang->execution->deleted}</span>" : '');
    }

    /**
     * 获取重复的名称和代号。
     * Get the repeated name and code.
     *
     * @param  object $repeatObject
     * @param  object $object
     * @param  string $table
     * @access public
     * @return array
     */
    public function getReplaceNameAndCode(object $repeatObject, object $object, string $table): array
    {
        $replaceName = '';
        $existNames = $this->action->getLikeObject($table, 'name', 'name', $repeatObject->name . '_%');
        for($i = 1; $i < 10000; $i ++)
        {
            $replaceName = $repeatObject->name . '_' . $i;
            if(!in_array($replaceName, $existNames)) break;
        }
        $replaceCode = '';
        if(isset($object->code))
        {
            $existCodes = $this->action->getLikeObject($table, 'code', 'code', $repeatObject->code . '_%');
            for($i = 1; $i < 10000; $i ++)
            {
                $replaceCode = $repeatObject->code . '_' . $i;
                if(!in_array($replaceCode, $existCodes)) break;
            }
        }

        return array($replaceName, $replaceCode);
    }

    /**
     * 检查操作记录是否存在。
     * Check if the action record exists.
     *
     * @param  int    $actionID
     * @param  string $operate
     * @access public
     * @return array|object
     */
    public function checkActionExist(int $actionID, string $operate = ''): array|object
    {
        if($actionID <= 0) return ['result' => 'fail', 'message' => $this->lang->notFound];

        $action = $this->action->getById($actionID);
        if(!$action) return ['result' => 'fail', 'message' => $this->lang->notFound];

        /* 系统回收站与个人回收站两个列表可能同时操作，检查记录的最新状态，给后操作者提示。 */
        /* The system trash and the personal trash may be operated at the same time, so check the latest state of the record and give a prompt to the later operator. */
        if($operate && $action->action == 'deleted')
        {
            if($action->extra == actionModel::BE_UNDELETED) return array('result' => 'fail', 'message' => $this->lang->action->beUndeleted);
            if($operate == 'hide' && $action->extra == actionModel::BE_HIDDEN) return array('result' => 'fail', 'message' => $this->lang->action->beHidden);
        }

        return $action;
    }

    /**
     * 获取需要确认为否状态下的信息。
     * Get the information that needs to be confirmed as no.
     *
     * @param  object $object
     * @param  object $repeatObject
     * @access public
     * @return string
     */
    public function getConfirmNoMessage(object $repeatObject, object $object, object $oldAction, string $replaceName, string $replaceCode): string
    {
        $message = '';
        if($repeatObject->name == $object->name && !empty($repeatObject->code) && $repeatObject->code == $object->code)
        {
            $message = sprintf($this->lang->action->repeatChange, $this->lang->{$oldAction->objectType}->common, $replaceName, $replaceCode);
        }
        elseif($repeatObject->name == $object->name)
        {
            $message = sprintf($this->lang->action->nameRepeatChange, $this->lang->{$oldAction->objectType}->common, $replaceName);
        }
        elseif(!empty($repeatObject->code) && $repeatObject->code == $object->code)
        {
            $message = sprintf($this->lang->action->codeRepeatChange, $this->lang->{$oldAction->objectType}->common, $replaceCode);
        }

        return $message;
    }

    /**
     * 恢复对象。
     * Recover the object.
     *
     * @param  object $repeatObject
     * @param  object $object
     * @param  string $replaceName
     * @param  string $replaceCode
     * @param  string $table
     * @param  object $oldAction
     * @access public
     * @return void
     */
    public function recoverObject(object $repeatObject, object $object, string $replaceName, string $replaceCode, string $table, object $oldAction)
    {
        $recoverData = array();
        if($repeatObject->name == $object->name && !empty($repeatObject->code) && $repeatObject->code == $object->code)
        {
            $recoverData = array('code' => $replaceCode, 'name' => $replaceName);
        }
        elseif($repeatObject->name == $object->name)
        {
            $recoverData = array('name' => $replaceName);
        }
        elseif(!empty($repeatObject->code) && $repeatObject->code == $object->code)
        {
            $recoverData = array('code' => $replaceCode);
        }

        if(!empty($recoverData)) $this->action->updateObjectByID($table, $oldAction->objectID, $recoverData);
    }

    /**
     * 恢复阶段。
     * Restore stages.
     *
     * @param  object $action
     * @param  string $confirmChange
     * @access public
     * @return bool|string
     */
    public function restoreStages(object $action, string $confirmChange = 'no'): bool|string
    {
        /* 检查父阶段是否创建过任务。 */
        /* Check parent stage isCreateTask. */
        $execution      = $this->loadModel('execution')->getByID($action->objectID);
        $hasCreatedTask = $this->loadModel('programplan')->isCreateTask($execution->parent);
        if(!$hasCreatedTask) return $this->lang->action->hasCreatedTask;

        /* 检查同级执行的类型。 */
        /* Check type of siblings. */
        $siblings = $this->execution->getSiblingsTypeByParentID($execution->parent);

        if($execution->type == 'stage' && (isset($siblings['sprint']) || isset($siblings['kanban']))) return $this->lang->action->hasOtherType[$execution->type];
        if(($execution->type == 'sprint' || $execution->type == 'kanban') && isset($siblings['stage'])) return $this->lang->action->hasOtherType[$execution->type];

        /* 如果父阶段不存在，你应该恢复父级阶段，并且刷新状态。 */
        /* If parent stage is not exists, you should recover its parent stages, refresh status. */
        $stagePathList    = explode(',', trim($execution->path, ','));
        $deletedStageList = $this->action->getDeletedStagedByList($stagePathList);
        $deletedParents   = $deletedStageList;
        array_pop($deletedParents);

        $needChangeAttr    = false; //是否需要修改attribute值
        $deletedTitle      = ''; //被删除的标题
        $startChangedStage = $execution;

        if(!empty($deletedParents))
        {
            foreach($deletedParents as $deletedParent) $deletedTitle .= "『{$deletedParent->name}』,";

            /* 如果父阶段的状态已经被改变，子阶段的的状态也要改变。 */
            /* If parent stage's attribute has changed, sub-stage's attribute need change. */
            $deletedTopParent = current($deletedStageList);
            $isTopStage       = $this->loadModel('programplan')->isTopStage($deletedTopParent->id);
            $parentAttr       = $deletedTopParent->attribute;
            if(!$isTopStage) $parentAttr = $this->action->getAttributeByExecutionID();

            /* 从父阶段开始逐级下查，如果发现有跟父阶段不一样的attribute，对后面所有的attrubite值进行修改。 */
            /* Check down step by step from the parent stage, if you find that there is an attribute different from the parent stage, modify all the later attrubite values*. */
            $startChangedStage = $execution;
            foreach($deletedStageList as $deletedStage)
            {
                if($parentAttr != 'mix' && $parentAttr != $deletedStage->attribute)
                {
                    $startChangedStage = $deletedStage;
                    $needChangeAttr    = true;
                    break;
                }
                $parentAttr = $deletedStage->attribute;
            }
        }

        /* 确认是否要恢复父阶段并且修改不一样的attribute值。 */
        /* Confirm whether you want to restore the parent stage and modify the different attribute value. */
        if(!empty($deletedTitle) || $needChangeAttr)
        {
            $this->app->loadLang('stage');

            $confirmLang  = sprintf($this->lang->action->hasDeletedParent, trim($deletedTitle, ',')) . $this->lang->action->whetherToRestore;
            if($needChangeAttr) $confirmLang = sprintf($this->lang->action->hasChangedAttr, zget($this->lang->stage->typeList, $parentAttr)) . $this->lang->action->whetherToRestore;
            if(!empty($deletedTitle) && $needChangeAttr) $confirmLang = sprintf($this->lang->action->hasDeletedParent, $deletedTitle) . sprintf($this->lang->action->hasChangedAttr, zget($this->lang->stage->typeList, $parentAttr)) . $this->lang->action->whetherToRestore;

            if($confirmChange == 'no') return $confirmLang;

            /* 如果被删除的标题集合不为空，则更新所有的阶段。 */
            /* If the collection of titles being deleted is not empty, all stages are updated. */
            if(!empty($deletedTitle)) $this->action->restoreStages($deletedParents);

            /* 如果需要更新attribute的值，则恢复路径上所有的父节点以及更新attrubute值。 */
            /* If the attribute value needs to be updated, restore all parent nodes on the path and update the attribute value. */
            if($needChangeAttr)
            {
                $needChangedStages = substr($execution->path, strpos($execution->path, ",{$startChangedStage->id},"));
                $needChangedStages = explode(',', trim($needChangedStages, ','));
                $this->action->updateStageAttribute($parentAttr, $needChangedStages);
            }
        }

        $this->programplan->computeProgress($startChangedStage->parent);

        return true;
    }
}
