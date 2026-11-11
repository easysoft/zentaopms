<?php
declare(strict_types=1);
/**
 * The zen file of build module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Yanyi Cao <caoyanyi@easycorp.ltd>
 * @package     build
 * @link        https://www.zentao.net
 */
class buildZen extends build
{
    /**
     * 检查当前用户是否有操作指定版本的权限。
     * Check whether the current user can operate the given build.
     *
     * @param  int    $buildID
     * @access public
     * @return bool
     */
    public function checkPrivByBuild(int $buildID): bool
    {
        $build = $this->build->getByID($buildID);
        if(!$build) return false;

        $common = $this->loadModel('common');
        if(!$common->checkPrivByObject('project', (int)$build->project)) return false;
        if($build->execution && !$common->checkPrivByObject('execution', (int)$build->execution)) return false;

        return true;
    }

    /**
     * 检查当前用户是否有权限使用版本所属的项目、执行、产品和集成子版本创建版本。
     * Check whether the current user can create a build under the submitted parents.
     *
     * @param  object $build
     * @access public
     * @return bool
     */
    public function checkPrivByBuildParents(object $build): bool
    {
        $common = $this->loadModel('common');
        if(!empty($build->project) && !$common->checkPrivByObject('project', (int)$build->project)) return false;
        if(!empty($build->execution) && !$common->checkPrivByObject('execution', (int)$build->execution)) return false;
        if(!empty($build->product) && !$common->checkPrivByObject('product', (int)$build->product)) return false;
        if(!empty($build->builds))
        {
            $childBuildIDList = array();
            foreach(explode(',', (string)$build->builds) as $childBuildID)
            {
                $childBuildID = (int)$childBuildID;
                if($childBuildID) $childBuildIDList[$childBuildID] = $childBuildID;
            }

            if($childBuildIDList)
            {
                $childBuilds = $this->build->getByList(array_values($childBuildIDList));
                if(count($childBuilds) !== count($childBuildIDList)) return false;

                foreach($childBuilds as $childBuild)
                {
                    if(!$common->checkPrivByObject('project', (int)$childBuild->project)) return false;
                    if($childBuild->execution && !$common->checkPrivByObject('execution', (int)$childBuild->execution)) return false;
                }
            }
        }

        return true;
    }

    /**
     * 编辑版本时，解除跟未关联分支的需求和Bug的关联。
     * Unlink story and bug when edit branch of build.
     *
     * @param  array $changes
     * @access public
     * @return void
     */
    public function unlinkOldBranch(array $changes): void
    {
        foreach($changes as $buildID => $changeList)
        {
            $oldBranch = '';
            $newBranch = '';
            foreach($changeList as $change)
            {
                if($change['field'] == 'branch')
                {
                    $oldBranch = $change['old'];
                    $newBranch = $change['new'];
                    break;
                }
            }
            $build       = $this->build->getByID($buildID);
            $planStories = $build->allStories ? $this->loadModel('story')->getByList($build->allStories) : array();
            $planBugs    = $build->allBugs ? $this->loadModel('bug')->getByIdList($build->allBugs) : array();
            if($oldBranch)
            {
                foreach($planStories as $storyID => $story)
                {
                    if($story->branch and strpos(",$newBranch,", ",$story->branch,") === false) $this->build->unlinkStory($buildID, $storyID);
                }

                foreach($planBugs as $bugID => $bug)
                {
                    if($bug->branch and strpos(",$newBranch,", ",$bug->branch,") === false) $this->build->unlinkBug($buildID, $bugID);
                }
            }
        }
    }

    /**
     * 生成创建版本的页面数据。
     * Generate the page data for creating a plan.
     *
     * @param  int       $productID
     * @param  int       $executionID
     * @param  int       $projectID
     * @param  string    $status
     * @access protected
     * @return bool
     */
    protected function assignCreateData(int $productID, int $executionID, int $projectID, string $status): bool
    {
        $productGroups = $branchGroups = array();
        $noClosedParam = (isset($this->config->CRExecution) && $this->config->CRExecution == 0) ? '|noclosed' : '';
        $executions    = $this->loadModel('execution')->getPairs($projectID, 'all', 'stagefilter|leaf|order_asc' . $noClosedParam);
        $executionID   = empty($executionID) && !empty($executions) ? (int)key($executions) : $executionID;
        if($executionID || $projectID)
        {
            $productGroups = $this->loadModel('product')->getProducts($executionID ? $executionID : $projectID, $status);
            $branchGroups  = $this->loadModel('project')->getBranchesByProject($executionID ? $executionID : $projectID);
        }

        $productID = $productID ? $productID : key($productGroups);
        $build     = new stdclass();
        $build->project   = $projectID;
        $build->execution = $executionID;
        $build->product   = $productID;
        $build->builds    = '';
        if(!$this->checkPrivByBuildParents($build)) return false;

        $branches = $products = array();
        /* Set branches and products. */
        if(!empty($productGroups[$productID]) && $productGroups[$productID]->type != 'normal' && !empty($branchGroups[$productID]))
        {
            $branchPairs = $this->loadModel('branch')->getPairs($productID, 'active');
            foreach($branchGroups[$productID] as $branchID => $branch)
            {
                if(isset($branchPairs[$branchID])) $branches[$branchID] = $branchPairs[$branchID];
            }
        }

        foreach($productGroups as $product) $products[$product->id] = $product->name;

        $this->commonActions($projectID);
        $this->view->title       = $this->lang->build->create;
        $this->view->users       = $this->loadModel('user')->getPairs('nodeleted|noclosed');
        $this->view->product     = isset($productGroups[$productID]) ? $productGroups[$productID] : '';
        $this->view->branches    = $branches;
        $this->view->products    = $products;
        $this->view->executionID = $executionID;
        $this->view->executions  = $executions;
        $this->view->lastBuild   = $this->build->getLast($executionID, $projectID);
        $this->view->project     = $this->project->getByID($projectID);
        $this->view->productID   = $productID;
        return true;
    }

    /**
     * 生成编辑版本的页面数据。
     * Generate the page data for editing a plan.
     *
     * @param  object    $build
     * @access protected
     * @return void
     */
    protected function assignEditData(object $build)
    {
        $builds        = array();
        $status        = empty($this->config->CRProduct) ? 'noclosed' : '';
        $projectID     = $build->execution ? (int)$build->execution : (int)$build->project;
        $productGroups = $this->loadModel('product')->getProducts($projectID, $status);
        $branches      = $this->loadModel('branch')->getList($build->product, $projectID, 'all');
        if(!$build->execution) $builds = $this->build->getBuildPairs(array($build->product), 'all', 'noempty,notrunk,singled,separate', $build->project, 'project', $build->builds, false, $build->system);

        /* Get execution info. */
        $executions = $this->product->getExecutionPairsByProduct($build->product, $build->branch, (int)$this->session->project, 'stagefilter');
        $execution  = $build->execution ? $this->loadModel('execution')->getByID((int)$build->execution) : '';
        if($build->execution && !isset($executions[$build->execution]))
        {
            $execution = $this->loadModel('execution')->getByID($build->execution);
            $executions[$build->execution] = $execution ? $execution->name : '';
        }

        if($build->product && !isset($productGroups[$build->product]))
        {
            $product = $this->product->getById($build->product);
            $product->branch = $build->branch;
            $productGroups[$build->product] = $product;
        }

        /* Display status of branch. */
        $branchTagOption = array();
        foreach($branches as $branchInfo)
        {
            $branchTagOption[$branchInfo->id] = $branchInfo->name . ($branchInfo->status == 'closed' ? ' (' . $this->lang->branch->statusList['closed'] . ')' : '');
        }
        foreach(explode(',', $build->branch) as $buildBranch)
        {
            if(!isset($branchTagOption[$buildBranch])) $branchTagOption[$buildBranch] = $this->branch->getById($buildBranch, 0, 'name');
        }

        $products = array();
        foreach($productGroups as $product) $products[$product->id] = $product->name;

        $this->view->title           = $build->name . $this->lang->hyphen . $this->lang->build->edit;
        $this->view->products        = $products;
        $this->view->product         = isset($productGroups[$build->product]) ? $productGroups[$build->product] : '';
        $this->view->users           = $this->loadModel('user')->getPairs('noletter', $build->builder);
        $this->view->branchTagOption = $branchTagOption;
        $this->view->build           = $build;
        $this->view->testtask        = $this->loadModel('testtask')->getByBuild($build->id);
        $this->view->builds          = $builds;
        $this->view->executions      = $executions;
        $this->view->executionType   = !empty($execution) && $execution->type == 'stage' ? 1 : 0;
        $this->view->orderBy         = 'status_asc, stage_asc, id_desc';
        $this->view->systemList      = $this->loadModel('system')->getPairs(zget($this->view->product, 'id', 0), '0', 'active');
        $this->display();
    }

    /**
     * 生成的版本详情页面的产品数据。
     * Generate the product data for the build view page.
     *
     * @param  object    $build
     * @param  string    $type
     * @param  string    $sort
     * @param  object    $storyPager
     * @access protected
     * @return void
     */
    protected function assignProductVarsForView(object $build, string $type, string $sort, object $storyPager): void
    {
        $this->loadModel('branch');

        $product = $this->loadModel('product')->getByID($build->product);
        if($product && $product->type != 'normal') $this->lang->product->branch = sprintf($this->lang->product->branch, $this->lang->product->branchName[$product->type]);

        $stories = $this->build->getStoryList($build->allStories, (int)$build->branch, $type == 'story' ? $sort : '', $storyPager);

        $branchName = '';
        if($build->productType != 'normal')
        {
            foreach(explode(',', $build->branch) as $buildBranch)
            {
                $branchName .= $buildBranch == BRANCH_MAIN ?$this->lang->branch->main : $this->loadModel('branch')->getById($buildBranch);
                $branchName .= ',';
            }
            $branchName = trim($branchName, ',');
        }

        $this->view->branchName = empty($branchName) ? $this->lang->branch->main : $branchName;
        $this->view->stories    = $stories;
        $this->view->storyPager = $storyPager;

        if($this->app->getViewType() == 'json') unset($this->view->storyPager);
    }

    /**
     * 生成的版本详情页面的Bug数据。
     * Generate the Bug data for the build view page.
     *
     * @param  object    $build
     * @param  string    $type
     * @param  string    $sort
     * @param  string    $param
     * @param  object    $bugPager
     * @param  object    $generatedBugPager
     * @access protected
     * @return void
     */
    protected function assignBugVarsForView(object $build, string $type, string $sort, string $param, object $bugPager, object $generatedBugPager): void
    {
        $this->view->type              = $type;
        $this->view->param             = $param;
        $this->view->bugPager          = $bugPager;
        $this->view->generatedBugPager = $generatedBugPager;

        $generatedBugs = $this->loadModel('bug')->getExecutionBugs((int)$build->execution, $build->product, 'all', "$build->id,{$build->builds}", $type, (int)$param, $type == 'generatedBug' ? $sort : 'status_desc,id_desc', '', $generatedBugPager);
        $this->view->generatedBugs = $this->bug->processBuildForBugs($generatedBugs);

        $bugs = $this->build->getBugList($build->allBugs, $type == 'bug' ? $sort : '', $bugPager);
        $this->view->bugs = $this->bug->processBuildForBugs($bugs);

        $storyIdList = $taskIdList = array();
        foreach(array($this->view->bugs, $this->view->generatedBugs) as $bugList)
        {
            foreach($bugList as $bug)
            {
                if($bug->story)  $storyIdList[$bug->story] = $bug->story;
                if($bug->task)   $taskIdList[$bug->task]   = $bug->task;
                if($bug->toTask) $taskIdList[$bug->toTask] = $bug->toTask;
            }
        }

        $this->view->bugBranchPairs  = $this->loadModel('branch')->getPairs($build->product, 'withClosed');
        $this->view->bugModulePairs  = $this->loadModel('tree')->getAllModulePairs('bug');
        $this->view->bugPlans        = array(0 => '') + $this->loadModel('productplan')->getPairs($build->product);
        $this->view->bugProjectPairs = $this->loadModel('project')->getPairsByProgram();
        $this->view->bugStories      = $storyIdList ? $this->loadModel('story')->getPairsByList($storyIdList) : array();
        $this->view->bugTasks        = $taskIdList  ? $this->loadModel('task')->getPairsByIdList($taskIdList) : array();

        if($this->app->getViewType() == 'json')
        {
            unset($this->view->generatedBugPager);
            unset($this->view->bugPager);
        }
    }

    /**
     * 设置版本详情页面的导航。
     * Set the navigation for the build view page.
     *
     * @param  object    $build
     * @access protected
     * @return void
     */
    protected function setMenuForView(object $build): void
    {
        $this->session->set('storyList', $this->app->getURI(true), $this->app->tab);

        $this->session->project = $build->project;

        $objectType = 'execution';
        $objectID   = $build->execution;
        if($this->app->tab == 'project')
        {
            $this->loadModel('project')->setMenu($build->project);
            $objectType = 'project';
            $objectID   = $build->project;
        }
        elseif($this->app->tab == 'execution')
        {
            $this->loadModel('execution')->setMenu((int)$build->execution);
        }

        $executions = $this->loadModel('execution')->getPairs($this->session->project, 'all', 'empty');

        $this->view->title      = "BUILD #$build->id $build->name" . (isset($executions[$build->execution]) ? " - " . $executions[$build->execution] : '');
        $this->view->executions = $executions;
        $this->view->buildPairs = $this->build->getBuildPairs(0, 'all', 'noempty,notrunk', (int)$objectID, $objectType);
        $this->view->builds     = $this->build->getByList(array_keys($this->view->buildPairs));
        $this->view->objectID   = $objectID;
    }

    /**
     * 为创建页面构建版本数据。
     * Build build data for create.
     *
     * @access public
     * @return object
     */
    public function buildBuildForCreate()
    {
        $newSystem = $this->post->newSystem;

        if($this->post->isIntegrated == 'yes') $this->config->build->create->requiredFields = str_replace(',execution,', ',', ',' . $this->config->build->create->requiredFields . ',');

        if(!$newSystem && !$this->post->system) $this->config->build->form->create['system']['required'] = true;
        if($newSystem  && !$this->post->systemName)
        {
            $this->config->build->form->create['systemName'] = array('type' => 'string', 'required' => true, 'filter' => 'trim');
            $this->lang->build->systemName = $this->lang->build->system;
        }

        $formData = form::data($this->config->build->form->create)
            ->setDefault('createdBy', $this->app->user->account)
            ->get();

        return $formData;
    }

    /**
     * 为编辑页面构建版本数据。
     * Build build data for edit.
     *
     * @param  int    $buildID
     * @access public
     * @return object
     */
    public function buildBuildForEdit($buildID)
    {
        $build = $this->build->getById($buildID);
        if(empty($build->execution)) $this->config->build->edit->requiredFields = str_replace(',execution,', ',', ',' . $this->config->build->edit->requiredFields . ',');
        return form::data($this->config->build->form->edit, $buildID)->get();
    }

    /**
     * 获取版本不可关联的需求ID列表。
     * Get the story ID list that cannot be linked to the build.
     *
     * @param  object    $build
     * @access protected
     * @return array
     */
    public function getExcludeStoryIdList(object $build)
    {
        $parentIdList = $this->dao->select('id')->from(TABLE_STORY)
            ->where('product')->eq($build->product)
            ->andWhere('type')->eq('story')
            ->andWhere('`isParent`')->eq('1')
            ->fetchPairs();

        foreach(explode(',', $build->allStories) as $storyID)
        {
            if(!$storyID) continue;
            if(!isset($parentIdList[$storyID])) $parentIdList[$storyID] = $storyID;
        }

        return $parentIdList;
    }

    /**
     * 生成关联需求的搜索表单数据。
     * Generate the search form data for the build view page.
     *
     * @param  object    $build
     * @param  int       $queryID
     * @param  string    $productType
     * @access protected
     * @return void
     */
    protected function buildLinkStorySearchForm(object $build, int $queryID, string $productType)
    {
        unset($this->config->product->search['fields']['product']);
        unset($this->config->product->search['fields']['project']);

        $this->config->product->search['actionURL'] = $this->createLink($this->app->rawModule, 'view', "buildID={$build->id}&type=story&link=true&param=" . helper::safe64Encode("&browseType=bysearch&queryID=myQueryID"));
        $this->config->product->search['queryID']   = $queryID;
        $this->config->product->search['style']     = 'simple';
        $this->config->product->search['params']['plan']['values']    = $this->loadModel('productplan')->getPairs($build->product, $build->branch, '', true);
        $this->config->product->search['params']['release']['values'] = $this->loadModel('release')->getPairs(array(), $build->product);
        $this->config->product->search['params']['module']['values']  = $this->loadModel('tree')->getOptionMenu($build->product, 'story', 0, $build->branch);

        /*
         * TODO【构建-关联需求-搜索状态下拉过滤】
         * 现状：搜索表单的状态下拉直接使用 $this->lang->story->statusList，包含草稿（draft）、评审中（reviewing）、变更中（changing）。
         * 设计（伪代码）：
         *   $storyStatusList = $this->lang->story->statusList;
         *   unset($storyStatusList['draft'], $storyStatusList['reviewing'], $storyStatusList['changing']);
         *   $this->config->product->search['params']['status'] = array('operator' => '=', 'control' => 'select', 'values' => $storyStatusList);
         *   // 其余搜索字段、分支、模块处理保持现有行为。
         * 备注：
         *   - 参照 productplanZen::buildLinkStorySearchForm() 中 unset($storyStatusList['closed']) 的写法。
         *   - 只影响搜索下拉可选项，不改变已有查询条件（queryID）的解析逻辑。
         *   - 过滤后可选状态为：空、激活（active）、已关闭（closed）；与关联需求列表 SQL 过滤配合，选择“已关闭”只会查出关闭原因为已完成的需求。
         */
        $this->config->product->search['params']['status'] = array('operator' => '=', 'control' => 'select', 'values' => $this->lang->story->statusList);

        if($build->project)
        {
            $project = $this->loadModel('project')->getByID($build->project);
            if(!$project->hasProduct and $project->model != 'scrum')
            {
                unset($this->config->product->search['fields']['plan']);
                unset($this->config->product->search['fields']['release'], $this->config->product->search['params']['release']);
            }
            elseif(!$project->hasProduct and !$project->multiple)
            {
                unset($this->config->product->search['fields']['plan']);
                unset($this->config->product->search['fields']['release'], $this->config->product->search['params']['release']);
            }
        }

        if($productType == 'normal')
        {
            unset($this->config->product->search['fields']['branch']);
            unset($this->config->product->search['params']['branch']);
        }
        else
        {
            $branchPairs = $this->loadModel('branch')->getPairs($build->product, 'noempty');
            $branchAll   = sprintf($this->lang->build->branchAll, $this->lang->product->branchName[$productType]);
            $branches    = array('' => $branchAll) + array(BRANCH_MAIN => $this->lang->branch->main);
            if($build->branch)
            {
                foreach(explode(',', $build->branch) as $branchID)
                {
                    if($branchID == '0') continue;
                    $branches += array($branchID => $branchPairs[$branchID]);
                }
            }

            $this->config->product->search['fields']['branch']           = sprintf($this->lang->product->branch, $this->lang->product->branchName[$productType]);
            $this->config->product->search['params']['branch']['values'] = $branches;
        }

        unset($this->config->product->search['fields']['grade']);
        unset($this->config->product->search['params']['grade']);
        $this->loadModel('search')->setSearchParams($this->config->product->search);
    }

    /**
     * 生成关联Bug的搜索表单数据。
     * Generate the search form data for the build view page.
     *
     * @param  object    $build
     * @param  int       $queryID
     * @param  string    $productType
     * @access protected
     * @return void
     */
    protected function buildLinkBugSearchForm(object $build, int $queryID, string $productType)
    {
        $this->loadModel('bug');
        $this->config->bug->search['actionURL'] = $this->createLink($this->app->rawModule, 'view', "buildID={$build->id}&type=bug&link=true&param=" . helper::safe64Encode("&browseType=bysearch&queryID=myQueryID"));
        $this->config->bug->search['queryID']   = $queryID;
        $this->config->bug->search['style']     = 'simple';

        $this->config->bug->search['params']['plan']['values']          = $this->loadModel('productplan')->getPairs($build->product, $build->branch, '', true);
        $this->config->bug->search['params']['module']['values']        = $this->loadModel('tree')->getOptionMenu($build->product, 'bug', 0, $build->branch);
        $this->config->bug->search['params']['execution']['values']     = $this->loadModel('product')->getExecutionPairsByProduct($build->product, $build->branch, (int)$this->session->project);
        $this->config->bug->search['params']['openedBuild']['values']   = $this->build->getBuildPairs(array($build->product), 'all', 'releasetag');
        $this->config->bug->search['params']['resolvedBuild']['values'] = $this->config->bug->search['params']['openedBuild']['values'];

        unset($this->config->bug->search['fields']['product']);
        unset($this->config->bug->search['params']['product']);
        unset($this->config->bug->search['fields']['project']);
        unset($this->config->bug->search['params']['project']);

        if($build->project)
        {
            $project = $this->loadModel('project')->getByID($build->project);
            if(!$project->hasProduct && $project->model != 'scrum')
            {
                unset($this->config->bug->search['fields']['plan']);
            }
            elseif(!$project->hasProduct && !$project->multiple)
            {
                unset($this->config->bug->search['fields']['plan']);
            }
        }

        if($productType == 'normal')
        {
            unset($this->config->bug->search['fields']['branch']);
            unset($this->config->bug->search['params']['branch']);
        }
        else
        {
            $buildBranch = array();
            $branchList  = $this->loadModel('branch')->getPairs($build->product, '', $build->execution);
            $branchAll   = sprintf($this->lang->build->branchAll, $this->lang->product->branchName[$productType]);
            $branches    = array('' => $branchAll, BRANCH_MAIN => $this->lang->branch->main);
            if(strpos($build->branch, ',') !== false) $buildBranch = explode(',', $build->branch);
            foreach($buildBranch as $buildKey) $branches += array($buildKey => zget($branchList, $buildKey));


            $this->config->bug->search['fields']['branch']           = sprintf($this->lang->product->branch, $this->lang->product->branchName[$productType]);
            $this->config->bug->search['params']['branch']['values'] = $branches;
        }
        $this->loadModel('search')->setSearchParams($this->config->bug->search);
    }
}
