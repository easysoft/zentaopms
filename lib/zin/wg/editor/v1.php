<?php
declare(strict_types=1);
namespace zin;

class editor extends wg
{
    protected static $version = '0.13.3'; // Keep in sync with ZenEditor release.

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
        'mentions?: bool|array=true',           // 提及用户列表，如果为 true，则使用默认的提及用户列表，如果为数组，则使用指定的提及用户列表
    );

    protected static string $css = <<<CSS
        .editor {border: unset; border-radius: unset; color: var(--color-fore)}
        .editor.size-auto {min-height: 0;}
        zen-editor-menu-item {display: inline-flex; align-items: center;}
        zen-editor-menu-item > .menu-item {color: #64758B!important; display: inline-flex; align-items: center; justify-content: center;}
        zen-editor-menu-item > .menu-item:hover {color: var(--color-primary-400)!important; background-color: var(--color-gray-100)!important;}
        zen-editor-menu-item > .menu-item.is-active {color: var(--color-primary-400)!important; background-color: transparent!important; box-shadow: inset 0 0 0 1px var(--color-primary-300);}
        zen-editor-menu-item > .menu-item.is-active:hover {background-color: var(--color-gray-200)!important;}
        zen-editor-menu-item > .menu-item.is-active:not(:hover) {background-color: transparent!important;}
        zen-editor-menu-item > .menu-item:has(.color):hover, zen-editor-menu-item > .menu-item:has(.color).is-active {background-color: ransparent!important; box-shadow: inset 0 0 0 1px var(--color-primary-300)!important;}
        .menubar {border-bottom: 1px solid #d8dbde!important; padding: 0.125rem;}
        .editor__content {display: flex; flex-direction: column;}
        .editor__content > div,
        .editor__content > div > .article {display: flex; flex: 1; flex-direction: column;}
        .tiptap.ProseMirror {flex: 1;}
        .tippy-content > div {border: 1px solid #d8dbde!important;}
        .tippy-content zen-editor-menu-item {line-height: normal;}
        .tippy-content zen-editor-menu-item .label {all: unset;}
        .tiptap.ProseMirror {padding-top: 0.5rem;}
        .tiptap.ProseMirror p {margin: 0;}
        .tiptap.ProseMirror pre {margin: 0.5rem 0;}
    CSS;

    public static function getPageCSS(): ?string
    {
        return file_get_contents(__DIR__ . DS . 'css' . DS . 'v1.css');
    }

    public static function getPageJS(): ?string
    {
        $version = self::$version;
        $content = file_get_contents(__DIR__ . DS . 'js' . DS . 'v1.js');
        $content .= file_get_contents(__DIR__ . DS . 'js' . DS . 'markdown.js');
        $content .= "window.loadZenEditor('zen-editor/zeneditor.js?v=$version');";
        return $content;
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
            setClass('ml-auto'),
            btn
            (
                setClass('ghost border-l border-r border-light'),
                on::click("window.showSaveModal('$editor', '$type')"),
                $lang->user->saveTemplate
            ),
            dropdown
            (
                btn($lang->user->applyTemplate, setClass('ghost')),
                set::items(array('url' => createLink('user', 'ajaxGetTemplates', "editor=$editor&type=$type")))
            )
        );
    }

    /**
     * 每个编辑器独立选择输入格式。
     * Keep the format switch local to this field, including in modal forms.
     */
    protected function buildToolbar(): node
    {
        global $lang;
        $templateType = $this->prop('templateType');

        return div
        (
            setClass('editor-formats flex items-center flex-wrap gap-1'),
            setData('load-error', $lang->editorLoadFailed),
            h::button(set::type('button'), setClass('btn ghost size-sm'), setData('format', 'rich'), $lang->editorRichText),
            h::button(set::type('button'), setClass('btn ghost size-sm'), setData('format', 'markdown'), 'Markdown'),
            h::button(set::type('button'), setClass('btn ghost size-sm'), setData('format', 'preview'), $lang->editorPreview),
            h::button(set::type('button'), setClass('btn ghost size-sm'), setData('format', 'diagram'), set::title($lang->editorInsertDiagram), '+ Mermaid'),
            $templateType ? $this->buildTemplate($this->prop('name'), $templateType) : null
        );
    }

    protected function build()
    {
        global $lang, $app;

        $editor = new h
        (
            setTag('zen-editor'),
            setClass('p-0', $this->prop('readonly') ? '' : 'form-control'),
            $this->prop('size') === 'full' ? setStyle('height', '100%') : setClass('h-auto')
        );

        $props = $this->props->pick(array('uploadUrl', 'placeholder', 'fullscreenable', 'resizable', 'exposeEditor', 'size', 'hideMenubar', 'hideUI', 'readonly', 'bubbleMenu', 'slashMenu', 'menubarMode', 'locale', 'markdown', 'neglectDefaultTextStyle', 'preferHardBreak'));
        foreach($props as $key => $value)
        {
            if($key == 'placeholder' && empty($value)) $value = $lang->noticePasteImg;
            if($value === true || (is_string($value) && !empty($value))) $editor->add(set(uncamelize($key), $value));
        }

        $customProps = $this->getRestProps();
        if(!isset($customProps['class'])) $customProps['class'] = 'w-full';

        $addCss = '';
        if($this->prop('readonly'))
        {
            $addCss .= <<<CSS
            .editor, .tiptap.ProseMirror {background-color: rgba(var(--color-gray-100-rgb), var(--tw-bg-opacity)); --tw-bg-opacity: .4;}
            .tiptap.ProseMirror {padding-top: 0;}
            CSS;
        }
        if($this->prop('maxHeight'))
        {
            $height = $this->prop('maxHeight');
            $addCss = <<<CSS
            .editor {max-height: $height;}
            CSS;
        }

        /* Set mentions. */
        $mentions = $this->prop('mentions');
        if($mentions)
        {
            $editor->setProp('extensions', 'getZenEditorExtensions');
            $editor->setProp('mentions', $mentions);
            $addCss .= <<<CSS
            .mention-label {
                --mention-label-bg: transparent;
                --mention-label-text: var(--color-primary-600);
                --mention-label-border: transparent;
                align-items: center;
                background-color: var(--mention-label-bg);
                border-color: var(--mention-label-border);
                border-radius: var(--radius);
                border-width: 1px;
                border-style: solid;
                color: var(--mention-label-text);
                display: inline-flex;
                line-height: 1;
                padding: .125rem 0;
            }
            CSS;
        }

        $editor->setProp($customProps);
        $editor->setProp('css', static::$css . $addCss); // Inject CSS into editor.
        $editor->setProp('css-src', $app->getWebRoot() . 'js/zui3/zen-editor/zui-inject-style.css'); // Inject CSS on page, for tippy menus.

        /* Set initial content. */
        $initialContent = $this->prop('value');
        $children       = $this->children();
        if(empty($children)) $editor->setProp('initial-content', htmlspecialchars($initialContent ? $initialContent : '', ENT_COMPAT | ENT_SUBSTITUTE | ENT_HTML5, null, true));
        else                 $editor->add(h('article', set('slot', 'content'), $initialContent ? html($initialContent) : null, $children));

        return div
        (
            setClass('editor-container p-px mt-px rounded relative', $this->prop('readonly') ? 'is-readonly' : ''),
            setData('editor-mode', 'rich'),
            $props['size'] === 'full' ? setClass('editor-full h-full') : setClass('h-auto'),
            h::css(static::$css . $addCss), // Inject CSS on page, for tippy menus.
            $this->prop('readonly') ? null : $this->buildToolbar(),
            $editor,
            h::textarea
            (
                setClass('form-control editor-source'),
                set('aria-label', 'Markdown'),
                set::readonly($this->prop('readonly')),
                set::rows(1),
                $initialContent
            ),
            div(setClass('editor-preview article')),
            input
            (
                set::name('uid'),
                set::value($this->prop('uid')),
                setClass('hidden')
            )
        );
    }
}
