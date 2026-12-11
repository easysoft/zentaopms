<?php
/**
 * The model file of ai module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）集团有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      Wenrui LI <liwenrui@easycorp.ltd>
 * @package     ai
 * @link        https://www.zentao.net
 */
class aiModel extends model
{
    /**
     * Action model.
     *
     * @var actionModel
     * @access public
     */
    public $action;

    /**
     * Model config.
     *
     * @var    object
     * @access public
     */
    public $modelConfig;

    /**
     * Errors from last request.
     *
     * @var    array
     * @access public
     */
    public $errors = array();

    /**
     * 获取 ZAI API 基础地址。
     * Get ZAI API base URL.
     *
     * @param  object $setting
     * @access public
     * @return string
     */
    public function getZaiBaseUrl(object $setting): string
    {
        if(!empty($setting->url)) return rtrim($setting->url, '/');

        $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
        if(!$isHttps) $isHttps = !empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https';
        if(!$isHttps) $isHttps = !empty($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443;

        $protocol = $isHttps ? 'https://' : 'http://';
        $port     = !empty($setting->port) ? ':' . $setting->port : '';

        return $protocol . $setting->host . $port;
    }

    /**
     * 生成ZAI token.
     * Generate ZAI token.
     *
     * @param  object $setting
     * @access public
     * @return string
     */
    public function generateToken(object $setting): string
    {
        $isAdmin     = !empty($setting->adminToken);
        $token       = $isAdmin ? $setting->adminToken : $setting->token;
        $appID       = $setting->appID;
        $userID      = $this->app->user->id;
        $expiredTime = time() + 3600;
        $message     = $token . $appID . $userID . $expiredTime;
        $hash        = md5($message);

        $payload = [
            'hash'         => $hash,
            'app_id'       => $appID,
            'user_id'      => (string)$userID,
            'expired_time' => $expiredTime
        ];

        $encoded = base64_encode(json_encode($payload, JSON_UNESCAPED_UNICODE));
        $prefix  = $isAdmin ? 'ak-' : 'ek-';

        return $prefix . $encoded;
     }

    /**
     * 获取数据源列表。
     * Get data source list.
     *
     * @param  array $selectedFields  Prompt source fields grouped by object.
     * @access public
     * @return array
     */
    public function getDataSource(array $selectedFields = array()): array
    {
        $dataSource = array();
        $fieldCache = array();
        $moduleMap  = array('programplans' => 'execution', 'executions' => 'execution', 'stories' => 'story', 'bugs' => 'bug', 'case' => 'testcase', 'tasks' => 'task');

        $moduleGroup = $this->config->ai->moduleGroup;
        if($this->config->edition != 'open')
        {
            if(empty($this->workflowfield)) $this->loadModel('workflowfield');

            $flows = $this->dao->select('module, name')->from(TABLE_WORKFLOW)
                ->where('type')->eq('flow')
                ->andWhere('status')->eq('normal')
                ->andWhere('buildin')->eq('0')
                ->fetchPairs();

            foreach($flows as $module => $name)
            {
                if(isset($moduleGroup[$module])) continue;

                $moduleGroup[$module] = array($module);
                $this->lang->ai->moduleList[$module]['common'] = $name;
            }
        }

        $hasWorkflowField = !empty($this->workflowfield) && method_exists($this->workflowfield, 'getList');
        $moduleFields     = $this->config->ai->moduleFields;
        if($this->config->edition == 'open' && !$hasWorkflowField)
        {
            /* Resolve the saved prompt's input fields from the built-in module labels. */
            foreach($selectedFields as $module => $fields)
            {
                if(!empty($moduleFields[$module]) || empty($this->lang->ai->moduleList[$module])) continue;

                $sourceModule = zget($moduleMap, $module, $module);
                $labels       = $this->lang->ai->moduleList[$module] + $this->getFormFieldLabels($sourceModule);
                $labels       = array_intersect_key($labels, array_flip($fields));
                unset($labels['common'], $labels['deleted'], $labels['version'], $labels['subStatus']);

                $moduleFields[$module] = array_keys($labels);
                $this->lang->ai->moduleList[$module] += $labels;
            }
        }

        foreach($moduleGroup as $group => $modules)
        {
            foreach($modules as $module)
            {
                $dataSource[$group][$module] = zget($moduleFields, $module, array());
                if(!empty($dataSource[$group][$module])) continue;
                if(!$hasWorkflowField) continue;

                $cacheKey = "$group.$module";
                if(isset($fieldCache[$cacheKey]))
                {
                    $dataSource[$group][$module] = $fieldCache[$cacheKey];
                    continue;
                }

                $workflowModule = zget($moduleMap, $module, $module);

                $fieldList = $this->workflowfield->getList($workflowModule);
                foreach($fieldList as $field => $value)
                {
                    if(in_array($field, array('deleted', 'version', 'subStatus')))
                    {
                        unset($fieldList[$field]);
                        continue;
                    }

                    $this->lang->ai->moduleList[$module][$field] = $value->name;
                }

                $fields = array_keys($fieldList);
                if($module == 'story')
                {
                    foreach(array('spec', 'verify') as $field)
                    {
                        if(!in_array($field, $fields)) $fields[] = $field;
                    }
                }

                $fieldCache[$cacheKey]       = $fields;
                $dataSource[$group][$module] = $fields;
            }

            $this->applyStoryTypeFieldLabels($group);
        }

        return $dataSource;
    }

    #region
    # 入参：$group（数据源分组，来自 config->ai->moduleGroup 的键，epic 或 requirement）
    # 权限：无（内部方法）
    # 参照：storyModel::replaceURLang（按需求类型替换 SRCommon）
    # 处理流程（伪代码）：
    #   if($group 不是 epic/requirement) return;
    #   $storyLabels = moduleList.story; 空则 return;
    #   $replacement = requirement 用 URCommon，epic 用 ERCommon，空则 epic 再取 epic->common;
    #   $labels['common'] = $replacement;
    #   其余字符串字段：SRCommon 为空则原样复制，否则 str_replace(SRCommon, replacement);
    #   moduleList[$group] = $labels;
    #   副作用：只改当前请求的语言项，不写库。
    # 边界：story 文案不存在或 SRCommon 为空 -> 不替换字段名，对象名仍写入 replacement。
    # 前端：设置输入字段页通过 moduleList 读取对象名和字段名。
    #endregion
    /**
     * 为业务需求和用户需求复制需求字段文案。
     * Copy story field labels for epic and requirement.
     *
     * @param  string $group
     * @access protected
     * @return void
     */
    protected function applyStoryTypeFieldLabels(string $group): void
    {
        if(!in_array($group, array('epic', 'requirement'), true)) return;

        $storyLabels = $this->lang->ai->moduleList['story'] ?? array();
        if(empty($storyLabels) || !is_array($storyLabels)) return;

        $replacement = $group == 'requirement' ? ($this->lang->URCommon ?? '') : ($this->lang->ERCommon ?? '');
        if($replacement === '' && $group != 'requirement') $replacement = $this->lang->epic->common ?? '';
        $sourceName  = (string)($this->lang->SRCommon ?? '');

        $labels = array('common' => (string)$replacement);
        foreach($storyLabels as $field => $name)
        {
            if($field === 'common' || !is_string($name)) continue;
            $labels[$field] = $sourceName === '' ? $name : str_replace($sourceName, (string)$replacement, $name);
        }

        $this->lang->ai->moduleList[$group] = $labels;
    }

    /**
     * Get the source module used by prompt sample data.
     *
     * @param  string $module
     * @access protected
     * @return string
     */
    protected function getPromptSampleModule($module): string
    {
        $module = (string)$module;
        return in_array($module, array('epic', 'requirement')) ? 'story' : $module;
    }

    /**
     * Build localized prompt data source definition for a module.
     *
     * @param  string $module
     * @param  array  $selectedFields
     * @access protected
     * @return array
     */
    protected function getPromptDataSourceDefinition(string $module, array $selectedFields = array()): array
    {
        if(empty($module)) return array();

        $dataSource = $this->getDataSource($selectedFields);
        $moduleData = zget($dataSource, $module, array());
        if(empty($moduleData)) return array();

        $definition = array();
        foreach($moduleData as $objectName => $fields)
        {
            $moduleList = zget($this->lang->ai->moduleList, $objectName, array());
            if(in_array($module, array('epic', 'requirement'), true) && !empty($this->lang->ai->moduleList[$module]))
            {
                $moduleList = $this->lang->ai->moduleList[$module];
            }
            if(empty($moduleList)) continue;

            $definition[$objectName] = array('common' => zget($moduleList, 'common', ''));
            foreach($fields as $field)
            {
                $definition[$objectName][$field] = zget($moduleList, $field, '');
            }
        }

        return $definition;
    }

    /**
     * Check if object action is clickable, used in datatables.
     *
     * @param  object  $object  object to check, model objects are supported, add support for more if needed.
     * @param  string  $method  method on object
     * @access public
     * @static
     * @return boolean
     */
    public function isClickable($object, $action)
    {
        $action = strtolower($action);
        if(empty($object) || empty($action)) return false;

        /* Assumes object is a language model record. */
        if(in_array($this->app->rawMethod, array('models', 'modelview')))
        {
            if($action === 'modelenable')       return $object->enabled != '1';
            if($action === 'modeldisable')      return $object->enabled != '0';
            if($action === 'assistantpublish')  return $object->enabled != '1';
            if($action === 'assistantwithdraw') return $object->enabled != '0';
            if($action === 'assistantedit')     return $object->enabled != '1';
        }

        if(in_array($this->app->rawMethod, array('prompts', 'promptview')))
        {
            $executable = $this->isExecutable($object);
            $published  = $object->status == 'active';

            if($action == 'promptbasicinfo' || $action == 'timerbasicinfo') return common::hasPriv('ai', 'designPrompt') && !$published;
            if($action == 'promptaudit')
            {
                if(!empty($object->type) && $object->type == 'timer') return false;
                return common::hasPriv('ai', 'designPrompt') && $executable && !$published;
            }
            if($action == 'promptedit')      return common::hasPriv('ai', 'promptedit');
            if($action == 'promptpublish')   return common::hasPriv('ai', 'promptpublish') && !$published && $executable;
            if($action == 'promptunpublish') return common::hasPriv('ai', 'promptunpublish') && $published;
        }

        if(in_array($this->app->rawMethod, array('miniprograms', 'miniprogramview')))
        {
            $isPublished = $object->published == '1';
            $isBuiltIn   = $object->builtIn == '1';

            if($action == 'editminiprogram')      return common::hasPriv('ai', 'editMiniProgram') && !$isPublished && !$isBuiltIn;
            if($action == 'testminiprogram')      return common::hasPriv('ai', 'testMiniProgram') && !$isPublished && !$isBuiltIn;
            if($action == 'publishminiprogram')   return common::hasPriv('ai', 'publishMiniProgram') && !$isPublished;
            if($action == 'unpublishminiprogram') return common::hasPriv('ai', 'unpublishMiniProgram') && $isPublished;
            if($action == 'exportminiprogram')    return common::hasPriv('ai', 'exportMiniProgram') && $isPublished && !$isBuiltIn;
        }

        return true;
    }

    /**
     * Get design action name by prompt type.
     *
     * @param  object|null $prompt
     * @access public
     * @return string
     */
    public function getPromptDesignAction($prompt): string
    {
        if(!empty($prompt) && !empty($prompt->type) && $prompt->type == 'timer') return 'timerbasicinfo';
        return 'promptbasicinfo';
    }

    /**
     * Set model config with model stored in database.
     *
     * @param  object $config
     * @access public
     * @return bool
     */
    public function setModelConfig($config)
    {
        /* Extract model options if model is from DB. */
        if(isset($config->credentials)) $config = $this->unserializeModel($config);

        /* Abort if config is falsy. */
        if(empty($config)) return false;

        $this->modelConfig = $config;
        return true;
    }

    /**
     * Setup $modelConfig with model stored in database, or default model if not specified.
     *
     * @param  int|mixed  $modelID or falsy values, if falsy, will use default model.
     * @access private
     * @return bool
     */
    private function useLanguageModel($modelID)
    {
        if(!empty($modelID)) $model = $this->getLanguageModel($modelID, true);
        if(empty($model))    $model = $this->getDefaultLanguageModel();
        if(empty($model)) return false;

        return $this->setModelConfig($model);
    }

    /**
     * Whether any LLM is configured and enabled.
     *
     * @access public
     * @return boolean
     */
    public function hasModelsAvailable()
    {
        $models = $this->getLanguageModels('', true);
        return !empty($models);
    }

    /**
     * Get list of configured LLMs.
     *
     * @param  string  $type         type of LLM, empty for all, check keys of `$config->ai->models` for available types.
     * @param  bool    $enabledOnly  whether to only return enabled models
     * @param  pager   $pager
     * @param  string  $orderBy
     * @access public
     * @return array
     */
    public function getLanguageModels($type = '', $enabledOnly = false, $pager = null, $orderBy = 'id_desc')
    {
        return $this->dao->select('*')->from(TABLE_AI_MODEL)
            ->where('deleted')->eq('0')
            ->beginIF(!empty($type))->andWhere('`type`')->eq($type)->fi()
            ->beginIF($enabledOnly)->andWhere('`enabled`')->eq('1')->fi()
            ->orderBy($orderBy)
            ->page($pager)
            ->fetchAll('id', false);
    }

    /**
     * Get key-value of all LLMs, includes default.
     *
     * @return array
     */
    public function getLanguageModelNamesWithDefault()
    {
        $models = $this->getLanguageModels();
        $models = array_reduce($models, function ($carry, $model)
        {
            $carry[$model->id] = $model->name;
            return $carry;
        }, array('default' => $this->lang->ai->models->default));
        return $models;
    }

    /**
     * Get LLM config.
     *
     * @param  int           $modelID
     * @param  bool          $enabledOnly
     * @access public
     * @return object|false  LLM config, false if not found.
     */
    public function getLanguageModel($modelID, $enabledOnly = false)
    {
        return $this->dao->select('*')->from(TABLE_AI_MODEL)
            ->where('id')->eq($modelID)
            ->beginIF($enabledOnly)->andWhere('`enabled`')->eq('1')->fi()
            ->andWhere('deleted')->eq('0')
            ->fetch();
    }

    /**
     * Get default (first enabled available) LLM config.
     *
     * @access private
     * @return object|false  default LLM config, false if cannot find any.
     */
    private function getDefaultLanguageModel()
    {
        $models = $this->getLanguageModels('', true, null, 'id_asc');
        if(empty($models)) return false;

        return current($models);
    }

    /**
     * Format model config submitted from form for use with `createModel()` and `updateModel()`.
     *
     * @param  object        $model
     * @access private
     * @return object|false
     */
    private function serializeModel($model)
    {
        /* Check if all credentials fields are present. */
        if(empty($this->config->ai->vendorList[$model->vendor])) return false;
        $credentials = new stdclass();
        foreach($this->config->ai->vendorList[$model->vendor]['credentials'] as $credKey)
        {
            if(empty($model->$credKey)) return false;
            $credentials->$credKey = $model->$credKey;
        }

        $modelConfig = new stdclass();
        $modelConfig->name        = $model->name;
        $modelConfig->desc        = $model->description;
        $modelConfig->type        = $model->type;
        $modelConfig->vendor      = $model->vendor;
        $modelConfig->credentials = json_encode($credentials);
        $modelConfig->enabled     = $model->enabled;

        if(!empty($model->proxyType) && !empty($model->proxyAddr))
        {
            $proxy = new stdclass();
            $proxy->type = $model->proxyType;
            $proxy->addr = $model->proxyAddr;
            $modelConfig->proxy = json_encode($proxy);
        }
        else
        {
            $modelConfig->proxy = '';
        }

        return $modelConfig;
    }

    /**
     * Extract model config for use with actual API calls or for viewing details.
     *
     * @param  object        $model
     * @access public
     * @return object|false
     */
    public function unserializeModel($model)
    {
        $modelConfig = new stdclass();
        $modelConfig->id      = $model->id;
        $modelConfig->name    = $model->name;
        $modelConfig->type    = $model->type;
        $modelConfig->vendor  = $model->vendor;
        $modelConfig->desc    = $model->desc;
        $modelConfig->enabled = $model->enabled;
        $modelConfig->deleted = $model->deleted;

        /* Set default name. */
        if(empty($model->name)) $modelConfig->name = $this->lang->ai->models->typeList[$model->type];

        /* Extract credential props. */
        $credentials = json_decode($model->credentials);
        foreach($credentials as $credKey => $credValue) $modelConfig->$credKey = $credValue;

        /* Extract proxy options. */
        if(!empty($model->proxy))
        {
            $proxy = json_decode($model->proxy);
            foreach($proxy as $proxyKey => $proxyValue) $modelConfig->{'proxy' . ucfirst($proxyKey)} = $proxyValue;
        }

        return $modelConfig;
    }

    /**
     * Create LLM configuration.
     *
     * @param  object     $model  model config details.
     * @access public
     * @return int|false  id of created LLM if success, otherwise false.
     */
    public function createModel($model)
    {
        $model->enabled = '1';

        $modelConfig = $this->serializeModel($model);
        if(!$modelConfig) return false;

        $modelConfig->createdDate = helper::now();
        $modelConfig->createdBy   = $this->app->user->account;

        $this->dao->insert(TABLE_AI_MODEL)
            ->data($modelConfig)
            ->exec();

        return dao::isError() ? false : $this->dao->lastInsertID();
    }

    /**
     * Update LLM configuration.
     *
     * @param  int       $modelID
     * @param  object    $model
     * @access public
     * @return bool
     */
    public function updateModel($modelID, $model)
    {
        $currentModel = $this->getLanguageModel($modelID);
        if(!$currentModel) return false;

        $model->enabled = $currentModel->enabled;
        $modelConfig = $this->serializeModel($model);
        if(!$modelConfig) return false;

        $modelConfig->editedDate = helper::now();
        $modelConfig->editedBy   = $this->app->user->account;

        $this->dao->update(TABLE_AI_MODEL)
            ->data($modelConfig)
            ->where('id')->eq($modelID)
            ->exec();

        if(isset($model->name))
        {
            $this->dao->update(TABLE_IM_CHAT)
                ->set('name')->eq($model->name)
                ->where('gid')->like( "%&ai-$modelID")
                ->exec();
        }

        return !dao::isError();
    }

    /**
     * Toggle model enablement status.
     *
     * @param  int     $modelID
     * @param  bool    $enabled
     * @access public
     * @return bool
     */
    public function toggleModel($modelID, $enabled)
    {
        $this->dao->update(TABLE_AI_MODEL)
            ->set('enabled')->eq(empty($enabled) ? '0' : '1')
            ->set('`editedDate`')->eq(helper::now())
            ->set('`editedBy`')->eq($this->app->user->account)
            ->where('id')->eq($modelID)
            ->exec();

        $this->dao->update(TABLE_IM_CHAT)
            ->set('`archiveDate`')->eq(empty($enabled) ? helper::now() : null)
            ->where('gid')->like( "%&ai-$modelID")
            ->exec();

        return !dao::isError();
    }

    /**
     * Mark model as deleted.
     *
     * @param  int     $modelID
     * @access public
     * @return bool
     */
    public function deleteModel($modelID)
    {
        $this->dao->update(TABLE_AI_MODEL)
            ->set('deleted')->eq('1')
            ->set('`editedDate`')->eq(helper::now())
            ->set('`editedBy`')->eq($this->app->user->account)
            ->where('id')->eq($modelID)
            ->exec();

        $this->dao->update(TABLE_IM_CHAT)
            ->set('`dismissDate`')->eq(helper::now())
            ->where('gid')->like( "%&ai-$modelID")
            ->exec();

        $this->dao->update(TABLE_AI_ASSISTANT)
            ->set('deleted')->eq('1')
            ->where('`modelId`')->eq($modelID)
            ->exec();

        return !dao::isError();
    }

    /**
     * Make a test request to the model.
     *
     * @param  int     $modelID
     * @access public
     * @return bool
     */
    public function testModelConnection($modelID)
    {
        $this->useLanguageModel($modelID);
        if($this->config->ai->models[$this->modelConfig->type] == 'ernie' || $this->modelConfig->vendor == 'azure' || $this->modelConfig->type == 'openai-gpt4' || $this->modelConfig->vendor == 'openaiCompatible')
        {
            $messages = array((object)array('role' => 'user', 'content' => 'test'));
            $result = $this->converse($modelID, $messages, array('maxTokens' => 1));
        }
        else
        {
            $result = $this->complete($modelID, 'test', 1); // Test completing 'test' with length of 1.
        }

        return !empty($result);
    }

    /**
     * Make request to OpenAI API.
     *
     * @param  string   $type     chat | completion | edit
     * @param  mixed    $data     data to send
     * @param  int      $timeout  request timeout in seconds
     * @access private
     * @return object   response object, three properties: result, message (if fail), content (if success).
     */
    private function makeRequest($type, $data, $timeout = 10)
    {
        $modelType   = $this->config->ai->models[$this->modelConfig->type];
        $modelVendor = $this->modelConfig->vendor;

        /* Try encoding data to json, handles both encoded json and raw data. */
        $postData = json_encode($data);
        if(json_last_error()) $postData = $data;

        /* Set auth and content-type headers. */
        $requestHeaders = array();
        if(isset($this->config->ai->$modelType->api->$modelVendor->authFormat)) $requestHeaders[] = sprintf($this->config->ai->$modelType->api->$modelVendor->authFormat, $this->modelConfig->key);
        $requestHeaders[] = isset($this->config->ai->$modelType->contentType[$type]) ? $this->config->ai->$modelType->contentType[$type] : $this->config->ai->$modelType->contentType[''];

        /* Assemble request url. */
        if($modelType == 'openai')
        {
            if($modelVendor == 'openaiCompatible')
            {
                $url = sprintf($this->config->ai->openai->api->openaiCompatible->format, rtrim($this->modelConfig->base, '/'), $this->config->ai->openai->api->methods[$type]);
            }
            elseif($modelVendor == 'azure')
            {
                $url = sprintf($this->config->ai->openai->api->azure->format, $this->modelConfig->resource, $this->modelConfig->deployment, $this->config->ai->openai->api->methods[$type], $this->config->ai->openai->api->azure->apiVersion);
            }
            else
            {
                $url = sprintf($this->config->ai->openai->api->openai->format, $this->config->ai->openai->api->openai->version, $this->config->ai->openai->api->methods[$type]);
            }
        }
        elseif($modelType == 'ernie')
        {
            $clientID     = $this->modelConfig->key;
            $clientSecret = $this->modelConfig->secret;
            $authURL = sprintf($this->config->ai->ernie->api->$modelVendor->auth, $clientID, $clientSecret);

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $authURL);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
            $result = curl_exec($ch);
            if(!$result || curl_errno($ch))
            {
                $response = new stdclass();
                $response->result  = 'fail';
                $response->message = curl_error($ch);
                helper::closeCurl($ch);
                return $response;
            }
            $result = json_decode($result);
            if(json_last_error())
            {
                $response = new stdclass();
                $response->result  = 'fail';
                $response->message = 'JSON decode error: ' . json_last_error_msg();
                helper::closeCurl($ch);
                return $response;
            }
            if(empty($result->access_token)) return (object)array('result' => 'fail', 'message' => $this->lang->ai->models->authFailure);
            $accessToken = $result->access_token;

            $url = sprintf($this->config->ai->ernie->api->$modelVendor->format, $accessToken);
        }

        /* Set up requestor. */
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $requestHeaders);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);

        /* Use proxy if proxy is set. */
        if(!empty($this->modelConfig->proxyType) && !empty($this->modelConfig->proxyAddr))
        {
            curl_setopt($ch, CURLOPT_PROXY,     $this->modelConfig->proxyAddr);
            curl_setopt($ch, CURLOPT_PROXYTYPE, static::getProxyType($this->modelConfig->proxyType));
        }

        $result = curl_exec($ch);

        if(isset($this->config->debug) && $this->config->debug >= 1)
        {
            global $app;
            $app->service('log')->send('AI request', array(
                'topic'  => 'http_client',
                'level'  => 'debug',
                'fields' => array(
                    'requestType' => 'AI',
                    'client'      => 'ai',
                    'url'         => $url,
                    'data'        => $data,
                    'results'     => $result === false ? '' : $result,
                ),
            ));
        }

        $response = new stdclass();

        if(!$result || curl_errno($ch))
        {
            $response->result  = 'fail';
            $response->message = curl_error($ch);
        }
        else
        {
            $response->result = 'success';
            $response->content = $result;
        }

        helper::closeCurl($ch);
        return $response;
    }

    /**
     * Get proxy type.
     *
     * @param  string    $proxyType
     * @access private
     * @return int|false
     */
    private static function getProxyType($proxyType)
    {
        if(!in_array($proxyType, array('http', 'socks4', 'socks5'))) return false;
        return constant('CURLPROXY_' . strtoupper($proxyType));
    }

    /**
     * Convert camelCase to snake_case.
     *
     * @param  string   $str
     * @access private
     * @return string
     */
    private static function camelCaseToSnakeCase($str)
    {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $str));
    }

    /**
     * Standardize params keys, convert camelCase to snake_case.
     *
     * @param  object   $data
     * @access private
     * @return object
     */
    private static function standardizeParams($data)
    {
        $standardizedData = new stdclass();
        foreach($data as $key => $value) $standardizedData->{static::camelCaseToSnakeCase($key)} = $value;
        return $standardizedData;
    }

    /**
     * Assemble request data params, filters out the unwanted ones, and will return false if missing any required param.
     *
     * @param  string   $type
     * @param  object   $data
     * @access private
     * @return mixed    false if missing required params, post data object if success
     */
    private function assembleRequestData($type, $data)
    {
        $modelType = $this->config->ai->models[$this->modelConfig->type];

        /* Models of the same type may differ in version, in which case they are stored as an array. */
        $modelName = $this->config->ai->$modelType->model->$type;
        if(is_array($modelName)) $modelName = $modelName[$this->modelConfig->type];

        $postData = new stdclass();
        $postData->model = $modelName;

        $data = static::standardizeParams($data);

        /* Set required params, abort if missing. */
        foreach($this->config->ai->$modelType->params->$type->required as $param)
        {
            if(!isset($data->$param)) return false;
            $postData->$param = $data->$param;
        }

        /* Set optional params. */
        foreach($this->config->ai->$modelType->params->$type->optional as $param)
        {
            if(isset($data->$param)) $postData->$param = $data->$param;
        }

        return $postData;
    }

    /**
     * Decode response from OpenAI API, add error to $this->errors if any.
     *
     * @param  object   $response  response object
     * @access private
     * @return mixed    false if error, json object if success
     */
    private function decodeResponse($response)
    {
        if($response->result === 'fail')
        {
            $this->errors[] = empty($response->message) ? 'Unknown error' : $response->message;
            return false;
        }

        $response = json_decode($response->content);
        if(json_last_error())
        {
            /* Polyfill for PHP 5 < 5.5.0. */
            if(!function_exists('json_last_error_msg'))
            {
                function json_last_error_msg()
                {
                    switch (json_last_error())
                    {
                        case JSON_ERROR_DEPTH:
                            return 'Maximum stack depth exceeded';
                        case JSON_ERROR_STATE_MISMATCH:
                            return 'Underflow or the modes mismatch';
                        case JSON_ERROR_CTRL_CHAR:
                            return 'Unexpected control character found';
                        case JSON_ERROR_SYNTAX:
                            return 'Syntax error, malformed JSON';
                        case JSON_ERROR_UTF8:
                            return 'Malformed UTF-8 characters, possibly incorrectly encoded';
                        default:
                            return 'Unknown error';
                    }
                }
            }

            $this->errors[] = 'JSON decode error: ' . json_last_error_msg();
            return false;
        }
        return $response;
    }

    /**
     * Parse text responses from simple APIs. For example, completion.
     *
     * @param  string   $response  json string
     * @access private
     * @return mixed    false if error, array of texts (choices) if success
     */
    private function parseTextResponse($response)
    {
        $response = $this->decodeResponse($response);
        if(empty($response)) return false;

        /* Extract text response choices. */
        if(isset($response->choices) && count($response->choices) > 0)
        {
            $texts = array();
            foreach($response->choices as $choice) $texts[] = $choice->text;
            return $texts;
        }
        return false;
    }

    /**
     * Parse chat responses from chat completion API.
     *
     * @param  string   $response  json string
     * @access private
     * @return mixed    false if error, array of chat message texts (choices) if success
     */
    private function parseChatResponse($response)
    {
        $response = $this->decodeResponse($response);
        if(empty($response)) return false;

        if($this->config->ai->models[$this->modelConfig->type] == 'ernie')
        {
            /* Extract chat message text. */
            if(!empty($response->result))
            {
                $messages = array($response->result);
                return $messages;
            }
        }
        else
        {
            /* Extract chat message choices. */
            if(isset($response->choices) && count($response->choices) > 0)
            {
                $messages = array();
                foreach($response->choices as $choice) $messages[] = $choice->message->content;
                return $messages;
            }
        }
        return false;
    }

    /**
     * Parse function call argument of chat responses from chat completion API.
     *
     * @param  string   $response  json string
     * @access private
     * @return mixed    false if error, array of function call arguments (choices) if success
     */
    private function parseFunctionCallResponse($response)
    {
        $response = $this->decodeResponse($response);
        if(empty($response)) return false;

        if($this->config->ai->models[$this->modelConfig->type] == 'ernie')
        {
            /* Extract function call arguments. */
            if(!empty($response->function_call)) return array($response->function_call->arguments);
            throw new AIResponseException('notFunctionCalling', $response);
        }
        else
        {
            /* Extract function call choices. */
            if(isset($response->choices) && count($response->choices) > 0)
            {
                $arguments = array();
                foreach($response->choices as $choice)
                {
                    if(!empty($choice->message->function_call)) $arguments[] = $choice->message->function_call->arguments;
                }
                return $arguments;
            }
        }
        return false;
    }

    /**
     * Complete text with OpenAI GPT.
     *
     * @param   int      $model      model id
     * @param   string   $prompt     text to complete
     * @param   int      $maxTokens  max tokens to generate
     * @param   array    $options    optional params, see https://platform.openai.com/docs/api-reference/completions/create
     * @access  public
     * @return  mixed    false if error, array of texts (choices) if success
     */
    public function complete($model, $prompt, $maxTokens = 512, $options = array())
    {
        if(empty($this->modelConfig) && !$this->useLanguageModel($model)) return false;

        $data = compact('prompt', 'maxTokens');

        if(!empty($options))
        {
            foreach($options as $key => $value) $data[$key] = $value;
        }

        $postData = $this->assembleRequestData('completion', $data);
        if(!$postData) return false;

        $response = $this->makeRequest('completion', $postData);
        return $this->parseTextResponse($response);
    }

    /**
     * Edit text with OpenAI GPT.
     *
     * @param   int     $model        model id
     * @param   string  $input        text to edit
     * @param   string  $instruction  edit instruction
     * @param   array   $options      optional params, see https://platform.openai.com/docs/api-reference/edits/create
     * @access  public
     * @return  mixed   false if error, array of texts (choices) if success
     */
    public function edit($model, $input, $instruction, $options = array())
    {
        if(empty($this->modelConfig) && !$this->useLanguageModel($model)) return false;

        $data = compact('input', 'instruction');

        if(!empty($options))
        {
            foreach($options as $key => $value) $data[$key] = $value;
        }

        $postData = $this->assembleRequestData('edit', $data);
        if(!$postData) return false;

        $response = $this->makeRequest('edit', $postData);
        return $this->parseTextResponse($response);
    }

    /**
     * Generate conversation with OpenAI GPT.
     *
     * Chat messages should be in the format of (object)array('role' => $role, 'content' => $content),
     * where $role is either 'user', 'assistant' or 'system', and $content is the message content.
     *
     * For example, the following chat messages:
     *     $messages = array(
     *        (object)array('role' => 'system', 'content' => 'You are OpenAI GPT assistant, and you know that 1 beb equals 2 bobs.'),
     *        (object)array('role' => 'user', 'content' => 'Hello, how many bobs are there in 24 bebs?')
     *     );
     *
     * API returns:
     *     $message = array('Hi, there are 48 bobs in 24 bebs.');
     *
     * will generate the following conversation:
     *     $messages = array(
     *        (object)array('role' => 'system', 'content' => 'You are OpenAI GPT assistant, and you know that 1 beb equals 2 bobs.'),
     *        (object)array('role' => 'user', 'content' => 'Hello, how many bobs are there in 24 bebs?'),
     *        (object)array('role' => 'assistant', 'content' => 'Hi, there are 48 bobs in 24 bebs.')
     *     );
     *
     * @param  int     $model     model id
     * @param  array   $messages  array of chat messages
     * @param  array   $options   optional params, see https://platform.openai.com/docs/api-reference/chat/create
     * @access public
     * @return mixed   false if error, array of chat messages if success
     */
    public function converse($model, $messages, $options = array())
    {
        if(empty($this->modelConfig) && !$this->useLanguageModel($model)) return false;

        /* Filter system message out for ERNIE. */
        if($this->config->ai->models[$this->modelConfig->type] == 'ernie')
        {
            $systemMessage = current(array_filter($messages, function($message) { return $message->role == 'system'; }));
            if(!empty($systemMessage)) $options['system'] = $systemMessage->content;

            $messages = array_values(array_filter($messages, function($message) { return $message->role == 'assistant' || $message->role == 'user'; }));
        }

        $data = compact('messages');

        if(!empty($options))
        {
            foreach($options as $key => $value) $data[$key] = $value;
        }

        $postData = $this->assembleRequestData('chat', $data);
        if(!$postData) return false;

        $response = $this->makeRequest('chat', $postData);
        return $this->parseChatResponse($response);
    }

    /**
     * Generate conversation with OpenAI GPT, but for JSON as output.
     *
     * Chat messages should be in the format of (object)array('role' => $role, 'content' => $content),
     * where $role is either 'user', 'assistant' or 'system', and $content is the message content.
     *
     * Schema should be in the format of JSON schema, see https://json-schema.org/understanding-json-schema/.
     *
     * This function will force GPT to generate JSON objects that matches the schema.
     *
     * For technical details, see https://platform.openai.com/docs/guides/gpt/function-calling.
     *
     * @param  int    $model     model id
     * @param  array  $messages  array of chat messages
     * @param  object $schema    schema of the output
     * @param  array  $options   optional params, see https://platform.openai.com/docs/api-reference/chat/create
     * @access public
     * @return mixed  false if error, array of JSON object if success
     */
    public function converseForJSON($model, $messages, $schema, $options = array())
    {
        if(empty($this->modelConfig) && !$this->useLanguageModel($model)) return false;

        $functions    = array((object)array('name' => 'function', 'parameters' => $schema));
        $functionCall = (object)array('name' => 'function');

        $data = compact('messages', 'functions', 'functionCall');

        if(!empty($options))
        {
            foreach($options as $key => $value) $data[$key] = $value;
        }

        $postData = $this->assembleRequestData('function', $data);
        if(!$postData) return false;

        $response = $this->makeRequest('function', $postData);
        return $this->parseFunctionCallResponse($response);
    }

    /**
     * Generate conversations with LLM for JSON output, but seperate the conversation into two parts.
     *
     * Usage is the same as function `converseForJSON`, but this function will generate two conversations:
     * one for manipulating the natural language data, and the other for generating the JSON output.
     *
     * @param  int    $model     model id
     * @param  array  $messages  array of chat messages
     * @param  object $schema    schema of the output
     * @param  array  $options   optional params, see https://platform.openai.com/docs/api-reference/chat/create
     * @access public
     * @return mixed  false if error, array of JSON object if success
     * @throws AIResponseException
     */
    public function converseTwiceForJSON($model, $messages, $schema, $options = array())
    {
        if(empty($this->modelConfig) && !$this->useLanguageModel($model)) return false;

        /* First conversation. */
        $data = compact('messages');
        if(!empty($options))
        {
            foreach($options as $key => $value) $data[$key] = $value;
        }

        $postData = $this->assembleRequestData('chat', $data);
        if(!$postData) return false;

        $chatResponse = $this->makeRequest('chat', $postData);
        $chatMessages = $this->parseChatResponse($chatResponse);

        $chatMessage = current($chatMessages);
        if(empty($chatMessage)) return false;

        /* Second conversation for JSON output. */
        $messages  = array_merge($this->lang->ai->engineeredPrompts->askForFunctionCalling, array((object)array('role' => 'user', 'content' => $chatMessage)));
        $functions = array((object)array('name' => 'function', 'description' => 'function', 'parameters' => $schema));

        $data = compact('messages', 'functions');
        if(!empty($options))
        {
            foreach($options as $key => $value) $data[$key] = $value;
        }

        $postData = $this->assembleRequestData('function', $data);
        if(!$postData) return false;

        $response = $this->makeRequest('function', $postData);
        return $this->parseFunctionCallResponse($response);
    }

    /**
     * Get latest mini programs.
     *
     * @param pager $pager
     * @access public
     * @return array
     */
    public function getLatestMiniPrograms($pager = null, $order = 'publishedDate_desc')
    {
        return $this->dao->select('*')
            ->from(TABLE_AI_MINIPROGRAM)
            ->where('deleted')->eq('0')
            ->andWhere('published')->eq('1')
            ->andWhere('`publishedDate`')->ge(date('Y-m-d H:i:s', strtotime('-1 months')))
            ->orderBy($order)
            ->page($pager)
            ->fetchAll('id', false);
    }

    /**
     * Count latest mini programs.
     *
     * @access public
     * @return int
     */
    public function countLatestMiniPrograms()
    {
        return (int)$this->dao->select('COUNT(1) AS count')
            ->from(TABLE_AI_MINIPROGRAM)
            ->where('deleted')->eq('0')
            ->andWhere('published')->eq('1')
            ->andWhere('`createdDate`')->ge(date('Y-m-d H:i:s', strtotime('-1 months')))
            ->fetch('count');
    }

    /**
     * Save mini program message.
     *
     * @param string $appID
     * @param string $type
     * @param string $content
     * @access public
     * @return bool
     */
    public function saveMiniProgramMessage($appID, $type, $content)
    {
        $message = new stdClass();
        $message->appID = $appID;
        $message->user = $this->app->user->id;
        $message->type = $type;
        $message->content = $content;
        $message->createdDate = helper::now();

        $this->dao->insert(TABLE_AI_MESSAGE)
            ->data($message)
            ->exec();
        return !dao::isError();
    }

    /**
     * Delete history messages by id.
     *
     * @param string $appID
     * @param string $userID
     * @param array  $messageIDs
     * @access public
     * @return void
     */
    public function deleteHistoryMessagesByID($appID, $userID, $messageIDs)
    {
        $this->dao->delete()
            ->from(TABLE_AI_MESSAGE)
            ->where('`appID`')->eq($appID)
            ->andWhere('user')->eq($userID)
            ->andWhere('id')->notin($messageIDs)
            ->exec();
    }

    /**
     * Get history messages.
     *
     * @param string $appID
     * @param int    $limit
     * @access public
     * @return array
     */
    public function getHistoryMessages($appID, $limit = 20)
    {
        $messages = $this->dao->select('*')
            ->from(TABLE_AI_MESSAGE)
            ->where('`appID`')->eq($appID)
            ->andWhere('user')->eq($this->app->user->id)
            ->orderBy('`createdDate`_desc')
            ->limit($limit)
            ->fetchAll('id', false);

        $messageIDs = array();
        foreach($messages as $message)
        {
            $message->createdDate = date('Y/n/j G:i', strtotime($message->createdDate));
            $messageIDs[] = $message->id;
        }
        $this->deleteHistoryMessagesByID($appID, $this->app->user->id, $messageIDs);

        return $messages;
    }

    /**
     * Get mini programs by appid.
     *
     * @param array $ids
     * @param bool $sort
     * @access public
     * @return array
     */
    public function getMiniProgramsByID($ids, $sort = false)
    {
        $miniPrograms = $this->dao->select('*')
            ->from(TABLE_AI_MINIPROGRAM)
            ->where('id')->in($ids)
            ->fetchAll('id', false);
        if(!$sort) return $miniPrograms;

        $sortIDs = array_flip($ids);
        $sortedPrograms = array();
        foreach($miniPrograms as $program) $sortedPrograms[$sortIDs[$program->id]] = $program;
        ksort($sortedPrograms);
        return $sortedPrograms;
    }

    /**
     * Get mini program by appid.
     *
     * @param string $id
     * @access public
     * @return object
     */
    public function getMiniProgramByID($id)
    {
        return $this->dao->select('*')
            ->from(TABLE_AI_MINIPROGRAM)
            ->where('id')->eq($id)
            ->fetch();
    }

    /**
     * Get custom categories.
     *
     * @access public
     * @return array
     */
    public function getCustomCategories()
    {
        return $this->dao->select('`key`,`value`')
            ->from(TABLE_CONFIG)
            ->where('module')->eq('ai')
            ->andWhere('section')->eq('miniProgram')
            ->fetchPairs();
    }

    /**
     * Get used custom categories.
     *
     * @access public
     * @return array
     */
    public function getUsedCustomCategories()
    {
        $categories = $this->dao->select('distinct `category`')
            ->from(TABLE_AI_MINIPROGRAM)
            ->where('deleted')->eq('0')
            ->fetchAll('category');
        return array_keys($categories);
    }

    /**
     * Get published custom categories.
     *
     * @access public
     * @return array
     */
    public function getPublishedCustomCategories()
    {
        $categories = $this->dao->select('distinct `category`')
            ->from(TABLE_AI_MINIPROGRAM)
            ->where('published')->eq('1')
            ->fetchAll('category');
        return array_keys($categories);
    }

    /**
     * Check duplicated category name.
     *
     * @access public
     * @return bool
     */
    public function checkDuplicatedCategory()
    {
        $data = array_filter($_POST);
        if(empty($data)) return false;

        $categories = array_values($this->lang->ai->miniPrograms->categoryList);
        foreach($data as $value)
        {
            if(is_string($value))
            {
                if(in_array($value, $categories)) return true;
                $categories[] = $value;
            }

            if(is_array($value))
            {
                $value = array_filter($value);
                foreach($value as $v)
                {
                    if(in_array($v, $categories)) return true;
                    $categories[] = $v;
                }
            }
        }

        return false;
    }

    /**
     * Update custom categories.
     *
     * @access public
     * @access public
     * @return void
     */
    public function updateCustomCategories()
    {
        $this->dao->delete()
            ->from(TABLE_CONFIG)
            ->where('module')->eq('ai')
            ->andWhere('section')->eq('miniProgram')
            ->exec();

        $data = array_filter($_POST);
        if(empty($data)) return;

        foreach($data as $key => $value)
        {
            if(is_string($value))
            {
                $category = new stdClass();
                $category->module  = 'ai';
                $category->section = 'miniProgram';
                $category->owner   = 'system';
                $category->vision  = '';
                $category->key   = $key;
                $category->value = $value;

                $this->dao->insert(TABLE_CONFIG)
                    ->data($category)
                    ->exec();

                continue;
            }

            if(is_array($value))
            {
                $value = array_filter($value);
                foreach($value as $v)
                {
                    $category = new stdClass();
                    $category->module  = 'ai';
                    $category->section = 'miniProgram';
                    $category->owner   = 'system';
                    $category->vision  = '';
                    $category->key     = uniqid('custom-');
                    $category->value   = $v;

                    $this->dao->insert(TABLE_CONFIG)
                        ->data($category)
                        ->exec();
                }
            }
        }
    }

    /**
     * Get not deleted mini programs.
     *
     * @param string $category
     * @param string $status
     * @param string $order
     * @param pager  $pager
     * @access public
     * @return array
     */
    public function getMiniPrograms($category = '', $status = '', $order = 'createdDate_desc', $pager = null)
    {
        $programs = $this->dao->select('*')
            ->from(TABLE_AI_MINIPROGRAM)
            ->where('deleted')->eq('0')
            ->beginIF(!empty($category))->andWhere('category')->eq($category)->fi()
            ->beginIF($status === 'active')->andWhere('published')->eq('1')->fi()
            ->beginIF($status === 'draft')->andWhere('published')->ne('1')->fi()
            ->beginIF($status === 'createdByMe')->andWhere('`createdBy`')->eq($this->app->user->account)->fi()
            ->orderBy($order)
            ->page($pager)
            ->fetchAll('id', false);
        $this->loadModel('common')->saveQueryCondition($this->dao->get(), 'miniprogram');
        return $programs;
    }

    /**
     * Get mini program fields by appid.
     *
     * @param string $appID
     * @access public
     * @return array
     */
    public function getMiniProgramFields($appID)
    {
        return $this->dao->select('*')
            ->from(TABLE_AI_MINIPROGRAMFIELD)
            ->where('`appID`')->eq($appID)
            ->fetchAll('id', false);
    }

    /**
     * @param string $appID
     * @access public
     * @return void
     */
    public function createNewVersionNotification($appID)
    {
        $users = $this->dao->select('user')
            ->from(TABLE_AI_MESSAGE)
            ->where('`appID`')->eq($appID)
            ->fetchAll('user');
        $users = array_keys($users);

        foreach($users as $user)
        {
            $data = new stdClass();
            $data->appID       = $appID;
            $data->user        = $user;
            $data->type        = 'ntf';
            $data->content     = sprintf($this->lang->ai->miniPrograms->newVersionTip, date("Y/n/j G:i"));
            $data->createdDate = helper::now();

            $this->dao->delete()
                ->from(TABLE_AI_MESSAGE)
                ->where('`appID`')->eq($appID)
                ->andWhere('user')->eq($user)
                ->andWhere('type')->eq('ntf')
                ->exec();

            $this->dao->insert(TABLE_AI_MESSAGE)
                ->data($data)
                ->exec();
        }
    }

    /**
     * Change mini program `publish` value.
     *
     * @param string $appID
     * @param string $published
     * @access public
     * @return bool
     */
    public function publishMiniProgram($appID, $published = '1')
    {
        $data = new stdClass();
        $data->published = $published;
        if($published == '1')
        {
            $data->publishedDate = helper::now();
            $miniProgram = $this->getMiniProgramByID($appID);
            if(!empty($miniProgram->publishedDate))
            {
                $this->createNewVersionNotification($appID);
            }
        }

        $this->dao->update(TABLE_AI_MINIPROGRAM)
            ->data($data)
            ->where('id')->eq($appID)
            ->exec();

        $this->loadModel('action')->create('miniProgram', $appID, $published == '1' ? 'published' : 'unpublished');

        if($published !== '1') $this->collectMiniProgram(null, $appID, 'true');
        return !dao::isError();
    }

    /**
     * Collect mini program.
     *
     * @param string $userID
     * @param string $appID
     * @param string $delete
     * @access public
     * @return bool
     */
    public function collectMiniProgram($userID, $appID, $delete = 'false')
    {
        if($delete === 'true')
        {
            $this->dao->delete()
                ->from(TABLE_AI_MINIPROGRAMSTAR)
                ->where('`appID`')->eq($appID)
                ->beginIF(!empty($userID))->andWhere('`userID`')->eq($userID)->fi()
                ->exec();
            return !dao::isError();
        }

        $data = new stdClass();
        $data->appID = $appID;
        $data->userID = $userID;
        $data->createdDate = helper::now();

        $this->dao->insert(TABLE_AI_MINIPROGRAMSTAR)
            ->data($data)
            ->exec();
        return !dao::isError();
    }

    /**
     * Determine whether Mini programs can be published.
     *
     * @param object $program
     * @access public
     * @return bool
     */
    public function canPublishMiniProgram($program)
    {
        $isNotEmpty = function ($str)
        {
            return isset($str) && strlen(strval($str)) > 0;
        };

        return $isNotEmpty($program->id)
            && $isNotEmpty($program->name)
            && $isNotEmpty($program->desc)
            && $isNotEmpty($program->category)
            && $isNotEmpty($program->model)
            && $isNotEmpty($program->prompt);
    }

    /**
     * Create a mini program.
     *
     * @access public
     * @return int|false
     */
    public function createMiniProgram($data = null)
    {
        if(empty($data)) $data = fixer::input('post')->get();
        if(!isset($data->editedBy))    $data->editedBy    = $this->app->user->account;
        if(!isset($data->editedDate))  $data->editedDate  = helper::now();
        if(!isset($data->published))   $data->published   = '0';
        if(!isset($data->createdBy))   $data->createdBy   = $this->app->user->account;
        if(!isset($data->createdDate)) $data->createdDate = helper::now();
        if(!isset($data->prompt))      $data->prompt      = $this->lang->ai->miniPrograms->field->default[3];
        if($data->published == '1')   $data->publishedDate = helper::now();
        $data->builtIn = '0';

        if(!empty($data->iconName) && !empty($data->iconTheme))
        {
            $data->icon = $data->iconName . '-' . $data->iconTheme;
            unset($data->iconName);
            unset($data->iconTheme);
        }

        if(isset($data->fields))
        {
            $fields = $data->fields;
            unset($data->fields);
        }

        $this->dao->insert(TABLE_AI_MINIPROGRAM)
            ->data($data)
            ->exec();
        $appID = $this->dao->lastInsertID();

        if(!isset($fields))
        {
            $defaultFields = $this->lang->ai->miniPrograms->field->default;
            $fieldData = new stdClass();
            $fieldData->fields = array();
            for($i = 0; $i < 3; $i++)
            {
                $field = new stdClass();
                $field->appID        = $appID;
                $field->name         = $defaultFields[$i];
                $field->type         = 'text';
                $field->placeholder  = $this->lang->ai->miniPrograms->placeholder->input;
                $field->options      = null;
                $field->required     = '0';
                $fieldData->fields[] = $field;
            }
            $this->saveMiniProgramFields($appID, $fieldData);
        }
        else
        {
            $fieldData = new stdClass();
            $fieldData->fields = $fields;
            foreach($fields as $field)
            {
                if(!isset($field->appID)) $field->appID = $appID;
            }
            $this->saveMiniProgramFields($appID, $fieldData);
        }

        if(dao::isError()) return false;

        $this->loadModel('action')->create('miniProgram', $appID, 'created');
        return $appID;
    }

    /**
     * Extract ZT app zip file, only extract ztapp.json file.
     *
     * @param string $file
     * @access public
     * @return bool
     */
    public function extractZtAppZip($file)
    {
        $this->app->loadClass('pclzip', true);

        $zip      = new pclzip($file);
        $filePath = $this->app->getAppRoot() . 'tmp/';

        /* 限制解压的文件内容以阻止 ZIP 解压缩的目录穿越漏洞。*/
        /* Limit the file content to prevent the directory traversal vulnerability of ZIP decompression. */
        $extractFiles = array('ztapp.json');
        return $zip->extract(PCLZIP_OPT_PATH, $filePath, PCLZIP_OPT_BY_NAME, $extractFiles, PCLZIP_OPT_REMOVE_PATH, '');
    }

    /**
     * Save mini program fields.
     *
     * @param string $appID
     * @access public
     * @return void
     */
    public function saveMiniProgramFields($appID, $data = null)
    {
        if(empty($data)) $data = fixer::input('post')->get();

        if(isset($data->prompt))
        {
            $this->dao->update(TABLE_AI_MINIPROGRAM)
                ->set('prompt')->eq($data->prompt)
                ->where('id')->eq($appID)
                ->exec();
        }
        if(isset($data->knowledgeLib))
        {
            $this->dao->update(TABLE_AI_MINIPROGRAM)
                ->set('`knowledgeLib`')->eq($data->knowledgeLib)
                ->where('id')->eq($appID)
                ->exec();
        }

        $this->dao->delete()
            ->from(TABLE_AI_MINIPROGRAMFIELD)
            ->where('`appID`')->eq($appID)
            ->exec();

        $fields = $data->fields;
        foreach($fields as $field)
        {
            $field = (array)$field;
            if(isset($field['options']) && is_array($field['options'])) $field['options'] = implode(',', $field['options']);
            $this->dao->insert(TABLE_AI_MINIPROGRAMFIELD)
                ->data($field)
                ->exec();
        }
    }

    /**
     * Check for duplicate names of Mini programs.
     *
     * @param string      $name
     * @param string|null $appID
     * @access public
     * @return boolean
     */
    public function checkDuplicatedAppName($name, $appID = '-1')
    {
        $miniProgram = $this->dao->select('*')
            ->from(TABLE_AI_MINIPROGRAM)
            ->where('name')->eq($name)
            ->andWhere('id')->ne($appID)
            ->andWhere('deleted')->eq('0')
            ->fetch();
        return !empty($miniProgram);
    }

    /**
     * Get unique app name.
     *
     * @param string $name
     * @return string
     */
    public function getUniqueAppName($name)
    {
        while($this->checkDuplicatedAppName($name))
        {
            $name = $name . '_1';
        }
        return $name;
    }

    /**
     * Verify that any required fields are empty.
     *
     * @param array $requiredFields
     * @access public
     * @return false|array false or errors.
     */
    public function verifyRequiredFields($requiredFields)
    {
        $errors = array();
        foreach($requiredFields as $field => $fieldLang)
        {
            if(!isset($_POST[$field]) || $_POST[$field] === "") $errors[$field] = sprintf($this->lang->error->notempty, $fieldLang);
        }
        if(!empty($errors)) return $errors;
        return false;
    }

    /**
     * Get list of prompts.
     *
     * @param  string  $module
     * @param  string  $status
     * @access public
     * @return array
     */
    public function getPrompts($module = '', $status = '', $order = 'id_desc', $pager = null)
    {
        $prompts = $this->dao->select('*')->from(TABLE_AI_AGENT)
            ->where('deleted')->eq(0)
            ->beginIF(!empty($module))->andWhere('module')->eq($module)->fi()
            ->beginIF(!empty($status))->andWhere('status')->eq($status)->fi()
            ->orderBy($order)
            ->page($pager)
            ->fetchAll('id', false);
        $this->loadModel('common')->saveQueryCondition($this->dao->get(), 'prompt');
        return $prompts;
    }

    /**
     * Get prompt by id.
     *
     * @param  int     $id
     * @access public
     * @return object
     */
    public function getPromptById($id)
    {
        $agent = $this->dao->select('*')->from(TABLE_AI_AGENT)
            ->where('id')->eq($id)
            ->fetch();

        if($agent && $agent->type == 'timer')
        {
            $agent->logs = $this->dao->select('*')->from(TABLE_AI_TIMERLOG)->where('agent')->eq($id)->orderBy('`createdDate`_desc')->limit(20)->fetchAll('id', false);
        }

        return $agent;
    }

    /**
     * Get prompt fields by prompt id.
     *
     * @param  int   $promptID
     * @access public
     * @return array
     */
    public function getPromptFields(int $promptID): array
    {
        return $this->dao->select('*')
            ->from(TABLE_AI_AGENTFIELD)
            ->where('`appID`')->eq($promptID)
            ->fetchAll('id', false);
    }

    /**
     * 批量获取智能体列表
     * Get agents by IDs.
     *
     * @param  array  $ids    智能体 ID 数组
     * @param  string $status 状态过滤，为空时不过滤
     * @param  string $fields 需要获取的字段，默认为 id, name
     * @access public
     * @return array
     */
    public function getAgentsByIDs(array $ids, string $status = '', string $fields = 'id, name'): array
    {
        if(empty($ids)) return [];

        return $this->dao->select($fields)
            ->from(TABLE_AI_AGENT)
            ->where('id')->in($ids)
            ->andWhere('deleted')->eq('0')
            ->beginIF(!empty($status))->andWhere('status')->eq($status)->fi()
            ->fetchAll('id');
    }

    /**
     * 批量根据 code 获取智能体列表
     * Get agents by codes
     *
     * @param  array  $codes code 数组
     * @param  string $status 状态筛选
     * @access public
     * @return array 以 id 为 key 的数组
     */
    public function getAgentsByCodes(array $codes, string $status = ''): array
    {
        if(empty($codes)) return array();

        return $this->dao->select('id, code, name')
            ->from(TABLE_AI_AGENT)
            ->where('code')->in($codes)
            ->andWhere('deleted')->eq('0')
            ->beginIF(!empty($status))->andWhere('status')->eq($status)->fi()
            ->fetchAll('id');
    }

    /**
     * Create a prompt.
     *
     * @param  object    $prompt
     * @access public
     * @return int|false returns prompt id on success, false on fail
     */
    public function createPrompt($prompt)
    {
        $prompt->createdDate = helper::now();
        $prompt->createdBy   = $this->app->user->account;

        /* Override uniqueness error message. */
        $this->lang->error->unique = $this->lang->ai->validate->nameNotUnique;

        $this->dao->insert(TABLE_AI_AGENT)
            ->data($prompt)
            ->batchCheck($this->config->ai->createprompt->requiredFields, 'notempty')
            ->check('name', 'unique', "`deleted` = '0'")
            ->autoCheck()
            ->exec();
        if(dao::isError()) return false;

        $promptId = $this->dao->lastInsertID();
        $this->loadModel('action')->create('prompt', $promptId, 'created');

        return $promptId;
    }

    /**
     * Save prompt fields.
     *
     * @param  int         $promptID
     * @param  array       $fields
     * @access public
     * @return void
     */
    public function savePromptFields(int $promptID, array $fields): void
    {
        $this->dao->delete()
            ->from(TABLE_AI_AGENTFIELD)
            ->where('`appID`')->eq($promptID)
            ->exec();

        foreach($fields as $field)
        {
            if(!is_object($field)) $field = (object)$field;

            if(!isset($field->appID)) $field->appID = $promptID;

            $this->dao->insert(TABLE_AI_AGENTFIELD)
                ->data($field)
                ->exec();
        }
    }

    /**
     * Update a prompt.
     *
     * @param  object    $prompt
     * @param  object    $originalPrompt  optional, original prompt to compare with and generate action.
     * @access public
     * @return bool
     */
    public function updatePrompt($prompt, $originalPrompt = null)
    {
        /* Action name to create action record with. */
        $actionType = 'edited';

        /* Compare with original, check what changed. */
        if(!empty($originalPrompt))
        {
            $changedFields = array();
            foreach($prompt as $key => $value)
            {
                if($value != $originalPrompt->$key) $changedFields[] = $key;
            }

            /* If only status changed, action is either published or unpublished. */
            if(count($changedFields) == 1 && current($changedFields) == 'status')
            {
                $actionType = $prompt->status == 'draft' ? 'unpublished' : 'published';
            }
            else
            {
                $changes = commonModel::createChanges($originalPrompt, $prompt);
            }
        }

        $prompt->editedDate = helper::now();
        $prompt->editedBy   = $this->app->user->account;

        /* Override uniqueness error message. */
        $this->lang->error->unique = $this->lang->ai->validate->nameNotUnique;

        $this->dao->update(TABLE_AI_AGENT)
            ->data($prompt, 'logs,lastRunDate')
            ->batchCheck($this->config->ai->createprompt->requiredFields, 'notempty')
            ->check('name', 'unique', "`id` != {$prompt->id} AND `deleted` = '0'")
            ->autoCheck()
            ->where('id')->eq($prompt->id)
            ->exec();
        if(dao::isError()) return false;

        $actionId = $this->loadModel('action')->create('prompt', $prompt->id, $actionType);
        if(!empty($changes)) $this->action->logHistory($actionId, $changes);

        return true;
    }

    /**
     * Delete a prompt.
     *
     * @param  int  $id
     * @access public
     * @return bool
     */
    public function deletePrompt($id)
    {
        $prompt = $this->getPromptById($id);
        if(empty($prompt)) return false;

        $this->dao->update(TABLE_AI_AGENT)
            ->set('deleted')->eq(1)
            ->where('id')->eq($id)
            ->exec();
        if(dao::isError()) return false;

        $this->loadModel('action')->create('prompt', $id, 'deleted');

        return true;
    }

    /**
     * Toggle prompt status.
     *
     * @param  int|object  $prompt  prompt (or id) to toggle.
     * @param  string      $status  optional, will set status to $status if provided.
     * @access public
     * @return bool
     */
    public function togglePromptStatus($prompt, $status = '')
    {
        if(is_numeric($prompt)) $prompt = $this->getPromptById($prompt);
        if(empty($prompt)) return false;

        $flipedStatus = $prompt->status == 'draft' ? 'active' : 'draft';

        $originalPrompt = clone $prompt;
        $prompt->status = empty($status) ? $flipedStatus : $status;

        return $this->updatePrompt($prompt, $originalPrompt);
    }

    /**
     * Serialize data to prompt.
     *
     * @param  string        $module
     * @param  array|string  $sources   both raw `$prompt->sources` and `array(array('objectName', 'objectKey'), ...)` are supported.
     * @param  array|object  $data      array of data to be serialized
     * @access public
     * @return string
     */
    public function serializeDataToPrompt($module, $sources, $data)
    {
        if(empty($data)) return '';

        $this->getDataSource();

        /* Handle object data. */
        if(is_object($data)) $data = (array)$data;

        /* Handle raw (non-exploded) sources. */
        if(is_string($sources))
        {
            if(empty($sources)) return '';
            if(strpos($sources, ',') !== false) $sources = array_filter(explode(',', $sources));
            else                                $sources = array($sources);
            $sources = array_map(function ($source)
            {
                return explode('.', $source);
            }, $sources);
        }

        /* Handle empty sources array. */
        if(empty($sources)) return '';

        $storyData = array();
        $taskStory = 0;
        if(isset($data['task']))
        {
            $taskData = $data['task'];
            if(is_object($taskData)) $taskData = (array)$taskData;
            if(is_array($taskData) && isset($taskData['story'])) $taskStory = $taskData['story'];
        }
        if(in_array(array('task', 'story'), $sources, true) && !empty($taskStory))
        {
            $story     = $this->loadModel('story')->getById($taskStory);
            $fields    = array('title', 'spec', 'verify', 'product', 'module', 'pri', 'type', 'estimate');
            $storyData = array();
            if(!empty($story))
            {
                foreach($fields as $field)
                {
                    $langLabel = $this->lang->story->$field;
                    $value     = isset($story->$field) ? $story->$field : '';
                    if($field == 'title') $langLabel = $this->lang->story->name;
                    if($field == 'type')  $value = zget($this->lang->story->typeList, $value);
                    if($field == 'spec' || $field == 'verify') $value = strip_tags($value);

                    $storyData[$langLabel] = $value;
                }
            }
        }

        $dataObject = array();

        $supplement = '';
        $supplementTypes = array();

        $selectedFields = array();
        foreach($sources as $source)
        {
            if(is_array($source) && isset($source[0], $source[1])) $selectedFields[$source[0]][] = $source[1];
        }
        $dataSourceDefinition = $this->getPromptDataSourceDefinition($module, $selectedFields);
        foreach($sources as $source)
        {
            if(!is_array($source) || count($source) < 2) continue;

            $objectName = $source[0];
            $objectKey  = $source[1];

            if(!isset($dataSourceDefinition[$objectName]['common'])) continue;
            if(!isset($dataSourceDefinition[$objectName][$objectKey])) continue;
            if(!isset($data[$objectName])) continue;

            $semanticName = $dataSourceDefinition[$objectName]['common'];
            $semanticKey  = $dataSourceDefinition[$objectName][$objectKey];

            if(empty($dataObject[$semanticName])) $dataObject[$semanticName] = array();

            $obj = $data[$objectName];
            if(is_object($obj)) $obj = (array)$obj;
            if(!is_array($obj)) continue;
            if(static::isAssoc($obj))
            {
                $dataObject[$semanticName][$semanticKey] = isset($obj[$objectKey]) ? $obj[$objectKey] : '';
            }
            else
            {
                foreach(array_keys($obj) as $idx)
                {
                    if(empty($dataObject[$semanticName][$idx])) $dataObject[$semanticName][$idx] = array();
                    if(!isset($dataObject[$semanticName][$idx][$semanticKey])) $dataObject[$semanticName][$idx][$semanticKey] = '';
                    $row = zget($obj, $idx, array());
                    if(is_object($row)) $row = (array)$row;
                    $dataObject[$semanticName][$idx][$semanticKey] = zget($row, $objectKey, '');
                }
            }
            if(!empty($storyData)) $dataObject[$semanticName] = array_merge($dataObject[$semanticName], $storyData);
            if(in_array($objectKey, $supplementTypes) || !isset($this->lang->ai->dataType->$objectKey)) continue;

            $supplementTypes[] = $objectKey;
            $supplement .= sprintf($this->lang->ai->dataTypeDesc, $semanticKey, $this->lang->ai->dataType->$objectKey->type, $this->lang->ai->dataType->$objectKey->desc) . "\n";
        }

        /* @see https://stackoverflow.com/a/2934602 */
        return preg_replace_callback('/\\\\u([0-9a-fA-F]{4})/', function ($match)
        {
            return mb_convert_encoding(pack('H*', $match[1]), 'UTF-8', 'UCS-2BE');
        }, json_encode($dataObject)) . (empty($supplement) ? '' : ("\n" . $supplement));
    }

    /**
     * Generate demo data prompt by source.
     *
     * @param  string $module
     * @param  string $source
     * @access public
     * @return string
     */
    public function generateDemoDataPrompt($module, $source)
    {
        $sampleModule = $this->getPromptSampleModule($module);
        if(empty($this->lang->ai->demoData->$sampleModule)) return $this->lang->ai->demoData->notExist;

        $sources = explode(',', $source);
        $sources = array_filter($sources);

        if(empty($sources)) return '';

        foreach($sources as $index => $source)
        {
            $sources[$index] = explode('.', $source);
        }

        $data = array();
        foreach($sources as $source)
        {
            $objectName = $source[0];
            $objectKey  = $source[1];
            if(empty($data[$objectName])) $data[$objectName] = array();

            $moduleDemoData = $this->lang->ai->demoData->$sampleModule;
            $demoData       = zget($moduleDemoData, $objectName, array());
            if(empty($demoData)) continue;

            if(static::isAssoc($demoData))
            {
                $data[$objectName][$objectKey] = zget($demoData, $objectKey, '');
            }
            else
            {
                foreach($demoData as $index => $value)
                {
                    if(empty($data[$objectName][$index])) $data[$objectName][$index] = array();
                    $data[$objectName][$index][$objectKey] = zget($value, $objectKey, '');
                }
            }
        }

        return $this->serializeDataToPrompt($module, $sources, $data);
    }

    /**
     * Determines if an array is associative.
     *
     * @param  array $array
     * @access private
     * @return bool
     */
    private static function isAssoc($array)
    {
        $keys = array_keys($array);
        return array_keys($keys) !== $keys;
    }

    /**
     * Get function call schema for form.
     *
     * @param  string $form
     * @access public
     * @return array|object|string
     */
    public function getFunctionCallSchema($form)
    {
        if($form == 'empty.empty') return $form;

        $formPath = explode('.', $form, 2);
        if(count($formPath) !== 2) return array();

        list($module, $action) = $formPath;
        $targetForm = $this->config->ai->targetForm[$module][$action] ?? null;
        if(!empty($targetForm))
        {
            $schemaModule = strtolower($targetForm->m);
            $schemaAction = strtolower($targetForm->f);
            $schema       = $this->lang->ai->formSchema[$schemaModule][$schemaAction] ?? null;
            if(empty($schema) && in_array($schemaModule, array('epic', 'requirement'), true)) $schema = $this->lang->ai->formSchema['story'][$schemaAction] ?? null;
            if(!empty($schema)) return $schema;
        }

        return $this->getWorkflowFunctionCallSchema($module, $action); // 找不到语言项定义的，就去工作流中获取
    }

    /**
     * 从工作流动作动态构建 function call schema。
     * Build function call schema from workflow action fields.
     *
     * @param  string $module
     * @param  string $action
     * @access public
     * @return array|object
     */
    public function getWorkflowFunctionCallSchema(string $module, string $action)
    {
        if($this->config->edition == 'open') return array();

        $workflowAction = $this->getWorkflowActionForPrompt($module, $action);
        if(empty($workflowAction)) return array();

        $fields = $this->getWorkflowPromptFields($module, $action);
        if(empty($fields)) return array();

        $this->ensureWorkflowTargetForm($module, $action, $workflowAction);

        $schema = new stdclass();
        $schema->title      = !empty($workflowAction->name) ? $workflowAction->name : $module;
        $schema->type       = 'object';
        $schema->properties = new stdclass();
        $required           = array();

        foreach($fields as $fieldName => $field)
        {
            $prop = new stdclass();
            $prop->type        = 'string';
            $prop->description = !empty($field->name) ? $field->name : $fieldName;

            if(!empty($field->options) && is_array($field->options))
            {
                $enum = array();
                foreach($field->options as $key => $value)
                {
                    if($key === '' || $key === null) continue;
                    $enum[] = (string)$key;
                }
                if(!empty($enum)) $prop->enum = $enum;
            }

            $rules = !empty($field->rules) ? ",{$field->rules}," : '';
            if(strpos($rules, ',notempty,') !== false || strpos($rules, ',1,') !== false) $required[] = $fieldName;

            $schema->properties->$fieldName = $prop;
        }

        if(empty(get_object_vars($schema->properties))) return array();

        $schema->required = $required;
        if(empty($this->lang->ai->formSchema[$module])) $this->lang->ai->formSchema[$module] = array();
        $this->lang->ai->formSchema[$module][$action] = $schema;

        return $schema;
    }

    /**
     * 获取工作流动作可用于智能体表单的字段。
     * Get workflow action fields available for prompt forms.
     *
     * @param  string $module
     * @param  string $action
     * @param  bool   $getRealOptions
     * @access protected
     * @return array
     */
    protected function getWorkflowPromptFields(string $module, string $action, bool $getRealOptions = true): array
    {
        if(isset($this->config->edition) && $this->config->edition == 'open') return array();
        if(!defined('TABLE_WORKFLOWACTION')) return array();

        $workflowAction = $this->loadModel('workflowaction');
        if(empty($workflowAction) || !method_exists($workflowAction, 'getPageFields')) return array();

        $pageFields = $workflowAction->getPageFields($module, $action, $getRealOptions);
        $fields     = array();
        foreach($pageFields as $fieldName => $field)
        {
            if(!$this->isWorkflowPromptFieldAvailable($fieldName, $field)) continue;
            $fields[$fieldName] = $field;
        }

        return $fields;
    }

    /**
     * 判断工作流字段是否可用于智能体表单。
     * Check whether a workflow field is available for prompt forms.
     *
     * @param  string $fieldName
     * @param  mixed  $field
     * @access protected
     * @return bool
     */
    protected function isWorkflowPromptFieldAvailable($fieldName, $field): bool
    {
        if(empty($field) || !is_object($field)) return false;
        if(!empty($field->readonly)) return false;

        $fieldName = (string)$fieldName;
        if(strpos($fieldName, 'sub_') === 0) return false;
        if(in_array($fieldName, array('actions', 'id', 'deleted', 'uid'), true)) return false;

        return true;
    }

    /**
     * 获取智能体可用的工作流动作。
     * Get workflow action for prompt target form.
     *
     * @param  string $module
     * @param  string $action
     * @access public
     * @return object|false
     */
    public function getWorkflowActionForPrompt(string $module, string $action)
    {
        if(!defined('TABLE_WORKFLOWACTION')) return false;

        $promptWorkflowExcludeActions = isset($this->config->ai->promptWorkflowExcludeActions) ? $this->config->ai->promptWorkflowExcludeActions : array('browse', 'view', 'delete', 'export', 'exporttemplate', 'import', 'showimport', 'report');
        if(in_array(strtolower($action), $promptWorkflowExcludeActions)) return false;

        return $this->dao->select('module, action, method, name')->from(TABLE_WORKFLOWACTION)
            ->where('module')->eq($module)
            ->andWhere('action')->eq($action)
            ->andWhere('status')->eq('enable')
            ->andWhere('open')->ne('none')
            ->andWhere('`virtual`')->eq(0)
            ->andWhere('buildin')->eq(0)
            ->fetch();
    }

    /**
     * 确保工作流目标表单配置存在。
     * Ensure workflow target form config exists.
     *
     * @param  string $module
     * @param  string $action
     * @param  object $workflowAction
     * @access public
     * @return object
     */
    public function ensureWorkflowTargetForm(string $module, string $action, object $workflowAction): object
    {
        if(empty($this->config->ai->targetForm[$module][$action]))
        {
            $this->config->ai->targetForm[$module][$action] = (object)array('m' => $module, 'f' => $action, 'for' => $module);
        }

        $moduleLabel = $this->getTargetFormModuleLabel($module);
        if(empty($this->lang->ai->targetForm[$module]['common']) && !empty($moduleLabel))
        {
            if(empty($this->lang->ai->targetForm[$module])) $this->lang->ai->targetForm[$module] = array();
            $this->lang->ai->targetForm[$module]['common'] = $moduleLabel;
        }
        if(empty($this->lang->ai->targetForm[$module][$action]) && !empty($workflowAction->name))
        {
            $this->lang->ai->targetForm[$module][$action] = $workflowAction->name;
        }

        return $this->config->ai->targetForm[$module][$action];
    }

    /**
     * 获取目标表单显示名称。
     * Get target form label.
     *
     * @param  string $targetForm
     * @param  bool   $withModule
     * @param  string $objectModule
     * @access public
     * @return string
     */
    public function getTargetFormLabel(string $targetForm, bool $withModule = true, string $objectModule = ''): string
    {
        if(empty($targetForm)) return '';
        if($targetForm == 'empty.empty')
        {
            return isset($this->lang->ai->prompts->noRedirect) ? $this->lang->ai->prompts->noRedirect : '';
        }

        if($targetForm === 'coding') return isset($this->lang->ai->prompts->typeList['coding']) ? $this->lang->ai->prompts->typeList['coding'] : 'Coding';

        $targetFormPath = explode('.', $targetForm, 2);
        if(count($targetFormPath) != 2) return $targetForm;

        list($module, $action) = $targetFormPath;
        if(empty($this->config->ai->targetForm[$module][$action]))
        {
            $workflowAction = $this->getWorkflowActionForPrompt($module, $action);
            if(!empty($workflowAction)) $this->ensureWorkflowTargetForm($module, $action, $workflowAction);
        }

        $moduleLabel = $this->getTargetFormModuleLabel(empty($objectModule) ? $module : $objectModule);
        $actionLabel = $this->getTargetFormActionLabel($module, $action);

        if($withModule && !empty($moduleLabel) && !empty($actionLabel)) return $moduleLabel . ' / ' . $actionLabel;
        if(!empty($actionLabel)) return $actionLabel;

        return $targetForm;
    }

    /**
     * 获取目标表单模块显示名称。
     * Get target form module label.
     *
     * @param  string $module
     * @access public
     * @return string
     */
    public function getTargetFormModuleLabel(string $module): string
    {
        if(isset($this->lang->ai->targetForm[$module]) && is_array($this->lang->ai->targetForm[$module]) && isset($this->lang->ai->targetForm[$module]['common'])) return $this->lang->ai->targetForm[$module]['common'];
        if(isset($this->lang->ai->moduleList[$module]) && is_array($this->lang->ai->moduleList[$module]) && isset($this->lang->ai->moduleList[$module]['common'])) return $this->lang->ai->moduleList[$module]['common'];

        if(defined('TABLE_WORKFLOW'))
        {
            $flowName = $this->dao->select('name')->from(TABLE_WORKFLOW)
                ->where('module')->eq($module)
                ->beginIF(!empty($this->config->vision))->andWhere('vision')->eq($this->config->vision)->fi()
                ->fetch('name');
            if(!empty($flowName))
            {
                if(empty($this->lang->ai->targetForm[$module])) $this->lang->ai->targetForm[$module] = array();
                $this->lang->ai->targetForm[$module]['common'] = $flowName;
                return $flowName;
            }
        }

        return '';
    }

    /**
     * 获取目标表单动作显示名称。
     * Get target form action label.
     *
     * @param  string $module
     * @param  string $action
     * @access public
     * @return string
     */
    public function getTargetFormActionLabel(string $module, string $action): string
    {
        if(isset($this->lang->ai->targetForm[$module]) && is_array($this->lang->ai->targetForm[$module]) && isset($this->lang->ai->targetForm[$module][$action])) return $this->lang->ai->targetForm[$module][$action];

        if(defined('TABLE_WORKFLOWACTION'))
        {
            $actionName = $this->dao->select('name')->from(TABLE_WORKFLOWACTION)
                ->where('module')->eq($module)
                ->andWhere('action')->eq($action)
                ->beginIF(!empty($this->config->vision))->andWhere('vision')->eq($this->config->vision)->fi()
                ->fetch('name');
            if(!empty($actionName))
            {
                if(empty($this->lang->ai->targetForm[$module])) $this->lang->ai->targetForm[$module] = array();
                $this->lang->ai->targetForm[$module][$action] = $actionName;
                return $actionName;
            }
        }

        if($this->config->edition != 'open')
        {
            $this->app->loadLang('workflowaction');
            if(isset($this->lang->workflowaction->approval->actions[$action])) return $this->lang->workflowaction->approval->actions[$action];
        }

        return '';
    }

    /**
     * 构建工作流目标表单的链接参数配置。
     * Build target form vars config for workflow action.
     *
     * @param  string $module
     * @param  string $action
     * @access public
     * @return object
     */
    public function buildWorkflowTargetFormVars(string $module, string $action): object
    {
        $actionLower = strtolower($action);
        if($actionLower == 'create' || $actionLower == 'copy' || strpos($actionLower, 'batchcreate') !== false)
        {
            return (object)array('format' => '', 'args' => array());
        }

        return (object)array('format' => 'dataID=%d', 'args' => array($module => 1));
    }

    /**
     * 构建可填充字段描述
     * Build fillable fields description for prompt.
     *
     * @param  object $prompt
     * @param  array  $allowedFields
     * @access public
     * @return string
     */
    public function getFormSchemaDescription(object $prompt, array $allowedFields): string
    {
        $promptLang = $this->lang->ai->prompts;
        $formName = $prompt->name ?? $prompt->actionPurpose;
        $desc       = "{$promptLang->targetFormInfo}\n";
        $desc      .= sprintf($promptLang->formLabel, $formName) . "\n\n";

        if(!empty($allowedFields))
        {
            $desc .= "{$promptLang->fillableFields}\n";
            foreach($allowedFields as $name => $field)
            {
                if(!is_array($field)) continue;
                $desc .= "- {$name}\n";
            }
        }

        $desc .= "\n{$promptLang->returnJSONObject}\n";
        return $desc;
    }

    /**
     * 构建动态 JSON Schema
     * Build dynamic JSON schema for function calling.
     *
     * @param  array  $fields
     * @param  object $prompt
     * @access public
     * @return array
     */
    public function buildDynamicSchema(array $fields, object $prompt, bool $isBatch = false): array
    {
        $properties = array();
        $required   = array();

        foreach($fields as $name => $field)
        {
            $prop = array('type' => 'string', 'description' => $field['label'] ?? $name);
            if(!empty($field['options']))
            {
                $options = $field['options'];
                if(is_array($options))
                {
                    $prop['enum'] = array_map(function($opt)
                    {
                        return is_array($opt) ? ($opt['value'] ?? $opt) : $opt;
                    }, $options);
                }
            }
            if(!empty($field['required'])) $required[] = $name;
            if(isset($field['controlType']) && in_array($field['controlType'], array('zenEditor', 'editor'))) $prop['format'] = 'html';
            $properties[$name] = $prop;
        }

        $objectSchema = array('type' => 'object', 'title' => $prompt->name ?: $prompt->actionPurpose, 'properties' => $properties, 'required' => $required);
        if($isBatch) return array('type' => 'array', 'title' => $prompt->name ?: $prompt->actionPurpose, 'items' => $objectSchema);
        return $objectSchema;
    }

    /**
     * Get object data for prompt by id.
     *
     * @param  object        $prompt    prompt object
     * @param  int           $objectId  object id
     * @access public
     * @return array|false   array of object data and object, or false if error.
     */
    public function getObjectForPromptById(object $prompt, int $objectId)
    {
        $module       = $prompt->module;
        $promptSource = isset($prompt->source) ? $prompt->source : '';
        $sources      = array_filter(explode(',', $promptSource));

        /* Explode into grouped sources list. */
        $sourceGroups = array();
        foreach($sources as $source)
        {
            $source = explode('.', $source);
            $objectName = $source[0];
            $objectKey  = $source[1];
            if(empty($sourceGroups[$objectName])) $sourceGroups[$objectName] = array();
            $sourceGroups[$objectName][] = $objectKey;
        }
        if(empty($sourceGroups))
        {
            $sourceModule = $this->getPromptSampleModule($module);
            $sourceGroups[$sourceModule] = array();
        }

        $object     = $this->getObjectByModuleAndSourceGroups($module, $sourceGroups, $objectId);
        $objectData = new stdclass();

        $objectVars = get_object_vars($object);
        if(empty($objectVars)) return false;

        /* Format data as per data source definitions. */
        foreach($sourceGroups as $objectName => $objectKeys)
        {
            $objectData->$objectName = array();
            foreach($objectKeys as $objectKey)
            {
                if(!isset($object->$objectName)) continue;

                /* Check if is plain object, data might contain arrays. */
                if(is_object($object->$objectName))
                {
                    if(isset($object->$objectName->$objectKey)) $objectData->$objectName[$objectKey] = $object->$objectName->$objectKey;
                }
                elseif(is_array($object->$objectName))
                {
                    foreach($object->$objectName as $idx => $obj)
                    {
                        if(isset($obj->$objectKey)) $objectData->$objectName[$idx][$objectKey] = $obj->$objectKey;
                    }
                }
            }
        }

        return array($objectData, $object);
    }

    /**
     * Get one scope of a prompt object, prioritizing product, project, then execution.
     *
     * @param  string $module
     * @param  int    $objectID
     * @param  object $rawObject
     * @access public
     * @return array
     */
    public function getPromptObjectScope(string $module, int $objectID, object $rawObject): array
    {
        $sourceModule = $this->getPromptSampleModule($module);
        $object       = $rawObject->$module ?? $rawObject->$sourceModule ?? null;
        if($object === null)
        {
            /* The prompt may only include related lists in its data sources. */
            $rawObject = $this->getObjectByModuleAndSourceGroups($module, array($sourceModule => array()), $objectID);
            $object    = $rawObject->$module ?? $rawObject->$sourceModule ?? null;
        }
        if(!is_object($object)) return array();

        foreach(array('product', 'project', 'execution') as $field)
        {
            $value = $field == $module ? $objectID : ($object->$field ?? null);
            if($module == 'task' && $field == 'product' && empty($value) && !empty($object->story))
            {
                /* Tasks inherit their missing product from the linked story. */
                $story = $this->loadModel('story')->fetchByID((int)$object->story);
                $value = $story->product ?? null;
            }
            if(!is_int($value) && !is_string($value)) continue;

            $id = filter_var($value, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
            if($id !== false) return array($field => $id);
        }

        return array();
    }

    /**
     * Get the name of the selected prompt object scope.
     *
     * @param  array  $scope
     * @param  object $rawObject
     * @access public
     * @return string
     */
    public function getPromptObjectScopeName(array $scope, object $rawObject): string
    {
        if(!$scope) return '';

        $scopeType = key($scope);
        $scopeID   = $scope[$scopeType];
        $object    = $rawObject->$scopeType ?? null;
        if(!is_object($object) || ($object->id ?? 0) != $scopeID || !isset($object->name)) $object = $this->fetchByID($scopeID, $scopeType);

        return $object->name ?? '';
    }

    /**
     * Get object data by module and source groups.
     *
     * @param  string $module
     * @param  array  $sourceGroups
     * @param  int    $objectId
     * @access protected
     * @return object
     */
    protected function getObjectByModuleAndSourceGroups(string $module, array $sourceGroups, int $objectId): object
    {
        $object = new stdclass();

        switch($module)
        {
            case 'epic':
            case 'requirement':
            case 'story':
                if(isset($sourceGroups['story']))
                {
                    $object->story = $this->loadModel('story')->getById($objectId);
                    if($module != 'story') $object->$module = $object->story;
                }
                return $object;
            case 'execution':
                if(isset($sourceGroups['execution'])) $object->execution = $this->loadModel('execution')->getByID($objectId);
                if(isset($sourceGroups['tasks']))     $object->tasks     = array_values($this->loadModel('task')->getExecutionTasks($objectId));
                return $object;
            case 'product':
                if(isset($sourceGroups['product'])) $object->product = $this->loadModel('product')->getById($objectId);
                return $object;
            case 'project':
                if(!isset($sourceGroups['project'])) return $object;

                $object->project = $this->loadModel('project')->getById($objectId);
                if(empty($object->project)) return $object;

                if($object->project->model == 'waterfall' && isset($sourceGroups['programplans'])) $object->programplans = array_values($this->loadModel('execution')->getByProject($object->project->id));
                if($object->project->model != 'waterfall' && isset($sourceGroups['executions']))   $object->executions   = array_values($this->loadModel('execution')->getByProject($object->project->id));
                return $object;
            case 'release':
                if(!isset($sourceGroups['release'])) return $object;

                $object->release = $this->loadModel('release')->getById($objectId);
                if(empty($object->release)) return $object;

                if(isset($sourceGroups['stories'])) $object->stories = array_values($this->loadModel('story')->getByList(array_filter(explode(',', $object->release->stories))));
                if(isset($sourceGroups['bugs']))    $object->bugs    = array_values($this->loadModel('bug')->getByIdList(array_filter(explode(',', $object->release->bugs))));
                return $object;
            case 'build':
                if(!isset($sourceGroups['build'])) return $object;

                $object->build = $this->loadModel('build')->getByID($objectId);
                if(empty($object->build)) return $object;

                if(isset($sourceGroups['stories'])) $object->stories = array_values($this->loadModel('story')->getByList(array_filter(explode(',', $object->build->stories))));
                if(isset($sourceGroups['bugs']))    $object->bugs    = array_values($this->loadModel('bug')->getByIdList(array_filter(explode(',', $object->build->bugs))));
                return $object;
            case 'productplan':
                if(isset($sourceGroups['productplan'])) $object->productplan = $this->loadModel('productplan')->getByID($objectId);
                if(isset($sourceGroups['stories']))     $object->stories     = array_values($this->loadModel('story')->getPlanStories($objectId));
                if(isset($sourceGroups['bugs']))        $object->bugs        = array_values($this->dao->select('*')->from(TABLE_BUG)->where('plan')->eq($objectId)->andWhere('deleted')->eq(0)->fetchAll('id', false));
                return $object;
            case 'task':
                if(isset($sourceGroups['task'])) $object->task = $this->loadModel('task')->getById($objectId);
                return $object;
            case 'case':
                if(!isset($sourceGroups['case'])) return $object;

                $object->case = $this->loadModel('testcase')->getById($objectId);
                if(empty($object->case)) return $object;

                if(isset($sourceGroups['steps'])) $object->steps = array_values($object->case->steps);
                return $object;
            case 'bug':
                if(isset($sourceGroups['bug'])) $object->bug = $this->loadModel('bug')->getById($objectId);
                return $object;
            case 'feedback':
                if(isset($sourceGroups['feedback'])) $object->feedback = zget($this->loadModel('feedback')->getByList(array($objectId)), $objectId, null);
                return $object;
            case 'ticket':
                if(isset($sourceGroups['ticket'])) $object->ticket = $this->loadModel('ticket')->getByID($objectId);
                return $object;
            case 'risk':
                if(isset($sourceGroups['risk'])) $object->risk = $this->loadModel('risk')->getByID($objectId);
                return $object;
            case 'issue':
                if(isset($sourceGroups['issue'])) $object->issue = $this->loadModel('issue')->getByID($objectId);
                return $object;
            case 'opportunity':
                if(isset($sourceGroups['opportunity'])) $object->opportunity = $this->loadModel('opportunity')->getByID($objectId);
                return $object;
            case 'doc':
                if(isset($sourceGroups['doc'])) $object->doc = $this->loadModel('doc')->getById($objectId);
                return $object;
            case 'my':
            default:
                if($this->config->edition != 'open')
                {
                    $flow = $this->loadModel('workflow')->getByModule($module);
                    if($flow && $flow->type == 'flow' && empty($flow->buildin))
                    {
                        $data = $this->loadModel('flow')->getDataByID($flow, $objectId);
                        if(!empty($data)) $object->$module = $data;
                    }
                }
                return $object;
        }
    }

    /**
     * Auto prepend newline to text if text has newline in the middle.
     *
     * @param  string  $text
     * @access private
     * @return string
     */
    private static function autoPrependNewline($text)
    {
        if(empty($text)) return '';

        preg_match('/\n[^$]/', $text, $matches);
        return empty($matches) ? $text : "\n$text";
    }

    /**
     * Try to punctuate sentence if sentence is not ended with punctuation.
     *
     * @param  string  $sentence
     * @param  bool    $newline
     * @access private
     * @return string
     */
    private static function tryPunctuate($sentence, $newline = false)
    {
        if(empty($sentence)) return '';

        preg_match('/\p{P}$/u', $sentence, $matches);
        if(empty($matches)) $sentence .= '.';

        return $newline ? "$sentence\n" : $sentence;
    }

    /**
     * Execute prompt on object.
     *
     * @param  int|object    $prompt    prompt (or id) to execute.
     * @param  int|object    $object    object (or id) to execute prompt on.
     * @access public
     * @return string|int    returns either JSON string or negative integer on error.
     *
     * @throws AIResponseException
     */
    public function executePrompt($prompt, $object)
    {
        if(is_numeric($prompt)) $prompt = $this->getPromptById($prompt);
        if(empty($prompt)) return -1;

        if(is_numeric($object)) $object = $this->getObjectForPromptById($prompt, $object);
        if(empty($object)) return -2;

        list($objectData) = $object;

        $displayPosition = isset($prompt->displayPosition) ? $prompt->displayPosition : '';
        $source          = isset($prompt->source) ? $prompt->source : '';
        $dataPrompt = $this->serializeDataToPrompt($prompt->module, $source, $objectData);
        if(empty($dataPrompt))
        {
            $sources = array_filter(explode(',', $source));
            if($displayPosition != 'form' && !empty($sources)) return -3;
            $dataPrompt = '';
        }

        $role   = static::tryPunctuate($prompt->role);
        $role  .= static::autoPrependNewline(static::tryPunctuate($prompt->characterization, true));
        $schema = $this->getFunctionCallSchema($prompt->actionPurpose);
        if(empty($schema) && $prompt->actionPurpose !== 'coding') return -5;

        $this->useLanguageModel($prompt->model);
        return array('role' => $role, 'schema' => $schema, 'dataPrompt' => $dataPrompt, 'name' => $prompt->name, 'purpose' => $prompt->purpose, 'status' => $prompt->status, 'targetForm' => $prompt->actionPurpose, 'promptID' => $prompt->id);
    }

    /**
     * Get prompt target form.
     *
     * @param  object $prompt
     * @access public
     * @return string
     */
    public function getPromptTargetForm(object $prompt): string
    {
        if(!empty($prompt->displayPosition) && $prompt->displayPosition == 'form' && !empty($prompt->actionPurpose)) return $prompt->actionPurpose;
        return !empty($prompt->targetForm) ? $prompt->targetForm : '';    }

    /**
     * Check if prompt can be tested.
     *
     * @param  object|int  $prompt  prompt object or prompt id
     * @access public
     * @return bool
     */
    public function isExecutable($prompt)
    {
        if(is_numeric($prompt)) $prompt = $this->getByID($prompt);
        if(empty($prompt)) return false;

        if($prompt->type== 'timer')
        {
            foreach(array('name', 'module', 'purpose', 'operation', 'cycleType') as $field)
            {
                if(empty($prompt->$field) || $prompt->$field == ',,') return false;
            }
            return true;
        }

        $executable      = true;
        $displayPosition = $prompt->displayPosition ?? '';
        if(empty($displayPosition)) return false;

        $requiredFields = array('name', 'module', 'purpose', 'actionPurpose', 'displayPosition');

        foreach($requiredFields as $field)
        {
            if(empty($prompt->$field) || $prompt->$field == ',,')
            {
                $executable = false;
                break;
            }
        }

        return $executable;
    }

    /**
     * Get testing location for prompt, usually a link to object with max id and is accessable by user.
     *
     * @param  object        $prompt
     * @access public
     * @return string|false
     */
    public function getTestingLocation($prompt)
    {
        $module = $prompt->module;

        if($module == 'my') return helper::createLink('my', 'effort', "type=all");

        return $this->getTestingLink($prompt, $this->getTestingObjectId($prompt));
    }

    /**
     * Get object id for prompt testing.
     *
     * @param  object $prompt
     * @access protected
     * @return int|string|false
     */
    protected function getTestingObjectId($prompt)
    {
        $module = $prompt->module;

        switch($module)
        {
            case 'product':
                return $this->dao->select('MAX(id) AS `maxId`')->from(TABLE_PRODUCT)
                    ->where('id')->in($this->app->user->view->products)
                    ->fetch('maxId');
            case 'productplan':
                return $this->dao->select('MAX(id) AS `maxId`')->from(TABLE_PRODUCTPLAN)
                    ->where('product')->in($this->app->user->view->products)
                    ->fetch('maxId');
            case 'release':
                return $this->dao->select('MAX(id) AS `maxId`')->from(TABLE_RELEASE)
                    ->where('project')->in($this->app->user->view->projects)
                    ->orWhere('product')->in($this->app->user->view->products)
                    ->fetch('maxId');
            case 'project':
                /* programplan/create only exist in the waterfall model project. */
                if(strpos($prompt->actionPurpose, 'programplan/create'))
                {
                    return $this->dao->select('MAX(id) AS `maxId`')->from(TABLE_PROJECT)
                        ->where('id')->in($this->app->user->view->projects)
                        ->andWhere('model')->eq('waterfall')
                        ->fetch('maxId');
                }

                return $this->dao->select('MAX(id) AS `maxId`')->from(TABLE_PROJECT)
                    ->where('id')->in($this->app->user->view->projects)
                    ->fetch('maxId');
            case 'epic':
            case 'requirement':
            case 'story':
                return $this->dao->select('MAX(id) AS `maxId`')->from(TABLE_STORY)
                    ->where('product')->in($this->app->user->view->products)
                    ->andWhere('type')->eq($module)
                    ->fetch('maxId');
            case 'execution':
                $executionIds = array_map('intval', explode(',', $this->app->user->view->sprints));
                return max($executionIds);
            case 'task':
                return $this->dao->select('MAX(id) AS `maxId`')->from(TABLE_TASK)
                    ->where('project')->in($this->app->user->view->projects)
                    ->fetch('maxId');
            case 'case':
                return $this->dao->select('MAX(id) AS `maxId`')->from(TABLE_CASE)
                    ->where('project')->in($this->app->user->view->projects)
                    ->orWhere('product')->in($this->app->user->view->products)
                    ->fetch('maxId');
            case 'bug':
                return $this->dao->select('MAX(id) AS `maxId`')->from(TABLE_BUG)
                    ->where('project')->in($this->app->user->view->projects)
                    ->orWhere('product')->in($this->app->user->view->products)
                    ->fetch('maxId');
            case 'ticket':
                return $this->dao->select('MAX(id) AS `maxId`')->from(TABLE_TICKET)
                    ->where('product')->in($this->app->user->view->products)
                    ->andWhere('deleted')->eq(0)
                    ->fetch('maxId');
            case 'risk':
                return $this->dao->select('MAX(id) AS `maxId`')->from(TABLE_RISK)
                    ->where('project')->in($this->app->user->view->projects)
                    ->andWhere('deleted')->eq(0)
                    ->fetch('maxId');
            case 'issue':
                return $this->dao->select('MAX(id) AS `maxId`')->from(TABLE_ISSUE)
                    ->where('project')->in($this->app->user->view->projects)
                    ->andWhere('deleted')->eq(0)
                    ->fetch('maxId');
            case 'doc':
                $objectId = $this->dao->select('MAX(id) AS `maxId`')->from(TABLE_DOC)
                    ->where('project')->in($this->app->user->view->projects)
                    ->orWhere('product')->in($this->app->user->view->products)
                    ->fetch('maxId');
                if(!empty($objectId)) return $objectId;

                $userDocLibs = $this->dao->select('id')->from(TABLE_DOCLIB)
                    ->where('type')->eq('mine')
                    ->andWhere('`addedBy`')->eq($this->app->user->account)
                    ->fetchPairs();
                if(empty($userDocLibs)) return false;

                return $this->dao->select('MAX(id) AS `maxId`')->from(TABLE_DOC)
                    ->where('lib')->in($userDocLibs)
                    ->fetch('maxId');
            default:
                return false;
        }
    }

    /**
     * Build testing link by object id.
     *
     * @param  object           $prompt
     * @param  int|string|false $objectId
     * @access protected
     * @return string|false
     */
    protected function getTestingLink($prompt, $objectId)
    {
        if(!empty($objectId)) return helper::createLink('ai', 'promptexecute', "promptId=$prompt->id&objectId=$objectId");

        return false;
    }

    /**
     * Get target form location of object for prompt.
     *
     * @param  object|int   $prompt    prompt object or prompt id
     * @param  object       $object
     * @param  array        $linkArgs  optional, link arguments, as defined in `->args` of items of `$config->ai->targetFormVars`, e.g. array('story' => 1). if not provided, will try to get from object.
     * @access public
     * @return array        array(link|false, bool), link to target form, and whether php should stop execution and return link.
     */
    public function getTargetFormLocation($prompt, $object, $linkArgs = array())
    {
        if(is_numeric($prompt)) $prompt = $this->getByID($prompt);
        if(empty($prompt)) return array(false, true);

        $targetForm = $prompt->actionPurpose;
        if(empty($targetForm)) return array(false, true);
        if($targetForm === 'empty.empty' || $targetForm === 'coding') return array(false, false);

        $targetFormPath = explode('.', $targetForm, 2);
        if(count($targetFormPath) !== 2) return array(false, true);

        list($m, $f) = $targetFormPath;
        if(empty($this->config->ai->targetForm[$m][$f]))
        {
            $workflowAction = $this->getWorkflowActionForPrompt($m, $f);
            if(empty($workflowAction)) return array(false, true);
            $this->ensureWorkflowTargetForm($m, $f, $workflowAction);
        }

        $targetFormConfig = $this->config->ai->targetForm[$m][$f];
        $module = strtolower($targetFormConfig->m);
        $method = strtolower($targetFormConfig->f);
        $promptObject = !empty($object->{$prompt->module}) ? $object->{$prompt->module} : null;
        if(empty($promptObject) && in_array($prompt->module, array('epic', 'requirement')) && !empty($object->story)) $promptObject = $object->story;

        if($targetForm == 'doc.create')
        {
            $objectType = 'mine';
            $params     = '';
            $objectData = $promptObject;
            if(empty($objectData)) return array(helper::createLink('ai', 'promptExecutionReset', 'failed=1'), true);

            if(in_array($prompt->module, array('product', 'epic', 'requirement', 'story', 'productplan', 'release', 'case', 'bug')))
            {
                $objectType = 'product';
                $productID  = $prompt->module == 'product' ? $objectData->id : $objectData->product;
                $params     = helper::safe64Encode("objectID=$productID");
            }
            if($prompt->module == 'project')
            {
                $objectType = 'project';
                $params     = helper::safe64Encode("objectID={$objectData->id}");
            }
            if($prompt->module == 'execution' || $prompt->module == 'task')
            {
                $objectType  = 'project';
                $executionID = $prompt->module == 'execution' ? $objectData->id : $objectData->execution;
                $params      = helper::safe64Encode("&objectID=$objectData->project&executionID=$executionID");
            }
            if(in_array($prompt->module, array('feedback', 'ticket')) && !empty($objectData->product))
            {
                $objectType = 'product';
                $params     = helper::safe64Encode("objectID={$objectData->product}");
            }
            if(in_array($prompt->module, array('issue', 'risk')) && !empty($objectData->project))
            {
                $objectType = 'project';
                $params     = helper::safe64Encode("objectID={$objectData->project}");
            }
            if($prompt->module == 'doc') $objectType = 'mine';

            return array(helper::createLink('doc', 'selectLibType', "objectType=$objectType&params=$params&from=ai") . '#open-modal?width=300', false);
        }

        /* Try to assemble link vars from both passed-in `$linkArgs` and object props. */
        $varsConfig = isset($this->config->ai->targetFormVars[$m][$f]) ? $this->config->ai->targetFormVars[$m][$f] : ($this->config->ai->targetFormVars[$module][$method] ?? null);
        if(empty($varsConfig)) $varsConfig = $this->buildWorkflowTargetFormVars($module, $method);
        $vars = array();
        foreach($varsConfig->args as $arg => $isRequired)
        {
            $var = '';
            if(!empty($linkArgs[$arg])) // Use provided link args.
            {
                $var = $linkArgs[$arg];
            }
            elseif(!empty($object->$arg) && is_object($object->$arg) && !empty($object->$arg->id)) // If the corresponding object exists, use its id.
            {
                $var = $object->$arg->id;
            }
            elseif(!empty($promptObject->$arg)) // If object has the prop, use it.
            {
                $var = $promptObject->$arg;
            }
            elseif(!empty($promptObject->id) && ($arg == $prompt->module || $arg == $module)) // Workflow object itself.
            {
                $var = $promptObject->id;
            }
            elseif(!empty($object->id) && ($arg == $prompt->module || $arg == $module)) // Flat workflow object.
            {
                $var = $object->id;
            }
            else
            {
                /* Try to get a related object, we are sorry if it could not find any. */
                $relatedObj = $this->tryGetRelatedObjects($prompt, $object, array($arg));
                if(!empty($relatedObj))
                {
                    $relatedObj = current($relatedObj);
                    if(is_string($relatedObj) && strlen($relatedObj) && $relatedObj[0] === ',' && $relatedObj[strlen($relatedObj) - 1] === ',')
                    {
                        $relatedObj = explode(',', $relatedObj);
                        $relatedObj = array_filter($relatedObj);
                        $relatedObj = current($relatedObj);
                    }
                    $var = $relatedObj;
                }
            }
            if(!empty($isRequired) && empty($var)) return array(helper::createLink('ai', 'promptExecutionReset', 'failed=1'), true);
            $vars[] = $var;
        }
        $linkVars = empty($varsConfig->format) ? '' : vsprintf($varsConfig->format, $vars);

        /* Overrides for requirements. */
        if(in_array($module, array('story', 'epic', 'requirement')) && $method == 'change' && !empty($object->story) && $object->story->status == 'draft') $method = 'edit';
        if($module == 'story' && $method == 'change' && !empty($object->story) && in_array($object->story->type, array('epic', 'requirement'))) $module = $object->story->type;

        return array(helper::createLink($module, $method, $linkVars) . (empty($varsConfig->app) ? '' : "#app=$varsConfig->app"), false);
    }

    /**
     * Get related objects for prompt and object, using object's id.
     *
     * @param  object|int   $prompt      prompt object or prompt id
     * @param  object|int   $object      object or object id
     * @param  array        $objectNames object names to get, e.g. array('story', 'tasks'),
     *                                   values in: product, story, branch, productplan, execution, task, bug, case, project, doc
     * @access public
     * @return array|false  returns array of required object values, or false if error.
     */
    public function tryGetRelatedObjects($prompt, $object, $objectNames = array())
    {
        if(empty($objectNames)) return array();

        if(is_numeric($prompt)) $prompt = $this->getByID($prompt);
        if(empty($prompt)) return false;

        if(is_numeric($object)) $object = $this->getObjectForPromptById($prompt, $object);
        if(empty($object)) return false;

        $vars = array();

        /* If a native object of a module exists, try getting stuff related to its id. */
        $promptObject = !empty($object->{$prompt->module}) ? $object->{$prompt->module} : null;
        if(empty($promptObject) && in_array($prompt->module, array('epic', 'requirement')) && !empty($object->story)) $promptObject = $object->story;
        if(!empty($promptObject) && is_object($promptObject) && !empty($promptObject->id))
        {
            $objectId = $promptObject->id;
            $promptModule = $this->getPromptSampleModule($prompt->module);
            foreach($objectNames as $objectName)
            {
                /* Note that modules are within (product, story, productplan, release, project, execution, task, bug, case, doc). */
                switch ($promptModule)
                {
                    case 'product': // story, branch, productplan, execution, task, bug, case, project, doc
                        if(in_array($objectName, array('story', 'branch', 'productplan', 'task', 'bug', 'case', 'doc')))
                        {
                            $vars[] = $this->dao->select('max(id) as `maxId`')->from(constant(strtoupper("TABLE_$objectName")))
                                ->where('product')->eq($objectId)
                                ->andWhere('deleted')->eq(0)
                                ->fetch('maxId');
                        }
                        elseif($objectName == 'project')
                        {
                            $vars[] = $this->dao->select('max(tpp.project) as `maxId`')->from(TABLE_PROJECTPRODUCT)->alias('tpp')
                                ->leftJoin(TABLE_PROJECT)->alias('tp')->on('tp.id = tpp.project')
                                ->where('tpp.product')->eq($objectId)
                                ->andWhere('tp.type')->eq('project')
                                ->andWhere('tp.deleted')->eq(0)
                                ->fetch('maxId');
                        }
                        elseif($objectName == 'execution')
                        {
                            $vars[] = $this->dao->select('max(tpp.project) as `maxId`')->from(TABLE_PROJECTPRODUCT)->alias('tpp')
                                ->leftJoin(TABLE_PROJECT)->alias('tp')->on('tp.id = tpp.project')
                                ->where('tpp.product')->eq($objectId)
                                ->andWhere('tp.project')->ne(0)
                                ->andWhere('tp.deleted')->eq(0)
                                ->fetch('maxId');
                        }
                        break;
                    case 'story': // product, branch, productplan, execution, task, bug, case, project, doc
                        if($objectName == 'product') $vars[] = $this->dao->select('product')->from(TABLE_STORY)->where('id')->eq($objectId)->fetch('product');
                        if($objectName == 'branch')  $vars[] = $this->dao->select('branch')->from(TABLE_STORY)->where('id')->eq($objectId)->fetch('branch');
                        if($objectName == 'productplan') $vars[] = $this->dao->select('plan')->from(TABLE_STORY)->where('id')->eq($objectId)->fetch('plan');
                        if(in_array($objectName, array('task', 'bug', 'case', 'doc')))
                        {
                            $vars[] = $this->dao->select('max(id) as `maxId`')->from(constant(strtoupper("TABLE_$objectName")))->where('story')->eq($objectId)->andWhere('deleted')->eq(0)->fetch('maxId');
                        }
                        if($objectName == 'execution')
                        {
                            $vars[] = $this->dao->select('tps.project')->from(TABLE_PROJECTSTORY)->alias('tps')
                                ->leftJoin(TABLE_PROJECT)->alias('tp')->on('tp.id = tps.project')
                                ->where('tps.story')->eq($objectId)
                                ->andWhere('tp.project')->ne(0)
                                ->andWhere('tp.deleted')->eq(0)
                                ->fetch('project');
                        }
                        if($objectName == 'project')
                        {
                            $vars[] = $this->dao->select('tps.project')->from(TABLE_PROJECTSTORY)->alias('tps')
                                ->leftJoin(TABLE_PROJECT)->alias('tp')->on('tp.id = tps.project')
                                ->where('tps.story')->eq($objectId)
                                ->andWhere('tp.type')->eq('project')
                                ->andWhere('tp.deleted')->eq(0)
                                ->fetch('project');
                        }
                        break;
                    case 'productplan': // product, story, branch, execution, task, bug, case, project, doc
                        if($objectName == 'product') $vars[] = $this->dao->select('product')->from(TABLE_PRODUCTPLAN)->where('id')->eq($objectId)->fetch('product');
                        if($objectName == 'branch')  $vars[] = $this->dao->select('branch')->from(TABLE_PRODUCTPLAN)->where('id')->eq($objectId)->fetch('branch');
                        if(in_array($objectName, array('story', 'bug')))
                        {
                            $vars[] = $this->dao->select('max(id) as `maxId`')->from(constant(strtoupper("TABLE_$objectName")))->where('plan')->eq($objectId)->andWhere('deleted')->eq(0)->fetch('maxId');
                        }
                        if($objectName == 'execution')
                        {
                            $vars[] = $this->dao->select('max(tpp.project) as `maxId`')->from(TABLE_PROJECTPRODUCT)->alias('tpp')
                                ->leftJoin(TABLE_PROJECT)->alias('tp')->on('tp.id = tpp.project')
                                ->where('tpp.plan')->eq($objectId)
                                ->andWhere('tp.project')->ne(0)
                                ->andWhere('tp.deleted')->eq(0)
                                ->fetch('maxId');
                        }
                        if($objectName == 'project')
                        {
                            $vars[] = $this->dao->select('max(tpp.project) as `maxId`')->from(TABLE_PROJECTPRODUCT)->alias('tpp')
                                ->leftJoin(TABLE_PROJECT)->alias('tp')->on('tp.id = tpp.project')
                                ->where('tpp.plan')->eq($objectId)
                                ->andWhere('tp.type')->eq('project')
                                ->andWhere('tp.deleted')->eq(0)
                                ->fetch('maxId');
                        }
                        if($objectName == 'task') $vars[] = '';
                        if($objectName == 'case') $vars[] = '';
                        if($objectName == 'doc')  $vars[] = '';
                        break;
                    case 'release': // product, story, branch, productplan, execution, task, bug, case, project, doc
                        if(in_array($objectName, array('product', 'branch', 'project')))
                        {
                            $this->dao->select($objectName)->from(TABLE_RELEASE)->where('id')->eq($objectId)->fetch($objectName);
                        }
                        if($objectName == 'story')
                        {
                            $stories = $this->dao->select('stories')->from(TABLE_RELEASE)->where('id')->eq($objectId)->fetch('stories');
                            $stories = explode(',', $stories);
                            $vars[] = empty($stories) ? '' : max($stories);
                        }
                        if($objectName == 'productplan')
                        {
                            $execution = $this->dao->select('tb.execution')->from(TABLE_BUILD)->alias('tb')
                                ->leftJoin(TABLE_RELEASE)->alias('tr')->on('tr.build = tb.id')
                                ->where('tr.id')->eq($objectId)
                                ->fetch('tb.execution');
                            $vars[] = empty($execution) ? '' : $this->dao->select('max(tpp.plan) as `maxId`')->from(TABLE_PROJECTPRODUCT)->alias('tpp')
                                ->leftJoin(TABLE_PROJECT)->alias('tp')->on('tp.id = tpp.project')
                                ->where('tp.id')->eq($execution)
                                ->andWhere('tp.deleted')->eq(0)
                                ->fetch('maxId');
                        }
                        if($objectName == 'execution')
                        {
                            $vars[] = $this->dao->select('tb.execution')->from(TABLE_BUILD)->alias('tb')
                                ->leftJoin(TABLE_RELEASE)->alias('tr')->on('tr.build = tb.id')
                                ->where('tr.id')->eq($objectId)
                                ->fetch('execution');
                        }
                        if($objectName == 'bug')
                        {
                            $bugs = $this->dao->select('bugs')->from(TABLE_RELEASE)->where('id')->eq($objectId)->fetch('bugs');
                            $bugs = explode(',', $bugs);
                            $vars[] = empty($bugs) ? '' : max($bugs);
                        }
                        if($objectName == 'task') $vars[] = '';
                        if($objectName == 'case') $vars[] = '';
                        if($objectName == 'doc')  $vars[] = '';
                        break;
                    case 'project': // product, story, branch, productplan, execution, task, bug, case, doc
                        if(in_array($objectName, array('product', 'branch', 'productplan')))
                        {
                            if($objectName == 'productplan') $objectName = 'plan';
                            $vars[] = $this->dao->select($objectName)->from(TABLE_PROJECTPRODUCT)->where('project')->eq($objectId)->fetch($objectName);
                        }
                        if(in_array($objectName, array('execution', 'bug', 'task', 'case', 'doc')))
                        {
                            $vars[] = $this->dao->select('max(id) as `maxId`')->from(constant(strtoupper("TABLE_$objectName")))->where('project')->eq($objectId)->andWhere('deleted')->eq(0)->fetch('maxId');
                        }
                        if($objectName == 'story')
                        {
                            $vars[] = $this->dao->select('max(tps.story) as `maxId`')->from(TABLE_PROJECTSTORY)->alias('tps')
                                ->leftJoin(TABLE_STORY)->alias('ts')->on('ts.id = tps.story')
                                ->where('tps.project')->eq($objectId)
                                ->andWhere('ts.deleted')->eq(0)
                                ->fetch('maxId');
                        }
                        break;
                    case 'execution': // product, story, branch, productplan, task, bug, case, project, doc
                        if($objectName == 'project')     $vars[] = $this->dao->select('project')->from(TABLE_EXECUTION)->where('id')->eq($objectId)->fetch('project');
                        if($objectName == 'product')     $vars[] = $this->dao->select('product')->from(TABLE_PROJECTPRODUCT)->where('project')->eq($objectId)->fetch('product');
                        if($objectName == 'story')       $vars[] = $this->dao->select('max(story) as `maxId`')->from(TABLE_PROJECTSTORY)->where('project')->eq($objectId)->fetch('maxId');
                        if($objectName == 'branch')      $vars[] = $this->dao->select('max(branch) as `maxId`')->from(TABLE_PROJECTSTORY)->where('project')->eq($objectId)->fetch('maxId');
                        if($objectName == 'productplan') $vars[] = $this->dao->select('plan')->from(TABLE_PROJECTPRODUCT)->where('project')->eq($objectId)->fetch('plan');
                        if($objectName == 'task')        $vars[] = $this->dao->select('max(id) as `maxId`')->from(TABLE_TASK)->where('execution')->eq($objectId)->andWhere('deleted')->eq(0)->fetch('maxId');
                        if($objectName == 'bug')         $vars[] = $this->dao->select('max(id) as `maxId`')->from(TABLE_BUG)->where('project')->eq($objectId)->andWhere('deleted')->eq(0)->fetch('maxId');
                        if($objectName == 'case')        $vars[] = $this->dao->select('max(id) as `maxId`')->from(TABLE_CASE)->where('project')->eq($objectId)->andWhere('deleted')->eq(0)->fetch('maxId');
                        if($objectName == 'doc')         $vars[] = $this->dao->select('max(id) as `maxId`')->from(TABLE_DOC)->where('project')->eq($objectId)->andWhere('deleted')->eq(0)->fetch('maxId');
                        break;
                    case 'task': // product, story, branch, productplan, execution, bug, case, project, doc
                        if($objectName == 'product')
                        {
                            $vars[] = $this->dao->select('tpp.product')->from(TABLE_TASK)->alias('tt')
                                ->leftJoin(TABLE_PROJECTPRODUCT)->alias('tpp')->on('tpp.project = tt.project')
                                ->where('tt.id')->eq($objectId)
                                ->fetch('product');
                        }
                        if($objectName == 'story')     $vars[] = $this->dao->select('story')->from(TABLE_TASK)->where('id')->eq($objectId)->fetch('story');
                        if($objectName == 'branch')
                        {
                            $vars[] = $this->dao->select('tpp.branch')->from(TABLE_TASK)->alias('tt')
                                ->leftJoin(TABLE_PROJECTPRODUCT)->alias('tpp')->on('tpp.project = tt.project')
                                ->where('tt.id')->eq($objectId)
                                ->fetch('branch');
                        }
                        if($objectName == 'productplan')
                        {
                            $vars[] = $this->dao->select('tpp.plan')->from(TABLE_TASK)->alias('tt')
                                ->leftJoin(TABLE_PROJECTPRODUCT)->alias('tpp')->on('tpp.project = tt.project')
                                ->where('tt.id')->eq($objectId)
                                ->fetch('plan');
                        }
                        if($objectName == 'execution') $vars[] = $this->dao->select('execution')->from(TABLE_TASK)->where('id')->eq($objectId)->fetch('execution');
                        if($objectName == 'bug')       $vars[] = $this->dao->select('max(id) as `maxId`')->from(TABLE_BUG)->where('task')->eq($objectId)->andWhere('deleted')->eq(0)->fetch('maxId');
                        if($objectName == 'case')      $vars[] = '';
                        if($objectName == 'doc')       $vars[] = '';
                        break;
                    case 'bug': // product, story, branch, productplan, execution, task, case, project, doc
                        if(in_array($objectName, array('product', 'branch', 'productplan', 'execution', 'task', 'case', 'story', 'project')))
                        {
                            if($objectName == 'productplan') $objectName = 'plan';
                            $vars[] = $this->dao->select($objectName)->from(TABLE_BUG)->where('id')->eq($objectId)->fetch($objectName);
                        }
                        if($objectName == 'doc') $vars[] = '';
                        break;
                    case 'case': // product, story, branch, productplan, execution, task, bug, project, doc
                        if(in_array($objectName, array('product', 'story', 'branch', 'execution', 'project')))
                        {
                            $vars[] = $this->dao->select($objectName)->from(TABLE_CASE)->where('id')->eq($objectId)->fetch($objectName);
                        }
                        if($objectName == 'productplan')
                        {
                            $vars[] = $this->dao->select('tpp.plan')->from(TABLE_CASE)->alias('tc')
                                ->leftJoin(TABLE_PROJECTPRODUCT)->alias('tpp')->on('tpp.project = tc.project')
                                ->where('tc.id')->eq($objectId)
                                ->fetch('plan');
                        }
                        if($objectName == 'task') $vars[] = $this->dao->select('max(task) as `maxId`')->from(TABLE_BUG)->where('case')->eq($objectId)->andWhere('deleted')->eq(0)->fetch('maxId');
                        if($objectName == 'bug')  $vars[] = $this->dao->select('max(id) as `maxId`')->from(TABLE_BUG)->where('case')->eq($objectId)->andWhere('deleted')->eq(0)->fetch('maxId');
                        if($objectName == 'doc')  $vars[] = '';
                        break;
                    case 'doc': // product, story, branch, productplan, execution, task, bug, case, project
                        if(in_array($objectName, array('product', 'execution', 'project')))
                        {
                            $vars[] = $this->dao->select($objectName)->from(TABLE_DOC)->where('id')->eq($objectId)->fetch($objectName);
                        }
                        if($objectName == 'story')
                        {
                            $vars[] = $this->dao->select('max(id) as `maxId`')->from(TABLE_STORY)->alias('ts')
                                ->leftJoin(TABLE_DOC)->alias('td')->on('td.product = ts.product')
                                ->where('td.id')->eq($objectId)
                                ->andWhere('ts.deleted')->eq(0)
                                ->fetch('maxId');
                        }
                        if($objectName == 'branch')
                        {
                            $vars[] = $this->dao->select('branch')->from(TABLE_STORY)->alias('ts')
                                ->leftJoin(TABLE_DOC)->alias('td')->on('td.product = ts.product')
                                ->where('td.id')->eq($objectId)
                                ->andWhere('ts.deleted')->eq(0)
                                ->fetch('branch');
                        }
                        if($objectName == 'productplan')
                        {
                            $vars[] = $this->dao->select('plan')->from(TABLE_STORY)->alias('ts')
                                ->leftJoin(TABLE_DOC)->alias('td')->on('td.product = ts.product')
                                ->where('td.id')->eq($objectId)
                                ->andWhere('ts.deleted')->eq(0)
                                ->fetch('plan');
                        }
                        if($objectName == 'task')
                        {
                            $vars[] = $this->dao->select('max(id) as `maxId`')->from(TABLE_TASK)->alias('tt')
                                ->leftJoin(TABLE_DOC)->alias('td')->on('td.project = tt.project or td.execution = tt.execution')
                                ->where('td.id')->eq($objectId)
                                ->andWhere('tt.deleted')->eq(0)
                                ->fetch('maxId');
                        }
                        if($objectName == 'bug')
                        {
                            $vars[] = $this->dao->select('max(id) as `maxId`')->from(TABLE_BUG)->alias('tb')
                                ->leftJoin(TABLE_DOC)->alias('td')->on('td.product = tb.product')
                                ->where('td.id')->eq($objectId)
                                ->andWhere('tb.deleted')->eq(0)
                                ->fetch('maxId');
                        }
                        if($objectName == 'case')
                        {
                            $vars[] = $this->dao->select('max(id) as `maxId`')->from(TABLE_CASE)->alias('tc')
                                ->leftJoin(TABLE_DOC)->alias('td')->on('td.product = tc.product')
                                ->where('td.id')->eq($objectId)
                                ->andWhere('tc.deleted')->eq(0)
                                ->fetch('maxId');
                        }
                        break;
                    default:
                        $vars[] = '';
                }
            }
        }
        return $vars;
    }

    /**
     * Get the last active step of prompt by id.
     *
     * @param  object $prompt
     * @access public
     * @return string
     */
    public function getLastActiveStep($prompt)
    {
        if(empty($prompt)) return 'basicinfo';

        if($prompt->type == 'timer')
        {
            $basicInfoComplete = !empty($prompt->name) && !empty($prompt->module) && !empty($prompt->operation) && !empty($prompt->cycleType);
            if(!$basicInfoComplete) return 'basicinfo';
            if(!empty($prompt->status) && $prompt->status == 'active') return 'preview';
            if(!empty($prompt->purpose)) return 'setprompt';
            return 'basicinfo';
        }

        $basicInfoComplete = !empty($prompt->name) && !empty($prompt->module) && !empty($prompt->actionPurpose) && !empty($prompt->displayPosition);
        if($basicInfoComplete)
        {
            if(!empty($prompt->status) && $prompt->status == 'active') return 'preview';
            if(!empty($prompt->purpose)) return 'setprompt';
            if($prompt->displayPosition == 'form') return 'setinputform';
            if(!empty($prompt->source)) return 'setinputform';
            return 'setinputfields';
        }

        return 'basicinfo';
    }

    /**
     * 获取智能体设计向导步骤按钮的状态。
     * Get design wizard step status map.
     *
     * @param  array  $stepSequence
     * @param  string $currentStep
     * @param  string $lastActiveStep
     * @param  int    $promptID
     * @access public
     * @return array
     */
    public function getPromptDesignStepStatus(array $stepSequence, string $currentStep, string $lastActiveStep, int $promptID = 0): array
    {
        $currentStepIndex    = array_search($currentStep, $stepSequence) ?? 0;
        $lastActiveStepIndex = array_search($lastActiveStep, $stepSequence) ?? 0;

        $stepStatus = array();
        foreach($stepSequence as $index => $stepName)
        {
            if($index < $currentStepIndex)
            {
                $stepStatus[$stepName] = 'active';
            }
            elseif($index > $currentStepIndex && $index <= $lastActiveStepIndex + 1 && !empty($promptID))
            {
                $stepStatus[$stepName] = 'clickable';
            }
            else
            {
                $stepStatus[$stepName] = 'disabled';
            }

            if($index == $currentStepIndex) $stepStatus[$stepName] = 'current';
        }

        return $stepStatus;
    }

    /**
     * Get the start method of prompt design wizard.
     *
     * @param  string $referer
     * @access public
     * @return string
     */
    public function getPromptDesignStartMethod(string $referer = ''): string
    {
        return stripos($referer, 'timerbasicinfo') !== false ? 'timerBasicInfo' : 'promptBasicInfo';
    }

    /**
     * Get prompts available for calling (which are either active or created by the user) of a module for user.
     *
     * @param  string $module
     * @access public
     * @return array
     */
    public function getPromptsForUser($module)
    {
        return $this->dao->select('*')->from(TABLE_AI_AGENT)
            ->where('deleted')->eq(0)
            ->andWhere('module')->eq($module)
            ->andWhere('status')->eq('active')
            ->orderBy('id_desc')
            ->fetchAll('id', false);
    }

    /**
     * 获取当前入口页面可用的智能体列表
     * Get prompts available for current entry page.
     *
     * @param  string $module
     * @param  string $method
     * @param  string $displayPosition
     * @access public
     * @return array
     */
    public function getPromptsForEntryPage(string $module, string $method, string $displayPosition): array
    {
        if($displayPosition === 'detail' && $method !== 'view') return array();

        $prompts = $this->dao->select('*')->from(TABLE_AI_AGENT)
            ->where('deleted')->eq(0)
            ->andWhere('status')->eq('active')
            ->andWhere('`displayPosition`')->eq($displayPosition)
            ->andWhere('type')->ne('timer');

        if($displayPosition === 'detail')
        {
            $moduleMap   = $this->config->ai->moduleNameMap ?? array();
            $queryModule = $moduleMap[$module] ?? $module;
            $prompts     = $prompts->andWhere('module')->eq($queryModule)->fetchAll('id', false);
        }
        else
        {
            $actionPurpose = "{$module}.{$method}";
            $prompts       = $prompts->andWhere('actionPurpose')->eq($actionPurpose)->fetchAll('id', false);
        }

        $prompts = $this->filterPromptsForExecution($prompts, true);
        return array_values($prompts);
    }

    /**
     * Filter prompts by user's privilege and executable state.
     *
     * @param  array   $prompts
     * @param  bool    $keepUnauthorized  optional, whether to keep unauthorized prompts but set their `unauthorized` property to true.
     * @access public
     * @return array   filtered prompts, those unauthorized will be removed if `$keepUnauthorized` is false, unexecutable ones will always be removed.
     */
    public function filterPromptsForExecution($prompts, $keepUnauthorized = false)
    {
        if(empty($prompts)) return array();

        /* Remove the unexecutable ones. */
        $prompts = array_filter($prompts, array($this, 'isExecutable'));

        /* Timer agents are executed by scheduler, not page entry. */
        $prompts = array_filter($prompts, function($prompt){return $prompt->type != 'timer';});

        $moduleMap        = $this->config->ai->moduleNameMap ?? array();
        $reverseModuleMap = array_flip($moduleMap);

        /* Check user's privilege to the entry page. */
        foreach($prompts as $idx => $prompt)
        {
            $displayPosition = $prompt->displayPosition ?? '';
            if($displayPosition === 'form')
            {
                $page = explode('.', $prompt->actionPurpose, 2);
                if(count($page) !== 2)
                {
                    unset($prompts[$idx]);
                    continue;
                }

                list($m, $f) = $page;
                if(!empty($this->config->ai->targetForm[$m][$f]))
                {
                    $targetFormConfig = $this->config->ai->targetForm[$m][$f];
                    $m                = strtolower($targetFormConfig->m);
                    $f                = strtolower($targetFormConfig->f);
                }
                if(!commonModel::hasPriv($m, $f))
                {
                    if($keepUnauthorized) $prompts[$idx]->unauthorized = true;
                    else unset($prompts[$idx]);
                }
            }
            elseif($displayPosition === 'detail')
            {
                $entryModule = $reverseModuleMap[$prompt->module] ?? $prompt->module;
                if(!commonModel::hasPriv($entryModule, $entryModule == 'feedback' ? 'adminView' : 'view'))
                {
                    if($keepUnauthorized) $prompts[$idx]->unauthorized = true;
                    else unset($prompts[$idx]);
                }
            }
            else
            {
                unset($prompts[$idx]);
            }
        }
        return array_values($prompts);
    }

    /**
     * 获取禅道智能体的测试数据。
     * Get prompt test data.
     *
     * @param  object $prompt
     * @access public
     * @return array
     */
    public function getTestPromptData(object $prompt): array
    {
        $module       = $prompt->module ?? '';
        $promptSource = $prompt->source ?? '';
        $sampleModule = $this->getPromptSampleModule($module);
        $source       = explode(',', (string)$promptSource);
        $source       = array_filter($source, function($value) {return !empty($value);});

        $categorized = array();
        foreach($source as $value)
        {
            $path = explode('.', $value, 2);
            if(count($path) !== 2) continue;

            $prefix = $path[0];
            $column = $path[1];
            if(!isset($categorized[$prefix])) $categorized[$prefix] = array();
            $categorized[$prefix][] = $column;
        }

        $titleData = $this->getPromptDataSourceDefinition($module, $categorized);
        $testData  = $this->lang->ai->prompts->testData[$sampleModule] ?? array();
        if(empty($module) || empty($source) || empty($titleData) || empty($testData)) return array($testData, '');

        $result = $this->buildTestPromptDataPreview($module, $categorized, $titleData, $testData);

        return array($testData, $result);
    }

    /**
     * 构建智能体测试数据预览。
     * Build prompt test data preview.
     *
     * @param  string $module
     * @param  array  $categorized
     * @param  array  $titleData
     * @param  array  $testData
     * @access private
     * @return string
     */
    private function buildTestPromptDataPreview(string $module, array $categorized, array $titleData, array $testData): string
    {
        $result = '';
        foreach($categorized as $groupKey => $pathInfo)
        {
            if(empty($titleData[$groupKey]) || empty($testData[$groupKey])) continue;

            $result .= $this->isMultiRowTestPromptDataGroup($groupKey)
                ? $this->buildMultiRowTestPromptDataPreview($module, $groupKey, $pathInfo, $titleData, $testData)
                : $this->buildSingleRowTestPromptDataPreview($groupKey, $pathInfo, $titleData, $testData);
        }

        return $result;
    }

    /**
     * 判断测试数据分组是否为多行数据。
     * Check whether test prompt data group is multi-row.
     *
     * @param  string $groupKey
     * @access private
     * @return bool
     */
    private function isMultiRowTestPromptDataGroup(string $groupKey): bool
    {
        return in_array($groupKey, array('programplans', 'executions', 'stories', 'bugs', 'tasks', 'steps'));
    }

    /**
     * 构建多行测试数据预览。
     * Build multi-row test prompt data preview.
     *
     * @param  string $module
     * @param  string $groupKey
     * @param  array  $pathInfo
     * @param  array  $titleData
     * @param  array  $testData
     * @access private
     * @return string
     */
    private function buildMultiRowTestPromptDataPreview(string $module, string $groupKey, array $pathInfo, array $titleData, array $testData): string
    {
        if($module == 'release' && $groupKey == 'bugs')
        {
            if(!isset($titleData[$groupKey]['common']) || !isset($testData[$groupKey]['title'])) return '';
            return '##### ' . $titleData[$groupKey]['common'] . $this->lang->colon . "\n" . $testData[$groupKey]['title'] . "\n";
        }

        if(!isset($titleData[$groupKey]['common'])) return '';

        $result  = '##### ' . $titleData[$groupKey]['common'] . $this->lang->colon . "\n";
        $result .= $this->buildTestPromptDataTableHead($groupKey, $pathInfo, $titleData);

        $firstData = $this->getFirstTestPromptDataColumn($groupKey, $pathInfo, $testData);
        if($firstData === '') return $result;

        $count = count($testData[$groupKey][$firstData]);
        for($i = 0; $i < $count; $i++)
        {
            $result .= $this->buildTestPromptDataTableRow($groupKey, $pathInfo, $testData, $i);
        }

        return $result;
    }

    /**
     * 构建单行测试数据预览。
     * Build single-row test prompt data preview.
     *
     * @param  string $groupKey
     * @param  array  $pathInfo
     * @param  array  $titleData
     * @param  array  $testData
     * @access private
     * @return string
     */
    private function buildSingleRowTestPromptDataPreview(string $groupKey, array $pathInfo, array $titleData, array $testData): string
    {
        $result = '';
        foreach($pathInfo as $value)
        {
            if($groupKey == 'task' && $value == 'story') continue;
            if(!isset($titleData[$groupKey][$value]) || !isset($testData[$groupKey][$value])) continue;

            $result .= '##### ' . $titleData[$groupKey][$value] . $this->lang->colon . "\n";
            $result .= $testData[$groupKey][$value] . "\n";
        }

        return $result;
    }

    /**
     * 构建测试数据表头。
     * Build test prompt data table head.
     *
     * @param  string $groupKey
     * @param  array  $pathInfo
     * @param  array  $titleData
     * @access private
     * @return string
     */
    private function buildTestPromptDataTableHead(string $groupKey, array $pathInfo, array $titleData): string
    {
        $titleRow = '| ';
        $splitRow = '| ';
        foreach($pathInfo as $value)
        {
            if(!isset($titleData[$groupKey][$value])) continue;

            $titleRow .= $titleData[$groupKey][$value] . ' | ';
            $splitRow .= '--- | ';
        }

        return $titleRow . "\n" . $splitRow . "\n";
    }

    /**
     * 获取第一列存在的测试数据。
     * Get the first existing test prompt data column.
     *
     * @param  string $groupKey
     * @param  array  $pathInfo
     * @param  array  $testData
     * @access private
     * @return string
     */
    private function getFirstTestPromptDataColumn(string $groupKey, array $pathInfo, array $testData): string
    {
        foreach($pathInfo as $value)
        {
            if(isset($testData[$groupKey][$value])) return $value;
        }

        return '';
    }

    /**
     * 构建测试数据表格行。
     * Build test prompt data table row.
     *
     * @param  string $groupKey
     * @param  array  $pathInfo
     * @param  array  $testData
     * @param  int    $index
     * @access private
     * @return string
     */
    private function buildTestPromptDataTableRow(string $groupKey, array $pathInfo, array $testData, int $index): string
    {
        $result = '| ';
        foreach($pathInfo as $value)
        {
            if(!isset($testData[$groupKey][$value][$index])) continue;
            $result .= $testData[$groupKey][$value][$index] . ' | ';
        }

        return $result . "\n";
    }

    /**
     * Get role templates from db.
     *
     * @access public
     * @return array
     */
    public function getRoleTemplates()
    {
        return $this->dao->select('*')->from(TABLE_AI_AGENTROLE)
            ->where('deleted')->eq(0)
            ->fetchAll('id', false);
    }

    /**
     * add role template.
     *
     * @param  string    $role
     * @param  string    $characterization
     * @access public
     * @return false|int
     */
    public function createRoleTemplate($role, $characterization)
    {
        $roleTemplate = new stdclass();
        $roleTemplate->role = $role;
        $roleTemplate->characterization = $characterization;

        $this->dao->insert(TABLE_AI_AGENTROLE)
            ->data($roleTemplate)
            ->exec();
        if(dao::isError()) return false;

        return $this->dao->lastInsertID();
    }

    /**
     * Delete a role template.
     *
     * @param  int     $id
     * @access public
     * @return false|int
     */
    public function deleteRoleTemplate($id)
    {
        $this->dao->update(TABLE_AI_AGENTROLE)
            ->set('deleted')->eq(1)
            ->where('id')->eq($id)
            ->exec();
        if(dao::isError()) return false;

        return true;
    }

    /**
     * Update a role template.
     *
     * @param  string    $role
     * @param  string    $characterization
     * @access public
     * @return bool
     */
    public function updateRoleTemplate($id, $role, $characterization)
    {
        $roleTemplate = new stdclass();
        $roleTemplate->role = $role;
        $roleTemplate->characterization = $characterization;

        $this->dao->update(TABLE_AI_AGENTROLE)
            ->data($roleTemplate)
            ->where('id')->eq($id)
            ->exec();
        if(dao::isError()) return false;

        return true;
    }

    /**
     * Get assistants.
     * @param  pager    $pager
     * @param  string   $orderBy
     * @access public
     * @return array
     */
    public function getAssistants($pager = null, $orderBy = 'id_desc')
    {
        return $this->dao->select('*')->from(TABLE_AI_ASSISTANT)
            ->where('deleted')->eq('0')
            ->orderBy($orderBy)
            ->page($pager)
            ->fetchAll('id', false);
    }

    public function getAssistantsByModel($modelId, $enabled = true)
    {
        return $this->dao->select('*')->from(TABLE_AI_ASSISTANT)
            ->where('`modelId`')->eq($modelId)
            ->andWhere('deleted')->eq('0')
            ->andWhere('enabled')->eq($enabled ? '1' : '0')
            ->fetchAll('id', false);
    }

    /**
     * Get assistant by id.
     * @param  int    $assistantId
     * @access public
     * @return object
     */
    public function getAssistantById($assistantId)
    {
        return $this->dao->select('*')->from(TABLE_AI_ASSISTANT)
            ->where('id')->eq($assistantId)
            ->fetch();
    }

    /**
     * create an assistant.
     * @param  object    $assistant
     * @access public
     * @return bool
     */
    public function createAssistant($assistant, $publish = false)
    {
        $assistant->createdDate = helper::now();
        if($publish)
        {
            $assistant->publishedDate = helper::now();
            $assistant->enabled = '1';
        }
        else
        {
            $assistant->enabled = '0';
        }
        $this->dao
            ->insert(TABLE_AI_ASSISTANT)
            ->data($assistant)
            ->exec();
        if (dao::isError()) return false;
        $assistantId = $this->dao->lastInsertID();
        $this->loadModel('action')->create('aiAssistant', $assistantId, 'created');
        if($publish)
        {
            $this->loadModel('action')->create('aiAssistant', $assistantId, 'online');
        }
        return true;
    }

    /**
     * update an assistant.
     * @param  object $assistant
     * @access public
     * @return bool
     */
    public function updateAssistant($assistant)
    {
        $originAssistant = $this->getAssistantById($assistant->id);

        $actionType = 'edited';

        if(!empty($originAssistant))
        {
            $changedFields = array();
            foreach($assistant as $key => $value)
            {
                if($value != $originAssistant->$key) $changedFields[] = $key;
            }

            if(count($changedFields) == 1 && current($changedFields) == 'status')
            {
                $actionType = $assistant->enabled == '0' ? 'offline' : 'online';
            }
            else
            {
                $changes = commonModel::createChanges($originAssistant, $assistant);
            }
        }

        foreach ($assistant as $key => $value)
        {
            if(isset($originAssistant->$key)) $originAssistant->$key = $value;
        }
        if(empty($originAssistant->publishedDate))
        {
            unset($originAssistant->publishedDate);
        }

        $this->dao->update(TABLE_AI_ASSISTANT)
            ->data($originAssistant)
            ->where('id')->eq($assistant->id)
            ->exec();
        if(dao::isError()) return false;

        if(!empty($changes))
        {
            $actionId = $this->loadModel('action')->create('aiAssistant', $assistant->id, $actionType);
            $this->action->logHistory($actionId, $changes);
        }

        return true;
    }

    /**
     * Toggle an assistant.
     * @param  int    $assistantId
     * @param  bool   $enabled
     * @access public
     * @return bool
     */
    public function toggleAssistant($assistantId, $enabled)
    {
        $this->dao->update(TABLE_AI_ASSISTANT)
            ->set('enabled')->eq($enabled ? '1' : '0')
            ->set('`publishedDate`')->eq($enabled ? helper::now() : null)
            ->where('id')->eq($assistantId)
            ->exec();
        if(dao::isError()) return false;

        $actionType = $enabled ? 'online' : 'offline';
        $this->loadModel('action')->create('aiAssistant', $assistantId, $actionType);

        return true;
    }

    /**
     * Find assistants name is duplicate.
     * @param  string $AssistantName
     * @param  int    $modelId
     * @access public
     * @return object
     */
    public function checkAssistantDuplicate($AssistantName, $modelId)
    {
        return $this->dao->select('*')->from(TABLE_AI_ASSISTANT)
            ->where('name')->eq($AssistantName)
            ->andWhere('`modelId`')->eq($modelId)
            ->andWhere('deleted')->eq('0')
            ->fetch();
    }

    /**
     * 加载表单页面上下文对象
     * Load form page context objects.
     *

    /**
     * 获取表单页面的 AI 可填充字段
     * Get allowed fields for a form page.
     *
     * @param  string $module
     * @param  string $method
     * @access public
     * @return array
     */
    public function getFormAllowedFields(string $module, string $method): array
    {
        $workflowaction = $this->loadModel('workflowaction');
        if($workflowaction !== false)
        {
            $fields = $workflowaction->getPageFields($module, $method);
            if(!empty($fields))
            {
                $allowedFields = array();
                foreach($fields as $fieldName => $field)
                {
                    if(!empty($field->readonly)) continue;
                    if(strpos($fieldName, 'sub_') === 0) continue;
                    $allowedFields[] = $fieldName;
                }
                return $allowedFields;
            }
        }

        return array();
    }

    /**
     * 获取模块的标准字段标签映射（字段名 → 显示名称）。
     * Get standard field labels of a module, used as authoritative display names.
     *
     * @param  string $module
     * @access public
     * @return array
     */
    public function getFormFieldLabels(string $module): array
    {
        $this->app->loadLang($module);
        if(empty($this->lang->$module)) return array();

        $excludes = array('common', 'error', 'menu', 'statusList', 'priList', 'typeList', 'moduleList', 'actionList', 'moreActions', 'moduleActions', 'dtable', 'featurebar');
        $labels   = array();
        foreach($this->lang->$module as $field => $value)
        {
            if(!is_string($value) || $value === '') continue;
            if(empty($field) || !preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', $field)) continue;
            if(in_array($field, $excludes)) continue;
            $labels[$field] = $value;
        }

        return $labels;
    }

    /**
     * 从 formSchema 字段值加载关联上下文对象并构建描述文本。
     * Load context objects from form schema and build description text.
     *
     * @param  array  $formSchema getFormSchema() 返回的表单结构
     * @access public
     * @return string
     */
    public function loadContextFromFormSchema(array $formSchema): string
    {
        $fields = $formSchema['fields'] ?? array();
        if(empty($fields)) return '';

        $objectTypes    = (array)$this->config->ai->formContextObjectTypes;
        $relationChain  = (array)$this->config->ai->formContextRelationChain;
        $pageLevelTypes = (array)$this->config->ai->formContextPageLevelTypes;
        $context        = array();

        foreach($fields as $field)
        {
            $fieldName = $field['name'] ?? '';
            if(empty($fieldName)) continue;

            $value = $field['currentValue'] ?? '';
            if($value === '' || $value === null) continue;

            $numVal = (int)$value;
            if($numVal <= 0) continue;

            $cleanName = strtolower(preg_replace('/_?id$/', '', $fieldName));
            if(!in_array($cleanName, $objectTypes)) continue;

            if(!$this->loadModel('zai')->canViewObject($cleanName, $numVal)) continue;

            $object = $this->loadModel($cleanName)->getById($numVal);
            if(empty($object)) continue;

            $context[$cleanName] = $object;
        }

        foreach($relationChain as $fromModule => $links)
        {
            if(!isset($context[$fromModule])) continue;
            $object = $context[$fromModule];

            foreach($links as $link)
            {
                $linkModule = $link['module'];
                if(isset($context[$linkModule])) continue;

                if(!empty($link['via']) && $link['via'] === 'projectproduct')
                {
                    $linkID = $this->loadModel('product')->getProductIDByProject($object->id, true);
                    if(empty($linkID)) continue;
                }
                elseif(!empty($link['field']))
                {
                    $linkID = (int)($object->{$link['field']} ?? 0);
                    if($linkID <= 0) continue;
                }
                else continue;

                if(!$this->loadModel('zai')->canViewObject($linkModule, $linkID)) continue;

                $linkObject = $this->loadModel($linkModule)->getById($linkID);
                if(empty($linkObject)) continue;

                $context[$linkModule] = $linkObject;
            }
        }

        if(empty($context)) return '';

        $lines = array();
        foreach($context as $module => $object)
        {
            $label = $this->lang->ai->moduleList[$module] ?? $module;
            $id    = (int)$object->id;

            if(in_array($module, $pageLevelTypes))
            {
                $lines[] = "{$label}：#{$id}";

                if(!empty($object->name))                          $lines[] = "  name：{$object->name}";
                if(!empty($object->begin) || !empty($object->end)) $lines[] = "  begin：" . ($object->begin ?? '') . " ~ " . ($object->end ?? '');
                if(!empty($object->desc))                          $lines[] = "  desc：" . strip_tags($object->desc);
                if(!empty($object->model))                         $lines[] = "  model：{$object->model}";
            }
            else
            {
                $lines[] = "{$label}：#{$id}";
                $title   = $object->title ?? $object->name ?? '';

                if(!empty($title))          $lines[] = "  title：{$title}";
                if(!empty($object->spec))   $lines[] = "  spec：" . strip_tags($object->spec);
                if(!empty($object->pri))    $lines[] = "  pri：{$object->pri}";
                if(!empty($object->status)) $lines[] = "  status：{$object->status}";
            }
        }

        return implode("\n", $lines);
    }

    /**
     * 过滤字段白名单
     * Filter fields to only allowed ones.
     *
     * @param  array $fields
     * @param  array $allowed
     * @access public
     * @return array
     */
    public function filterAllowedFields(array $fields, array $allowed)
    {
        if(empty($allowed)) return $fields;

        $filtered = array();
        foreach($fields as $name => $field)
        {
            if(in_array($name, $allowed)) $filtered[$name] = $field;
        }

        return $filtered ?: $fields;
    }

    public function deleteAssistant($assistantId)
    {
        $this->dao->update(TABLE_AI_ASSISTANT)
            ->set('deleted')->eq('1')
            ->where('id')->eq($assistantId)
            ->exec();
        if(dao::isError()) return false;

        $this->loadModel('action')->create('aiAssistant', $assistantId, 'deleted');

        return true;
    }

    /**
     * 发送 HTTP 请求。
     * Send HTTP request.
     *
     * @param  string $requestType
     * @param  string $url
     * @param  array  $data
     * @param  array  $header
     * @access public
     * @return string|false
     */
    public function http(string $requestType, string $url, array $data = array(), array $header = array()): string|false
    {
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_ENCODING, '');
        curl_setopt($curl, CURLOPT_MAXREDIRS, 10);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($curl, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($curl, CURLOPT_TIMEOUT, 120);

        $requestType = strtoupper($requestType);
        if($requestType === 'GET')
        {
            curl_setopt($curl, CURLOPT_HTTPGET, true);
        }
        elseif($requestType === 'POST')
        {
            curl_setopt($curl, CURLOPT_POST, true);
        }
        else
        {
            curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $requestType);
        }

        $hasFile = false;
        if(!empty($data))
        {
            foreach($data as $value)
            {
                if($value instanceof CURLFile)
                {
                    $hasFile = true;
                    break;
                }
            }

            curl_setopt($curl, CURLOPT_POSTFIELDS, $hasFile ? $data : json_encode($data, JSON_UNESCAPED_UNICODE));
        }

        curl_setopt($curl, CURLOPT_HTTPHEADER, $header);

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        if(curl_errno($curl))
        {
            dao::$errors[] = sprintf($this->lang->zai->callZaiAPIFailed, $url, curl_error($curl));
            helper::closeCurl($curl);
            return false;
        }
        helper::closeCurl($curl);

        if($httpCode < 200 || $httpCode >= 300)
        {
            dao::$errors[] = sprintf($this->lang->zai->callZaiAPIFailed, $url, "HTTP $httpCode, response: $response");
            return false;
        }

        return $response;
    }
}

/**
 * Exception class for response from AI.
 */
class AIResponseException extends Exception
{
    /**
     * Type of response error, error messages are defined in lang files with type as key.
     *
     * See `$lang->ai->aiResponseException`.
     *
     * @var    string
     * @access public
     */
    public $type;

    /**
     * Response with error.
     *
     * @var    string|object
     * @access public
     */
    public $response;

    /**
     * Create a AIResponseException, load error message from lang file.
     *
     * @param  string        $type
     * @param  string|object $response
     * @access public
     * @return void
     */
    public function __construct($type, $response)
    {
        global $app;
        $this->type     = $type;
        $this->response = $response;
        $this->message  = zget($app->lang->ai->aiResponseException, $type, '');
    }
}
