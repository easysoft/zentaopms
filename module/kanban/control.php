<?php
declare(strict_types=1);
/**
 * The control file of kanban module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.cnezsoft.com)
 * @license     ZPL(http://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Guangming Sun<sunguangming@easycorp.ltd>
 * @package     kanban
 * @version     $Id: control.php 4460 2021-10-26 11:03:02Z chencongzhi520@gmail.com $
 * @link        https://www.zentao.net
 */
class kanban extends control
{
    /**
     * 看板空间列表。
     * Kanban space.
     *
     * @param  string $browseType involved|cooperation|public|private
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function space(string $browseType = 'involved', int $recTotal = 0, int $recPerPage = 15, int $pageID = 1)
    {
        $this->session->set('regionID', 'all', 'kanban');

        /* Load pager. */
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $this->view->title         = $this->lang->kanbanspace->common;
        $this->view->browseType    = $browseType;
        $this->view->pager         = $pager;
        $this->view->spaceList     = $this->kanban->getSpaceList($browseType, $pager, $this->cookie->showClosed == '1');
        $this->view->unclosedSpace = $this->kanban->getCanViewObjects('kanbanspace', 'noclosed');
        $this->view->users         = $this->loadModel('user')->getPairs('noletter|nodeleted');
        $this->view->userIdPairs   = $this->user->getPairs('noletter|nodeleted|showid');
        $this->view->usersAvatar   = $this->user->getAvatarPairs();

        $this->display();
    }

    /**
     * 创建看板空间。
     * Create a space.
     *
     * @param  string $type
     * @access public
     * @return void
     */
    public function createSpace(string $type = 'private')
    {
        if(!empty($_POST))
        {
            $this->lang->kanban->name = $this->lang->kanbanspace->name;
            $space = form::data($this->config->kanban->form->createSpace)
                ->setDefault('createdBy', $this->app->user->account)
                ->setDefault('createdDate', helper::now())
                ->get();

            $this->kanban->createSpace($space);

            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            $url = inlink('space', "browseType={$space->type}");
            return $this->send(array('result' => 'success', 'closeModal' => true, 'callback' => array('name' => '$.apps.open', 'params' => array($url)), 'message' => $this->lang->saveSuccess));
        }

        $this->view->title = $this->lang->kanban->createSpace;
        $this->view->users = $this->loadModel('user')->getPairs('noclosed|nodeleted');
        $this->view->type  = $type;

        $this->display();
    }

    /**
     * 编辑看板空间。
     * Edit a space.
     *
     * @param  int    $spaceID
     * @access public
     * @return void
     */
    public function editSpace(int $spaceID)
    {
        if(!empty($_POST))
        {
            $this->lang->kanban->name = $this->lang->kanbanspace->name;
            $space = form::data($this->config->kanban->form->editSpace)
                ->setDefault('lastEditedBy', $this->app->user->account)
                ->setDefault('lastEditedDate', helper::now())
                ->get();

            $this->kanban->updateSpace($space, $spaceID);

            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true, 'closeModal' => true));
        }

        $space = $this->kanban->getSpaceById($spaceID);
        if(in_array($space->type, array('cooperation', 'public'))) unset($this->lang->kanbanspace->typeList['private']);

        $this->view->spaceID     = $spaceID;
        $this->view->space       = $space;
        $this->view->users       = $this->loadModel('user')->getPairs('noclosed');
        $this->view->typeList    = $this->lang->kanbanspace->typeList;
        $this->view->team        = ($space->type == 'private') ? $space->whitelist : $space->team;
        $this->view->defaultType = $space->type;

        $this->display();
    }

    /**
     * 激活看板空间。
     * Activate a space.
     *
     * @param  int    $spaceID
     * @access public
     * @return void
     */
    public function activateSpace(int $spaceID)
    {
        $this->loadModel('action');

        if(!empty($_POST))
        {
            $space = form::data($this->config->kanban->form->activateSpace)
                ->add('closedBy', '')
                ->add('closedDate', null)
                ->add('activatedBy', $this->app->user->account)
                ->add('lastEditedBy', $this->app->user->account)
                ->get();

            $this->kanban->activateSpace($spaceID, $space);

            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true, 'closeModal' => true));
        }

        $this->view->space   = $this->kanban->getSpaceById($spaceID);
        $this->view->actions = $this->action->getList('kanbanSpace', $spaceID);
        $this->view->users   = $this->loadModel('user')->getPairs('noletter|noclosed|nodeleted');

        $this->display();
    }

    /*
     * 关闭看板空间。
     * Close a space.
     *
     * @param  int    $spaceID
     * @access public
     * @return void
     */
    public function closeSpace(int $spaceID)
    {
        if(!empty($_POST))
        {
            $space = form::data($this->config->kanban->form->closeSpace)
                ->add('activatedBy', '')
                ->add('activatedDate', null)
                ->add('closedBy', $this->app->user->account)
                ->add('lastEditedBy', $this->app->user->account)
                ->get();

            $this->kanban->closeSpace($spaceID, $space);

            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true, 'closeModal' => true));
        }

        $this->view->space   = $this->kanban->getSpaceById($spaceID);
        $this->view->actions = $this->loadModel('action')->getList('kanbanSpace', $spaceID);
        $this->view->users   = $this->loadModel('user')->getPairs('noletter');

        $this->display();
    }

    /**
     * 删除看板空间。
     * Delete a space.
     *
     * @param  int    $spaceID
     * @access public
     * @return void
     */
    public function deleteSpace(int $spaceID)
    {
        $this->kanban->delete(TABLE_KANBANSPACE, $spaceID);
        return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true, 'closeModal' => true));
    }

    /**
     * 创建看板。
     * Create a kanban.
     *
     * @param  int    $spaceID
     * @param  string $type
     * @param  int    $copyKanbanID
     * @param  string $extra
     * @access public
     * @return void
     */
    public function create(int $spaceID = 0, string $type = 'private', int $copyKanbanID = 0, string $extra = '')
    {
        if(!empty($_POST))
        {
            $kanban = form::data($this->config->kanban->form->create)
                ->setDefault('createdBy', $this->app->user->account)
                ->setIF(!$this->post->showWIP, 'limitWIP', 0)
                ->get();
            $kanbanID = $this->kanban->create($kanban);

            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));
            $url = inlink('view', "kanbanID={$kanbanID}");
            return $this->send(array('result' => 'success', 'closeModal' => true, 'callback' => array('name' => '$.apps.open', 'params' => array($url)), 'message' => $this->lang->saveSuccess));
        }

        $this->kanbanZen->assignCreateVars($spaceID, $type, $copyKanbanID, $extra);
    }

    /**
     * 编辑看板。
     * Edit a kanban.
     *
     * @param  int    $kanbanID
     * @access public
     * @return void
     */
    public function edit(int $kanbanID = 0)
    {
        if(!empty($_POST))
        {
            $kanban = form::data($this->config->kanban->form->edit)
                ->setDefault('lastEditedBy', $this->app->user->account)
                ->get();
            $this->kanban->update($kanbanID, $kanban);

            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => "loadCurrentPage('#header,#kanban-{$kanbanID}')"));
        }

        $kanban = $this->kanban->getByID($kanbanID);

        $space      = $this->kanban->getSpaceById($kanban->space);
        $spaceUsers = trim($space->owner) . ',' . trim($space->team);
        $users      = $this->loadModel('user')->getPairs('noclosed|nodeleted');
        $ownerPairs = $this->user->getPairs('noclosed|nodeleted', '', 0, $spaceUsers);

        $this->view->users      = $users;
        $this->view->ownerPairs = $ownerPairs;
        $this->view->spacePairs = array($kanban->space => $space->name) + $this->kanban->getSpacePairs($space->type);
        $this->view->kanban     = $kanban;
        $this->view->type       = $space->type;

        $this->display();
    }

    /**
     * Setting kanban.
     *
     * @param  int    $kanbanID
     * @access public
     * @return void
     */
    public function setting(int $kanbanID = 0)
    {
        if(!empty($_POST))
        {
            $kanban = form::data($this->config->kanban->form->setting)
                ->setIF(!$this->post->showWIP, 'limitWIP', 0)
                ->get();
            $this->kanban->setting($kanbanID, $kanban);

            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true, 'closeModal' => true));
        }

        $kanban = $this->kanban->getByID($kanbanID);

        $this->view->kanban        = $kanban;
        $this->view->laneCount     = $this->kanban->getLaneCount($kanbanID);
        $this->view->heightType    = $kanban->displayCards > 2 ? 'custom' : 'auto';
        $this->view->displayCards  = $kanban->displayCards ? $kanban->displayCards : '';
        $this->view->enableImport  = empty($kanban->object) ? 'off' : 'on';
        $this->view->importObjects = empty($kanban->object) ? array() : explode(',', $kanban->object);

        $this->display();
    }

    /*
     * 激活看板。
     * Activate a kanban.
     *
     * @param  int    $kanbanID
     * @access public
     * @return void
     */
    public function activate(int $kanbanID)
    {
        if(!empty($_POST))
        {
            $kanban = form::data($this->config->kanban->form->activate)
                ->setDefault('closedBy', '')
                ->setDefault('closedDate', null)
                ->setDefault('activatedBy', $this->app->user->account)
                ->setDefault('lastEditedBy', $this->app->user->account)
                ->get();
            $this->kanban->activate($kanbanID, $kanban);

            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true, 'closeModal' => true));
        }

        $this->view->kanban  = $this->kanban->getByID($kanbanID);
        $this->view->actions = $this->loadModel('action')->getList('kanban', $kanbanID);
        $this->view->users   = $this->loadModel('user')->getPairs('noletter');

        $this->display();
    }

    /*
     * 关闭看板。
     * Close a kanban.
     *
     * @param  int    $kanbanID
     * @access public
     * @return void
     */
    public function close(int $kanbanID)
    {
        if(!empty($_POST))
        {
            $kanban = form::data($this->config->kanban->form->close)
                ->setDefault('activatedBy', '')
                ->setDefault('activatedDate', null)
                ->setDefault('closedBy', $this->app->user->account)
                ->setDefault('lastEditedBy', $this->app->user->account)
                ->get();
            $this->kanban->close($kanbanID, $kanban);

            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true, 'closeModal' => true));
        }

        $this->view->kanban  = $this->kanban->getByID($kanbanID);
        $this->view->actions = $this->loadModel('action')->getList('kanban', $kanbanID);
        $this->view->users   = $this->loadModel('user')->getPairs('noletter');

        $this->display();
    }

     /**
      * 看板视图页面。
      * View a kanban.
      *
      * @param  int        $kanbanID
      * @param  string|int $regionID
      * @access public
      * @return void
      */
    public function view(int $kanbanID, string|int $regionID = '')
    {
        $kanban = $this->kanban->getByID($kanbanID);

        if(!$kanban)
        {
            if(helper::isApiRequest()) return $this->send(array('status' => 'fail', 'code' => 404, 'message' => '404 Not found'));
            return $this->send(array('result' => 'fail', 'load' => array('alert' => $this->lang->notFound, 'locate' => $this->createLink('kanban', 'space'))));
        }

        $kanbanIdList = $this->kanban->getCanViewObjects();
        if(!$this->app->user->admin and !in_array($kanbanID, $kanbanIdList)) return $this->send(array('result' => 'fail', 'load' => array('alert' => $this->lang->kanban->accessDenied, 'locate' => $this->createLink('kanban', 'space'))));

        $regions = $this->kanban->getRegionPairs($kanbanID);
        if(!$regionID) $regionID = $this->session->regionID ? $this->session->regionID : 'all';
        $regionID = !isset($regions[$regionID]) ? 'all' : $regionID;
        $this->session->set('regionID', $regionID, 'kanban');

        $this->kanbanZen->setUserAvatar();

        $this->view->title       = $this->lang->kanban->view;
        $this->view->kanban      = $kanban;
        $this->view->regions     = $regions;
        $this->view->kanbanList  = $this->kanban->getKanbanData($kanbanID, $regionID == 'all' ? '' : array($regionID));
        $this->view->regionID    = $regionID;
        $this->view->pageToolbar = $this->kanban->getPageToolBar($kanban);

        $this->display();
    }

    /**
     * 删除看板。
     * Delete a kanban.
     *
     * @param  int    $kanbanID
     * @access public
     * @return void
     */
    public function delete(int $kanbanID)
    {
        $this->kanban->delete(TABLE_KANBAN, $kanbanID);
        return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => $this->createLink('kanban', 'space')));
    }

    /**
     * 创建看板区域。
     * Create a region.
     *
     * @param  int    $kanbanID
     * @param  string $from kanban|execution
     * @access public
     * @return void
     */
    public function createRegion(int $kanbanID, string $from = 'kanban')
    {
        if(!empty($_POST))
        {
            $kanban       = $from == 'execution' ? $this->loadModel('execution')->getByID($kanbanID) : $this->kanban->getByID($kanbanID);
            $copyRegionID = $this->post->region == 'custom' ? 0 : $this->post->region;

            $regionID = $this->kanban->createRegion($kanban, null, (int)$copyRegionID, $from);

            $this->session->set('regionID', $regionID, 'kanban');
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true, 'closeModal' => true));
        }

        $regionPairs = array();
        $regions     = $this->kanban->getRegionPairs($kanbanID, 0, $from);
        foreach($regions as $regionID => $region)
        {
            if(mb_strlen($region, 'UTF-8') > 20) $region = mb_substr($region, 0, 20, 'UTF-8') . '...';
            $regionPairs[$regionID] = $this->lang->kanban->copy . '"' . $region . '"' . $this->lang->kanban->styleCommon;
        }

        $this->view->regions = array('custom' => $this->lang->kanban->custom) + $regionPairs;
        $this->display();
    }

    /*
     * 编辑区域。
     * Edit a region
     *
     * @param  int    $regionID
     * @access public
     * @return void
     */
    public function editRegion(int $regionID = 0)
    {
        if(!empty($_POST))
        {
            $this->kanban->updateRegion($regionID);

            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true, 'closeModal' => true));
        }

        $this->view->region = $this->kanban->getRegionByID($regionID);
        $this->display();
    }

    /**
     * 排序区域。
     * Sort regions.
     *
     * @param  string $regions
     * @access public
     * @return void
     */
    public function sortRegion(string $regions = '')
    {
        if(empty($regions)) return;
        $regionIdList = explode(',', trim($regions, ','));

        $this->kanban->updateRegionSort($regionIdList);

        if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));
        return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true));
    }

    /**
     * 排序分组。
     * Sort group.
     *
     * @param  int    $region
     * @param  string $groups
     * @access public
     * @return void
     */
    public function sortGroup(int $region, string $groups)
    {
        $groups = array_filter(explode(',', trim($groups, ',')));
        if(empty($groups)) return $this->send(array('result' => 'fail', 'message' => 'No groups to sort.'));

        $this->kanban->sortGroup($region, $groups);
        if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

        return $this->send(array('result' => 'success'));
    }

    /**
     * 删除区域。
     * Delete a region
     *
     * @param  int    $regionID
     * @access public
     * @return void
     */
    public function deleteRegion(int $regionID)
    {
        $this->kanban->delete(TABLE_KANBANREGION, $regionID);
        return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true));
    }

    /**
     * 创建看板泳道。
     * Create a lane for a kanban.
     *
     * @param  int    $kanbanID
     * @param  int    $regionID
     * @param  string $from kanban|execution
     * @access public
     * @return void
     */
    public function createLane(int $kanbanID, int $regionID, string $from = 'kanban')
    {
        if(!empty($_POST))
        {
            $this->lang->kanban->name = $this->lang->kanbanlane->name;
            $lane = form::data($this->config->kanban->form->createLane)->add('region', $regionID)->get();
            $this->kanban->createLane($kanbanID, $regionID, $lane, 'new');

            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));
            if($from == 'execution') return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'load' => true));
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'load' => true));
        }

        $laneType = $from == 'kanban' ? 'all' : 'story';
        if($from != 'kanban' && $this->config->vision == 'lite') $laneType = 'task';

        $this->view->lanes    = $this->kanban->getLanePairsByRegion($regionID, $laneType);
        $this->view->from     = $from;
        $this->view->regionID = $regionID;

        if($from == 'kanban') $this->display();
        if($from == 'execution') $this->display('kanban', 'createexeclane');
    }

    /**
     * 泳道排序。
     * Sort lanes.
     *
     * @param  int    $regionID
     * @param  string $lanes
     * @access public
     * @return void
     */
    public function sortLane(int $regionID, string $lanes = '')
    {
        if(empty($lanes)) return;
        $lanes = explode(',', trim($lanes, ','));

        $this->kanban->updateLaneSort($regionID, $lanes);
        if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

        return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true));
    }

    /**
     * 保存泳道组顺序。
     * Save lane group order.
     *
     * @param  int    $executionID
     * @param  int    $regionID
     * @param  string $groups
     * @param  string $browseType
     * @param  string $groupBy
     * @access public
     * @return void
     */
    public function sortLaneGroupOrder(int $executionID, int $regionID, string $groups = '', string $browseType = 'all', string $groupBy = 'default')
    {
        $invalid = array(
            'result'  => 'fail',
            'message' => $this->lang->kanban->error->invalidGroupOrder
        );

        if(empty($groups)) return $this->send($invalid);

        $validBrowseType = in_array($browseType, $this->config->kanban->sortableBrowseTypes, true);
        $validGroupBy    = in_array($groupBy, array('default', ''), true);
        if(!$validBrowseType || !$validGroupBy) return $this->send($invalid);

        $execution = $this->loadModel('execution')->fetchByID($executionID);
        $isKanban  = $execution && !$execution->deleted && $execution->type === 'kanban';
        if(!$isKanban) return $this->send($invalid);

        $hasAccess = $this->loadModel('common')->checkPrivByObject('execution', $executionID);
        if(!$hasAccess || !common::hasPriv('execution', 'kanban')) return $this->send(array(
            'result'  => 'fail',
            'message' => $this->lang->kanban->accessDenied
        ));

        $region        = $this->kanban->getRegionByID($regionID);
        $isValidRegion = $region && (int)$region->deleted === 0
            && (int)$region->kanban === $executionID
            && (int)$region->space === 0;
        if(!$isValidRegion) return $this->send($invalid);

        $result = $this->kanban->saveGroupOrder(
            $executionID,
            $regionID,
            $groups,
            $browseType,
            (string)$this->app->user->account
        );
        if(!$result) return $this->send($invalid);

        return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true));
    }

    /**
     * 保存任务看板泳道顺序。
     * Save task kanban lane order.
     *
     * @param  int    $executionID
     * @param  string $groups
     * @param  string $browseType
     * @param  string $groupBy
     * @access public
     * @return void
     */
    public function sortTaskKanbanLaneOrder(int $executionID, string $groups = '', string $browseType = 'all', string $groupBy = 'default')
    {
        $invalid = array(
            'result'  => 'fail',
            'message' => $this->lang->kanban->error->invalidGroupOrder
        );

        if(empty($groups)) return $this->send($invalid);

        $validBrowseType = in_array($browseType, $this->config->kanban->sortableBrowseTypes, true);
        $validGroupBy    = in_array($groupBy, array('default', ''), true);
        if(!$validBrowseType || !$validGroupBy) return $this->send($invalid);

        $execution = $this->loadModel('execution')->fetchByID($executionID);
        if(empty($execution) || !empty($execution->deleted)) return $this->send($invalid);

        $hasAccess = $this->loadModel('common')->checkPrivByObject('execution', $executionID);
        $canSort   = common::hasPriv('kanban', 'sortLane') && common::hasPriv('execution', 'taskKanban');
        if(!$hasAccess || !$canSort) return $this->send(array(
            'result'  => 'fail',
            'message' => $this->lang->kanban->accessDenied
        ));

        $result = $this->kanban->saveTaskKanbanLaneOrder(
            $execution,
            $groups,
            $browseType,
            (string)$this->app->user->account
        );
        if(!$result) return $this->send($invalid);

        return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true));
    }

    /**
     * 排序看板列。
     * Sort columns.
     *
     * @param  int    $regionID
     * @param  string $columns
     * @access public
     * @return void
     */
    public function sortColumn(int $regionID, string $columns = '')
    {
        if(empty($columns)) return;
        $columns = explode(',', trim($columns, ','));

        $this->kanban->updateColumnSort($regionID, $columns);
        if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

        return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true));
    }

    /**
     * 删除看板泳道。
     * Delete a lane.
     *
     * @param  int    $regionID
     * @param  int    $laneID
     * @access public
     * @return void
     */
    public function deleteLane(int $regionID, int $laneID)
    {
        $lane = $this->kanban->getLaneById($laneID);

        $this->kanban->delete(TABLE_KANBANLANE, $laneID);
        if(!dao::isError() && $lane) $this->kanban->deleteGroupOrderIfEmpty((int)$lane->group, (int)$lane->id);

        if(dao::isError()) return $this->sendError(dao::getError());
        return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true));
    }

    /**
     * 创建看板列。
     * Create a column for a kanban.
     *
     * @param  int    $fromColumnID
     * @param  string $position left|right
     * @access public
     * @return void
     */
    public function createColumn(int $fromColumnID, string $position = 'left')
    {
        $fromColumn = $this->kanban->getColumnByID($fromColumnID);

        if($_POST)
        {
            $this->lang->kanban->name = $this->lang->kanbancolumn->name;
            $order  = $position == 'left' ? $fromColumn->order : $fromColumn->order + 1;
            $column = form::data($this->config->kanban->form->createColumn)
                ->setDefault('order', $order)
                ->setDefault('region', $fromColumn->region)
                ->get();
            $this->kanban->createColumn($fromColumn->region, $column, 'kanban', 'new', true);
            if(dao::isError()) $this->send(array('message' => dao::getError(), 'result' => 'fail'));

            $region   = $this->kanban->getRegionByID($fromColumn->region);
            $callback = $this->kanban->getKanbanCallback($region->kanban, $region->id);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }

        $this->view->title      = $this->lang->kanban->createColumn;
        $this->view->fromColumn = $fromColumn;
        $this->view->position   = $position;
        $this->display();
    }

    /**
     * 拆分看板列。
     * Split column.
     *
     * @param  int    $columnID
     * @access public
     * @return void
     */
    public function splitColumn(int $columnID)
    {
        if(!empty($_POST))
        {
            $this->lang->kanban->name = $this->lang->kanbancolumn->childName;
            $columns = form::batchData($this->config->kanban->form->splitColumn)->get();
            $this->kanban->splitColumn($columnID, $columns);
            if(dao::isError()) $this->send(array('message' => dao::getError(), 'result' => 'fail'));

            $column   = $this->kanban->getColumnById($columnID);
            $region   = $this->kanban->getRegionByID($column->region);
            $callback = $this->kanban->getKanbanCallback($region->kanban, $region->id);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }

        $this->view->column = $this->kanban->getColumnByID($columnID);
        $this->display();
    }

    /**
     * 归档看板列。
     * Archive a column.
     *
     * @param  int    $columnID
     * @access public
     * @return void
     */
    public function archiveColumn(int $columnID)
    {
        $column = $this->kanban->getColumnById($columnID);

        if($column->parent) $this->kanban->updateColumnParent($column);

        $this->kanban->archiveColumn($columnID);
        if(dao::isError()) $this->send(array('message' => dao::getError(), 'result' => 'fail'));

        return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'load' => true));
    }

    /**
     * 还原看板列。
     * Restore a column.
     *
     * @param  int    $columnID
     * @access public
     * @return void
     */
    public function restoreColumn(int $columnID)
    {
        $this->kanban->restoreColumn($columnID);
        if(dao::isError()) $this->send(array('message' => dao::getError(), 'result' => 'fail'));

        return $this->send(array('result' => 'success', 'load' => true));
    }

    /**
     * 查看归档看板列。
     * View archived columns.
     *
     * @param  int    $regionID
     * @access public
     * @return void
     */
    public function viewArchivedColumn(int $regionID)
    {
        $region = $this->kanban->getRegionByID($regionID);

        $this->view->kanban  = $this->kanban->getByID($region->kanban);
        $this->view->columns = $this->kanban->getColumnsByField('region', $regionID, '1');

        $this->display();
    }

    /**
     * 删除看板列。
     * Delete a column.
     *
     * @param  int    $columnID
     * @access public
     * @return void
     */
    public function deleteColumn(int $columnID)
    {
        $column = $this->kanban->getColumnById($columnID);
        if($column->parent > 0) $this->kanban->processCards($column);

        $this->dao->delete()->from(TABLE_KANBANCOLUMN)->where('id')->eq($columnID)->exec();

        return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'load' => true));
    }

    /**
     * Create a card.
     *
     * @param  int    $kanbanID
     * @param  int    $regionID
     * @param  int    $groupID
     * @param  int    $columnID
     * @access public
     * @return void
     */
    public function createCard(int $kanbanID = 0, int $regionID = 0, int $groupID = 0, int $columnID = 0)
    {
        if($_POST)
        {
            $this->lang->kanban->name = $this->lang->kanbancard->name;

            $card = form::data($this->config->kanban->form->createCard)
                ->add('kanban', $kanbanID)
                ->add('region', $regionID)
                ->add('group', $groupID)
                ->setDefault('createdBy', $this->app->user->account)
                ->get();
            $this->kanban->createCard($columnID, $card);
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'load' => true));
        }

        $kanban      = $this->kanban->getById($kanbanID);
        $kanbanUsers = $kanbanID == 0 ? ',' : trim($kanban->owner) . ',' . trim($kanban->team);
        $users       = $this->loadModel('user')->getPairs('noclosed|nodeleted', '', 0, $kanbanUsers);

        $this->view->users     = $users;
        $this->view->lanePairs = $this->kanban->getLanePairsByGroup($groupID);

        $this->display();
    }

    /**
     * 批量创建卡片。
     * Batch create cards.
     *
     * @param  int    $kanbanID
     * @param  int    $regionID
     * @param  int    $groupID
     * @param  int    $columnID
     * @access public
     * @return void
     */
    public function batchCreateCard(int $kanbanID = 0, int $regionID = 0, int $groupID = 0, int $columnID = 0)
    {
        $kanban = $this->kanban->getById($kanbanID);

        if($_POST)
        {
            $cards = form::batchData($this->config->kanban->form->batchCreateCard)->get();
            $this->kanban->batchCreateCard($kanbanID, $regionID, $groupID, $columnID, $cards);
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            $callback = $this->kanban->getKanbanCallback($kanbanID, $regionID);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }

        $kanbanUsers = $kanbanID == 0 ? ',' : trim($kanban->owner) . ',' . trim($kanban->team);
        $users       = $this->loadModel('user')->getPairs('noclosed|nodeleted', '', 0, $kanbanUsers);

        $this->view->title     = $this->lang->kanban->batchCreateCard;
        $this->view->users     = $users;
        $this->view->lanePairs = $this->kanban->getLanePairsByGroup($groupID);

        $this->display();
    }

    /**
     * 编辑看板卡片。
     * Edit a card.
     *
     * @param  int    $cardID
     * @access public
     * @return void
     */
    public function editCard(int $cardID)
    {
        if(!empty($_POST))
        {
            $this->lang->kanban->name = $this->lang->kanbancard->name;
            $card = form::data($this->config->kanban->form->editCard)
                ->setDefault('lastEditedBy', $this->app->user->account)
                ->get();
            $this->kanban->updateCard($cardID, $card);

            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            $card     = $this->kanban->getCardByID($cardID);
            $callback = $this->kanban->getKanbanCallback($card->kanban, $card->region);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }

        $card        = $this->kanban->getCardByID($cardID);
        $kanban      = $this->kanban->getById($card->kanban);
        $kanbanUsers = $card->kanban == 0 ? ',' : trim($kanban->owner) . ',' . trim($kanban->team);
        $kanbanUsers = $this->loadModel('user')->getPairs('noclosed|nodeleted', '', 0, $kanbanUsers);
        $users       = $this->user->getPairs('noclosed|nodeleted');

        $this->view->card        = $card;
        $this->view->users       = $users;
        $this->view->kanbanUsers = $kanbanUsers;
        $this->view->kanban      = $kanban;

        $this->display();
    }

    /**
     * 完成卡片。
     * Finish a card.
     *
     * @param  int    $cardID
     * @access public
     * @return void
     */
    public function finishCard(int $cardID)
    {
        if(strtolower($this->server->request_method) != 'post') return $this->send(array('result' => 'fail', 'message' => $this->lang->error->unsupportedReq));

        $oldCard = $this->kanban->getCardByID($cardID);
        if(empty($oldCard) || !$this->kanban->checkPriv((int)$oldCard->kanban) || !$this->kanban->isClickable($oldCard, 'finishcard')) return $this->send(array('result' => 'fail', 'message' => $this->lang->kanban->accessDenied));

        $this->dao->update(TABLE_KANBANCARD)->set('progress')->eq(100)->set('status')->eq('done')->where('id')->eq($cardID)->exec();
        $card = $this->kanban->getCardByID($cardID);

        $changes = common::createChanges($oldCard, $card);

        if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

        $actionID = $this->loadModel('action')->create('kanbanCard', $cardID, 'finished');
        $this->action->logHistory($actionID, $changes);

        $callback = $this->kanban->getKanbanCallback($card->kanban, $card->region);
        return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
    }

    /**
     * 激活卡片。
     * Activate a card.
     *
     * @param  int    $cardID
     * @access public
     * @return void
     */
    public function activateCard(int $cardID)
    {
        $card = $this->kanban->getCardByID($cardID);
        if(empty($card) || !$this->kanban->checkPriv((int)$card->kanban)) return $this->send(array('result' => 'fail', 'message' => $this->lang->kanban->accessDenied));

        if(!empty($_POST))
        {
            if(!$this->kanban->isClickable($card, 'activatecard')) return $this->send(array('result' => 'fail', 'message' => $this->lang->kanban->accessDenied));

            $this->kanban->activateCard($cardID);

            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            $callback = $this->kanban->getKanbanCallback($card->kanban, $card->region);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }

        $this->view->card    = $card;
        $this->view->actions = $this->loadModel('action')->getList('kanbancard', $cardID);
        $this->view->users   = $this->loadModel('user')->getPairs('noclosed|nodeleted');

        $this->display();
    }

    /**
     * 查看看板卡片详情。
     * View a card.
     *
     * @param  int    $cardID
     * @access public
     * @return void
     */
    public function viewCard(int $cardID)
    {
        $card = $this->kanban->getCardByID($cardID);
        if($card && !empty($card->fromID) && !empty($card->fromType))
        {
            $files         = zget($card, 'files', array());
            $importedCards = $this->kanban->getImportedCards((int)$card->kanban, array(), $card->fromType, (int)$card->archived);

            if(isset($importedCards[$cardID]))
            {
                $card = $importedCards[$cardID];
                $card->files = $files;
                if(empty($card->name) && !empty($card->title)) $card->name = $card->title;
            }
        }

        $kanban = $this->kanban->getByID($card->kanban);
        $space  = $this->kanban->getSpaceById($kanban->space);

        $this->view->card        = $card;
        $this->view->actions     = $this->loadModel('action')->getList('kanbancard', $cardID);
        $this->view->users       = $this->loadModel('user')->getPairs('noletter|nodeleted');
        $this->view->space       = $space;
        $this->view->kanban      = $kanban;
        $this->view->usersAvatar = $this->user->getAvatarPairs();
        $this->view->preAndNext  = $this->kanban->getCardPreAndNext($cardID);

        $this->display();
    }

    /**
     * 看板移动卡片。
     * Move a card.
     *
     * @param  int    $cardID
     * @param  int    $fromColID
     * @param  int    $toColID
     * @param  int    $fromLaneID
     * @param  int    $toLaneID
     * @param  int    $kanbanID
     * @param  bool   $showModal
     * @access public
     * @return void
     */
    public function moveCard(int $cardID, int $fromColID, int $toColID, int $fromLaneID, int $toLaneID, int $kanbanID = 0, bool $showModal = false)
    {
        if($showModal)
        {
            $this->kanbanZen->moveCardByModal($cardID);
            if(!$_POST) return;
        }
        else
        {
            $this->kanban->moveCard($cardID, $fromColID, $toColID, $fromLaneID, $toLaneID, $kanbanID);
        }
        if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

        $card     = $this->kanban->getCardByID($cardID);
        $callback = $this->kanban->getKanbanCallback($card->kanban, $card->region);
        return $this->send(array('result' => 'success', 'callback' => $callback, 'closeModal' => true));
    }

    /**
     * 转入其它看板的卡片。
     * Import card.
     *
     * @param  int $kanbanID
     * @param  int $regionID
     * @param  int $groupID
     * @param  int $columnID
     * @param  int $selectedKanbanID
     * @param  int $recTotal
     * @param  int $recPerPage
     * @param  int $pageID
     * @access public
     * @return void
     */
    public function importCard(int $kanbanID = 0, int $regionID = 0, int $groupID = 0, int $columnID = 0, int $selectedKanbanID = 0, int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        if(!$this->kanban->checkImportCardLocation($kanbanID, $regionID, $groupID, $columnID)) return $this->send(array('result' => 'fail', 'message' => $this->lang->kanban->accessDenied));

        /* Load pager. */
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $cards2Imported = $this->kanban->getCards2Import($selectedKanbanID, $kanbanID, $pager);

        if($_POST)
        {
            $importedIDList = $this->kanban->importCard($kanbanID, $regionID, $groupID, $columnID);
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError(true)));
            if($importedIDList === false) return $this->send(array('result' => 'fail', 'message' => $this->lang->kanban->accessDenied));

            foreach($importedIDList as $cardID)
            {
                $this->loadModel('action')->create('kanbancard', (int)$cardID, 'importedcard', '', $cards2Imported[$cardID]->kanban);
            }

            $callback = $this->kanban->getKanbanCallback($kanbanID, $regionID);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }

        /* Find Kanban other than this kanban. */
        $kanbanPairs = $this->kanban->getKanbanPairs();
        unset($kanbanPairs[$kanbanID]);

        $this->view->cards2Imported   = $cards2Imported;
        $this->view->kanbanPairs      = array($this->lang->kanban->allKanban) + $kanbanPairs;
        $this->view->lanePairs        = $this->kanban->getLanePairsByGroup($groupID);
        $this->view->users            = $this->loadModel('user')->getPairs('noletter|nodeleted');
        $this->view->pager            = $pager;
        $this->view->selectedKanbanID = $selectedKanbanID;
        $this->view->kanbanID         = $kanbanID;
        $this->view->regionID         = $regionID;
        $this->view->groupID          = $groupID;
        $this->view->columnID         = $columnID;

        $this->display();
    }

    /**
     * 导入产品计划。
     * Import plan.
     *
     * @param  int    $kanbanID
     * @param  int    $regionID
     * @param  int    $groupID
     * @param  int    $columnID
     * @param  int    $laneID
     * @param  int    $selectedProductID
     * @param  string $browseType
     * @param  int    $param
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function importPlan(int $kanbanID = 0, int $regionID = 0, int $groupID = 0, int $columnID = 0, int $laneID = 0, int $selectedProductID = 0, string $browseType = 'all', int $param = 0, int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        if(!$this->kanban->checkImportCardLocation($kanbanID, $regionID, $groupID, $columnID)) return $this->send(array('result' => 'fail', 'message' => $this->lang->kanban->accessDenied));

        if($_POST)
        {
            $importedIDList = $this->kanban->importObject($kanbanID, $regionID, $groupID, $columnID, 'productplan');
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError(true)));

            foreach($importedIDList as $cardID => $planID)
            {
                $this->loadModel('action')->create('kanbancard', $cardID, 'importedProductplan', '', $planID);
            }

            $callback = $this->kanban->getKanbanCallback($kanbanID, $regionID);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }
        $this->loadModel('productplan');

        /* Load pager. */
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $browseType = strtolower($browseType);
        $queryID    = ($browseType == 'bysearch') ? $param : 0;

        /* 复用计划列表的查询条件与搜索。Reuse the plan list query and search. */
        if($browseType != 'bysearch') $this->session->set('productplanQuery', ' 1 = 1');

        $productPairs      = $this->kanban->getCanImportProducts('productplan');
        $selectedProductID = empty($selectedProductID) ? key($productPairs) : $selectedProductID;
        $product           = $selectedProductID ? $this->loadModel('product')->fetchByID($selectedProductID) : null;

        $lanePairs = $this->kanban->getLanePairsByGroup($groupID);
        if(empty($laneID) || !isset($lanePairs[$laneID])) $laneID = (int)key($lanePairs);

        /* Build the search form. 复用计划列表的搜索配置。*/
        $actionURL = $this->createLink('kanban', 'importPlan', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID&laneID=$laneID&selectedProductID=$selectedProductID&browseType=bySearch&param=myQueryID&recTotal=$recTotal&recPerPage=$recPerPage&pageID=$pageID");
        if(!empty($product))
        {
            $this->productplan->buildSearchForm($queryID, $actionURL, $product);
        }
        else
        {
            /* 全部产品模式下没有统一的产品上下文，隐藏分支字段。*/
            $this->config->productplan->search['actionURL'] = $actionURL;
            $this->config->productplan->search['queryID']   = $queryID;
            unset($this->config->productplan->search['fields']['branch']);
            $this->loadModel('search')->setSearchParams($this->config->productplan->search);
        }

        /* 过滤掉当前泳道中已经导入的计划，避免重复导入。Filter out the plans that have been imported into the current lane to avoid importing the same plan repeatedly. */
        $importedPlanIdList = $this->kanban->getImportedObjectIdList($kanbanID, 'productplan', $regionID, $groupID, $laneID);

        $this->view->products          = $productPairs;
        $this->view->selectedProductID = $selectedProductID;
        $this->view->lanePairs         = $lanePairs;
        $this->view->laneID            = $laneID;
        $this->view->plans2Imported    = $this->productplan->getList($selectedProductID, '0', $browseType, $pager, 'begin_desc', 'skipparent|noproduct', $queryID, $importedPlanIdList);
        $this->view->pager             = $pager;
        $this->view->kanbanID          = $kanbanID;
        $this->view->regionID          = $regionID;
        $this->view->groupID           = $groupID;
        $this->view->columnID          = $columnID;

        $this->display();
    }

    /**
     * 导入产品发布。
     * Import release.
     *
     * @param  int    $kanbanID
     * @param  int    $regionID
     * @param  int    $groupID
     * @param  int    $columnID
     * @param  int    $laneID
     * @param  int    $selectedProductID
     * @param  string $browseType
     * @param  int    $param
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function importRelease(int $kanbanID = 0, int $regionID = 0, int $groupID = 0, int $columnID = 0, int $laneID = 0, int $selectedProductID = 0, string $browseType = 'all', int $param = 0, int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        if(!$this->kanban->checkImportCardLocation($kanbanID, $regionID, $groupID, $columnID)) return $this->send(array('result' => 'fail', 'message' => $this->lang->kanban->accessDenied));

        if($_POST)
        {
            $importedIDList = $this->kanban->importObject($kanbanID, $regionID, $groupID, $columnID, 'release');
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError(true)));

            foreach($importedIDList as $cardID => $releaseID)
            {
                $this->loadModel('action')->create('kanbancard', $cardID, 'importedRelease', '', $releaseID);
            }

            $callback = $this->kanban->getKanbanCallback($kanbanID, $regionID);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }

        $this->loadModel('release');

        /* Load pager. */
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $browseType = strtolower($browseType);
        $queryID    = ($browseType == 'bysearch') ? $param : 0;

        /* 复用发布列表的查询条件与搜索。Reuse the release list query and search. */
        $productPairs      = $this->kanban->getCanImportProducts('release');
        $selectedProductID = empty($selectedProductID) ? key($productPairs) : $selectedProductID;
        $product           = $selectedProductID ? $this->loadModel('product')->fetchByID($selectedProductID) : null;

        $lanePairs = $this->kanban->getLanePairsByGroup($groupID);
        if(empty($laneID) || !isset($lanePairs[$laneID])) $laneID = (int)key($lanePairs);

        /* 构建搜索表单，复用发布列表的搜索配置。Build the search form, reusing the search config of the release list. */
        $actionURL = $this->createLink('kanban', 'importRelease', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID&laneID=$laneID&selectedProductID=$selectedProductID&browseType=bySearch&param=myQueryID&recTotal=$recTotal&recPerPage=$recPerPage&pageID=$pageID");
        $this->kanban->buildImportReleaseSearchForm($queryID, $actionURL, $product, $browseType);

        /* 过滤掉当前泳道中已经导入的发布，避免重复导入。Filter out the releases that have been imported into the current lane to avoid importing the same release repeatedly. */
        $importedReleaseIdList = $this->kanban->getImportedObjectIdList($kanbanID, 'release', $regionID, $groupID, $laneID);

        $this->view->products          = $productPairs;
        $this->view->selectedProductID = $selectedProductID;
        $this->view->lanePairs         = $lanePairs;
        $this->view->laneID            = $laneID;
        $this->view->releases2Imported = $browseType == 'bysearch' ? $this->release->getReleasesBySearch($selectedProductID, $queryID, 't1.date_desc', $pager, $importedReleaseIdList) : $this->release->getList($selectedProductID, 'all', $browseType, 't1.date_desc', '', $pager, $importedReleaseIdList);
        $this->view->pager             = $pager;
        $this->view->kanbanID          = $kanbanID;
        $this->view->regionID          = $regionID;
        $this->view->groupID           = $groupID;
        $this->view->columnID          = $columnID;
        $this->view->appList           = $this->loadModel('system')->getPairs();

        $this->display();
    }

    /**
     * 导入项目版本。
     * Import build.
     *
     * @param  int    $kanbanID
     * @param  int    $regionID
     * @param  int    $groupID
     * @param  int    $columnID
     * @param  int    $laneID
     * @param  int    $selectedProjectID
     * @param  string $browseType
     * @param  int    $param
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function importBuild(int $kanbanID = 0, int $regionID = 0, int $groupID = 0, int $columnID = 0, int $laneID = 0, int $selectedProjectID = 0, string $browseType = 'all', int $param = 0, int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        if(!$this->kanban->checkImportCardLocation($kanbanID, $regionID, $groupID, $columnID)) return $this->send(array('result' => 'fail', 'message' => $this->lang->kanban->accessDenied));

        if($_POST)
        {
            $importedIDList = $this->kanban->importObject($kanbanID, $regionID, $groupID, $columnID, 'build');
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError(true)));

            foreach($importedIDList as $cardID => $buildID)
            {
                $this->loadModel('action')->create('kanbancard', $cardID, 'importedBuild', '', $buildID);
            }

            $callback = $this->kanban->getKanbanCallback($kanbanID, $regionID);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }
        $this->loadModel('build');

        /* Load pager. */
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $browseType = strtolower($browseType);
        $queryID    = ($browseType == 'bysearch') ? $param : 0;

        $projects  = array($this->lang->kanban->allProjects);
        $projects += $this->loadModel('project')->getPairsByProgram(0, 'all', false, 'order_asc', 'kanban');

        $lanePairs = $this->kanban->getLanePairsByGroup($groupID);
        if(empty($laneID) || !isset($lanePairs[$laneID])) $laneID = (int)key($lanePairs);

        /* 构建搜索表单，复用构建列表的搜索配置。Build the search form, reusing the search config of the build list. */
        $actionURL = $this->createLink('kanban', 'importBuild', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID&laneID=$laneID&selectedProjectID=$selectedProjectID&browseType=bySearch&param=myQueryID&recTotal=$recTotal&recPerPage=$recPerPage&pageID=$pageID");
        $this->kanban->buildImportBuildSearchForm($queryID, $actionURL, $selectedProjectID, $browseType);

        /* 过滤掉当前泳道中已经导入的版本，避免重复导入。Filter out the builds that have been imported into the current lane to avoid importing the same build repeatedly. */
        $importedBuildIdList = $this->kanban->getImportedObjectIdList($kanbanID, 'build', $regionID, $groupID, $laneID);

        $this->view->projects          = $projects;
        $this->view->selectedProjectID = $selectedProjectID;
        $this->view->builds2Imported   = $browseType == 'bysearch' ? $this->build->getProjectBuildsBySearch($selectedProjectID, $queryID, 't1.date_desc,t1.id_desc', $pager, $importedBuildIdList) : $this->build->getProjectBuilds($selectedProjectID, $browseType, '', 't1.date_desc,t1.id_desc', $pager, $importedBuildIdList);

        /* 集成构建和无迭代型项目下的构建，详情页在“项目”应用下打开。Builds of integrated or no-multiple project should be opened in project app. */
        $executionIdList = array();
        foreach($this->view->builds2Imported as $build)
        {
            if(!empty($build->execution)) $executionIdList[$build->execution] = $build->execution;
        }
        $executions = $executionIdList ? $this->loadModel('execution')->getByIdList($executionIdList, 'all') : array();
        foreach($this->view->builds2Imported as $build)
        {
            $build->isProjectBuild = empty($build->execution) || (isset($executions[$build->execution]) && empty($executions[$build->execution]->multiple));
        }

        $this->view->lanePairs         = $lanePairs;
        $this->view->laneID            = $laneID;
        $this->view->users             = $this->loadModel('user')->getPairs('noletter|nodeleted');
        $this->view->pager             = $pager;
        $this->view->kanbanID          = $kanbanID;
        $this->view->regionID          = $regionID;
        $this->view->groupID           = $groupID;
        $this->view->columnID          = $columnID;
        $this->view->appList           = $this->loadModel('system')->getPairs();

        $this->display();
    }

    /**
     * 导入执行。
     * Import execution.
     *
     * @param  int    $kanbanID
     * @param  int    $regionID
     * @param  int    $groupID
     * @param  int    $columnID
     * @param  int    $laneID
     * @param  int    $selectedProjectID
     * @param  string $browseType
     * @param  int    $param
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function importExecution(int $kanbanID = 0, int $regionID = 0, int $groupID = 0, int $columnID = 0, int $laneID = 0, int $selectedProjectID = 0, string $browseType = 'undone', int $param = 0, int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        if(!$this->kanban->checkImportCardLocation($kanbanID, $regionID, $groupID, $columnID)) return $this->send(array('result' => 'fail', 'message' => $this->lang->kanban->accessDenied));

        if($_POST)
        {
            $importedIDList = $this->kanban->importObject($kanbanID, $regionID, $groupID, $columnID, 'execution');
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError(true)));

            foreach($importedIDList as $cardID => $executionID)
            {
                $this->loadModel('action')->create('kanbancard', $cardID, 'importedExecution', '', $executionID);
            }

            $callback = $this->kanban->getKanbanCallback($kanbanID, $regionID);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }

        /* Load pager. */
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $browseType = strtolower($browseType);
        $queryID    = ($browseType == 'bysearch') ? $param : 0;

        $this->loadModel('execution');

        $lanePairs = $this->kanban->getLanePairsByGroup($groupID);
        if(empty($laneID) || !isset($lanePairs[$laneID])) $laneID = (int)key($lanePairs);

        /* 复用执行列表的查询条件与搜索，去掉所属项目检索项。Reuse the execution list query and search, remove the project search item. */
        $actionURL = $this->createLink('kanban', 'importExecution', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID&laneID=$laneID&selectedProjectID=$selectedProjectID&browseType=bySearch&param=myQueryID&recTotal=$recTotal&recPerPage=$recPerPage&pageID=$pageID");
        $this->config->execution->all->search['actionURL'] = $actionURL;
        $this->config->execution->all->search['queryID']   = $queryID;
        unset($this->config->execution->all->search['fields']['project']);
        unset($this->config->execution->all->search['params']['project']);
        $this->loadModel('search')->setSearchParams($this->config->execution->all->search);

        /* 过滤掉当前泳道中已经导入的执行，避免重复导入。Filter out the executions that have been imported into the current lane to avoid importing the same execution repeatedly. */
        $importedExecutionIdList = $this->kanban->getImportedObjectIdList($kanbanID, 'execution', $regionID, $groupID, $laneID);

        $this->view->projects            = array($this->lang->kanban->allProjects) + $this->loadModel('project')->getPairsByProgram(0, 'all', false, '', '', '', 'multiple');
        $this->view->selectedProjectID   = $selectedProjectID;
        $this->view->lanePairs           = $lanePairs;
        $this->view->laneID              = $laneID;
        $this->view->executions2Imported = $this->loadModel('execution')->getStatData($selectedProjectID, $browseType, 0, 0, false, $browseType == 'bysearch' ? $queryID : 'hasParentName', 'id_asc', $pager, $importedExecutionIdList);
        $this->view->users               = $this->loadModel('user')->getPairs('noletter|nodeleted');
        $this->view->pager               = $pager;
        $this->view->kanbanID            = $kanbanID;
        $this->view->regionID            = $regionID;
        $this->view->groupID             = $groupID;
        $this->view->columnID            = $columnID;

        $this->display();
    }

    /**
     * 导入任务。
     * Import task.
     *
     * @param  int    $kanbanID
     * @param  int    $regionID
     * @param  int    $groupID
     * @param  int    $columnID
     * @param  int    $laneID
     * @param  int    $selectedExecutionID
     * @param  string $browseType
     * @param  int    $param
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function importTask(int $kanbanID = 0, int $regionID = 0, int $groupID = 0, int $columnID = 0, int $laneID = 0, int $selectedExecutionID = 0, string $browseType = 'all', int $param = 0, int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        if(!$this->kanban->checkImportCardLocation($kanbanID, $regionID, $groupID, $columnID)) return $this->send(array('result' => 'fail', 'message' => $this->lang->kanban->accessDenied));

        if($_POST)
        {
            $importedIDList = $this->kanban->importObject($kanbanID, $regionID, $groupID, $columnID, 'task');
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError(true)));

            $this->loadModel('action');
            foreach($importedIDList as $cardID => $taskID) $this->action->create('kanbancard', $cardID, 'importedTask', '', $taskID);

            $callback = $this->kanban->getKanbanCallback($kanbanID, $regionID);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }

        /* Load pager. */
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $this->loadModel('my');
        $this->loadModel('task');

        $browseType = strtolower($browseType);
        $queryID    = ($browseType == 'bysearch') ? $param : 0;

        $lanePairs = $this->kanban->getLanePairsByGroup($groupID);
        if(empty($laneID) || !isset($lanePairs[$laneID])) $laneID = (int)key($lanePairs);

        /* Reuse the workbench task list query and search. */
        if($browseType != 'bysearch') $this->session->set('workTaskQuery', ' 1 = 1');
        $importedTaskIdList = $this->kanban->getImportedObjectIdList($kanbanID, 'task', $regionID, $groupID, $laneID);
        $tasks2Imported     = $this->kanban->getTasks2Imported($selectedExecutionID, $queryID, 'id_desc', $pager, $importedTaskIdList);

        /* Build the search form. */
        $actionURL = $this->createLink('kanban', 'importTask', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID&laneID=$laneID&selectedExecutionID=$selectedExecutionID&browseType=bySearch&param=myQueryID&recTotal=$recTotal&recPerPage=$recPerPage&pageID=$pageID");
        $this->my->buildTaskSearchForm($queryID, $actionURL, 'workTask');
        $this->kanbanZen->buildExecutionItems();

        $this->view->lanePairs           = $lanePairs;
        $this->view->laneID              = $laneID;
        $this->view->tasks2Imported      = $tasks2Imported;
        $this->view->selectedExecutionID = $selectedExecutionID;
        $this->view->users               = $this->loadModel('user')->getPairs('noletter|nodeleted');
        $this->view->pager               = $pager;
        $this->view->kanbanID            = $kanbanID;
        $this->view->regionID            = $regionID;
        $this->view->groupID             = $groupID;
        $this->view->columnID            = $columnID;
        $this->view->browseType          = $browseType;
        $this->view->param               = $param;

        $this->display();
    }

    /**
     * 导入需求。
     * Import story.
     *
     * @param  int    $kanbanID
     * @param  int    $regionID
     * @param  int    $groupID
     * @param  int    $columnID
     * @param  int    $laneID
     * @param  string $storyType
     * @param  string $browseType
     * @param  int    $param
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function importStory(int $kanbanID = 0, int $regionID = 0, int $groupID = 0, int $columnID = 0, int $laneID = 0, string $storyType = 'story', string $browseType = 'all', int $param = 0, int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        if(!$this->kanban->checkImportCardLocation($kanbanID, $regionID, $groupID, $columnID)) return $this->send(array('result' => 'fail', 'message' => $this->lang->kanban->accessDenied));

        if($_POST)
        {
            $importedIDList = $this->kanban->importObject($kanbanID, $regionID, $groupID, $columnID, 'story');
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError(true)));

            $this->loadModel('action');
            foreach($importedIDList as $cardID => $storyID) $this->action->create('kanbancard', $cardID, 'importedStory', '', $storyID);

            $callback = $this->kanban->getKanbanCallback($kanbanID, $regionID);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }

        /* Load pager. */
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $this->loadModel('my');
        $this->loadModel('story');

        $browseType = strtolower($browseType);
        $queryID    = ($browseType == 'bysearch') ? $param : 0;

        $lanePairs = $this->kanban->getLanePairsByGroup($groupID);
        if(empty($laneID) || !isset($lanePairs[$laneID])) $laneID = (int)key($lanePairs);

        /* Reuse the workbench list query and search of the selected story type. */
        $searchModule = 'workStory';
        $queryName    = 'workStoryQuery';
        if($storyType == 'requirement')
        {
            $searchModule = 'workRequirement';
            $queryName    = 'workRequirementQuery';
        }
        elseif($storyType == 'epic')
        {
            $searchModule = 'workEpic';
            $queryName    = 'workEpicQuery';
        }

        if($browseType != 'bysearch') $this->session->set($queryName, ' 1 = 1');
        $importedStoryIdList = $this->kanban->getImportedObjectIdList($kanbanID, 'story', $regionID, $groupID, $laneID);
        $stories2Imported    = $this->kanban->getStories2Imported($storyType, $queryID, 'id_desc', $pager, $importedStoryIdList);

        /* Build the search form. */
        $actionURL = $this->createLink('kanban', 'importStory', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID&laneID=$laneID&storyType=$storyType&browseType=bySearch&param=myQueryID&recTotal=$recTotal&recPerPage=$recPerPage&pageID=$pageID");

        $rawMethod = $this->app->rawMethod;
        $this->app->rawMethod = 'work';
        if($storyType == 'epic') $this->my->buildEpicSearchForm($queryID, $actionURL);
        if($storyType == 'requirement') $this->my->buildRequirementSearchForm($queryID, $actionURL);
        if($storyType == 'story') $this->my->buildStorySearchForm($queryID, $actionURL, 'work');
        $this->app->rawMethod = $rawMethod;

        $storyTypeList = array();
        foreach(array('story', 'requirement', 'epic') as $type)
        {
            if(isset($this->lang->story->typeList[$type])) $storyTypeList[$type] = $this->lang->story->typeList[$type];
        }

        $this->view->lanePairs        = $lanePairs;
        $this->view->laneID           = $laneID;
        $this->view->stories2Imported = $stories2Imported;
        $this->view->searchModule     = $searchModule;
        $this->view->storyType        = $storyType;
        $this->view->storyTypeList    = $storyTypeList;
        $this->view->users            = $this->loadModel('user')->getPairs('noletter|nodeleted');
        $this->view->pager            = $pager;
        $this->view->kanbanID         = $kanbanID;
        $this->view->regionID         = $regionID;
        $this->view->groupID          = $groupID;
        $this->view->columnID         = $columnID;
        $this->view->browseType       = $browseType;
        $this->view->param            = $param;

        $this->display();
    }

    /**
     * 导入Bug。
     * Import bug.
     *
     * @param  int    $kanbanID
     * @param  int    $regionID
     * @param  int    $groupID
     * @param  int    $columnID
     * @param  int    $laneID
     * @param  string $browseType
     * @param  int    $param
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function importBug(int $kanbanID = 0, int $regionID = 0, int $groupID = 0, int $columnID = 0, int $laneID = 0, string $browseType = 'all', int $param = 0, int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        if(!$this->kanban->checkImportCardLocation($kanbanID, $regionID, $groupID, $columnID)) return $this->send(array('result' => 'fail', 'message' => $this->lang->kanban->accessDenied));

        if($_POST)
        {
            $importedIDList = $this->kanban->importObject($kanbanID, $regionID, $groupID, $columnID, 'bug');
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError(true)));

            $this->loadModel('action');
            foreach($importedIDList as $cardID => $bugID) $this->action->create('kanbancard', $cardID, 'importedBug', '', $bugID);

            $callback = $this->kanban->getKanbanCallback($kanbanID, $regionID);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }

        /* Load pager. */
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $this->loadModel('my');
        $this->loadModel('bug');

        $browseType = strtolower($browseType);
        $queryID    = ($browseType == 'bysearch') ? $param : 0;

        $lanePairs = $this->kanban->getLanePairsByGroup($groupID);
        if(empty($laneID) || !isset($lanePairs[$laneID])) $laneID = (int)key($lanePairs);

        /* Reuse the workbench bug list query and search. */
        if($browseType != 'bysearch') $this->session->set('workBugQuery', ' 1 = 1');
        $importedBugIdList = $this->kanban->getImportedObjectIdList($kanbanID, 'bug', $regionID, $groupID, $laneID);
        $bugs2Imported     = $this->kanban->getBugs2Imported($queryID, 'id_desc', $pager, $importedBugIdList);

        /* Build the search form. */
        $actionURL = $this->createLink('kanban', 'importBug', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID&laneID=$laneID&browseType=bySearch&param=myQueryID&recTotal=$recTotal&recPerPage=$recPerPage&pageID=$pageID");
        $rawMethod = $this->app->rawMethod;
        $this->app->rawMethod = 'work';
        $this->my->buildBugSearchForm($queryID, $actionURL);
        $this->app->rawMethod = $rawMethod;

        $this->view->lanePairs     = $lanePairs;
        $this->view->laneID        = $laneID;
        $this->view->bugs2Imported = $bugs2Imported;
        $this->view->users         = $this->loadModel('user')->getPairs('noletter|nodeleted');
        $this->view->pager         = $pager;
        $this->view->kanbanID      = $kanbanID;
        $this->view->regionID      = $regionID;
        $this->view->groupID       = $groupID;
        $this->view->columnID      = $columnID;
        $this->view->browseType    = $browseType;
        $this->view->param         = $param;

        $this->display();
    }

    /**
     * 导入项目集。
     * Import program.
     *
     * @param  int    $kanbanID
     * @param  int    $regionID
     * @param  int    $groupID
     * @param  int    $columnID
     * @param  int    $laneID
     * @param  string $browseType
     * @param  int    $param
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function importProgram(int $kanbanID = 0, int $regionID = 0, int $groupID = 0, int $columnID = 0, int $laneID = 0, string $browseType = 'all', int $param = 0, int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        if(!$this->kanban->checkImportCardLocation($kanbanID, $regionID, $groupID, $columnID)) return $this->send(array('result' => 'fail', 'message' => $this->lang->kanban->accessDenied));

        if($_POST)
        {
            $importedIdList = $this->kanban->importObject($kanbanID, $regionID, $groupID, $columnID, 'program');
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError(true)));

            $this->loadModel('action');
            foreach($importedIdList as $cardID => $programID) $this->action->create('kanbancard', $cardID, 'importedProgram', '', $programID);

            $callback = $this->kanban->getKanbanCallback($kanbanID, $regionID);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }

        /* Load pager. */
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $browseType = strtolower($browseType);
        $queryID    = ($browseType == 'bysearch') ? $param : 0;

        $lanePairs = $this->kanban->getLanePairsByGroup($groupID);
        if(empty($laneID) || !isset($lanePairs[$laneID])) $laneID = (int)key($lanePairs);

        /* Reuse the program list query and search. */
        if($browseType != 'bysearch') $this->session->set('programQuery', ' 1 = 1');
        $importedProgramIdList = $this->kanban->getImportedObjectIdList($kanbanID, 'program', $regionID, $groupID, $laneID);
        $programs2Imported     = $this->loadModel('program')->getListBySearch('id_desc', $queryID, false, $pager, $importedProgramIdList);

        /* Build the search form. */
        $actionURL = $this->createLink('kanban', 'importProgram', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID&laneID=$laneID&browseType=bySearch&param=myQueryID&recTotal=$recTotal&recPerPage=$recPerPage&pageID=$pageID");
        $this->config->program->search['actionURL'] = $actionURL;
        $this->config->program->search['queryID']   = $queryID;
        $this->loadModel('search')->setSearchParams($this->config->program->search);

        $this->view->lanePairs         = $lanePairs;
        $this->view->laneID            = $laneID;
        $this->view->programs2Imported = $programs2Imported;
        $this->view->users             = $this->loadModel('user')->getPairs('noletter|nodeleted');
        $this->view->pager             = $pager;
        $this->view->kanbanID          = $kanbanID;
        $this->view->regionID          = $regionID;
        $this->view->groupID           = $groupID;
        $this->view->columnID          = $columnID;
        $this->view->browseType        = $browseType;
        $this->view->param             = $param;

        $this->display();
    }

    /**
     * 导入项目。
     * Import project.
     *
     * @param  int    $kanbanID
     * @param  int    $regionID
     * @param  int    $groupID
     * @param  int    $columnID
     * @param  int    $laneID
     * @param  string $browseType
     * @param  int    $param
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function importProject(int $kanbanID = 0, int $regionID = 0, int $groupID = 0, int $columnID = 0, int $laneID = 0, string $browseType = 'all', int $param = 0, int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        if(!$this->kanban->checkImportCardLocation($kanbanID, $regionID, $groupID, $columnID)) return $this->send(array('result' => 'fail', 'message' => $this->lang->kanban->accessDenied));

        if($_POST)
        {
            $importedIdList = $this->kanban->importObject($kanbanID, $regionID, $groupID, $columnID, 'project');
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError(true)));

            $this->loadModel('action');
            foreach($importedIdList as $cardID => $projectID) $this->action->create('kanbancard', $cardID, 'importedProject', '', $projectID);

            $callback = $this->kanban->getKanbanCallback($kanbanID, $regionID);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }

        /* Load pager. */
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $this->app->loadLang('project');

        $browseType = strtolower($browseType);
        $queryID    = ($browseType == 'bysearch') ? $param : 0;

        $lanePairs = $this->kanban->getLanePairsByGroup($groupID);
        if(empty($laneID) || !isset($lanePairs[$laneID])) $laneID = (int)key($lanePairs);

        /* Reuse the project list query and search. */
        if($browseType != 'bysearch') $this->session->set('projectQuery', ' 1 = 1');
        $importedProjectIdList = $this->kanban->getImportedObjectIdList($kanbanID, 'project', $regionID, $groupID, $laneID);
        $projects2Imported     = $this->loadModel('program')->getProjectStats(0, $browseType, $queryID, 'id_desc', '', false, $pager, $importedProjectIdList);

        /* Prepare project list data, same as the project list page. */
        if($projects2Imported)
        {
            $storyGroup     = $this->loadModel('story')->fetchStoriesByProjectIdList(array_keys($projects2Imported));
            $executionGroup = $this->loadModel('execution')->fetchExecutionsByProjectIdList(array_keys($projects2Imported));
            foreach($projects2Imported as $project)
            {
                $projectStories    = zget($storyGroup, $project->id, array());
                $project->storyCount  = count($projectStories);
                $project->storyPoints = 0;
                foreach($projectStories as $story)
                {
                    if($story->isParent) continue;
                    $project->storyPoints += $story->estimate;
                }
                $project->storyPoints    = helper::formatHours($project->storyPoints) . ' ' . $this->config->hourUnit;
                $project->executionCount = count(zget($executionGroup, $project->id, array()));
                $project->invested       = !empty($this->config->execution->defaultWorkhours) ? round($project->consumed / $this->config->execution->defaultWorkhours, 2) : 0;
                $project->end            = $project->end == LONG_TIME ? $this->lang->project->longTime : $project->end;
                $project->estimate       = helper::formatHours($project->estimate);
                $project->consume        = helper::formatHours($project->consumed);
            }
        }

        /* Build the search form. */
        $actionURL = $this->createLink('kanban', 'importProject', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID&laneID=$laneID&browseType=bySearch&param=myQueryID&recTotal=$recTotal&recPerPage=$recPerPage&pageID=$pageID");
        $this->loadModel('project')->buildSearchForm($queryID, $actionURL);

        $this->view->lanePairs         = $lanePairs;
        $this->view->laneID            = $laneID;
        $this->view->projects2Imported = $projects2Imported;
        $this->view->users             = $this->loadModel('user')->getPairs('noletter|nodeleted');
        $this->view->pager             = $pager;
        $this->view->kanbanID          = $kanbanID;
        $this->view->regionID          = $regionID;
        $this->view->groupID           = $groupID;
        $this->view->columnID          = $columnID;
        $this->view->browseType        = $browseType;
        $this->view->param             = $param;

        $this->display();
    }

    /**
     * 导入工单。
     * Import ticket.
     *
     * @param  int    $kanbanID
     * @param  int    $regionID
     * @param  int    $groupID
     * @param  int    $columnID
     * @param  int    $laneID
     * @param  int    $selectedProductID
     * @param  string $browseType
     * @param  int    $param
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function importTicket(int $kanbanID = 0, int $regionID = 0, int $groupID = 0, int $columnID = 0, int $laneID = 0, int $selectedProductID = 0, string $browseType = 'all', int $param = 0, int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        if(!$this->kanban->checkImportCardLocation($kanbanID, $regionID, $groupID, $columnID)) return $this->send(array('result' => 'fail', 'message' => $this->lang->kanban->accessDenied));

        if($_POST)
        {
            $importedIDList = $this->kanban->importObject($kanbanID, $regionID, $groupID, $columnID, 'ticket');
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError(true)));

            foreach($importedIDList as $cardID => $ticketID)
            {
                $this->loadModel('action')->create('kanbancard', $cardID, 'importedTicket', '', $ticketID);
            }

            $callback = $this->kanban->getKanbanCallback($kanbanID, $regionID);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }

        /* Load pager. */
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $this->loadModel('ticket');

        $browseType = strtolower($browseType);
        $queryID    = ($browseType == 'bysearch') ? $param : 0;
        $productID  = $selectedProductID ? $selectedProductID : 'all';

        /* 看板导入弹窗使用专属搜索模块，避免与工单列表的搜索会话互相影响。Use a dedicated search module for the import modal to isolate the search session from the ticket list. */
        $this->config->ticket->search['module'] = 'kanbanTicket';

        /* 搜索参数由 ticket 模块直接构造，无需方法缓存；清理会话中残留的旧构造方法缓存，避免调用已被移除的方法。The search params are built by the ticket module directly, clear the stale search func cache in session to avoid calling a removed method. */
        $this->session->set('kanbanTicketSearchFunc', array());

        /* 导入弹窗顶部已有产品选择器，搜索表单中移除产品检索项。The product picker above the table filters tickets by product, so remove the product search item from the search form. */
        unset($this->config->ticket->search['fields']['product']);
        unset($this->config->ticket->search['params']['product']);

        /* 状态下拉选项中去掉已处理、已关闭。*/
        $statusList = $this->lang->ticket->statusList;
        unset($statusList['done'], $statusList['closed']);
        $this->config->ticket->search['params']['status']['values'] = $statusList;

        $lanePairs = $this->kanban->getLanePairsByGroup($groupID);
        if(empty($laneID) || !isset($lanePairs[$laneID])) $laneID = (int)key($lanePairs);

        /* 构建工单搜索表单，复用反馈下工单列表的搜索配置。Build the search form, reusing the search config of the ticket list. */
        $actionURL = $this->createLink('kanban', 'importTicket', "kanbanID=$kanbanID&regionID=$regionID&groupID=$groupID&columnID=$columnID&laneID=$laneID&selectedProductID=$selectedProductID&browseType=bySearch&param=myQueryID&recTotal=$recTotal&recPerPage=$recPerPage&pageID=$pageID");
        $this->ticket->buildSearchForm($queryID, $actionURL, $productID);

        /* 过滤掉当前泳道中已经导入的工单，避免重复导入。Filter out the tickets that have been imported into the current lane to avoid importing the same ticket repeatedly. */
        $importedTicketIdList = $this->kanban->getImportedObjectIdList($kanbanID, 'ticket', $regionID, $groupID, $laneID);

        $this->view->products          = array('all' => $this->lang->kanban->allProducts) + $this->loadModel('feedback')->getGrantProducts();
        $this->view->selectedProductID = $selectedProductID;
        $this->view->lanePairs         = $lanePairs;
        $this->view->laneID            = $laneID;
        $this->view->tickets2Imported  = $browseType == 'bysearch' ? $this->ticket->getBySearch($queryID, 'id_desc', $pager, $productID, 'noclosed|nodone', $importedTicketIdList) : $this->ticket->getTicketByProduct($productID, 'noclosed|nodone', 'id_desc', $pager, $importedTicketIdList);
        $this->view->users             = $this->loadModel('user')->getPairs('noletter');
        $this->view->pager             = $pager;
        $this->view->kanbanID          = $kanbanID;
        $this->view->regionID          = $regionID;
        $this->view->groupID           = $groupID;
        $this->view->columnID          = $columnID;

        $this->display();
    }

    /**
     * 设置卡片颜色。
     * Set a card's color.
     *
     * @param  int    $cardID
     * @param  string $color
     * @access public
     * @return string
     */
    public function setCardColor(int $cardID, string $color)
    {
        $this->kanban->updateCardColor($cardID, $color);
        if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

        $card     = $this->kanban->getCardByID($cardID);
        $callback = $this->kanban->getKanbanCallback($card->kanban, $card->region);
        return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
    }

    /**
     * 排序卡片。
     * Sort cards.
     *
     * @param  int    $kanbanID
     * @param  int    $laneID
     * @param  int    $columnID
     * @param  string $cards
     * @access public
     * @return void
     */
    public function sortCard(int $kanbanID, int $laneID, int $columnID, string $cards = '')
    {
        if(empty($cards)) return;

        $this->dao->update(TABLE_KANBANCELL)->set('cards')->eq(",$cards,")->where('kanban')->eq($kanbanID)->andWhere('lane')->eq($laneID)->andWhere('`column`')->eq($columnID)->exec();

        if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

        $lane     = $this->kanban->getLaneById($laneID);
        $callback = $this->kanban->getKanbanCallback($kanbanID, $lane->region);
        return $this->send(array('result' => 'success', 'callback' => $callback));
    }

    /**
     * 归档看板卡片。
     * Archive a card.
     *
     * @param  int    $cardID
     * @access public
     * @return void
     */
    public function archiveCard(int $cardID)
    {
        $this->kanban->archiveCard($cardID);
        if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

        return $this->send(array('result' => 'success', 'load' => true, 'closeModal' => true));
    }

    /**
     * 查看归档的卡片。
     * View archived cards.
     *
     * @param  int    $regionID
     * @access public
     * @return void
     */
    public function viewArchivedCard(int $regionID)
    {
        $region = $this->kanban->getRegionByID($regionID);

        $cards = $this->kanban->getCardsByObject('region', $regionID, '1');
        foreach($this->config->kanban->fromType as $fromType)
        {
            $cards = $this->kanban->getImportedCards($region->kanban, $cards, $fromType, 1, $regionID);
        }

        $this->view->kanban      = $this->kanban->getByID($region->kanban);
        $this->view->cards       = $cards;
        $this->view->users       = $this->loadModel('user')->getPairs('noletter|nodeleted');
        $this->view->userIdPairs = $this->user->getPairs('noletter|nodeleted|showid');
        $this->view->usersAvatar = $this->user->getAvatarPairs();

        $this->display();
    }

    /**
     * 还原看板卡片。
     * Restore a card.
     *
     * @param  int    $cardID
     * @access public
     * @return void
     */
    public function restoreCard(int $cardID)
    {
        $this->kanban->restoreCard($cardID);
        if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError(true)));

        return $this->send(array('result' => 'success', 'load' => true, 'closeModal' => true));
    }

    /**
     * 删除看板卡片。
     * Delete a card.
     *
     * @param  int    $cardID
     * @access public
     * @return void
     */
    public function deleteCard(int $cardID)
    {
        $card = $this->kanban->getCardByID($cardID);
        if(empty($card)) return $this->send(array('result' => 'fail', 'message' => $this->lang->notFound));

        /* 数据库改动统一由模型层处理。 */
        if(!$this->kanban->deleteCard($cardID)) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

        /* 回传整个区域的最新数据，列的在制品数量（cols[].cards）随之立即刷新。 */
        $callback = $this->kanban->getKanbanCallback($card->kanban, $card->region);
        return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'load' => true, 'callback' => $callback));
    }

    /**
     * 设置看板在制品限制。
     * Set WIP.
     *
     * @param  int    $columnID
     * @param  int    $executionID
     * @param  string $from kanban|execution
     * @access public
     * @return void
     */
    public function setWIP(int $columnID, int $executionID = 0, string $from = 'kanban')
    {
        $this->app->loadLang('story');
        $column = $this->kanban->getColumnById($columnID);
        if(!$column) return $this->send(array('result' => 'fail', 'load' => array('alert' => $this->lang->notFound, 'locate' => $this->createLink('execution', 'kanban', "executionID=$executionID"))));

        if($_POST)
        {
            $WIP = form::data($this->config->kanban->form->setWIP)->get();
            $this->kanban->setWIP($columnID, $WIP);
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            $this->loadModel('action')->create('kanbancolumn', $columnID, 'Edited', '', $executionID);

            if($from != 'kanban') return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => "refreshKanban()"));

            $region   = $this->kanban->getRegionByID($column->region);
            $callback = $this->kanban->getKanbanCallback($region->kanban, $region->id);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }

        $this->view->column = $column;
        $this->view->from   = $from;
        if($from != 'kanban') $this->view->status = zget($this->config->kanban->{$column->laneType . 'ColumnStatusList'}, $column->type);
        $this->display();
    }

    /**
     * 设置泳道。
     * Set lane info.
     *
     * @param  int    $laneID
     * @param  int    $executionID
     * @param  string $from kanban|execution
     * @access public
     * @return void
     */
    public function setLane(int $laneID, int $executionID = 0, string $from = 'kanban')
    {
        if($_POST)
        {
            $lane = form::data($this->config->kanban->form->setLane)->get();
            $this->kanban->setLane($laneID, $lane);
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            $this->loadModel('action')->create('kanbanlane', $laneID, 'Edited', '', $executionID);

            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'load' => true, 'closeModal' => true));
        }

        $lane = $this->kanban->getLaneById($laneID);
        if(!$lane) return $this->send(array('result' => 'fail', 'load' => array('alert' => $this->lang->notFound, 'locate' => $this->createLink('execution', 'kanban', "executionID=$executionID"))));

        $this->view->lane  = $lane;
        $this->view->from  = $from;

        $this->display();
    }

    /**
     * 编辑泳道名称。
     * Edit lane's name
     *
     * @param  int    $laneID
     * @param  int    $executionID
     * @param  string $from
     * @access public
     * @return void
     */
    public function editLaneName(int $laneID, int $executionID = 0, string $from = 'kanban')
    {
        if($_POST)
        {
            $lane = form::data($this->config->kanban->form->setLane)->remove('color')->get();
            $this->kanban->setLane($laneID, $lane);
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            $this->loadModel('action')->create('kanbanlane', $laneID, 'Edited', '', $executionID);

            if($this->config->vision == 'lite') return $this->send(array('result' => 'success', 'closeModal' => true, 'load' => true));

            $lane     = $this->kanban->getLaneById($laneID);
            if(!empty($lane->execution))
            {
                return $this->send(array(
                    'result'     => 'success',
                    'message'    => $this->lang->saveSuccess,
                    'closeModal' => true,
                    'callback'   => 'refreshKanban()'
                ));
            }

            $region   = $this->kanban->getRegionByID($lane->region);
            $callback = $this->kanban->getKanbanCallback($region->kanban, $region->id);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }

        $lane = $this->kanban->getLaneById($laneID);
        if(!$lane) return $this->send(array('result' => 'fail', 'load' => array('alert' => $this->lang->notFound, 'locate' => $this->createLink('execution', 'kanban', "executionID=$executionID"))));

        $this->view->lane = $lane;
        $this->view->from = $from;
        $this->display();
    }

    /**
     * Edit lane's color
     *
     * @param  int    $laneID
     * @param  int    $executionID
     * @param  string $from
     * @access public
     * @return void
     */
    public function editLaneColor(int $laneID, int $executionID = 0, string $from = 'kanban')
    {
        $method = $from === 'taskkanban' ? 'taskKanban' : 'kanban';
        $locate = $this->createLink('execution', $method, "executionID=$executionID");
        $lane   = $this->kanban->getLaneById($laneID);
        if(!$lane || $lane->deleted != '0')
        {
            return $this->send(array(
                'result' => 'fail',
                'load'   => array('alert' => $this->lang->notFound, 'locate' => $locate)
            ));
        }

        if($from === 'taskkanban')
        {
            if(empty($executionID)) $executionID = (int)$lane->execution;
            if((int)$lane->execution !== (int)$executionID || (int)$lane->region !== 0)
            {
                $taskKanbanLink = $this->createLink('execution', 'taskKanban', "executionID=$executionID");
                return $this->send(array(
                    'result' => 'fail',
                    'load'   => array('alert' => $this->lang->notFound, 'locate' => $taskKanbanLink)
                ));
            }
        }

        if($_POST)
        {
            $laneData = form::data($this->config->kanban->form->setLane)->remove('name')->get();
            $this->kanban->setLane($laneID, $laneData);
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            $this->loadModel('action')->create('kanbanlane', $laneID, 'Edited', '', $executionID);

            if($from === 'taskkanban')
            {
                $savedLane = $this->kanban->getLaneById($laneID);
                return $this->send(array(
                    'result'     => 'success',
                    'message'    => $this->lang->saveSuccess,
                    'closeModal' => true,
                    'callback'   => array(
                        'name'   => 'updateKanbanLaneColor',
                        'params' => array($laneID, $savedLane->color)
                    )
                ));
            }

            $lane     = $this->kanban->getLaneById($laneID);
            if(!empty($lane->execution))
            {
                return $this->send(array(
                    'result'     => 'success',
                    'message'    => $this->lang->saveSuccess,
                    'closeModal' => true,
                    'callback'   => 'refreshKanban()'
                ));
            }

            $region   = $this->kanban->getRegionByID($lane->region);
            $callback = $this->kanban->getKanbanCallback($region->kanban, $region->id);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }

        $this->view->lane  = $lane;
        $this->view->from  = $from;

        $this->display();
    }

    /**
     * 编辑看板列。
     * Set lane column info.
     *
     * @param  int $columnID
     * @param  int $executionID
     * @param  string $from kanban|execution
     * @access public
     * @return void
     */
    public function setColumn(int $columnID, int $executionID = 0, string $from = 'kanban')
    {
        $column = $this->kanban->getColumnByID($columnID);
        if(!$column)
        {
            $locate = $this->createLink('kanban', 'space');
            if($from === 'RDKanban') $locate = $this->createLink('execution', 'kanban', "executionID=$executionID");

            return $this->send(array(
                'result' => 'fail',
                'load'   => array(
                    'alert'  => $this->lang->notFound,
                    'locate' => $locate
                )
            ));
        }

        $region              = $from === 'RDKanban' ? false : $this->kanban->getRegionByID((int)$column->region);
        $kanban              = $region ? $this->kanban->getByID((int)$region->kanban) : false;
        /* 列背景色与泳道背景色共用设置背景色权限。 */
        $hasLaneColorPriv    = common::hasPriv('kanban', 'editLaneColor');
        $showBackgroundColor = $kanban && (int)($kanban->backgroundPattern ?? 0) === 0 && $hasLaneColorPriv;

        if($_POST)
        {
            $this->lang->kanban->name = $this->lang->kanbancolumn->name;
            $form             = form::data($this->config->kanban->form->setColumn);
            $canSetBackground = isset($_POST['backgroundColor']) && $showBackgroundColor;
            if(!$canSetBackground) $form->remove('backgroundColor');
            $formData = $form->get();
            $changes  = $this->kanban->updateColumn($columnID, $formData);
            if(dao::isError()) return $this->sendError(dao::getError());

            if($changes)
            {
                $actionID = $this->loadModel('action')->create('kanbancolumn', $columnID, 'edited', '', $executionID);
                $this->action->logHistory($actionID, $changes);
            }

            if($from == 'RDKanban') return $this->send(array('result' => 'success', 'closeModal' => true, 'callback' => "refreshKanban()"));

            $callback = $this->kanban->getKanbanCallback($region->kanban, $region->id);
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'closeModal' => true, 'callback' => $callback));
        }

        $this->view->canEdit             = $from === 'RDKanban' ? 0 : 1;
        $this->view->showBackgroundColor = $showBackgroundColor;
        $this->view->column              = $column;
        $this->display();
    }

    /**
     * 拖动看板卡片。
     * Ajax move card.
     *
     * @param  int    $cardID
     * @param  int    $fromColID
     * @param  int    $toColID
     * @param  int    $fromLaneID
     * @param  int    $toLaneID
     * @param  int    $executionID
     * @param  string $browseType
     * @param  string $groupBy
     * @param  int    $regionID
     * @param  string $orderBy
     * @access public
     * @return void
     */
    public function ajaxMoveCard(int $cardID = 0, int $fromColID = 0, int $toColID = 0, int $fromLaneID = 0, int $toLaneID = 0, int $executionID = 0, string $browseType = 'all', string $groupBy = '', int $regionID = 0, string $orderBy = '')
    {
        $fromColumn = $this->kanban->getColumnByID($fromColID);
        $toColumn   = $this->kanban->getColumnByID($toColID);
        /* 如果将需求卡片移动到已验证、验证失败列，可以弹窗填入备注。 */
        if($toColumn->laneType == 'story' && $fromColumn->type == 'developed' && in_array($toColumn->type, array('verified', 'rejected')) && empty($_POST))
        {
            $this->view->story = $this->loadModel('story')->fetchByID($cardID);
            return $this->display('story', 'verify');
        }

        $this->kanban->moveExecutionCard($executionID, $cardID, $fromColID, $toColID, $fromLaneID, $toLaneID, $browseType, $groupBy);

        if($toColumn->laneType == 'story' and in_array($toColumn->type, array('tested', 'verified', 'rejected', 'released', 'closed')))
        {
            $data        = new stdclass();
            $data->stage = $toColumn->type;
            if($toColumn->type == 'released')
            {
                $fromColumn = $this->kanban->getColumnByID($fromColID);
                if($fromColumn->type == 'closed') $data->status = 'active';
            }
            $this->dao->update(TABLE_STORY)->data($data)->where('id')->eq($cardID)->exec();
            $this->dao->update(TABLE_STORYSTAGE)->set('stage')->eq($toColumn->type)->where('story')->eq($cardID)->exec();

            $comment = isset($_POST['comment']) ? $this->post->comment : '';
            $this->loadModel('action')->create('story', $cardID, 'changedstorystage', $comment, "editStory|{$cardID}|{$data->stage}");
            if(isset($_POST['comment'])) return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'callback' => "refreshKanban()", 'closeModal' => true));
        }

        $taskSearchValue = $this->session->taskSearchValue ? $this->session->taskSearchValue : '';
        $rdSearchValue   = $this->session->rdSearchValue ? $this->session->rdSearchValue : '';
        if($regionID == 0)
        {
            list($kanbanGroup, $links) = $this->kanban->getExecutionKanban($executionID, $browseType, $groupBy, $taskSearchValue);
        }
        else
        {
            $kanbanGroup = $this->kanban->getRDKanban($executionID, $browseType, $orderBy, $regionID, $groupBy, $rdSearchValue);
        }
        echo json_encode($kanbanGroup);
    }

    /**
     * 获取看板左上角下拉菜单。
     * Ajax get kanban menu.
     *
     * @param  int    $kanbanID
     * @param  string $moduleName
     * @param  string $methodName
     * @access public
     * @return void
     */
    public function ajaxGetDropMenu(int $kanbanID, string $moduleName, string $methodName)
    {
        $kanbanIdList = $this->kanban->getCanViewObjects();
        $spacePairs   = $this->kanban->getSpacePairs('showClosed');

        $this->view->kanbanList = $this->dao->select('*')->from(TABLE_KANBAN)
            ->where('deleted')->eq('0')
            ->andWhere('id')->in($kanbanIdList)
            ->andWhere('space')->in(array_keys($spacePairs))
            ->fetchGroup('space');

        $this->view->kanbanID  = $kanbanID;
        $this->view->spaceList = $spacePairs;
        $this->view->module    = $moduleName;
        $this->view->method    = $methodName;
        $this->view->link      = $this->createLink('kanban', 'view', 'id={id}');
        $this->display();
    }

    /**
     * 获取区域中的泳道。
     * Ajax get lanes by region id.
     *
     * @param  int    $regionID
     * @param  string $type     all|story|task|bug
     * @param  string $field    otherLane|lane
     * @param  string $pageType
     * @access public
     * @return string
     */
    public function ajaxGetLanes(int $regionID, string $type = 'all', string $field = 'otherLane', string $pageType = '')
    {
        $lanes = $this->kanban->getLanePairsByRegion($regionID, $type);

        if($this->viewType == 'json') return print($lanes);

        $laneList = array();
        foreach($lanes as $laneID => $laneName) $laneList[] = array('value' => $laneID, 'text' => $laneName);

        if($pageType == 'batch') return $this->send($laneList);
        return print(json_encode(array('items' => $laneList, 'name' => $field)));
    }

    /**
     * 获取泳道的列。
     * Ajax get columns by lane id.
     *
     * @param  int    $laneID
     * @param  int    $cardID
     * @access public
     * @return string
     */
    public function ajaxGetColumns(int $laneID, int $cardID = 0)
    {
        $lane    = $this->kanban->getLaneByID($laneID);
        $columns = $this->kanban->getLaneColumns($lane, $cardID);

        $columnList = array();
        foreach($columns as $columnID => $column) $columnList[] = array('value' => $columnID, 'text' => $column->name);

        return print(json_encode($columnList));
    }

    /**
     * Ajax load space users.
     *
     * @param  int    $spaceID
     * @param  string $field team|whitelist|owner
     * @param  string $space all|space
     * @access public
     * @return string
     */
    public function ajaxLoadUsers(int $spaceID, string $field = '', string $type = 'space')
    {
        $space    = $this->kanban->getSpaceById($spaceID);
        $accounts = '';

        if(!empty($space) and $field == 'owner' and $type != 'all') $accounts = trim($space->owner) . ',' . trim($space->team);

        $users = $this->loadModel('user')->getPairs('noclosed|nodeleted', '', 0, $accounts);

        $userList = array();
        foreach($users as $account => $user) $userList[] = array('text' => $user, 'value' => $account, 'key' => $user . $account);

        return print(json_encode($userList));
    }

    /**
     * 保存当前区域到Session。
     * Ajax save regionID.
     *
     * @param  int    $regionID
     * @access public
     * @return void
     */
    public function ajaxSaveRegionID(int $regionID)
    {
        $this->session->set('regionID', $regionID, 'kanban');
    }

    /**
     * 获取排序的列表。
     * Ajax Get sort items.
     *
     * @param  string $objectType
     * @param  int    $objectID
     * @param  int    $regionID
     * @param  string $browseType
     * @access public
     * @return void
     */
    public function ajaxGetSortItems(string $objectType, int $objectID, int $regionID = 0, string $browseType = 'all')
    {
        $itemList = array();
        if($objectType == 'region')
        {
            $region      = $this->kanban->getRegionByID($objectID);
            $regionPairs = $this->kanban->getRegionPairs($region->kanban);
            foreach($regionPairs as $regionID => $regionName) $itemList[] = array('id' => $regionID, 'text' => $regionName);
        }
        else if($objectType == 'column')
        {
            $column      = $this->kanban->getColumnByID($objectID);
            $columnPairs = $this->kanban->getColumnPairsByGroup($column->group, $column->parent);
            foreach($columnPairs as $columnID => $columnName) $itemList[] = array('id' => $columnID, 'text' => $columnName);
        }
        else if($objectType == 'lane')
        {
            $lane      = $this->kanban->getLaneById($objectID);
            $lanePairs = $this->kanban->getLanePairsByGroup($lane->group);
            foreach($lanePairs as $laneID => $laneName) $itemList[] = array('id' => $laneID, 'text' => $laneName);
        }
        elseif($objectType === 'executionLane')
        {
            $execution = $this->loadModel('execution')->fetchByID($objectID);
            $isKanban  = $execution && !$execution->deleted && $execution->type === 'kanban';
            if(!$isKanban) return print('[]');

            $hasAccess  = $this->loadModel('common')->checkPrivByObject('execution', $objectID);
            $canSort    = common::hasPriv('kanban', 'sortGroup') && common::hasPriv('execution', 'kanban');
            $isSortable = in_array($browseType, $this->config->kanban->sortableBrowseTypes, true);
            if(!$hasAccess || !$canSort || !$isSortable) return print('[]');

            $region        = $this->kanban->getRegionByID($regionID);
            $isValidRegion = $region && (int)$region->deleted === 0
                && (int)$region->kanban === $objectID
                && (int)$region->space === 0;
            if(!$isValidRegion) return print('[]');

            $itemList = $this->kanban->getExecutionGroupSortItems(
                $objectID,
                $regionID,
                $browseType,
                (string)$this->app->user->account
            );
        }
        elseif($objectType === 'taskKanbanLane')
        {
            $execution = $this->loadModel('execution')->fetchByID($objectID);
            if(empty($execution) || !empty($execution->deleted)) return print('[]');

            $hasAccess  = $this->loadModel('common')->checkPrivByObject('execution', $objectID);
            $canSort    = common::hasPriv('kanban', 'sortLane') && common::hasPriv('execution', 'taskKanban');
            $isSortable = in_array($browseType, $this->config->kanban->sortableBrowseTypes, true);
            if(!$hasAccess || !$canSort || !$isSortable) return print('[]');

            $itemList = $this->kanban->getExecutionLaneSortItems(
                $execution,
                $browseType,
                (string)$this->app->user->account
            );
        }
        return print(json_encode($itemList));
    }

    /**
     * 获取空间的团队成员。
     * Ajax get space team memebers.
     *
     * @param  int    $spaceID
     * @access public
     * @return void
     */
    public function ajaxGetSpaceTeam(int $spaceID)
    {
        $space = $this->loadModel('kanban')->getSpaceById($spaceID);
        return print(json_encode($space->team ?? ''));
    }
}
