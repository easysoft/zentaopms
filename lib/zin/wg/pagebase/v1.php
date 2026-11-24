<?php
declare(strict_types=1);
namespace zin;

class pageBase extends wg
{
    static $tag = 'html';

    protected static array $defineProps = array
    (
        'metas?: string|array',
        'title?: string',
        'bodyProps?: array',
        'bodyClass?: array|string',
        'zui?: bool',
        'lang?: string',
        'rawContent?: bool'
    );

    protected static array $defaultProps = array
    (
        'zui'     => false,
        'display' => true,
        'metas'   => array('<meta charset="utf-8">', '<meta http-equiv="X-UA-Compatible" content="IE=edge">', '<meta name="viewport" content="width=device-width, initial-scale=1">', '<meta name="renderer" content="webkit">')
    );

    protected static array $defineBlocks = array('head' => array());

    protected function buildHead()
    {
        return $this->block('head');
    }

    protected function buildBody()
    {
        return $this->children();
    }

    protected function build()
    {
        global $lang, $config, $app;

        $setXuanClass = !empty($_SERVER['HTTP_USER_AGENT']) && str_contains($_SERVER['HTTP_USER_AGENT'], 'xuanxuan') ? setClass('xxc-embed') : null;

        $zui  = $this->prop('zui');
        $head = $this->buildHead();
        $body = $this->buildBody();

        $context     = context();
        $jsConfig    = \js::getJSConfigVars();
        $bodyProps   = $this->prop('bodyProps');
        $bodyClass   = $this->prop('bodyClass');
        $metas       = $this->prop('metas');
        $rawContent  = $this->prop('rawContent', !$context->rawContentCalled);
        $hookContent = $this->prop('hookContent', !$context->hookContentCalled);
        $title       = $this->props->get('title', data('title')) . " - $lang->zentaoPMS";
        $attrs       = $this->getRestProps();
        $css         = array(data('pageCSS'), '/*{{ZIN_PAGE_CSS}}*/');
        $js          = array('/*{{ZIN_PAGE_JS}}*/', data('pageJS'));
        $imports     = $context->getImports();
        $webRoot     = $app->getWebRoot();
        $themeName   = $app->cookie->theme;
        $zuiPath     = $config->zin->zuiPath;
        $pageID      = $jsConfig->currentModule . '-' . $jsConfig->currentMethod;

        $zinMode                 = isset($config->zin->mode) ? $config->zin->mode : '';
        $jsConfig->zin           = !empty($zinMode) ? $zinMode : true;
        $jsConfig->maxUploadSize = ini_get('upload_max_filesize');

        /*
         * TODO【创建表单缓存来源-页面来源键输出】
         * 改动：在 window.config 输出前计算 sourceKey 并写入页面配置。
         * 逻辑：入口页需要把来源传给创建页；模块、方法与参数优先取原始路由，缺失时回退当前路由。
         * 设计（伪代码）：
         *   $sourceModule = !empty($jsConfig->rawModule) ? $jsConfig->rawModule : $jsConfig->currentModule;
         *   $sourceMethod = !empty($jsConfig->rawMethod) ? $jsConfig->rawMethod : $jsConfig->currentMethod;
         *   $sourceParams = !empty($app->rawParams) ? $app->rawParams : $app->getParams();
         *   $commonModel  = $app->control->loadModel('common');
         *   $sourceKey    = $commonModel->getPageSourceKey($sourceModule, $sourceMethod, $sourceParams);
         *   if($sourceKey !== '') $jsConfig->sourceKey = $sourceKey;
         * 影响：所有 zin 页面都会输出 sourceKey；创建页自身也会得到自己的来源键。
         * 当前仅补充设计说明，不改变现有 window.config 输出。
         */

        $headImports = array();
        $faviconUrl  = $webRoot . 'favicon.ico';
        if($config->edition == 'gitfox' && !empty($config->gitfox->logoImg)) $faviconUrl = $webRoot . 'theme/default/images/main/' . $config->gitfox->logoImg;
        $faviconType = str_ends_with($faviconUrl, '.svg') ? 'image/svg+xml' : 'image/x-icon';
        $headImports[] = h::link(set(array('rel' => 'icon', 'href' => $faviconUrl, 'type' => $faviconType)));
        $headImports[] = h::link(set(array('rel' => 'shortcut icon', 'href' => $faviconUrl, 'type' => $faviconType)));
        $headImports[] = h::jsVar('window.config', $jsConfig, setID('configJS'));
        if($zui)
        {
            $zuiSuffix = $config->debug > 5 ? ('?t='. time()) : '';
            $headImports[] = h::importCss($zuiPath . 'zui.zentao.css' . $zuiSuffix, setID('zuiCSS'));
            $headImports[] = h::importCss($zuiPath . 'themes/' . $themeName . '.css', setID('zuiTheme'));
            $headImports[] = h::importJs($zuiPath . 'zui.zentao.js' . $zuiSuffix, setID('zuiJS'));
            $headImports[] = h::jsCall('$.setLibRoot', $zuiPath);

            $extraCSS = isset($config->zin->extraCSS) ? $config->zin->extraCSS : '';
            if(!empty($extraCSS)) $headImports[] = h::importCss($webRoot . 'js/zui3/' . $extraCSS);
        }

        if($config->debug)
        {
            $zinDebugData = array('config' => jsRaw('window.config'));
            if($config->debug > 4)
            {
                $zinDebugData['zinTool'] = isset($config->zinTool) ? $config->zinTool : false;
                if($config->debug > 5)
                {
                    $zinDebugData['page']         = $this->toJSON();
                    $zinDebugData['definedProps'] = wg::$definedPropsMap;
                    $zinDebugData['wgBlockMap']   = wg::$blockMap;
                }
            }
            $headImports[] = h::js('window.zin = ' . js::value($zinDebugData) . ';');
        }
        else
        {
            $headImports[] = h::js('window.zin = {};');
        }

        if($setXuanClass) $headImports[] = h::importCss($webRoot . 'zentaoclient.css', setID('zentaoclient'));
        if($zui)
        {
            $extraJS = isset($config->zin->extraJS) ? $config->zin->extraJS : 'zin.js';
            if(!empty($extraJS)) $headImports[] = h::importJs($webRoot . 'js/zui3/' . $extraJS);
            array_unshift($js, 'zui.defineFn();');
        }

        $currentLang = $this->props->get('lang');
        if(empty($currentLang)) $currentLang = $app->getClientLang();

        return h::html
        (
            before(html('<!DOCTYPE html>')),
            set($attrs),
            set::className("theme-$themeName", $this->prop('class')),
            set::lang($currentLang),
            $setXuanClass,
            h::head
            (
                html($metas),
                h::title(html(html_entity_decode($title))),
                $this->block('headBefore'),
                $headImports,
                $head
            ),
            h::body
            (
                set($bodyProps),
                set::className($bodyClass),
                $setXuanClass,
                empty($imports) ? null : h::import($imports),
                h::css($css, setClass('zin-page-css'), setData('id', $pageID)),
                $body,
                $rawContent ? rawContent() : null,
                $hookContent ? hookContent() : null,
                h::js($js, setClass('zin-page-js'), setData('id', $pageID))
            )
        );
    }
}
