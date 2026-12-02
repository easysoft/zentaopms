<?php
declare(strict_types=1);
namespace zin;

class dtable extends wg
{
    protected static array $defineProps = array(
        'className?:string="shadow ring rounded"', // CSS 类。
        'id?:string',                              // ID。
        'customCols?: bool|array',                 // 是否支持自定义列。
        'cols?:array',                             // 表格列配置。
        'dataModifier?:callable|array',            // 数据处理函数。
        'data?:array',                             // 表格数据源。
        'module?:string',                          // 模块信息，主要是获取语言项。
        'moduleName?:string',                      // 模块名，不传入则使用$app->moduleName。
        'methodName?:string',                      // 方法名，不传入则使用$app->methodName。
        'emptyTip?:string',                        // 表格数据源为空时显示的文本。
        'createTip?:string',                       // 表格数据源为空时的创建文本。
        'createLink?:array|string',                // 表格数据源为空时的创建链接。
        'createAttr?:string',                      // 表格数据源为空时的创建链接属性。
        'sortLink?:array|string',                  // 排序链接。
        'orderBy?:string',                         // 排序字段。
        'loadPartial?: bool',                      // 启用部分加载，不更新浏览器地址栏 URL。
        'loadOptions?: array',                     // 分页和排序加载选项。
        'userMap?: array',                         // 用户账号姓名对应列表
        'unassignedText?: string',                 // 未指派文本
        'extensible?: bool=true'                   // 是否获取工作流扩展字段
    );

    static $dtableID = 0;

    public static function getPageJS(): ?string
    {
        return file_get_contents(__DIR__ . DS . 'js' . DS . 'v1.js');
    }

    protected function created()
    {
        global $app;

        if(!$this->hasProp('id'))
        {
            $defaultID = "table-{$app->rawModule}-{$app->rawMethod}";
            $this->setProp('id', static::$dtableID ? ($defaultID . static::$dtableID) : $defaultID);
            static::$dtableID++;
        }

        $module = $this->prop('module', $app->rawModule);
        if(!isset($app->lang->$module)) $app->loadLang($module);

        /* Set col default name and title. */
        $this->initCustomCols();
        $this->initCols($module);
        $this->initSortLink();
        $this->initFooterBar();

        $tableData = $this->prop('data', array());
        $dataModifier = $this->prop('dataModifier');
        if($dataModifier)
        {
            if(is_callable($dataModifier))
            {
                $tableData = array_map($dataModifier, $tableData);
            }
            elseif(is_array($dataModifier))
            {
                foreach($dataModifier as $key => $modifier)
                {
                    foreach($tableData as $index => &$item)
                    {
                        $item[$key] = $modifier($item[$key], $item, $index);
                    }
                }
            }
        }
        $this->setProp('data', array_values($tableData));
    }

    /**
     * 格式化排序链接及默认值。
     * Format sorting links and default values.
     *
     * @access public
     * @return void
     */
    public function initSortLink()
    {
        $orderBy = $this->prop('orderBy', data('orderBy'));
        if(is_string($orderBy))
        {
            list($orderByName, $orderByType) = explode('_', strpos($orderBy, '_') === false ? $orderBy . '_desc' : $orderBy);
            $this->setProp('orderBy', array($orderByName => $orderByType));
        }
    }

    /**
     * 格式化表格自定义列属性
     * Format table custom column properties
     *
     * @access public
     * @return void
     */
    public function initCustomCols()
    {
        global $app;

        $customColsProp = $this->prop('customCols');
        $moduleName     = $this->prop('moduleName') ? $this->prop('moduleName') : $app->moduleName;
        $methodName     = $this->prop('methodName') ? $this->prop('methodName') : $app->methodName;
        if($customColsProp)
        {
            $app->loadLang('datatable');
            $customUrl      = is_bool($customColsProp) || empty($customColsProp['url']) ? null : $customColsProp['url'];
            $customUrl      = $customUrl ? $customUrl : createLink('datatable', 'ajaxcustom', "module=$moduleName&method=$methodName");
            $globalUrl      = is_bool($customColsProp) || empty($customColsProp['globalUrl']) ? null : $customColsProp['globalUrl'];
            $resetUrl       = is_bool($customColsProp) || empty($customColsProp['resetUrl']) ? null : $customColsProp['resetUrl'];
            $resetGlobalUrl = is_bool($customColsProp) || empty($customColsProp['resetGlobalUrl']) ? null : $customColsProp['resetGlobalUrl'];

            $customCols           = array();
            $customCols['custom'] = array('url' => $customUrl, 'text' => $app->lang->datatable->custom);
            if($app->user->admin) $customCols['setGlobal'] = array('url' => $globalUrl ? $globalUrl : createLink('datatable', 'ajaxsaveglobal', "module={$moduleName}&method={$methodName}"), 'text' => $app->lang->datatable->setGlobal);
            $customCols['reset'] = array('url' => $resetUrl ? $resetUrl : createLink('datatable', 'ajaxreset', "module={$moduleName}&method={$methodName}"), 'text' => $app->lang->datatable->reset);
            if($app->user->admin) $customCols['resetGlobal'] = array('url' => $resetGlobalUrl ? $resetGlobalUrl : createLink('datatable', 'ajaxreset', "module={$moduleName}&method={$methodName}&system=1"), 'text' => $app->lang->datatable->resetGlobal);
            $customCols['saveFieldsUrl'] = str_replace('ajaxcustom', 'ajaxsavefields', $customUrl);

            $this->setProp('customCols', $customCols);
            $this->setProp('customCol', true);

            $fixedLeftWidth = $this->prop('fixedLeftWidth');
            if($fixedLeftWidth)
            {
                $this->triggerError('Table custom columns feature is enabled, it\'s not recommended to set the fixedLeftWidth property, because it restricts the user from resizing fixed columns, you can remove the setting code: "set::fixedLeftWidth(' . json_encode($fixedLeftWidth) . ')".', E_USER_NOTICE);
            }
        }
    }

    /**
     * 格式化表格列配置。
     * Format table column configuration.
     *
     * @param  string $module
     * @access public
     * @return void
     */
    public function initCols(string $module)
    {
        global $app, $lang;

        /* datagrid 插件参数，设置datasource后，不需要设置cols和data参数，参考https://github.com/easysoft/zui/blob/dev/lib/dtable/src/plugins/datagrid/index.ts#L28 */
        /* the datagrid plugin parameters, if the datasource is set, the cols and data parameters are not needed, refer to https://github.com/easysoft/zui/blob/dev/lib/dtable/src/plugins/datagrid/index.ts#L28 */
        $datasource = $this->prop('datasource');
        $plugins    = $this->prop('plugins');
        if(!empty($datasource) && in_array('datagrid', $plugins)) return $this->setProp('datasource', $datasource);

        $colConfigs = $this->prop('cols');
        $dataPairs  = $this->prop('userMap', array());
        $moduleName = $this->prop('moduleName', $app->getModuleName());
        $methodName = $this->prop('methodName', $app->getMethodName());

        foreach($colConfigs as $field => &$config)
        {
            if(is_object($config)) $config = (array)$config;

            if(!isset($config['name']))  $config['name']  = $field;
            if(!isset($config['title'])) $config['title'] = zget($app->lang->{$module}, $config['name'], $config['name']);
            if(isset($config['link']) && is_array($config['link'])) $config['link'] = $this->getLink($config['link']);
            if(isset($config['assignLink']) && is_array($config['assignLink'])) $config['assignLink'] = $this->getLink($config['assignLink']);

            if(!empty($config['type']) && $config['type'] == 'control') $config = $this->initFormCol($config);
            if(!empty($config['actionsMap'])) $config['actionsMap'] = $this->initActions($config['actionsMap'], $module);

            if(!empty($config['delimiter']))
            {
                if(!empty($config['map']))     $dataPairs = $config['map'];
                if(!empty($config['userMap'])) $dataPairs = $config['userMap'];

                $config['dataPairs'] = $dataPairs;
                $config['delimiter'] = is_string($config['delimiter']) ? $config['delimiter'] : ',';
                $config['map']       = jsRaw("window.setMultipleCell");
            }

            if(isset($config['type']))
            {
                if($config['type'] === 'pri' && !isset($config['priList']) && !$this->prop('priList'))
                {
                    if(isset($lang->$moduleName->priList))   $this->setProp('priList', $lang->$moduleName->priList);
                    elseif($methodName === 'task') $this->setProp('priList', $lang->task->priList);
                }
                if($config['type'] === 'severity' && !isset($config['severityList']) && !$this->prop('severityList'))
                {
                    if(isset($lang->$moduleName->severityList)) $this->setProp('severityList', $lang->$moduleName->severityList);
                    elseif($methodName === 'bug') $this->setProp('priList', $lang->bug->severityList);
                }
                if($config['type'] === 'assign' && !isset($config['currentUser']) && isset($app->user) && !$this->prop('currentUser'))
                {
                    $this->setProp('currentUser', $app->user->account);
                }
            }

            if(isset($config['modifier']))
            {
                $modifier = $config['modifier'];
                if($modifier)
                {
                    $tableData = $this->prop('data', array());
                    $key       = $config['name'];
                    if(!is_array($modifier)) $modifier = array($modifier);
                    foreach($tableData as &$item)
                    {
                        foreach($modifier as $subModifier)
                        {
                            if(!is_callable($subModifier)) continue;
                            if($subModifier == 'strip_tags' && empty(zget($item, $key, ''))) continue;

                            if($subModifier instanceof \Closure) $subModifier = $subModifier->bindTo($item);

                            if(is_object($item)) $item->$key = $subModifier($item->$key);
                            else                 $item[$key] = $subModifier($item[$key]);
                        }
                    }
                    $this->setProp('data', array_values($tableData));
                }
                unset($config['modifier']);
            }
        }

        $this->setProp('cols', array_values($colConfigs));
    }

    /**
     * 格式化表格表单列配置。
     * Format table form column configuration.
     *
     * @param  array  $config
     * @access public
     * @return array
     */
    public function initFormCol(array $config): array
    {
        if(!empty($config['control']) && is_string($config['control']))
        {
            if(strpos($config['control'], 'RAWJS<') === 0) return $config; // 自定义回调函数
            $config['control'] = array('type' => $config['control']);
        }

        if(isset($config['controlItems']))
        {
            if(empty($config['control'])) $config['control'] = array('type' => 'picker');

            $items    = $config['controlItems'];
            $newItems = array();
            foreach($items as $key => $value)
            {
                if(is_numeric($key) && is_array($value)) $newItems[] = $value;
                else $newItems[] = array('text' => $value, 'value' => $key);
            }
            $config['control']['props']['items'] = $newItems;
            unset($config['controlItems']);

            if(isset($config['defaultValue'])) $config['control']['props']['defaultValue'] = $config['defaultValue'];
        }

        return $config;
    }

    /**
     * 格式化表格操作列配置。
     * Format table action column configuration.
     *
     * @param  array  $actionsMap
     * @param  string $module
     * @access public
     * @return array
     */
    public function initActions(array $actionsMap,  string $module): array
    {
        if(empty($actionsMap)) return $actionsMap;

        global $app;
        foreach($actionsMap as &$action)
        {
            if(isset($action['data-toggle']) && !isset($action['data-position'])) $action['data-position'] = 'center';

            $className = zget($action, 'className', '');
            if(!empty($action['ajaxSubmit']))
            {
                $className .= ' ajax-submit';
                if(!isset($action['data-confirm'])) $action['data-confirm'] = zget($app->lang->$module, 'confirmDelete');
            }
            $action['className'] = "{$className} text-primary";
        }

        return $actionsMap;
    }

    /**
     * 获取列表中批量委派数字员工对应的对象类型。
     * Get the object type for batch assigning AI teammates in a list.
     *
     * @param  string $moduleName
     * @param  string $methodName
     * @access protected
     * @return string
     */
    protected function getAITeammateBatchObjectType(string $moduleName, string $methodName): string
    {
        if($methodName == 'browse') return $moduleName;

        $methodObjectMap = array();
        $methodObjectMap['story']     = 'story';
        $methodObjectMap['task']      = 'task';
        $methodObjectMap['bug']       = 'bug';
        $methodObjectMap['leftBug']   = 'bug';
        $methodObjectMap['testcase']  = 'testcase';
        $methodObjectMap['execution'] = 'execution';

        if(!isset($methodObjectMap[$methodName])) return '';

        $containerModules = array('my', 'project', 'execution', 'productplan', 'release');
        if(in_array($moduleName, $containerModules)) return $methodObjectMap[$methodName];

        $objectModules = array('story', 'requirement', 'epic', 'task', 'bug', 'testcase', 'execution');
        if(in_array($moduleName, $objectModules)) return $moduleName;

        return '';
    }

    /**
     * 获取当前列表数据中的对象类型。
     * Get object types from the current list data.
     *
     * @param  string $objectType
     * @access protected
     * @return array
     */
    protected function getAITeammateBatchObjectTypes(string $objectType): array
    {
        $storyTypes = array('all', 'epic', 'requirement', 'story');
        if(!in_array($objectType, $storyTypes)) return empty($objectType) ? array() : array($objectType);

        $objectTypes = array();
        $collectTypes = function($rows) use (&$collectTypes, &$objectTypes, $storyTypes)
        {
            if(!is_array($rows)) return;

            foreach($rows as $row)
            {
                $rowType = (string)zget($row, 'type', '');
                if(in_array($rowType, $storyTypes) && $rowType !== 'all') $objectTypes[$rowType] = $rowType;

                $children = zget($row, 'children', array());
                if(!empty($children)) $collectTypes($children);
            }
        };
        $collectTypes($this->prop('data'));

        if(empty($objectTypes) && $objectType !== 'all') $objectTypes[$objectType] = $objectType;
        return array_values($objectTypes);
    }

    /**
     * 构建批量委派数字员工的底部工具栏菜单。
     * Build the batch AI teammate menu for the table footer.
     *
     * @param  string $objectType
     * @access protected
     * @return array|null
     */
    protected function buildAITeammateBatchItem(string $objectType): ?array
    {
        global $app, $config, $lang;

        if($app->rawModule == 'execution' && $app->rawMethod == 'importtask') return null;
        if(empty($objectType) || empty($config->enableAITeammate)) return null;
        if(in_array($config->edition, array('open', 'gitfox'))) return null;
        if(!hasPriv('aiteammate', 'assignagent') || isAjaxRequest('modal')) return null;

        $from = (string)data('from');
        if(in_array($from, array('doc', 'ai'))) return null;

        static $zaiConfigured = null;
        if($zaiConfigured === null) $zaiConfigured = (bool)$app->control->loadModel('zai')->getSetting();
        if(!$zaiConfigured) return null;

        $aiModel             = $app->control->loadModel('ai');
        $promptIDs           = array();
        $promptObjectTypeMap = array();
        foreach($this->getAITeammateBatchObjectTypes($objectType) as $currentObjectType)
        {
            $prompts = $aiModel->getPromptsForEntryPage($currentObjectType, 'view', 'detail');
            foreach($prompts as $prompt)
            {
                if(!empty($prompt->unauthorized)) continue;

                $promptID = (int)$prompt->id;
                $promptIDs[$promptID] = $promptID;
                $promptObjectTypeMap[(string)$promptID][$currentObjectType] = $currentObjectType;
                if(!empty($prompt->code)) $promptObjectTypeMap[$prompt->code][$currentObjectType] = $currentObjectType;
            }
        }
        if(empty($promptIDs)) return null;

        $teammateModel = $app->control->loadModel('aiteammate');
        if(!method_exists($teammateModel, 'getAvailableByPromptIDs')) return null;

        $teammates = $teammateModel->getAvailableByPromptIDs(array_values($promptIDs));
        if(empty($teammates)) return null;

        $app->loadLang('ai');
        $app->loadLang('aiteammate');

        $tableSelector = '#' . $this->prop('id');
        $menuItems     = array();
        foreach($teammates as $teammate)
        {
            $teammateObjectTypes = array();
            foreach(explode(',', $teammate->agents) as $agent)
            {
                $agent = trim($agent);
                if(isset($promptObjectTypeMap[$agent])) $teammateObjectTypes = arrayUnion($teammateObjectTypes, $promptObjectTypeMap[$agent]);
            }

            $avatar = html::avatar(array(
                'avatar'  => $teammate->avatar,
                'account' => $teammate->name
            ), '20', 'rounded-full', '', 'span');
            $name = sprintf($lang->ai->promptMenu->assignedTo, $teammate->name);
            $url  = helper::createLink('aiteammate', 'assignagent', "teammateID={$teammate->id}&objectType={$objectType}&objectID=0&pageInfo={$objectType},view&from=batch");

            $menuItems[] = array(
                'text'              => array('html' => $avatar . $name, 'class' => 'flex items-center gap-1'),
                'innerClass'        => 'ai-teammate-batch-btn',
                'data-url'          => $url,
                'data-table'        => $tableSelector,
                'data-object-type'  => $objectType,
                'data-object-types' => implode(',', $teammateObjectTypes)
            );
        }

        return array(
            'caret'            => 'up',
            'text'             => sprintf($lang->ai->promptMenu->assignedTo, $lang->aiteammate->common),
            'type'             => 'dropdown',
            'className'        => 'secondary ai-teammate-batch-toggle',
            'items'            => $menuItems,
            'data-table'       => $tableSelector,
            'data-object-type' => $objectType,
            'data-placement'   => 'top-start',
            'data-menu'        => array('searchBox' => true, 'class' => 'ai-teammate-menu')
        );
    }

    /**
     * 格式化表格底部工具栏配置。
     * Format table bottom toolbar configuration.
     *
     * @access public
     * @return void
     */
    public function initFooterBar()
    {
        global $app, $config;

        $footToolbar = $this->prop('footToolbar');
        $hasClass    = true;
        if(!empty($footToolbar))
        {
            if(!is_array($footToolbar))     $footToolbar = array('items' => array($footToolbar));
            if(array_is_list($footToolbar)) $footToolbar = array('items' => $footToolbar);
            $footToolbarItems = array();
            if(isset($footToolbar['items']))
            {
                foreach($footToolbar['items'] as $item)
                {
                    if($item instanceof item) $item = $item->props->toJSON();
                    $footToolbarItems[] = $item;
                    if(!isset($item['className'])) $hasClass = false;
                }
                $footToolbar['items'] = $footToolbarItems;
            }

        }

        if(!in_array($config->edition, array('open', 'gitfox')))
        {
            $moduleName = $this->prop('moduleName') ? $this->prop('moduleName') : $app->moduleName;
            $methodName = $this->prop('methodName') ? $this->prop('methodName') : $app->methodName;

            $module = '';
            if($methodName == 'browse') $module = $moduleName;
            if(($moduleName == 'project' || $moduleName == 'execution') && $methodName == 'bug')      $module = 'bug';
            if(($moduleName == 'project' || $moduleName == 'execution') && $methodName == 'testcase') $module = 'testcase';
            if(($moduleName == 'project' || $moduleName == 'execution') && $methodName == 'task')     $module = 'task';
            if(($moduleName == 'project' || $moduleName == 'execution') && $methodName == 'story')    $module = 'story';
            if($moduleName == 'project'   && $methodName == 'execution') $module = 'execution';
            if($moduleName == 'execution' && $methodName == 'all')       $module = 'execution';
            if($moduleName == 'product'   && $methodName == 'all')       $module = 'product';
            if($moduleName == 'program'   && $methodName == 'browse')    $module = '';

            if($module)
            {
                $groupID = $app->control->loadModel('workflowgroup')->getGroupIDByData($module, current($this->prop('data')));
                $flowFooterBar = $app->control->loadModel('flow')->buildDtableFootToolbar($module, $groupID);
                if($flowFooterBar)
                {
                    $this->setProp('footer', array('checkbox', 'toolbar', 'checkedInfo', 'flex', 'pager'));
                    $footToolbar['items'][] = current($flowFooterBar);
                }
            }
        }

        $moduleName = $this->prop('moduleName') ? $this->prop('moduleName') : $app->moduleName;
        $methodName = $this->prop('methodName') ? $this->prop('methodName') : $app->methodName;
        $objectType = $this->getAITeammateBatchObjectType($moduleName, $methodName);
        $aiTeammateBatchItem = $this->buildAITeammateBatchItem($objectType);
        if($aiTeammateBatchItem)
        {
            if(empty($footToolbar)) $footToolbar = array('items' => array());
            $footToolbar['items'][] = $aiTeammateBatchItem;
        }

        if(!empty($footToolbar))
        {
            if(!$hasClass) $footToolbar['btnProps'] = array('className' => 'secondary', 'size' => 'sm');

            $this->setProp('checkable', true);
            $this->setProp('footToolbar', $footToolbar);
        }
    }

    /**
     * 获取字段链接。
     * Get link to the field.
     *
     * @param  array        $setting
     * @access protected
     * @return array|string
     */
    protected function getLink(array $setting): array|string
    {
        if(!empty($setting['url']))
        {
            $url = $setting['url'];
            if(!empty($url['module']) && !empty($url['method']))
            {
                if(!hasPriv($url['module'], $url['method'])) return '';
                $setting['url'] = createLink($url['module'], $url['method'], zget($url, 'params', ''), '', !empty($setting['onlybody']));
            }
            return $setting;
        }
        else if(!empty($setting['module']) && !empty($setting['method']))
        {
            if($setting['module'] != '{module}' && $setting['method'] != '{module}' && !hasPriv($setting['module'], $setting['method'])) return '';
            $url = createLink($setting['module'], $setting['method'], zget($setting, 'params', ''), '', !empty($setting['onlybody']));
            if(empty($setting['target'])) return $url;

            return array('url' => $url, 'target' => $setting['target']);
        }
        return $setting;
    }

    protected function build()
    {
        global $lang, $app;

        if(empty($this->prop('data')))
        {
            $emptyTip   = $this->prop('emptyTip', $lang->noData);
            $createLink = !empty($this->prop('createLink')) ? $this->prop('createLink') : '';
            if(is_string($emptyTip))
            {
                if(!empty($createLink))
                {
                    $createTip  = $this->prop('createTip', $lang->create);
                    $createAttr = $this->prop('createAttr', '');
                    if(strpos($createAttr, 'data-app') === false) $createAttr .= " data-app='{$app->tab}'";
                    $emptyTip   = array('html' => "<div class='text-gray'>$emptyTip</div><a class='btn primary-pale border-primary' href='$createLink' $createAttr><i class='icon icon-plus'></i> $createTip</a>", 'className' => 'row gap-4 items-center');
                }
                else
                {
                    $emptyTip = array('html' => "$emptyTip", 'className' => 'text-gray');
                }
            }
            $this->setProp('emptyTip', $emptyTip);
            $this->setProp('customCols', false);
        }

        if(!$this->prop('checkInfo'))
        {
            $this->setProp('checkInfo', jsRaw(<<<JS
            function(_, layout)
            {
                const checkedCount = this.getChecks().length;
                if(checkedCount) return {html: "{$lang->selectedItems}".replace('{0}', checkedCount)};
                return {html: "{$lang->pager->totalCount}".replace('{recTotal}', this.layout.allRows.length)};
            }
            JS));
        }

        if(!$this->prop('unassignedText'))
        {
            $this->setProp('unassignedText', $lang->noAssigned);
        }

        return zui::dtable
        (
            $this->hasProp('id') ? set::_id($this->prop('id') . '_table') : null,
            inherit($this)
        );
    }
}
