<?php
declare(strict_types=1);
/**
 * The control file of entry module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.cnezsoft.com)
 * @license     ZPL(http://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Gang Liu <liugang@cnezsoft.com>
 * @package     entry
 * @version     $Id$
 * @link        https://www.zentao.net
 */
class entry extends control
{
    /**
     * 接入禅道列表页面。
     * Browse entries.
     *
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function browse(string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 10, int $pageID = 1)
    {
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $this->view->title   = $this->lang->entry->common . $this->lang->hyphen . $this->lang->entry->list;
        $this->view->entries = $this->entry->getList($orderBy, $pager);
        $this->view->orderBy = $orderBy;
        $this->view->pager   = $pager;
        $this->display();
    }

    /**
     * API凭证列表页面。
     * Browse API tokens.
     *
     * @param  string $browseType
     * @param  string $orderBy
     * @param  int    $queryID
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function apiToken(string $browseType = 'all', string $orderBy = 'id_desc', int $queryID = 0, int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $browseTypes = array('all', 'active', 'expired', 'revoked', 'bysearch');
        if(!in_array($browseType, $browseTypes, true)) $browseType = 'all';
        $queryID = $browseType === 'bysearch' ? $queryID : 0;

        $actionURL = $this->createLink('entry', 'apitoken', "browseType=bysearch&orderBy={$orderBy}&queryID=myQueryID&recTotal=0&recPerPage={$pager->recPerPage}&pageID=1");
        $this->entry->buildApiTokenSearchForm($queryID, $actionURL);
        $searchQuery = $this->entry->getApiTokenSearchQuery($browseType, $queryID);

        $this->view->title      = $this->lang->entry->apiToken . $this->lang->hyphen . $this->lang->entry->apiTokenList;
        $this->view->tokens     = $this->entry->getApiTokenList($browseType, $orderBy, $searchQuery, $pager);
        $this->view->browseType = $browseType;
        $this->view->orderBy    = $orderBy;
        $this->view->queryID    = $queryID;
        $this->view->users      = $this->loadModel('user')->getPairs('noletter');
        $this->view->pager      = $pager;
        $this->display();
    }

    /**
     * 创建API凭证。
     * Create an API token.
     *
     * @access public
     * @return void
     */
    public function createApiToken()
    {
        if($_POST)
        {
            $tokenData    = form::data($this->config->entry->form->apiToken)->get();
            $neverExpires = !empty($tokenData->neverExpires);
            $expiresDate  = trim((string)$tokenData->expiresDate);
            if(!$neverExpires && $expiresDate === '')
            {
                return $this->send(array('result' => 'fail', 'message' => $this->lang->entry->apiTokenErrorList['token_expiry_required']));
            }
            if($neverExpires) $expiresDate = null;

            $service = $this->app->service('apitoken');
            $token   = $service->issue((string)$tokenData->account, (string)$this->app->user->account, $expiresDate);
            if($token === false)
            {
                $error   = $service->lastError();
                $message = zget($this->lang->entry->apiTokenErrorList, $error, $this->lang->entry->apiTokenCreateFailed);
                return $this->send(array('result' => 'fail', 'message' => $message));
            }

            helper::header('Cache-Control', 'no-store, no-cache, must-revalidate');
            helper::header('Pragma', 'no-cache');
            return $this->send(array
            (
                'result'     => 'success',
                'message'    => $this->lang->entry->apiTokenCreateSuccess,
                'closeModal' => true,
                'callback'   => array
                (
                    'name'   => 'showApiToken',
                    'params' => array($token, (string)$tokenData->account, $neverExpires ? $this->lang->entry->neverExpires : $expiresDate),
                ),
            ));
        }

        $this->view->title = $this->lang->entry->createApiToken . $this->lang->hyphen . $this->lang->entry->apiToken;
        $this->view->users = $this->loadModel('user')->getPairs('noletter|nodeleted|noclosed');
        $this->display();
    }

    /**
     * 撤销API凭证。
     * Revoke an API token.
     *
     * @param  int    $tokenID
     * @access public
     * @return void
     */
    public function revokeApiToken(int $tokenID)
    {
        $token = $tokenID > 0 ? $this->entry->getApiTokenByID($tokenID) : false;
        if(!$token) return $this->send(array('result' => 'fail', 'message' => $this->lang->entry->tokenNotFound));
        if($token->status !== 'active') return $this->send(array('result' => 'fail', 'message' => $this->lang->entry->tokenNotRevocable));
        if(!$this->entry->revokeApiToken($tokenID)) return $this->send(array('result' => 'fail', 'message' => $this->lang->entry->revokeFailed));

        return $this->send(array('result' => 'success', 'message' => $this->lang->entry->revokeSuccess, 'load' => true));
    }

    /**
     * 添加应用接入禅道。
     * Create an entry.
     *
     * @access public
     * @return void
     */
    public function create()
    {
        if($_POST)
        {
            if($this->post->freePasswd) unset($this->config->entry->form->create['account']);
            $entry = form::data($this->config->entry->form->create)
                ->setIF($this->post->allIP === 'on', 'ip', '*')
                ->add('createdBy', $this->app->user->account)
                ->add('createdDate', helper::now())
                ->remove('allIP')
                ->get();

            $id = $this->entry->create($entry);
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            $this->loadModel('action')->create('entry', $id, 'created');
            if($this->viewType == 'json') return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'id' => $id));
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'locate' => inlink('browse')));
        }

        $this->view->title = $this->lang->entry->common . $this->lang->hyphen . $this->lang->entry->create;
        $this->view->users = $this->loadModel('user')->getPairs('nodeleted|noclosed');
        $this->display();
    }

    /**
     * 编辑应用。
     * Edit an entry.
     *
     * @param  int    $id
     * @access public
     * @return void
     */
    public function edit(int $id)
    {
        if($_POST)
        {
            if($this->post->freePasswd) unset($this->config->entry->form->edit['account']);
            $entry = form::data($this->config->entry->form->edit)
                ->setIF($this->post->allIP === 'on', 'ip', '*')
                ->add('editedBy', $this->app->user->account)
                ->add('editedDate', helper::now())
                ->remove('allIP')
                ->get();

            $changes = $this->entry->update($id, $entry);
            if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

            if($changes)
            {
                $actionID = $this->loadModel('action')->create('entry', $id, 'edited');
                $this->action->logHistory($actionID, $changes);
            }
            return $this->send(array('result' => 'success', 'message' => $this->lang->saveSuccess, 'locate' => inlink('browse')));
        }

        $entry = $this->entry->getById($id);
        $this->view->title = $this->lang->entry->edit . $this->lang->hyphen . $entry->name;
        $this->view->users = $this->loadModel('user')->getPairs('nodeleted|noclosed');
        $this->view->entry = $entry;
        $this->display();
    }

    /**
     * 删除应用。
     * Delete an entry.
     *
     * @param  int    $id
     * @access public
     * @return void
     */
    public function delete(int $id)
    {
        $this->entry->delete(TABLE_ENTRY, $id);
        if(dao::isError()) return $this->send(array('result' => 'fail', 'message' => dao::getError()));

        return $this->send(array('result' => 'success', 'load' => true));
    }

    /**
     * 浏览日志。
     * Browse logs of an entry.
     *
     * @param  int    $id
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function log(int $id, string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $entry = $this->entry->getByID($id);
        $this->view->title   = $this->lang->entry->log . $this->lang->hyphen . $entry->name;
        $this->view->logs    = $this->entry->getLogs($id, $orderBy, $pager);
        $this->view->entry   = $entry;
        $this->view->orderBy = $orderBy;
        $this->view->pager   = $pager;
        $this->display();
    }
}
