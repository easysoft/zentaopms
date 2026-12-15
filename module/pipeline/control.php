<?php
declare(strict_types=1);

/**
 * The control file of pipeline of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）有限公司(ZenTao Software (Qingdao) Co., Ltd. www.cnezsoft.com)
 * @license     ZPL(http://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Yidong Wang <yidong@cnezsoft.com>
 * @package     pipeline
 * @version     $Id$
 * @property    pipelineZen   $pipelineZen
 * @property    pipelineModel $pipeline
 * @link        https://www.zentao.net
 */
class pipeline extends control
{
    /**
     * Construct
     *
     * @param  string $moduleName
     * @param  string $methodName
     * @access public
     * @return void
     */
    public function __construct($moduleName = '', $methodName = '')
    {
        parent::__construct($moduleName, $methodName);

        $this->projectID = isset($_GET['project']) ? $_GET['project'] : 0;
    }

    /**
     * 设置页面公共数据。
     * Common actions.
     *
     * @param  int    $spaceID
     * @access public
     * @return void
     */
    public function commonAction(int $spaceID = 0)
    {
        $menuSpaceID = empty($this->app->params['allRepo']) ? $spaceID : 0;
        $this->loadModel('space')->setMenu($menuSpaceID);

        $this->view->spaceID = $spaceID;
        $this->view->inSpace = !empty($menuSpaceID);
    }

    /**
     * 流水线列表。
     * Browse pipeline.
     *
     * @param  int    $space
     * @param  int    $repoID
     * @param  string $type
     * @param  string $queryID
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function browse(int $space = 0, int $repoID = 0, string $type = 'space', string $queryID = '', string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1, int $allRepo = 0)
    {
        $this->commonAction($space);

        if($repoID)
        {
            $this->pipelineZen->checkRepoEmpty();
            $repoID = $this->loadModel('repo')->saveState($repoID);

            /* Set session. */
            $this->loadModel('ci')->setMenu($repoID);

            unset($this->config->pipeline->search['fields']['repoID']);
            unset($this->config->pipeline->search['params']['repoID']);
        }
        else
        {
            $this->session->set('repoID', '');
        }

        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $queryID   = $type == 'bySearch' ? $queryID : 0;
        $actionURL = $this->createLink('pipeline', 'browse', "space={$space}&repoID={$repoID}&type=bySearch&queryID=myQueryID&orderBy={$orderBy}&recTotal={$pager->recTotal}&recPerPage={$pager->recPerPage}&pageID={$pager->pageID}");
        $this->pipelineZen->buildSearchForm($this->config->pipeline->search, $queryID, $actionURL);
        $pipelineQuery = $type == 'bySearch' ? $this->pipelineZen->getPipelineSearchQuery((int)$queryID) : '';

        $pipelineList = $this->pipeline->getList($space, $repoID, $type, $pipelineQuery, $orderBy, $pager);
        foreach($pipelineList as $pipeline)
        {
            $pipeline->desc = strip_tags($pipeline->desc);

            $vars     = json_decode($pipeline->variables);
            $showVars = false;
            if(empty($vars)) continue;
            foreach($vars as $var)
            {
                if(!empty($var->runtime))
                {
                    $showVars = true;
                    break;
                }
            }
            $pipeline->showVars = $showVars;
        }

        $this->view->title        = $this->lang->pipeline->common . $this->lang->hyphen . $this->lang->pipeline->browse;
        $this->view->repoID       = $repoID;
        $this->view->repo         = $this->loadModel('repo')->fetchByID($repoID);
        $this->view->orderBy      = $orderBy;
        $this->view->type         = $type;
        $this->view->queryID      = $queryID;
        $this->view->pager        = $pager;
        $this->view->pipelineList = $pipelineList;
        $this->view->users        = $this->loadModel('user')->getPairs('noletter|noclosed');

        $loadSpaces = $this->config->edition == 'gitfox' || commonModel::isDevopsHomeMenuPage();
        $this->view->spaces = $loadSpaces ? $this->loadModel('space')->getPairs() : array();

        $this->display();
    }

    /**
     * Create a pipeline.
     *
     * @param  int $spaceID
     * @param  int $repoID
     * @access public
     * @return void
     */
    public function create(int $spaceID = 0, int $repoID = 0)
    {
        if($_POST)
        {
            if($this->post->createType == 'copy' && !$this->post->existPipeline)
            {
                return $this->sendError(array('existPipeline' => sprintf($this->lang->error->notempty, $this->lang->pipeline->existPipeline)));
            }
            if($repoID) $repo = $this->loadModel('repo')->fetchByID($repoID);
            $pipeline = form::data($this->config->pipeline->form->create)
                ->add('createdBy', $this->app->user->account)
                ->add('repoID', $repoID)
                ->add('spaceID', ($repoID && !empty($repo)) ? $repo->spaceID : $spaceID)
                ->add('scope', $repoID ? 'repo' : 'space')
                ->add('status', 'draft')
                ->get();

            $pipelineID = $this->pipeline->create($pipeline);
            if(dao::isError()) return $this->sendError(dao::getError());

            $this->loadModel('action')->create('pipeline', $pipelineID, 'created');

            return $this->sendSuccess(array('load' => true));
        }

        $this->view->title          = $this->lang->pipeline->create;
        $this->view->existPipelines = $this->pipelineZen->getExistPipelines($repoID);

        $this->display();
    }

    /**
     * Edit a external pipeline.
     *
     * @param  int $id
     * @access public
     * @return void
     */
    public function edit(int $id, int $spaceID = 0, int $repoID = 0, string $type = '')
    {
        if($_POST)
        {
            $formData = form::data($this->config->pipeline->form->edit)
                ->add('editedBy', $this->app->user->account)
                ->add('editedDate', helper::now())
                ->get();

            /* 如果 defaultBranch 未提交，沿用数据库中已有的值。 */
            if(!isset($formData->defaultBranch) || $formData->defaultBranch === '')
            {
                $existPipeline = $this->pipeline->getByID($id);
                $formData->defaultBranch = $existPipeline ? $existPipeline->defaultBranch : '';
            }

            /* 从 POST 构建 customParam JSON。 */
            $paramKeys   = $this->post->paramKey;
            $paramValues = $this->post->paramValue;
            $paramKeys   = !empty($paramKeys) ? (array)$paramKeys : array();
            $paramValues = !empty($paramValues) ? (array)$paramValues : array();
            $customParam = new stdClass();
            foreach($paramKeys as $index => $key)
            {
                if(empty($key)) continue;
                if(preg_match('/[^a-zA-Z0-9_]/', $key))
                {
                    dao::$errors['paramKey'] = sprintf($this->lang->pipeline->invalidParamName, $key);
                    return $this->sendError(dao::getError());
                }
                $value = isset($paramValues[$index]) ? $paramValues[$index] : '';
                $customParam->$key = $value;
            }
            $formData->customParam = json_encode($customParam);

            $this->pipeline->update($id, $formData);
            if(dao::isError()) return $this->sendError(dao::getError());

            $pipeline = $this->pipeline->getByID($id);

            /* 如果流水线配置了事件触发器，则自动创建 webhook。 */
            if( $pipeline->engine == 'gitlab' && !empty($pipeline->providerID) && !empty($pipeline->externalPipeline))
            {
                $triggers = $this->pipeline->getTriggers($id);
                $trigger  = !empty($triggers) ? reset($triggers) : null;

                if($trigger && !empty($trigger->event))
                {
                    $provider = $this->loadModel('provider')->getByID((int)$pipeline->providerID);
                    if($provider && !empty($provider->url) && !empty($provider->token))
                    {
                        $entry = $this->loadModel('entry')->getByCode('gitfox');
                        $this->loadModel('gitlab')->addPushWebhook((string)$id, $entry->key, $provider->url, $provider->token, $pipeline->externalPipeline);
                    }
                }
            }

            if($type)
            {
                $locateUrl = $this->createLink('pipeline', 'browse', "spaceID={$spaceID}&repoID={$repoID}&type={$type}");
            }
            else
            {
                $locateUrl = $pipeline->repoID ? $this->createLink('pipeline', 'browse', "spaceID=0&repoID={$pipeline->repoID}&type=repo") : $this->createLink('pipeline', 'browse', "spaceID={$pipeline->spaceID}&type=space");
            }
            return $this->sendSuccess(array('locate' => $locateUrl));
        }

        $pipeline = $this->pipeline->getByID($id);
        if(empty($pipeline)) return $this->locate($this->createLink('pipeline', 'browse'));

        if($pipeline->repoID)
        {
            $this->commonAction();
            $this->loadModel('ci')->setMenu($pipeline->repoID);
        }
        else
        {
            $this->commonAction((int)$pipeline->spaceID);
        }

        $repo = $this->loadModel('repo')->getByID($pipeline->repoID);
        $branchList = array();
        if($repo)
        {
            $scm = $this->app->loadClass('scm');
            $scm->setEngine($repo);
            $branchList = $scm->branch();
        }

        $customParam = array();
        if(!empty($pipeline->customParam))
        {
            $customParam = json_decode($pipeline->customParam, true);
            if(!$customParam) $customParam = array();
        }

        if($type)
        {
            $cancelUrl = $this->createLink('pipeline', 'browse', "spaceID={$spaceID}&repoID={$repoID}&type={$type}");
        }
        else
        {
            $cancelUrl = $pipeline->repoID ? $this->createLink('pipeline', 'browse', "spaceID=0&repoID={$pipeline->repoID}&type=repo") : $this->createLink('pipeline', 'browse', "spaceID={$pipeline->spaceID}&type=space");
        }

        $triggers = $this->pipeline->getTriggers($id);

        $this->view->title       = $this->lang->pipeline->edit;
        $this->view->pipeline    = $pipeline;
        $this->view->repo        = $repo;
        $this->view->branchList  = $branchList;
        $this->view->customParam = $customParam;
        $this->view->cancelUrl   = $cancelUrl;
        $this->view->triggers    = $triggers;

        $this->display();
    }

    /**
     * 执行流水线。
     * Exec a pipeline.
     *
     * @param  int     $pipelineID
     * @access public
     * @return void
     */
    public function exec(int $pipelineID, int $space = 0, int $repoID = 0, $type = 'space', int $noVars = 0)
    {
        $pipeline  = $this->pipeline->getByID($pipelineID);
        $variables = $pipeline->variables;

        /* 弹窗预加载（GET）时不直接执行，等表单以 POST 提交后再执行，避免执行失败的提示被弹窗框架关闭。 */
        if($_POST || ($noVars && isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST'))
        {
            $formData = fixer::input('post')->get();
            $varPairs = array_column($variables, 'name', 'key');
            foreach($formData as $varKey => $varValue)
            {
                if(empty($varPairs[$varKey])) continue;
                if(!$varValue) dao::$errors[$varKey] = sprintf($this->lang->error->notempty, $varPairs[$varKey]);
            }
            foreach($variables as $var)
            {
                $varKey = $var->key;
                if(isset($formData->$varKey) || empty($var->value)) continue;
                $formData->$varKey = $var->value;
            }
            if(dao::isError()) return $this->sendError(dao::getError());

            $result = $this->pipeline->exec((int)$pipelineID, $formData);
            if(dao::isError())
            {
                $error = dao::getError();
                $error = isset($error['apiMessage']) ? $error['apiMessage'] : $this->lang->fail;
                return $this->sendError($error);
            }

            $this->loadModel('action')->create('pipeline', $pipelineID, 'executed');
            if($pipeline->engine == 'gitlab' || $pipeline->engine == 'jenkins')
            {
                $url = $this->createLink('pipeline', 'execution', "space={$space}&repoID={$repoID}&type={$type}&pipelineID={$pipelineID}");
            }
            else
            {
                $url = $this->createLink('pipeline', 'execView', "id={$result->id}&space={$space}&repoID={$repoID}&type={$type}");
            }
            return $this->sendSuccess(array('locate' => $url, 'message' => $this->lang->pipeline->execSuccess));
        }

        $repo = $this->loadModel('repo')->getByID($pipeline->repoID);
        if($repo)
        {
            $scm = $this->app->loadClass('scm');
            $scm->setEngine($repo);
        }

        $this->view->title      = $this->lang->pipeline->exec;
        $this->view->pipeline   = $pipeline;
        $this->view->variables  = $variables;
        $this->view->noVars     = $noVars;
        $this->view->branchList = $noVars ? array() : ($repo ? $scm->branch() : array());
        $this->display();
    }

    /**
     * ajax方式获取产品根据版本库。
     * AJAX: Get product by repo.
     *
     * @param  int    $repoID
     * @access public
     * @return string
     */
    public function ajaxGetProductByRepo(int $repoID)
    {
        $repo = $this->loadModel('repo')->getByID($repoID);
        if(empty($repo)) return print(json_encode(array(""=>"")));

        $product = $repo->product;
        if(strpos($product, ','))
        {
            /* Do not use `array_intersect()` here. */
            $productList     = explode(',', $product);
            $matchedProducts = array();
            $productPair     = $this->loadModel('product')->getPairs();
            foreach($productList as $productLeft)
            {
                foreach($productPair as $productRight => $productName)
                {
                    if($productLeft == $productRight) $matchedProducts[$productName] = $productRight;
                }
            }
            return print(json_encode($matchedProducts));
        }

        $productName = $this->loadModel('product')->getByID($repo->product)->name;
        echo json_encode(array($productName => $repo->product));
    }

    /**
     * ajax方式获取版本库分支列表。
     * Ajax get reference list function.
     *
     * @param  int    $repoID
     * @param  string $query
     * @access public
     * @return void
     */
    public function ajaxGetRefList(int $repoID, string $query = '')
    {
        $repo = $this->loadModel('repo')->getByID($repoID);
        $scm  = $this->app->loadClass('scm');
        $scm->setEngine($repo);
        $refList = $scm->branch($query, 'date_desc');

        $options = array();
        foreach($refList as $branch => $branchName)
        {
            $options[] = array('text' => $query ? zget($branchName, 'name', '') : $branchName, 'value' => $branch);
        }
        $this->send(array('result' => 'success', 'refList' => $options));
    }

    /**
     * ajax方式获取版本库列表根据引擎。
     * Ajax get repo list.
     *
     * @param  int    $engine
     * @access public
     * @return void
     */
    public function ajaxGetRepoList(int $engine)
    {
        $repoList  = $this->loadModel('repo')->getList($this->projectID);
        $repoPairs = array(0 => '');
        foreach($repoList as $repo)
        {
            if(empty($repo->synced)) continue;
            if($engine == 'gitlab')
            {
                if(strtolower($repo->SCM) == 'gitlab') $repoPairs[$repo->id] = $repo->name;
            }
            else
            {
                $repoPairs[$repo->id] = "[{$repo->SCM}] {$repo->name}";
            }
        }
        echo html::select('repo', $repoPairs, '', "class='form-control chosen'");
    }

    /**
     * ajax方式获取版本库类型。
     * Ajax get an repo type.
     *
     * @param  int    $repoID
     * @access public
     * @return void
     */
    public function ajaxGetRepoType(int $repoID)
    {
        $repo = $this->loadModel('repo')->getByID($repoID);
        $this->send(array('result' => 'success', 'type' => strtolower($repo->SCM), 'triggerByTag' => true));
    }

    /**
     * ajax检查该版本库是否已关联sonarqube。
     * Ajax check SonarQube linked by repoID.
     *
     * @param  int    $repoID
     * @access public
     * @return void
     */
    public function ajaxCheckSonarqubeLink(int $repoID, int $pipelineID = 0)
    {
        $repo = $this->loadModel('pipeline')->getSonarqubeByRepo(array($repoID), $pipelineID, true);

        foreach($repo as $linkRepo)
        {
            if($linkRepo->id == $pipelineID) $this->send(array('result' => 'success', 'message' => ''));
        }

        if(!empty($repo))
        {
            $message = $repo[$repoID]->deleted ? $this->lang->pipeline->pipelineIsDeleted : sprintf($this->lang->pipeline->repoExists, $repo[$repoID]->id . '-' . $repo[$repoID]->name);
            $this->send(array('result' => 'fail', 'message' => $message));
        }
        $this->send(array('result' => 'success', 'message' => ''));
    }

    /**
     * Ajax方式获取项目流水线信息。
     * Get pipelines by ajax.
     *
     * @param  int    $repoID
     * @param  bool   $isAjax
     * @access public
     * @return void
     */
    public function ajaxGetPipelines(int $repoID, bool $isAjax = true)
    {
        $repo = $this->loadModel('repo')->getByID($repoID);
        if(!$repo) return print(array());

        $scm = $this->app->loadClass('scm');
        $scm->setEngine($repo);
        $pipelines = $scm->pipelines();

        $options = array();
        foreach($pipelines as $pipeline) $options[] = array('text' => $pipeline->uid, 'value' => $pipeline->uid);

        if($isAjax) return $this->send(array('result' => 'success', 'data' => $options));
        return $options;
    }

    /**
     * AJAX: Import the pipeline from Pipeline Server into ZenTaoPMS
     *
     * @param  string|int $repoID
     * @return void
     */
    public function ajaxImportJobs(string|int $repoID)
    {
        if($this->pipeline->import($repoID)) $this->sendSuccess();
        $this->sendError(dao::isError() ? dao::getError() : 'fail');
    }

    /**
     * 导入流水线。
     * Import pipeline from CI server.
     *
     * @param  int    $repoID
     * @param  int    $providerID
     * @access public
     * @return void
     */
    public function import(int $repoID = 0, int $providerID = 0)
    {
        if($_POST)
        {
            $formConfig = $this->config->pipeline->form->import;
            $postProviderID = (int)($this->post->providerID ?: $providerID);
            if($postProviderID)
            {
                $postProvider = $this->loadModel('provider')->getByID($postProviderID);
                if($postProvider && $postProvider->type !== 'GitLab') $formConfig['pipeline']['required'] = true;
            }

            $formData = form::data($formConfig)
                ->setDefault('providerID', $providerID)
                ->get();
            $repo = $this->loadModel('repo')->getByID($repoID);
            if(!$repo) return $this->sendError($this->lang->pipeline->importFailed);

            $this->pipeline->importFromProvider($repo, $formData);
            if(dao::isError()) return $this->sendError(dao::getError());

            return $this->sendSuccess(array('locate' => $this->createLink('pipeline', 'browse', "spaceID=0&repoID={$repoID}&type=repo")));
        }

        $this->commonAction();

        if($repoID)
        {
            $this->loadModel('ci')->setMenu($repoID);
        }

        if(!$providerID)
        {
            $repo       = $this->loadModel('repo')->getByID($repoID);
            $providerID = $repo ? (int)$repo->providerID : 0;
        }

        $this->view->title = $this->lang->pipeline->common . $this->lang->hyphen . $this->lang->pipeline->importAction;

        $this->pipelineZen->buildImportForm($repoID, $providerID);
        $this->display();
    }

    /**
     * AJAX: 获取流水线信息。
     * Get pipeline info.
     *
     * @param  int $pipelineID
     * @access public
     * @return void
     */
    public function ajaxGetPipeline(int $pipelineID)
    {
        $pipeline = $this->pipeline->getByID($pipelineID);
        $this->send(array('result' => 'success', 'data' => $pipeline));
    }

    /**
     * 流水线执行列表。
     * Browse pipeline executions.
     *
     * @param  int    $space
     * @param  int    $repoID
     * @param  string $type
     * @param  int    $pipelineID
     * @param  string $queryID
     * @param  string $orderBy
     * @param  int    $recTotal
     * @param  int    $recPerPage
     * @param  int    $pageID
     * @access public
     * @return void
     */
    public function execution(int $space = 0, int $repoID = 0, string $type = 'space', int $pipelineID = 0, string $queryID = '', string $orderBy = 'id_desc', int $recTotal = 0, int $recPerPage = 20, int $pageID = 1)
    {
        $this->commonAction($space);

        if($repoID)
        {
            $this->pipelineZen->checkRepoEmpty();
            $repoID = $this->loadModel('repo')->saveState($repoID);

            /* Set session. */
            $this->loadModel('ci')->setMenu($repoID);

            unset($this->config->pipeline->execution->search['fields']['repoID']);
            unset($this->config->pipeline->execution->search['params']['repoID']);
        }
        else
        {
            $this->session->set('repoID', '');
        }

        $this->app->loadClass('pager', true);
        $pager = new pager($recTotal, $recPerPage, $pageID);

        $queryID   = $type == 'bySearch' ? $queryID : 0;
        $actionURL = $this->createLink('pipeline', 'execution', "space={$space}&repoID={$repoID}&type=bySearch&pipelineID={$pipelineID}&queryID=myQueryID&orderBy={$orderBy}&recTotal={$pager->recTotal}&recPerPage={$pager->recPerPage}&pageID={$pager->pageID}");
        $this->pipelineZen->buildSearchForm($this->config->pipeline->execution->search, $queryID, $actionURL);
        $executionQuery = $type == 'bySearch' ? $this->pipelineZen->getPipelineSearchQuery((int)$queryID, 'pipelineexecQuery') : '';

        $executionList = $this->pipeline->getExecutionList($space, $repoID, $type, $pipelineID, $executionQuery, $orderBy, $pager);
        foreach($executionList as $execution)
        {
            $execution->repo     = $execution->repo ? $execution->repo : '';
            $execution->duration = $this->pipeline->formatSeconds($execution->duration);
        }

        $this->view->title         = $this->lang->pipeline->common . $this->lang->hyphen . $this->lang->pipeline->execution;
        $this->view->repoID        = $repoID;
        $this->view->repo          = $this->loadModel('repo')->fetchByID($repoID);
        $this->view->orderBy       = $orderBy;
        $this->view->type          = $type;
        $this->view->queryID       = $queryID;
        $this->view->pager         = $pager;
        $this->view->executionList = $executionList;
        $this->view->users         = $this->loadModel('user')->getPairs('noletter|noclosed');
        $this->view->repos         = $this->repo->getRepoPairs('', 0, false);
        $this->view->canCancel     = $this->pipeline->hasCancelPriv();

        $this->display();
    }

    /**
     * 获取流水线信息。
     * Get pipeline info.
     *
     * @param  int $pipelineID
     * @access public
     * @return void
     */
    public function ajaxGetFlowInfo(int $pipelineID)
    {
        $pipeline = $this->pipeline->getById($pipelineID);
        if(!empty($pipeline) && !empty($pipeline->repoID) && $pipeline->scope == 'repo')
        {
            $repo = $this->loadModel('repo')->fetchByID($pipeline->repoID);

            $pipeline->repo     = $repo;
            $pipeline->repoName = $repo->name;
        }
        echo json_encode($pipeline);
    }

    /**
     * 修改流水线信息。
     * Edit pipeline info.
     *
     * @param  int $pipelineID
     * @access public
     * @return void
     */
    public function ajaxPostFlowInfo(int $pipelineID)
    {
        $formData = form::data($this->config->pipeline->form->flowInfo)->get();
        $this->pipeline->update($pipelineID, $formData);

        if(dao::isError()) return $this->sendError(dao::getError());

        $this->sendSuccess(array('load' => true));
    }

    /**
     * 获取步骤组。
     * Get step groups.
     *
     * @access public
     * @return void
     */
    public function ajaxGetStepGroups()
    {
        $stepGroups = $this->pipeline->getStepGroups();
        if(dao::isError())
        {
            $error = dao::getError();
            return $this->sendError(zget($error, 'apiMessage', 'api error'));
        }
        $groups = array();
        if(empty($stepGroups)) return $this->send(array('result' => 'success', 'data' => $groups));

        foreach($stepGroups as $group)
        {
            $object = new stdClass();
            $object->name  = $group->groupName;
            $object->alias = $group->desc;

            $tasks = array();
            foreach($group->plugins as $plugin)
            {
                $task = new stdClass();
                $task->name  = $plugin->name;
                $task->type  = $plugin->kind;
                $task->alias = $plugin->alias;
                $task->image = $this->config->webRoot . 'static/svg/pipeline-' . $plugin->name . '.svg';
                $tasks[] = $task;
            }
            $object->tasks = $tasks;
            $groups[] = $object;
        }

        $this->send(array('result' => 'success', 'data' => $groups));
    }

    /**
     * 获取步骤定义。
     * Get step schema.
     *
     * @param  string $stepName
     * @access public
     * @return void
     */
    public function ajaxGetStepSchema(string $stepName, int $pipelineID = 0, string $params = '')
    {
        $stepSchema = $this->pipeline->getStepSchema($stepName);
        if(dao::isError())
        {
            $error = dao::getError();
            return $this->sendError(zget($error, 'apiMessage', 'api error'));
        }

        $pipeline = $this->pipeline->fetchByID($pipelineID);
        $renderSchemaKeywords = $this->pipelineZen->renderSchemaKeywords($pipeline, $params);

        foreach($renderSchemaKeywords as $key => $link)
        {
            $stepSchema = str_replace('%%' . $key . '%%', $link, $stepSchema);
        }


        $schemaArtifactTypes = array('dockerArtifactLibTree' => 'container', 'fileArtifactLibTree' => 'file');
        foreach($schemaArtifactTypes as $mark => $type)
        {
            $token = '%%' . $mark . '%%';
            if(strpos($stepSchema, $token) === false) continue;

            $artifactLibItems = $this->pipelineZen->buildArtifactLibSchemaItems('space,repo', $type);
            $stepSchema       = str_replace('"' . $token . '"', json_encode($artifactLibItems), $stepSchema);
        }

        $this->send(array('result' => 'success', 'data' => $stepSchema));
    }

    /**
     * 更新流水线变量。
     * Update pipeline variables.
     *
     * @param  int $pipelineID
     * @access public
     * @return void
     */
    public function ajaxPostVars(int $pipelineID)
    {
        $variables = file_get_contents('php://input');
        if($variables)
        {
            $varList = json_decode($variables);

            $varCheckList = array();
            foreach($varList as $var)
            {
                if(isset($varCheckList[$var->key])) return $this->sendError(sprintf($this->lang->error->repeat, $this->lang->pipeline->flowApp->labels['env-key'], $var->key));
                $varCheckList[$var->key] = $var->name;
            }
            $object = new stdClass();
            $object->variables  = $variables;
            $object->editedBy   = $this->app->user->account;
            $object->editedDate = helper::now();
            $this->pipeline->updateContent($pipelineID, $object);
            if(dao::isError()) return $this->sendError(dao::getError());

            $this->sendSuccess(array('load' => true));
        }
        return $this->sendSuccess(array('load' => true));
    }

    /**
     * 修改流水线信息。
     * Edit pipeline content.
     *
     * @param  int $pipelineID
     * @param  string $type
     * @access public
     * @return void
     */
    public function ajaxEditPipeline(int $pipelineID, string $type = 'draft')
    {
        if($_POST)
        {
            $object = new stdClass();
            $object->data       = $this->post->data;
            $object->editedBy   = $this->app->user->account;
            $object->editedDate = helper::now();
            $this->pipeline->updateContent($pipelineID, $object);
            if(dao::isError()) return $this->sendError(dao::getError());

            $fullPipeline = $this->pipeline->fetchById($pipelineID);
            $pipeline = new stdClass();
            $pipeline->name       = $fullPipeline->name;
            $pipeline->status     = $type;
            $pipeline->editedBy   = $this->app->user->account;
            $pipeline->editedDate = helper::now();
            $this->pipeline->update($pipelineID, $pipeline);
            if(dao::isError()) return $this->sendError(dao::getError());
            if($type == 'active') $this->loadModel('action')->create('pipeline', $pipelineID, 'published');

            return $this->sendSuccess(array('load' => true));
        }

        return $this->sendError($this->lang->pipeline->notice->saveFailed);
    }

    /**
     * 更新流水线触发器.
     * Update pipeline triggers.
     *
     * @param  int $pipelineID
     * @access public
     * @return void
     */
    public function ajaxPostTrigger(int $pipelineID)
    {
        $triggers = file_get_contents('php://input');
        if($triggers)
        {
            $triggers = json_decode($triggers);

            $events = array();
            $cron   = array();
            foreach($triggers as $trigger)
            {
                if(empty($trigger->value) || empty($trigger->type)) continue;

                if($trigger->type == 'event')
                {
                    $events[] = $trigger->value;
                }
                elseif(!empty($trigger->time))
                {
                    list($hour, $minute) = explode(':', $trigger->time);
                    $cron[] = $trigger->type == 'week' ? sprintf('%s %s * * %s', $minute, $hour, $trigger->value) : sprintf('%s %s %s * *', $minute, $hour, $trigger->value);
                }
                else
                {
                    $cron[] = $trigger->type == 'week' ? "* * * * {$trigger->value}" : "* * {$trigger->value} * *";
                }
            }

            $pipeline = $this->pipeline->getByID($pipelineID);
            $repo     = $this->loadModel('repo')->fetchByID($pipeline->repoID);

            $triggerID = (int)zget($pipeline, 'triggerID', 0);

            $trigger = new stdClass();
            $trigger->trigger    = $events;
            $trigger->id         = $triggerID;
            $trigger->pipelineID = (int)$pipelineID;
            $trigger->cron       = $cron;
            $trigger->repoID     = empty($repo) ? 0 : (int)$repo->id;

            if($triggerID)
            {
                $trigger->editedBy   = $this->app->user->account;
                $trigger->editedDate = helper::now();
                $this->pipeline->apiUpdateTrigger((int)$pipelineID, $triggerID, $trigger);
            }
            else
            {
                $trigger->createdBy   = $this->app->user->account;
                $trigger->createdDate = helper::now();
                $this->pipeline->apiCreateTrigger((int)$pipelineID, $trigger);
            }
            if(dao::isError()) return $this->sendError(dao::getError());

            return $this->sendSuccess(array('load' => true));
        }
        return $this->sendSuccess(array('load' => true));
    }

    /**
     * AJAX: 获取触发器配置表单。
     * Get trigger configuration form.
     *
     * @param  int    $pipelineID
     * @param  string $triggerType
     * @access public
     * @return void
     */
    public function ajaxTriggerForm(int $pipelineID, string $triggerType = '')
    {
        $pipeline = $this->pipeline->getByID($pipelineID);
        if(empty($pipeline)) return $this->sendError('Pipeline not found');

        $this->view->pipeline    = $pipeline;
        $this->view->triggerType = $triggerType;

        $this->display();
    }

    /**
     * AJAX: 保存触发器配置。
     * Save trigger configuration.
     *
     * @param  int $pipelineID
     * @access public
     * @return void
     */
    public function ajaxSaveTrigger(int $pipelineID)
    {
        $pipeline = $this->pipeline->getByID($pipelineID);
        if(empty($pipeline)) return $this->sendError('Pipeline not found');

        $formData = fixer::input('post')->get();
        $type = $formData->type ?? '';

        /* Determine field and value based on trigger type. */
        $field = '';
        $value = '';
        if($type == 'event')
        {
            $field = 'event';
            $event = $formData->event ?? '';
            $value = is_array($event) ? implode(',', $event) : $event;
        }
        elseif($type == 'comment')
        {
            $field = 'comment';
            $value = $formData->comment ?? '';
        }
        elseif($type == 'week')
        {
            $field = 'cron';
            $weekDay = $formData->weekDay ?? '';
            $time    = $formData->time ?? '';

            if(empty($weekDay)) return $this->sendError(sprintf($this->lang->error->notempty, $this->lang->pipeline->triggerForm->weekDay));
            if(empty($time))    return $this->sendError(sprintf($this->lang->error->notempty, $this->lang->pipeline->triggerForm->time));

            list($hour, $minute) = explode(':', $time);
            $value = "{$minute} {$hour} * * {$weekDay}";
        }
        elseif($type == 'month')
        {
            $field = 'cron';
            $monthDay = $formData->monthDay ?? '';
            $time     = $formData->time ?? '';

            if(empty($monthDay)) return $this->sendError(sprintf($this->lang->error->notempty, $this->lang->pipeline->triggerForm->monthDay));
            if(empty($time))     return $this->sendError(sprintf($this->lang->error->notempty, $this->lang->pipeline->triggerForm->time));

            list($hour, $minute) = explode(':', $time);
            $value = "{$minute} {$hour} {$monthDay} * *";
        }

        if(empty($field) || $value === '') return $this->sendError($this->lang->pipeline->triggerForm->invalidData);

        /* Find existing trigger record or create a new one. */
        $triggers = $this->pipeline->getTriggers($pipelineID);
        if(!empty($triggers))
        {
            $trigger = current($triggers);
            $this->pipeline->updateTriggerField($trigger->id, $field, $value);
        }
        else
        {
            $trigger = new stdClass();
            $trigger->repoID      = (int)$pipeline->repoID;
            $trigger->pipelineID  = $pipelineID;
            $trigger->event       = '';
            $trigger->comment     = '';
            $trigger->cron        = '';
            $trigger->createdBy   = $this->app->user->account;
            $trigger->createdDate = helper::now();
            $trigger->editedBy    = $this->app->user->account;
            $trigger->editedDate  = helper::now();
            $trigger->deleted     = 0;
            $trigger->$field = $value;

            $this->pipeline->saveTrigger($trigger);
        }

        if(dao::isError()) return $this->sendError(dao::getError());

        /* Sync cron job to gitfox when field is cron. */
        if($field == 'cron')
        {
            $deleted = $this->pipeline->deleteTriggerCronJob($pipelineID, $pipeline->engine);
            if($deleted) $this->pipeline->addTriggerCronJob($pipelineID, $value, $pipeline->engine);
            if(dao::isError()) return $this->sendError(dao::getError());
        }

        return $this->sendSuccess(array('closeModal' => true, 'callback' => array('name' => 'refreshTriggerGroup')));
    }

    /**
     * AJAX: 删除触发器。
     * Delete a trigger.
     *
     * @param  int $triggerID
     * @access public
     * @return void
     */
    public function ajaxDeleteTrigger(int $triggerID, string $field = '')
    {
        if($field && in_array($field, array('event', 'cron', 'comment')))
        {
            $this->pipeline->updateTriggerField($triggerID, $field, '');
        }

        /* Sync delete cron job to gitfox. */
        if($field == 'cron')
        {
            $trigger  = $this->dao->select('`pipelineID`')->from(TABLE_PIPELINETRIGGER)->where('id')->eq($triggerID)->fetch();
            $pipeline = $trigger ? $this->pipeline->getByID((int)$trigger->pipelineID) : null;
            if($pipeline) $this->pipeline->deleteTriggerCronJob((int)$trigger->pipelineID, $pipeline->engine);
        }

        if(dao::isError()) return $this->sendError(dao::getError());
        return $this->sendSuccess(array('load' => true));
    }

    /**
     * 删除流水线。
     * delete a pipeline.
     *
     * @param  int $pipelineID
     * @access public
     * @return void
     */
    public function delete(int $pipelineID)
    {
        $this->pipeline->delete(TABLE_PIPELINE, $pipelineID);
        if(dao::isError()) return $this->sendError(dao::getError());
        $this->sendSuccess(array('message' => $this->lang->deleteSuccess, 'load' => true));
    }

    /**
     * 取消流水线执行。
     * Cancel pipeline execution.
     *
     * @param  int $executionID
     * @access public
     * @return void
     */
    public function cancel(int $executionID)
    {
        if(!$this->pipeline->cancel($executionID)) return $this->sendError(dao::getError());
        $this->sendSuccess(array('message' => $this->lang->pipeline->cancelSuccess, 'load' => true));
    }

    /**
     * 获取执行信息。
     * Get execution info.
     *
     * @param  int $execID
     * @access public
     * @return void
     */
    public function ajaxGetExecInfo(int $execID)
    {
        $response = $this->pipeline->apiGetExecInfo($execID);
        if(dao::isError()) return $this->sendError(dao::getError());

        $apiRoot = $this->loadModel('gitfox')->getApiRoot();
        if(empty($apiRoot)) return $this->send(array('result' => 'success', 'data' => $response));

        $response->sseBaseURL = sprintf($apiRoot->url, '/pipelines/' . $response->pipelineID . '/executions/' . $response->id . '/logstream');
        $this->send(array('result' => 'success', 'data' => $response));
    }

    /**
     * 查看执行详情。
     * View execution detail.
     *
     * @param  int    $execID
     * @access public
     * @return void
     */
    public function execView(int $id, int $space = 0, int $repoID = 0, $type = 'space')
    {
        $execution = $this->pipeline->getExecByID($id);
        $pipeline  = $this->pipeline->getByID(empty($execution) ? 0 : $execution->pipelineID);
        if(!empty($pipeline) && in_array($pipeline->engine, array('gitlab', 'jenkins')))
        {
            $this->locate($this->createLink('pipeline', 'ajaxExecLog', "id={$id}&space={$space}&repoID={$repoID}&type={$type}"));
        }

        $this->commonAction($space);
        if($repoID)
        {
            $this->pipelineZen->checkRepoEmpty();
            $repoID = $this->loadModel('repo')->saveState($repoID);

            /* Set session. */
            $this->loadModel('ci')->setMenu($repoID);
        }
        else
        {
            $this->session->set('repoID', '');
        }

        $this->view->title      = $this->lang->pipeline->pipeline . $this->lang->hyphen . $this->lang->pipeline->execView;
        $this->view->execution  = $execution;
        $this->view->pipeline   = $pipeline;
        $this->view->repoID     = $repoID;
        $this->view->type       = $type;
        $this->view->repo       = $this->loadModel('repo')->getByID($repoID);
        $this->view->canCancel  = $this->pipeline->hasCancelPriv();
        $this->view->canArrange = !empty($pipeline) && $this->pipeline->isClickable($pipeline, 'arrange') && common::hasPriv('pipeline', 'arrange', $pipeline);

        $this->display();
    }

    /**
     * 获取执行日志。
     * Get execution log.
     *
     * @param  int $pipelineID
     * @param  int $executionID
     * @param  int $stageID
     * @param  int $stepID
     * @access public
     * @return void
     */
    public function getLog(int $pipelineID, int $executionID, int $stageID, int $stepID)
    {
        $apiRoot = $this->loadModel('gitfox')->getApiRoot();
        $url = sprintf($apiRoot->url, "/pipelines/{$pipelineID}/executions/{$executionID}/logs/{$stageID}/{$stepID}");

        $response = json_decode(commonModel::http($url, null, array(), $apiRoot->header));
        $this->sendSuccess($response);
    }

    /**
     * 查看执行日志。
     * View execution log.
     *
     * @param  int    $id
     * @param  int    $space
     * @param  int    $repoID
     * @param  string $type
     * @access public
     * @return void
     */
    public function ajaxExecLog(int $id, int $space = 0, int $repoID = 0, $type = 'space')
    {
        $this->commonAction($space);
        if($repoID)
        {
            $this->pipelineZen->checkRepoEmpty();
            $repoID = $this->loadModel('repo')->saveState($repoID);

            /* Set session. */
            $this->loadModel('ci')->setMenu($repoID);
        }
        else
        {
            $this->session->set('repoID', '');
        }
        $execution = $this->pipeline->getExecByID($id);
        $pipeline  = $this->pipeline->getByID(empty($execution) ? 0 : $execution->pipelineID);

        $this->loadModel('gitlab');
        $this->loadModel('jenkins');
        if(!empty($execution->status) && !in_array($execution->status, array('created', 'pending')))
        {
            $engine   = $pipeline->engine;
            $provider = $this->loadModel('provider')->fetchByID($pipeline->providerID);
            if($engine) $execution->logs = $this->$engine->getLogs($execution->number, $pipeline->externalPipeline, $provider);
        }
        $logs = $execution->logs ? str_replace(array("\r\n", "\n"), "<br />", $execution->logs) : '';

        $this->view->title     = $this->lang->pipeline->pipeline . $this->lang->hyphen . $this->lang->pipeline->execView;
        $this->view->id        = $id;
        $this->view->execution = $execution;
        $this->view->pipeline  = $pipeline;
        $this->view->repoID    = $repoID;
        $this->view->type      = $type;
        $this->view->repo      = $this->loadModel('repo')->getByID($repoID);
        $this->view->space     = $space;
        $this->view->logs      = $execution->logs ? $logs : '';

        $this->display();
    }

    /**
     * 获取运行器。
     * Get runner.
     *
     * @access public
     * @return void
     */
    public function ajaxGetRunners()
    {
        $runners = $this->loadModel('runner')->getList();

        $runnerList = array();
        if(empty($runners)) return $runnerList;

        foreach($runners as $runner)
        {
            if(empty($runner->runtime)) continue;

            $runner->runtimeAction = $runner->runtime == 'Docker' ? $runner->runtime : $runner->os . ' ' . $runner->runtime;
            $runnerList[] = $runner;
        }
        $this->send(array('result' => 'success', 'data' => $runnerList));
    }

    /**
     * 编排一个流水线。
     * Arrange a pipeline.
     *
     * @param  int    $pipelineID
     * @access public
     * @return void
     */
    public function arrange(int $id, int $space = 0, int $repoID = 0, $type = 'space')
    {
        $this->commonAction($space);
        $fromApp = $this->app->tab;
        if($repoID)
        {
            $this->checkRepoEmpty();
            $repoID = $this->loadModel('repo')->saveState($repoID);

            /* Set session. */
            $this->loadModel('ci')->setMenu($repoID);
        }
        else
        {
            $this->session->set('repoID', '');
        }

        $this->view->title    = $this->lang->pipeline->pipeline . $this->lang->hyphen . $this->lang->pipeline->edit;
        $this->view->pipeline = $this->pipeline->getByID($id);
        $this->view->repoID   = $repoID;
        $this->view->type     = $type;
        $this->view->repo     = $this->loadModel('repo')->getByID($repoID);
        $this->view->fromApp  = $fromApp;

        $this->display();
    }

    /**
     * 获取代码库列表。
     * Get repo list.
     *
     * @param  int $spaceID
     * @access public
     * @return void
     */
    public function ajaxGetRepos(int $spaceID = 0)
    {
        $repos = $this->loadModel('gitfox')->apiGetRepos('', $spaceID);
        foreach($repos as $repo)
        {
            if($repo->scmType != 'git' || $repo->mirror) continue;

            $repoList[] = array('value' => $repo->gitURL, 'text' => $repo->name . ' [' . $repo->gitURL . ']', 'key' => $repo->name);
        }

        echo json_encode($repoList);
    }

    /**
     * 获取代码库下拉数据，value 为代码库ID。
     * Get repo picker items, the value of one item is the repo id.
     *
     * 与 ajaxGetRepos 的区别：value 是本地 ops_repo.id 而不是 git 地址，供需要 SCAN_REPO_ID 等数值参数的插件使用。
     * 过滤口径与 ajaxGetRepos 一致：只保留 git 库、排除镜像库，并按空间过滤（0 为不限）。
     *
     * @param  int    $spaceID 空间ID，0 为不限
     * @access public
     * @return void
     */
    public function ajaxGetRepoIDs(int $spaceID = 0)
    {
        $buildKeys = function(string $text): string
        {
            $pinyin = common::convert2Pinyin(array($text));
            return trim($text . ' ' . urldecode(zget($pinyin, $text, '')));
        };

        /* getRepoPairs 决定权限口径，getListByCondition 一次取回带 spaceID、scmType 的整行。 */
        $repoPairs = $this->loadModel('repo')->getRepoPairs();
        $repos     = array_intersect_key($this->loadModel('repo')->getListByCondition('', 0), $repoPairs);

        $repoItems = array();
        foreach($repos as $repoID => $repo)
        {
            if($repo->scmType != 'git' || $repo->mirror) continue;
            if($spaceID && (int)$repo->spaceID != $spaceID) continue;

            $repoItems[] = array(
                'text'  => $repo->name,
                'value' => (int)$repoID,
                'keys'  => $buildKeys($repo->name)
            );
        }

        echo json_encode($repoItems);
    }

    /**
     * 获取当前用户可访问的制品库树。
     * Get artifact lib picker tree items for step schema.
     *
     * 下拉数据源：以 空间/仓库 两级容器分组展示制品库，不含全局级(global)库。
     * The picker tree groups artifact libs by space/repo, excludes global libs.
     *
     * @param  string $scope 制品库作用域，逗号分隔，取值 space/repo，空为不限
     * @param  string $type  制品类型过滤，如 container(docker)/file，空为不限
     * @access public
     * @return void
     */
    public function ajaxGetArtifactLibs(string $scope = 'space,repo', string $type = 'container')
    {
        $items = $this->pipelineZen->buildArtifactLibSchemaItems($scope, $type);
        echo json_encode($items);
    }
}
