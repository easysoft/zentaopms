<?php
declare(strict_types=1);
/**
 * The formBase widget class file of zin module of ZenTaoPMS.
 *
 * @copyright   Copyright 2009-2023 禅道软件（青岛）有限公司(ZenTao Software (Qingdao) Co., Ltd. www.zentao.net)
 * @license     ZPL(https://zpl.pub/page/zplv12.html) or AGPL(https://www.gnu.org/licenses/agpl-3.0.en.html)
 * @author      sunhao<sunhao@easycorp.ltd>
 * @package     zin
 * @link        http://www.zentao.net
 */
namespace zin;

/**
 * 基础表单（formBase）部件类，支持 Ajax 提交
 * The formBase widget class
 */
class formBase extends wg
{
    protected static array $defineProps = array(
        'id?: string="$GID"',           // ID，如果不指定则自动生成（使用 zin 部件 GID）。
        'tagName?: string="form"',      // 标签名。
        'method?: "get"|"post"="post"', // 表单提交方式。
        'url?: string',                 // 表单提交地址。
        'enctype?: string',             // 表单提交类型。
        'linkages?: array',             // 表单联动设置。
        'actions?: array',              // 表单操作按钮，如果不指定则使用默认行为的 “保存” 和 “返回” 按钮。
        'actionsClass?: string',        // 表单操作按钮栏类名。
        'target?: string="ajax"',       // 表单提交目标，如果是 `'ajax'` 提交则为 ajax，在禅道中除非特殊目的，都使用 ajax 进行提交。
        'submitBtnText?: string',       // 表单提交按钮文本，如果不指定则使用 `$lang->save` 的值。
        'cancelBtnText?: string',       // 表单取消按钮文本，如果不指定则使用 `$lang->goback` 的值。
        'back?: string="APP"',          // 表单返回行为。
        'backUrl?: string',             // 表单返回链接。
        'morph?: bool|"preserve"',      // 是否禁用表单平滑更新，或者使用特殊值“preserve”在平滑更新时忽略。
        'ajax?:array',                  // Ajax 表单选项。
        'autoSave?: bool|array'         // 是否启用表单自动保存。
    );

    protected static array $defineBlocks = array(
        'actions' => array('toolbar')
    );

    protected function created()
    {
        if($this->prop('actions') !== null) return;

        $actions = isAjaxRequest('modal') ? array('submit') : array('submit', 'cancel');
        $this->setDefaultProps(array('actions' => $actions));
    }

    /**
     * 判断当前页面是否命中集中配置。
     * Determine whether the current page hits the centralized config.
     *
     * @access protected
     * @return bool
     */
    protected function isFormAutoSaveEnabled(): bool
    {
        global $app;
        $configPages = isset($app->config->formAutoSave->pages) ? $app->config->formAutoSave->pages : array();
        if(!is_array($configPages)) return false;
        if(!isset($configPages[$app->rawModule]) || !is_array($configPages[$app->rawModule])) return false;

        return in_array($app->rawMethod, $configPages[$app->rawModule], true);
    }

    /**
     * 解析 autoSave 配置。
     * Resolve the autoSave config.
     *
     * @access protected
     * @return array|null
     */
    protected function getAutoSaveConfig(): ?array
    {
        $autoSave = $this->prop('autoSave');
        if($autoSave === null) return $this->isFormAutoSaveEnabled() ? array('enabled' => true) : null;
        if($autoSave === false) return null;

        return is_array($autoSave) ? $autoSave : array('enabled' => true);
    }

    protected function buildActions(): node|array|null
    {
        if($this->hasBlock('actions')) return $this->block('actions');

        $actions = $this->prop('actions');
        if(empty($actions)) return null;

        global $lang;
        $submitBtnText = $this->prop('submitBtnText');
        $cancelBtnText = $this->prop('cancelBtnText');
        $backUrl       = $this->prop('backUrl');
        $back          = $this->prop('back');
        if(empty($submitBtnText)) $submitBtnText = $lang->save;
        if(empty($cancelBtnText)) $cancelBtnText = $lang->goback;
        foreach($actions as $key => $action)
        {
            if($action === 'submit')     $actions[$key] = array('text' => $submitBtnText, 'btnType' => 'submit', 'type' => 'primary');
            elseif($action === 'cancel') $actions[$key] = array('text' => $cancelBtnText, 'url' => $backUrl, 'back' => $back);
            elseif(is_string($action))   $actions[$key] = array('text' => $action);
        }

        return toolbar
        (
            set::className('form-actions', $this->prop('actionsClass')),
            set::items($actions)
        );
    }

    protected function buildContent(): array|node|null
    {
        return null;
    }

    public function children(): array
    {
        $children = parent::children();
        $children[] = $this->buildContent();
        $children[] = $this->buildActions();
        return $children;
    }

    protected function buildProps(): array
    {
        list($url, $target, $method, $id, $enctype, $tagName, $morph) = $this->prop(array('url', 'target', 'method', 'id', 'enctype', 'tagName', 'morph'));
        $props = array
        (
            set::id($id),
            set::className('form load-indicator', array('form-ajax' => $target === 'ajax', 'no-morph' => !$morph, 'preserve-on-morph' => $morph === 'preserve'))
        );
        if($tagName === 'form')
        {
            $props[] = set(array
            (
                'action'  => empty($url) ? $_SERVER['REQUEST_URI'] : $url,
                'target'  => $target === 'ajax' ? null: $target,
                'enctype' => $enctype,
                'method'  => $method
            ));
        }
        else
        {
            $props[] = set(array
            (
                'data-action'  => $url,
                'data-target'  => $target,
                'data-enctype' => $enctype,
                'data-method'  => $method
            ));
        }
        if($target === 'ajax')
        {
            $ajaxOptions    = $this->prop('ajax') ?? [];
            $linkages       = $this->prop('linkages') ?? [];
            $autoSaveConfig = $this->getAutoSaveConfig();

            if(!empty($linkages))
            {
                $ajaxOptions['linkages'] = $linkages;
            }
            if($ajaxOptions || $autoSaveConfig === null) $props = array_merge($props, zui::create('ajaxForm', $ajaxOptions));

            if($autoSaveConfig !== null)
            {
                global $app;
                $tips = !empty($autoSaveConfig['i18n']['tips']) ? $autoSaveConfig['i18n']['tips'] : $app->lang->formAutoSave->tips ?? '';
                $autoSaveConfig['i18n'] = array(
                    'indicatorText'  => $app->lang->formAutoSave->indicatorText,
                    'restoreContent' => $app->lang->formAutoSave->restoreContent,
                    'restore'        => $app->lang->formAutoSave->restore,
                    'ignore'         => $app->lang->formAutoSave->ignore,
                    'expiredContent' => $app->lang->formAutoSave->expiredContent,
                    'lastSavedHint'  => $app->lang->formAutoSave->lastSavedHint,
                    'tips'           => $tips,
                );

                if($this instanceof formBatch) $autoSaveConfig['batch'] = true;

                if(!isset($autoSaveConfig['formId']))
                {
                    global $app;
                    $formId = $this->prop('id');
                    if(empty($formId) || $formId === '$GID') $formId = "form-{$app->rawModule}-{$app->rawMethod}";
                    $autoSaveConfig['formId'] = $formId;
                }

                if(!isset($autoSaveConfig['module'])) $autoSaveConfig['module'] = $app->rawModule;
                if(!isset($autoSaveConfig['method'])) $autoSaveConfig['method'] = $app->rawMethod;

                if(!isset($autoSaveConfig['objectID']) && in_array($app->rawMethod, array('edit', 'change')))
                {
                    $params   = $app->getParams();
                    $objectID = reset($params);
                    if(!empty($objectID)) $autoSaveConfig['objectID'] = $objectID;
                }

                /*
                 * TODO【创建表单缓存来源-创建页注入】
                 * 改动：创建页声明 sourceBinding 时写入 globalEntry 或 sourceKey；story 按类型细分 formId。
                 * 逻辑：全局入口优先于请求头；global 命中时清理 sourceKey；请求头只原样写入，
                 *       不校验格式与长度；未命中时由前端按 other 处理。
                 * 设计（伪代码）：
                 *   if($app->rawMethod === 'create' && !empty($autoSaveConfig['sourceBinding']))
                 *   {
                 *       $sourceParams = $app->getParams();
                 *       $globalKey    = $app->control->loadModel('common')->getAutoSaveGlobalSource($sourceParams);
                 *       if($globalKey === 'global')
                 *       {
                 *           unset($autoSaveConfig['sourceKey']);
                 *           $autoSaveConfig['globalEntry'] = true;
                 *       }
                 *       else
                 *       {
                 *           unset($autoSaveConfig['globalEntry']);
                 *           $header = $_SERVER['HTTP_X_ZIN_SOURCE'] ?? '';
                 *           if($header !== '') $autoSaveConfig['sourceKey'] = $header;
                 *       }
                 *       if($app->rawModule === 'story')
                 *       {
                 *           $storyType = $sourceParams['storyType'] ?? '';
                 *           if($storyType !== '') $autoSaveConfig['formId'] = 'form-story-create-' . strtolower((string)$storyType);
                 *       }
                 *   }
                 * 影响：仅影响声明 sourceBinding 的创建页；copy、edit、change 与未声明页面保持原配置。
                 */

                $props = array_merge($props, zui::create('zentaoAjaxForm', array('autoSave' => $autoSaveConfig)));
            }
        }
        return $props;
    }

    protected function build()
    {
        $tagName  = $this->prop('tagName');
        $children = $this->children();
        $autoSaveConfig = $this->getAutoSaveConfig();
        if($autoSaveConfig !== null)
        {
            $id = $this->prop('id');
            $children[] = h::js("\$('#{$id}').zuiInit({update: true});");
        }
        return h::$tagName
        (
            $this->buildProps(),
            set($this->getRestProps()),
            $children
        );
    }
}
