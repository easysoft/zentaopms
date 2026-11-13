<?php
declare(strict_types=1);
namespace zin;

require_once dirname(__DIR__, 2) . DS . 'zui' . DS . 'zui.class.php';

class editor extends wg
{
    protected static array $defineProps = array(
        'uploadUrl?: string',                   // 图片上传链接
        'placeholder?: string=""',              // 占位文本
        'fullscreenable?: bool=true',           // 是否可全屏
        'resizable?: bool=true',                // 是否可拖拽调整大小
        'exposeEditor?: bool=true',             // 是否将编辑器实例挂载到 `window.$zenEditors`
        'size?: string="sm"',                   // 尺寸，可选值 'sm', 'lg', 'full', 'auto'
        'hideMenubar?: bool=false',             // 是否隐藏菜单栏
        'hideUI?: bool=false',                  // 是否隐藏整个编辑器 UI
        'readonly?: bool=false',                // 是否只读
        'bubbleMenu?: bool=false',              // 是否启用浮动菜单
        'slashMenu?: bool=false',               // 是否启用 `/` 菜单
        'menubarMode?: string="compact"',       // 菜单栏模式，可选值 'basic', 'compact', 'full'
        'locale?: string',                      // 语言，可选值 'zh', 'en'，默认跟随浏览器，也可以是自定义的语言项 JSON，详见 ZenEditor 文档
        'markdown?: bool=false',                // 是否启用 Markdown 模式，若启用，为了兼容性将会隐藏一些功能
        'neglectDefaultTextStyle?: bool=false', // 是否不赋予默认的文本样式
        'preferHardBreak?: bool=false',         // 是否优先使用硬回车而不是新段落
        'value?: string',                       // 初始内容
        'templateType?: string',                // 模板类型
        'uid?: string',                         // 图片上传 uid
        'aiCommands?: bool=true',               // 是否启用 AI 命令，如果不指定则自动判断
        'mentions?: bool|array=true',           // 提及用户列表，如果为 true，则使用默认的提及用户列表，如果为数组，则使用指定的提及用户列表
    );

    public static function getPageCSS(): ?string
    {
        return file_get_contents(__DIR__ . DS . 'css' . DS . 'v1.css');
    }

    public static function getPageJS(): ?string
    {
        return file_get_contents(__DIR__ . DS . 'js' . DS . 'v1.js');
    }

    protected function created()
    {
        if(empty($this->prop('uid'))) $this->setProp('uid', uniqid());
        $this->setDefaultProps(array('uploadUrl' => createLink('file', 'ajaxUpload', 'uid=' . $this->prop('uid'))));
        if(helper::getBrowser()['name'] == 'safari') $this->setProp('neglectDefaultTextStyle', true);
        if($this->prop('readonly')) $this->setProp('hideMenubar', true);
    }

    protected function buildTemplate(string $editor, string $type): node
    {
        global $app, $lang;
        $app->loadLang('user');

        jsVar('templateEmpty', $lang->user->tplContentNotEmpty);
        jsVar('confirmDeleteTemplate', $lang->user->confirmDeleteTemplate);

        return btnGroup
        (
            setClass('absolute right-0 z-10'),
            btn
            (
                $lang->user->saveTemplate,
                setClass('ghost border-l border-r border-light'),
                on::click("window.showSaveModal('$editor', '$type')"),
                set::hint($lang->user->saveTemplate)
            ),
            dropdown
            (
                btn
                (
                    $lang->user->applyTemplate,
                    set::hint($lang->user->applyTemplate),
                    setClass('ghost')
                ),
                set::items(array('url' => createLink('user', 'ajaxGetTemplates', "editor=$editor&type=$type")))
            )
        );
    }

    protected function build()
    {
        global $lang, $app;

        $app->loadLang('user');

        $readonly = $this->prop('readonly');
        $size     = $this->prop('size');
        $options  = $this->getRestProps();
        $attrs    = $this->props->pick(array('name', 'id', 'size', 'exposeEditor', 'hideUI', 'bubbleMenu', 'slashMenu', 'locale', 'neglectDefaultTextStyle', 'preferHardBreak'));

        $langData = [];
        $langData['saveTemplate']          = $lang->user->saveTemplate;
        $langData['applyTemplate']         = $lang->user->applyTemplate;
        $langData['confirmDeleteTemplate'] = $lang->user->confirmDeleteTemplate;
        $langData['templateEmpty']         = $lang->user->tplContentNotEmpty;

        $options['langData']       = $langData;
        $options['aiCommands']     = $this->prop('aiCommands');
        $options['content']        = ($this->prop('value') ?? '') . $this->renderInner();
        $options['contentType']    = $this->prop('markdown') ? 'markdown' : 'html';
        $options['placeholder']    = $this->prop('placeholder') ?: $lang->noticePasteImg;
        $options['readonly']       = $readonly;
        $options['resizable']      = $this->prop('resizable');
        $options['fullscreenable'] = $this->prop('fullscreenable');
        $options['menubarMode']    = $this->prop('hideMenubar') ? 'hidden' : $this->prop('menubarMode');
        $options['uid']            = $this->prop('uid');
        $options['uploadUrl']      = $this->prop('uploadUrl');
        $options['injectCssPath']  = $app->getWebRoot() . 'js/zui3/zen-editor/zui-inject-style.css';
        $options['autoInit']       = false;
        $options['templateType']   = $this->prop('templateType');
        $options['mentions']       = $this->prop('mentions');
        $options['$onInited']      = jsCallback()->call('window.initZinEditor', jsRaw('this'), $attrs);
        $options['$options']       = jsRaw('window.setZenEditorOptions');

        return zui::zeneditor
        (
            set($options),
            set::_class('editor-container rounded relative w-full no-morph' . ($readonly ? ' is-readonly' : '') . ' ' . $this->prop('class')),
            $size === 'full' ? set::_style(array('height' => '100%')) : null
        );
    }
}
