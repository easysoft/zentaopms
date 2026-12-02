<?php
declare(strict_types=1);
/**
 * The tao file of project module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      sunguangming <sunguangming@easycorp.ltd>
 * @link        https://www.zentao.net
 */
class projectTao extends projectModel
{
    /**
     * Update project table when start a project.
     *
     * @param  int    $projectID
     * @param  object $project
     * @access protected
     * @return bool
     */
    protected function doStart(int $projectID, object $project): bool
    {
        $this->dao->update(TABLE_PROJECT)->data($project, 'comment')
            ->autoCheck()
            ->check($this->config->project->start->requiredFields, 'notempty')
            ->checkIF($project->realBegan != '', 'realBegan', 'le', helper::today())
            ->checkFlow()
            ->where('id')->eq($projectID)
            ->exec();

        return !dao::isError();
    }

    /**
     * Update project table when suspend a project.
     *
     * @param  int    $projectID
     * @param  object $project
     *
     * @access protected
     * @return bool
     */
    protected function doSuspend(int $projectID, object $project): bool
    {
        $this->dao->update(TABLE_PROJECT)->data($project, 'comment')
            ->autoCheck()
            ->checkFlow()
            ->where('id')->eq($projectID)
            ->exec();

        return !dao::isError();
    }

    /**
     * Update project table when close a project.
     *
     * @param  int    $projectID
     * @param  object $project
     * @param  object $oldProject
     *
     * @access protected
     * @return bool
     */
    protected function doClosed(int $projectID, object $project, object $oldProject): bool
    {
        $this->lang->error->ge = $this->lang->project->ge;
        $this->dao->update(TABLE_PROJECT)->data($project, 'comment')
            ->autoCheck()
            ->check($this->config->project->close->requiredFields, 'notempty')
            ->checkIF($project->realEnd != '', 'realEnd', 'le', helper::today())
            ->checkIF($project->realEnd != '', 'realEnd', 'ge', $oldProject->realBegan)
            ->checkFlow()
            ->where('id')->eq($projectID)
            ->exec();

        return !dao::isError();
    }

    /**
     * 激活项目时更新项目的信息。
     * Update project table when activate a project.
     *
     * @param  int       $projectID
     * @param  object    $project
     * @access protected
     * @return bool
     */
    protected function doActivate(int $projectID ,object $project): bool
    {
        $this->dao->update(TABLE_PROJECT)->data($project , 'readjustTime, readjustTask, comment')
            ->autoCheck()
            ->checkFlow()
            ->where('id')->eq((int)$projectID)
            ->exec();

        return !dao::isError();
    }

    /**
     * 更新项目主表。
     * Update project table when edit a project.
     *
     * @param  int       $projectID
     * @param  object    $project
     * @access protected
     * @return bool
     */
    public function doUpdate(int $projectID, object $project): bool
    {
        $project->id = $projectID;

        $this->dao->update(TABLE_PROJECT)->data($project)
            ->autoCheck('begin,end')
            ->check('end',  'gt', $project->begin)
            ->checkIF(!empty($project->name), 'name', 'unique', "id != $projectID and `type` = 'project' and `parent` = '$project->parent' and `model` = " . $this->dao->sqlobj->quote($project->model) . " and `deleted` = '0'")
            ->checkIF(!empty($project->code), 'code', 'unique', "id != $projectID and `type` = 'project' and `parent` = '$project->parent' and `deleted` = '0'")
            ->checkFlow()
            ->where('id')->eq($projectID)
            ->exec();

        return !dao::isError();
    }

    /**
     * 新增项目。
     * Insert a project to project table.
     *
     * @param  object    $project
     * @access protected
     * @return bool
     */
    protected function doCreate(object $project): bool
    {
        $this->lang->error->unique = $this->lang->error->repeat;
        $this->dao->insert(TABLE_PROJECT)->data($project)
            ->autoCheck()
            ->batchCheck($this->config->project->create->requiredFields, 'notempty')
            ->checkIF(!empty($project->name), 'name', 'unique', "`type`='project' and `parent` = " . $this->dao->sqlobj->quote($project->parent) . " and `model` = " . $this->dao->sqlobj->quote($project->model) . " and `deleted` = '0'")
            ->checkIF(!empty($project->code), 'code', 'unique', "`type`='project' and `parent` = " . $this->dao->sqlobj->quote($project->parent) . " and `model` = " . $this->dao->sqlobj->quote($project->model) . " and `deleted` = '0'")
            ->checkIF($project->end != '', 'end', 'gt', $project->begin)
            ->checkFlow()
            ->exec();

        return !dao::isError();
    }

    /**
     * 获取未完成的任务。
     * Fetch undone tasks.
     *
     * @param  int       $projectID
     * @access protected
     * @return object[]
     */
    protected function fetchUndoneTasks(int $projectID): array
    {
        return $this->dao->select('id,`estStarted`,deadline,status')->from(TABLE_TASK)
            ->where('deadline')->notZeroDate()
            ->andWhere('status')->in('wait,doing')
            ->andWhere('project')->eq($projectID)
            ->fetchAll();
    }

    /**
     * 更新任务的起止日期。
     * Update start and end date of tasks.
     *
     * @param  array     $tasks
     * @param  object    $oldProject
     * @param  object    $project
     * @access protected
     * @return bool
     */
    protected function updateTasksStartAndEndDate(array $tasks, object $oldProject, object $project): bool
    {
        $beginTimeStamp = strtotime($project->begin);

        foreach($tasks as $task)
        {
            if($task->status == 'wait' && !helper::isZeroDate($task->estStarted))
            {
                $taskDays   = helper::diffDate($task->deadline, $task->estStarted);
                $taskOffset = helper::diffDate($task->estStarted, $oldProject->begin);

                $estStartedTimeStamp = $beginTimeStamp + $taskOffset * 24 * 3600;
                $estStarted          = date('Y-m-d', $estStartedTimeStamp);
                $deadline            = date('Y-m-d', $estStartedTimeStamp + $taskDays * 24 * 3600);

                if($estStarted > $project->end) $estStarted = $project->end;
                if($deadline > $project->end)   $deadline   = $project->end;

                $this->dao->update(TABLE_TASK)
                    ->set('`estStarted`')->eq($estStarted)
                    ->set('deadline')->eq($deadline)
                    ->where('id')->eq($task->id)
                    ->exec();

                if(dao::isError()) return false;
            }
            else
            {
                $taskOffset = helper::diffDate($task->deadline, $oldProject->begin);
                $deadline   = date('Y-m-d', $beginTimeStamp + $taskOffset * 24 * 3600);

                if($deadline > $project->end) $deadline = $project->end;
                $this->dao->update(TABLE_TASK)->set('deadline')->eq($deadline)->where('id')->eq($task->id)->exec();

                if(dao::isError()) return false;
            }
        }

        return true;
    }

    /**
     * 插入项目团队成员。
     * Insert project members.
     *
     * @param  array     $members
     * @param  int       $projectID
     * @param  array     $oldJoin
     * @access protected
     * @return array
     */
    protected function insertMember(array $members, int $projectID, array $oldJoin): array
    {
        $accounts = array();
        foreach($members as $member)
        {
            if(empty($member->account)) continue;
            $account    = $member->account;
            $accounts[] = $account;

            $data          = new stdclass();
            $data->role    = $member->role;
            $data->days    = $member->days;
            $data->hours   = $member->hours;
            $data->limited = isset($member->limited) ? $member->limited : 'no';

            $data->root    = $projectID;
            $data->account = $account;
            $data->join    = isset($oldJoin[$account]) ? $oldJoin[$account] : helper::today();
            $data->type    = 'project';

            $this->dao->insert(TABLE_TEAM)->data($data)->exec();
        }

        return $accounts;
    }

    /**
     * 更新项目团队成员的视图权限
     * Update member view when project member changed.
     *
     * @param  int       $projectID
     * @param  array     $accounts
     * @param  array     $oldJoin
     * @access protected
     * @return void
     */
    protected function updateMemberView(int $projectID, array $accounts, array $oldJoin): void
    {
        /* Only changed account update userview. */
        $oldAccounts     = array_keys($oldJoin);
        $removedAccounts = array_diff($oldAccounts, $accounts);
        $addedAccounts   = array_diff($accounts, $oldAccounts);
        $changedAccounts = array_merge($removedAccounts, $addedAccounts);
        $changedAccounts = array_unique($changedAccounts);

        $childSprints = $this->dao->select('id')->from(TABLE_PROJECT)
            ->where('project')->eq($projectID)
            ->andWhere('type')->in('stage,sprint,kanban')
            ->andWhere('deleted')->eq('0')
            ->fetchPairs();

        $linkedProducts = $this->dao->select("t2.id")->from(TABLE_PROJECTPRODUCT)->alias('t1')
            ->leftJoin(TABLE_PRODUCT)->alias('t2')->on('t1.product = t2.id')
            ->where('t2.deleted')->eq(0)
            ->andWhere('t1.project')->eq($projectID)
            ->andWhere('t2.vision')->eq($this->config->vision)
            ->fetchPairs();

        $this->loadModel('user')->updateUserView(array($projectID), 'project', $changedAccounts);
        if(!empty($childSprints))   $this->user->updateUserView($childSprints, 'sprint', $changedAccounts);
        if(!empty($linkedProducts)) $this->user->updateUserView(array_keys($linkedProducts), 'product', $changedAccounts);

        if(empty($addedAccounts) && empty($removedAccounts)) return;

        /* Log history. */
        $actionID = $this->loadModel('action')->create('project', $projectID, 'ManagedTeam');

        $users              = $this->loadModel('user')->getPairs('noletter');
        $addedAccountList   = array_map(function($account) use ($users) { return zget($users, $account); }, $addedAccounts);
        $removedAccountList = array_map(function($account) use ($users) { return zget($users, $account); }, $removedAccounts);

        if(!empty($addedAccountList)) $changes[] = array('field' => 'addDiff', 'old' => '', 'new' => '', 'diff' => join(',', $addedAccountList));
        if(!empty($removedAccountList)) $changes[] = array('field' => 'removeDiff', 'old' => '', 'new' => '', 'diff' => join(',', $removedAccountList));
        if(!empty($changes)) $this->action->logHistory($actionID, $changes);

        /* Remove execution members. */
        if($this->post->removeExecution == 'yes' and !empty($childSprints) and !empty($removedAccountList))
        {
            $childTeams = $this->dao->select('root,account')->from(TABLE_TEAM)
                ->where('root')->in($childSprints)
                ->andWhere('type')->eq('execution')
                ->andWhere('account')->in($removedAccounts)
                ->fetchGroup('root', 'account');

            $this->dao->delete()->from(TABLE_TEAM)
                ->where('root')->in($childSprints)
                ->andWhere('type')->eq('execution')
                ->andWhere('account')->in($removedAccounts)
                ->exec();

            foreach($childTeams as $sprintID => $childTeam)
            {
                $childAccounts      = array_keys($childTeam);
                $removedAccountList = array_intersect($childAccounts, $removedAccounts);
                if(empty($removedAccountList)) continue;

                $removedAccountList = array_map(function($account) use ($users) { return zget($users, $account); }, $removedAccountList);

                $changes = array(array('field' => 'removeDiff', 'old' => '', 'new' => '', 'diff' => join(',', $removedAccountList)));

                $actionID = $this->action->create('execution', $sprintID, 'syncProjectTeam');
                $this->action->logHistory($actionID, $changes);
            }
        }
    }

    /**
     * 获取项目的详情，包含project表的所有内容。
     * Get project details, including all contents of the project.
     *
     * @param  int          $projectID
     * @param  string       $type
     * @access protected
     * @return object|false
     */
    protected function fetchProjectInfo(int $projectID, string $type = ''): object|false
    {
        $project = $this->dao->select('*')
            ->from(TABLE_PROJECT)
            ->where('id')->eq($projectID)
            ->beginIF(!empty($type))->andWhere('`type`')->in($type)->fi()
            ->fetch();

        /* Filter the date is empty or 1970. */
        if($project && helper::isZeroDate($project->end)) $project->end = '';
        return $project;
    }


    /**
     * 创建项目后，创建默认的项目主库。
     * Create doclib after create a project.
     *
     * @param  int       $projectID
     * @param  object    $project
     * @param  object    $program
     * @access protected
     * @return bool
     */
    protected function createDocLib(int $projectID, object $project, object $program): bool
    {
        /* Create doc lib. */
        $this->app->loadLang('doc');
        $authorizedUsers = array();

        if($project->parent && $project->acl == 'program')
        {
            $stakeHolders    = $this->loadModel('stakeholder')->getStakeHolderPairs($project->parent);
            $authorizedUsers = array_keys($stakeHolders);

            foreach(explode(',', $project->whitelist) as $user)
            {
                if(empty($user)) continue;
                $authorizedUsers[$user] = $user;
            }

            $authorizedUsers[$project->PM]       = $project->PM;
            $authorizedUsers[$project->openedBy] = $project->openedBy;
            $authorizedUsers[$program->PM]       = $program->PM;
            $authorizedUsers[$program->openedBy] = $program->openedBy;
        }

        $lib = new stdclass();
        $lib->project   = $projectID;
        $lib->name      = $this->lang->doclib->main['project'];
        $lib->type      = 'project';
        $lib->main      = '1';
        $lib->acl       = 'default';
        $lib->users     = ',' . implode(',', array_filter($authorizedUsers)) . ',';
        $lib->vision    = zget($project, 'vision', 'rnd');
        $lib->addedBy   = $this->app->user->account;
        $lib->addedDate = helper::now();
        $this->dao->insert(TABLE_DOCLIB)->data($lib)->exec();

        return !dao::isError();
    }

    /**
     * 创建项目时，如果直接输入了产品名，则创建产品并与项目关联。
     * Create doclib after create a project.
     *
     * @param  int        $projectID
     * @param  object     $project
     * @param  object     $postData
     * @param  object     $program
     * @access protected
     * @return bool
     */
    protected function createProduct(int $projectID, object $project, object $postData, object $program): bool
    {
        /* If parent not empty, link products or create products. */
        $product = new stdclass();
        $product->name           = $project->hasProduct && !empty($postData->rawdata->productName) ? $postData->rawdata->productName : zget($project, 'name', '');
        $product->shadow         = zget($project, 'vision', 'rnd') == 'rnd' ? (int)empty($project->hasProduct) : 1;
        $product->bind           = $postData->rawdata->parent ? 0 : 1;
        $product->program        = $project->parent ? current(array_filter(explode(',', zget($program, 'path', '')))) : 0;
        $product->acl            = $project->acl == 'open' ? 'open' : 'private';
        $product->PO             = $project->PM;
        $product->QD             = '';
        $product->RD             = '';
        $product->whitelist      = '';
        $product->createdBy      = $this->app->user->account;
        $product->createdDate    = helper::now();
        $product->status         = 'normal';
        $product->line           = 0;
        $product->desc           = '';
        $product->createdVersion = $this->config->version;
        $product->vision         = zget($project, 'vision', 'rnd');

        if($this->config->edition != 'open') $product->workflowGroup = $this->dao->select('id')->from(TABLE_WORKFLOWGROUP)->where('code')->eq('productproject')->fetch('id');

        $this->loadModel('product');
        $this->dao->insert(TABLE_PRODUCT)->data($product)
            ->check('name', 'notempty')
            ->checkIF(!empty($product->name), 'name', 'unique', "`program` = {$product->program} and `deleted` = '0'")
            ->exec();
        if(dao::isError()) return false;

        $productID = $this->dao->lastInsertId();

        /* Update whitelist and user view. */
        if(!$project->hasProduct) $this->loadModel('personnel')->updateWhitelist(explode(',', $project->whitelist), 'product', $productID);
        $this->loadModel('action')->create('product', $productID, 'opened');
        $this->dao->update(TABLE_PRODUCT)->set('`order`')->eq($productID * 5)->where('id')->eq($productID)->exec();
        if($product->acl != 'open') $this->loadModel('user')->updateUserView(array($productID), 'product');

        $productSettingList = isset($this->config->global->productSettingList) ? json_decode($this->config->global->productSettingList, true) : array();
        if($this->config->edition != 'open' && $productSettingList)
        {
            $productSettingList[] = $productID;
            $this->loadModel('setting')->setItem('system.common.global.productSettingList', json_encode($productSettingList));
        }

        /* Link product. */
        $projectProduct = new stdclass();
        $projectProduct->project = $projectID;
        $projectProduct->product = $productID;
        $projectProduct->branch  = 0;
        $projectProduct->plan    = 0;
        $this->dao->insert(TABLE_PROJECTPRODUCT)->data($projectProduct)->exec();
        if(dao::isError()) return false;

        /* Create doc lib. */
        if($project->hasProduct) $this->createProductDocLib($productID);

        /* Create system with the same name. */
        $this->product->createSystem($productID, $product->name);

        return !dao::isError();
    }

    /**
     * 创建产品后，创建默认的产品主库。
     * Create doclib after create a product.
     *
     * @param  int       $productID
     * @access protected
     * @return bool
     */
    public function createProductDocLib(int $productID): bool
    {
        $this->app->loadLang('doc');
        $lib = new stdclass();
        $lib->product   = $productID;
        $lib->name      = $this->lang->doclib->main['product'];
        $lib->type      = 'product';
        $lib->main      = '1';
        $lib->acl       = 'default';
        $lib->addedBy   = $this->app->user->account;
        $lib->addedDate = helper::now();
        $this->dao->insert(TABLE_DOCLIB)->data($lib)->exec();

        return !dao::isError();
    }

    /**
     * 获取创建项目时选择的产品数量。
     * Get products count from post.
     *
     * @param  object    $project
     * @param  object    $rawdata
     * @access protected
     * @return int
     */
    protected function getLinkedProductsCount(object $project, object $rawdata): int
    {
        if(!isset($project) || !empty($project->newProject)) return 0;

        $linkedProductsCount = 0;
        if($project->hasProduct && isset($rawdata->products))
        {
            foreach($rawdata->products as $product)
            {
                if(empty($product)) continue;

                $linkedProductsCount ++;
            }
        }

        return $linkedProductsCount;
    }

    /**
     * 创建项目后，将项目创建者加到项目管理员分组。
     * Create project admin after create a project.
     *
     * @param  int       $projectID
     * @access protected
     * @return bool
     */
    protected function addProjectAdmin(int $projectID): bool
    {
        $projectAdmin = $this->dao->select('*')->from(TABLE_PROJECTADMIN)->where('account')->eq($this->app->user->account)->fetch();

        if(!empty($projectAdmin) && $projectAdmin->projects != 'all')
        {
            $newProject = $projectAdmin->projects . ",$projectID";
            $this->dao->update(TABLE_PROJECTADMIN)->set('projects')->eq($newProject)->where('account')->eq($projectAdmin->account)->andWhere('`group`')->eq($projectAdmin->group)->exec();
        }
        else
        {
            $maxGroupID = $this->dao->select('max(`group`) as `maxGroupID`')->from(TABLE_PROJECTADMIN)->fetch('maxGroupID');

            $projectAdmin = new stdclass();
            $projectAdmin->account  = $this->app->user->account;
            $projectAdmin->group    = (int)$maxGroupID + 1;
            $projectAdmin->projects = $projectID;
            $this->dao->replace(TABLE_PROJECTADMIN)->data($projectAdmin)->exec();
        }

        return !dao::isError();
    }

    /**
     * 生成project模块的项目下拉框跳转链接.
     * Build project link in project page.
     *
     * @param  string $method
     * @access protected
     * @return string
     */
    protected function buildLinkForProject(string $method) :string
    {
        if($method == 'execution')
            return helper::createLink($module, $method, "status=all&projectID=%s");

        if($method == 'managePriv')
            return helper::createLink($module, 'group', "projectID=%s");

        if($method == 'showerrornone')
            return helper::createLink('projectstory', 'story', "projectID=%s");

        $methods = ',bug,testcase,testtask,testreport,build,dynamic,view,manageproducts,team,managemembers,whitelist,addwhitelist,group,';
        if(strpos($methods, ',' . $method . ',') !== false)
            return helper::createLink($module, $method, "projectID=%s");
    }

    /**
     * 生成bug模块的项目下拉框跳转链接.
     * Build project link in bug page.
     *
     * @param  string $method
     * @access protected
     * @return string
     */
    protected function buildLinkForBug(string $method) :string
    {
        if($method == 'create')
            return helper::createLink($module, $method, "productID=0&branch=0&extras=projectID=%s");

        if($method == 'edit')
            return helper::createLink('project', 'bug', "projectID=%s");
    }

    /**
     * 生成story模块的项目下拉框跳转链接.
     * Build project link in story page.
     *
     * @param  string $method
     * @access protected
     * @return string
     */
    protected function buildLinkForStory(string $method) :string
    {
        if($method == 'change' || $method == 'create')
            return helper::createLink('projectstory', 'story', "projectID=%s");
        if($method == 'zerocase')
            return helper::createLink('project', 'testcase', "projectID=%s");
    }

    /**
     * 构造批量更新项目的数据。
     * Build bathc update project data.
     *
     * @param  array  $data
     * @param  array  $oldProjects
     * @access public
     * @return array
     */
    public function buildBatchUpdateProjects(array $data, array $oldProjects): array
    {
        if(empty($data)) return array();

        $extendFields = $this->getFlowExtendFields();

        $projects = array();
        foreach($data as $projectID => $project)
        {
            $projectID = (int)$projectID;

            $projects[$projectID] = new stdClass();
            $projects[$projectID]->id             = $projectID;
            $projects[$projectID]->name           = $project->name;
            $projects[$projectID]->model          = $oldProjects[$projectID]->model;
            $projects[$projectID]->PM             = $project->PM;
            $projects[$projectID]->begin          = $project->begin;
            $projects[$projectID]->end            = $project->end == $this->lang->project->longTime ? LONG_TIME : $project->end;
            $projects[$projectID]->acl            = $project->acl;
            $projects[$projectID]->days           = $project->days;
            $projects[$projectID]->lastEditedBy   = $this->app->user->account;
            $projects[$projectID]->lastEditedDate = helper::now();

            if(isset($project->parent)) $projects[$projectID]->parent = $project->parent;
            if(isset($project->code))   $projects[$projectID]->code   = $project->code;
            if($project->end == $this->lang->project->longTime) $projects[$projectID]->days = 0;
            if(isset($projects[$projectID]->schedule)) $projects[$projectID]->schedule = $project->schedule;

            foreach($extendFields as $extendField)
            {
                $projects[$projectID]->{$extendField->field} = $project->{$extendField->field};
                if(is_array($projects[$projectID]->{$extendField->field})) $projects[$projectID]->{$extendField->field} = implode(',', $projects[$projectID]->{$extendField->field});

                $projects[$projectID]->{$extendField->field} = htmlSpecialString($projects[$projectID]->{$extendField->field});
            }
        }

        return $projects;
    }

    /**
     * 删除项目团队成员。
     * Delete project team member.
     *
     * @param  array|int $projectIdList
     * @param  string    $type
     * @param  string    $account
     * @param  string    $realname
     * @param  array     $changes
     * @access protected
     * @return bool
     */
    protected function unlinkTeamMember(int|array $projectIdList, string $type, string $account, string $realname, array $changes): bool
    {
        $accountProjects =  $this->dao->select('root')->from(TABLE_TEAM)
            ->where('root')->in($projectIdList)
            ->andWhere('type')->eq($type)
            ->andWhere('account')->eq($account)
            ->fetchPairs();

        $this->dao->delete()->from(TABLE_TEAM)
            ->where('root')->in($projectIdList)
            ->andWhere('type')->eq($type)
            ->andWhere('account')->eq($account)
            ->exec();

        $this->loadModel('action');
        foreach($accountProjects as $projectID)
        {
            $actionID = $this->action->create($type, $projectID, $type == 'project' ? 'managedTeam' : 'syncProjectTeam');
            $this->action->logHistory($actionID, $changes);
        }
        return !dao::isError();
    }

    /**
     * 对项目按照我的、其它的和关闭的进行分类。
     * Classify projects according to my, other and closed.
     *
     * @param  array     $projects
     * @access protected
     * @return array
     */
    protected function classifyProjects(array $projects): array
    {
        $classifiedProjects = array('myProjects' => array(), 'otherProjects' => array(), 'closedProjects' => array());
        foreach($projects as $project)
        {
            if(!str_contains('wait,doing,closed', $project->status)) continue;

            /* Convert predefined HTML entities to characters. */
            $project->name = htmlspecialchars_decode($project->name, ENT_QUOTES);

            $projectPath = explode(',', trim($project->path, ','));
            $topProgram  = !empty($project->parent) ? $projectPath[0] : $project->parent;

            if(!helper::hasFeature('program')) $topProgram = 0;

            if($project->PM == $this->app->user->account)
            {
                if($project->status != 'closed')
                {
                    $classifiedProjects['myProjects'][$topProgram][$project->status][] = $project;
                }
                else
                {
                    $classifiedProjects['closedProjects']['my'][$topProgram][$project->closedDate] = $project;
                }
            }
            else
            {
                if($project->status != 'closed')
                {
                    $classifiedProjects['otherProjects'][$topProgram][$project->status][] = $project;
                }
                else
                {
                    $classifiedProjects['closedProjects']['other'][$topProgram][$project->closedDate] = $project;
                }
            }
        }

        return $classifiedProjects;
    }

    /**
     * 对groups列表进行排序和缩减。
     * Sort and reduce projects.
     *
     * @param  array     $projectsStats
     * @param  int       $retainNum
     * @access protected
     * @return array
     */
    protected function sortAndReduceClosedProjects(array $projectsStats, int $retainNum = 2): array
    {
        $sortedAndReducedProjects = array('my' => $projectsStats['myProjects'], 'other' => $projectsStats['otherProjects']);
        $closedProjects           = $projectsStats['closedProjects'];
        foreach($closedProjects as $group => $groupedProjects)
        {
            foreach($groupedProjects as $topProgram => $projects)
            {
                krsort($projects);
                if($retainNum > 0)
                {
                    $sortedAndReducedProjects[$group][$topProgram]['closed'] = array_slice($projects, 0, $retainNum);
                }
            }
        }

        return $sortedAndReducedProjects;
    }

    /**
     * 根据项目集ID查询所有项目集的层级。
     * Get all program level of a program.
     *
     * @param  int       $program
     * @param  string    $path
     * @param  int       $grade
     * @access protected
     * @return string
     */
    protected function getParentProgram(string $path, int $grade): string
    {
        $programList = $this->dao->select('id,name')->from(TABLE_PROGRAM)
            ->where('id')->in(trim($path, ','))
            ->andWhere('grade')->lt($grade)
            ->orderBy('grade asc')
            ->fetchPairs();

        return implode('/', $programList);
    }

    /**
     * 根据状态和和我参与的查询项目列表。
     * Get project list by status and with my participation.
     *
     * @param  string    $status
     * @param  string    $orderBy
     * @param  bool      $involved
     * @param  object    $pager
     * @access protected
     * @return array
     */
    protected function fetchProjectList(string $status, string $orderBy, bool $involved, object|null $pager): array
    {
        $query = '';
        if($status == 'bysearch' && $this->session->projectQuery !== false) $query = $this->session->projectQuery;
        $query = str_replace('`id`','t1.id', $query);

        return $this->dao->select('DISTINCT t1.*')->from(TABLE_PROJECT)->alias('t1')
            ->leftJoin(TABLE_TEAM)->alias('t2')->on('t1.id=t2.root')
            ->leftJoin(TABLE_STAKEHOLDER)->alias('t3')->on('t1.id=t3.`objectID`')
            ->where('t1.deleted')->eq('0')
            ->andWhere('t1.vision')->eq($this->config->vision)
            ->andWhere('t1.type')->eq('project')
            ->beginIF(!in_array($status, array('all', 'undone', 'review', 'unclosed', 'delayed', 'bysearch'), true))->andWhere('t1.status')->eq($status)->fi()
            ->beginIF(in_array($status, array('undone', 'unclosed')))->andWhere('t1.status')->in('wait,doing')->fi()
            ->beginIF($status == 'delayed')->andWhere('t1.status')->notIn('done,closed,suspend')->andWhere('t1.end')->lt(helper::today())->fi()
            ->beginIF($status == 'review')
            ->andWhere("FIND_IN_SET('{$this->app->user->account}', t1.reviewers)")
            ->andWhere('t1.`reviewStatus`')->eq('doing')
            ->fi()
            ->beginIF($status == 'reviewedby')
            ->andWhere("FIND_IN_SET('{$this->app->user->account}', t1.`reviewedBy`)")
            ->fi()
            ->beginIF($this->cookie->involved || $involved)
            ->andWhere('t2.type')->eq('project')
            ->andWhere('t1.`openedBy`', true)->eq($this->app->user->account)
            ->orWhere('t1.`PM`')->eq($this->app->user->account)
            ->orWhere('t2.account')->eq($this->app->user->account)
            ->orWhere('(t3.user')->eq($this->app->user->account)
            ->andWhere('t3.deleted')->eq(0)
            ->markRight(1)
            ->orWhere("CONCAT(',', t1.whitelist, ',')")->like("%,{$this->app->user->account},%")
            ->markRight(1)
            ->fi()
            ->beginIF($status == 'bysearch' && $query)->andWhere($query)->fi()
            ->orderBy($orderBy)
            ->page($pager, 't1.id')
            ->fetchAll('id');
    }

    /**
     * 通过条件查询和数量限制查询项目列表。
     * Get project list by query and with limit.
     *
     * @param  string     $status
     * @param  int        $projectID
     * @param  string     $orderBy
     * @param  int        $limit
     * @param  string     $excludedModel
     * @access protected
     * @return array
     */
    protected function fetchProjectListByQuery(string $status = 'all', int $projectID = 0, string $orderBy = 'order_asc', int $limit = 0, string $excludedModel = ''): array
    {
        return $this->dao->select('*')->from(TABLE_PROJECT)
            ->where('type')->eq('project')
            ->andWhere('vision')->eq($this->config->vision)
            ->andWhere('deleted')->eq(0)
            ->beginIF($projectID)->andWhere('`hasProduct`')->eq('1')->fi()
            ->beginIF($projectID)->andWhere('multiple')->eq('1')->fi()
            ->beginIF($excludedModel)->andWhere('model')->ne($excludedModel)->fi()
            ->beginIF(!$this->app->user->admin)->andWhere('id')->in($this->app->user->view->projects)->fi()
            ->beginIF($status == 'undone')->andWhere('status')->notIN('done,closed')->fi()
            ->beginIF($status == 'unclosed')->andWhere('status')->ne('closed')->fi()
            ->beginIF($status && !in_array($status, array('all', 'undone', 'unclosed', 'involved')))->andWhere('status')->eq($status)->fi()
            ->beginIF($status == 'involved')
            ->andWhere('`openedBy`', true)->eq($this->app->user->account)
            ->orWhere('PM')->eq($this->app->user->account)
            ->orWhere("CONCAT(',', whitelist, ',')")->like("%,{$this->app->user->account},%")
            ->markRight(1)
            ->fi()
            ->beginIF($projectID)->orWhere('id')->eq($projectID)->fi()
            ->orderBy($orderBy)
            ->beginIF($limit)->limit($limit)->fi()
            ->fetchAll('id');
    }

    /**
     * 根据项目ID列表查询团队成员数量。
     * Get project team member count by project id list.
     *
     * @param  array     $projectIdList
     * @access protected
     * @return array
     */
    protected function fetchMemberCountByIdList(array $projectIdList): array
    {
        return $this->dao->select('t1.root, count(t1.id) as count')->from(TABLE_TEAM)->alias('t1')
            ->leftJoin(TABLE_USER)->alias('t2')->on('t1.account=t2.account')
            ->where('t1.root')->in($projectIdList)
            ->andWhere('t2.deleted')->eq(0)
            ->groupBy('t1.root')
            ->fetchPairs();
    }

    /**
     * 根据项目ID列表查询任务的总预计工时。
     * Get task all estimate by project id list.
     *
     * @param  array     $projectIdList
     * @param  string    $fields
     * @access protected
     * @return array
     */
    protected function fetchTaskEstimateByIdList(array $projectIdList, string $fields = 'estimate'): array
    {
        $fields       = explode(',', $fields);
        $selectFields = 't2.project';
        foreach($fields as $field) $selectFields .= ", ROUND(SUM(t1.{$field}), 1) AS {$field}";

        return $this->dao->select($selectFields)->from(TABLE_TASK)->alias('t1')
            ->leftJoin(TABLE_PROJECT)->alias('t2')->on('t1.execution = t2.id')
            ->where('t1.`isParent`')->eq(0)
            ->andWhere('t2.project')->in($projectIdList)
            ->andWhere('t1.deleted')->eq(0)
            ->andWhere('t2.deleted')->eq(0)
            ->groupBy('t2.project')
            ->fetchAll('project');
    }

    /**
     * 通过项目ID列表查询需求的数量。
     * Get the number of stories associated with the project.
     *
     * @param  array     $projectIdList
     * @access protected
     * @return array
     */
    protected function getTotalStoriesByProject(array $projectIdList): array
    {
        return $this->dao->select("t1.project, count(t2.id) as `allStories`, count(if(t2.status = 'active' or t2.status = 'changing', 1, null)) as `leftStories`, count(if(t2.status = 'closed' and t2.`closedReason` = 'done', 1, null)) as `doneStories`")->from(TABLE_PROJECTSTORY)->alias('t1')
            ->leftJoin(TABLE_STORY)->alias('t2')->on('t1.story=t2.id')
            ->where('t1.project')->in($projectIdList)
            ->andWhere('deleted')->eq('0')
            ->groupBy('project')
            ->fetchAll('project');
    }

    /**
     * 删除团队成员。
     * Delete Members.
     *
     * @param  int       $projectID
     * @param  string    $openedBy
     * @param  array     $deleteMembers
     * @access protected
     * @return bool
     */
    protected function deleteMembers(int $projectID, string $openedBy, array $deleteMembers): bool
    {
        $this->dao->delete()->from(TABLE_TEAM)
            ->where('root')->eq($projectID)
            ->andWhere('type')->eq('project')
            ->andWhere('account')->in($deleteMembers)
            ->andWhere('account')->ne($openedBy)
            ->exec();

        return !dao::isError();
    }

    /**
     * 通过项目ID获取任务数量统计。
     * Get the number of tasks associated with the project.
     *
     * @param  array     $projectIdList
     * @access protected
     * @return array
     */
    protected function getTotalTaskByProject(array $projectIdList): array
    {
        $executionIdList = $this->dao->select('id')->from(TABLE_EXECUTION)->where('project')->in($projectIdList)->andWhere('deleted')->eq(0)->fetchPairs();
        return $this->dao->select("project, count(id) as `allTasks`, count(if(status = 'wait', 1, null)) as `waitTasks`, count(if(status = 'doing', 1, null)) as `doingTasks`, count(if(status = 'done', 1, null)) as `doneTasks`, count(if(status = 'wait' or status = 'pause' or status = 'cancel', 1, null)) as `leftTasks`, count(if(status = 'done' or status = 'closed', 1, null)) as `litedoneTasks`")->from(TABLE_TASK)
            ->where('execution')->in($executionIdList)
            ->andWhere('deleted')->eq(0)
            ->groupBy('project')
            ->fetchAll('project');
    }

    /**
     * 返回请求被拒绝的跳转信息。
     * return accessDenied response.
     *
     * @access protected
     * @return string
     */
    protected function accessDenied(): string
    {
        $this->session->set('project', '0');
        return $this->app->control->sendError($this->lang->project->accessDenied, helper::createLink('project', 'browse'));
    }

    /**
     * 修改无迭代项目下执行的状态。
     * Modify the execution status when changing the status of no execution project.
     *
     * @param  int             $projectID
     * @param  string          $action
     * @access protected
     * @return array|false|int
     */
    protected function changeExecutionStatus(int $projectID, string $action): array|false|int
    {
        if(!in_array($action, array('start', 'suspend', 'activate', 'close'))) return false;

        $executionID = $this->dao->select('id')->from(TABLE_EXECUTION)->where('project')->eq($projectID)->andWhere('multiple')->eq('0')->fetch('id');
        if(!$executionID) return false;

        $project = $this->dao->select('*')->from(TABLE_PROJECT)->where('id')->eq($projectID)->fetch();

        $postData = new stdclass();
        $postData->uid            = '';
        $postData->comment        = '';
        $postData->status         = $project->status;
        $postData->begin          = $project->begin;
        $postData->end            = $project->end;
        $postData->realEnd        = null;
        $postData->closedBy       = '';
        $postData->closedDate     = null;
        $postData->lastEditedBy   = $project->lastEditedBy;
        $postData->lastEditedDate = $project->lastEditedDate;
        if($action == 'start')   $postData->realBegan     = $project->realBegan;
        if($action == 'suspend') $postData->suspendedDate = $project->suspendedDate;
        if($action == 'close')
        {
            $postData->realEnd    = $project->realEnd;
            $postData->closedBy   = $project->closedBy;
            $postData->closedDate = $project->closedDate;
        }
        return $this->loadModel('execution')->$action($executionID, $postData);
    }

    /**
     * 通过项目ID获取Bug数量统计。
     * Get the number of bugs associated with the project.
     *
     * @param  array     $projectIdList
     * @access protected
     * @return array
     */
    protected function getTotalBugByProject(array $projectIdList): array
    {
        return $this->dao->select("project, count(id) AS `allBugs`, count(if(status = 'active', 1, null)) AS `leftBugs`, count(if(status = 'resolved', 1, null)) AS `doneBugs`")->from(TABLE_BUG)
            ->where('project')->in($projectIdList)
            ->andWhere('deleted')->eq(0)
            ->groupBy('project')
            ->fetchAll('project');
    }

    /**
     * 根据项目模式设置菜单。
     * Set menu by project model.
     *
     * @param  string    $projectModel
     * @access protected
     * @return bool
     */
    protected function setMenuByModel(string $projectModel): bool
    {
        global $lang, $config, $app;
        $model = 'scrum';
        if(in_array($projectModel, $this->config->project->waterfallList))
        {
            $model = 'waterfall';
            $lang->project->createExecution = str_replace($lang->executionCommon, $lang->project->stage, $lang->project->createExecution);
            $lang->project->lastIteration   = str_replace($lang->executionCommon, $lang->project->stage, $lang->project->lastIteration);

            $this->loadModel('execution');
            $executionCommonLang   = $lang->executionCommon;
            $lang->executionCommon = $lang->project->stage;

            include $this->app->getModulePath('', 'execution') . 'lang/' . $this->app->getClientLang() . '.php';

            $lang->execution->typeList['sprint'] = $executionCommonLang;
        }
        elseif($projectModel == 'kanban')
        {
            $model = 'kanbanProject';
            $lang->executionCommon = $lang->project->kanban;
        }

        if($app->rawModule == 'project' && $app->rawMethod == 'executionreport' && isset($lang->{$model}->menu->execution))
        {
            $subModules = zget($lang->{$model}->menu->execution, 'subModule', '');
            if(!str_contains(",{$subModules},", ',project,')) $lang->{$model}->menu->execution['subModule'] = trim("{$subModules},project", ',');
        }

        if(isset($lang->$model))
        {
            $key = 'project-' . $model;
            if(isset($config->customMenu->$key))
            {
                $lang->{$model}->menuOrder   = array();
                $lang->{$model}->dividerMenu = '';

                $items    = json_decode($config->customMenu->$key);
                $prevItem = '';
                foreach($items as $item)
                {
                    $lang->{$model}->menuOrder[$item->order] = $item->name;
                    if($prevItem == 'divider') $lang->{$model}->dividerMenu .= $item->name . ',';
                    $prevItem = $item->name;
                }

                if($lang->{$model}->dividerMenu) $lang->{$model}->dividerMenu = ',' . trim($lang->{$model}->dividerMenu, ',') . ',';
            }

            if($this->config->inCompose)
            {
                $repoServers = $this->loadModel('pipeline')->getPairs($this->config->pipeline->checkRepoServers);
                if(empty($repoServers)) unset($lang->{$model}->menu->devops);
            }

            $lang->project->menu        = $lang->{$model}->menu;
            $lang->project->menuOrder   = $lang->{$model}->menuOrder;
            $lang->project->dividerMenu = $lang->{$model}->dividerMenu;
        }

        return true;
    }

    /**
     * 根据是否产品型项目设置菜单。
     * Set menu by whether product project.
     *
     * @param  int       $projectID
     * @param  int       $hasProduct
     * @param  string    $model
     * @access protected
     * @return bool
     */
    protected function setMenuByProduct(int $projectID, int $hasProduct, string $model): bool
    {
        global $lang;
        if($hasProduct)
        {
            unset($lang->project->menu->projectplan);
            unset($lang->project->menu->settings['subMenu']->module);
        }

        $projectProduct = (int)$this->dao->select('product')->from(TABLE_PROJECTPRODUCT)->where('project')->eq($projectID)->fetch('product');
        if(isset($lang->project->menu->settings['subMenu']->module['link'])) $lang->project->menu->settings['subMenu']->module['link'] = sprintf($lang->project->menu->settings['subMenu']->module['link'], $projectProduct);

        if(!$hasProduct && in_array($model, $this->config->project->scrumList) && isset($lang->project->menu->projectplan)) $lang->project->menu->projectplan['link'] = sprintf($lang->project->menu->projectplan['link'], $projectProduct);

        if(!$hasProduct) unset($lang->project->menu->settings['subMenu']->products);
        if(!in_array($model, $this->config->project->scrumList)) unset($lang->project->menu->projectplan);
        return true;
    }

    /**
     * 根据访问模块的导航组设置菜单。
     * Set menu lang for module.
     *
     * @param  string     $navGroup
     * @param  int        $executionID
     * @param  object     $project
     * @access protected
     * @return bool
     */
    protected function setNavGroupMenu(string $navGroup, int $executionID, object $project): bool
    {
        global $lang;
        foreach($lang->$navGroup->menu as $label => $menu)
        {
            $objectID = 0;
            if(strpos($this->config->project->multiple['project'], ",{$label},") !== false) $objectID = $project->id;
            if(strpos($this->config->project->multiple['execution'], ",{$label},") !== false)
            {
                $objectID = $executionID;
                $lang->$navGroup->menu->{$label}['subModule'] = 'project';
            }

            $lang->$navGroup->menu->$label = commonModel::setMenuVarsEx($menu, $objectID);
            if(isset($menu['subMenu']))
            {
                foreach($menu['subMenu'] as $key1 => $subMenu) $lang->$navGroup->menu->{$label}['subMenu']->$key1 = common::setMenuVarsEx($subMenu, $objectID);
            }

            if(!isset($menu['dropMenu'])) continue;
            foreach($menu['dropMenu'] as $key2 => $dropMenu)
            {
                if(strpos($this->config->project->multiple['project'], ",{$label},") !== false) $objectID = $project->id;
                if(strpos($this->config->project->multiple['execution'], ",{$key2},") !== false)
                {
                    $objectID = $executionID;
                    $lang->$navGroup->menu->{$label}['subModule'] = 'project';
                }
                $lang->$navGroup->menu->{$label}['dropMenu']->$key2 = common::setMenuVarsEx($dropMenu, $objectID);

                if(!isset($dropMenu['subMenu'])) continue;
                foreach($dropMenu['subMenu'] as $key3 => $subMenu) $lang->$navGroup->menu->{$label}['dropMenu']->$key3 = common::setMenuVarsEx($subMenu, $objectID);
            }
        }

        return true;
    }

    /**
     * 创建里程碑报告。
     *
     * @param  int       $projectID
     * @access protected
     * @return bool
     */
    protected function createMilestoneReport(int $projectID): bool
    {
        $reportID = $this->dao->select('id')->from(TABLE_DOC)->where('project')->eq($projectID)->andWhere('`reportModule`')->eq('milestone')->andWhere('type')->eq('projectReport')->fetch('id');
        if(!empty($reportID)) return true;

        $report = new stdclass();
        $report->title        = $this->lang->project->milestoneReport;
        $report->project      = $projectID;
        $report->reportModule = 'milestone';
        $report->templateType = 'projectReport';
        $report->addedBy      = 'system';
        $report->addedDate    = helper::now();
        $this->dao->insert(TABLE_DOC)->data($report)->exec();

        return !dao::isError();
    }

    #region
    # 入参：date（Y-m-d）、days（>=0）、direction（forward|backward）、unit（natural|workday）、project、execution（取 schedule；任务用所属执行，执行自身用自己的 schedule，空则用项目 schedule）
    # 权限：无（内部方法）
    # 参照：project::getWorkingDays、project::computeSchedule（workDays 1=周六上班 2=周日上班）
    #
    # 处理流程（伪代码）：
    #   if(days==0 或零日期) return date;
    #   if(unit==natural) return date ± days 个自然日;
    #   schedule = execution.schedule 非空 ? execution : project; 再叠加 holiday 的休息日/补班
    #   节假日和补班按已加载区间复用；propose 会先按全部选中日期预加载一次
    #   按 direction 逐日走动，只数工作日，走满 days 后返回该日
    #
    # 边界：目标日落在休息日时继续走到下一个工作日（提前则向前）。days=0 原样返回。
    # 前端：无（纯后端）
    #endregion
    /**
     * 按自然日或工作日平移一个日期。
     * Shift a date by natural days or working days.
     *
     * @param  string $date
     * @param  int    $days
     * @param  string $direction
     * @param  string $unit
     * @param  object $project
     * @param  object $execution
     * @access protected
     * @return string
     */
    protected function shiftDate(string $date, int $days, string $direction, string $unit, object $project, object $execution): string
    {
        if($days <= 0 || helper::isZeroDate($date)) return helper::isZeroDate($date) ? '0000-00-00' : substr($date, 0, 10);

        $date = substr($date, 0, 10);
        $step = $direction === 'forward' ? -1 : 1;
        if($unit !== 'workday')
        {
            $sign = $step > 0 ? '+' : '-';
            return date('Y-m-d', strtotime("{$date} {$sign}{$days} day"));
        }

        $scheduleRaw = '';
        if(!empty($execution->schedule))   $scheduleRaw = (string)$execution->schedule;
        elseif(!empty($project->schedule)) $scheduleRaw = (string)$project->schedule;

        $schedule = array();
        if($scheduleRaw !== '')
        {
            $decoded = json_decode(htmlspecialchars_decode($scheduleRaw), true);
            if(is_array($decoded)) $schedule = $decoded;
        }

        $useFlags     = array_key_exists('workDays', $schedule);
        $workDayFlags = array();
        if($useFlags)
        {
            foreach(explode(',', (string)$schedule['workDays']) as $flag)
            {
                if($flag === '1' || $flag === '2') $workDayFlags[$flag] = true;
            }
        }

        $span = max($days * 4 + 30, 60);
        $from = date('Y-m-d', strtotime($date . " -{$span} day"));
        $to   = date('Y-m-d', strtotime($date . " +{$span} day"));
        list($holidayMap, $workingMap) = $this->loadShiftHolidayMaps($from, $to);

        $cursor = $date;
        $moved  = 0;
        $guard  = 0;
        while($moved < $days && $guard < 3660)
        {
            $guard++;
            $cursor = date('Y-m-d', strtotime($cursor . ($step > 0 ? ' +1 day' : ' -1 day')));
            if($this->isPlanWorkday($cursor, $workDayFlags, $holidayMap, $workingMap, $useFlags)) $moved++;
        }
        return $cursor;
    }

    /**
     * 已加载的节假日区间。from/to 覆盖本次请求时直接复用。
     *
     * @var array
     */
    private array $shiftHolidayCache = array('from' => '', 'to' => '', 'holiday' => array(), 'working' => array());

    /**
     * 读取并缓存一段日期内的节假日和补班日。
     * Load holidays and extra working days for a date span, reusing a wider cached span.
     *
     * @param  string $from
     * @param  string $to
     * @access private
     * @return array
     */
    private function loadShiftHolidayMaps(string $from, string $to): array
    {
        $cache = $this->shiftHolidayCache;
        if($cache['from'] !== '' && $cache['from'] <= $from && $cache['to'] >= $to) return array($cache['holiday'], $cache['working']);

        if($cache['from'] !== '' && $cache['from'] < $from) $from = $cache['from'];
        if($cache['to'] !== '' && $cache['to'] > $to)       $to   = $cache['to'];

        $this->loadModel('holiday');
        $this->shiftHolidayCache = array(
            'from'    => $from,
            'to'      => $to,
            'holiday' => array_flip($this->holiday->getHolidays($from, $to)),
            'working' => array_flip($this->holiday->getWorkingDays($from, $to)),
        );
        return array($this->shiftHolidayCache['holiday'], $this->shiftHolidayCache['working']);
    }

    /**
     * 按全部选中日期预加载一次节假日和补班日。
     * Preload holidays once for every selected plan date.
     *
     * @param  array $executionList
     * @param  array $taskList
     * @param  array $executionIdList
     * @param  array $taskIdList
     * @param  int   $beginDays
     * @param  int   $endDays
     * @access private
     * @return void
     */
    private function preloadShiftHolidays(array $executionList, array $taskList, array $executionIdList, array $taskIdList, int $beginDays, int $endDays): void
    {
        $dates = array();
        foreach($executionIdList as $id)
        {
            if(!isset($executionList[$id])) continue;
            foreach(array($executionList[$id]->begin, $executionList[$id]->end) as $date)
            {
                $date = $this->normalizeShiftDate((string)$date);
                if(!helper::isZeroDate($date)) $dates[] = $date;
            }
        }
        foreach($taskIdList as $id)
        {
            if(!isset($taskList[$id])) continue;
            foreach(array($taskList[$id]->estStarted, $taskList[$id]->deadline) as $date)
            {
                $date = $this->normalizeShiftDate((string)$date);
                if(!helper::isZeroDate($date)) $dates[] = $date;
            }
        }
        if(!$dates) return;

        sort($dates);
        $span = max(max($beginDays, $endDays) * 4 + 30, 60);
        $from = date('Y-m-d', strtotime($dates[0] . " -{$span} day"));
        $to   = date('Y-m-d', strtotime($dates[count($dates) - 1] . " +{$span} day"));
        $this->loadShiftHolidayMaps($from, $to);
    }

    /**
     * 判断某一天是否按项目/执行日历工作。
     * Check whether a day is a working day for plan shifting.
     *
     * @param  string $date
     * @param  array  $workDayFlags
     * @param  array  $holidayMap
     * @param  array  $workingMap
     * @param  bool   $useFlags
     * @access private
     * @return bool
     */
    private function isPlanWorkday(string $date, array $workDayFlags, array $holidayMap, array $workingMap, bool $useFlags): bool
    {
        if(isset($workingMap[$date])) return true;
        if(isset($holidayMap[$date])) return false;

        $week = date('w', strtotime($date));
        if($useFlags)
        {
            if($week == '6') return isset($workDayFlags['1']);
            if($week == '0') return isset($workDayFlags['2']);
            return true;
        }

        $weekend = (string)zget($this->config->execution, 'weekend', '2');
        $restDay = (string)zget($this->config->execution, 'restDay', '0');
        if($weekend == '2' && ($week == '0' || $week == '6')) return false;
        if($weekend == '1' && $week == $restDay) return false;
        return true;
    }

    #region
    # 入参：日期字符串
    # 权限：无（内部方法）
    # 参照：batchShiftPlanDate 内 $norm
    # 处理流程（伪代码）：
    #   零日期返回 0000-00-00，否则取前 10 位。
    # 边界：空串按零日期处理。
    # 前端：无
    #endregion
    /**
     * 把计划日期规范成 Y-m-d。
     * Normalize a plan date to Y-m-d.
     *
     * @param  string $date
     * @access protected
     * @return string
     */
    protected function normalizeShiftDate(string $date): string
    {
        if(helper::isZeroDate($date)) return '0000-00-00';
        return substr((string)$date, 0, 10);
    }

    #region
    # 入参：begin、end、允许范围 min、max
    # 权限：无（内部方法）
    # 参照：batchShiftPlanDate 内 $outOf
    # 处理流程（伪代码）：
    #   非零 begin 早于 min，或非零 end 晚于 max，返回 true。
    # 边界：任一侧为零日期则该侧不比较。
    # 前端：无
    #endregion
    /**
     * 判断一段起止是否超出允许范围。
     * Check whether a date range falls outside the allowed range.
     *
     * @param  string $begin
     * @param  string $end
     * @param  string $min
     * @param  string $max
     * @access protected
     * @return bool
     */
    protected function isShiftDateOutOf(string $begin, string $end, string $min, string $max): bool
    {
        if(!helper::isZeroDate($begin) && !helper::isZeroDate($min) && $begin < $min) return true;
        if(!helper::isZeroDate($end) && !helper::isZeroDate($max) && $end > $max) return true;
        return false;
    }

    #region
    # 入参：left、right，均为 array{begin,end}
    # 权限：无（内部方法）
    # 参照：batchShiftPlanDate 内 $envelope
    # 处理流程（伪代码）：
    #   begin 取更早的非零日期，end 取更晚的非零日期。
    # 边界：一侧为零日期时采用另一侧。
    # 前端：无
    #endregion
    /**
     * 合并两段起止，得到能包住两者的范围。
     * Merge two date ranges into the enclosing range.
     *
     * @param  array $left
     * @param  array $right
     * @access protected
     * @return array
     */
    protected function envelopeShiftDate(array $left, array $right): array
    {
        $begin = $this->normalizeShiftDate($left['begin']);
        $end   = $this->normalizeShiftDate($left['end']);
        if(helper::isZeroDate($begin) || (!helper::isZeroDate($right['begin']) && $right['begin'] < $begin)) $begin = $right['begin'];
        if(helper::isZeroDate($end) || (!helper::isZeroDate($right['end']) && $right['end'] > $end))         $end   = $right['end'];
        return array('begin' => $begin, 'end' => $end);
    }

    #region
    # 入参：$state（propose 产出，按引用修改）；id；type 为 execution 或 task
    # 权限：无（内部方法）
    # 参照：batchShiftPlanDate 内 $execRange、$taskRange
    # 处理流程（伪代码）：
    #   已在 execProposed 或 taskProposed 中则用新日期，否则用库里的原日期。
    # 边界：id 不存在时返回两个零日期。
    # 前端：无
    #endregion
    /**
     * 取执行或任务当前参与计算的起止。
     * Get the current begin and end used while shifting.
     *
     * @param  array  $state
     * @param  string $type
     * @param  int    $id
     * @access protected
     * @return array
     */
    protected function shiftPlanRange(array $state, string $type, int $id): array
    {
        $empty = array('begin' => '0000-00-00', 'end' => '0000-00-00');
        if($type == 'task')
        {
            if(isset($state['taskProposed'][$id])) return $state['taskProposed'][$id];
            if(!isset($state['taskList'][$id])) return $empty;

            $task = $state['taskList'][$id];
            return array('begin' => $this->normalizeShiftDate($task->estStarted), 'end' => $this->normalizeShiftDate($task->deadline));
        }

        if(isset($state['execProposed'][$id])) return $state['execProposed'][$id];
        if(!isset($state['executionList'][$id])) return $empty;

        $exec = $state['executionList'][$id];
        return array('begin' => $this->normalizeShiftDate($exec->begin), 'end' => $this->normalizeShiftDate($exec->end));
    }

    #region
    # 入参：任务 id；taskList
    # 权限：无（内部方法）
    # 参照：batchShiftPlanDate 内 $taskDepth
    # 处理流程（伪代码）：
    #   沿 parent 向上数层，最多 20 层。
    # 边界：无父任务返回 0。
    # 前端：无
    #endregion
    /**
     * 计算任务在父子链上的深度。
     * Count how deep a task is in its parent chain.
     *
     * @param  int   $id
     * @param  array $taskList
     * @access protected
     * @return int
     */
    protected function shiftTaskDepth(int $id, array $taskList): int
    {
        $depth = 0;
        $guard = 0;
        while($guard < 20 && !empty($taskList[$id]->parent) && isset($taskList[$taskList[$id]->parent]))
        {
            $id = (int)$taskList[$id]->parent;
            $depth++;
            $guard++;
        }
        return $depth;
    }

    #region
    # 入参：projectID；executionIdList[]、taskIdList[]；beginDirection、beginDays、endDirection、endDays、unit
    # 权限：无（由 control 校验 project:batchChangePlanDate）
    # 参照：project::batchShiftPlanDate 前半段
    # 处理流程（伪代码）：
    #   项目不存在返回 array('result'=>'fail','message'=>accessDenied)。
    #   读取勾选的阶段和任务，把 path 拼到一起，再按这条链 IN 查询阶段和任务。
    #   对选中项调用 shiftDate。已关闭、任务空日期、begin>end 写入 filtered 并跳过。
    #   filtered 只记 type:id，不记名称。任务为 task:id，执行为 stage|sprint|kanban:id。
    #   日期无变化的不进入 execProposed / taskProposed。
    #   返回 $state。
    # 边界：id 不属于本项目则忽略。评审点不会出现在这两张表里。
    # 前端：无
    #endregion
    /**
     * 从对象 path 里取出链条上的 id。
     * Collect chain ids stored in object paths.
     *
     * @param  array $rows
     * @access private
     * @return array
     */
    private function shiftPathIdList(array $rows): array
    {
        $idList = array();
        foreach($rows as $row)
        {
            if(!empty($row->id)) $idList[(int)$row->id] = (int)$row->id;
            if(empty($row->path)) continue;

            foreach(explode(',', trim((string)$row->path, ',')) as $id)
            {
                if(!$id) continue;
                $idList[(int)$id] = (int)$id;
            }
        }
        return $idList;
    }

    /**
     * 读取勾选阶段、任务，以及 path 拼出来的那条链。
     * Load the selected stages and tasks, then the chain stored in their paths.
     *
     * @param  int   $projectID
     * @param  array $executionIdList
     * @param  array $taskIdList
     * @access private
     * @return array
     */
    private function fetchShiftPlanList(int $projectID, array $executionIdList, array $taskIdList): array
    {
        /*
         * TODO【项目-修改计划日期-父级越界校验】
         * 现状：只读取勾选阶段/任务及其 path 祖先；未勾选的子阶段、子任务不在 executionList/taskList，
         *       filterShiftedPlanConflicts() 看不到它们，父级平移后会造成子项越界且没有过滤提示。
         * 设计（伪代码）：
         *   $selectedExecIds = 规范化后的勾选阶段/迭代/看板；$selectedTaskIds = 规范化后的勾选任务；
         *   批量补查 selectedExecIds 的所有后代阶段及其全部任务，以及 selectedExecIds 自身的任务； // 只作越界校验，不进入 proposed
         *   批量补查 selectedTaskIds 的所有后代任务；
         *   原逻辑继续把勾选对象和 path 祖先并入 executionList/taskList；
         *   后续 filterShiftedPlanConflicts() 仍按“父级新范围必须包住未 propose 的子项”过滤；
         *   命中时沿用 parentOverflow 生成“作为父级修改后会导致子阶段/任务越界，已过滤”提示。
         * 备注：
         *   - 后代查询按 project/deleted/type 过滤并用 path LIKE 批量处理，避免逐节点查询。
         *   - 补查后代只能扩充校验名单，绝不能写入 execProposed/taskProposed，否则会误改未勾选项。
         *   - 测试覆盖父阶段、父任务两种入口，以及父级同时勾选子项时的循环复检。
         */
        $executionIdList = array_values(array_unique(array_filter(array_map('intval', $executionIdList))));
        $taskIdList      = array_values(array_unique(array_filter(array_map('intval', $taskIdList))));

        $selectedTasks = $taskIdList ? $this->dao->select('id,path,execution')->from(TABLE_TASK)
            ->where('id')->in($taskIdList)
            ->andWhere('project')->eq($projectID)
            ->andWhere('deleted')->eq('0')
            ->fetchAll('id') : array();

        $taskIdList = $this->shiftPathIdList($selectedTasks);

        foreach($selectedTasks as $task)
        {
            if(!empty($task->execution)) $executionIdList[(int)$task->execution] = (int)$task->execution;
        }

        $selectedExecutions = $executionIdList ? $this->dao->select('id,path')->from(TABLE_PROJECT)
            ->where('id')->in(array_values($executionIdList))
            ->andWhere('type')->in('stage,sprint,kanban')
            ->andWhere('deleted')->eq('0')
            ->fetchAll('id') : array();

        $executionIdList = $this->shiftPathIdList($selectedExecutions);
        $executionFields = 'id,project,type,parent,grade,name,status,`begin`,`end`,days,schedule,`order`,enabled,path';
        $taskFields      = 'id,name,status,parent,execution,project,`estStarted`,deadline,path';
        $executionList = $executionIdList ? $this->dao->select($executionFields)->from(TABLE_PROJECT)
            ->where('id')->in(array_values($executionIdList))
            ->andWhere('type')->in('stage,sprint,kanban')
            ->andWhere('deleted')->eq('0')
            ->fetchAll('id') : array();

        $taskList = $taskIdList ? $this->dao->select($taskFields)->from(TABLE_TASK)
            ->where('id')->in(array_values($taskIdList))
            ->andWhere('project')->eq($projectID)
            ->andWhere('deleted')->eq('0')
            ->fetchAll('id') : array();

        return array($executionList, $taskList);
    }

    /**
     * 计算选中执行和任务平移后的日期。
     * Propose shifted dates for the selected executions and tasks.
     *
     * @param  int    $projectID
     * @param  array  $executionIdList
     * @param  array  $taskIdList
     * @param  string $beginDirection
     * @param  int    $beginDays
     * @param  string $endDirection
     * @param  int    $endDays
     * @param  string $unit
     * @access protected
     * @return array
     */
    protected function proposeShiftedPlanDates(int $projectID, array $executionIdList, array $taskIdList, string $beginDirection, int $beginDays, string $endDirection, int $endDays, string $unit): array
    {
        $project = $this->fetchByID($projectID);
        if(empty($project)) return array('result' => 'fail', 'message' => $this->lang->project->accessDenied);

        list($executionList, $taskList) = $this->fetchShiftPlanList($projectID, $executionIdList, $taskIdList);
        if($unit === 'workday') $this->preloadShiftHolidays($executionList, $taskList, $executionIdList, $taskIdList, $beginDays, $endDays);

        $filtered     = array('project' => array(), 'execution' => array(), 'parentStage' => array(), 'serial' => array(), 'parentTask' => array(), 'emptyDate' => array(), 'closed' => array(), 'parentOverflow' => array(), 'dateOrder' => array());
        $execProposed = array();
        $taskProposed = array();

        foreach($executionIdList as $id)
        {
            if(!isset($executionList[$id])) continue;

            $exec = $executionList[$id];
            if($exec->status == 'closed')
            {
                $filtered['closed'][] = $exec->type . ':' . $id;
                continue;
            }

            $begin = $this->shiftDate($this->normalizeShiftDate($exec->begin), $beginDays, $beginDirection, $unit, $project, $exec);
            $end   = $this->shiftDate($this->normalizeShiftDate($exec->end), $endDays, $endDirection, $unit, $project, $exec);
            if(!helper::isZeroDate($begin) && !helper::isZeroDate($end) && $begin > $end)
            {
                $filtered['dateOrder'][] = $exec->type . ':' . $id;
                continue;
            }
            if($begin === $this->normalizeShiftDate($exec->begin) && $end === $this->normalizeShiftDate($exec->end)) continue;
            $execProposed[$id] = array('begin' => $begin, 'end' => $end);
        }

        foreach($taskIdList as $id)
        {
            if(!isset($taskList[$id])) continue;

            $task = $taskList[$id];
            if($task->status == 'closed')
            {
                $filtered['closed'][] = 'task:' . $id;
                continue;
            }
            if(helper::isZeroDate($task->estStarted) || helper::isZeroDate($task->deadline))
            {
                $filtered['emptyDate'][] = 'task:' . $id;
                continue;
            }

            $execution = isset($executionList[$task->execution]) ? $executionList[$task->execution] : $project;
            $begin = $this->shiftDate($this->normalizeShiftDate($task->estStarted), $beginDays, $beginDirection, $unit, $project, $execution);
            $end   = $this->shiftDate($this->normalizeShiftDate($task->deadline), $endDays, $endDirection, $unit, $project, $execution);
            if($begin > $end)
            {
                $filtered['dateOrder'][] = 'task:' . $id;
                continue;
            }
            if($begin === $this->normalizeShiftDate($task->estStarted) && $end === $this->normalizeShiftDate($task->deadline)) continue;
            $taskProposed[$id] = array('begin' => $begin, 'end' => $end);
        }

        return array('project' => $project, 'executionList' => $executionList, 'taskList' => $taskList, 'filtered' => $filtered, 'execProposed' => $execProposed, 'taskProposed' => $taskProposed, 'extend' => array(), 'widen' => array(), 'widenTasks' => array(), 'extendNames' => array());
    }

    #region
    # 入参：$state（按引用修改）
    # 权限：无（内部方法）
    # 参照：project::batchShiftPlanDate 内层 while
    # 处理流程（伪代码）：
    #   最多 20 轮，直到本轮没有剔除：
    #   父执行包不住未选中子阶段或顶级任务，剔除该执行。
    #   父任务包不住未选中子任务，剔除该任务。
    #   子阶段超出父阶段、执行超出项目、任务超出所属迭代/阶段，剔除。
    #   taskDateLimit 为 limit 时，子任务超出父任务则剔除。
    # 边界：被剔除项写入 filtered，不再进入后续延长。
    # 前端：无
    #endregion
    /**
     * 剔除平移后越界的执行和任务。
     * Drop shifted executions and tasks that break date constraints.
     *
     * @param  array $state
     * @access protected
     * @return void
     */
    protected function filterShiftedPlanConflicts(array &$state): void
    {
        $project       = $state['project'];
        $executionList = $state['executionList'];
        $taskList      = $state['taskList'];
        $changed       = true;
        $guard         = 0;
        while($changed && $guard < 20)
        {
            $guard++;
            $changed = false;

            foreach(array_keys($state['execProposed']) as $id)
            {
                $range    = $state['execProposed'][$id];
                $overflow = false;
                foreach($executionList as $child)
                {
                    if((int)$child->parent !== (int)$id || isset($state['execProposed'][$child->id])) continue;
                    if($this->isShiftDateOutOf($this->normalizeShiftDate($child->begin), $this->normalizeShiftDate($child->end), $range['begin'], $range['end'])) $overflow = true;
                }
                if(!$overflow)
                {
                    foreach($taskList as $task)
                    {
                        if((int)$task->execution !== (int)$id || (int)$task->parent !== 0 || isset($state['taskProposed'][$task->id])) continue;
                        if(helper::isZeroDate($task->estStarted) && helper::isZeroDate($task->deadline)) continue;
                        if($this->isShiftDateOutOf($this->normalizeShiftDate($task->estStarted), $this->normalizeShiftDate($task->deadline), $range['begin'], $range['end'])) $overflow = true;
                    }
                }
                if(!$overflow) continue;

                $state['filtered']['parentOverflow'][] = $executionList[$id]->type . ':' . (int)$id;
                unset($state['execProposed'][$id]);
                $changed = true;
            }

            foreach(array_keys($state['taskProposed']) as $id)
            {
                $overflow = false;
                foreach($taskList as $child)
                {
                    if((int)$child->parent !== (int)$id || isset($state['taskProposed'][$child->id])) continue;
                    if(helper::isZeroDate($child->estStarted) && helper::isZeroDate($child->deadline)) continue;
                    if($this->isShiftDateOutOf($this->normalizeShiftDate($child->estStarted), $this->normalizeShiftDate($child->deadline), $state['taskProposed'][$id]['begin'], $state['taskProposed'][$id]['end'])) $overflow = true;
                }
                if(!$overflow) continue;

                $state['filtered']['parentOverflow'][] = 'task:' . (int)$id;
                unset($state['taskProposed'][$id]);
                $changed = true;
            }

            foreach(array_keys($state['execProposed']) as $id)
            {
                $parentID = (int)$executionList[$id]->parent;
                if(!isset($executionList[$parentID])) continue;
                $parentRange = $this->shiftPlanRange($state, 'execution', $parentID);
                if(!$this->isShiftDateOutOf($state['execProposed'][$id]['begin'], $state['execProposed'][$id]['end'], $parentRange['begin'], $parentRange['end'])) continue;

                $state['filtered']['parentStage'][] = $executionList[$id]->type . ':' . (int)$id;
                unset($state['execProposed'][$id]);
                $changed = true;
            }

            foreach(array_keys($state['execProposed']) as $id)
            {
                if(!$this->isShiftDateOutOf($state['execProposed'][$id]['begin'], $state['execProposed'][$id]['end'], $this->normalizeShiftDate($project->begin), $this->normalizeShiftDate($project->end))) continue;

                $state['filtered']['project'][] = $executionList[$id]->type . ':' . (int)$id;
                unset($state['execProposed'][$id]);
                $changed = true;
            }

            foreach(array_keys($state['taskProposed']) as $id)
            {
                $executionRange = $this->shiftPlanRange($state, 'execution', (int)$taskList[$id]->execution);
                if(!$this->isShiftDateOutOf($state['taskProposed'][$id]['begin'], $state['taskProposed'][$id]['end'], $executionRange['begin'], $executionRange['end'])) continue;

                $state['filtered']['execution'][] = 'task:' . (int)$id;
                unset($state['taskProposed'][$id]);
                $changed = true;
            }

            if($project->taskDateLimit === 'limit')
            {
                foreach(array_keys($state['taskProposed']) as $id)
                {
                    $parentID = (int)$taskList[$id]->parent;
                    if(!isset($taskList[$parentID])) continue;
                    $parentRange = $this->shiftPlanRange($state, 'task', $parentID);
                    if(!$this->isShiftDateOutOf($state['taskProposed'][$id]['begin'], $state['taskProposed'][$id]['end'], $parentRange['begin'], $parentRange['end'])) continue;

                    $state['filtered']['parentTask'][] = 'task:' . (int)$id;
                    unset($state['taskProposed'][$id]);
                    $changed = true;
                }
            }
        }
    }

    #region
    # 入参：$state（按引用修改）
    # 权限：无（内部方法）
    # 参照：project::batchShiftPlanDate 中 taskDateLimit 为 auto 的分支
    # 处理流程（伪代码）：
    #   非 auto 直接返回 false。
    #   按任务深度从深到浅延长未关闭父任务。
    #   延长后超出所属执行则放宽执行；放宽超出项目或父阶段则本任务失败并剔除。
    #   有失败任务时清空本轮 extend/widen 并返回 true，调用方重试。
    # 边界：已关闭父任务或执行不延长。
    # 前端：无
    #endregion
    /**
     * 自动延长父任务，并在需要时放宽所属执行。
     * Extend parent tasks and widen executions when task dates are auto-adjusted.
     *
     * @param  array $state
     * @access protected
     * @return bool
     */
    protected function extendShiftedParentTasks(array &$state): bool
    {
        $state['extend']      = array();
        $state['widen']       = array();
        $state['widenTasks']  = array();
        $state['extendNames'] = array();
        if($state['project']->taskDateLimit !== 'auto') return false;

        $project       = $state['project'];
        $executionList = $state['executionList'];
        $taskList      = $state['taskList'];
        $orderedTasks  = array_keys($state['taskProposed']);
        usort($orderedTasks, function($left, $right) use ($taskList)
        {
            return $this->shiftTaskDepth((int)$right, $taskList) <=> $this->shiftTaskDepth((int)$left, $taskList);
        });

        $failed = array();
        foreach($orderedTasks as $taskID)
        {
            $task = $taskList[$taskID];
            if((int)$task->parent <= 0 || !isset($taskList[$task->parent])) continue;

            $localExt  = array();
            $nodeID    = (int)$taskID;
            $nodeRange = $state['taskProposed'][$taskID];
            $reason    = '';
            while((int)$taskList[$nodeID]->parent > 0 && isset($taskList[$taskList[$nodeID]->parent]))
            {
                $parent = $taskList[$taskList[$nodeID]->parent];
                if(isset($localExt[$parent->id]))                  $parentRange = $localExt[$parent->id];
                elseif(isset($state['extend'][$parent->id]))       $parentRange = $state['extend'][$parent->id];
                elseif(isset($state['taskProposed'][$parent->id])) $parentRange = $state['taskProposed'][$parent->id];
                else $parentRange = array('begin' => $this->normalizeShiftDate($parent->estStarted), 'end' => $this->normalizeShiftDate($parent->deadline));

                if(!$this->isShiftDateOutOf($nodeRange['begin'], $nodeRange['end'], $parentRange['begin'], $parentRange['end'])) break;
                if($parent->status == 'closed')
                {
                    $reason = 'closed';
                    $state['filtered']['closed'][] = 'task:' . (int)$parent->id;
                    break;
                }

                $localExt[$parent->id] = $this->envelopeShiftDate($parentRange, $nodeRange);
                $nodeID    = (int)$parent->id;
                $nodeRange = $localExt[$parent->id];
            }
            if($reason)
            {
                $failed[$taskID] = $reason;
                $state['filtered'][$reason][] = 'task:' . (int)$taskID;
                continue;
            }
            if(!$localExt) continue;

            $exec = isset($executionList[$task->execution]) ? $executionList[$task->execution] : null;
            if($exec)
            {
                if(isset($state['widen'][$exec->id]))            $execRangeNow = $state['widen'][$exec->id];
                elseif(isset($state['execProposed'][$exec->id])) $execRangeNow = $state['execProposed'][$exec->id];
                else $execRangeNow = array('begin' => $this->normalizeShiftDate($exec->begin), 'end' => $this->normalizeShiftDate($exec->end));

                if($this->isShiftDateOutOf($nodeRange['begin'], $nodeRange['end'], $execRangeNow['begin'], $execRangeNow['end']))
                {
                    if($exec->status == 'closed')
                    {
                        $failed[$taskID] = 'closed';
                        $state['filtered']['closed'][] = $exec->type . ':' . (int)$exec->id;
                        $state['filtered']['closed'][] = 'task:' . (int)$taskID;
                        continue;
                    }

                    $newExec = $this->envelopeShiftDate($execRangeNow, $nodeRange);
                    if($this->isShiftDateOutOf($newExec['begin'], $newExec['end'], $this->normalizeShiftDate($project->begin), $this->normalizeShiftDate($project->end)))
                    {
                        $failed[$taskID] = 'project';
                        $state['filtered']['project'][] = $exec->type . ':' . (int)$exec->id;
                        $state['filtered']['project'][] = 'task:' . (int)$taskID;
                        continue;
                    }

                    $parentStageID = (int)$exec->parent;
                    if(isset($executionList[$parentStageID]))
                    {
                        if(isset($state['widen'][$parentStageID]))            $stageRange = $state['widen'][$parentStageID];
                        elseif(isset($state['execProposed'][$parentStageID])) $stageRange = $state['execProposed'][$parentStageID];
                        else $stageRange = array('begin' => $this->normalizeShiftDate($executionList[$parentStageID]->begin), 'end' => $this->normalizeShiftDate($executionList[$parentStageID]->end));
                        if($this->isShiftDateOutOf($newExec['begin'], $newExec['end'], $stageRange['begin'], $stageRange['end']))
                        {
                            $failed[$taskID] = 'parentStage';
                            $state['filtered']['parentStage'][] = $exec->type . ':' . (int)$exec->id;
                            $state['filtered']['parentStage'][] = 'task:' . (int)$taskID;
                            continue;
                        }
                    }

                    $state['widen'][$exec->id] = $newExec;
                    $state['widenTasks'][$exec->id][$taskID] = $taskID;
                }
            }

            foreach($localExt as $parentID => $range) $state['extend'][$parentID] = $range;
            $state['extendNames'][] = 'task:' . (int)$taskID;
        }

        if(!$failed) return false;

        foreach($failed as $taskID => $reason) unset($state['taskProposed'][$taskID]);
        $state['extend']      = array();
        $state['widen']       = array();
        $state['widenTasks']  = array();
        $state['extendNames'] = array();
        return true;
    }

    #region
    # 入参：$state（按引用修改）
    # 权限：无（内部方法）
    # 参照：programplan::isSerialStageConflict
    # 处理流程（伪代码）：
    #   仅 edition、model 都是 ipd 且 parallel 为空时检查一级阶段。
    #   冲突由放宽执行引起则剔除对应任务，否则剔除冲突的已选执行。
    #   有剔除返回 true。
    # 边界：非串行项目返回 false。
    # 前端：无
    #endregion
    /**
     * 按IPD阶段是否允许并行规则剔除引起冲突的任务或阶段。
     * Drop tasks or stages that break the IPD stage parallel rule.
     *
     * @param  array $state
     * @access protected
     * @return bool
     */
    protected function filterSerialShiftConflicts(array &$state): bool
    {
        $project       = $state['project'];
        $executionList = $state['executionList'];
        $taskList      = $state['taskList'];
        if($this->config->edition != 'ipd' || $project->model != 'ipd' || !empty($project->parallel)) return false;

        $mergedExec = $state['execProposed'];
        foreach($state['widen'] as $id => $range) $mergedExec[$id] = isset($mergedExec[$id]) ? $this->envelopeShiftDate($mergedExec[$id], $range) : $range;

        $stages = array();
        foreach($executionList as $exec)
        {
            if((int)$exec->grade !== 1) continue;
            if($exec->enabled === 'off' || $exec->enabled === '0') continue;

            $range = isset($mergedExec[$exec->id]) ? $mergedExec[$exec->id] : $this->shiftPlanRange($state, 'execution', (int)$exec->id);
            $stage = new stdclass();
            $stage->id    = (int)$exec->id;
            $stage->begin = $range['begin'];
            $stage->end   = $range['end'];
            $stage->order = $exec->order;
            $stages[] = $stage;
        }
        $conflict = $this->loadModel('programplan')->isSerialStageConflict($project, $stages);

        $blame   = array();
        $hitExec = array();
        foreach($conflict as $id)
        {
            if(!empty($state['widenTasks'][$id]))
            {
                foreach($state['widenTasks'][$id] as $taskID) $blame[$taskID] = $taskID;
            }
            elseif(isset($state['execProposed'][$id]))
            {
                $hitExec[$id] = $id;
            }
        }
        if($blame)
        {
            foreach($blame as $taskID)
            {
                unset($state['taskProposed'][$taskID]);
                $state['filtered']['serial'][] = 'task:' . (int)$taskID;
                $executionID = (int)$taskList[$taskID]->execution;
                if(isset($executionList[$executionID])) $state['filtered']['serial'][] = $executionList[$executionID]->type . ':' . $executionID;
            }
            return true;
        }
        if(!$hitExec) return false;

        foreach($hitExec as $id)
        {
            unset($state['execProposed'][$id]);
            $state['filtered']['serial'][] = $executionList[$id]->type . ':' . (int)$id;
        }
        return true;
    }

    #region
    # 入参：$state
    # 权限：无（内部方法）
    # 参照：project::batchShiftPlanDate 写库段
    # 处理流程（伪代码）：
    #   把 widen 并入执行、extend 并入任务。已关闭对象不写。
    #   执行更新 begin、end、days，已有 schedule 时重算 schedule，记 execution/edited。
    #   任务更新 estStarted、deadline，记 task/Edited。
    #   按类型把 id 拼成「任务#1,#2、阶段#3」，填进过滤提示和延长父任务提示。saved 为 0 返回 fail，否则 success。
    # 边界：日期未变化不写库、不记历史。
    # 前端：无（由 control 刷新页面）
    #endregion
    /**
     * 保存平移后的日期并生成提示。
     * Save shifted plan dates and build the result message.
     *
     * @param  array $state
     * @access protected
     * @return array
     */
    protected function saveShiftedPlanDates(array $state): array
    {
        $project       = $state['project'];
        $executionList = $state['executionList'];
        $taskList      = $state['taskList'];
        $finalExec     = $state['execProposed'];
        foreach($state['widen'] as $id => $range)
        {
            if(!isset($executionList[$id]) || $executionList[$id]->status == 'closed') continue;
            $finalExec[$id] = isset($finalExec[$id]) ? $this->envelopeShiftDate($finalExec[$id], $range) : $range;
        }
        $finalTask = $state['taskProposed'];
        foreach($state['extend'] as $id => $range)
        {
            if(!isset($taskList[$id]) || $taskList[$id]->status == 'closed') continue;
            $base = isset($finalTask[$id]) ? $finalTask[$id] : array('begin' => $this->normalizeShiftDate($taskList[$id]->estStarted), 'end' => $this->normalizeShiftDate($taskList[$id]->deadline));
            $finalTask[$id] = $this->envelopeShiftDate($base, $range);
        }

        $saved = 0;
        $this->loadModel('action');
        $this->loadModel('programplan');
        foreach($finalExec as $id => $range)
        {
            $exec     = $executionList[$id];
            $oldBegin = $this->normalizeShiftDate($exec->begin);
            $oldEnd   = $this->normalizeShiftDate($exec->end);
            if($range['begin'] === $oldBegin && $range['end'] === $oldEnd) continue;

            $data = new stdclass();
            $data->begin = $range['begin'];
            $data->end   = $range['end'];
            if(!helper::isZeroDate($range['begin']) && !helper::isZeroDate($range['end']))
            {
                $data->days = $this->programplan->calcDaysForStage($range['begin'], $range['end']);
                if(!empty($exec->schedule))
                {
                    $schedule = json_decode(htmlspecialchars_decode((string)$exec->schedule), true);
                    if(is_array($schedule)) $data->schedule = json_encode($this->computeSchedule($range['begin'], $range['end'], $schedule, $project));
                }
            }
            $this->dao->update(TABLE_PROJECT)->data($data)->where('id')->eq($id)->exec();

            $old = new stdclass();
            $old->begin = $oldBegin;
            $old->end   = $oldEnd;
            $new = new stdclass();
            $new->begin = $range['begin'];
            $new->end   = $range['end'];
            $changes = common::createChanges($old, $new);
            if($changes)
            {
                $actionID = $this->action->create('execution', (int)$id, 'edited');
                $this->action->logHistory($actionID, $changes);
            }
            $saved++;
        }

        foreach($finalTask as $id => $range)
        {
            $task     = $taskList[$id];
            $oldBegin = $this->normalizeShiftDate($task->estStarted);
            $oldEnd   = $this->normalizeShiftDate($task->deadline);
            if($range['begin'] === $oldBegin && $range['end'] === $oldEnd) continue;

            $this->dao->update(TABLE_TASK)->set('`estStarted`')->eq($range['begin'])->set('deadline')->eq($range['end'])->where('id')->eq($id)->exec();

            $old = new stdclass();
            $old->estStarted = $oldBegin;
            $old->deadline   = $oldEnd;
            $new = new stdclass();
            $new->estStarted = $range['begin'];
            $new->deadline   = $range['end'];
            $changes = common::createChanges($old, $new);
            if($changes)
            {
                $actionID = $this->action->create('task', (int)$id, 'Edited');
                $this->action->logHistory($actionID, $changes);
            }
            $saved++;
        }

        $formatTargets = function(array $marks)
        {
            $groups = array();
            foreach($marks as $mark)
            {
                $parts = explode(':', (string)$mark, 2);
                if(count($parts) < 2) continue;

                $label = $parts[0] == 'task' ? $this->lang->task->common : zget($this->lang->execution->typeList, $parts[0], $this->lang->execution->common);
                $groups[$label][(int)$parts[1]] = (int)$parts[1];
            }

            $texts = array();
            foreach($groups as $label => $ids) $texts[] = $label . '#' . implode(',#', $ids);
            return implode('、', $texts);
        };

        $messages = array();
        foreach(array('project', 'execution', 'parentStage', 'serial', 'parentTask', 'emptyDate', 'closed', 'parentOverflow', 'dateOrder') as $key)
        {
            $names = array_values(array_unique($state['filtered'][$key]));
            if($names) $messages[] = sprintf($this->lang->project->shiftFiltered[$key], $formatTargets($names));
        }
        $extendNames = array_values(array_unique($state['extendNames']));
        if($saved > 0 && $extendNames) $messages[] = sprintf($this->lang->project->shiftExtendParent, $formatTargets($extendNames));

        if($saved === 0)
        {
            if(!$messages) return array('result' => 'fail', 'message' => $this->lang->project->shiftNoChange);
            return array('result' => 'fail', 'message' => implode("\n", $messages));
        }
        if(!$messages) $messages[] = $this->lang->saveSuccess;
        return array('result' => 'success', 'message' => implode("\n", $messages));
    }
}
