<?php
declare(strict_types=1);

/**
 * The control file of programplan module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Chunsheng Wang <chunsheng@cnezsoft.com>
 * @package     programplan
 * @link        https://www.zentao.net
 */
class programplan extends control
{
    /**
     * Common action.
     *
     * @param  int    $projectID
     * @param  int    $productID
     * @access public
     * @return int
     */
    public function commonAction(int $projectID, int $productID = 0): int
    {
        $this->loadModel('product');
        $this->loadModel('project');
        $products = $this->product->getProductPairsByProject($projectID);

        $productID = $this->product->checkAccess($productID, $products);
        $project   = $this->project->getByID($projectID);

        $this->session->set('hasProduct', $project->hasProduct);
        $this->project->setMenu($projectID);

        return $productID;
    }

    /**
     * 渲染阶段数据页面。
     * Browse program plans.
     *
     * @param  int    $projectID
     * @param  int    $productID
     * @param  string $type
     * @param  string $orderBy
     * @param  int    $baselineID
     * @param  string $browseType
     * @param  int    $queryID
     * @param  string $from
     * @param  int    $blockID
     * @param  string $versionID
     * @access public
     * @return void
     */
    public function browse(int $projectID = 0, int $productID = 0, string $type = '', string $orderBy = '', int $baselineID = 0, string $browseType = '', int $queryID = 0, string $from = 'project', int $blockID = 0, string $versionID = '0')
    {
        if($type == 'lists') return $this->locate($this->createLink('project', 'execution', "status=undone&projectID={$projectID}"));
        if($from == 'doc')
        {
            $this->loadModel('doc');
            $projects = $this->loadModel('project')->getPairsByModel(array('ipd', 'waterfall', 'waterfallplus'));
            if(empty($projects)) return $this->send(array('result' => 'fail', 'message' => $this->config->edition == 'ipd' ? $this->lang->programplan->error->noProject4IPD : $this->lang->programplan->error->noProject));

            if(!$projectID) $projectID = key($projects);
            $this->view->projects = $projects;
        }

        $this->app->loadLang('stage');
        $uri = $this->app->getURI(true);
        $this->session->set('projectPlanList', $uri, 'project');
        $this->session->set('projectGanttLink', $uri, 'project');
        $this->commonAction($projectID, $productID);

        if(empty($type))
        {
            $cookieGanttType = $this->cookie->ganttType;
            if(!empty($cookieGanttType)) $cookieGanttType = json_decode($cookieGanttType);
            if(empty($cookieGanttType))  $cookieGanttType = array();

            $type = zget(zget($cookieGanttType, $this->app->tab, array()), $projectID, 'gantt');
        }
        setcookie('ganttType', json_encode(array($this->app->tab => array($projectID => $type))), $this->config->cookieLife, $this->config->webRoot, '', false, true);

        if(!helper::isApiRequest()) $projectID = $this->project->checkAccess($projectID, $this->project->getPairsByProgram());

        /* Get the product under the project and adjust the three-level navigation action button. */
        $products = $this->loadModel('product')->getProducts($projectID);
        if($this->session->hasProduct) $this->lang->modulePageNav = $this->product->select($products, $productID, 'programplan', 'browse', $type, 0, false);

        /* Generate stage list page data. */
        $browseType = strtolower($browseType);
        $plans = $this->programplanZen->buildStages($projectID, $productID, $baselineID, $type, $orderBy, $browseType, $queryID, $versionID);
        if($versionID == 'nowait' && !empty($plans['data'])) $plans['data'] = $this->programplan->processNoWaitGanttData($plans['data']);

        if(isset($_POST['baselineVersion']) && !empty($plans['data']))
        {
            $ganttBaseline = (int)$_POST['baselineVersion'];
            if($ganttBaseline)
            {
                $baselinePlans = $this->programplan->getGanttDataByVersion($ganttBaseline);
            }
            else
            {
                $baselinePlans = $this->programplan->getDataForGantt($projectID, $productID, $baselineID, $this->view->selectCustom, false, $browseType, $queryID);
                if($_POST['baselineVersion'] == 'nowait' && !empty($baselinePlans['data'])) $baselinePlans['data'] = $this->programplan->processNoWaitGanttData($baselinePlans['data']);
            }
            $baselinePlans = empty($baselinePlans['data']) ? array() : array_column($baselinePlans['data'], null, 'id');
            foreach($plans['data'] as $key => $plan)
            {
                if(!isset($baselinePlans[$plan->id])) continue;

                $baselinePlan = $baselinePlans[$plan->id];
                $endDate = zget($baselinePlan, 'endDate', '');
                $endDate = empty($endDate) ? zget($baselinePlan, 'end_date', '') : date('d-m-Y', strtotime($endDate) + 86400);
                if(empty($endDate)) continue;

                $plans['data'][$key]->bar_height    = 22;
                $plans['data'][$key]->planned_start = $baselinePlan->start_date;
                $plans['data'][$key]->planned_end   = $endDate;
            }

            $this->view->ganttBaseline = $this->post->baselineVersion;
        }

        $project     = $this->loadModel('project')->fetchByID($projectID);
        $minBegin    = empty($plans['data']) ? $project->begin : min(array_column($plans['data'], 'begin'));
        $maxDeadline = empty($plans['data']) ? $project->end   : max(array_column($plans['data'], 'deadline'));
        $this->view->holidays    = $this->loadModel('execution')->getHolidays($project, $minBegin, $maxDeadline);
        $this->view->workingDays = $this->loadModel('holiday')->getWorkingDays($minBegin, $maxDeadline);
        $this->view->versions    = $this->programplan->getGanttVersions($projectID, $productID, $type);
        $this->view->versionID   = $versionID;
        $this->view->from        = $from;
        $this->view->blockID     = $blockID;

        /* Build gantt browse view. */
        $this->programplanZen->buildBrowseView($projectID, $productID, $plans, $type, $orderBy, $baselineID, $browseType, $queryID);
    }

    /**
     * 创建一个项目阶段。
     * Create a project plan/phase.
     *
     * @param  int    $projectID
     * @param  int    $productID
     * @param  int    $planID
     * @param  string $executionType
     * @param  string $from
     * @param  int    $syncData
     * @param  int    $copyProjectID
     * @param  string $copyFrom
     * @access public
     * @return void
     */
    public function create(int $projectID = 0, int $productID = 0, int $planID = 0, string $executionType = 'stage', string $from = '', int $syncData = 0, int $copyProjectID = 0, string $copyFrom = '')
    {
        $this->loadModel('review');
        $this->productID = $this->commonAction($projectID, $productID);
        $copyProjectID   = $from == 'projectCopy' ? $copyProjectID : 0;
        $copyFrom        = $from == 'projectCopy' ? $copyFrom : '';
        $copyProject     = null;
        if($from == 'projectCopy' && $copyProjectID)
        {
            $copyProject        = $this->project->getById($copyProjectID);
            $accessibleProjects = $this->project->getPairsByProgram();
            if(empty($copyProject) || (empty($copyProject->isTpl) && !isset($accessibleProjects[$copyProjectID]))) $copyProjectID = 0;
            if($copyFrom == '' && !empty($copyProject->isTpl)) $copyFrom = 'template';
        }

        if($_POST)
        {
            $plans = $this->programplanZen->buildPlansForCreate($projectID, $planID);
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            /* 项目模板与来源项目之间复制阶段时，锁定并继承来源项目的并行设置。 */
            $project          = $this->project->fetchByID($projectID);
            $isParallelLocked = $copyProject && $project->model == 'ipd' && (!empty($project->isTpl) || !empty($copyProject->isTpl) || $copyFrom == 'template');
            if($isParallelLocked) foreach($plans as $plan) $plan->parallel = (int)$copyProject->parallel;

            /* Keep the source stage mapping for copying related data later in this request. */
            $stageMap = array();
            $taskMap  = array();
            $this->programplan->create($plans, $projectID, $this->productID, $planID, $syncData, $stageMap);
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            if($from == 'projectCopy' && $copyProjectID)
            {
                $projectModel = $this->loadModel('project');
                if(!empty($stageMap) && method_exists($projectModel, 'copyProjectTasksByStageMap'))
                {
                    $taskMap = $projectModel->copyProjectTasksByStageMap($copyProjectID, $projectID, $stageMap, $copyFrom);
                    if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));
                }

                if(method_exists($projectModel, 'copyProjectStageDataByStageMap'))
                {
                    /* Project-level data such as docs still needs copying when no stage is mapped. */
                    $projectModel->copyProjectStageDataByStageMap($copyProjectID, $projectID, $stageMap, $taskMap);
                    if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));
                }
            }

            $locate = $this->session->projectPlanList ? $this->session->projectPlanList : $this->createLink('project', 'execution', "status=all&projectID={$projectID}&orderBy=order_asc&productID={$productID}");
            if(in_array($this->config->edition, array('max', 'ipd')))
            {
                $executionList = array();
                foreach($_POST['id'] as $index => $planID)
                {
                    if(!$planID) continue;
                    if(!isset($_POST['enable']) || (isset($_POST['enable'][$index]) && $_POST['enable'][$index] == 'on')) $executionList[] = $planID;
                }

                $conflictExecutions = $this->loadModel('execution')->checkDateConflict($executionList);
                if(!empty($conflictExecutions))
                {
                    $taskScheduleLink = $this->createLink('task', 'autoSchedule', 'executionID=' . current($conflictExecutions));
                    $this->send(array('result' => 'success', 'callback' => "zui.Modal.confirm({message: '{$this->lang->execution->dateConflictTip}', 'actions': [{key: 'confirm', text: '{$this->lang->execution->toAdjust}', btnType: 'primary'}, {key: 'cancel', text: '{$this->lang->execution->know}'}]}).then((res) => {if(res){openPage('$locate'); openPage('$taskScheduleLink')} else {openPage('$locate')}});"));
                }
            }

            if(in_array($from, array('projectCreate', 'projectCopy'))) $locate = $this->createLink('project', 'create', "model=&programID=0&copyProjectID=0&extra=showTips=1,project=$projectID");
            $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => $locate));
        }

        $project     = $this->project->fetchByID($projectID);
        $programPlan = $this->project->fetchByID($planID);
        $productList = $this->session->hasProduct ? $this->product->getProductPairsByProject($projectID) : array();

        $isParallelLocked = $copyProject && $project->model == 'ipd' && (!empty($project->isTpl) || !empty($copyProject->isTpl) || $copyFrom == 'template');
        if($isParallelLocked) $project->parallel = (int)$copyProject->parallel;

        $plans = $this->programplan->getStage($projectID, $this->productID, 'all', 'grade_asc,order_asc');
        if($planID)
        {
            foreach($plans as $id => $plan)
            {
                if($plan->path == $programPlan->path || strpos($plan->path, $programPlan->path) !== 0) unset($plans[$id]);
            }
        }
        $plans          = $this->programplanZen->sortPlans($plans);
        $copyPlans      = false;
        $copyDateOffset = 0;

        /*
          TODO【项目模板-阶段复制-切换产品】
          现状：复制源阶段时使用新项目当前产品过滤模板阶段；目标产品未关联模板时查询为空，阶段映射和任务复制均不执行。
          设计（伪代码）：
            $targetProductID = $this->productID; // 当前产品仅用于新阶段关联目标产品
            if($from == 'projectCopy' && empty($plans) && $copyProjectID)
            {
                $plans = $this->programplan->getStage($copyProjectID, 0, 'all', 'grade_asc,order_asc', true); // 来源按模板项目查询，不受目标产品过滤
                ...原有排序、日期偏移逻辑不变
            }
            ...POST 中 programplan->create(... $targetProductID ...) 保持，将新阶段关联到目标产品
          备注：
            - 不要在来源阶段查询后覆盖 $this->productID，否则新阶段会关联到模板产品。
            - 多产品模板按模板阶段全集复制；stageMap 建立后现有任务及阶段数据复制逻辑保持不变。
        */
        if($from == 'projectCopy' && empty($plans) && $copyProjectID)
        {
            /* Template stages have isTpl=1, so the copy source query needs to include them. */
            $plans     = $this->programplan->getStage($copyProjectID, $this->productID, 'all', 'grade_asc,order_asc', true);
            $plans     = $this->programplanZen->sortPlans($plans);
            $copyPlans = true;

            if($copyProject)
            {
                $copyBaseDate = (!empty($copyProject) && ($copyFrom == 'template' || !empty($copyProject->isTpl))) ? $copyProject->begin : '';
                if(!empty($copyBaseDate) && helper::isZeroDate($copyBaseDate)) $copyBaseDate = '';
                foreach($plans as $plan)
                {
                    if($copyBaseDate || empty($plan->begin) || helper::isZeroDate($plan->begin)) continue;
                    $copyBaseDate = $plan->begin;
                }
                if(empty($copyBaseDate) && !empty($copyProject->begin) && !helper::isZeroDate($copyProject->begin)) $copyBaseDate = $copyProject->begin;
                if(!empty($project->begin) && !empty($copyBaseDate)) $copyDateOffset = helper::diffDate($project->begin, $copyBaseDate);
            }
        }
        if($isParallelLocked) foreach($plans as $plan) $plan->parallel = $project->parallel;

        /* Set programplan typeList. */
        if($executionType != 'stage') unset($this->lang->execution->typeList[''], $this->lang->execution->typeList['stage']);

        /* Unset percent for create IPD project or copy project. */
        if($project->model == 'ipd' || $from == 'projectCopy')
        {
            $fields = explode(',', $this->config->programplan->list->customCreateFields);
            $fields = array_diff($fields, array('percent'));
            $this->config->programplan->list->customCreateFields = implode(',', $fields);

            $customKey = 'create' . ucfirst($project->model) . 'Fields';
            if(isset($this->config->programplan->custom->$customKey))
            {
                $fields = explode(',', $this->config->programplan->custom->$customKey);
                $fields = array_diff($fields, array('percent'));
                $this->config->programplan->custom->$customKey = implode(',', $fields);
            }
        }

        $viewData = new stdclass();
        $viewData->productID     = $productID;
        $viewData->planID        = $planID;
        $viewData->executionType = $executionType;
        $viewData->programPlan   = $programPlan;
        $viewData->productList   = $productList;
        $viewData->project       = $project;
        $viewData->plans         = $plans;
        $viewData->syncData      = $syncData;
        $viewData->from          = $from;
        $viewData->copyPlans     = $copyPlans;
        $viewData->copyProjectID  = $copyProjectID;
        $viewData->copyFrom       = $copyFrom;
        $viewData->copyDateOffset = $copyDateOffset;
        $viewData->canParallel    = $isParallelLocked;

        $this->programplanZen->buildCreateView($viewData);
        $this->display();
    }

    /**
     * 编辑阶段内容。
     * Edit a project plan.
     *
     * @param  int    $planID
     * @param  int    $projectID
     * @access public
     * @return void
     */
    public function edit(int $planID = 0, int $projectID = 0)
    {
        if($_POST)
        {
            $this->loadModel('execution');
            if(!empty($this->config->setCode) && strpos(",{$this->config->execution->edit->requiredFields},", ',code,') !== false) $this->config->programplan->form->edit['code']['required'] = true;

            $plan = form::data()->get();

            /* 设置计划和真实起始日期间隔时间。 */
            /* Set planDuration and realDuration. */
            if(in_array($this->config->edition, array('max', 'ipd')))
            {
                $plan->planDuration = $this->programplan->getDuration($plan->begin, $plan->end);
                $plan->realDuration = $this->programplan->getDuration($plan->realBegan, $plan->realEnd);
            }

            if($plan->parent)
            {
                $parentStage = $this->programplan->getByID($plan->parent);
                $plan->acl   = $parentStage->acl;
                if($parentStage->attribute != 'mix') $plan->attribute = $parentStage->attribute;
            }

            if(empty($plan->realBegan)) $plan->realBegan = null;
            if(empty($plan->realEnd))   $plan->realEnd   = null;
            if(empty($plan->percent))   $plan->percent   = 0;

            $plan = $this->programplanZen->prepareEditPlan($planID, $projectID, $plan, isset($parentStage) ? $parentStage : null);
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            $this->programplan->update($planID, $projectID, $plan);
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            $newPlan = $this->programplan->fetchByID($planID);
            if($plan->parent != $newPlan->parent)
            {
                $this->programplan->computeProgress($planID, 'edit');
                $this->programplan->computeProgress($plan->parent, 'edit', true);
            }

            if($this->app->rawModule == 'marketresearch') return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'locate' => $this->session->marketstageList));

            if(in_array($this->config->edition, array('max', 'ipd')))
            {
                $conflictExecutions = $this->loadModel('execution')->checkDateConflict(array($planID));
                if(!empty($conflictExecutions))
                {
                    $taskScheduleLink = $this->createLink('task', 'autoSchedule', 'executionID=' . $planID);
                    $this->send(array('result' => 'success', 'callback' => "zui.Modal.confirm({message: '{$this->lang->execution->dateConflictTip}', 'actions': [{key: 'confirm', text: '{$this->lang->execution->toAdjust}', btnType: 'primary'}, {key: 'cancel', text: '{$this->lang->execution->know}'}]}).then((res) => {if(res){zui.Modal.hide(); loadCurrentPage(); openPage('$taskScheduleLink')} else {zui.Modal.hide(); loadCurrentPage();}});"));
                }
            }
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'callback' => 'loadCurrentPage', 'closeModal' => true));
        }

        $plan = $this->programplan->getByID($planID);
        $this->programplanZen->buildEditView($plan);
    }

    /**
     * 通过ajax请求保存自定义设置。
     * Save custom settings via ajax.
     *
     * @access public
     * @return void
     */
    public function ajaxCustom()
    {
        $owner  = $this->app->user->account;
        $module = 'programplan';
        $this->app->loadLang('execution');
        $this->loadModel('datatable');
        $this->loadModel('setting');

        if($_POST)
        {
            $settings = form::data($this->config->programplan->form->ajaxCustom)->get();
            $this->programplan->saveCustomSetting($settings, $owner, $module);

            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'load' => true));
        }

        /* Set Custom. */
        $this->programplan->applyGanttEffortLang();
        foreach(explode(',', $this->config->programplan->custom->customGanttFields) as $field) $customFields[$field] = $this->lang->programplan->ganttCustom[$field];
        if(empty($this->config->setPercent)) unset($customFields['progress']);

        $this->programplanZen->buildAjaxCustomView($owner, $module, $customFields);
    }

    /**
     * 处理甘特图拖拽事件数据。
     * Response gantt drag event.
     *
     * @access public
     */
    public function ajaxResponseGanttDragEvent()
    {
        if(!$this->post->id || !$this->post->type) return $this->send(array('result' => 'fail', 'message' => ''));

        $postData = form::data($this->config->programplan->form->updateDateByGantt)->get();
        $this->loadModel('task')->updateEsDateByGantt($postData);
        if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

        return $this->send(array('result' => 'success'));
    }

    /**
     * 处理甘特图删除连线事件。
     * Response gantt delete link.
     *
     * @access public
     * @return void
     */
    public function ajaxResponseGanttDeleteRelationEvent()
    {
        if(!empty($_POST['id'])) $this->loadModel('execution')->deleteRelation((int)$this->post->id);
        return $this->send(array('result' => 'success'));
    }

    /**
     * 处理甘特图移动事件数据。
     * Response gantt move event.
     *
     * @access public
     */
    public function ajaxResponseGanttMoveEvent()
    {
        if(!$this->post->id) return $this->send(array('result' => 'fail', 'message' => ''));

        $idList = explode('-', $this->post->id);
        $taskID = !empty($idList[1]) ? $idList[1] : 0;
        if(empty($taskID)) return $this->send(array('result' => 'fail', 'message' => ''));

        $postData = form::data($this->config->programplan->form->updateTaskOrderByGantt)->get();
        $this->loadModel('task')->updateOrderByGantt($postData);
        if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

        $this->loadModel('action')->create('task', (int)$taskID, 'ganttMove');
        return $this->send(array('result' => 'success'));
    }

    /**
     * ajax请求：获取阶段ID的属性。
     * AJAX: Get stageID attributes.
     *
     * @param  int    $stageID
     * @param  string $attribute
     * @param  string $projectModel
     * @access public
     * @return int
     */
    public function ajaxGetAttribute(int $stageID, string $attribute, string $projectModel = ''): int
    {
        $this->app->loadLang('stage');
        if($projectModel == 'ipd') $this->lang->stage->typeList = $this->lang->stage->ipdTypeList;

        $stageAttribute = $this->programplan->getStageAttribute($stageID);

        if(empty($stageAttribute) || $stageAttribute == 'mix') return print(html::select('attribute', $this->lang->stage->typeList, $attribute, "class='form-control chosen'"));
        return print(zget($this->lang->stage->typeList, $stageAttribute));
    }

    /**
     * ajax请求：获取阶段ID的属性。
     * AJAX: Get stageID attribute.
     *
     * @param  int    $stageID
     * @access public
     * @return int
     */
    public function ajaxGetStageAttr(int $stageID): int
    {
        $stageAttribute = $this->programplan->getStageAttribute($stageID);
        return print($stageAttribute);
    }

    /**
     * 项目下维护任务关系。
     * Show relation of project.
     *
     * @param  int    $projectID
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function relation(int $projectID = 0, int $recTotal = 0, int $recPerPage = 25, int $pageID = 1)
    {
        echo $this->fetch('execution', 'relation', "executionID=$projectID&recTotal=$recTotal&recPerPage=$recPerPage&pageID=$pageID");
    }

    /**
     * 项目下创建任务关系。
     * Create relation of project.
     *
     * @param  int    $projectID
     * @access public
     * @return void
     */
    public function createRelation(int $projectID = 0)
    {
        echo $this->fetch('execution', 'createRelation', "executionID=$projectID");
    }

    /**
     * 项目下编辑任务关系。
     * Edit relation of project.
     *
     * @param  int    $relationID
     * @param  int    $projectID
     * @access public
     * @return void
     */
    public function editRelation(int $relationID, int $projectID = 0)
    {
        echo $this->fetch('execution', 'editRelation', "relationID=$relationID&projectID=$projectID&executionID=0");
    }

    /**
     * 项目下批量编辑任务关系。
     * Batch edit relations of project.
     *
     * @param  int    $projectID
     * @access public
     * @return void
     */
    public function batchEditRelation(int $projectID = 0)
    {
        echo $this->fetch('execution', 'batchEditRelation', "projectID=$projectID&executionID=0");
    }

    /**
     * 项目下删除任务关系。
     * Delete relation of project.
     *
     * @param  int    $id
     * @param  int    $projectID
     * @access public
     * @return void
     */
    public function deleteRelation(int $relationID, int $projectID)
    {
        $this->loadModel('execution')->deleteRelation($relationID);
        return $this->sendSuccess(array('load' => inlink('relation', "project=$projectID")));
    }

    /**
     * 项目下批量删除任务关系。
     * Batch delete relations of project.
     *
     * @param  int    $executionID
     * @access public
     * @return void
     */
    public function batchDeleteRelation(int $projectID)
    {
        $this->loadModel('execution');
        foreach($this->post->relationIdList as $relationID) $this->execution->deleteRelation((int)$relationID);
        return $this->sendSuccess(array('load' => inlink('relation', "projectID=$projectID")));
    }

    /**
     * 甘特图下创建版本。
     * Create a version of Gantt.
     *
     * @param  int    $projectID
     * @param  int    $productID
     * @param  string $type
     * @access public
     * @return void
     */
    public function createGanttVersion(int $projectID = 0, int $productID = 0, string $type = '')
    {
        if($_POST)
        {
            $project = $this->loadModel('project')->fetchByID($projectID);
            $version = form::data($this->config->programplan->form->createGanttVersion)
                ->add('title', $this->post->version)
                ->setIF($project->type == 'project', 'project', $projectID)
                ->setIF(in_array($project->type, array('stage', 'sprint', 'kanban')), 'execution', $projectID)
                ->get();
            $version->data = $this->post->data;
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            if(!isset($this->lang->object)) $this->lang->object = new stdclass();
            $this->lang->object->version = $this->lang->programplan->version;
            $this->lang->error->unique   = $this->lang->error->repeat;

            $condition = $project->type == 'project' ? "project={$projectID}" : "execution={$projectID}";
            $this->dao->insert(TABLE_OBJECT)->data($version)->check('version', 'unique', "status = 'gantt' AND {$condition}")->exec();
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            $versionID = $this->dao->lastInsertID();
            $this->loadModel('action')->create('ganttversion', $versionID, 'created', '', $version->title);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => "loadCurrentPage('#versionList')"));
        }

        $this->view->productID = $productID;
        $this->view->type      = $type;
        $this->display();
    }

    /**
     * 甘特图下编辑版本。
     * Edit a version of Gantt.
     *
     * @param  int    $versionID
     * @access public
     * @return void
     */
    public function editGanttVersion(int $versionID)
    {
        if($_POST)
        {
            $version = form::data($this->config->programplan->form->editGanttVersion)->add('title', $this->post->version)->get();
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            if(!isset($this->lang->object)) $this->lang->object = new stdclass();
            $this->lang->object->version = $this->lang->programplan->version;
            $this->lang->error->unique   = $this->lang->error->repeat;

            $oldVersion = $this->programplan->fetchByID($versionID, 'ganttversion');
            $changes    = common::createChanges($oldVersion, $version);
            if(empty($changes)) return $this->send(array('result' => 'success', 'closeModal' => true));

            $condition  = $oldVersion->project ? "project={$oldVersion->project}" : "execution={$oldVersion->execution}";
            $this->dao->update(TABLE_OBJECT)->data($version)->check('version', 'unique', "status = 'gantt' AND id != {$versionID} AND {$condition}")->where('id')->eq($versionID)->exec();
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            $actionID = $this->loadModel('action')->create('ganttversion', $versionID, 'edited', '', $version->title);
            $this->action->logHistory($actionID, $changes);

            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => "loadCurrentPage('#versionList')"));
        }

        $this->view->version = $this->programplan->fetchByID($versionID, 'ganttversion');
        $this->display();
    }

    /**
     * 甘特图下删除版本。
     * Delete a version of Gantt.
     *
     * @param  int    $versionID
     * @access public
     * @return void
     */
    public function deleteGanttVersion(int $versionID)
    {
        $oldVersion = $this->programplan->fetchByID($versionID, 'ganttversion');
        $this->loadModel('action')->create('ganttversion', $versionID, 'deleted', '', $oldVersion->title);

        $this->dao->delete()->from(TABLE_OBJECT)->where('id')->eq($versionID)->exec();
        return $this->send(array('result' => 'success', 'message' => $this->lang->deleteSuccess, 'callback' => "loadCurrentPage('#versionList')"));
    }

    /**
     * 设置甘特图版本可见。
     * Set show version.
     *
     * @param  string $objectType
     * @access public
     * @return void
     */
    public function ajaxSetShowVersion(string $objectType = 'project')
    {
        if(empty($_POST['showVersions']) && empty($_POST['hiddenVersions'])) return;

        $showVersions   = zget($_POST, 'showVersions', '');
        $hiddenVersions = zget($_POST, 'hiddenVersions', '');

        $settings = $this->loadModel('setting')->getItem("owner=system&module={$objectType}&section=&key=ganttVersionSettings");
        $settings = explode(',', $settings);
        foreach(explode(',', $showVersions) as $showVersion)
        {
            if(empty($showVersion)) continue;
            if(!in_array($showVersion, $settings)) $settings[] = $showVersion;
        }
        foreach(explode(',', $hiddenVersions) as $hiddenVersion)
        {
            if(in_array($hiddenVersion, $settings)) $settings = array_filter($settings, function($value) use($hiddenVersion) {return $value != $hiddenVersion;});
        }
        $this->setting->setItem("system.$objectType.ganttVersionSettings", implode(',', $settings));

        return $this->send(array('result' => 'success', 'callback' => "loadCurrentPage('#versionList')"));
    }

    /**
     * 版本回滚。
     * Rollback gantt version.
     *
     * @param  int    $projectID
     * @param  int    $versionID
     * @access public
     * @return void
     */
    public function rollbackGanttVersion(int $projectID, int $versionID = 0)
    {
        /* 已关闭项目和执行禁止修改时不允许回滚版本。*/
        $project = $this->programplan->fetchByID($projectID, 'project');
        if(!empty($project) && !$this->programplan->canRollbackGanttVersion($project)) return $this->send(array('result' => 'fail', 'message' => $this->lang->programplan->closedCallback));

        /* 目标版本中执行的起止日期超出项目起止日期时提示无法回滚。*/
        $targetVersion = $this->programplan->getGanttDataByVersion($versionID);
        $targetData    = $targetVersion['data'] ?? array();
        $minPlanBegin  = $maxPlanEnd = '';
        foreach($targetData as $version)
        {
            if($version->type == 'plan')
            {
                if(empty($minPlanBegin) || $version->begin < $minPlanBegin) $minPlanBegin = $version->begin;
                if(empty($maxPlanEnd) || $version->deadline > $maxPlanEnd) $maxPlanEnd = $version->deadline;
            }
        }
        if((!empty($minPlanBegin) && $minPlanBegin < $project->begin) || (!empty($maxPlanEnd) && $maxPlanEnd > $project->end)) return $this->send(array('result' => 'fail', 'message' => $this->lang->programplan->canNotCallback));

        /* 获取最新版本。*/
        $currentVersion = $this->programplan->getDataForGantt($projectID, 0, 0, 'date,task,point', false, '', 0, 'id_asc');
        $currentStages  = $currentTasks = $currentPoints = array();
        foreach($currentVersion['data'] as $version)
        {
            if($version->type == 'plan') $currentStages[$version->id] = $version->id;

            if($version->type == 'task')
            {
                $taskID = explode('-', $version->id)[1];
                $currentTasks[$taskID] = $taskID;
            }

            if($version->type == 'point') $currentPoints[$version->id] = $version;

            $version->end_date = date('d-m-Y', strtotime($version->endDate) + 86400);
        }

        /* 将回滚前的版本存为临时版本。*/
        $this->programplan->saveTmpGanttVersion($projectID, 'gantt', json_encode($currentVersion));

        $this->dao->begin();

        $parentStages = $parentTasks = array();
        foreach($targetData as $version)
        {
            if($version->type == 'plan')
            {
                /* 回滚阶段。*/
                $result = $this->programplan->rollbackStage($version);
                if(!$result)
                {
                    $this->dao->rollback();
                    return $this->send(array('result' => 'fail', 'message' => dao::getError()));
                }

                if($version->parent == 0) $parentStages[$version->id] = $version->id;
                if(isset($currentStages[$version->id])) unset($currentStages[$version->id]);
            }
            if($version->type == 'task')
            {
                /* 回滚任务。*/
                $result = $this->programplan->rollbackTask($version);
                if(!$result)
                {
                    $this->dao->rollback();
                    return $this->send(array('result' => 'fail', 'message' => dao::getError()));
                }

                $taskID = explode('-', $version->id)[1];
                if(strpos((string)$version->parent, '-') === false) $parentTasks[$taskID] = $taskID;
                if(isset($currentTasks[$taskID])) unset($currentTasks[$taskID]);
            }
            if($version->type == 'point')
            {
                $currentPoint = $currentPoints[$version->id] ?? null;
                $result = $this->programplan->rollbackPoint($version, $currentPoint);
                if(!$result)
                {
                    $this->dao->rollback();
                    return $this->send(array('result' => 'fail', 'message' => dao::getError()));
                }
                if(isset($currentPoints[$version->id])) unset($currentPoints[$version->id]);
            }
        }

        /* 回滚任务依赖关系。*/
        $result = $this->programplan->rollbackTaskRelation($projectID, $targetVersion['links'] ?? array());
        if(!$result)
        {
            $this->dao->rollback();
            return $this->send(array('result' => 'fail', 'message' => dao::getError()));
        }

        /* 删除回滚版本中没有的阶段和任务。*/
        $result = $this->programplan->deleteExtraStageAndTask($currentStages, $currentTasks);
        if(!$result)
        {
            $this->dao->rollback();
            return $this->send(array('result' => 'fail', 'message' => dao::getError()));
        }

        /* 删除回滚版本中没有的评审点。*/
        if(!empty($currentPoints))
        {
            foreach($currentPoints as $point)
            {
                $pointObjectID = explode('-', $point->id)[2];
                $this->dao->update(TABLE_OBJECT)->set('enabled')->eq(0)->where('id')->eq($pointObjectID)->exec();
                if(!empty($point->reviewID)) $this->dao->update(TABLE_REVIEW)->set('deleted')->eq(1)->where('id')->eq($point->reviewID)->exec();
            }
        }

        $this->dao->commit();

        /* 重置阶段和任务的path。*/
        foreach($parentStages as $parentStageID) $this->programplan->setTreePath($parentStageID);
        foreach($parentTasks as $parentTaskID) $this->programplan->setTaskPath((int)$parentTaskID);

        $this->loadModel('action')->create('ganttversion', $versionID, 'rollbackversion');

        return $this->sendSuccess(array('load' => true));
    }
}
